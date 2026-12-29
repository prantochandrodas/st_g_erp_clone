<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\AccHolder;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class AccHolderController extends Controller implements HasMiddleware
{
    private const MENU_URL = 'Merchandising-Masters/masters-kind-accholder';

    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:merchandising-masters.masters-kind-accholder.view', only: ['index', 'getdata']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.create', only: ['store']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.edit', only: ['edit', 'update']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.status', only: ['statusUpdate']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.delete', only: ['distroy']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.template', only: ['template']),
            new Middleware('permission:merchandising-masters.masters-kind-accholder.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.merchandising-masters.masters-kind-accholder');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {

            $permissions = $this->permissions();
            $canEdit = $permissions['canEdit'];
            $canStatus = $permissions['canStatus'];
            $canDelete = $permissions['canDelete'];

            return DataTables::of(AccHolder::query()->orderByDesc('id'))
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
                        $buttons .= '<form action="'.route('merchandising-masters.masters-kind-accholder.distroy', $row->id).'" method="POST" class="in delete-form">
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
            'no' => 'required|string|max:255|unique:acc_holders,no',
            'name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            AccHolder::create([
                'no' => $request->no,
                'name' => $request->name,
                'job_title' => $request->job_title,
                'department' => $request->department,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'A/C Holder Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = AccHolder::findOrFail($id);

        return view('pages.merchandising-masters.accholder-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = AccHolder::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'A/C Holder not found!'], 404);
        }

        $request->validate([
            'no' => 'required|string|max:255|unique:acc_holders,no,'.$find->id,
            'name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'no' => $request->no,
                'name' => $request->name,
                'job_title' => $request->job_title,
                'department' => $request->department,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'A/C Holder Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function statusUpdate($id)
    {
        $find = AccHolder::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'A/C Holder not found!'], 404);
        }

        $find->update(['is_active' => ! $find->is_active]);

        return response()->json(['success' => true, 'message' => 'Status Updated Successfully!']);
    }

    public function distroy($id)
    {
        $find = AccHolder::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'A/C Holder not found!'], 404);
        }

        if (DB::table('buyer_depts')->where('acc_holder_id', $find->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: buyer_depts table-e eta use hocche.'], 422);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'A/C Holder Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "no,name,job_title,department,is_active\n";
        }, 'acc_holders.csv');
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
                    'no' => 'required|string|max:255|unique:acc_holders,no',
                    'name' => 'required|string|max:255',
                    'job_title' => 'nullable|string|max:255',
                    'department' => 'nullable|string|max:255',
                    'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => "Line {$line}: ".$validator->errors()->first(),
                    ]);
                }

                AccHolder::create($validator->validated());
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
