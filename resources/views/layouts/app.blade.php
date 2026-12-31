<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ST G-ERP')</title>
    <link rel="icon" type="image/png" href="/assets/images/brand/favicon.png">
    @hasSection('page')
        <link href="{{ asset('assets/vendor/bootstrap/bootstrap-grid.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/vendor/bootstrap/bootstrap-utilities.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/report-premium.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/sec-reports.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/dash-pro.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/premium-ui.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/apple.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/studio.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/entry-clean.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/entry-pop.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/date-nav.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet" />
        <script src="{{ asset('assets/js/theme.js') }}"></script>
        <script src="{{ asset('assets/js/filter-keep.js') }}"></script>
        <link href="{{ asset('assets/css/ref-theme.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/fa/css/all.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/chrome.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('assets/css/copyright-footer.css') }}">
        <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
        <link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/masters.css') }}" rel="stylesheet" />
    @else
        @yield('head')
    @endif
</head>

<body>
    <script>
        try {
            if (localStorage.getItem('sbHidden') === '1') document.body.classList.add('sb-hidden');
        } catch (e) {}
    </script>
    <div class="shell">
        @include('partials.sidebar')
        @hasSection('page')
            <div class="main">
                <header class="st-head no-print">
                    <button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i
                            class="fa-solid fa-bars"></i></button>
                    <div class="st-badge"><i class="fa-solid fa-table-columns"></i></div>
                    <div class="st-title">
                        <h1>@yield('heading')</h1><small>Demo data · as of 22-Dec-2026</small>
                    </div>
                    <div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo"
                            type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue"
                            type="button"></button><button data-t="navy" style="--c:#14284b" title="navy"
                            type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald"
                            type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal"
                            type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose"
                            type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet"
                            type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i
                            class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button
                        aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i
                            class="fa-solid fa-expand"></i></button>
                    <div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a
                        class="st-btn" href="/Authentication/login"><i
                            class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button
                        class="st-btn print" id="stPrint" type="button"><i
                            class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn"
                        id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export
                            Excel</span></button>
                </header>

                <main class="content md">
                    @if (session('ok'))
                        <div class="md-card" role="status" style="color:#047857">{{ session('ok') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="md-card" role="alert" style="color:#b91c1c">{{ $errors->first() }}</div>
                    @endif

                    <div class="md-card" id="msg" hidden></div>

                    @yield('page')
                </main>
            </div>
    </div>

    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/premium-ui.js') }}"></script>
    <script src="{{ asset('assets/js/head-colors.js') }}"></script>
    <script src="{{ asset('assets/js/chrome.js') }}"></script>
    @include('partials.footer')
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>
    @stack('scripts')
@else
    @yield('content')
    @endif
    <form id="logoutForm" method="post" action="{{ route('logout') }}" hidden>@csrf</form>
    <script>
        (function() {
            var box = document.querySelector('.st-user');
            if (box) {
                box.querySelector('i').textContent = {!! json_encode(mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)), JSON_HEX_TAG) !!};
                box.querySelector('b').textContent = @json(auth()->user()->name);
                box.querySelector('small').textContent = @json(auth()->user()->role->name);
            }
            document.addEventListener('click', function(e) {
                if (e.target.closest('a[href="/Authentication/login"]')) {
                    e.preventDefault();
                    document.getElementById('logoutForm').submit();
                }
            }, true);
            window.api = async function(method, url, body) {
                var res = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: body ? JSON.stringify(body) : undefined
                });
                var data = await res.json().catch(function() {
                    return {};
                });
                if (res.status === 403 && data.redirect) window.location.href = data.redirect;
                if (!res.ok) throw new Error(data.message || 'Request failed (' + res.status + ')');
                return data;
            };
        })();

        // AJAX request-e permission na thakle dashboard-e niye jabe
        if (window.jQuery) {
            jQuery(document).ajaxError(function(event, xhr) {
                if (xhr.status === 403 && xhr.responseJSON && xhr.responseJSON.redirect) {
                    window.location.href = xhr.responseJSON.redirect;
                }
            });
        }
    </script>
    @include('partials.permission-alert')
</body>

</html>
