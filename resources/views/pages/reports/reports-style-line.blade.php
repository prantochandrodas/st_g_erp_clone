@extends('layouts.app')

@section('title')
@verbatim
Style &amp; Line P/L · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Style &amp; Line P/L</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">337</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">74</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">12</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">89,346</b></div></div>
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
<div class="fld"><label>To</label><input name="to" type="date" value="2026-12-22"/></div>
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
<select name="buyer"><option value="">All</option>
<option>PEPCO</option><option>Fashion Linq</option><option>Deltex</option><option>UCM Sportswear</option><option>Pearltex</option><option>Piazza Italia</option><option>Reliance</option><option>Pull&amp;Bear</option></select></div>
<div class="fld"><label>Style</label><input name="style" placeholder="Style no" style="width:130px" value=""/></div>
<div class="fld"><label>Line</label>
<select name="line"><option value="">All</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></div>
<div class="fld"><label>Search</label><input data-search="" name="q" placeholder="Buyer or style…" type="search" value=""/></div>
<button class="btn btn-primary" type="submit">Load</button>
<a class="btn" href="#">Export Excel</a>
</form>
<div class="card"><div class="tablewrap">
<table class="grid" data-filterable="">
<thead><tr>
<th style="width:36px">#</th>
<th class="w110">Period</th>
<th class="w150" data-xf="">Buyer</th>
<th class="w150" data-xf="">Style</th>
<th class="w70" data-xf="">Line</th>
<th class="w90 r" data-sum="sum">Production</th>
<th class="w90 r" data-sum="avg">Manpower</th>
<th class="w90 r" data-sum="sum">OT Manpower</th>
<th class="w80 r" data-pct="" data-sum="avg">Efficiency %</th>
<th class="w80 r" data-sum="avg">CM Rate</th>
<th class="w110 r" data-sum="sum">Total Earning</th>
<th class="w105 r" data-sum="sum">Total Cost</th>
<th class="w95 r" data-sum="sum">Profit</th>
<th class="w95 r" data-sum="sum">Loss</th>
<th class="w110 r" data-sum="sum">Net P / L</th>
</tr></thead>
<tbody><tr><td>1</td><td>656</td><td>Deltex</td><td>ST-4100</td><td>2F-9</td><td>Single Jersey 160 GSM</td><td>SG-26-1200</td><td>SG-26-1200</td><td>59.6%</td><td>31,305.00</td><td>42,494.00</td><td>43,605.00</td><td>307</td><td>463</td><td>131</td></tr><tr><td>2</td><td>551</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>2F-7</td><td>Single Jersey 160 GSM</td><td>SG-26-1213</td><td>SG-26-1213</td><td>70.0%</td><td>38,764.00</td><td>33,167.00</td><td>27,103.00</td><td>693</td><td>313</td><td>573</td></tr><tr><td>3</td><td>436</td><td>Deltex</td><td>ST-4114</td><td>2F-12</td><td>Zipper</td><td>SG-26-1226</td><td>SG-26-1226</td><td>69.5%</td><td>22,395.00</td><td>1,737.00</td><td>24,012.00</td><td>295</td><td>507</td><td>738</td></tr><tr><td>4</td><td>400</td><td>UCM Sportswear</td><td>ST-4121</td><td>2F-3</td><td>Main Label</td><td>SG-26-1239</td><td>SG-26-1239</td><td>71.9%</td><td>35,596.00</td><td>7,357.00</td><td>8,023.00</td><td>538</td><td>55</td><td>267</td></tr><tr><td>5</td><td>302</td><td>UCM Sportswear</td><td>ST-4128</td><td>1F-12</td><td>Zipper</td><td>SG-26-1252</td><td>SG-26-1252</td><td>80.8%</td><td>7,337.00</td><td>37,268.00</td><td>44,917.00</td><td>420</td><td>645</td><td>842</td></tr><tr><td>6</td><td>809</td><td>Piazza Italia</td><td>ST-4135</td><td>1F-5</td><td>Main Label</td><td>SG-26-1265</td><td>SG-26-1265</td><td>85.9%</td><td>13,189.00</td><td>16,092.00</td><td>39,923.00</td><td>283</td><td>933</td><td>423</td></tr><tr><td>7</td><td>313</td><td>PEPCO</td><td>ST-4142</td><td>2F-14</td><td>Main Label</td><td>SG-26-1278</td><td>SG-26-1278</td><td>65.9%</td><td>40,843.00</td><td>40,859.00</td><td>38,371.00</td><td>816</td><td>630</td><td>451</td></tr><tr><td>8</td><td>854</td><td>PEPCO</td><td>ST-4149</td><td>2F-15</td><td>Single Jersey 160 GSM</td><td>SG-26-1291</td><td>SG-26-1291</td><td>92.7%</td><td>44,843.00</td><td>15,526.00</td><td>8,168.00</td><td>441</td><td>433</td><td>208</td></tr><tr><td>9</td><td>315</td><td>UCM Sportswear</td><td>ST-4156</td><td>2F-10</td><td>Sewing Thread</td><td>SG-26-1304</td><td>SG-26-1304</td><td>59.0%</td><td>14,667.00</td><td>2,811.00</td><td>9,966.00</td><td>930</td><td>584</td><td>134</td></tr><tr><td>10</td><td>458</td><td>Piazza Italia</td><td>ST-4163</td><td>2F-2</td><td>Poly Bag</td><td>SG-26-1317</td><td>SG-26-1317</td><td>54.0%</td><td>47,964.00</td><td>43,944.00</td><td>22,006.00</td><td>538</td><td>165</td><td>598</td></tr><tr><td>11</td><td>732</td><td>PEPCO</td><td>ST-4170</td><td>2F-8</td><td>Rib 1x1</td><td>SG-26-1330</td><td>SG-26-1330</td><td>64.9%</td><td>6,614.00</td><td>24,061.00</td><td>14,820.00</td><td>766</td><td>876</td><td>778</td></tr><tr><td>12</td><td>573</td><td>Reliance</td><td>ST-4177</td><td>2F-6</td><td>Main Label</td><td>SG-26-1343</td><td>SG-26-1343</td><td>91.0%</td><td>8,849.00</td><td>13,681.00</td><td>17,152.00</td><td>360</td><td>622</td><td>673</td></tr></tbody>
</table>
</div></div>
<div class="card" style="margin-top:12px"><div class="card-b small muted">
  CM Rate = total CM earning ÷ production. Manpower = man-days. OT Manpower = man-hours beyond
   regular hours. Efficiency = produce minutes ÷ available minutes.
  Cost uses CPM 0.0000 $/min. Net P/L = earning − cost.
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
