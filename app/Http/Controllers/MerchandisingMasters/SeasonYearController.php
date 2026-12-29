<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\SeasonYear;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class SeasonYearController extends Controller implements HasMiddleware
{
    private const MENU_URL = 'Merchandising-Masters/masters-kind-seasonyear';

    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.view', only: ['index', 'getdata']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.create', only: ['store']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.edit', only: ['edit', 'update']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.status', only: ['statusUpdate']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.delete', only: ['distroy']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.template', only: ['template']),
            new Middleware('permission:merchandising-masters.masters-kind-seasonyear.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.merchandising-masters.masters-kind-seasonyear');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {

            $permissions = $this->permissions();
            $canEdit = $permissions['canEdit'];
            $canStatus = $permissions['canStatus'];
            $canDelete = $permissions['canDelete'];

            return DataTables::of(SeasonYear::query()->orderByDesc('id'))
                ->editColumn('is_active', function ($row) {
                    return $row->is_active ? 'Yes' : 'No';
                })
                ->addColumn('action', function ($row) use ($canEdit, $canStatus, $canDelete) {
                    $buttons = '';

                    if ($canEdit) {
                        $buttons .= '<button type="button" class="edit" data-id="'.$row->id.'">Edit</button> ';
                    }

                    if ($canStatus) {
                        $buttons .= '<button type="button" class="status-toggle" data-id="'.$row->id.'">'
                        .($row->is_active ? 'Deactivate' : 'Activate').'</button> ';
                    }

                    if ($canDelete) {
                        $buttons .= '<form action="'.route('merchandising-masters.masters-kind-seasonyear.distroy', $row->id).'" method="POST" class="in delete-form">
                        '.csrf_field().method_field('DELETE').'
                        <button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>
                    </form>';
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
            'no' => 'required|string|max:255|unique:season_years,no',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            SeasonYear::create([
                'no' => $request->no,
                'name' => $request->name,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Season Year Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = SeasonYear::findOrFail($id);

        return view('pages.merchandising-masters.seasonyear-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = SeasonYear::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season Year not found!'], 404);
        }

        $request->validate([
            'no' => 'required|string|max:255|unique:season_years,no,'.$find->id,
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'no' => $request->no,
                'name' => $request->name,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Season Year Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = SeasonYear::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season Year not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = SeasonYear::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season Year not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Season Year Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "no,name,is_active\n";
        }, 'season_years.csv');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn ($heading) => trim($heading, " \u{FEFF}"), fgetcsv($handle, escape: '') ?: []);

        DB::transaction(function () use ($handle, $headers) {
            $line = 1;

            while (($cells = fgetcsv($handle, escape: '')) !== false) {
                $line++;

                if (count($cells) !== count($headers)) {
                    continue;
                }

                $row = array_combine($headers, $cells);

                $validator = Validator::make($row, [
                    'no' => 'required|string|max:255|unique:season_years,no',
                    'name' => 'required|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Line {$line}: ".$validator->errors()->first(),
                    ]);
                }

                SeasonYear::create($validator->validated());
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
