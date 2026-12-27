@extends('layouts.app')

@section('title')
@verbatim
WIP / Balance Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>WIP / Balance Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">662</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">65</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">26</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">81,246</b></div></div>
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
<form class="toolbar no-print" method="get">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>To</label><input max="" name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld"><label>Buyer</label>
<select name="buyer" onchange="this.form.submit()">
<option value="">All buyers</option>
<option>PEPCO</option><option>Fashion Linq</option><option>Deltex</option><option>UCM Sportswear</option><option>Pearltex</option><option>Piazza Italia</option><option>Reliance</option><option>Pull&amp;Bear</option></select>
</div>
<div class="fld"><label>Status</label>
<select name="status" onchange="this.form.submit()">
<option value="running">Running</option>
<option value="closed">Closed</option>
<option value="all">All</option>
</select>
</div>
<div class="fld"><label>Search</label>
<input autocomplete="off" data-search="" name="q" placeholder="Buyer or style…" type="search" value=""/>
</div>
<button class="btn btn-primary" type="submit">Load</button>
<div class="spacer"></div>
<span class="small muted">Click a style or a number to see every date — and edit it</span>
</form>
<div class="card"><div class="tablewrap">
<table class="grid compact" data-filterable="">
<thead><tr>
<th style="width:3%">#</th>
<th data-xf="" style="width:13%">Buyer</th>
<th data-xf="" style="width:14%">Style</th>
<th style="width:9%">Item</th>
<th data-sum="sum" style="width:9%">Order Qty</th>
<th data-sum="sum" style="width:10%">Cutting</th>
<th data-sum="sum" style="width:10%">Input</th>
<th data-sum="sum" style="width:10%">Sewing</th>
<th data-sum="sum" style="width:10%">Finishing</th>
<th data-pct="" data-sum="avg" style="width:6%">Done %</th>
<th style="width:6%">Ship</th>
</tr></thead>
<tbody><tr><td>1</td><td>Deltex</td><td>ST-4100</td><td>Single Jersey 160 GSM</td><td>SG-26-1200</td><td>7,939</td><td>6,664</td><td>7,786</td><td>3,622</td><td>53.1%</td><td>876</td></tr><tr><td>2</td><td>Deltex</td><td>ST-4107</td><td>Main Label</td><td>SG-26-1213</td><td>9,991</td><td>10,381</td><td>9,155</td><td>6,756</td><td>68.6%</td><td>6,503</td></tr><tr><td>3</td><td>PEPCO</td><td>ST-4114</td><td>Zipper</td><td>SG-26-1226</td><td>613</td><td>3,856</td><td>1,000</td><td>2,229</td><td>72.2%</td><td>6,419</td></tr><tr><td>4</td><td>Pearltex</td><td>ST-4121</td><td>Poly Bag</td><td>SG-26-1239</td><td>4,830</td><td>7,032</td><td>1,628</td><td>3,927</td><td>63.4%</td><td>3,497</td></tr><tr><td>5</td><td>Fashion Linq</td><td>ST-4128</td><td>Single Jersey 160 GSM</td><td>SG-26-1252</td><td>6,935</td><td>3,003</td><td>7,939</td><td>7,733</td><td>69.8%</td><td>2,785</td></tr><tr><td>6</td><td>Pearltex</td><td>ST-4135</td><td>Single Jersey 160 GSM</td><td>SG-26-1265</td><td>4,068</td><td>11,458</td><td>1,695</td><td>4,788</td><td>67.8%</td><td>4,291</td></tr><tr><td>7</td><td>Reliance</td><td>ST-4142</td><td>Zipper</td><td>SG-26-1278</td><td>8,679</td><td>572</td><td>5,804</td><td>3,565</td><td>60.5%</td><td>10,803</td></tr><tr><td>8</td><td>Deltex</td><td>ST-4149</td><td>Sewing Thread</td><td>SG-26-1291</td><td>2,551</td><td>11,574</td><td>11,728</td><td>10,468</td><td>81.5%</td><td>1,191</td></tr><tr><td>9</td><td>Piazza Italia</td><td>ST-4156</td><td>Rib 1x1</td><td>SG-26-1304</td><td>8,857</td><td>7,910</td><td>4,236</td><td>5,907</td><td>95.5%</td><td>9,094</td></tr><tr><td>10</td><td>Piazza Italia</td><td>ST-4163</td><td>Main Label</td><td>SG-26-1317</td><td>3,567</td><td>7,377</td><td>7,746</td><td>3,506</td><td>66.8%</td><td>5,998</td></tr><tr><td>11</td><td>Pearltex</td><td>ST-4170</td><td>Poly Bag</td><td>SG-26-1330</td><td>4,299</td><td>10,430</td><td>515</td><td>5,933</td><td>78.0%</td><td>6,438</td></tr><tr><td>12</td><td>Pearltex</td><td>ST-4177</td><td>Sewing Thread</td><td>SG-26-1343</td><td>2,001</td><td>11,708</td><td>3,517</td><td>3,530</td><td>90.1%</td><td>9,461</td></tr></tbody>
</table>
</div></div>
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
