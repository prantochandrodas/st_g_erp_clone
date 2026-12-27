@extends('layouts.app')

@section('title')
@verbatim
Style Summary · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Style Summary</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">877</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">56</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">15</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">25,690</b></div></div>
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
<div class="fld"><label>As of</label><input max="" name="date" type="date" value="2026-12-22"/></div>
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<button class="btn btn-primary" type="submit">Load</button>
<button class="btn" onclick="window.print()" type="button">Print / PDF</button>
</form>
<div class="card"><div class="tablewrap">
<table class="grid compact" data-filterable="">
<thead><tr>
<th style="width:36px">#</th><th class="w110" data-xf="">Buyer</th><th class="w150" data-xf="">Style</th><th class="w100">Item</th>
<th class="w70 r" data-sum="sum">Order Qty</th><th class="w70 r" data-sum="sum">+2%</th><th class="w70 r" data-sum="avg">CM $</th><th class="w60 r" data-sum="avg">SMV</th>
<th class="w70 r" data-sum="sum">Cutting</th><th class="w70 r" data-sum="sum">Input</th><th class="w70 r" data-sum="sum">Output</th>
<th class="w70 r" data-sum="sum">Poly</th><th class="w80 r" data-sum="sum">Balance</th><th class="w80 r" data-pct="" data-sum="avg">Achieve %</th>
<th class="w80 r" data-pct="" data-sum="avg">Efficiency</th><th class="w90">Ship Date</th>
</tr></thead>
<tbody><tr><td>1</td><td>PEPCO</td><td>ST-4100</td><td>Single Jersey 160 GSM</td><td>SG-26-1200</td><td>63.3%</td><td>35,866.00</td><td>862</td><td>1,382</td><td>1,109</td><td>7,815</td><td>SG-26-1200</td><td>36,618.00</td><td>88.2%</td><td>60.6%</td><td>06-Dec-2026</td></tr><tr><td>2</td><td>Piazza Italia</td><td>ST-4107</td><td>Single Jersey 160 GSM</td><td>SG-26-1213</td><td>67.5%</td><td>23,055.00</td><td>458</td><td>5,803</td><td>1,067</td><td>1,662</td><td>SG-26-1213</td><td>12,613.00</td><td>80.3%</td><td>73.6%</td><td>20-Dec-2026</td></tr><tr><td>3</td><td>PEPCO</td><td>ST-4114</td><td>Sewing Thread</td><td>SG-26-1226</td><td>71.2%</td><td>2,121.00</td><td>802</td><td>9,596</td><td>6,780</td><td>1,515</td><td>SG-26-1226</td><td>17,533.00</td><td>71.2%</td><td>70.4%</td><td>19-Dec-2026</td></tr><tr><td>4</td><td>PEPCO</td><td>ST-4121</td><td>Main Label</td><td>SG-26-1239</td><td>73.8%</td><td>6,655.00</td><td>658</td><td>8,930</td><td>9,658</td><td>2,495</td><td>SG-26-1239</td><td>2,023.00</td><td>61.3%</td><td>81.3%</td><td>18-Dec-2026</td></tr><tr><td>5</td><td>Deltex</td><td>ST-4128</td><td>Zipper</td><td>SG-26-1252</td><td>58.7%</td><td>15,978.00</td><td>899</td><td>7,212</td><td>8,497</td><td>1,337</td><td>SG-26-1252</td><td>36,026.00</td><td>54.9%</td><td>62.4%</td><td>01-Dec-2026</td></tr><tr><td>6</td><td>UCM Sportswear</td><td>ST-4135</td><td>Main Label</td><td>SG-26-1265</td><td>60.7%</td><td>24,451.00</td><td>616</td><td>4,055</td><td>6,876</td><td>7,212</td><td>SG-26-1265</td><td>37,849.00</td><td>57.4%</td><td>91.5%</td><td>22-Dec-2026</td></tr><tr><td>7</td><td>PEPCO</td><td>ST-4142</td><td>Poly Bag</td><td>SG-26-1278</td><td>68.1%</td><td>9,768.00</td><td>169</td><td>11,738</td><td>4,170</td><td>6,461</td><td>SG-26-1278</td><td>23,550.00</td><td>71.1%</td><td>58.8%</td><td>08-Dec-2026</td></tr><tr><td>8</td><td>Pearltex</td><td>ST-4149</td><td>Sewing Thread</td><td>SG-26-1291</td><td>58.1%</td><td>25,559.00</td><td>901</td><td>5,700</td><td>1,313</td><td>3,594</td><td>SG-26-1291</td><td>46,834.00</td><td>90.2%</td><td>68.4%</td><td>20-Dec-2026</td></tr><tr><td>9</td><td>Fashion Linq</td><td>ST-4156</td><td>Sewing Thread</td><td>SG-26-1304</td><td>90.2%</td><td>24,315.00</td><td>569</td><td>4,730</td><td>3,344</td><td>591</td><td>SG-26-1304</td><td>16,587.00</td><td>60.8%</td><td>86.9%</td><td>11-Dec-2026</td></tr><tr><td>10</td><td>Fashion Linq</td><td>ST-4163</td><td>Rib 1x1</td><td>SG-26-1317</td><td>63.8%</td><td>6,179.00</td><td>853</td><td>11,478</td><td>11,010</td><td>9,670</td><td>SG-26-1317</td><td>24,114.00</td><td>90.9%</td><td>73.0%</td><td>20-Dec-2026</td></tr><tr><td>11</td><td>Pearltex</td><td>ST-4170</td><td>Poly Bag</td><td>SG-26-1330</td><td>58.6%</td><td>39,521.00</td><td>840</td><td>3,193</td><td>2,783</td><td>7,638</td><td>SG-26-1330</td><td>44,728.00</td><td>78.1%</td><td>82.1%</td><td>11-Dec-2026</td></tr><tr><td>12</td><td>Piazza Italia</td><td>ST-4177</td><td>Single Jersey 160 GSM</td><td>SG-26-1343</td><td>74.3%</td><td>38,780.00</td><td>65</td><td>8,264</td><td>3,400</td><td>1,108</td><td>SG-26-1343</td><td>33,862.00</td><td>75.9%</td><td>92.7%</td><td>15-Dec-2026</td></tr></tbody>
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
