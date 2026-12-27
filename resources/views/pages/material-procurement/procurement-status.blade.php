@extends('layouts.app')

@section('title')
@verbatim
Booking to Receive · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Booking to Receive</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">111</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">51</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">30</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">37,064</b></div></div>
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
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">Both companies</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select name="item"><option value="">Fabric + accessories</option>
<option value="F">Fabric</option>
<option value="A">Accessories</option></select>
<select name="stage"><option value="">Every stage</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
<input name="start" title="Book date from" type="date" value="2026-12-22"/>
<input name="end" title="Book date to" type="date" value="2026-12-22"/>
<input name="our_ref" placeholder="Job No" style="width:110px" value=""/>
<input name="supplier" placeholder="Supplier" style="width:140px" value=""/>
<input name="q" placeholder="Booking no, buyer, PI, supplier" style="min-width:210px" value=""/>
<button class="btn" type="submit">Show</button>
<a class="btn" href="/Material-Procurement/procurement-status">Clear</a>
<a class="btn" href="#">⬇ Excel</a>
</form>
</div></div>
<div class="card">
<div class="card-h"><h3>0 booking(s)</h3>
<span class="hint">one row per booking, with its whole chain</span></div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr>
<th>Booking No</th><th>Job No</th><th>Buyer</th><th>Item</th><th>Supplier</th>
<th>Book Date</th><th>Del. Date</th>
<th class="num">Book Amount</th><th>PI No</th><th class="num">PI Value</th>
<th>BTB LC</th><th>Rcv No</th><th class="num">Rcv Value</th><th class="num">Balance</th>
<th>Stage</th><th class="num">Days late</th><th></th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>SG-26-1200</td><td>Reliance</td><td>Sewing Thread</td><td>YKK Bangladesh</td><td>11-Dec-2026</td><td>21-Dec-2026</td><td>21,833.00</td><td>653</td><td>12,269.00</td><td>SG-26-1200</td><td>424</td><td>28,324.00</td><td>39,196.00</td><td>564</td><td>122</td><td></td></tr><tr><td>SG-26-1213</td><td>SG-26-1213</td><td>UCM Sportswear</td><td>Single Jersey 160 GSM</td><td>Coats BD</td><td>12-Dec-2026</td><td>19-Dec-2026</td><td>13,020.00</td><td>303</td><td>4,785.00</td><td>SG-26-1213</td><td>36</td><td>29,247.00</td><td>46,454.00</td><td>351</td><td>397</td><td></td></tr><tr><td>SG-26-1226</td><td>SG-26-1226</td><td>Reliance</td><td>Main Label</td><td>Coats BD</td><td>22-Dec-2026</td><td>15-Dec-2026</td><td>45,847.00</td><td>505</td><td>22,737.00</td><td>SG-26-1226</td><td>917</td><td>13,971.00</td><td>36,214.00</td><td>679</td><td>899</td><td></td></tr><tr><td>SG-26-1239</td><td>SG-26-1239</td><td>Pull&amp;Bear</td><td>Single Jersey 160 GSM</td><td>Square Fashions</td><td>08-Dec-2026</td><td>14-Dec-2026</td><td>7,093.00</td><td>945</td><td>35,579.00</td><td>SG-26-1239</td><td>746</td><td>27,105.00</td><td>25,143.00</td><td>312</td><td>88</td><td></td></tr><tr><td>SG-26-1252</td><td>SG-26-1252</td><td>Fashion Linq</td><td>Poly Bag</td><td>Square Fashions</td><td>20-Dec-2026</td><td>06-Dec-2026</td><td>16,441.00</td><td>694</td><td>15,678.00</td><td>SG-26-1252</td><td>862</td><td>22,637.00</td><td>38,691.00</td><td>250</td><td>248</td><td></td></tr><tr><td>SG-26-1265</td><td>SG-26-1265</td><td>Deltex</td><td>Zipper</td><td>YKK Bangladesh</td><td>08-Dec-2026</td><td>17-Dec-2026</td><td>27,042.00</td><td>801</td><td>3,806.00</td><td>SG-26-1265</td><td>339</td><td>22,196.00</td><td>43,018.00</td><td>905</td><td>282</td><td></td></tr><tr><td>SG-26-1278</td><td>SG-26-1278</td><td>PEPCO</td><td>Main Label</td><td>Square Fashions</td><td>09-Dec-2026</td><td>16-Dec-2026</td><td>21,131.00</td><td>392</td><td>13,664.00</td><td>SG-26-1278</td><td>445</td><td>6,195.00</td><td>32,146.00</td><td>67</td><td>419</td><td></td></tr><tr><td>SG-26-1291</td><td>SG-26-1291</td><td>UCM Sportswear</td><td>Rib 1x1</td><td>Envoy Textiles</td><td>04-Dec-2026</td><td>15-Dec-2026</td><td>10,024.00</td><td>185</td><td>22,111.00</td><td>SG-26-1291</td><td>61</td><td>20,550.00</td><td>26,251.00</td><td>257</td><td>657</td><td></td></tr><tr><td>SG-26-1304</td><td>SG-26-1304</td><td>PEPCO</td><td>Main Label</td><td>Envoy Textiles</td><td>20-Dec-2026</td><td>18-Dec-2026</td><td>25,223.00</td><td>40</td><td>33,101.00</td><td>SG-26-1304</td><td>922</td><td>10,536.00</td><td>8,802.00</td><td>113</td><td>198</td><td></td></tr><tr><td>SG-26-1317</td><td>SG-26-1317</td><td>Pull&amp;Bear</td><td>Main Label</td><td>Square Fashions</td><td>10-Dec-2026</td><td>01-Dec-2026</td><td>22,024.00</td><td>732</td><td>47,946.00</td><td>SG-26-1317</td><td>668</td><td>13,082.00</td><td>3,431.00</td><td>486</td><td>598</td><td></td></tr><tr><td>SG-26-1330</td><td>SG-26-1330</td><td>Pearltex</td><td>Single Jersey 160 GSM</td><td>YKK Bangladesh</td><td>08-Dec-2026</td><td>13-Dec-2026</td><td>38,262.00</td><td>714</td><td>8,928.00</td><td>SG-26-1330</td><td>645</td><td>47,009.00</td><td>36,131.00</td><td>591</td><td>76</td><td></td></tr><tr><td>SG-26-1343</td><td>SG-26-1343</td><td>Deltex</td><td>Zipper</td><td>Square Fashions</td><td>02-Dec-2026</td><td>11-Dec-2026</td><td>20,927.00</td><td>70</td><td>20,864.00</td><td>SG-26-1343</td><td>450</td><td>34,702.00</td><td>40,218.00</td><td>127</td><td>717</td><td></td></tr></tbody>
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
