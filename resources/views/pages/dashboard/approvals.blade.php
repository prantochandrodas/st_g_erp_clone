@extends('layouts.app')

@section('title')
@verbatim
Approval Center · ST G-ERP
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
<link href="/assets/css/approvals.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Approval Center</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="ap-bar no-print"><select aria-label="Company"><option>Both companies</option></select><select aria-label="Orders"><option>All orders (with old system)</option></select><select id="ap-at" aria-label="Current step"><option value="">All of them</option></select><input id="ap-q" type="search" placeholder="Job No / Style / Buyer" aria-label="Search"><button class="ap-btn" id="ap-show" type="button">Show</button><a class="ap-btn" href="/Management-MIS/approvals-limits">Approval limits</a><span class="ap-legend"><span><i class="g"></i>done</span><span><i class="a"></i>waiting</span><span><i></i>not started</span><span><i class="n"></i>the order is here now</span></span><button class="ap-clear" id="ap-clear" type="button" hidden>📌 Filter kept · Clear</button></div><div class="ap-chips" id="ap-chips"></div><p class="ap-note">You are admin and “Admin full access” is on, so you see the button on every step. Under each button is the role that normally presses it. Each press runs that step’s own checks.</p><p class="ap-empty" id="ap-empty" hidden>No order matches this filter.</p><div class="box scroll"><table class="rt"><thead><tr><th>Job</th><th>Order</th><th>TNA</th><th>BOM</th><th>Budget</th><th>Fabric Est.</th><th>Acc. Est.</th><th>Booking</th></tr></thead><tbody><tr class="flt"><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td><td><input placeholder="filter"/></td></tr><tr><td><b>1871001</b><br/><small>PEPCO (POLAND)</small></td><td>not made</td><td>BOM Draft</td><td>not made</td><td><span class="pill amber">Just filled</span></td><td>not made</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td></tr><tr><td><b>1871002</b><br/><small>TAKKO</small></td><td><span class="pill amber">Just filled</span></td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td>1 Create Estimation</td><td>BOM Draft</td><td>not made</td><td>BOM Draft</td></tr><tr><td><b>1871003</b><br/><small>PEPCO (POLAND)</small></td><td><span class="pill amber">Just filled</span></td><td><span class="pill amber">Just filled</span></td><td>1 Create Estimation</td><td>BOM Draft</td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td>1 Create Estimation</td></tr><tr><td><b>1871004</b><br/><small>PULL&amp;BEAR</small></td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td><td>BOM Draft</td><td><span class="tag">✓ Submit</span> Approved</td><td>not made</td><td>BOM Draft</td></tr><tr><td><b>1871005</b><br/><small>NEW YORKER</small></td><td><span class="pill amber">Just filled</span></td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td>not made</td></tr><tr><td><b>1871006</b><br/><small>TAKKO</small></td><td>not made</td><td><span class="pill amber">Just filled</span></td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td><td>BOM Draft</td></tr><tr><td><b>1871007</b><br/><small>FASHION LINQ</small></td><td>BOM Draft</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="pill amber">Just filled</span></td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td><span class="tag">✓ Submit</span> Approved</td><td>not made</td></tr><tr><td><b>1871008</b><br/><small>PIAZZA ITALIA</small></td><td>BOM Draft</td><td>BOM Draft</td><td>1 Create Estimation</td><td>not made</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td></tr><tr><td><b>1871009</b><br/><small>TAKKO</small></td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="tag">✓ Submit</span> Approved</td><td>not made</td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td></tr><tr><td><b>1871010</b><br/><small>PULL&amp;BEAR</small></td><td>not made</td><td><span class="tag">✓ Submit</span> Approved</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td><span class="pill amber">Just filled</span></td><td>not made</td><td><span class="tag">✓ Submit</span> Approved</td></tr><tr><td><b>1871011</b><br/><small>AEQUO-TEX S.L</small></td><td><span class="pill amber">Just filled</span></td><td><span class="pill amber">Just filled</span></td><td><span class="tag">✓ Submit</span> Approved</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td></tr><tr><td><b>1871012</b><br/><small>DELTEX</small></td><td>BOM Draft</td><td>BOM Draft</td><td>1 Create Estimation</td><td>1 Create Estimation</td><td>BOM Draft</td><td>not made</td><td>1 Create Estimation</td></tr><tr><td><b>1871013</b><br/><small>DELTEX</small></td><td>1 Create Estimation</td><td><span class="pill amber">Just filled</span></td><td>not made</td><td><span class="pill amber">Just filled</span></td><td>BOM Draft</td><td><span class="tag">✓ Submit</span> Approved</td><td>BOM Draft</td></tr><tr><td><b>1871014</b><br/><small>PULL&amp;BEAR</small></td><td><span class="tag">✓ Submit</span> Approved</td><td>BOM Draft</td><td>1 Create Estimation</td><td><span class="tag">✓ Submit</span> Approved</td><td>BOM Draft</td><td>BOM Draft</td><td><span class="tag">✓ Submit</span> Approved</td></tr></tbody></table></div></main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
<script src="/assets/js/approvals.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
