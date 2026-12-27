<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\SeasonYear;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeasonYearController extends Controller
{
    private const DEFINITION = [
        'table' => 'season_years',
        'model' => 'SeasonYear',
        'title' => 'Season Year',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'Year No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Year',
                'type' => 'text',
                'required' => true,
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
        $page = 'Merchandising-Masters/masters-kind-seasonyear';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = SeasonYear::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('no', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? SeasonYear::find($request->query('edit')) : null;

        return view('pages.merchandising-masters.masters-kind-seasonyear', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        SeasonYear::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = SeasonYear::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = SeasonYear::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['no', 'name', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'season_years.csv');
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
                    SeasonYear::create($this->validated($row));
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
            'no' => ['required', 'string', 'max:255', Rule::unique('season_years', 'no')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'no' => 'Year No',
            'name' => 'Year',
            'is_active' => 'Active',
        ])->validate();
    }
}
