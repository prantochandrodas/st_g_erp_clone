<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\CpmRate;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CpmRateController extends Controller
{
    private const DEFINITION = [
        'table' => 'cpm_rates',
        'model' => 'CpmRate',
        'title' => 'CPM & Working Hour',
        'children' => [
        ],
        'fields' => [
            'factory_id' => [
                'label' => 'Factory',
                'type' => 'select',
                'required' => true,
                'options' => 'factories',
            ],
            'effective_from' => [
                'label' => 'Effective From',
                'type' => 'date',
                'required' => true,
                'options' => null,
            ],
            'cpm' => [
                'label' => 'CPM (USD/min)',
                'type' => 'number',
                'required' => true,
                'options' => null,
            ],
            'regular_hours' => [
                'label' => 'Regular Hours',
                'type' => 'number',
                'required' => true,
                'options' => null,
            ],
        ],
    ];

    public function index(Request $request): View
    {
        $page = 'Master-Data-Setup/masters-kind-cost';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = CpmRate::query()
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'factory_id' => DB::table('factories')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? CpmRate::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-cost', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        CpmRate::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = CpmRate::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = CpmRate::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['factory_id', 'effective_from', 'cpm', 'regular_hours'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'cpm_rates.csv');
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
                    CpmRate::create($this->validated($row));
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
            'effective_from' => ['required', 'date'],
            'cpm' => ['required', 'numeric'],
            'regular_hours' => ['required', 'numeric'],
        ], [], [
            'factory_id' => 'Factory',
            'effective_from' => 'Effective From',
            'cpm' => 'CPM (USD/min)',
            'regular_hours' => 'Regular Hours',
        ])->validate();
    }
}
