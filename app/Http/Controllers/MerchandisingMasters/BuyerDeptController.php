<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\BuyerDept;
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

class BuyerDeptController extends Controller
{
    private const DEFINITION = [
        'table' => 'buyer_depts',
        'model' => 'BuyerDept',
        'title' => 'Buyer Department',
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
                'label' => 'Dept No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Buyer Dept.',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'dept_code' => [
                'label' => 'Dept. Code',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'acc_holder_id' => [
                'label' => 'A/C Holder',
                'type' => 'select',
                'required' => false,
                'options' => 'acc_holders',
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
        $page = 'Merchandising-Masters/masters-kind-buyerdept';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = BuyerDept::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('no', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('dept_code', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [
            'pbuyer_id' => DB::table('pbuyers')->orderBy('name')->pluck('name', 'id')->all(),
            'acc_holder_id' => DB::table('acc_holders')->orderBy('name')->pluck('name', 'id')->all(),
        ];

        $edit = $request->query('edit') ? BuyerDept::find($request->query('edit')) : null;

        return view('pages.merchandising-masters.masters-kind-buyerdept', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): JsonResponse
    {
        BuyerDept::create($this->validated($request->all()));

        return response()->json(['message' => 'Created Successfully!']);
    }

    public function update(Request $request): JsonResponse
    {
        $row = BuyerDept::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return response()->json(['message' => 'Updated Successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $row = BuyerDept::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return response()->json(['message' => 'Delete kora jabe na: record-ta onno jaygay use hocche.'], 422);
        }

        return response()->json(['message' => 'Deleted Successfully!']);
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['pbuyer_id', 'no', 'name', 'dept_code', 'acc_holder_id', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'buyer_depts.csv');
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

                if (! empty($row['acc_holder_id'])) {
                    $row['acc_holder_id'] = DB::table('acc_holders')->where('name', $row['acc_holder_id'])->value('id') ?? 0;
                }

                try {
                    BuyerDept::create($this->validated($row));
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
            'dept_code' => ['nullable', 'string', 'max:255'],
            'acc_holder_id' => ['nullable', Rule::exists('acc_holders', 'id')],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'pbuyer_id' => 'Buyer',
            'no' => 'Dept No',
            'name' => 'Buyer Dept.',
            'dept_code' => 'Dept. Code',
            'acc_holder_id' => 'A/C Holder',
            'is_active' => 'Active',
        ])->validate();
    }
}
