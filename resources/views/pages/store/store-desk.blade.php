@extends('layouts.app')

@section('title')
@verbatim
Store Desk · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Store Desk</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">887</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">67</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">35</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">71,868</b></div></div>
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
<h1>Store Desk</h1>
<div class="sub">-day window ·  to </div>
</div>
<div class="stamp">
      Last issue — · last receipt —<br/>
      0 stores · 0 items in master
    </div>
</div>
<div class="sd-banner">
<span>⚠</span>
<div><b> of  stores have an approved Opening Balance.</b> Live stock starts from the counted
      opening balance, so a store without one shows no stock yet. The old system's movement has no opening balance and stays as history:
      0 of its 0 item lines are negative and
      0 old MRRs have no item lines.</div>
</div>
<div class="sd-kpis">
<div class="sd-kpi is-good">
<div class="k">Issued · d</div>
<div class="v">0</div>
<div class="n">0 issue documents</div>
</div>
<div class="sd-kpi">
<div class="k">Received · d</div>
<div class="v">0</div>
<div class="n">0 MRR documents</div>
</div>
<div class="sd-kpi is-warn">
<div class="k">Live queue</div>
<div class="v"></div>
<div class="n"> to approve ·  to QC ·  to issue</div>
</div>
<div class="sd-kpi is-bad">
<div class="k">Negative balances</div>
<div class="v">0</div>
<div class="n">live stock</div>
</div>
<div class="sd-kpi is-warn">
<div class="k">Items on the book</div>
<div class="v">0</div>
<div class="n">0 matched to item master</div>
</div>
<div class="sd-kpi">
<div class="k">Stock value</div>
<div class="v">—</div>
<div class="n">no rate in the ledger ( of 0 rows priced)</div>
</div>
</div>
<div class="sd-cols">
<div class="sd-col">
<div class="sd-card">
<h2>Movement by store · last 90 days
          <a href="/Store/store-movement-report">Open movement report →</a></h2>
<div class="body flush">
<table class="sd-table">
<thead><tr><th>Store</th><th class="num">Ledger rows</th><th class="num">In</th><th class="num">Out</th><th class="num">Net</th></tr></thead>
<tbody><tr><td>563</td><td>89</td><td>568</td><td>518</td><td>574</td></tr><tr><td>635</td><td>397</td><td>744</td><td>436</td><td>840</td></tr><tr><td>52</td><td>679</td><td>186</td><td>770</td><td>337</td></tr><tr><td>280</td><td>919</td><td>939</td><td>711</td><td>641</td></tr><tr><td>665</td><td>579</td><td>668</td><td>99</td><td>719</td></tr><tr><td>824</td><td>829</td><td>395</td><td>244</td><td>235</td></tr><tr><td>308</td><td>529</td><td>21</td><td>254</td><td>873</td></tr><tr><td>251</td><td>14</td><td>183</td><td>79</td><td>901</td></tr><tr><td>286</td><td>701</td><td>532</td><td>464</td><td>26</td></tr><tr><td>258</td><td>12</td><td>360</td><td>765</td><td>204</td></tr><tr><td>665</td><td>368</td><td>407</td><td>934</td><td>435</td></tr><tr><td>108</td><td>274</td><td>484</td><td>242</td><td>188</td></tr></tbody>
</table>
</div>
</div>
<div class="sd-card">
<h2>Top issued items · last 90 days
          <a href="/Store/store-req-qc">QC register →</a></h2>
<div class="body flush">
<table class="sd-table">
<thead><tr><th>Item</th><th>Name</th><th>UOM</th><th class="num">Quantity</th><th class="num">Documents</th></tr></thead>
<tbody><tr><td>Single Jersey 160 GSM</td><td>Sumaiya Islam</td><td>Pcs</td><td>7,889</td><td>492</td></tr><tr><td>Single Jersey 160 GSM</td><td>Rahim Uddin</td><td>Pcs</td><td>6,186</td><td>319</td></tr><tr><td>Single Jersey 160 GSM</td><td>Rahim Uddin</td><td>Pcs</td><td>5,617</td><td>403</td></tr><tr><td>Sewing Thread</td><td>Jahid Hasan</td><td>Pcs</td><td>4,802</td><td>205</td></tr><tr><td>Zipper</td><td>Sumaiya Islam</td><td>Pcs</td><td>1,616</td><td>700</td></tr><tr><td>Zipper</td><td>Jahid Hasan</td><td>Pcs</td><td>5,797</td><td>35</td></tr><tr><td>Main Label</td><td>Sumaiya Islam</td><td>Pcs</td><td>4,459</td><td>48</td></tr><tr><td>Zipper</td><td>Jahid Hasan</td><td>Pcs</td><td>663</td><td>714</td></tr><tr><td>Zipper</td><td>Rahim Uddin</td><td>Pcs</td><td>8,954</td><td>855</td></tr><tr><td>Sewing Thread</td><td>Rahim Uddin</td><td>Pcs</td><td>4,724</td><td>370</td></tr><tr><td>Single Jersey 160 GSM</td><td>Karim Hossain</td><td>Pcs</td><td>9,630</td><td>279</td></tr><tr><td>Poly Bag</td><td>Rahim Uddin</td><td>Pcs</td><td>1,283</td><td>196</td></tr></tbody>
</table>
</div>
</div>
<div class="sd-card">
<h2>Latest documents</h2>
<div class="sd-flow">
<div>
<div class="k">Recent issues</div>
<div class="sd-empty" style="padding:10px 0">None.</div>
</div>
<div>
<div class="k">Recent receipts</div>
<div class="sd-empty" style="padding:10px 0">None.</div>
</div>
<div>
<div class="k">History in the books</div>
<div class="sd-list" style="margin-top:6px">
<div class="row"><span class="l">Requisitions</span><span class="r">0</span></div>
<div class="row"><span class="l">Requisition lines</span><span class="r">0</span></div>
<div class="row"><span class="l">Issues</span><span class="r">0</span></div>
<div class="row"><span class="l">Receipts</span><span class="r">0</span></div>
</div>
</div>
</div>
</div>
</div>
<div class="sd-col">
<div class="sd-card">
<h2>Needs you now</h2>
<div class="body" style="display:flex;flex-direction:column;gap:10px">
<div class="sd-seg">
<a class="" href="/Store/store-req-by-kind-approval">Approve </a>
<a class="" href="/Store/store-req-qc">QC </a>
<a class="" href="/Store/store-issue-list">Issue </a>
<a href="/Store/store-receive-list">Receive</a>
</div>
<div class="sd-list" style="border-top:1px solid var(--line)">
<div class="row"><span class="l">Requisitions waiting approval</span><span class="r"></span></div>
<div class="row"><span class="l">Approved, waiting QC check</span><span class="r"></span></div>
<div class="row"><span class="l">QC checked, waiting issue</span><span class="r"></span></div>
<div class="row"><span class="l">Issues posted today</span><span class="r"></span></div>
</div>
</div>
</div>
<div class="sd-card">
<h2>Stock ageing (provisional)</h2>
<div class="body">
<div class="sd-bars">
<div class="sd-empty">No stock lines.</div>
</div>
<div class="dim" style="margin-top:10px;font-size:12px;color:var(--muted)">Lines by the date they last moved.</div>
</div>
</div>
<div class="sd-card">
<h2>Data to fix</h2>
<div class="sd-list">
<div class="row"><span class="l">MRRs with item lines</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">Received vs issued (all time)</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">Items with no master record</span><span class="r">0</span></div>
<div class="row"><span class="l">Old-system codes to resolve</span><span class="r"><a href="#">open item mapping →</a></span></div>
<div class="row"><span class="l">Balance lines in negative</span><span class="r bad">0</span></div>
<div class="row"><span class="l">Ledger rows with a rate</span><span class="r"></span></div>
<div class="row"><span class="l">Transfer headers without quantity</span><span class="r">0</span></div>
</div>
</div>
<div class="sd-card">
<h2>Largest negative balances (old system history)</h2>
<div class="body flush">
<table class="sd-table">
<thead><tr><th>Item</th><th class="num">Balance</th></tr></thead>
<tbody><tr><td>Rib 1x1</td><td>22,913.00</td></tr><tr><td>Single Jersey 160 GSM</td><td>37,462.00</td></tr><tr><td>Rib 1x1</td><td>12,044.00</td></tr><tr><td>Sewing Thread</td><td>3,050.00</td></tr><tr><td>Zipper</td><td>6,402.00</td></tr><tr><td>Poly Bag</td><td>34,995.00</td></tr><tr><td>Main Label</td><td>32,022.00</td></tr><tr><td>Single Jersey 160 GSM</td><td>39,173.00</td></tr><tr><td>Sewing Thread</td><td>3,194.00</td></tr><tr><td>Single Jersey 160 GSM</td><td>8,662.00</td></tr><tr><td>Single Jersey 160 GSM</td><td>28,226.00</td></tr><tr><td>Sewing Thread</td><td>43,087.00</td></tr></tbody>
</table>
</div>
</div>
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
