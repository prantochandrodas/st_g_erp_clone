<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\Season;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeasonController extends Controller
{
    private const DEFINITION = [
        'table' => 'seasons',
        'model' => 'Season',
        'title' => 'Season',
        'children' => [
        ],
        'fields' => [
            'pbuyer_id' => [
                'label' => 'Buyer',
                'type' => 'select',
                'required' => false,
                'options' => 'pbuyers',
            ],
            'no' => [
                'label' => 'Season No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Season',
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
        $page = 'Merchandising-Masters/masters-kind-season';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Season::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('no', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'pbuyer_id' => DB::table('pbuyers')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? Season::find($request->query('edit')) : null;

        return view('pages.merchandising-masters.masters-kind-season', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): JsonResponse
    {
        Season::create($this->validated($request->all()));

        return response()->json(['message' => 'Created Successfully!']);
    }

    public function update(Request $request): JsonResponse
    {
        $row = Season::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return response()->json(['message' => 'Updated Successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $row = Season::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return response()->json(['message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['message' => 'Deleted Successfully!']);
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['pbuyer_id', 'no', 'name', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'seasons.csv');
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

                if (! empty($row['pbuyer_id'])) {
                    $row['pbuyer_id'] = DB::table('pbuyers')->where('name', $row['pbuyer_id'])->value('id') ?? 0;
                }

                try {
                    Season::create($this->validated($row));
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
            'pbuyer_id' => ['nullable', Rule::exists('pbuyers', 'id')],
            'no' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'pbuyer_id' => 'Buyer',
            'no' => 'Season No',
            'name' => 'Season',
            'is_active' => 'Active',
        ])->validate();
    }
}
