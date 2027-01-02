@extends('layouts.app')

@section('title')
@verbatim
PI · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>PI</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">793</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">50</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">12</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">30,436</b></div></div>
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
<div class="card-b">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">All companies</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select name="item"><option value="">Every item</option><option value="F">Fabric</option><option value="A">Accessories</option><option value="S">Service</option><option value="C">C</option><option value="T">T</option></select>
<select name="status"><option value="">Every step</option><option value="1">Draft</option><option value="2">Submitted</option><option value="3">Approved</option><option value="4">Waiting Audit</option><option value="5">Waiting Management</option><option value="6">Waiting Commercial</option><option value="9">Received By Commercial</option></select>
<input name="start" title="PI date from" type="date" value="2026-12-22"/><input name="end" title="PI date to" type="date" value="2026-12-22"/>
<input name="q" placeholder="PI no, supplier, Job No or booking no" style="min-width:250px" value=""/>
<button class="btn" type="submit">Show</button>
</form>
</div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Entry No</th><th>PI No</th><th>Supplier PI No</th><th>Status</th><th>Unit</th><th>Date</th><th class="num">PI Value</th><th>Currency</th>
<th>Item</th><th>Supplier Name</th><th>Merchant</th><th class="num">Bookings</th><th>Job No</th></tr></thead>
<tbody><tr><td>828</td><td>685</td><td>Envoy Textiles</td><td>Completed</td><td>Pcs</td><td>15-Dec-2026</td><td>37,393.00</td><td>659</td><td>Main Label</td><td>Square Fashions</td><td>648</td><td>SG-26-1200</td><td>SG-26-1200</td></tr><tr><td>761</td><td>499</td><td>YKK Bangladesh</td><td>Approved</td><td>Pcs</td><td>10-Dec-2026</td><td>44,862.00</td><td>24</td><td>Rib 1x1</td><td>YKK Bangladesh</td><td>736</td><td>SG-26-1213</td><td>SG-26-1213</td></tr><tr><td>907</td><td>728</td><td>Envoy Textiles</td><td>Pending</td><td>Pcs</td><td>01-Dec-2026</td><td>43,679.00</td><td>178</td><td>Sewing Thread</td><td>Square Fashions</td><td>760</td><td>SG-26-1226</td><td>SG-26-1226</td></tr><tr><td>400</td><td>867</td><td>Square Fashions</td><td>Running</td><td>Pcs</td><td>20-Dec-2026</td><td>39,650.00</td><td>155</td><td>Single Jersey 160 GSM</td><td>Square Fashions</td><td>459</td><td>SG-26-1239</td><td>SG-26-1239</td></tr><tr><td>538</td><td>917</td><td>Coats BD</td><td>Running</td><td>Pcs</td><td>05-Dec-2026</td><td>30,580.00</td><td>189</td><td>Poly Bag</td><td>YKK Bangladesh</td><td>389</td><td>SG-26-1252</td><td>SG-26-1252</td></tr><tr><td>29</td><td>550</td><td>YKK Bangladesh</td><td>Completed</td><td>Pcs</td><td>02-Dec-2026</td><td>9,207.00</td><td>177</td><td>Single Jersey 160 GSM</td><td>Coats BD</td><td>865</td><td>SG-26-1265</td><td>SG-26-1265</td></tr><tr><td>570</td><td>707</td><td>Envoy Textiles</td><td>Running</td><td>Pcs</td><td>11-Dec-2026</td><td>5,860.00</td><td>169</td><td>Zipper</td><td>Square Fashions</td><td>320</td><td>SG-26-1278</td><td>SG-26-1278</td></tr><tr><td>564</td><td>727</td><td>Envoy Textiles</td><td>Approved</td><td>Pcs</td><td>15-Dec-2026</td><td>34,446.00</td><td>778</td><td>Rib 1x1</td><td>Coats BD</td><td>850</td><td>SG-26-1291</td><td>SG-26-1291</td></tr><tr><td>867</td><td>850</td><td>Envoy Textiles</td><td>Pending</td><td>Pcs</td><td>05-Dec-2026</td><td>21,334.00</td><td>244</td><td>Single Jersey 160 GSM</td><td>Envoy Textiles</td><td>898</td><td>SG-26-1304</td><td>SG-26-1304</td></tr><tr><td>944</td><td>855</td><td>YKK Bangladesh</td><td>Approved</td><td>Pcs</td><td>06-Dec-2026</td><td>29,906.00</td><td>658</td><td>Poly Bag</td><td>YKK Bangladesh</td><td>863</td><td>SG-26-1317</td><td>SG-26-1317</td></tr><tr><td>142</td><td>199</td><td>YKK Bangladesh</td><td>Completed</td><td>Pcs</td><td>22-Dec-2026</td><td>10,720.00</td><td>879</td><td>Main Label</td><td>Coats BD</td><td>292</td><td>SG-26-1330</td><td>SG-26-1330</td></tr><tr><td>835</td><td>267</td><td>Square Fashions</td><td>Pending</td><td>Pcs</td><td>20-Dec-2026</td><td>25,579.00</td><td>920</td><td>Rib 1x1</td><td>Square Fashions</td><td>721</td><td>SG-26-1343</td><td>SG-26-1343</td></tr></tbody>
</table>
</div></div>
<div class="card-b small muted">Shows the latest 1,000 PIs that match.</div>
</div>
<style>.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#f1f5f9;color:#475569;white-space:nowrap}
.pill.st1{background:#eef2ff;color:#3730a3}.pill.st2{background:#fef9c3;color:#854d0e}.pill.st3{background:#dcfce7;color:#166534}</style>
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
