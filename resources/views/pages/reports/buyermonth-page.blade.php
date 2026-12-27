@extends('layouts.app')

@section('title')
@verbatim
Buyer-wise Sewing · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Buyer-wise Sewing</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">199</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">67</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">12</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">38,667</b></div></div>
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
<style>
  .bm-kpis{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px;margin:0 0 14px}
  .bm-kpi{background:#fff;border:1px solid var(--line,#e5e7eb);border-radius:12px;padding:10px 14px;position:relative;overflow:hidden}
  .bm-kpi i{position:absolute;left:0;top:0;bottom:0;width:4px}
  .bm-kpi small{display:block;font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:#94a3b8;font-weight:700}
  .bm-kpi b{display:block;font-size:20px;color:#0f172a;margin-top:2px}
  .bm-kpi span{font-size:11px;color:#64748b}
  table.bm{border-collapse:separate;border-spacing:0;width:100%;font-size:12.8px}
  .bm th{background:#1e3a8a;color:#fff;font-size:10.5px;letter-spacing:.04em;text-transform:uppercase;padding:9px 10px;text-align:right;white-space:nowrap}
  .bm th.l,.bm td.l{text-align:left}
  .bm td{padding:8px 10px;border-bottom:1px solid #eef2f7;text-align:right;white-space:nowrap;vertical-align:middle}
  .bm tr.by{cursor:pointer}.bm tr.by:hover td{background:#f8fafc}
  .bm tr.by td.l b{font-size:13.5px;color:#0f172a}
  .bm .chev{display:inline-block;width:16px;color:#94a3b8;transition:transform .15s}
  .bm tr.by.open .chev{transform:rotate(90deg);color:#2563eb}
  .bm tr.st td{background:#fbfcfe;font-size:12px;color:#334155}
  .bm tr.st td.l{padding-left:34px}
  .bm tr.st small{color:#94a3b8}
  .bm tfoot td{background:#eef2ff;font-weight:800;border-top:2px solid #c7d2fe}
  .bm .share{display:flex;align-items:center;gap:8px;justify-content:flex-end}
  .bm .share i{display:block;height:8px;border-radius:4px;background:linear-gradient(90deg,#2563eb,#60a5fa);min-width:2px}
  .bm .share em{font-style:normal;width:44px;text-align:right}
  .bm .up{color:#047857;font-weight:700}.bm .dn{color:#b91c1c;font-weight:700}
  .bm .eff{display:inline-block;min-width:52px;padding:2px 7px;border-radius:6px;font-weight:700}
  .bm .eff.g{background:#dcfce7;color:#166534}.bm .eff.y{background:#fef9c3;color:#854d0e}.bm .eff.r{background:#fee2e2;color:#991b1b}
  .bm-empty{padding:40px;text-align:center;color:#94a3b8}
  @media print{.bm tr.st{display:table-row !important}.bm .chev{display:none}}
  @media (max-width:1100px){.bm-kpis{grid-template-columns:repeat(3,minmax(0,1fr))}}
</style>
<form class="toolbar no-print" method="get">
<div class="fld"><label>Month</label><input name="month" onchange="this.form.submit()" type="month" value="2026-12"/></div>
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
<div class="spacer"></div>
<button class="btn" onclick="BM.all(true)" type="button">Show all styles</button>
<button class="btn" onclick="BM.all(false)" type="button">Hide styles</button>
<a class="btn" href="#">⬇ Excel</a>
<button class="btn" onclick="BM.all(true);setTimeout(function(){window.print()},50)" type="button">Print / PDF</button>
</form>
<div class="bm-kpis">
<div class="bm-kpi"><i style="background:#2563eb"></i><small>Sewing pcs</small><b></b>
<span></span></div>
<div class="bm-kpi"><i style="background:#7c3aed"></i><small>Buyers</small><b>0</b><span> style(s)</span></div>
<div class="bm-kpi"><i style="background:#0ea5e9"></i><small>Lines</small><b></b><span> working day(s)</span></div>
<div class="bm-kpi"><i style="background:#14b8a6"></i><small>Earned minutes</small><b>0</b><span>output × SMV</span></div>
<div class="bm-kpi"><i style="background:#f59e0b"></i><small>Efficiency</small><b>0.0%</b><span>earned ÷ available min</span></div>
<div class="bm-kpi"><i style="background:#16a34a"></i><small>CM earned</small><b>$0</b><span>output × CM</span></div>
</div>
<div class="card"><div class="tablewrap">
<table class="bm">
<thead><tr>
<th class="l" style="width:34px">#</th><th class="l">Buyer</th><th>Styles</th><th>Lines</th><th>Days</th>
<th>Sewing Pcs</th><th style="width:170px">Share</th><th>Earned Min</th><th>Efficiency</th><th>CM Earned $</th>
<th></th><th>Change</th>
</tr></thead>
<tbody><tr><td>1</td><td>UCM Sportswear</td><td>ST-4100</td><td>2F-9</td><td>178</td><td>2,618</td><td>805</td><td>80</td><td>87.6%</td><td>42,769.00</td><td></td><td>207</td></tr><tr><td>2</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>2F-7</td><td>667</td><td>9,708</td><td>748</td><td>241</td><td>87.8%</td><td>10,785.00</td><td></td><td>371</td></tr><tr><td>3</td><td>Reliance</td><td>ST-4114</td><td>2F-12</td><td>489</td><td>5,322</td><td>788</td><td>571</td><td>80.6%</td><td>31,962.00</td><td></td><td>373</td></tr><tr><td>4</td><td>UCM Sportswear</td><td>ST-4121</td><td>2F-3</td><td>283</td><td>6,662</td><td>713</td><td>269</td><td>95.2%</td><td>45,687.00</td><td></td><td>200</td></tr><tr><td>5</td><td>Pull&amp;Bear</td><td>ST-4128</td><td>1F-12</td><td>12</td><td>5,107</td><td>376</td><td>260</td><td>80.8%</td><td>22,192.00</td><td></td><td>501</td></tr><tr><td>6</td><td>Pull&amp;Bear</td><td>ST-4135</td><td>1F-5</td><td>448</td><td>10,713</td><td>662</td><td>97</td><td>81.0%</td><td>24,952.00</td><td></td><td>166</td></tr><tr><td>7</td><td>Pearltex</td><td>ST-4142</td><td>2F-14</td><td>884</td><td>6,809</td><td>68</td><td>97</td><td>88.4%</td><td>22,479.00</td><td></td><td>812</td></tr><tr><td>8</td><td>Deltex</td><td>ST-4149</td><td>2F-15</td><td>553</td><td>6,154</td><td>658</td><td>606</td><td>52.7%</td><td>1,952.00</td><td></td><td>224</td></tr><tr><td>9</td><td>Fashion Linq</td><td>ST-4156</td><td>2F-10</td><td>681</td><td>5,300</td><td>266</td><td>632</td><td>56.5%</td><td>10,554.00</td><td></td><td>884</td></tr><tr><td>10</td><td>UCM Sportswear</td><td>ST-4163</td><td>2F-2</td><td>200</td><td>7,904</td><td>364</td><td>813</td><td>58.7%</td><td>27,577.00</td><td></td><td>820</td></tr><tr><td>11</td><td>Deltex</td><td>ST-4170</td><td>2F-8</td><td>634</td><td>11,772</td><td>632</td><td>810</td><td>56.0%</td><td>37,146.00</td><td></td><td>816</td></tr><tr><td>12</td><td>Pearltex</td><td>ST-4177</td><td>2F-6</td><td>212</td><td>8,601</td><td>719</td><td>228</td><td>75.4%</td><td>29,943.00</td><td></td><td>697</td></tr></tbody>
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
