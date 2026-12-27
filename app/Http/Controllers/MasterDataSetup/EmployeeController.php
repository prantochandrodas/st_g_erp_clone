<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    private const DEFINITION = [
        'table' => 'employees',
        'model' => 'Employee',
        'title' => 'Employee',
        'children' => [
        ],
        'fields' => [
            'employee_id' => [
                'label' => 'Employee ID',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'designation' => [
                'label' => 'Designation',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'grade' => [
                'label' => 'Grade',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'section' => [
                'label' => 'Section',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'floor' => [
                'label' => 'Floor',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'line' => [
                'label' => 'Line',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'join_date' => [
                'label' => 'Join date',
                'type' => 'date',
                'required' => false,
                'options' => null,
            ],
            'phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'status' => [
                'label' => 'Status',
                'type' => 'list',
                'required' => false,
                'options' => [
                    0 => 'Active',
                    1 => 'Inactive',
                ],
            ],
        ],
    ];

    public function index(Request $request): View
    {
        $page = 'Master-Data-Setup/capacity-employees';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Employee::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('employee_id', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('designation', 'like', "%{$q}%");
                    $search->orWhere('grade', 'like', "%{$q}%");
                    $search->orWhere('section', 'like', "%{$q}%");
                    $search->orWhere('floor', 'like', "%{$q}%");
                    $search->orWhere('line', 'like', "%{$q}%");
                    $search->orWhere('phone', 'like', "%{$q}%");
                    $search->orWhere('status', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'status' => [
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ],
        ];

        $edit = $request->query('edit') ? Employee::find($request->query('edit')) : null;

        return view('pages.master-data-setup.capacity-employees', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        Employee::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = Employee::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = Employee::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['employee_id', 'name', 'designation', 'grade', 'section', 'floor', 'line', 'join_date', 'phone', 'status'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'employees.csv');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn (string $heading): string => trim($heading, " \u{FEFF}"), fgetcsv($handle, escape: '') ?: []);

        DB::transaction(function () use ($handle, $headers): void {
            $line = 1;
            while (($cells = fgetcsv($handle, escape: '')) !== false) {
                $line++;
                if (count($cells) !== count($headers)) {
                    continue;
                }

                $row = array_combine($headers, $cells);

                try {
                    Employee::create($this->validated($row));
                } catch (ValidationException $exception) {
                    throw ValidationException::withMessages(['file' => "Line {$line}: ".$exception->getMessage()]);
                }
            }
        });
        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function validated(array $input, ?int $id = null): array
    {
        return Validator::make($input, [
            'employee_id' => ['required', 'string', 'max:255', Rule::unique('employees', 'employee_id')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],
            'floor' => ['nullable', 'string', 'max:255'],
            'line' => ['nullable', 'string', 'max:255'],
            'join_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([
                0 => 'Active',
                1 => 'Inactive',
            ])],
        ], [], [
            'employee_id' => 'Employee ID',
            'name' => 'Name',
            'designation' => 'Designation',
            'grade' => 'Grade',
            'section' => 'Section',
            'floor' => 'Floor',
            'line' => 'Line',
            'join_date' => 'Join date',
            'phone' => 'Phone',
            'status' => 'Status',
        ])->validate();
    }
}
