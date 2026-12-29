<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\PackType;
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

class PackTypeController extends Controller implements HasMiddleware
{
    private const MENU_URL = 'Merchandising-Masters/masters-kind-pack';

    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:merchandising-masters.masters-kind-pack.view', only: ['index', 'getdata']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.create', only: ['store']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.edit', only: ['edit', 'update']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.status', only: ['statusUpdate']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.delete', only: ['destroy']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.template', only: ['template']),
            new Middleware('permission:merchandising-masters.masters-kind-pack.import', only: ['import']),
        ];
    }

    public function index(): View
    {
        return view('pages.merchandising-masters.masters-kind-pack');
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

        return DataTables::of(PackType::query()->orderByDesc('id'))
            ->editColumn('is_active', function (PackType $row): string {
                return $row->is_active ? 'Yes' : 'No';
            })
            ->addColumn('action', function (PackType $row) use ($canEdit, $canStatus, $canDelete): string {
                $buttons = '';

                if ($canEdit) {
                    $buttons .= '<button type="button" class="edit" data-id="'.$row->id.'">Edit</button> ';
                }

                if ($canStatus) {
                    $buttons .= '<button type="button" class="status-toggle" data-id="'.$row->id.'">'
                    .($row->is_active ? 'Deactivate' : 'Activate').'</button> ';
                }

                if ($canDelete) {
                    $buttons .= '<form action="'.route('merchandising-masters.masters-kind-pack.destroy', $row->id).'" method="POST" class="in delete-form">'
                    .csrf_field().method_field('DELETE')
                    .'<button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>'
                    .'</form>';
                }

                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'no' => 'required|string|max:255|unique:pack_types,no',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [], [
            'no' => 'Pack No',
            'name' => 'Pack Type',
            'is_active' => 'Active',
        ]);

        try {
            DB::beginTransaction();

            PackType::create([
                'no' => $validated['no'],
                'name' => $validated['name'],
                'is_active' => $validated['is_active'] ?? 1,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Pack Type Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit(PackType $packType): JsonResponse
    {
        return response()->json(['data' => $packType]);
    }

    public function update(Request $request, PackType $packType): JsonResponse
    {
        $validated = $request->validate([
            'no' => ['required', 'string', 'max:255', Rule::unique('pack_types', 'no')->ignore($packType->id)],
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [], [
            'no' => 'Pack No',
            'name' => 'Pack Type',
            'is_active' => 'Active',
        ]);

        try {
            DB::beginTransaction();

            $packType->update([
                'no' => $validated['no'],
                'name' => $validated['name'],
                'is_active' => $validated['is_active'] ?? $packType->is_active,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Pack Type Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate(PackType $packType): JsonResponse
    {
        $packType->update(['is_active' => ! $packType->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function destroy(PackType $packType): JsonResponse
    {
        try {
            $packType->delete();
        } catch (QueryException $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Pack Type Deleted Successfully!']);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            echo "no,name,is_active\n";
        }, 'pack_types.csv');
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

                $validator = Validator::make(array_combine($headers, $cells), [
                    'no' => 'required|string|max:255|unique:pack_types,no',
                    'name' => 'required|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Line {$line}: ".$validator->errors()->first(),
                    ]);
                }

                PackType::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    /**
     * Resolve granular Spatie permissions for this controller.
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
