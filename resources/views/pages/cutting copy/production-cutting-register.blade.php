@extends('layouts.app')

@section('title')
@verbatim
Cutting Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Cutting Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">629</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">70</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">14</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">45,994</b></div></div>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by</div><div>Supervisor / In-charge</div><div>Production Manager</div><div>Approved by</div></div></template>
<style>
.ck{color:#111;font-size:14px}.ck *{box-sizing:border-box}.ck .bx{border:1px solid #e5e7eb;border-radius:12px;background:#fff;padding:15px 17px;margin-bottom:13px}.ck .hd{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.ck h3{font-size:16.5px;font-weight:700;margin:0 auto 0 0}
.ck .b{background:#fff;color:#111;border:1px solid #111;border-radius:8px;padding:8px 15px;font-weight:600;font-size:14px;cursor:pointer;text-decoration:none}.ck .b.k,.ck a.b.k{background:#111!important;color:#fff!important}.ck td.w{white-space:normal;text-align:left}.ck td.w .b{margin:1px 0}.ck .b:disabled{opacity:.45;cursor:default}.ck .b.sm{padding:4px 10px;font-size:13px}
.ck .g{display:grid;gap:11px 14px;margin-top:12px;grid-template-columns:repeat(var(--n,7),minmax(0,1fr))}.ck label{display:block;font-size:12px;font-weight:600;color:#4b5563}.ck input,.ck select{width:100%;border:1px solid #9ca3af;border-radius:7px;padding:7px 9px;font-size:14px;font-weight:600;color:#111;background:#fff;height:37px;margin-top:4px}.ck input:disabled,.ck select:disabled,.ck .ro{background:#f3f4f6;border-color:#e5e7eb;font-weight:500}
.ck .ro{border:1px solid #e5e7eb;border-radius:7px;padding:8px 10px;height:37px;margin-top:4px;color:#111;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ck .kp{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:13px;margin-bottom:13px}.ck .kp>div{border:1px solid #e5e7eb;border-radius:12px;background:#fff;padding:11px 15px}.ck .kp b{display:block;font-size:22px;margin:2px 0}.ck .kp span{color:#6b7280;font-size:12.5px}
.ck .two{display:grid;grid-template-columns:1fr 1fr;gap:13px}.ck .two.w{grid-template-columns:5fr 4fr}.ck .sc{overflow-x:auto}
.ck table{border-collapse:collapse;width:100%;margin-top:11px}.ck th,.ck td{border:1px solid #e5e7eb;padding:7px 9px;font-size:14px;text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}.ck th{background:#f3f4f6;color:#374151;font-size:12.5px;text-align:center;position:static}.ck td.a{text-align:left}.ck td input{margin:0;height:32px;text-align:right;min-width:52px;padding:5px 7px}.ck td.a input{text-align:left}.ck tr.tt td{background:#002060;color:#fff;font-weight:700}
.ck .ok{color:#047857;font-weight:700}.ck .bad{color:#b91c1c;font-weight:700}.ck .s{color:#6b7280;font-size:12.5px}.ck .pk{position:relative}.ck .dd{position:absolute;z-index:60;top:64px;left:0;width:520px;max-height:340px;overflow:auto;background:#fff;border:1px solid #9ca3af;border-radius:9px;box-shadow:0 10px 28px rgba(0,0,0,.16)}.ck .dd div{padding:8px 12px;cursor:pointer;border-bottom:1px solid #f1f3f5}.ck .dd div:hover{background:#f3f4f6}
.ck .bar{height:26px;display:flex;border-radius:7px;overflow:hidden;margin:12px 0 5px;font-size:12px;font-weight:700;color:#fff}.ck .bar div{display:flex;align-items:center;justify-content:center;white-space:nowrap;overflow:hidden}.ck .msg{padding:10px 14px;border-radius:9px;margin-bottom:12px;font-weight:600;border:1px solid}.ck .msg.e{background:#fef2f2;border-color:#fecaca;color:#b91c1c}.ck .msg.g{background:#ecfdf5;border-color:#a7f3d0;color:#047857}
.ck .msg.g{display:block;margin-top:0}.ck .kp b span{font-size:inherit;color:inherit}.ck .kp b span.ok{color:#047857}.ck .kp b span.bad{color:#b91c1c}
.ck .tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:13px}
@media(max-width:1100px){.ck .two,.ck .two.w{grid-template-columns:1fr}.ck .g{grid-template-columns:repeat(3,minmax(0,1fr))}.ck .kp{grid-template-columns:repeat(2,minmax(0,1fr))}.ck .dd{width:90vw;max-width:520px}}
</style>
<style>.ck .reg{max-height:68vh;overflow:auto}.ck .reg table{margin-top:0}.ck .reg thead th{position:sticky;top:0;z-index:2}.ck .reg td.a{min-width:115px;max-width:230px;white-space:normal}.ck .reg td.n{white-space:nowrap;text-align:left}.ck .reg tr.od td{background:#fafafa;color:#4b5563}.ck .reg tr.tt td{position:sticky;bottom:0}</style>
<div class="ck">
<div class="tabs"><a class="b" href="/Cutting/production-cutting-entry">Cut Entry</a><a class="b k" href="/Cutting/production-cutting-register">Cutting Register</a><a class="b" href="/Cutting/production-cutting-bundles">Bundle Cards</a><a class="b" href="/Cutting/production-cutting-register-bundle">Bundle Register</a><a class="b" href="/Cutting/production-cutting-line">Bundle to Line</a></div>
<form class="bx" method="get"><div class="hd"><h3>Cutting Register</h3></div>
<div class="g" style="grid-template-columns:1.2fr 1.2fr 2fr 1fr auto">
<label>Cut from<br/><input name="from" type="date" value="2026-12-22"/></label><label>Cut to<br/><input name="to" type="date" value="2026-12-22"/></label>
<label>Search<input maxlength="80" name="q" placeholder="Job, style, buyer, PO, colour, country" value=""/></label>
<label>Cut Type<select name="kind"><option value="">All</option><option>Option A</option><option>Option B</option><option>Option C</option></select></label>
<button class="b k" name="view" style="align-self:start;margin-top:22px;height:37px" value="">Show</button></div></form>
<div class="kp"><div><span>Jobs cut in these dates</span><b>0</b></div><div><span>Order</span><b>0 pcs</b><span>most allowed 0</span></div><div><span>Cut in these dates</span><b>0 pcs</b><span>cut in all 0</span></div><div><span>Over / Short of the order</span><b><span class="ok">0</span></b><span>pcs, cut in all less order</span></div><div><span>Given to the lines</span><b>0 pcs</b><span>still in cutting 0</span></div></div>
<div class="bx"><div class="reg"><table><thead><tr><th>Job No</th><th>Buyer</th><th>Style</th><th>Country</th><th>Colour</th><th>Order</th><th>Most allowed</th><th>Cut in these dates</th><th>Cut in all</th><th>Over / Short</th><th>Cut %</th><th>Given to the lines</th><th>Still in cutting</th><th>Ship Date</th><th>Season</th></tr></thead><tbody><tr><td>SG-26-1200</td><td>Pull&amp;Bear</td><td>ST-4100</td><td>484</td><td>Red</td><td>SG-26-1200</td><td>912</td><td>11-Dec-2026</td><td>11,847</td><td>236</td><td>68.9%</td><td>2F-9</td><td>9,035</td><td>22-Dec-2026</td><td>408</td></tr><tr><td>SG-26-1213</td><td>Fashion Linq</td><td>ST-4107</td><td>903</td><td>White</td><td>SG-26-1213</td><td>195</td><td>16-Dec-2026</td><td>4,505</td><td>224</td><td>63.0%</td><td>2F-7</td><td>11,752</td><td>22-Dec-2026</td><td>261</td></tr><tr><td>SG-26-1226</td><td>Fashion Linq</td><td>ST-4114</td><td>440</td><td>Red</td><td>SG-26-1226</td><td>926</td><td>08-Dec-2026</td><td>2,568</td><td>172</td><td>54.6%</td><td>2F-12</td><td>5,602</td><td>11-Dec-2026</td><td>376</td></tr><tr><td>SG-26-1239</td><td>UCM Sportswear</td><td>ST-4121</td><td>42</td><td>Red</td><td>SG-26-1239</td><td>698</td><td>17-Dec-2026</td><td>9,874</td><td>433</td><td>58.9%</td><td>2F-3</td><td>4,382</td><td>18-Dec-2026</td><td>897</td></tr><tr><td>SG-26-1252</td><td>UCM Sportswear</td><td>ST-4128</td><td>247</td><td>White</td><td>SG-26-1252</td><td>637</td><td>20-Dec-2026</td><td>5,468</td><td>404</td><td>61.4%</td><td>1F-12</td><td>3,643</td><td>04-Dec-2026</td><td>178</td></tr><tr><td>SG-26-1265</td><td>Piazza Italia</td><td>ST-4135</td><td>425</td><td>Grey Melange</td><td>SG-26-1265</td><td>18</td><td>08-Dec-2026</td><td>1,464</td><td>26</td><td>95.8%</td><td>1F-5</td><td>4,986</td><td>01-Dec-2026</td><td>312</td></tr><tr><td>SG-26-1278</td><td>UCM Sportswear</td><td>ST-4142</td><td>10</td><td>Black</td><td>SG-26-1278</td><td>900</td><td>18-Dec-2026</td><td>10,191</td><td>99</td><td>80.0%</td><td>2F-14</td><td>3,312</td><td>01-Dec-2026</td><td>238</td></tr><tr><td>SG-26-1291</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>526</td><td>Grey Melange</td><td>SG-26-1291</td><td>585</td><td>11-Dec-2026</td><td>9,283</td><td>790</td><td>53.6%</td><td>2F-15</td><td>6,427</td><td>20-Dec-2026</td><td>741</td></tr><tr><td>SG-26-1304</td><td>Pearltex</td><td>ST-4156</td><td>112</td><td>Red</td><td>SG-26-1304</td><td>202</td><td>04-Dec-2026</td><td>6,132</td><td>438</td><td>70.4%</td><td>2F-10</td><td>1,947</td><td>10-Dec-2026</td><td>482</td></tr><tr><td>SG-26-1317</td><td>Piazza Italia</td><td>ST-4163</td><td>486</td><td>White</td><td>SG-26-1317</td><td>805</td><td>17-Dec-2026</td><td>4,484</td><td>931</td><td>67.2%</td><td>2F-2</td><td>4,002</td><td>10-Dec-2026</td><td>659</td></tr><tr><td>SG-26-1330</td><td>Deltex</td><td>ST-4170</td><td>473</td><td>Black</td><td>SG-26-1330</td><td>449</td><td>22-Dec-2026</td><td>10,698</td><td>420</td><td>56.0%</td><td>2F-8</td><td>9,927</td><td>03-Dec-2026</td><td>899</td></tr><tr><td>SG-26-1343</td><td>Reliance</td><td>ST-4177</td><td>225</td><td>Black</td><td>SG-26-1343</td><td>97</td><td>21-Dec-2026</td><td>7,672</td><td>388</td><td>55.6%</td><td>2F-6</td><td>4,010</td><td>16-Dec-2026</td><td>576</td></tr></tbody></table></div></div>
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
