@extends('layouts.app')

@section('title')
@verbatim
Export Invoices with Job No · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Export Invoices with Job No</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">774</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">69</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">22</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">86,345</b></div></div>
<nav aria-label="Same subject" class="sis no-print"><a href="#">Export Invoice</a><a aria-current="page" class="on" href="/Commercial/commercial-invoice-register">Export Invoices with Job No</a></nav>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by (Commercial)</div><div>Commercial Officer</div><div>Head of Commercial</div><div>Approved by</div></div></template>
<div class="card"><div class="card-b iv-top">
<form class="iv-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<input aria-label="From" name="frm" placeholder="Date from" style="max-width:120px" value=""/>
<input aria-label="To" name="to" placeholder="Date to" style="max-width:120px" value=""/>
<input aria-label="Search" name="q" placeholder="Invoice no, ID, buyer, LC, file, Job No, EXP" style="min-width:250px" value=""/>
<button class="btn" type="submit">Show</button>
<a class="btn" href="#">Excel</a>
</form>
<span class="small muted">The Job No comes from the old system's invoice detail. A dash means the invoice mixes several orders — open it to see them.</span>
</div></div>
<div class="card"><div class="card-b iv-sum">
<div class="iv-stat"><span>Invoices</span><b>0.0</b></div>
<div class="iv-stat"><span>Quantity</span><b>0</b></div>
<div class="iv-stat"><span>Value</span><b>0.00</b></div>
</div></div>
<div class="card"><div class="card-b flush"><div class="tablewrap"><table class="grid iv">
<thead><tr><th>Invoice</th><th>Date</th><th>Co.</th><th>Buyer</th><th>Job No</th><th>LC / file</th>
<th class="num">Qty</th><th class="num">Value</th><th>EXP no</th><th>Status</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>01-Dec-2026</td><td>108</td><td>UCM Sportswear</td><td>SG-26-1200</td><td>SG-26-1200</td><td>4,783</td><td>2,359.00</td><td>867</td><td>Completed</td></tr><tr><td>SG-26-1213</td><td>17-Dec-2026</td><td>254</td><td>Pull&amp;Bear</td><td>SG-26-1213</td><td>SG-26-1213</td><td>2,185</td><td>24,183.00</td><td>900</td><td>Approved</td></tr><tr><td>SG-26-1226</td><td>06-Dec-2026</td><td>56</td><td>Pearltex</td><td>SG-26-1226</td><td>SG-26-1226</td><td>2,516</td><td>31,664.00</td><td>515</td><td>Running</td></tr><tr><td>SG-26-1239</td><td>04-Dec-2026</td><td>134</td><td>Fashion Linq</td><td>SG-26-1239</td><td>SG-26-1239</td><td>7,146</td><td>10,175.00</td><td>564</td><td>Pending</td></tr><tr><td>SG-26-1252</td><td>08-Dec-2026</td><td>160</td><td>Pull&amp;Bear</td><td>SG-26-1252</td><td>SG-26-1252</td><td>6,998</td><td>11,969.00</td><td>855</td><td>Approved</td></tr><tr><td>SG-26-1265</td><td>21-Dec-2026</td><td>408</td><td>Reliance</td><td>SG-26-1265</td><td>SG-26-1265</td><td>10,281</td><td>40,704.00</td><td>548</td><td>Approved</td></tr><tr><td>SG-26-1278</td><td>13-Dec-2026</td><td>63</td><td>Piazza Italia</td><td>SG-26-1278</td><td>SG-26-1278</td><td>6,046</td><td>27,460.00</td><td>256</td><td>Running</td></tr><tr><td>SG-26-1291</td><td>14-Dec-2026</td><td>873</td><td>Piazza Italia</td><td>SG-26-1291</td><td>SG-26-1291</td><td>7,063</td><td>37,970.00</td><td>64</td><td>Running</td></tr><tr><td>SG-26-1304</td><td>17-Dec-2026</td><td>160</td><td>Piazza Italia</td><td>SG-26-1304</td><td>SG-26-1304</td><td>4,584</td><td>28,865.00</td><td>689</td><td>Approved</td></tr><tr><td>SG-26-1317</td><td>12-Dec-2026</td><td>121</td><td>Deltex</td><td>SG-26-1317</td><td>SG-26-1317</td><td>1,634</td><td>22,456.00</td><td>453</td><td>Pending</td></tr><tr><td>SG-26-1330</td><td>17-Dec-2026</td><td>695</td><td>PEPCO</td><td>SG-26-1330</td><td>SG-26-1330</td><td>4,194</td><td>10,336.00</td><td>440</td><td>Completed</td></tr><tr><td>SG-26-1343</td><td>15-Dec-2026</td><td>658</td><td>PEPCO</td><td>SG-26-1343</td><td>SG-26-1343</td><td>1,159</td><td>3,452.00</td><td>896</td><td>Running</td></tr></tbody>
</table></div></div></div>
<style>
.iv-top{display:flex;flex-direction:column;gap:6px}.iv-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.iv-sum{display:flex;gap:8px;flex-wrap:wrap}
.iv-stat{border:1px solid #e2e8f0;border-radius:8px;padding:5px 11px;min-width:100px;background:#fff}
.iv-stat span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.03em;color:#64748b}
.iv-stat b{display:block;font-size:14px;color:#0f172a}.iv-stat i{display:block;font-size:11px;color:#64748b;font-style:normal}
.iv-wrap{max-width:220px;white-space:normal!important}.nowrap{white-space:nowrap}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#f1f5f9;color:#475569;white-space:nowrap}
.pill.st3{background:#dcfce7;color:#166534}.pill.st1{background:#f1f5f9;color:#475569}.pill.st2{background:#fef9c3;color:#854d0e}
</style>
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
