<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FloorController extends Controller
{
    private const DEFINITION = [
        'table' => 'floors',
        'model' => 'Floor',
        'title' => 'Floor',
        'children' => [
            0 => [
                0 => 'lines',
                1 => 'floor_id',
            ],
        ],
        'fields' => [
            'factory_id' => [
                'label' => 'Factory',
                'type' => 'select',
                'required' => true,
                'options' => 'factories',
            ],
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
            'sort' => [
                'label' => 'Sort',
                'type' => 'number',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function index(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-floor';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Floor::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'factory_id' => DB::table('factories')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? Floor::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-floor', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function floorMain(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-floor';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Floor::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('code', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'factory_id' => DB::table('factories')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? Floor::find($request->query('edit')) : null;

        return view('pages.master-data-setup.floor-main', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        Floor::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = Floor::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = Floor::findOrFail($request->route('id'));

        if (DB::table('lines')->where('floor_id', $row->id)->exists()) {
            return back()->withErrors('Delete kora jabe na: lines table-e eta use hocche.');
        }

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['factory_id', 'code', 'name', 'sort'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'floors.csv');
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

                if (! empty($row['factory_id'])) {
                    $row['factory_id'] = DB::table('factories')->where('name', $row['factory_id'])->value('id') ?? 0;
                }

                try {
                    Floor::create($this->validated($row));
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
            'factory_id' => ['required', Rule::exists('factories', 'id')],
            'code' => ['required', 'string', 'max:255', Rule::unique('floors', 'code')->where('factory_id', $input['factory_id'] ?? null)->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'sort' => ['nullable', 'numeric'],
        ], [], [
            'factory_id' => 'Factory',
            'code' => 'Code',
            'name' => 'Name',
            'sort' => 'Sort',
        ])->validate();
    }
}
