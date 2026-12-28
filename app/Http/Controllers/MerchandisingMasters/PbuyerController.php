<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\Pbuyer;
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

class PbuyerController extends Controller
{
    private const DEFINITION = [
        'table' => 'pbuyers',
        'model' => 'Pbuyer',
        'title' => 'Buyer',
        'children' => [
            0 => [
                0 => 'buyer_depts',
                1 => 'pbuyer_id',
            ],
            1 => [
                0 => 'seasons',
                1 => 'pbuyer_id',
            ],
        ],
        'fields' => [
            'no' => [
                'label' => 'Buyer No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'short_name' => [
                'label' => 'Buyer',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'name' => [
                'label' => 'Buyer Name',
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
        $page = 'Merchandising-Masters/masters-kind-pbuyer';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Pbuyer::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('no', 'like', "%{$q}%");
                    $search->orWhere('short_name', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? Pbuyer::find($request->query('edit')) : null;

        return view('pages.merchandising-masters.masters-kind-pbuyer', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): JsonResponse
    {
        Pbuyer::create($this->validated($request->all()));

        return response()->json(['message' => 'Created Successfully!']);
    }

    public function update(Request $request): JsonResponse
    {
        $row = Pbuyer::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return response()->json(['message' => 'Updated Successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $row = Pbuyer::findOrFail($request->route('id'));

        if (DB::table('buyer_depts')->where('pbuyer_id', $row->id)->exists()) {
            return response()->json(['message' => 'Delete kora jabe na: buyer_depts table-e eta use hocche.'], 422);
        }

        if (DB::table('seasons')->where('pbuyer_id', $row->id)->exists()) {
            return response()->json(['message' => 'Delete kora jabe na: seasons table-e eta use hocche.'], 422);
        }

        try {
            $row->delete();
        } catch (QueryException) {
            return response()->json(['message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['message' => 'Deleted Successfully!']);
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['no', 'short_name', 'name', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers) . "\n";
        }, 'pbuyers.csv');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn(string $heading): string => trim($heading, " \u{FEFF}"), fgetcsv($handle, escape: '') ?: []);

        DB::transaction(function () use ($handle, $headers): void {
            $line = 1;
            while (($cells = fgetcsv($handle, escape: '')) !== false) {
                $line++;
                if (count($cells) !== count($headers)) {
                    continue;
                }

                $row = array_combine($headers, $cells);

                try {
                    Pbuyer::create($this->validated($row));
                } catch (ValidationException $exception) {
                    throw ValidationException::withMessages(['file' => "Line {$line}: " . $exception->getMessage()]);
                }
            }
        });
        fclose($handle);

        return back()->with('ok', 'Imported.');
    }

    private function validated(array $input, ?int $id = null): array
    {
        return Validator::make($input, [
            'no' => ['required', 'string', 'max:255', Rule::unique('pbuyers', 'no')->ignore($id)],
            'short_name' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'no' => 'Buyer No',
            'short_name' => 'Buyer',
            'name' => 'Buyer Name',
            'is_active' => 'Active',
        ])->validate();
    }
}
