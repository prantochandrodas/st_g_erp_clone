@extends('layouts.app')

@section('title')
@verbatim
Order Reconciliation · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Order Reconciliation</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">866</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">70</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">13</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">84,932</b></div></div>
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
<form class="mis-bar" method="get">
<div class="seg"><button class="on" name="company" value="">Group</button><button class="" name="company" value="3">FKCL</button><button class="" name="company" value="2">VAL</button></div>
</form>
<style>
.mis-bar{display:flex;gap:8px;align-items:center;margin-bottom:12px}.mis-bar .seg{display:inline-flex;border:1px solid #cfd8e6;border-radius:9px;overflow:hidden;background:#fff}
.mis-bar .seg button{border:0;background:#fff;padding:7px 14px;font-weight:600;cursor:pointer;color:#334155}.mis-bar .seg button.on{background:#1e3a8a;color:#fff}
</style>
<style>
.rk{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:8px;margin-bottom:12px}
.rk div{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:10px 12px}.rk i{display:block;font-style:normal;color:#64748b;font-size:12px}
.rk b{font-size:19px;font-variant-numeric:tabular-nums}.rk small{color:#64748b;font-size:11.5px}
.flow{display:flex;align-items:center;gap:4px;color:#94a3b8;font-size:12px;margin:-4px 0 12px;flex-wrap:wrap}.flow span{background:#eef2ff;color:#1e3a8a;border-radius:999px;padding:2px 9px;font-weight:600}
.pill{display:inline-block;border-radius:999px;padding:1px 8px;font-size:11.5px;font-weight:700}.pill.bad{background:#fee2e2;color:#991b1b}.pill.warn{background:#fef3c7;color:#92400e}.pill.ok{background:#dcfce7;color:#166534}
.bar{height:6px;background:#eef2f7;border-radius:4px;overflow:hidden;min-width:70px}.bar i{display:block;height:100%;background:#16a34a}
table.grid td a{font-weight:700}
</style>
<div class="flow"><span>Budget</span>→<span>Booking</span>→<span>PI</span>→<span>BBLC</span>→<span>Export LC</span>→<span>Shipped</span>→<span>Bank</span>→<span>Realised</span></div>
<div class="rk">
<div><i>Job Nos</i><b></b><small>0 need action</small></div>
<div><i>Order value</i><b>$</b><small>materials budget $</small></div>
<div><i>Booked</i><b>$</b><small>PI $</small></div>
<div><i>BBLC opened</i><b>$</b><small>on PIs of these Jobs</small></div>
<div><i>Export LC / SC</i><b>$</b><small>Jobs' FOB on LCs</small></div>
<div><i>Shipped</i><b>$</b><small>realised $</small></div>
</div>
<div class="card"><div class="card-b" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap"><input name="company" type="hidden" value=""/>
<input autofocus="" name="q" placeholder="Job No, buyer or style" style="min-width:240px" value=""/>
<input name="year" style="width:80px" title="Budget year" value=""/>
<select name="only"><option value="">All Jobs</option><option value="bad">Need action (red)</option><option value="warn">Watch (amber)</option></select>
<button class="btn btn-primary" type="submit">Show</button></form>
<span style="flex:1"></span><a class="btn" href="/Management-MIS/mis-joblink">Job No on production orders</a><a class="btn" href="/Management-MIS/mis-dashboard">‹ Dashboard</a>
</div>
<div class="card-b small muted">Shipped and realised come from the export LC. Old invoices have no Job lines, so on an LC that carries several Jobs the LC's figures are shared by each Job's FOB. Click a Job No for its full chain.</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Job No</th><th>Co</th><th>Buyer · style</th><th class="num">Order value</th><th class="num">Material budget</th><th class="num">Booked</th><th class="num">PI</th><th class="num">BBLC</th><th class="num">LC / SC</th><th class="num">Shipped</th><th class="num">Realised</th><th>Realised %</th><th>Status</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>360</td><td>Deltex</td><td>SG-26-1200</td><td>Sewing Thread</td><td>184</td><td>458</td><td>SG-26-1200</td><td>SG-26-1200</td><td>5,006</td><td>722</td><td>79.2%</td><td>Approved</td></tr><tr><td>SG-26-1213</td><td>348</td><td>UCM Sportswear</td><td>SG-26-1213</td><td>Zipper</td><td>478</td><td>187</td><td>SG-26-1213</td><td>SG-26-1213</td><td>8,776</td><td>113</td><td>80.0%</td><td>Pending</td></tr><tr><td>SG-26-1226</td><td>367</td><td>Pull&amp;Bear</td><td>SG-26-1226</td><td>Poly Bag</td><td>324</td><td>120</td><td>SG-26-1226</td><td>SG-26-1226</td><td>5,998</td><td>373</td><td>77.4%</td><td>Pending</td></tr><tr><td>SG-26-1239</td><td>96</td><td>PEPCO</td><td>SG-26-1239</td><td>Poly Bag</td><td>394</td><td>870</td><td>SG-26-1239</td><td>SG-26-1239</td><td>6,704</td><td>614</td><td>82.3%</td><td>Completed</td></tr><tr><td>SG-26-1252</td><td>94</td><td>Fashion Linq</td><td>SG-26-1252</td><td>Rib 1x1</td><td>19</td><td>326</td><td>SG-26-1252</td><td>SG-26-1252</td><td>9,190</td><td>431</td><td>59.8%</td><td>Running</td></tr><tr><td>SG-26-1265</td><td>659</td><td>Fashion Linq</td><td>SG-26-1265</td><td>Rib 1x1</td><td>158</td><td>232</td><td>SG-26-1265</td><td>SG-26-1265</td><td>11,549</td><td>177</td><td>87.5%</td><td>Completed</td></tr><tr><td>SG-26-1278</td><td>261</td><td>Fashion Linq</td><td>SG-26-1278</td><td>Sewing Thread</td><td>118</td><td>848</td><td>SG-26-1278</td><td>SG-26-1278</td><td>6,182</td><td>712</td><td>84.9%</td><td>Approved</td></tr><tr><td>SG-26-1291</td><td>730</td><td>Deltex</td><td>SG-26-1291</td><td>Zipper</td><td>339</td><td>197</td><td>SG-26-1291</td><td>SG-26-1291</td><td>8,435</td><td>544</td><td>80.8%</td><td>Running</td></tr><tr><td>SG-26-1304</td><td>103</td><td>PEPCO</td><td>SG-26-1304</td><td>Single Jersey 160 GSM</td><td>471</td><td>946</td><td>SG-26-1304</td><td>SG-26-1304</td><td>5,078</td><td>575</td><td>93.9%</td><td>Completed</td></tr><tr><td>SG-26-1317</td><td>794</td><td>Deltex</td><td>SG-26-1317</td><td>Main Label</td><td>856</td><td>203</td><td>SG-26-1317</td><td>SG-26-1317</td><td>2,324</td><td>766</td><td>73.8%</td><td>Pending</td></tr><tr><td>SG-26-1330</td><td>213</td><td>Pearltex</td><td>SG-26-1330</td><td>Main Label</td><td>737</td><td>604</td><td>SG-26-1330</td><td>SG-26-1330</td><td>8,817</td><td>892</td><td>95.2%</td><td>Running</td></tr><tr><td>SG-26-1343</td><td>185</td><td>PEPCO</td><td>SG-26-1343</td><td>Main Label</td><td>552</td><td>123</td><td>SG-26-1343</td><td>SG-26-1343</td><td>9,349</td><td>516</td><td>74.3%</td><td>Completed</td></tr></tbody></table></div></div></div>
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
