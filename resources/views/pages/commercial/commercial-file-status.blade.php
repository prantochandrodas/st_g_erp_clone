@extends('layouts.app')

@section('title')
@verbatim
LC File Status · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>LC File Status</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">599</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">60</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">37</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">22,368</b></div></div>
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
<link href="/assets/css/store-desk.css" rel="stylesheet"/>
<div class="sd-wrap">
<div class="sd-head">
<div>
<h1>LC File Status</h1>
<div class="sub">Every export file and how far it has travelled</div>
</div>
<div class="stamp">0 files</div>
</div>
<div class="card"><div class="card-b">
<form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
<label class="small">Search<input name="q" placeholder="file, customer, contract, SC, LC" style="display:block;min-width:300px" value=""/></label>
<button class="btn btn-primary" type="submit">Filter</button>
<a class="btn" href="/Commercial/commercial-file-status">Reset</a>
<a class="btn" href="/Commercial/commercial-desk">Commercial desk</a>
</form>
</div></div>
<div class="sd-kpis" style="grid-template-columns:repeat(4,minmax(0,1fr))">
<div class="sd-kpi">
<div class="k">Exported</div>
<div class="v">0</div>
<div class="n">on 0 of 0 files</div>
</div>
<div class="sd-kpi is-warn">
<div class="k">Realised</div>
<div class="v">0</div>
<div class="n">on 0 of 0 files</div>
</div>
</div>
<div class="sd-card">
<h2>The ladder — how many files carry each step</h2>
<div class="body">
</div>
<div class="card-b small muted">
      SC value is present on all 0 files; LC, shipment, export, payment and realisation
      only on the files the old system had filled in. A short bar means the step is missing from the record —
      not that the money is zero. No currency column exists in this object, so values are shown as recorded.
    </div>
</div>
<div class="sd-card">
<h2>Files <span class="dim">· largest SC first</span></h2>
<div class="body flush" style="overflow-x:auto">
<table class="sd-table" style="min-width:1080px">
<thead><tr>
<th>File</th><th>Customer</th><th>Contract</th><th class="num">SC value</th>
<th>LC</th><th class="num">LC value</th><th class="num">Shipped</th><th class="num">Exported</th>
<th class="num">Paid</th><th class="num">Realised</th><th class="num">Export balance</th>
</tr></thead>
<tbody><tr><td>404</td><td>PEPCO</td><td>653</td><td>6,125.00</td><td>SG-26-1200</td><td>SG-26-1200</td><td>7,911</td><td>SG-26-1200</td><td>SG-26-1200</td><td>357</td><td>SG-26-1200</td></tr><tr><td>340</td><td>UCM Sportswear</td><td>498</td><td>8,776.00</td><td>SG-26-1213</td><td>SG-26-1213</td><td>10,792</td><td>SG-26-1213</td><td>SG-26-1213</td><td>384</td><td>SG-26-1213</td></tr><tr><td>156</td><td>Piazza Italia</td><td>236</td><td>4,917.00</td><td>SG-26-1226</td><td>SG-26-1226</td><td>3,453</td><td>SG-26-1226</td><td>SG-26-1226</td><td>740</td><td>SG-26-1226</td></tr><tr><td>472</td><td>Deltex</td><td>459</td><td>10,990.00</td><td>SG-26-1239</td><td>SG-26-1239</td><td>4,864</td><td>SG-26-1239</td><td>SG-26-1239</td><td>438</td><td>SG-26-1239</td></tr><tr><td>431</td><td>UCM Sportswear</td><td>169</td><td>2,865.00</td><td>SG-26-1252</td><td>SG-26-1252</td><td>4,941</td><td>SG-26-1252</td><td>SG-26-1252</td><td>594</td><td>SG-26-1252</td></tr><tr><td>869</td><td>Pearltex</td><td>352</td><td>12,196.00</td><td>SG-26-1265</td><td>SG-26-1265</td><td>4,770</td><td>SG-26-1265</td><td>SG-26-1265</td><td>512</td><td>SG-26-1265</td></tr><tr><td>121</td><td>Piazza Italia</td><td>477</td><td>32,816.00</td><td>SG-26-1278</td><td>SG-26-1278</td><td>2,370</td><td>SG-26-1278</td><td>SG-26-1278</td><td>167</td><td>SG-26-1278</td></tr><tr><td>535</td><td>PEPCO</td><td>656</td><td>44,996.00</td><td>SG-26-1291</td><td>SG-26-1291</td><td>3,959</td><td>SG-26-1291</td><td>SG-26-1291</td><td>583</td><td>SG-26-1291</td></tr><tr><td>498</td><td>Pearltex</td><td>132</td><td>18,094.00</td><td>SG-26-1304</td><td>SG-26-1304</td><td>3,803</td><td>SG-26-1304</td><td>SG-26-1304</td><td>383</td><td>SG-26-1304</td></tr><tr><td>452</td><td>Pearltex</td><td>254</td><td>16,807.00</td><td>SG-26-1317</td><td>SG-26-1317</td><td>2,098</td><td>SG-26-1317</td><td>SG-26-1317</td><td>409</td><td>SG-26-1317</td></tr><tr><td>306</td><td>Reliance</td><td>927</td><td>11,829.00</td><td>SG-26-1330</td><td>SG-26-1330</td><td>1,441</td><td>SG-26-1330</td><td>SG-26-1330</td><td>862</td><td>SG-26-1330</td></tr><tr><td>753</td><td>Pearltex</td><td>157</td><td>43,130.00</td><td>SG-26-1343</td><td>SG-26-1343</td><td>762</td><td>SG-26-1343</td><td>SG-26-1343</td><td>462</td><td>SG-26-1343</td></tr></tbody>
</table>
</div>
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
