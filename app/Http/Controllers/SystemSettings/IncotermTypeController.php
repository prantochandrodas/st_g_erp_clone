<?php

namespace App\Http\Controllers\SystemSettings;

use App\Http\Controllers\Controller;
use App\Models\IncotermType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class IncotermTypeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:system-settings.incoterm-type.view', only: ['index', 'getdata']),
            new Middleware('permission:system-settings.incoterm-type.create', only: ['store']),
            new Middleware('permission:system-settings.incoterm-type.edit', only: ['edit', 'update']),
            new Middleware('permission:system-settings.incoterm-type.delete', only: ['distroy']),
            new Middleware('permission:system-settings.incoterm-type.template', only: ['template']),
            new Middleware('permission:system-settings.incoterm-type.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.system-settings.incoterm-type');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(IncotermType::query()->orderByDesc('id'))
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('system-settings.incoterm-type.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('system-settings.incoterm-type.delete')) {
                        $buttons .= '<form action="' . route('system-settings.incoterm-type.distroy', $row->id) . '" method="POST" class="in delete-form">'
                            . csrf_field() . method_field('DELETE')
                            . '<button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>'
                            . '</form>';
                    }

                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:incoterm_types,name',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            IncotermType::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Incoterm Type Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = IncotermType::findOrFail($id);

        return view('pages.system-settings.incoterm-type-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = IncotermType::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Incoterm Type not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:incoterm_types,name,' . $find->id,
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Incoterm Type Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = IncotermType::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Incoterm Type not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Incoterm Type Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,description\n";
        }, 'incoterm_types.csv');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn($heading) => trim($heading, " \u{FEFF}"), fgetcsv($handle, escape: '') ?: []);

        DB::transaction(function () use ($handle, $headers) {
            $line = 1;

            while (($cells = fgetcsv($handle, escape: '')) !== false) {
                $line++;

                if (count($cells) !== count($headers)) {
                    continue;
                }

                $row = array_combine($headers, $cells);

                $validator = Validator::make($row, [
                    'name' => 'required|string|max:255|unique:incoterm_types,name',
                    'description' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                IncotermType::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
