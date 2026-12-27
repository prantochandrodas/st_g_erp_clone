@extends('layouts.app')

@section('title')
@verbatim
Shipment Register (FOB / CM) · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Shipment Register (FOB / CM)</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">168</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">72</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">16</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">34,351</b></div></div>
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
<div class="card"><div class="card-b sr-top">
<form class="sr-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option>
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
<input aria-label="Buyer" name="buyer" placeholder="Buyer" style="max-width:150px" value=""/>
<input aria-label="Ship from" name="frm" placeholder="Ship from" style="max-width:130px" value=""/>
<input aria-label="Ship to" name="to" placeholder="Ship to" style="max-width:130px" value=""/>
<input aria-label="Search" name="q" placeholder="Job No, style, PO, colour, LC, merchandiser" style="min-width:240px" value=""/>
<button class="btn" type="submit">Show</button>
<a class="btn" href="/Commercial/commercial-shipment-register">Excel</a>
</form>
<span class="small muted">FOB comes from the shipment line. CM comes from the order budget of the same Job No; a line with no budget shows no CM.</span>
</div></div>
<div class="card"><div class="card-b sr-sum">
<div class="sr-stat"><span>Lines</span><b>0</b></div>
<div class="sr-stat"><span>Quantity</span><b>0</b></div>
<div class="sr-stat"><span>FOB value</span><b>0.00</b></div>
<div class="sr-stat"><span>CM value</span><b>0.00</b></div>
</div></div>
<div class="card"><div class="card-b flush"><div class="tablewrap"><table class="grid sr">
<thead><tr><th>Job No</th><th>Co.</th><th>Buyer</th><th>Style / PO</th><th>Colour</th><th>Item</th>
<th class="num">Qty</th><th class="num">FOB</th><th class="num">FOB value</th><th class="num">CM / pc</th>
<th class="num">CM value</th><th>LC</th><th>Ship date</th><th>Merch.</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>648</td><td>Reliance</td><td>ST-4100</td><td>Black</td><td>Single Jersey 160 GSM</td><td>4,105</td><td>27,151.00</td><td>39,385.00</td><td>4,078.00</td><td>30,012.00</td><td>SG-26-1200</td><td>02-Dec-2026</td><td>645</td></tr><tr><td>SG-26-1213</td><td>254</td><td>UCM Sportswear</td><td>ST-4107</td><td>Navy</td><td>Single Jersey 160 GSM</td><td>3,111</td><td>39,669.00</td><td>12,572.00</td><td>21,830.00</td><td>1,603.00</td><td>SG-26-1213</td><td>15-Dec-2026</td><td>320</td></tr><tr><td>SG-26-1226</td><td>438</td><td>Pearltex</td><td>ST-4114</td><td>Grey Melange</td><td>Single Jersey 160 GSM</td><td>4,480</td><td>45,586.00</td><td>26,745.00</td><td>45,430.00</td><td>39,526.00</td><td>SG-26-1226</td><td>08-Dec-2026</td><td>433</td></tr><tr><td>SG-26-1239</td><td>326</td><td>Reliance</td><td>ST-4121</td><td>Grey Melange</td><td>Single Jersey 160 GSM</td><td>4,487</td><td>6,932.00</td><td>12,568.00</td><td>12,336.00</td><td>24,687.00</td><td>SG-26-1239</td><td>13-Dec-2026</td><td>201</td></tr><tr><td>SG-26-1252</td><td>17</td><td>Pearltex</td><td>ST-4128</td><td>Grey Melange</td><td>Poly Bag</td><td>6,446</td><td>8,729.00</td><td>23,155.00</td><td>36,179.00</td><td>26,470.00</td><td>SG-26-1252</td><td>11-Dec-2026</td><td>422</td></tr><tr><td>SG-26-1265</td><td>676</td><td>Fashion Linq</td><td>ST-4135</td><td>Black</td><td>Zipper</td><td>6,254</td><td>37,496.00</td><td>17,252.00</td><td>26,586.00</td><td>13,730.00</td><td>SG-26-1265</td><td>15-Dec-2026</td><td>300</td></tr><tr><td>SG-26-1278</td><td>362</td><td>UCM Sportswear</td><td>ST-4142</td><td>Grey Melange</td><td>Single Jersey 160 GSM</td><td>5,073</td><td>44,733.00</td><td>2,857.00</td><td>23,575.00</td><td>11,416.00</td><td>SG-26-1278</td><td>08-Dec-2026</td><td>732</td></tr><tr><td>SG-26-1291</td><td>142</td><td>Fashion Linq</td><td>ST-4149</td><td>Navy</td><td>Sewing Thread</td><td>9,427</td><td>9,575.00</td><td>37,570.00</td><td>30,252.00</td><td>31,808.00</td><td>SG-26-1291</td><td>08-Dec-2026</td><td>173</td></tr><tr><td>SG-26-1304</td><td>386</td><td>Piazza Italia</td><td>ST-4156</td><td>Navy</td><td>Main Label</td><td>7,138</td><td>25,900.00</td><td>42,444.00</td><td>39,259.00</td><td>14,835.00</td><td>SG-26-1304</td><td>10-Dec-2026</td><td>497</td></tr><tr><td>SG-26-1317</td><td>526</td><td>UCM Sportswear</td><td>ST-4163</td><td>Navy</td><td>Zipper</td><td>11,564</td><td>9,781.00</td><td>47,499.00</td><td>18,289.00</td><td>40,256.00</td><td>SG-26-1317</td><td>15-Dec-2026</td><td>611</td></tr><tr><td>SG-26-1330</td><td>386</td><td>UCM Sportswear</td><td>ST-4170</td><td>Grey Melange</td><td>Poly Bag</td><td>8,859</td><td>15,129.00</td><td>9,425.00</td><td>9,247.00</td><td>45,623.00</td><td>SG-26-1330</td><td>17-Dec-2026</td><td>103</td></tr><tr><td>SG-26-1343</td><td>565</td><td>Pearltex</td><td>ST-4177</td><td>Grey Melange</td><td>Single Jersey 160 GSM</td><td>11,272</td><td>38,403.00</td><td>10,707.00</td><td>21,567.00</td><td>2,183.00</td><td>SG-26-1343</td><td>13-Dec-2026</td><td>737</td></tr></tbody>
</table></div></div></div>
<style>
.sr-top{display:flex;flex-direction:column;gap:6px}
.sr-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.sr-sum{display:flex;gap:8px;flex-wrap:wrap}
.sr-stat{border:1px solid #e2e8f0;border-radius:8px;padding:5px 11px;min-width:110px;background:#fff}
.sr-stat span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.03em;color:#64748b}
.sr-stat b{display:block;font-size:14px;color:#0f172a}
.sr-stat i{display:block;font-size:11px;color:#64748b;font-style:normal}
.sr-stat.co{background:#f8fafc}
table.sr td{vertical-align:top}
.sr-wrap{max-width:220px;white-space:normal!important}
.nowrap{white-space:nowrap}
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
