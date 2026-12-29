<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class FactoryController extends Controller implements HasMiddleware
{
    private const MENU_URL = 'Master-Data-Setup/masters-kind-factory';

    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:master-data-setup.masters-kind-factory.view', only: ['index', 'factoryMain', 'getdata']),
            new Middleware('permission:master-data-setup.masters-kind-factory.create', only: ['store']),
            new Middleware('permission:master-data-setup.masters-kind-factory.edit', only: ['edit', 'update']),
            new Middleware('permission:master-data-setup.masters-kind-factory.status', only: ['statusUpdate']),
            new Middleware('permission:master-data-setup.masters-kind-factory.delete', only: ['destroy']),
            new Middleware('permission:master-data-setup.masters-kind-factory.template', only: ['template']),
            new Middleware('permission:master-data-setup.masters-kind-factory.import', only: ['import']),
        ];
    }

    public function index(): View
    {
        return view('pages.master-data-setup.masters-kind-factory');
    }

    public function factoryMain(): View
    {
        return view('pages.master-data-setup.masters-kind-factory');
    }

    public function getdata(Request $request): JsonResponse
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $permissions = $this->permissions();
        $canEdit = $permissions['canEdit'];
        $canStatus = $permissions['canStatus'];
        $canDelete = $permissions['canDelete'];

        return DataTables::of(Factory::query()->orderByDesc('id'))
            ->editColumn('is_active', function (Factory $row): string {
                return $row->is_active ? 'Yes' : 'No';
            })
            ->addColumn('action', function (Factory $row): string {
                $user = auth()->user();
                $buttons = '';

                if ($user->can('master-data-setup.masters-kind-factory.edit')) {
                    $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                }

                if ($user->can('master-data-setup.masters-kind-factory.status')) {
                    $buttons .= '<button type="button" class="status-toggle" data-id="' . $row->id . '">'
                        . ($row->is_active ? 'Deactivate' : 'Activate') . '</button> ';
                }

                if ($user->can('master-data-setup.masters-kind-factory.delete')) {
                    $buttons .= '<form action="' . route('master-data-setup.masters-kind-factory.destroy', $row->id) . '" method="POST" class="in delete-form">'
                        . csrf_field() . method_field('DELETE')
                        . '<button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>'
                        . '</form>';
                }

                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:factories,name',
            'company_no' => 'nullable|string|max:255',
            'day_start' => 'nullable|string|max:10',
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

        try {
            DB::beginTransaction();

            Factory::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'company_no' => $validated['company_no'] ?? null,
                'day_start' => $validated['day_start'] ?? null,
                'lunch_break' => $validated['lunch_break'] ?? null,
                'is_active' => $validated['is_active'] ?? 1,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Factory Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit(Factory $factory): View
    {
        return view('pages.master-data-setup.factory-form', ['edit' => $factory]);
    }

    public function update(Request $request, Factory $factory): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'name' => ['required', 'string', 'max:255', Rule::unique('factories', 'name')->ignore($factory->id)],
            'company_no' => 'nullable|string|max:255',
            'day_start' => 'nullable|string|max:10',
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

        try {
            DB::beginTransaction();

            $factory->update([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'company_no' => $validated['company_no'] ?? null,
                'day_start' => $validated['day_start'] ?? null,
                'lunch_break' => $validated['lunch_break'] ?? null,
                'is_active' => $validated['is_active'] ?? $factory->is_active,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Factory Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate(Factory $factory): JsonResponse
    {
        $factory->update(['is_active' => ! $factory->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function destroy(Factory $factory): JsonResponse
    {
        if (DB::table('floors')->where('factory_id', $factory->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: floors table-e eta use hocche.'], 422);
        }

        if (DB::table('users')->where('factory_id', $factory->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: users table-e eta use hocche.'], 422);
        }

        if (DB::table('cpm_rates')->where('factory_id', $factory->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: cpm_rates table-e eta use hocche.'], 422);
        }

        try {
            $factory->delete();
        } catch (QueryException $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Factory Deleted Successfully!']);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            echo "code,name,company_no,day_start,lunch_break,is_active\n";
        }, 'factories.csv');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn(string $heading): string => trim($heading, " \u{FEFF}"), fgetcsv($handle, escape: '') ?: []);

        DB::transaction(function () use ($handle, $headers): void {
            $line = 1;

            while (($cells = fgetcsv($handle, escape: '')) !== false) {
                $line++;

                if (count($cells) !== count($headers)) {
                    continue;
                }

                $validator = Validator::make(array_combine($headers, $cells), [
                    'code' => 'required|string|max:255',
                    'name' => 'required|string|max:255|unique:factories,name',
                    'company_no' => 'nullable|string|max:255',
                    'day_start' => 'nullable|string|max:10',
                    'lunch_break' => 'nullable|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                Factory::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    /**
     * Resolve granular Spatie permissions for this controller and view.
     *
     * @return array{canCreate: bool, canEdit: bool, canStatus: bool, canDelete: bool, canTemplate: bool, canImport: bool}
     */
    private function permissions(): array
    {
        $user = auth()->user();

        return [
            'canCreate' => $user->canMenu(self::MENU_URL, 'create'),
            'canEdit' => $user->canMenu(self::MENU_URL, 'edit'),
            'canStatus' => $user->canMenu(self::MENU_URL, 'status'),
            'canDelete' => $user->canMenu(self::MENU_URL, 'delete'),
            'canTemplate' => $user->canMenu(self::MENU_URL, 'template'),
            'canImport' => $user->canMenu(self::MENU_URL, 'import'),
        ];
    }
}