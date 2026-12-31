<?php

namespace App\Http\Controllers\SystemSettings;

use App\Http\Controllers\Controller;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ItemCategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('permission:system-settings.item-category.view', only: ['index', 'getdata']),
            new Middleware('permission:system-settings.item-category.create', only: ['store']),
            new Middleware('permission:system-settings.item-category.edit', only: ['edit', 'update']),
            new Middleware('permission:system-settings.item-category.delete', only: ['distroy']),
            new Middleware('permission:system-settings.item-category.template', only: ['template']),
            new Middleware('permission:system-settings.item-category.import', only: ['import']),
        ];
    }

    public function index()
    {
        return view('pages.system-settings.item-category');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(ItemCategory::query()->orderByDesc('id'))
                ->addColumn('action', function ($row) {
                    $user = auth()->user();
                    $buttons = '';

                    if ($user->can('system-settings.item-category.edit')) {
                        $buttons .= '<button type="button" class="edit" data-id="' . $row->id . '">Edit</button> ';
                    }

                    if ($user->can('system-settings.item-category.delete')) {
                        $buttons .= '<form action="' . route('system-settings.item-category.distroy', $row->id) . '" method="POST" class="in delete-form">'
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
            'name' => 'required|string|max:255|unique:item_categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            ItemCategory::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Item Category Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function edit($id)
    {
        $edit = ItemCategory::findOrFail($id);

        return view('pages.system-settings.item-category-form', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $find = ItemCategory::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Item Category not found!'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:item_categories,name,' . $find->id,
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $find->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Item Category Updated Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(['success' => false, 'message' => 'Something went wrong! Please try again.'], 500);
        }
    }

    public function distroy($id)
    {
        $find = ItemCategory::find($id);

        if (! $find) {
            return response()->json(['success' => false, 'message' => 'Item Category not found!'], 404);
        }

        try {
            $find->delete();
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'Item Category Deleted Successfully!']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo "name,description\n";
        }, 'item_categories.csv');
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
                    'name' => 'required|string|max:255|unique:item_categories,name',
                    'description' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Line {$line}: " . $validator->errors()->first(),
                    ]);
                }

                ItemCategory::create($validator->validated());
            }
        });

        fclose($handle);

        return back()->with('ok', 'Imported.');
    }
}
