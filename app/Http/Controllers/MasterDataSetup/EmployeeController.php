<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.capacity-employees.view', only: ['index', 'getdata']),
            new Middleware('permission:master-data-setup.capacity-employees.create', only: ['store']),
            new Middleware('permission:master-data-setup.capacity-employees.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.capacity-employees.delete', only: ['distroy']),
            new Middleware('permission:master-data-setup.capacity-employees.template', only: ['template']),
            new Middleware('permission:master-data-setup.capacity-employees.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.master-data-setup.capacity-employees', $this->options());
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Employee::query()->orderByDesc('id'))
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('master-data-setup.capacity-employees.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('master-data-setup.capacity-employees.delete')) {
                        $buttons .= '<form action="' . route('master-data-setup.capacity-employees.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'employee_id' => 'required|string|max:255|unique:employees,employee_id',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:255',
            'section' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'line' => 'nullable|string|max:255',
            'join_date' => 'nullable|date',
            'phone' => 'nullable|string|max:255',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            DB::beginTransaction();

            Employee::create([
                'employee_id' => $request->employee_id,
                'name' => $request->name,
                'designation' => $request->designation,
                'grade' => $request->grade,
                'section' => $request->section,
                'floor' => $request->floor,
                'line' => $request->line,
                'join_date' => $request->join_date,
                'phone' => $request->phone,
                'status' => $request->status,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Employee Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Employee::findOrFail($id);

        return view('pages.master-data-setup.employees-form', ['edit' => $edit] + $this->options());
    }

    public function update(Request $request, $id)
    {
        $find = Employee::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Employee not found!'], 404);
        }

        $request->validate([
            'employee_id' => 'required|string|max:255|unique:employees,employee_id,' . $find->id,
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:255',
            'section' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'line' => 'nullable|string|max:255',
            'join_date' => 'nullable|date',
            'phone' => 'nullable|string|max:255',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'employee_id' => $request->employee_id,
                'name' => $request->name,
                'designation' => $request->designation,
                'grade' => $request->grade,
                'section' => $request->section,
                'floor' => $request->floor,
                'line' => $request->line,
                'join_date' => $request->join_date,
                'phone' => $request->phone,
                'status' => $request->status,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Employee Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = Employee::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Employee not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Employee Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "employee_id,name,designation,grade,section,floor,line,join_date,phone,status\n";
        }, 'employees.csv');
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
                    'employee_id' => 'required|string|max:255|unique:employees,employee_id',
                    'name' => 'required|string|max:255',
                    'designation' => 'nullable|string|max:255',
                    'grade' => 'nullable|string|max:255',
                    'section' => 'nullable|string|max:255',
                    'floor' => 'nullable|string|max:255',
                    'line' => 'nullable|string|max:255',
                    'join_date' => 'nullable|date',
                    'phone' => 'nullable|string|max:255',
                    'status' => 'nullable|in:Active,Inactive',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Employee::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function options(): array
    {
        return [
            'statuses' => ['Active' => 'Active', 'Inactive' => 'Inactive'],
        ];
    }
}
