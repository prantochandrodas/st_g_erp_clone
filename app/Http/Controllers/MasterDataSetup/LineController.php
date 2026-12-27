<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Line;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LineController extends Controller
{
    private const DEFINITION = [
        'table' => 'lines',
        'model' => 'Line',
        'title' => 'Sewing Line',
        'children' => [
        ],
        'fields' => [
            'floor_id' => [
                'label' => 'Floor',
                'type' => 'select',
                'required' => true,
                'options' => 'floors',
            ],
            'code' => [
                'label' => 'Line Code',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'type' => [
                'label' => 'Type',
                'type' => 'list',
                'required' => false,
                'options' => [
                    0 => 'Manual',
                    1 => 'Hanger',
                ],
            ],
            'report_sheet' => [
                'label' => 'Report Sheet',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'production_manager_id' => [
                'label' => 'Production Manager',
                'type' => 'select',
                'required' => false,
                'options' => 'production_managers',
            ],
            'sort' => [
                'label' => 'Sort',
                'type' => 'number',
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
        $page = 'Master-Data-Setup/masters-kind-line';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Line::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('type', 'like', "%{$q}%");
                    $search->orWhere('report_sheet', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'floor_id' => DB::table('floors')->orderBy('name')->pluck('name', 'id')->all(),
            'type' => [
                'Manual' => 'Manual',
                'Hanger' => 'Hanger',
            ],
            'production_manager_id' => DB::table('production_managers')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? Line::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-line', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function lineMain(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-line';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Line::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('type', 'like', "%{$q}%");
                    $search->orWhere('report_sheet', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'floor_id' => DB::table('floors')->orderBy('name')->pluck('name', 'id')->all(),
            'type' => [
                'Manual' => 'Manual',
                'Hanger' => 'Hanger',
            ],
            'production_manager_id' => DB::table('production_managers')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? Line::find($request->query('edit')) : null;

        return view('pages.master-data-setup.line-main', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        Line::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = Line::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = Line::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['floor_id', 'code', 'name', 'type', 'report_sheet', 'production_manager_id', 'sort', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'lines.csv');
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

                if (! empty($row['floor_id'])) {
                    $row['floor_id'] = DB::table('floors')->where('name', $row['floor_id'])->value('id') ?? 0;
                }

                if (! empty($row['production_manager_id'])) {
                    $row['production_manager_id'] = DB::table('production_managers')->where('name', $row['production_manager_id'])->value('id') ?? 0;
                }

                try {
                    Line::create($this->validated($row));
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
            'floor_id' => ['required', Rule::exists('floors', 'id')],
            'code' => ['required', 'string', 'max:255', Rule::unique('lines', 'code')->where('floor_id', $input['floor_id'] ?? null)->ignore($id)],
            'name' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in([
                0 => 'Manual',
                1 => 'Hanger',
            ])],
            'report_sheet' => ['nullable', 'string', 'max:255'],
            'production_manager_id' => ['nullable', Rule::exists('production_managers', 'id')],
            'sort' => ['nullable', 'numeric'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'floor_id' => 'Floor',
            'code' => 'Line Code',
            'name' => 'Name',
            'type' => 'Type',
            'report_sheet' => 'Report Sheet',
            'production_manager_id' => 'Production Manager',
            'sort' => 'Sort',
            'is_active' => 'Active',
        ])->validate();
    }
}
