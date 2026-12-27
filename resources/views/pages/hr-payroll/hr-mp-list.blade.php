@extends('layouts.app')

@section('title')
@verbatim
Manpower Budget · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Manpower Budget</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">390</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">54</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">21</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">16,322</b></div></div>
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
<div class="card"><div class="card-b mp-top">
<a class="btn" href="/HR-Payroll/hr-mp-status">Manpower Status</a>
<span class="small muted">One budget per company and year. HR submits, the Factory Manager and then the MD approve. An approved budget is changed only by a new revision.</span>
</div></div>
<div class="card">
<div class="card-b"><form class="mp-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<input aria-label="Year" inputmode="numeric" name="year" placeholder="Year" style="max-width:90px" value=""/><button class="btn" type="submit">Show</button></form></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Budget</th><th>Company</th><th>Year</th><th>Rev</th><th>Status</th><th class="num">Head count</th><th class="num">Monthly cost (Tk)</th><th>Submitted</th><th>FM</th><th>MD</th><th></th></tr></thead>
<tbody><tr><td>450</td><td>Shangu Apparels</td><td>351</td><td>705</td><td>Completed</td><td>127</td><td>02-Dec-2026</td><td>858</td><td>370</td><td>135</td><td></td></tr><tr><td>683</td><td>Shangu Apparels</td><td>225</td><td>681</td><td>Approved</td><td>307</td><td>16-Dec-2026</td><td>366</td><td>28</td><td>778</td><td></td></tr><tr><td>810</td><td>Shangu Apparels</td><td>518</td><td>920</td><td>Approved</td><td>215</td><td>16-Dec-2026</td><td>296</td><td>894</td><td>320</td><td></td></tr><tr><td>622</td><td>Shangu Apparels</td><td>607</td><td>563</td><td>Approved</td><td>216</td><td>05-Dec-2026</td><td>491</td><td>287</td><td>796</td><td></td></tr><tr><td>924</td><td>Shangu Apparels</td><td>793</td><td>875</td><td>Pending</td><td>602</td><td>10-Dec-2026</td><td>43</td><td>604</td><td>623</td><td></td></tr><tr><td>113</td><td>Shangu Apparels</td><td>11</td><td>362</td><td>Pending</td><td>165</td><td>22-Dec-2026</td><td>317</td><td>61</td><td>186</td><td></td></tr><tr><td>351</td><td>Shangu Apparels</td><td>368</td><td>470</td><td>Completed</td><td>263</td><td>11-Dec-2026</td><td>770</td><td>382</td><td>193</td><td></td></tr><tr><td>122</td><td>Shangu Apparels</td><td>816</td><td>861</td><td>Running</td><td>838</td><td>03-Dec-2026</td><td>751</td><td>582</td><td>475</td><td></td></tr><tr><td>107</td><td>Shangu Apparels</td><td>774</td><td>574</td><td>Approved</td><td>816</td><td>06-Dec-2026</td><td>619</td><td>412</td><td>482</td><td></td></tr><tr><td>46</td><td>Shangu Apparels</td><td>44</td><td>50</td><td>Approved</td><td>432</td><td>21-Dec-2026</td><td>723</td><td>145</td><td>435</td><td></td></tr><tr><td>601</td><td>Shangu Apparels</td><td>867</td><td>371</td><td>Approved</td><td>393</td><td>22-Dec-2026</td><td>761</td><td>177</td><td>378</td><td></td></tr><tr><td>183</td><td>Shangu Apparels</td><td>688</td><td>102</td><td>Running</td><td>15</td><td>21-Dec-2026</td><td>904</td><td>866</td><td>501</td><td></td></tr></tbody>
</table></div></div>
</div>
<style>.mp-top{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.mp-f{display:flex;gap:8px;align-items:center}.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}
.pill.st2{background:#fef9c3;color:#854d0e}.pill.st3{background:#ffedd5;color:#9a3412}.pill.st4,.pill.ok{background:#dcfce7;color:#166534}.bad{color:#b91c1c}</style>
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
