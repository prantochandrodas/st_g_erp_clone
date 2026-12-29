<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class BuyerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-buyer.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.status', only: ['statusUpdate']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-buyer.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.masters-kind-buyer');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Buyer::query()->orderByDesc('id'))
                ->editColumn('is_active', function ($row) {
                    return $row->is_active ? 'Yes' : 'No';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.masters-kind-buyer.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-buyer.status')) {
                        $buttons .= '<button type="button" class="status-toggle" data-id="' . $row->id . '">'
                            . ($row->is_active ? 'Deactivate' : 'Activate') . '</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-buyer.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.masters-kind-buyer.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'short_name' => 'nullable|string|max:255',
            'master_buyer' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            Buyer::create([
                'name' => $request->name,
                'short_name' => $request->short_name,
                'master_buyer' => $request->master_buyer,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Buyer Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Buyer::findOrFail($id);

        return view('pages.master-data-setup.buyer-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = Buyer::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Buyer not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:255',
            'master_buyer' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'short_name' => $request->short_name,
                'master_buyer' => $request->master_buyer,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Buyer Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = Buyer::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Buyer not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = Buyer::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Buyer not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Buyer Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,short_name,master_buyer,is_active\n";
        }, 'buyers.csv');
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
                    'short_name' => 'nullable|string|max:255',
                    'master_buyer' => 'nullable|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Buyer::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
