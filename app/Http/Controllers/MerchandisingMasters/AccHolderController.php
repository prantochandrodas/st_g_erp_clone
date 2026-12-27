<?php

namespace App\Http\Controllers\MerchandisingMasters;

use App\Http\Controllers\Controller;
use App\Models\AccHolder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccHolderController extends Controller
{
    private const DEFINITION = [
        'table' => 'acc_holders',
        'model' => 'AccHolder',
        'title' => 'A/C Holder',
        'children' => [
            0 => [
                0 => 'buyer_depts',
                1 => 'acc_holder_id',
            ],
        ],
        'fields' => [
            'no' => [
                'label' => 'A/C Holder No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'A/C Holder',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'job_title' => [
                'label' => 'Job Title',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'department' => [
                'label' => 'Department',
                'type' => 'text',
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
        $page = 'Merchandising-Masters/masters-kind-accholder';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = AccHolder::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('no', 'like', "%{$q}%");
                    $search->orWhere('name', 'like', "%{$q}%");
                    $search->orWhere('job_title', 'like', "%{$q}%");
                    $search->orWhere('department', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? AccHolder::find($request->query('edit')) : null;

        return view('pages.merchandising-masters.masters-kind-accholder', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        AccHolder::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = AccHolder::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = AccHolder::findOrFail($request->route('id'));

        if (DB::table('buyer_depts')->where('acc_holder_id', $row->id)->exists()) {
            return back()->withErrors('Delete kora jabe na: buyer_depts table-e eta use hocche.');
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
        $headers = ['no', 'name', 'job_title', 'department', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'acc_holders.csv');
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
                    AccHolder::create($this->validated($row));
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
            'no' => ['required', 'string', 'max:255', Rule::unique('acc_holders', 'no')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'no' => 'A/C Holder No',
            'name' => 'A/C Holder',
            'job_title' => 'Job Title',
            'department' => 'Department',
            'is_active' => 'Active',
        ])->validate();
    }
}
