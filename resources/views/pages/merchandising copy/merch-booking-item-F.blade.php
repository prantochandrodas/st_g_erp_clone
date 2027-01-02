@extends('layouts.app')

@section('title')
@verbatim
Fabric Booking · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Fabric Booking</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">462</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">71</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">8</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">29,208</b></div></div>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by</div><div>Head of Merchandising</div><div>Audit</div><div>Management</div></div></template>
<div class="card">
<div class="card-b">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">All companies</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select name="item"><option value="">Fabric + accessories</option><option value="F">Fabric</option><option value="A">Accessories</option></select>
<select name="status"><option value="">Every step</option><option value="1">Draft</option><option value="2">Confirmed</option></select>
<input name="start" title="Book date from" type="date" value="2026-12-22"/><input name="end" title="Book date to" type="date" value="2026-12-22"/>
<input name="our_ref" placeholder="Job No" style="width:110px" value=""/>
<input name="q" placeholder="Booking no, supplier, buyer or PI" style="min-width:230px" value=""/>
<button class="btn" type="submit">Show</button>
</form>
</div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Booking No</th><th>Status</th><th>Item</th><th>Buyer</th><th>Job No</th><th>Booking Desc</th><th>Book Date</th>
<th class="num">Book Amount</th><th>Currency</th><th>Supplier</th><th>Del. Date</th><th>Booked Unit</th><th>Delivery Place</th>
<th>Merchant</th><th>Del Mode</th><th>Payment Term</th><th>PI No</th><th>Receive</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>Running</td><td>Single Jersey 160 GSM</td><td>PEPCO</td><td>SG-26-1200</td><td>SG-26-1200</td><td>15-Dec-2026</td><td>46,459.00</td><td>899</td><td>Coats BD</td><td>21-Dec-2026</td><td>Pcs</td><td>746</td><td>390</td><td>318</td><td>521</td><td>247</td><td>9,883</td></tr><tr><td>SG-26-1213</td><td>Pending</td><td>Sewing Thread</td><td>UCM Sportswear</td><td>SG-26-1213</td><td>SG-26-1213</td><td>21-Dec-2026</td><td>24,136.00</td><td>584</td><td>Coats BD</td><td>19-Dec-2026</td><td>Pcs</td><td>374</td><td>845</td><td>723</td><td>397</td><td>94</td><td>663</td></tr><tr><td>SG-26-1226</td><td>Approved</td><td>Poly Bag</td><td>Reliance</td><td>SG-26-1226</td><td>SG-26-1226</td><td>21-Dec-2026</td><td>43,632.00</td><td>332</td><td>Coats BD</td><td>07-Dec-2026</td><td>Pcs</td><td>455</td><td>812</td><td>674</td><td>573</td><td>622</td><td>3,930</td></tr><tr><td>SG-26-1239</td><td>Completed</td><td>Single Jersey 160 GSM</td><td>Pull&amp;Bear</td><td>SG-26-1239</td><td>SG-26-1239</td><td>07-Dec-2026</td><td>22,576.00</td><td>493</td><td>Envoy Textiles</td><td>09-Dec-2026</td><td>Pcs</td><td>309</td><td>691</td><td>714</td><td>792</td><td>150</td><td>10,927</td></tr><tr><td>SG-26-1252</td><td>Completed</td><td>Main Label</td><td>UCM Sportswear</td><td>SG-26-1252</td><td>SG-26-1252</td><td>10-Dec-2026</td><td>36,270.00</td><td>513</td><td>Square Fashions</td><td>07-Dec-2026</td><td>Pcs</td><td>328</td><td>417</td><td>361</td><td>32</td><td>108</td><td>5,362</td></tr><tr><td>SG-26-1265</td><td>Running</td><td>Main Label</td><td>UCM Sportswear</td><td>SG-26-1265</td><td>SG-26-1265</td><td>19-Dec-2026</td><td>10,817.00</td><td>187</td><td>Coats BD</td><td>10-Dec-2026</td><td>Pcs</td><td>129</td><td>392</td><td>779</td><td>613</td><td>161</td><td>2,079</td></tr><tr><td>SG-26-1278</td><td>Running</td><td>Sewing Thread</td><td>Reliance</td><td>SG-26-1278</td><td>SG-26-1278</td><td>09-Dec-2026</td><td>43,300.00</td><td>915</td><td>Coats BD</td><td>10-Dec-2026</td><td>Pcs</td><td>793</td><td>777</td><td>704</td><td>722</td><td>584</td><td>6,129</td></tr><tr><td>SG-26-1291</td><td>Running</td><td>Main Label</td><td>PEPCO</td><td>SG-26-1291</td><td>SG-26-1291</td><td>08-Dec-2026</td><td>22,833.00</td><td>244</td><td>YKK Bangladesh</td><td>07-Dec-2026</td><td>Pcs</td><td>826</td><td>450</td><td>279</td><td>929</td><td>360</td><td>891</td></tr><tr><td>SG-26-1304</td><td>Running</td><td>Sewing Thread</td><td>PEPCO</td><td>SG-26-1304</td><td>SG-26-1304</td><td>17-Dec-2026</td><td>19,046.00</td><td>150</td><td>Square Fashions</td><td>12-Dec-2026</td><td>Pcs</td><td>129</td><td>663</td><td>386</td><td>360</td><td>132</td><td>8,825</td></tr><tr><td>SG-26-1317</td><td>Pending</td><td>Zipper</td><td>Pearltex</td><td>SG-26-1317</td><td>SG-26-1317</td><td>03-Dec-2026</td><td>39,101.00</td><td>466</td><td>Coats BD</td><td>10-Dec-2026</td><td>Pcs</td><td>384</td><td>548</td><td>539</td><td>802</td><td>850</td><td>1,196</td></tr><tr><td>SG-26-1330</td><td>Running</td><td>Zipper</td><td>Pearltex</td><td>SG-26-1330</td><td>SG-26-1330</td><td>18-Dec-2026</td><td>13,100.00</td><td>496</td><td>Coats BD</td><td>11-Dec-2026</td><td>Pcs</td><td>944</td><td>147</td><td>260</td><td>916</td><td>274</td><td>10,466</td></tr><tr><td>SG-26-1343</td><td>Approved</td><td>Rib 1x1</td><td>UCM Sportswear</td><td>SG-26-1343</td><td>SG-26-1343</td><td>08-Dec-2026</td><td>3,402.00</td><td>211</td><td>Square Fashions</td><td>05-Dec-2026</td><td>Pcs</td><td>558</td><td>707</td><td>864</td><td>516</td><td>368</td><td>8,664</td></tr></tbody>
</table>
</div></div>
<div class="card-b small muted">Shows the latest 1,000 bookings that match. Narrow it with the dates, Job No or search.</div>
</div>
<style>.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#f1f5f9;color:#475569;white-space:nowrap}
.pill.st1{background:#eef2ff;color:#3730a3}.pill.st2{background:#dcfce7;color:#166534}</style>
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
