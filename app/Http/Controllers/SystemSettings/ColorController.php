<?php

namespace App\Http\Controllers\SystemSettings;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ColorController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:system-settings.color.view', only: ['index', 'getdata']),
            new Middleware('permission:system-settings.color.create', only: ['store']),
            new Middleware('permission:system-settings.color.edit', only: ['edit', 'update']),
            new Middleware('permission:system-settings.color.delete', only: ['distroy']),
            new Middleware('permission:system-settings.color.template', only: ['template']),
            new Middleware('permission:system-settings.color.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.system-settings.color');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Color::query()->orderByDesc('id'))
                ->addColumn('preview', function ($row) {
                    if (! preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $row->code)) {
                        return '-';
                    }

                    return '<span style="display:inline-block;width:28px;height:18px;border:1px solid #cbd5e1;border-radius:4px;background:' . $row->code . '"></span>';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('system-settings.color.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('system-settings.color.delete')) {
                        $buttons .= '<form action="' . route('system-settings.color.distroy', $row->id) . '" method="POST" class="in delete-form">'
                            . csrf_field() . method_field('DELETE')
                            . '<button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>'
                            . '</form>';
                    }

                    return $buttons;
                })
                ->rawColumns(['preview', 'action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:colors,name',
            'code' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            Color::create([
                'name' => $request->name,
                'code' => $request->code,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Color Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Color::findOrFail($id);

        return view('pages.system-settings.color-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = Color::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Color not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:colors,name,' . $find->id,
            'code' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'code' => $request->code,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Color Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = Color::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Color not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Color Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,code\n";
        }, 'colors.csv');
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
                    'name' => 'required|string|max:255|unique:colors,name',
                    'code' => 'required|string|max:50',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Color::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
