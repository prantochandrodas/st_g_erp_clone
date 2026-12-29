<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class SeasonController extends Controller implements HasMiddleware
{
    private const MENU_URL = 'Merchandising-Masters/masters-kind-season';

    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:merchandising-masters.masters-kind-season.view', only: ['index', 'getdata']),
            new Middleware('permission:merchandising-masters.masters-kind-season.create', only: ['store']),
            new Middleware('permission:merchandising-masters.masters-kind-season.edit', only: ['edit', 'update']),
            new Middleware('permission:merchandising-masters.masters-kind-season.status', only: ['statusUpdate']),
            new Middleware('permission:merchandising-masters.masters-kind-season.delete', only: ['distroy']),
            new Middleware('permission:merchandising-masters.masters-kind-season.template', only: ['template']),
            new Middleware('permission:merchandising-masters.masters-kind-season.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.merchandising-masters.masters-kind-season', $this->options());
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $pbuyers = DB::table('pbuyers')->pluck('name', 'id');
            $permissions = $this->permissions();
            $canEdit = $permissions['canEdit'];
            $canStatus = $permissions['canStatus'];
            $canDelete = $permissions['canDelete'];

            return DataTables::of(Season::query()->orderByDesc('id'))
                ->editColumn('pbuyer_id', function ($row) use ($pbuyers) {
                    return $pbuyers[$row->pbuyer_id] ?? '—';
                })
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
                        $buttons .= '<form action="'.route('merchandising-masters.masters-kind-season.distroy', $row->id).'" method="POST" class="in delete-form">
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
            'pbuyer_id' => 'nullable|exists:pbuyers,id',
            'no' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            Season::create([
                'pbuyer_id' => $request->pbuyer_id,
                'no' => $request->no,
                'name' => $request->name,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Season Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = Season::findOrFail($id);

        return view('pages.merchandising-masters.season-form', ['edit' => $edit] + $this->options());
    }

    public function update(Request $request, $id)
    {
        $find = Season::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season not found!'], 404);
        }

        $request->validate([
            'pbuyer_id' => 'nullable|exists:pbuyers,id',
            'no' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'pbuyer_id' => $request->pbuyer_id,
                'no' => $request->no,
                'name' => $request->name,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Season Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = Season::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = Season::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Season not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Season Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "pbuyer_id,no,name,is_active\n";
        }, 'seasons.csv');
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

                $row = array_merge($row, empty($row['pbuyer_id']) ? [] : [
                    'pbuyer_id' => DB::table('pbuyers')->where('name', $row['pbuyer_id'])->value('id') ?? 0,
                ]);

                $validator = Validator::make($row, [
                    'pbuyer_id' => 'nullable|exists:pbuyers,id',
                    'no' => 'required|string|max:255',
                    'name' => 'required|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Line {$line}: ".$validator->errors()->first(),
                    ]);
                }

                Season::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function options(): array
    {
        return [
            'pbuyers' => DB::table('pbuyers')->orderBy('name')->pluck('name', 'id'),
        ];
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
