<?php

namespace App\Http\Controllers\MasterDataSetup;

use App\Http\Controllers\Controller;
use App\Models\Merchandiser;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MerchandiserController extends Controller
{
    private const DEFINITION = [
        'table' => 'merchandisers',
        'model' => 'Merchandiser',
        'title' => 'Merchandiser',
        'children' => [
        ],
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'user_no' => [
                'label' => 'User No',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'user_name' => [
                'label' => 'User Name',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'emp_id' => [
                'label' => 'Emp ID',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'designation' => [
                'label' => 'Designation',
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
            'acc_holder' => [
                'label' => 'A/C Holder',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'email' => [
                'label' => 'Email',
                'type' => 'email',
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
        $page = 'Master-Data-Setup/masters-kind-merchandiser';
        $def = self::DEFINITION;
        $q = trim((string) $request->query('q', ''));

        $rows = Merchandiser::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($search) use ($q): void {
                    $search->where('name', 'like', "%{$q}%");
                    $search->orWhere('user_no', 'like', "%{$q}%");
                    $search->orWhere('user_name', 'like', "%{$q}%");
                    $search->orWhere('emp_id', 'like', "%{$q}%");
                    $search->orWhere('designation', 'like', "%{$q}%");
                    $search->orWhere('department', 'like', "%{$q}%");
                    $search->orWhere('acc_holder', 'like', "%{$q}%");
                    $search->orWhere('phone', 'like', "%{$q}%");
                    $search->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $options = [];

        $edit = $request->query('edit') ? Merchandiser::find($request->query('edit')) : null;

        return view('pages.master-data-setup.masters-kind-merchandiser', compact('page', 'def', 'rows', 'options', 'edit', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        Merchandiser::create($this->validated($request->all()));

        return back()->with('ok', 'Saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $row = Merchandiser::findOrFail($request->route('id'));
        $row->update($this->validated($request->all(), $row->id));

        return redirect($request->route('back'))->with('ok', 'Changes saved.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $row = Merchandiser::findOrFail($request->route('id'));

        try {
            $row->delete();
        } catch (QueryException) {
            return back()->withErrors('Delete kora jabe na: record-ta onno jaygay use hocche.');
        }

        return back()->with('ok', 'Deleted.');
    }

    public function template(Request $request): StreamedResponse
    {
        $headers = ['name', 'user_no', 'user_name', 'emp_id', 'designation', 'department', 'acc_holder', 'phone', 'email', 'is_active'];

        return response()->streamDownload(function () use ($headers): void {
            echo implode(',', $headers)."\n";
        }, 'merchandisers.csv');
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
                    Merchandiser::create($this->validated($row));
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
            'user_no' => ['nullable', 'string', 'max:255'],
            'user_name' => ['nullable', 'string', 'max:255'],
            'emp_id' => ['nullable', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'acc_holder' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'Name',
            'user_no' => 'User No',
            'user_name' => 'User Name',
            'emp_id' => 'Emp ID',
            'designation' => 'Designation',
            'department' => 'Department',
            'acc_holder' => 'A/C Holder',
            'phone' => 'Phone',
            'email' => 'Email',
            'is_active' => 'Active',
        ])->validate();
    }
}
