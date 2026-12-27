@extends('layouts.app')

@section('title')
@verbatim
Master Data Setup — Buyer List (Master) · ST G-ERP
@endverbatim
@endsection

@section('head')
@verbatim
<link href="/assets/vendor/bootstrap/bootstrap-grid.min.css" rel="stylesheet"/>
<link href="/assets/vendor/bootstrap/bootstrap-utilities.min.css" rel="stylesheet"/>
<link href="/assets/css/app.css" rel="stylesheet"/>
<link href="/assets/css/report-premium.css" rel="stylesheet"/>
<link href="/assets/css/sec-reports.css" rel="stylesheet"/>
<link href="/assets/css/dash-pro.css" rel="stylesheet"/>
<link href="/assets/css/premium-ui.css" rel="stylesheet"/>
<link href="/assets/css/apple.css" rel="stylesheet"/>
<link href="/assets/css/studio.css" rel="stylesheet"/>
<link href="/assets/css/entry-clean.css" rel="stylesheet"/>
<link href="/assets/css/entry-pop.css" rel="stylesheet"/>
<link href="/assets/css/date-nav.css" rel="stylesheet"/>
<link href="/assets/css/theme.css" rel="stylesheet"/>
<script src="/assets/js/theme.js"></script>
<script src="/assets/js/filter-keep.js"></script>
<link href="/assets/css/ref-theme.css" rel="stylesheet"/><link href="/assets/fa/css/all.min.css" rel="stylesheet"/><link href="/assets/css/chrome.css" rel="stylesheet"/><link rel="stylesheet" href="/assets/css/copyright-footer.css">
<link href="/assets/css/responsive.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Master Data Setup — Buyer List (Master)</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
@endverbatim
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
@php($canEdit = auth()->user()->canScreen(screen_for($page), 'edit'))
@php($isSetupModalPage = false)
<main class="content md">
    <nav class="md-card md-tabs">
        <a href="/Merchandising-Masters/masters-kind-accholder" class="{{ $page === 'Merchandising-Masters/masters-kind-accholder' ? 'on' : '' }}">A/C Holder</a>
        <a href="/Merchandising-Masters/masters-kind-pbuyer" class="{{ $page === 'Merchandising-Masters/masters-kind-pbuyer' ? 'on' : '' }}">Buyer</a>
        <a href="/Merchandising-Masters/masters-kind-buyerdept" class="{{ $page === 'Merchandising-Masters/masters-kind-buyerdept' ? 'on' : '' }}">Buyer Department</a>
        <a href="/Merchandising-Masters/masters-kind-company" class="{{ $page === 'Merchandising-Masters/masters-kind-company' ? 'on' : '' }}">Company</a>
        <a href="/Merchandising-Masters/masters-kind-currency" class="{{ $page === 'Merchandising-Masters/masters-kind-currency' ? 'on' : '' }}">Currency</a>
        <a href="/Merchandising-Masters/masters-kind-gmtitem" class="{{ $page === 'Merchandising-Masters/masters-kind-gmtitem' ? 'on' : '' }}">GMT Item</a>
        <a href="/Merchandising-Masters/masters-kind-localagent" class="{{ $page === 'Merchandising-Masters/masters-kind-localagent' ? 'on' : '' }}">Local Agent</a>
        <a href="/Merchandising-Masters/masters-kind-orderprocess" class="{{ $page === 'Merchandising-Masters/masters-kind-orderprocess' ? 'on' : '' }}">Order Process</a>
        <a href="/Merchandising-Masters/masters-kind-ordertype" class="{{ $page === 'Merchandising-Masters/masters-kind-ordertype' ? 'on' : '' }}">Order Type</a>
        <a href="/Merchandising-Masters/masters-kind-pack" class="{{ $page === 'Merchandising-Masters/masters-kind-pack' ? 'on' : '' }}">Pack Type</a>
        <a href="/Merchandising-Masters/masters-kind-payterm" class="{{ $page === 'Merchandising-Masters/masters-kind-payterm' ? 'on' : '' }}">Pay Term</a>
        <a href="/Merchandising-Masters/masters-kind-season" class="{{ $page === 'Merchandising-Masters/masters-kind-season' ? 'on' : '' }}">Season</a>
        <a href="/Merchandising-Masters/masters-kind-seasonyear" class="{{ $page === 'Merchandising-Masters/masters-kind-seasonyear' ? 'on' : '' }}">Season Year</a>
        <a href="/Merchandising-Masters/masters-kind-uom" class="{{ $page === 'Merchandising-Masters/masters-kind-uom' ? 'on' : '' }}">UOM</a>
        <a href="/Merchandising-Masters/masters-kind-washprocess" class="{{ $page === 'Merchandising-Masters/masters-kind-washprocess' ? 'on' : '' }}">Wash Process</a>
    </nav>

    @if (session('ok')) <div class="md-card" role="status" style="color:#047857">{{ session('ok') }}</div> @endif
    @if ($errors->any()) <div class="md-card" role="alert" style="color:#b91c1c">{{ $errors->first() }}</div> @endif

    @if ($canEdit)
        @if ($isSetupModalPage)
            <section class="md-card md-setup-actions">
                <button type="button" id="openSetupModal">{{ $edit ? 'Edit '.$def['title'] : 'Add '.$def['title'] }}</button>
            </section>
            <dialog class="md-setup-modal" id="setupModal" aria-labelledby="setupModalTitle">
                <section class="md-card">
                    <div class="md-setup-modal-heading">
                        <h5 id="setupModalTitle">{{ $edit ? 'Edit' : 'Add' }} {{ $def['title'] }}</h5>
                        <button type="button" class="md-setup-close" aria-label="Close" data-close-setup-modal>&times;</button>
                    </div>
                    <form method="post" class="md-form" action="/{{ $page }}{{ $edit ? '/'.$edit->id : '' }}">
                        @csrf
                        @if ($edit) @method('PUT') @endif
                        @foreach ($def['fields'] as $name => $f)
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

                    @if ($edit || $errors->any())
                        modal.showModal();
                    @endif
                })();
            </script>
        @else
        <section class="md-card">
            <h5>{{ $edit ? 'Edit' : 'Add' }} {{ $def['title'] }}</h5>
            <form method="post" class="md-form" action="/{{ $page }}{{ $edit ? '/'.$edit->id : '' }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                @foreach ($def['fields'] as $name => $f)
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
        <section class="md-card">
            <a class="md-btn" href="/{{ $page }}/template">Download template</a>
            <form method="post" action="/{{ $page }}/import" enctype="multipart/form-data" class="in">
                @csrf
                <input type="file" name="file" accept=".csv" required style="width:auto">
                <button>Import CSV</button>
            </form>
        </section>
    @endif

    <section class="md-card">
        <form method="get" action="/{{ $page }}" style="max-width:320px"><input type="search" name="q" value="{{ $q }}" placeholder="Search..."></form>
        <table>
            <thead><tr><th>ID</th>@foreach ($def['fields'] as $f)<th>{{ $f['label'] }}</th>@endforeach<th>Actions</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        @foreach ($def['fields'] as $name => $f)
                            <td>{{ $f['type'] === 'bool' ? ($row->$name ? 'Yes' : 'No') : (isset($options[$name]) ? ($options[$name][$row->$name] ?? '—') : $row->$name) }}</td>
                        @endforeach
                        <td>
                            @if ($canEdit)
                                <a class="{{ $isSetupModalPage ? 'md-edit-btn' : '' }}" href="/{{ $page }}?edit={{ $row->id }}">Edit</a>
                                <form method="post" action="/{{ $page }}/{{ $row->id }}" class="in" onsubmit="return confirm('Delete korben?')">@csrf @method('DELETE')<button style="background:#b91c1c">Delete</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($def['fields']) + 2 }}">Kono record nei.</td></tr>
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
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
