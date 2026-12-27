@extends('layouts.app')

@section('title')
@verbatim
Procurement Board · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Procurement Board</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">81</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">69</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">37</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">71,727</b></div></div>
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
<div class="card"><div class="card-b">
<form method="get" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
<b>Company</b>
<select name="company"><option value="">Both</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<button class="btn" type="submit">Show</button>
</form>
</div></div>
<div style="display:flex;gap:12px;flex-wrap:wrap;margin:12px 0">
<a class="card" href="/Material-Procurement/procurement-status" style="flex:1;min-width:190px;text-decoration:none;color:inherit;border-top:3px solid #b45309">
<div class="card-b">
<div class="small muted">Awaiting PI</div>
<div style="font-size:26px;font-weight:700;margin-top:4px">
        0</div>
</div>
</a>
<a class="card" href="/Material-Procurement/procurement-status" style="flex:1;min-width:190px;text-decoration:none;color:inherit;border-top:3px solid #1d4ed8">
<div class="card-b">
<div class="small muted">PI done, awaiting receive</div>
<div style="font-size:26px;font-weight:700;margin-top:4px">
        0</div>
</div>
</a>
<a class="card" href="/Material-Procurement/procurement-status" style="flex:1;min-width:190px;text-decoration:none;color:inherit;border-top:3px solid #15803d">
<div class="card-b">
<div class="small muted">Received</div>
<div style="font-size:26px;font-weight:700;margin-top:4px">
        0</div>
</div>
</a>
<a class="card" href="/Material-Procurement/procurement-status" style="flex:1;min-width:190px;text-decoration:none;color:inherit;border-top:3px solid #b91c1c">
<div class="card-b">
<div class="small muted">Overdue (PI done, no receipt)</div>
<div style="font-size:26px;font-weight:700;margin-top:4px">
        0</div>
</div>
</a>
</div>
<div class="card"><div class="card-b small muted">
<b>0</b> bookings in the chain ·
  PI value <b>0.00</b> · received value
  <b>0.00</b> · open
  <b>0.00</b>
</div></div>
<div class="card">
<div class="card-h"><h3>Confirmed bookings still without a PI</h3>
<span class="hint">the oldest 0 by delivery date</span></div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Booking No</th><th>Job No</th><th>Buyer</th><th>Item</th><th>Supplier</th>
<th>Book Date</th><th>Del. Date</th><th>Book Amount</th><th></th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>SG-26-1200</td><td>Pearltex</td><td>Single Jersey 160 GSM</td><td>YKK Bangladesh</td><td>21-Dec-2026</td><td>11-Dec-2026</td><td>36,996.00</td><td></td></tr><tr><td>SG-26-1213</td><td>SG-26-1213</td><td>Fashion Linq</td><td>Zipper</td><td>Square Fashions</td><td>21-Dec-2026</td><td>14-Dec-2026</td><td>4,051.00</td><td></td></tr><tr><td>SG-26-1226</td><td>SG-26-1226</td><td>Pull&amp;Bear</td><td>Main Label</td><td>Square Fashions</td><td>19-Dec-2026</td><td>08-Dec-2026</td><td>28,565.00</td><td></td></tr><tr><td>SG-26-1239</td><td>SG-26-1239</td><td>PEPCO</td><td>Sewing Thread</td><td>Square Fashions</td><td>07-Dec-2026</td><td>21-Dec-2026</td><td>41,818.00</td><td></td></tr><tr><td>SG-26-1252</td><td>SG-26-1252</td><td>Pull&amp;Bear</td><td>Sewing Thread</td><td>Coats BD</td><td>02-Dec-2026</td><td>19-Dec-2026</td><td>11,881.00</td><td></td></tr><tr><td>SG-26-1265</td><td>SG-26-1265</td><td>PEPCO</td><td>Main Label</td><td>Coats BD</td><td>11-Dec-2026</td><td>13-Dec-2026</td><td>38,895.00</td><td></td></tr><tr><td>SG-26-1278</td><td>SG-26-1278</td><td>Reliance</td><td>Sewing Thread</td><td>Coats BD</td><td>20-Dec-2026</td><td>08-Dec-2026</td><td>31,714.00</td><td></td></tr><tr><td>SG-26-1291</td><td>SG-26-1291</td><td>Pull&amp;Bear</td><td>Zipper</td><td>YKK Bangladesh</td><td>06-Dec-2026</td><td>08-Dec-2026</td><td>45,004.00</td><td></td></tr><tr><td>SG-26-1304</td><td>SG-26-1304</td><td>Deltex</td><td>Sewing Thread</td><td>YKK Bangladesh</td><td>12-Dec-2026</td><td>17-Dec-2026</td><td>27,366.00</td><td></td></tr><tr><td>SG-26-1317</td><td>SG-26-1317</td><td>Pull&amp;Bear</td><td>Sewing Thread</td><td>Square Fashions</td><td>05-Dec-2026</td><td>13-Dec-2026</td><td>16,640.00</td><td></td></tr><tr><td>SG-26-1330</td><td>SG-26-1330</td><td>PEPCO</td><td>Zipper</td><td>Coats BD</td><td>16-Dec-2026</td><td>09-Dec-2026</td><td>31,660.00</td><td></td></tr><tr><td>SG-26-1343</td><td>SG-26-1343</td><td>Reliance</td><td>Rib 1x1</td><td>YKK Bangladesh</td><td>03-Dec-2026</td><td>05-Dec-2026</td><td>38,892.00</td><td></td></tr></tbody>
</table>
</div></div>
</div>
<div class="card">
<div class="card-h"><h3>Overdue — PI done, nothing received</h3>
<span class="hint">delivery date already passed</span></div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Booking No</th><th>Job No</th><th>Supplier</th><th>PI No</th>
<th class="num">PI Value</th><th>Del. Date</th><th class="num">Days late</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>SG-26-1200</td><td>Coats BD</td><td>549</td><td>25,119.00</td><td>02-Dec-2026</td><td>865</td></tr><tr><td>SG-26-1213</td><td>SG-26-1213</td><td>Envoy Textiles</td><td>694</td><td>8,299.00</td><td>14-Dec-2026</td><td>674</td></tr><tr><td>SG-26-1226</td><td>SG-26-1226</td><td>Envoy Textiles</td><td>496</td><td>31,956.00</td><td>14-Dec-2026</td><td>285</td></tr><tr><td>SG-26-1239</td><td>SG-26-1239</td><td>Square Fashions</td><td>621</td><td>15,960.00</td><td>22-Dec-2026</td><td>536</td></tr><tr><td>SG-26-1252</td><td>SG-26-1252</td><td>Coats BD</td><td>126</td><td>44,775.00</td><td>08-Dec-2026</td><td>525</td></tr><tr><td>SG-26-1265</td><td>SG-26-1265</td><td>Envoy Textiles</td><td>282</td><td>11,775.00</td><td>16-Dec-2026</td><td>322</td></tr><tr><td>SG-26-1278</td><td>SG-26-1278</td><td>Coats BD</td><td>145</td><td>15,196.00</td><td>12-Dec-2026</td><td>313</td></tr><tr><td>SG-26-1291</td><td>SG-26-1291</td><td>Square Fashions</td><td>782</td><td>7,221.00</td><td>09-Dec-2026</td><td>868</td></tr><tr><td>SG-26-1304</td><td>SG-26-1304</td><td>Coats BD</td><td>205</td><td>44,177.00</td><td>18-Dec-2026</td><td>307</td></tr><tr><td>SG-26-1317</td><td>SG-26-1317</td><td>Square Fashions</td><td>621</td><td>23,449.00</td><td>13-Dec-2026</td><td>324</td></tr><tr><td>SG-26-1330</td><td>SG-26-1330</td><td>Square Fashions</td><td>929</td><td>44,925.00</td><td>02-Dec-2026</td><td>708</td></tr><tr><td>SG-26-1343</td><td>SG-26-1343</td><td>YKK Bangladesh</td><td>285</td><td>38,877.00</td><td>21-Dec-2026</td><td>915</td></tr></tbody>
</table>
</div></div>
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
