<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\ProductionManager;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductionManagerController extends Controller
{
    private const DEFINITION = [
        'table' => 'production_managers',
        'model' => 'ProductionManager',
        'title' => 'PM / Supervisor',
        'children' => [
            0 => [
                0 => 'lines',
                1 => 'production_manager_id',
            ],
        ],
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function index(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-pm';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = ProductionManager::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('name', 'like', "%{$q}%");
                    $search->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? ProductionManager::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-pm', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function pmMain(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-pm';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = ProductionManager::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('name', 'like', "%{$q}%");
                    $search->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? ProductionManager::find($request->query('edit')) : null;

        return view('pages.master-data-setup.pm-main', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        ProductionManager::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = ProductionManager::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = ProductionManager::findOrFail($request->route('id'));

        if (DB::table('lines')->where('production_manager_id', $row->id)->exists()) {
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
        $headers = ['name', 'phone'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'production_managers.csv');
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
                    ProductionManager::create($this->validated($row));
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
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
        ], [], [
            'name' => 'Name',
            'phone' => 'Phone',
        ])->validate();
    }
}
