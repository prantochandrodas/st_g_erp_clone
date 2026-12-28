@extends('layouts.app')

@section('title')
    @verbatim
        Master Data Setup — Company · ST G-ERP
    @endverbatim
@endsection

@section('head')
    @verbatim
        <link href="/assets/vendor/bootstrap/bootstrap-grid.min.css" rel="stylesheet" />
        <link href="/assets/vendor/bootstrap/bootstrap-utilities.min.css" rel="stylesheet" />
        <link href="/assets/css/app.css" rel="stylesheet" />
        <link href="/assets/css/report-premium.css" rel="stylesheet" />
        <link href="/assets/css/sec-reports.css" rel="stylesheet" />
        <link href="/assets/css/dash-pro.css" rel="stylesheet" />
        <link href="/assets/css/premium-ui.css" rel="stylesheet" />
        <link href="/assets/css/apple.css" rel="stylesheet" />
        <link href="/assets/css/studio.css" rel="stylesheet" />
        <link href="/assets/css/entry-clean.css" rel="stylesheet" />
        <link href="/assets/css/entry-pop.css" rel="stylesheet" />
        <link href="/assets/css/date-nav.css" rel="stylesheet" />
        <link href="/assets/css/theme.css" rel="stylesheet" />
        <script src="/assets/js/theme.js"></script>
        <script src="/assets/js/filter-keep.js"></script>
        <link href="/assets/css/ref-theme.css" rel="stylesheet" />
        <link href="/assets/fa/css/all.min.css" rel="stylesheet" />
        <link href="/assets/css/chrome.css" rel="stylesheet" />
        <link rel="stylesheet" href="/assets/css/copyright-footer.css">
        <link href="/assets/css/responsive.css" rel="stylesheet" />
    @endverbatim
@endsection

@section('content')
    @verbatim
        <div class="main">
            <header class="st-head no-print">



                <button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button>
                <div class="st-badge"><i class="fa-solid fa-table-columns"></i></div>
                <div class="st-title">
                    <h1>Master Data Setup — Company</h1><small>Demo data · as of 22-Dec-2026</small>
                </div>
                <div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button
                        data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy"
                        style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534"
                        title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal"
                        type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose"
                        type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet"
                        type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i
                        class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button
                    aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i
                        class="fa-solid fa-expand"></i></button>
                <div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a
                    class="st-btn" href="/Authentication/login"><i
                        class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print"
                    id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button
                    class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export
                        Excel</span></button>
            </header>
        @endverbatim
        <style>
            .md {
                padding: 14px;
                color: #0f172a;
            }

            .md-card {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 14px;
                margin-bottom: 12px;
                overflow-x: auto;
            }

            .md-tabs a {
                display: inline-block;
                padding: 6px 12px;
                margin: 2px;
                border-radius: 8px;
                background: #f1f5f9;
                color: #0f172a;
                text-decoration: none;
                font-size: 13px;
            }

            .md-tabs a.on {
                background: #4f46e5;
                color: #fff;
            }

            .md-form {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 10px;
                align-items: end;
            }

            .md label {
                font-size: 12px;
                font-weight: 700;
                display: block;
            }

            .md input,
            .md select {
                width: 100%;
                min-height: 36px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                padding: 4px 8px;
                font-weight: 400;
            }

            .md button,
            .md .md-btn {
                border: 0;
                border-radius: 8px;
                background: #111;
                color: #fff;
                padding: 8px 14px;
                font-weight: 700;
                font-size: 13px;
                text-decoration: none;
            }

            .md table {
                width: 100%;
                font-size: 13px;
            }

            .md th,
            .md td {
                padding: 8px;
                border-bottom: 1px solid #eef2f7;
                white-space: nowrap;
            }

            .md form.in {
                display: inline;
            }
        </style>
        @php($page = 'Merchandising-Masters/masters-kind-company')
        @php($canEdit = auth()->user()->canScreen(screen_for($page), 'edit'))
        <main class="content md">
            <nav class="md-card md-tabs">
                <a href="/Merchandising-Masters/masters-kind-accholder"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-accholder' ? 'on' : '' }}">A/C Holder</a>
                <a href="/Merchandising-Masters/masters-kind-pbuyer"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-pbuyer' ? 'on' : '' }}">Buyer</a>
                <a href="/Merchandising-Masters/masters-kind-buyerdept"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-buyerdept' ? 'on' : '' }}">Buyer Department</a>
                <a href="/Merchandising-Masters/masters-kind-company"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-company' ? 'on' : '' }}">Company</a>
                <a href="/Merchandising-Masters/masters-kind-currency"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-currency' ? 'on' : '' }}">Currency</a>
                <a href="/Merchandising-Masters/masters-kind-gmtitem"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-gmtitem' ? 'on' : '' }}">GMT Item</a>
                <a href="/Merchandising-Masters/masters-kind-localagent"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-localagent' ? 'on' : '' }}">Local Agent</a>
                <a href="/Merchandising-Masters/masters-kind-orderprocess"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-orderprocess' ? 'on' : '' }}">Order Process</a>
                <a href="/Merchandising-Masters/masters-kind-ordertype"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-ordertype' ? 'on' : '' }}">Order Type</a>
                <a href="/Merchandising-Masters/masters-kind-pack"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-pack' ? 'on' : '' }}">Pack Type</a>
                <a href="/Merchandising-Masters/masters-kind-payterm"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-payterm' ? 'on' : '' }}">Pay Term</a>
                <a href="/Merchandising-Masters/masters-kind-season"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-season' ? 'on' : '' }}">Season</a>
                <a href="/Merchandising-Masters/masters-kind-seasonyear"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-seasonyear' ? 'on' : '' }}">Season Year</a>
                <a href="/Merchandising-Masters/masters-kind-uom"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-uom' ? 'on' : '' }}">UOM</a>
                <a href="/Merchandising-Masters/masters-kind-washprocess"
                    class="{{ $page === 'Merchandising-Masters/masters-kind-washprocess' ? 'on' : '' }}">Wash Process</a>
            </nav>

            @if (session('ok'))
                <div class="md-card" role="status" style="color:#047857">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="md-card" role="alert" style="color:#b91c1c">{{ $errors->first() }}</div>
            @endif

            <div class="md-card" id="msg" hidden></div>

            @if ($canEdit)
                <div id="companyFormBox">
                    @include('pages.merchandising-masters.company-form', ['edit' => null])
                </div>
                <section class="md-card">
                    <a class="md-btn" href="/{{ $page }}/template">Download template</a>
                    <form method="post" action="/{{ $page }}/import" enctype="multipart/form-data"
                        class="in">
                        @csrf
                        <input type="file" name="file" accept=".csv" required style="width:auto">
                        <button>Import CSV</button>
                    </form>
                </section>
            @endif

            <section class="md-card">
                <table id="companyTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company No</th>
                            <th>Company Name</th>
                            <th>Alias</th>
                            <th>Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <style>
        .md .dataTables_wrapper input,
        .md .dataTables_wrapper select {
            width: auto;
        }

        .md .dataTables_wrapper {
            font-size: 13px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        $(function() {
            var baseUrl = '/Merchandising-Masters/masters-kind-company';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#companyFormBox').html();

            var table = $('#companyTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('merchandising-masters.masters-kind-company.getdata') }}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'no',
                        name: 'no'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'alias',
                        name: 'alias',
                        defaultContent: ''
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            function showMessage(text, ok) {
                $('#msg').text(text).css('color', ok ? '#047857' : '#b91c1c').prop('hidden', false);
            }

            function showError(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors;
                var message = errors ? Object.values(errors)[0][0] : (xhr.responseJSON && xhr.responseJSON.message);
                showMessage(message || 'Something went wrong!', false);
            }

            // Add + Update
            $(document).on('submit', '#companyForm', function(e) {
                e.preventDefault();

                $.ajax({
                    url: this.getAttribute('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        $('#companyFormBox').html(blankForm);
                        table.ajax.reload(null, false);
                        showMessage(response.message, true);
                    },
                    error: showError
                });
            });

            $(document).on('click', '.edit', function() {
                $.get(baseUrl + '/edit/' + $(this).data('id'), function(html) {
                    $('#companyFormBox').html(html);
                    window.scrollTo(0, 0);
                });
            });

            $(document).on('click', '#cancelEdit', function() {
                $('#companyFormBox').html(blankForm);
            });

            $(document).on('click', '.status-toggle', function() {
                $.ajax({
                    url: baseUrl + '/status/' + $(this).data('id'),
                    type: 'PUT',
                    data: {
                        _token: token
                    },
                    dataType: 'json',
                    success: function(response) {
                        table.ajax.reload(null, false);
                        showMessage(response.message, true);
                    },
                    error: showError
                });
            });

            $(document).on('submit', '.delete-form', function() {
                return confirm('Delete korben?');
            });
        });
    </script>
@endsection
