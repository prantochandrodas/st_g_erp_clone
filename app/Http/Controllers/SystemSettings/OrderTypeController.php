<?php

namespace App\Http\Controllers\SystemSettings;

use App\Http\Controllers\Controller;
use App\Models\OrderType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderTypeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:system-settings.order-type.view', only: ['index', 'getdata']),
            new Middleware('permission:system-settings.order-type.create', only: ['store']),
            new Middleware('permission:system-settings.order-type.edit', only: ['edit', 'update']),
            new Middleware('permission:system-settings.order-type.delete', only: ['distroy']),
            new Middleware('permission:system-settings.order-type.template', only: ['template']),
            new Middleware('permission:system-settings.order-type.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.system-settings.order-type');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(OrderType::query()->orderByDesc('id'))
                ->editColumn('is_active', function ($row) {
                    return $row->is_active ? 'Yes' : 'No';
                })
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('system-settings.order-type.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('system-settings.order-type.delete')) {
                        $buttons .= '<form action="' . route('system-settings.order-type.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'name' => 'required|string|max:255|unique:order_types,name',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            OrderType::create([
                'name' => $request->name,
                'no' => $this->nextNo(),
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order Type Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = OrderType::findOrFail($id);

        return view('pages.system-settings.order-type-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = OrderType::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Order Type not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:order_types,name,' . $find->id,
            'is_active' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'is_active' => $request->is_active ?? $find->is_active,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order Type Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = OrderType::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Order Type not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Order Type Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name\n";
        }, 'order_types.csv');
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
                    'name' => 'required|string|max:255|unique:order_types,name',
            'is_active' => 'nullable|boolean',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                OrderType::create($validator->validated() + ['no' => $this->nextNo()]);
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    /** order_types.no required ar unique, tai nijei porer number boshay */
    private function nextNo(): string
    {
        return (string) (OrderType::pluck('no')->map(fn ($no) => (int) $no)->max() + 1);
    }
}
