@extends('layouts.app')

@section('title')
@verbatim
Accessories Booking · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Accessories Booking</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">648</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">60</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">29</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">34,232</b></div></div>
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
<tbody><tr><td>SG-26-1200</td><td>Completed</td><td>Rib 1x1</td><td>PEPCO</td><td>SG-26-1200</td><td>SG-26-1200</td><td>16-Dec-2026</td><td>26,259.00</td><td>865</td><td>YKK Bangladesh</td><td>13-Dec-2026</td><td>Pcs</td><td>666</td><td>136</td><td>580</td><td>661</td><td>750</td><td>1,880</td></tr><tr><td>SG-26-1213</td><td>Completed</td><td>Main Label</td><td>Deltex</td><td>SG-26-1213</td><td>SG-26-1213</td><td>10-Dec-2026</td><td>28,081.00</td><td>537</td><td>Square Fashions</td><td>10-Dec-2026</td><td>Pcs</td><td>342</td><td>466</td><td>860</td><td>489</td><td>304</td><td>10,158</td></tr><tr><td>SG-26-1226</td><td>Completed</td><td>Poly Bag</td><td>Deltex</td><td>SG-26-1226</td><td>SG-26-1226</td><td>06-Dec-2026</td><td>17,843.00</td><td>665</td><td>Envoy Textiles</td><td>14-Dec-2026</td><td>Pcs</td><td>736</td><td>827</td><td>35</td><td>291</td><td>878</td><td>9,285</td></tr><tr><td>SG-26-1239</td><td>Completed</td><td>Sewing Thread</td><td>UCM Sportswear</td><td>SG-26-1239</td><td>SG-26-1239</td><td>14-Dec-2026</td><td>2,522.00</td><td>489</td><td>Coats BD</td><td>07-Dec-2026</td><td>Pcs</td><td>724</td><td>829</td><td>708</td><td>758</td><td>104</td><td>1,958</td></tr><tr><td>SG-26-1252</td><td>Pending</td><td>Sewing Thread</td><td>Reliance</td><td>SG-26-1252</td><td>SG-26-1252</td><td>07-Dec-2026</td><td>28,376.00</td><td>390</td><td>Coats BD</td><td>21-Dec-2026</td><td>Pcs</td><td>453</td><td>384</td><td>408</td><td>120</td><td>241</td><td>1,627</td></tr><tr><td>SG-26-1265</td><td>Running</td><td>Poly Bag</td><td>Fashion Linq</td><td>SG-26-1265</td><td>SG-26-1265</td><td>19-Dec-2026</td><td>30,509.00</td><td>788</td><td>Coats BD</td><td>22-Dec-2026</td><td>Pcs</td><td>369</td><td>594</td><td>438</td><td>657</td><td>185</td><td>4,429</td></tr><tr><td>SG-26-1278</td><td>Completed</td><td>Sewing Thread</td><td>Pearltex</td><td>SG-26-1278</td><td>SG-26-1278</td><td>13-Dec-2026</td><td>21,870.00</td><td>515</td><td>Coats BD</td><td>02-Dec-2026</td><td>Pcs</td><td>521</td><td>586</td><td>533</td><td>221</td><td>687</td><td>1,379</td></tr><tr><td>SG-26-1291</td><td>Pending</td><td>Single Jersey 160 GSM</td><td>Piazza Italia</td><td>SG-26-1291</td><td>SG-26-1291</td><td>10-Dec-2026</td><td>6,356.00</td><td>920</td><td>Square Fashions</td><td>08-Dec-2026</td><td>Pcs</td><td>520</td><td>809</td><td>315</td><td>462</td><td>931</td><td>9,306</td></tr><tr><td>SG-26-1304</td><td>Completed</td><td>Poly Bag</td><td>Fashion Linq</td><td>SG-26-1304</td><td>SG-26-1304</td><td>02-Dec-2026</td><td>5,538.00</td><td>186</td><td>Square Fashions</td><td>03-Dec-2026</td><td>Pcs</td><td>399</td><td>166</td><td>550</td><td>849</td><td>775</td><td>5,446</td></tr><tr><td>SG-26-1317</td><td>Running</td><td>Single Jersey 160 GSM</td><td>Deltex</td><td>SG-26-1317</td><td>SG-26-1317</td><td>18-Dec-2026</td><td>22,479.00</td><td>680</td><td>Coats BD</td><td>08-Dec-2026</td><td>Pcs</td><td>137</td><td>54</td><td>90</td><td>508</td><td>342</td><td>1,060</td></tr><tr><td>SG-26-1330</td><td>Completed</td><td>Main Label</td><td>Pearltex</td><td>SG-26-1330</td><td>SG-26-1330</td><td>12-Dec-2026</td><td>30,408.00</td><td>248</td><td>YKK Bangladesh</td><td>06-Dec-2026</td><td>Pcs</td><td>488</td><td>195</td><td>173</td><td>845</td><td>790</td><td>7,926</td></tr><tr><td>SG-26-1343</td><td>Running</td><td>Rib 1x1</td><td>Reliance</td><td>SG-26-1343</td><td>SG-26-1343</td><td>18-Dec-2026</td><td>5,469.00</td><td>205</td><td>YKK Bangladesh</td><td>12-Dec-2026</td><td>Pcs</td><td>698</td><td>290</td><td>555</td><td>251</td><td>664</td><td>2,141</td></tr></tbody>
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
