@extends('layouts.app')

@section('title')
@verbatim
Chart of Accounts · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Chart of Accounts</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">700</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">60</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">28</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">39,692</b></div></div>
<style>
.pk-only{display:none}
@media print{
  html.pk .pk-only{display:block}
  html.pk body{background:#fff;color:#111}
  html.pk .sidebar,html.pk .topbar,html.pk .no-print,html.pk .flash,html.pk nav.sis,html.pk .pk-hide,
  html.pk button,html.pk .btn,html.pk .pager,html.pk .pagination,html.pk .flt-kept{display:none!important}
  html.pk .main{margin:0!important;padding:0!important;width:auto!important}
  html.pk .content{padding:0!important;margin:0!important;max-width:none!important}
  html.pk .card,html.pk .card-b{border:0!important;box-shadow:none!important;padding:0!important;margin:0 0 4px!important;background:#fff!important}
  html.pk .tablewrap{max-height:none!important;overflow:visible!important}
  html.pk table{font-size:8.2pt!important;border-collapse:collapse!important;width:100%!important}
  html.pk table th,html.pk table td{padding:2px 4px!important;border:1px solid #b9c0c8!important;color:#111!important;background:#fff!important;
    position:static!important;box-shadow:none!important}
  html.pk table thead th{background:#eceff3!important;font-weight:700!important}
  html.pk thead{display:table-header-group}html.pk tr{break-inside:avoid;page-break-inside:avoid}
  html.pk a{color:#111!important;text-decoration:none!important}
  html.pk input,html.pk select,html.pk textarea{border:0!important;background:transparent!important;-webkit-appearance:none;appearance:none;
    box-shadow:none!important;color:#111!important;padding:0!important}
  html.pk .pk-head,html.pk-brand .pk-head{display:flex!important;align-items:flex-start;gap:10px;border-bottom:1.5px solid #111;padding-bottom:5px;margin-bottom:6px}
  html.pk .pk-head img,html.pk-brand .pk-head img{width:88px;height:34px;object-fit:contain}
  html.pk .pk-head .g,html.pk-brand .pk-head .g{font:bold 14pt Arial}html.pk .pk-head .a,html.pk-brand .pk-head .a{font-size:7.5pt;color:#333}
  html.pk .pk-head .t,html.pk-brand .pk-head .t{font:bold 12pt Arial;margin-top:3px}html.pk .pk-head .s,html.pk-brand .pk-head .s{font-size:8.5pt;color:#333}
  html.pk .pk-head .r,html.pk-brand .pk-head .r{margin-left:auto;text-align:right;font-size:7.5pt;color:#333}
  html.pk .pk-flt{font-size:8pt;color:#222;margin:0 0 5px}
  html.pk .pk-sign{display:grid!important;grid-template-columns:repeat(4,1fr);gap:22px;margin-top:42px;break-inside:avoid;page-break-inside:avoid}
  html.pk .pk-sign div{border-top:1px solid #111;padding-top:3px;text-align:center;font-size:8.5pt;font-weight:600}
}
</style>
<div class="pk-only pk-head" style="display:none">
<img alt="ST G-ERP" src="/assets/images/brand/shangu-report.jpg"/>
<div><div class="g">ST G-ERP</div><div class="a">Shangu Valley, House - 5/A, Road - 33, Sector - 7, Uttara, Dhaka- 1230</div>
<div class="t" id="pkTitle"></div><div class="s" id="pkSub"></div></div>
<div class="r">Printed <span id="pkWhen"></span><br/>by System Administrator</div>
</div>
<div class="pk-only pk-flt" id="pkFlt"></div>
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by (Accounts)</div><div>Account Officer</div><div>CFO</div><div>Director</div></div></template>
<div class="card"><div class="card-b" style="display:flex;gap:16px;flex-wrap:wrap;align-items:center"><form method="get" style="display:flex;gap:8px"><input autofocus="" name="q" placeholder="Code or name" style="width:280px" value=""/><button class="btn" type="submit">Find</button></form><span style="display:flex;gap:8px;flex-wrap:wrap"><a class="btn" href="/Accounts/accounts-pride-tb">Trial Balance</a><a class="btn" href="#">Voucher Register</a><a class="btn" href="#">Register (oldest first)</a></span></div>
<div class="card-b small muted">Group heads (bold) only total their accounts; vouchers post to the accounts under them. Head and nature come from the code (1 asset, 2 liability, 3 equity, 4 income, 5 expense).<br/>Clicking a code opens its <b>full ledger</b> from the old system (AC_2031: all postings of this account). The small <b>new book</b> link opens the new accounts module, which so far holds only the 646 vouchers imported from GR1030 (2019 - Nov 2026) - most accounts have no entry there yet.</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid"><thead><tr><th>Code</th><th>Name</th><th>Head</th><th>Nature</th><th>Under</th></tr></thead><tbody><tr><td>SG-26-1200</td><td>Rahim Uddin</td><td>296</td><td>92</td><td>369</td></tr><tr><td>SG-26-1213</td><td>Sumaiya Islam</td><td>916</td><td>136</td><td>584</td></tr><tr><td>SG-26-1226</td><td>Karim Hossain</td><td>399</td><td>375</td><td>797</td></tr><tr><td>SG-26-1239</td><td>Nasrin Akter</td><td>851</td><td>833</td><td>452</td></tr><tr><td>SG-26-1252</td><td>Rahim Uddin</td><td>60</td><td>732</td><td>494</td></tr><tr><td>SG-26-1265</td><td>Karim Hossain</td><td>391</td><td>564</td><td>467</td></tr><tr><td>SG-26-1278</td><td>Karim Hossain</td><td>341</td><td>382</td><td>765</td></tr><tr><td>SG-26-1291</td><td>Sumaiya Islam</td><td>41</td><td>656</td><td>430</td></tr><tr><td>SG-26-1304</td><td>Karim Hossain</td><td>841</td><td>650</td><td>795</td></tr><tr><td>SG-26-1317</td><td>Sumaiya Islam</td><td>51</td><td>394</td><td>45</td></tr><tr><td>SG-26-1330</td><td>Sumaiya Islam</td><td>74</td><td>832</td><td>73</td></tr><tr><td>SG-26-1343</td><td>Nasrin Akter</td><td>209</td><td>775</td><td>74</td></tr></tbody></table></div></div></div>
<style>
#nb-modal{position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:16px}
#nb-modal[hidden]{display:none!important}
#nb-panel{width:min(1180px,94vw);height:min(780px,88vh);background:#fff;border-radius:12px;box-shadow:0 24px 60px rgba(0,0,0,.35);display:flex;flex-direction:column;overflow:hidden}
#nb-bar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:8px 14px;background:#111827;color:#e5e7eb;font-size:13px}
#nb-bar a{color:#cbd5e1;border:1px solid #374151;border-radius:6px;padding:4px 10px;text-decoration:none}
#nb-close{background:#1f2937;color:#fff;border:1px solid #374151;border-radius:6px;padding:4px 12px;cursor:pointer}
#nb-frame{flex:1;width:100%;border:0;background:#fff}
</style>
<div hidden="" id="nb-modal">
<div aria-labelledby="nb-title" aria-modal="true" id="nb-panel" role="dialog">
<div id="nb-bar">
<span id="nb-title" style="font-weight:600"></span>
<span style="display:flex;gap:8px">
<a href="#" id="nb-tab" rel="noopener" target="_blank">Open in a tab</a>
<button id="nb-close" type="button">Close ×</button>
</span>
</div>
<iframe id="nb-frame" src="about:blank" title="Ledger of the new accounts book"></iframe>
</div>
</div>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
