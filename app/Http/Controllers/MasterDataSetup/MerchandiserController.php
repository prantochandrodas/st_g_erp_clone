<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Merchandiser;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class MerchandiserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.status', only: ['statusUpdate']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-merchandiser.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.masters-kind-merchandiser');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Merchandiser::query()->orderByDesc('id'))
                ->editColumn('is_active', function ($row) {
                    return $row->is_active ? 'Yes' : 'No';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.masters-kind-merchandiser.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-merchandiser.status')) {
                        $buttons .= '<button type="button" class="status-toggle" data-id="' . $row->id . '">'
                            . ($row->is_active ? 'Deactivate' : 'Activate') . '</button> ';
                    }

                    if ($user->can('master-data-setup.masters-kind-merchandiser.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.masters-kind-merchandiser.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'user_no' => 'nullable|string|max:255',
            'user_name' => 'nullable|string|max:255',
            'emp_id' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'acc_holder' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            Merchandiser::create([
                'name' => $request->name,
                'user_no' => $request->user_no,
                'user_name' => $request->user_name,
                'emp_id' => $request->emp_id,
                'designation' => $request->designation,
                'department' => $request->department,
                'acc_holder' => $request->acc_holder,
                'phone' => $request->phone,
                'email' => $request->email,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Merchandiser Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Merchandiser::findOrFail($id);

        return view('pages.master-data-setup.merchandiser-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = Merchandiser::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Merchandiser not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'user_no' => 'nullable|string|max:255',
            'user_name' => 'nullable|string|max:255',
            'emp_id' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'acc_holder' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'user_no' => $request->user_no,
                'user_name' => $request->user_name,
                'emp_id' => $request->emp_id,
                'designation' => $request->designation,
                'department' => $request->department,
                'acc_holder' => $request->acc_holder,
                'phone' => $request->phone,
                'email' => $request->email,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Merchandiser Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = Merchandiser::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Merchandiser not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = Merchandiser::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Merchandiser not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Merchandiser Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,user_no,user_name,emp_id,designation,department,acc_holder,phone,email,is_active\n";
        }, 'merchandisers.csv');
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
                    'user_no' => 'nullable|string|max:255',
                    'user_name' => 'nullable|string|max:255',
                    'emp_id' => 'nullable|string|max:255',
                    'designation' => 'nullable|string|max:255',
                    'department' => 'nullable|string|max:255',
                    'acc_holder' => 'nullable|string|max:255',
                    'phone' => 'nullable|string|max:255',
                    'email' => 'nullable|email|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Merchandiser::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
