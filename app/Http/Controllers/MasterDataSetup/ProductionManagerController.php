<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\ProductionManager;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductionManagerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-pm.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-pm.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-pm.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-pm.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.masters-kind-pm.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-pm.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.masters-kind-pm');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(ProductionManager::query()->orderByDesc('id'))
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.masters-kind-pm.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-pm.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.masters-kind-pm.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            ProductionManager::create([
                'name' => $request->name,
                'phone' => $request->phone,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'PM / Supervisor Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = ProductionManager::findOrFail($id);

        return view('pages.master-data-setup.pm-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = ProductionManager::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'PM / Supervisor not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'phone' => $request->phone,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'PM / Supervisor Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = ProductionManager::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'PM / Supervisor not found!'], 404);
        }

        if (DB::table('lines')->where('production_manager_id', $find->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: lines table-e eta use hocche.'], 422);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'PM / Supervisor Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,phone\n";
        }, 'production_managers.csv');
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
                    'name' => 'required|string|max:255',
                    'phone' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                ProductionManager::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
