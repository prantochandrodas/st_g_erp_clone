@verbatim
@endverbatim
@php
    $title = 'Company / Factory';
    $options = [];
    $fields = [
        'code' => ['label' => 'Code', 'type' => 'text', 'required' => true],
        'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
        'company_no' => ['label' => 'Company No', 'type' => 'text', 'required' => false],
        'day_start' => ['label' => 'Day starts', 'type' => 'text', 'required' => false],
        'lunch_break' => ['label' => 'Lunch break', 'type' => 'text', 'required' => false],
        'is_active' => ['label' => 'Active', 'type' => 'bool', 'required' => false],
    ];
@endphp
<style>
    .md { padding: 14px; color: #0f172a; }
    .md-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px; margin-bottom: 12px; overflow-x: auto; }
    .md-tabs a { display: inline-block; padding: 6px 12px; margin: 2px; border-radius: 8px; background: #f1f5f9; color: #0f172a; text-decoration: none; font-size: 13px; }
    .md-tabs a.on { background: #4f46e5; color: #fff; }
    .md-form { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; align-items: end; }
    .md label { font-size: 12px; font-weight: 700; display: block; }
    .md input, .md select { width: 100%; min-height: 36px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 8px; font-weight: 400; }
    .md button, .md .md-btn { border: 0; border-radius: 8px; background: #111; color: #fff; padding: 8px 14px; font-weight: 700; font-size: 13px; text-decoration: none; }
    .md table { width: 100%; font-size: 13px; }
    .md th, .md td { padding: 8px; border-bottom: 1px solid #eef2f7; white-space: nowrap; }
    .md form.in { display: inline; }
</style>
@php($permUser = auth()->user())
@php($canCreate = $permUser->canMenu($page, 'create'))
@php($canEdit = $permUser->canMenu($page, 'edit'))
@php($canDelete = $permUser->canMenu($page, 'delete'))
@php($canTemplate = $permUser->canMenu($page, 'template'))
@php($canImport = $permUser->canMenu($page, 'import'))
@php($isSetupModalPage = true)
<main class="content md">
    <nav class="md-card md-tabs">
        <a href="/Master-Data-Setup/masters-kind-factory" class="{{ $page === 'Master-Data-Setup/masters-kind-factory' ? 'on' : '' }}">Company / Factory</a>
        <a href="/Master-Data-Setup/masters-kind-floor" class="{{ $page === 'Master-Data-Setup/masters-kind-floor' ? 'on' : '' }}">Floor</a>
        <a href="/Master-Data-Setup/masters-kind-pm" class="{{ $page === 'Master-Data-Setup/masters-kind-pm' ? 'on' : '' }}">PM / Supervisor</a>
        <a href="/Master-Data-Setup/masters-kind-line" class="{{ $page === 'Master-Data-Setup/masters-kind-line' ? 'on' : '' }}">Sewing Line</a>
        <a href="/Master-Data-Setup/masters-kind-buyer" class="{{ $page === 'Master-Data-Setup/masters-kind-buyer' ? 'on' : '' }}">Buyer</a>
        <a href="/Master-Data-Setup/masters-kind-item" class="{{ $page === 'Master-Data-Setup/masters-kind-item' ? 'on' : '' }}">Item</a>
        <a href="/Master-Data-Setup/masters-kind-merchandiser" class="{{ $page === 'Master-Data-Setup/masters-kind-merchandiser' ? 'on' : '' }}">Merchandiser</a>
        <a href="/Master-Data-Setup/masters-kind-cost" class="{{ $page === 'Master-Data-Setup/masters-kind-cost' ? 'on' : '' }}">CPM &amp; Working Hour</a>
        <a href="/Master-Data-Setup/masters-kind-defaults" class="{{ $page === 'Master-Data-Setup/masters-kind-defaults' ? 'on' : '' }}">Production Defaults</a>
        <a href="/Master-Data-Setup/capacity-employees" class="{{ $page === 'Master-Data-Setup/capacity-employees' ? 'on' : '' }}">Employee</a>
    </nav>

    @if (session('ok')) <div class="md-card" role="status" style="color:#047857">{{ session('ok') }}</div> @endif
    @if ($errors->any()) <div class="md-card" role="alert" style="color:#b91c1c">{{ $errors->first() }}</div> @endif

    @if ($canCreate || $canEdit)
        @if ($isSetupModalPage)
            <section class="md-card md-setup-actions">
                @if (($edit && $canEdit) || (! $edit && $canCreate))
                <button type="button" id="openSetupModal">{{ $edit ? 'Edit '.$title : 'Add '.$title }}</button>
                @endif
            </section>
            <dialog class="md-setup-modal" id="setupModal" aria-labelledby="setupModalTitle">
                <section class="md-card">
                    <div class="md-setup-modal-heading">
                        <h5 id="setupModalTitle">{{ $edit ? 'Edit' : 'Add' }} {{ $title }}</h5>
                        <button type="button" class="md-setup-close" aria-label="Close" data-close-setup-modal>&times;</button>
                    </div>
                    <form method="post" class="md-form" action="{{ $edit ? route('master-data-setup.masters-kind-factory.update', $edit->id) : route('master-data-setup.masters-kind-factory.store') }}">
                        @csrf
                        @if ($edit) @method('PUT') @endif
                        @foreach ($fields as $name => $f)
                            @php($value = old($name, $edit ? $edit->$name : ($f['type'] === 'bool' ? 1 : '')))
                            <label>{{ $f['label'] }}{{ $f['required'] ? ' *' : '' }}
                                @if ($f['type'] === 'bool')
                                    <select name="{{ $name }}"><option value="1" @selected($value)>Yes</option><option value="0" @selected(! $value)>No</option></select>
                                @elseif (isset($options[$name]))
                                    <select name="{{ $name }}" @required($f['required'])>
                                        <option value="">Select {{ $f['label'] }}</option>
                                        @foreach ($options[$name] as $id => $label)
                                            <option value="{{ $id }}" @selected((string) $value === (string) $id)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="{{ $f['type'] }}" name="{{ $name }}" value="{{ $value }}" @required($f['required']) @if ($f['type'] === 'number') step="any" @endif>
                                @endif
                            </label>
                        @endforeach
                        <div class="md-setup-modal-actions">
                            <button>{{ $edit ? 'Save changes' : 'Add' }}</button>
                            <button type="button" class="md-setup-cancel" data-close-setup-modal>Cancel</button>
                        </div>
                    </form>
                </section>
            </dialog>
            <style>
                .md-setup-actions { display: flex; justify-content: flex-end; padding: 8px 10px; margin-bottom: 8px; }
                .md-setup-actions button { padding: 6px 10px; font-size: 12px; }
                .md-setup-modal { width: min(760px, calc(100% - 32px)); max-width: none; padding: 0; border: 0; border-radius: 12px; color: #0f172a; }
                .md-setup-modal::backdrop { background: rgb(15 23 42 / 48%); backdrop-filter: blur(2px); }
                .md-setup-modal .md-card { margin: 0; overflow: visible; }
                .md-setup-modal-heading, .md-setup-modal-actions { display: flex; align-items: center; gap: 10px; }
                .md-setup-modal-heading { justify-content: space-between; margin-bottom: 16px; }
                .md-setup-modal-heading h5 { margin: 0; }
                .md-setup-modal .md-form { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
                .md-setup-modal .md-setup-close { padding: 2px 9px; font-size: 22px; line-height: 1.2; }
                .md-setup-modal-actions { justify-content: flex-start; }
                .md-setup-modal-actions button { min-width: 74px; }
                .md-setup-modal .md-setup-cancel { background: #64748b; }
                .md table a.md-edit-btn { display: inline-block; margin-right: 4px; padding: 5px 10px; border-radius: 7px; background: #111; color: #fff; font-size: 12px; font-weight: 700; line-height: 1.4; text-decoration: none; }
                .md table a.md-edit-btn:hover { background: #000; }
                @media (max-width: 520px) { .md-setup-modal .md-form { grid-template-columns: 1fr; } }
            </style>
            <script>
                (() => {
                    const modal = document.getElementById('setupModal');
                    const openButton = document.getElementById('openSetupModal');

                    if (!modal || !openButton) return;

                    openButton.addEventListener('click', () => modal.showModal());
                    modal.querySelectorAll('[data-close-setup-modal]').forEach((button) => {
                        button.addEventListener('click', () => modal.close());
                    });
                    modal.addEventListener('click', (event) => {
                        if (event.target === modal) modal.close();
                    });

                    @if ($edit || request()->boolean('create') || $errors->any())
                        modal.showModal();
                    @endif
                })();
            </script>
        @else
        <section class="md-card">
            <h5>{{ $edit ? 'Edit' : 'Add' }} {{ $title }}</h5>
            <form method="post" class="md-form" action="{{ $edit ? route('master-data-setup.masters-kind-factory.update', $edit->id) : route('master-data-setup.masters-kind-factory.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                @foreach ($fields as $name => $f)
                    @php($value = old($name, $edit ? $edit->$name : ($f['type'] === 'bool' ? 1 : '')))
                    <label>{{ $f['label'] }}{{ $f['required'] ? ' *' : '' }}
                        @if ($f['type'] === 'bool')
                            <select name="{{ $name }}"><option value="1" @selected($value)>Yes</option><option value="0" @selected(! $value)>No</option></select>
                        @elseif (isset($options[$name]))
                            <select name="{{ $name }}" @required($f['required'])>
                                <option value="">—</option>
                                @foreach ($options[$name] as $id => $label)
                                    <option value="{{ $id }}" @selected((string) $value === (string) $id)>{{ $label }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ $f['type'] }}" name="{{ $name }}" value="{{ $value }}" @required($f['required']) @if ($f['type'] === 'number') step="any" @endif>
                        @endif
                    </label>
                @endforeach
                <div><button>{{ $edit ? 'Save changes' : 'Add' }}</button> @if ($edit) <a href="/{{ $page }}">Cancel</a> @endif</div>
            </form>
        </section>
        @endif
    @endif

    @if ($canTemplate || $canImport)
        <section class="md-card">
            @if ($canTemplate)
            <a class="md-btn" href="{{ route('master-data-setup.masters-kind-factory.template') }}">Download template</a>
            @endif
            @if ($canImport)
            <form method="post" action="{{ route('master-data-setup.masters-kind-factory.import') }}" enctype="multipart/form-data" class="in">
                @csrf
                <input type="file" name="file" accept=".csv" required style="width:auto">
                <button>Import CSV</button>
            </form>
            @endif
        </section>
    @endif

    <section class="md-card">
        <form method="get" action="/{{ $page }}" style="max-width:320px"><input type="search" name="q" value="{{ $q }}" placeholder="Search..."></form>
        <table>
            <thead><tr><th>ID</th>@foreach ($fields as $f)<th>{{ $f['label'] }}</th>@endforeach<th>Actions</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        @foreach ($fields as $name => $f)
                            <td>{{ $f['type'] === 'bool' ? ($row->$name ? 'Yes' : 'No') : (isset($options[$name]) ? ($options[$name][$row->$name] ?? '—') : $row->$name) }}</td>
                        @endforeach
                        <td>
                            @if ($canEdit)
                                <a class="{{ $isSetupModalPage ? 'md-edit-btn' : '' }}" href="{{ route('master-data-setup.masters-kind-factory.edit', $row->id) }}">Edit</a>
                            @endif
                            @if ($canDelete)
                                <form method="post" action="{{ route('master-data-setup.masters-kind-factory.destroy', $row->id) }}" class="in" onsubmit="return confirm('Delete korben?')">@csrf @method('DELETE')<button style="background:#b91c1c">Delete</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($fields) + 2 }}">Kono record nei.</td></tr>
                @endforelse
            </tbody>
        </table>
        <p>Total {{ $rows->total() }} records · Page {{ $rows->currentPage() }} / {{ $rows->lastPage() }}
            @if ($rows->previousPageUrl()) <a href="{{ $rows->previousPageUrl() }}">← Previous</a> @endif
            @if ($rows->hasMorePages()) <a href="{{ $rows->nextPageUrl() }}">Next →</a> @endif
        </p>
    </section>
</main>

@verbatim
@endverbatim
