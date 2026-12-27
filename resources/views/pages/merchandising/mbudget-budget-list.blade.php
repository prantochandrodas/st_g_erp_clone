@extends('layouts.app')

@section('title')
@verbatim
Budget · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Budget</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">550</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">65</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">26</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">44,957</b></div></div>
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
<input inputmode="numeric" name="year" placeholder="Year" style="width:80px" value=""/>
<select name="status"><option value="">Every step</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
<input name="buyer" placeholder="Buyer" value=""/>
<input name="our_ref" placeholder="Job No" style="width:110px" value=""/>
<button class="btn" type="submit">Show</button>
</form>
</div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Budget ID</th><th>Budget Approval Status</th><th>Company</th><th>Budget No</th><th>Budget Date</th><th>Job No</th><th>Buyer</th><th>Style</th>
<th>Order Type</th><th class="num">SMV</th><th>First Del</th><th>Last Del</th><th class="num">GMT Qty</th><th class="num">GMT Value</th>
<th class="num">Budget Value</th><th class="num">CM Cost</th><th class="num">Surplus</th><th>AM No</th><th class="c">Report</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>Completed</td><td>Shangu Apparels</td><td>737</td><td>03-Dec-2026</td><td>SG-26-1200</td><td>Fashion Linq</td><td>ST-4100</td><td>SG-26-1200</td><td>829</td><td>121</td><td>424</td><td>5,440</td><td>34,369.00</td><td>2,467.00</td><td>25,806.00</td><td>382</td><td>139</td><td>SG-26-1200</td></tr><tr><td>SG-26-1213</td><td>Completed</td><td>Shangu Apparels</td><td>100</td><td>01-Dec-2026</td><td>SG-26-1213</td><td>PEPCO</td><td>ST-4107</td><td>SG-26-1213</td><td>164</td><td>525</td><td>237</td><td>10,958</td><td>6,540.00</td><td>7,133.00</td><td>37,425.00</td><td>209</td><td>628</td><td>SG-26-1213</td></tr><tr><td>SG-26-1226</td><td>Approved</td><td>Shangu Apparels</td><td>150</td><td>10-Dec-2026</td><td>SG-26-1226</td><td>Reliance</td><td>ST-4114</td><td>SG-26-1226</td><td>461</td><td>267</td><td>610</td><td>4,448</td><td>21,696.00</td><td>4,274.00</td><td>38,115.00</td><td>770</td><td>109</td><td>SG-26-1226</td></tr><tr><td>SG-26-1239</td><td>Completed</td><td>Shangu Apparels</td><td>322</td><td>20-Dec-2026</td><td>SG-26-1239</td><td>PEPCO</td><td>ST-4121</td><td>SG-26-1239</td><td>893</td><td>124</td><td>112</td><td>7,510</td><td>5,394.00</td><td>38,695.00</td><td>46,653.00</td><td>230</td><td>611</td><td>SG-26-1239</td></tr><tr><td>SG-26-1252</td><td>Running</td><td>Shangu Apparels</td><td>703</td><td>16-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>SG-26-1252</td><td>201</td><td>598</td><td>457</td><td>850</td><td>19,657.00</td><td>31,109.00</td><td>39,583.00</td><td>343</td><td>316</td><td>SG-26-1252</td></tr><tr><td>SG-26-1265</td><td>Running</td><td>Shangu Apparels</td><td>663</td><td>21-Dec-2026</td><td>SG-26-1265</td><td>Fashion Linq</td><td>ST-4135</td><td>SG-26-1265</td><td>106</td><td>830</td><td>538</td><td>8,622</td><td>23,509.00</td><td>16,199.00</td><td>25,366.00</td><td>127</td><td>334</td><td>SG-26-1265</td></tr><tr><td>SG-26-1278</td><td>Running</td><td>Shangu Apparels</td><td>746</td><td>10-Dec-2026</td><td>SG-26-1278</td><td>Piazza Italia</td><td>ST-4142</td><td>SG-26-1278</td><td>263</td><td>432</td><td>945</td><td>8,906</td><td>19,144.00</td><td>40,199.00</td><td>40,411.00</td><td>923</td><td>256</td><td>SG-26-1278</td></tr><tr><td>SG-26-1291</td><td>Completed</td><td>Shangu Apparels</td><td>486</td><td>09-Dec-2026</td><td>SG-26-1291</td><td>UCM Sportswear</td><td>ST-4149</td><td>SG-26-1291</td><td>148</td><td>570</td><td>673</td><td>2,597</td><td>37,771.00</td><td>2,197.00</td><td>6,411.00</td><td>273</td><td>894</td><td>SG-26-1291</td></tr><tr><td>SG-26-1304</td><td>Pending</td><td>Shangu Apparels</td><td>379</td><td>09-Dec-2026</td><td>SG-26-1304</td><td>UCM Sportswear</td><td>ST-4156</td><td>SG-26-1304</td><td>418</td><td>483</td><td>188</td><td>11,160</td><td>7,490.00</td><td>20,884.00</td><td>44,497.00</td><td>830</td><td>116</td><td>SG-26-1304</td></tr><tr><td>SG-26-1317</td><td>Pending</td><td>Shangu Apparels</td><td>497</td><td>21-Dec-2026</td><td>SG-26-1317</td><td>Reliance</td><td>ST-4163</td><td>SG-26-1317</td><td>54</td><td>927</td><td>205</td><td>6,923</td><td>26,827.00</td><td>46,102.00</td><td>29,041.00</td><td>210</td><td>393</td><td>SG-26-1317</td></tr><tr><td>SG-26-1330</td><td>Running</td><td>Shangu Apparels</td><td>422</td><td>22-Dec-2026</td><td>SG-26-1330</td><td>Reliance</td><td>ST-4170</td><td>SG-26-1330</td><td>537</td><td>415</td><td>202</td><td>6,898</td><td>10,431.00</td><td>34,772.00</td><td>23,327.00</td><td>579</td><td>486</td><td>SG-26-1330</td></tr><tr><td>SG-26-1343</td><td>Approved</td><td>Shangu Apparels</td><td>869</td><td>03-Dec-2026</td><td>SG-26-1343</td><td>UCM Sportswear</td><td>ST-4177</td><td>SG-26-1343</td><td>709</td><td>770</td><td>87</td><td>9,649</td><td>12,502.00</td><td>24,754.00</td><td>18,741.00</td><td>923</td><td>816</td><td>SG-26-1343</td></tr></tbody>
</table>
</div></div>
</div>
<style>.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}
.pill.st5,.pill.st6{background:#dcfce7;color:#166534}.pill.st4{background:#fef9c3;color:#854d0e}td.neg{color:#b91c1c}
td.c,th.c{text-align:center}a.rp{font-size:12px;color:#1d4ed8;text-decoration:none;white-space:nowrap}a.rp:hover{text-decoration:underline}</style>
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
