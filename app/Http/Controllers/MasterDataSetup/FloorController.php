<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class FloorController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-floor.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-floor.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-floor.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-floor.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.masters-kind-floor.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-floor.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.masters-kind-floor', $this->options());
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $factories = DB::table('factories')->pluck('name', 'id');

            return DataTables::of(Floor::query()->orderByDesc('id'))
                ->editColumn('factory_id', function ($row) use ($factories) {
                    return $factories[$row->factory_id] ?? '—';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.masters-kind-floor.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-floor.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.masters-kind-floor.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'factory_id' => 'required|exists:factories,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('floors', 'code')->where('factory_id', $request->factory_id)],
            'name' => 'required|string|max:255',
            'sort' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            Floor::create([
                'factory_id' => $request->factory_id,
                'code' => $request->code,
                'name' => $request->name,
                'sort' => $request->sort,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Floor Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Floor::findOrFail($id);

        return view('pages.master-data-setup.floor-form', ['edit' => $edit] + $this->options());
    }

    public function update(Request $request, $id)
    {
        $find = Floor::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Floor not found!'], 404);
        }

        $request->validate([
            'factory_id' => 'required|exists:factories,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('floors', 'code')->where('factory_id', $request->factory_id)->ignore($find->id)],
            'name' => 'required|string|max:255',
            'sort' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'factory_id' => $request->factory_id,
                'code' => $request->code,
                'name' => $request->name,
                'sort' => $request->sort,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Floor Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = Floor::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Floor not found!'], 404);
        }

        if (DB::table('lines')->where('floor_id', $find->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: lines table-e eta use hocche.'], 422);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Floor Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "factory_id,code,name,sort\n";
        }, 'floors.csv');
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

                if (! empty($row['factory_id'])) {
                    $row['factory_id'] = DB::table('factories')->where('name', $row['factory_id'])->value('id') ?? 0;
                }

                $validator = Validator::make($row, [
                    'factory_id' => 'required|exists:factories,id',
                    'code' => ['required', 'string', 'max:255', Rule::unique('floors', 'code')->where('factory_id', $row['factory_id'] ?? null)],
                    'name' => 'required|string|max:255',
                    'sort' => 'nullable|numeric',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Floor::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function options(): array
    {
        return [
            'factories' => DB::table('factories')->orderBy('name')->pluck('name', 'id'),
        ];
    }
}
