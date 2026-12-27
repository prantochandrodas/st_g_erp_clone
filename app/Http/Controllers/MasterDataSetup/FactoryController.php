<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FactoryController extends Controller
{
    private const DEFINITION = [
        'table' => 'factories',
        'model' => 'Factory',
        'title' => 'Company / Factory',
        'children' => [
            0 => [
                0 => 'floors',
                1 => 'factory_id',
            ],
            1 => [
                0 => 'users',
                1 => 'factory_id',
            ],
            2 => [
                0 => 'cpm_rates',
                1 => 'factory_id',
            ],
        ],
        'fields' => [
            'code' => [
                'label' => 'Code',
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
            'company_no' => [
                'label' => 'Company No',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'day_start' => [
                'label' => 'Day starts',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'lunch_break' => [
                'label' => 'Lunch break',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'is_active' => [
                'label' => 'Active',
                'type' => 'bool',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function index(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-factory';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Factory::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('company_no', 'like', "%{$q}%");
                    $search->orWhere('day_start', 'like', "%{$q}%");
                    $search->orWhere('lunch_break', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? Factory::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-factory', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('master-data-setup.masters-kind-factory.index', ['create' => 1]);
    }

    public function factoryMain(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-factory';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Factory::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('company_no', 'like', "%{$q}%");
                    $search->orWhere('day_start', 'like', "%{$q}%");
                    $search->orWhere('lunch_break', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? Factory::find($request->query('edit')) : null;

        return view('pages.master-data-setup.factory-main', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:255',
            'name' => ['required', 'string', 'max:255', Rule::unique('factories', 'name')],
            'company_no' => 'nullable|string|max:255',
            'day_start' => 'nullable|string|max:255',
            'lunch_break' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [], [
            'code' => 'Code',
            'name' => 'Name',
            'company_no' => 'Company No',
            'day_start' => 'Day starts',
            'lunch_break' => 'Lunch break',
            'is_active' => 'Active',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        Factory::create($validator->validated());

        return back()->with('ok', 'Saved.');
    }

    public function edit(Request $request, Factory $factory): RedirectResponse
    {
        $query = ['edit' => $factory->id];
        if ($request->query('q') !== null) {
            $query['q'] = $request->query('q');
        }

        return redirect()->route('master-data-setup.masters-kind-factory.index', $query);
    }

    public function update(Request $request, Factory $factory): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:255',
            'name' => ['required', 'string', 'max:255', Rule::unique('factories', 'name')->ignore($factory->id)],
            'company_no' => 'nullable|string|max:255',
            'day_start' => 'nullable|string|max:255',
            'lunch_break' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [], [
            'code' => 'Code',
            'name' => 'Name',
            'company_no' => 'Company No',
            'day_start' => 'Day starts',
            'lunch_break' => 'Lunch break',
            'is_active' => 'Active',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $factory->update($validator->validated());

        return redirect()->route('master-data-setup.masters-kind-factory.index')->with('ok', 'Changes saved.');
    }

    public function destroy(Factory $factory): RedirectResponse
    {

        if (DB::table('floors')->where('factory_id', $factory->id)->exists()) {
            return back()->withErrors('Delete kora jabe na: floors table-e eta use hocche.');
        }

        if (DB::table('users')->where('factory_id', $factory->id)->exists()) {
            return back()->withErrors('Delete kora jabe na: users table-e eta use hocche.');
        }

        if (DB::table('cpm_rates')->where('factory_id', $factory->id)->exists()) {
            return back()->withErrors('Delete kora jabe na: cpm_rates table-e eta use hocche.');
        }

        try {
            $factory->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['code', 'name', 'company_no', 'day_start', 'lunch_break', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'factories.csv');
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
                    Factory::create($this->validated($row));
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
            'code' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255', Rule::unique('factories', 'name')->ignore($id)],
            'company_no' => ['nullable', 'string', 'max:255'],
            'day_start' => ['nullable', 'string', 'max:255'],
            'lunch_break' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'code' => 'Code',
            'name' => 'Name',
            'company_no' => 'Company No',
            'day_start' => 'Day starts',
            'lunch_break' => 'Lunch break',
            'is_active' => 'Active',
        ])->validate();
    }
}
