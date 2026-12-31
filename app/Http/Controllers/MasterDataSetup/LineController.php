<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Line;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class LineController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-line.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-line.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-line.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-line.status', only: ['statusUpdate']),
            new Middleware('permission:master-data-setup.masters-kind-line.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.masters-kind-line.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-line.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.masters-kind-line', $this->options());
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $floors = DB::table('floors')->pluck('name', 'id');
            $productionManagers = DB::table('production_managers')->pluck('name', 'id');

            return DataTables::of(Line::query()->orderByDesc('id'))
                ->editColumn('floor_id', function ($row) use ($floors) {
                    return $floors[$row->floor_id] ?? '—';
                })
                ->editColumn('production_manager_id', function ($row) use ($productionManagers) {
                    return $productionManagers[$row->production_manager_id] ?? '—';
                })
                ->editColumn('is_active', function ($row) {
                    return $row->is_active ? 'Yes' : 'No';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.masters-kind-line.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-line.status')) {
                        $buttons .= '<button type="button" class="status-toggle" data-id="' . $row->id . '">'
                            . ($row->is_active ? 'Deactivate' : 'Activate') . '</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-line.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.masters-kind-line.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'floor_id' => 'required|exists:floors,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('lines', 'code')->where('floor_id', $request->floor_id)],
            'name' => 'nullable|string|max:255',
            'type' => 'nullable|in:Manual,Hanger',
            'report_sheet' => 'nullable|string|max:255',
            'production_manager_id' => 'nullable|exists:production_managers,id',
            'sort' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            Line::create([
                'floor_id' => $request->floor_id,
                'code' => $request->code,
                'name' => $request->name,
                'type' => $request->type,
                'report_sheet' => $request->report_sheet,
                'production_manager_id' => $request->production_manager_id,
                'sort' => $request->sort,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sewing Line Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Line::findOrFail($id);

        return view('pages.master-data-setup.line-form', ['edit' => $edit] + $this->options());
    }

    public function update(Request $request, $id)
    {
        $find = Line::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Sewing Line not found!'], 404);
        }

        $request->validate([
            'floor_id' => 'required|exists:floors,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('lines', 'code')->where('floor_id', $request->floor_id)->ignore($find->id)],
            'name' => 'nullable|string|max:255',
            'type' => 'nullable|in:Manual,Hanger',
            'report_sheet' => 'nullable|string|max:255',
            'production_manager_id' => 'nullable|exists:production_managers,id',
            'sort' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'floor_id' => $request->floor_id,
                'code' => $request->code,
                'name' => $request->name,
                'type' => $request->type,
                'report_sheet' => $request->report_sheet,
                'production_manager_id' => $request->production_manager_id,
                'sort' => $request->sort,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sewing Line Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = Line::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Sewing Line not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = Line::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Sewing Line not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Sewing Line Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "floor_id,code,name,type,report_sheet,production_manager_id,sort,is_active\n";
        }, 'lines.csv');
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

                if (! empty($row['floor_id'])) {
                    $row['floor_id'] = DB::table('floors')->where('name', $row['floor_id'])->value('id') ?? 0;
                }

                if (! empty($row['production_manager_id'])) {
                    $row['production_manager_id'] = DB::table('production_managers')->where('name', $row['production_manager_id'])->value('id') ?? 0;
                }

                $validator = Validator::make($row, [
                    'floor_id' => 'required|exists:floors,id',
                    'code' => ['required', 'string', 'max:255', Rule::unique('lines', 'code')->where('floor_id', $row['floor_id'] ?? null)],
                    'name' => 'nullable|string|max:255',
                    'type' => 'nullable|in:Manual,Hanger',
                    'report_sheet' => 'nullable|string|max:255',
                    'production_manager_id' => 'nullable|exists:production_managers,id',
                    'sort' => 'nullable|numeric',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Line::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function options(): array
    {
        return [
            'floors' => DB::table('floors')->orderBy('name')->pluck('name', 'id'),
            'types' => ['Manual' => 'Manual', 'Hanger' => 'Hanger'],
            'productionManagers' => DB::table('production_managers')->orderBy('name')->pluck('name', 'id'),
        ];
    }
}
