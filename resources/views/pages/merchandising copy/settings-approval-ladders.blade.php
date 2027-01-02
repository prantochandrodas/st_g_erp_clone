@extends('layouts.app')

@section('title')
@verbatim
Approval Steps · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Approval Steps</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">666</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">56</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">28</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">83,662</b></div></div>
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
  html.pk .pk-sign{display:grid!important;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:42px;break-inside:avoid;page-break-inside:avoid}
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by</div><div>Checked by</div><div>Approved by</div></div></template>
<div class="card">
<div class="card-h"><h3>Approval switches</h3></div>
<div class="card-b small muted">Both were turned on on 10-Dec-2026 ("admin k full access die deo, pore change kore nibo").
    Turn them off here when the real approvers are set up; every change is written to the audit log.</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Switch</th><th>What it does</th><th>Now</th><th></th></tr></thead>
<tbody><tr><td>437</td><td>729</td><td>858</td><td></td></tr><tr><td>719</td><td>895</td><td>283</td><td></td></tr><tr><td>86</td><td>403</td><td>769</td><td></td></tr><tr><td>126</td><td>316</td><td>528</td><td></td></tr><tr><td>148</td><td>892</td><td>776</td><td></td></tr><tr><td>314</td><td>558</td><td>911</td><td></td></tr><tr><td>756</td><td>281</td><td>557</td><td></td></tr><tr><td>490</td><td>687</td><td>841</td><td></td></tr><tr><td>639</td><td>374</td><td>440</td><td></td></tr><tr><td>410</td><td>55</td><td>787</td><td></td></tr><tr><td>758</td><td>825</td><td>406</td><td></td></tr><tr><td>818</td><td>430</td><td>283</td><td></td></tr></tbody>
</table></div></div>
</div>
<div class="card">
<div class="card-h"><h3>Who approves each step</h3></div>
<div class="card-b small muted">A document moves one step at a time. Only the role named on a step can press its
    button, and a step can be pressed once. Give a person the <b>Merchandiser</b> or <b>Management</b> role in
    Admin Panel → Users.</div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Company</th><th>Document</th><th class="num">From step</th><th class="num">To step</th>
<th>Who</th><th>Button</th><th>Status shown after</th></tr></thead>
<tbody><tr><td>Shangu Apparels</td><td>116</td><td>894</td><td>876</td><td>792</td><td>554</td><td>Running</td></tr><tr><td>Shangu Apparels</td><td>352</td><td>405</td><td>751</td><td>884</td><td>80</td><td>Pending</td></tr><tr><td>Shangu Apparels</td><td>767</td><td>43</td><td>438</td><td>77</td><td>789</td><td>Running</td></tr><tr><td>Shangu Apparels</td><td>376</td><td>337</td><td>334</td><td>196</td><td>524</td><td>Pending</td></tr><tr><td>Shangu Apparels</td><td>555</td><td>275</td><td>555</td><td>663</td><td>209</td><td>Running</td></tr><tr><td>Shangu Apparels</td><td>911</td><td>190</td><td>38</td><td>293</td><td>367</td><td>Completed</td></tr><tr><td>Shangu Apparels</td><td>435</td><td>149</td><td>23</td><td>326</td><td>826</td><td>Running</td></tr><tr><td>Shangu Apparels</td><td>33</td><td>729</td><td>899</td><td>927</td><td>665</td><td>Completed</td></tr><tr><td>Shangu Apparels</td><td>580</td><td>182</td><td>339</td><td>678</td><td>811</td><td>Completed</td></tr><tr><td>Shangu Apparels</td><td>416</td><td>462</td><td>384</td><td>710</td><td>83</td><td>Completed</td></tr><tr><td>Shangu Apparels</td><td>886</td><td>362</td><td>900</td><td>274</td><td>579</td><td>Approved</td></tr><tr><td>Shangu Apparels</td><td>904</td><td>254</td><td>371</td><td>274</td><td>855</td><td>Completed</td></tr></tbody>
</table>
</div></div>
<div class="card-b small muted">A new document starts at step 1:
    .</div>
</div>
<div class="card">
<div class="card-h"><h3>People who can approve</h3></div>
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
