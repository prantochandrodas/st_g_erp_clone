@extends('layouts.app')

@section('title')
@verbatim
Inventory Control · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Inventory Control</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">614</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">62</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">30</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">20,589</b></div></div>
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
<div class="card"><div class="card-b ct-grid">
<div class="ct"><span>Items</span><b>0</b></div>
<div class="ct"><span>Stores</span><b></b></div>
<div class="ct"><span>Receives (MRR)</span><b>0</b></div>
<div class="ct"><span>Issues</span><b>0</b></div>
<div class="ct"><span>Requisitions</span><b>0</b></div>
<div class="ct"><span>Transfers</span><b>0</b></div>
<div class="ct"><span>Adjustments</span><b>0</b></div>
<div class="ct"><span>Returns</span><b>0</b></div>
<div class="ct"><span>Old system in</span><b>0</b></div>
<div class="ct"><span>Old system out</span><b>0</b></div>
<div class="ct warn"><span>Live stock negative</span><b>0</b></div>
<div class="ct"><span>Items in live stock</span><b>0</b></div>
<div class="ct"><span>Stores counted in</span><b> of </b></div>
<div class="ct warn"><span>Ledger rows without store</span><b>0</b></div>
</div></div>
<div class="card"><div class="card-h"><b>By store</b></div><div class="card-b flush"><div class="tablewrap">
<table class="grid"><thead><tr><th>Store</th><th class="num">Items</th><th class="num">Qty in</th><th class="num">Qty out</th><th class="num">Net</th></tr></thead>
<tbody><tr><td>172</td><td>Single Jersey 160 GSM</td><td>3,746</td><td>8,943</td><td>234</td></tr><tr><td>530</td><td>Rib 1x1</td><td>6,866</td><td>2,483</td><td>910</td></tr><tr><td>634</td><td>Poly Bag</td><td>6,043</td><td>7,769</td><td>521</td></tr><tr><td>421</td><td>Rib 1x1</td><td>7,444</td><td>1,204</td><td>577</td></tr><tr><td>321</td><td>Zipper</td><td>3,748</td><td>7,205</td><td>904</td></tr><tr><td>910</td><td>Single Jersey 160 GSM</td><td>4,015</td><td>5,637</td><td>204</td></tr><tr><td>190</td><td>Zipper</td><td>3,438</td><td>3,223</td><td>519</td></tr><tr><td>586</td><td>Main Label</td><td>8,776</td><td>2,113</td><td>761</td></tr><tr><td>69</td><td>Poly Bag</td><td>7,913</td><td>5,222</td><td>838</td></tr><tr><td>197</td><td>Zipper</td><td>8,028</td><td>3,184</td><td>353</td></tr><tr><td>567</td><td>Poly Bag</td><td>1,794</td><td>2,064</td><td>715</td></tr><tr><td>51</td><td>Sewing Thread</td><td>8,635</td><td>9,239</td><td>744</td></tr></tbody></table>
</div></div></div>
<div class="card"><div class="card-h"><b>Issues by type</b></div><div class="card-b flush"><div class="tablewrap">
<table class="grid"><thead><tr><th>Issue type</th><th class="num">Documents</th></tr></thead>
<tbody><tr><td>6,470</td><td>378</td></tr><tr><td>5,611</td><td>668</td></tr><tr><td>5,250</td><td>275</td></tr><tr><td>3,380</td><td>556</td></tr><tr><td>7,191</td><td>686</td></tr><tr><td>6,691</td><td>276</td></tr><tr><td>655</td><td>88</td></tr><tr><td>6,673</td><td>382</td></tr><tr><td>6,188</td><td>450</td></tr><tr><td>7,784</td><td>553</td></tr><tr><td>10,444</td><td>912</td></tr><tr><td>1,394</td><td>59</td></tr></tbody></table>
</div></div></div>
<style>.ct-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px}
.ct{border:1px solid #e2e8f0;border-radius:8px;padding:7px 11px;background:#fff}
.ct span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.03em;color:#64748b}
.ct b{display:block;font-size:16px;color:#0f172a}
.ct.warn{background:#fffbeb;border-color:#fcd34d}.ct.warn b{color:#b45309}
.num{text-align:right}</style>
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
