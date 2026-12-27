@extends('layouts.app')

@section('title')
@verbatim
IE Home · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>IE Home</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">787</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">73</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">23</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">55,238</b></div></div>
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
.ih-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:14px;margin-top:6px}
.ih-c{display:block;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:16px 18px;text-decoration:none;color:#0f172a;box-shadow:0 1px 2px rgba(15,23,42,.05);transition:border-color .15s,box-shadow .15s}
.ih-c:hover{border-color:#1e3a8a;box-shadow:0 6px 18px rgba(30,58,138,.12)}
.ih-c .ic{font-size:26px}.ih-c b{display:block;font-size:16px;margin:6px 0 2px}.ih-c small{color:#64748b;font-size:12.5px;line-height:1.4;display:block}
.ih-c .n{float:right;background:#eef2ff;color:#1e3a8a;font-weight:800;border-radius:999px;padding:2px 10px;font-size:13px}
.ih-h{font-size:13px;font-weight:800;color:#475569;margin:20px 0 4px}
</style>
<div class="ih-h">Studies &amp; skill</div>
<div class="ih-g">
<a class="ih-c" href="#"><span class="n"></span><span class="ic">⏱️</span><b>Capacity Study</b><small>Cycle-time study per process, capacity per hour, balancing — report &amp; PDF</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">📈</span><b>Production Study</b><small>One operator, 30 / 60 min: improvement graph and non-productive time — report &amp; PDF</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">📝</span><b>Operator Assessment</b><small>Skill test sheet: grade, designation, proposed salary — print sheet</small></a>
<a class="ih-c" href="#"><span class="ic">★</span><b>Skill Matrix</b><small>Who can run which process, how fast — by process or by operator</small></a>
</div>
<div class="ih-h">Bulletin &amp; SMV</div>
<div class="ih-g">
<a class="ih-c" href="#"><span class="n"></span><span class="ic">☷</span><b>Operation Bulletin</b><small>Every style's processes, SMV, machines and manpower — Excel / PDF upload, print, PDF</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">🔤</span><b>Motion Codes</b><small>Factory motion-code library with TMU — the base of every SMV</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">🧮</span><b>SMV Builder</b><small>Break an operation into motions: SMV = TMU × allowance</small></a>
<a class="ih-c" href="#"><span class="ic">🧩</span><b>Bulletin Builder</b><small>Pick operations from the SMV library: manpower, capacity, bottleneck — save as a bulletin</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">🧵</span><b>Thread Consumption</b><small>Thread per garment from seam length and stitch type</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">⚑</span><b>Critical Operation</b><small>Operations that need the best operators, line by line</small></a>
<a class="ih-c" href="#"><span class="ic">▩</span><b>Layout Manpower</b><small>Line layout and manpower by machine</small></a>
</div>
<div class="ih-h">Efficiency &amp; machines</div>
<div class="ih-g">
<a class="ih-c" href="#"><span class="ic">%</span><b>Line-wise Efficiency</b><small>Month by line: available min, earned min, efficiency</small></a>
<a class="ih-c" href="#"><span class="ic">▤</span><b>Floor-wise Efficiency</b><small>Month by floor</small></a>
<a class="ih-c" href="#"><span class="ic">🏆</span><b>Line Ranking</b><small>Lines from best to worst efficiency this month</small></a>
<a class="ih-c" href="#"><span class="n"></span><span class="ic">🛠</span><b>Machine Register</b><small>Every machine: asset no, cost, location, repair and parts history</small></a>
<a class="ih-c" href="#"><span class="ic">📱</span><b>IE on the phone</b><small>Start a capacity study, production study or assessment on the line — it shows here when saved</small></a>
</div>
<div class="card"><h3 style="padding:12px 16px;margin:0">IE Home — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>22-Dec-2026</td><td>SG-26-1200</td><td>Deltex</td><td>ST-4100</td><td>Zipper</td><td>1,398</td><td>12,984.00</td><td>Running</td></tr><tr><td>2</td><td>15-Dec-2026</td><td>SG-26-1213</td><td>Pearltex</td><td>ST-4107</td><td>Main Label</td><td>2,697</td><td>17,757.00</td><td>Running</td></tr><tr><td>3</td><td>12-Dec-2026</td><td>SG-26-1226</td><td>PEPCO</td><td>ST-4114</td><td>Sewing Thread</td><td>6,763</td><td>7,407.00</td><td>Pending</td></tr><tr><td>4</td><td>15-Dec-2026</td><td>SG-26-1239</td><td>Deltex</td><td>ST-4121</td><td>Main Label</td><td>11,246</td><td>32,219.00</td><td>Running</td></tr><tr><td>5</td><td>09-Dec-2026</td><td>SG-26-1252</td><td>UCM Sportswear</td><td>ST-4128</td><td>Single Jersey 160 GSM</td><td>7,257</td><td>36,447.00</td><td>Approved</td></tr><tr><td>6</td><td>11-Dec-2026</td><td>SG-26-1265</td><td>UCM Sportswear</td><td>ST-4135</td><td>Poly Bag</td><td>6,345</td><td>22,742.00</td><td>Approved</td></tr><tr><td>7</td><td>08-Dec-2026</td><td>SG-26-1278</td><td>Piazza Italia</td><td>ST-4142</td><td>Single Jersey 160 GSM</td><td>9,216</td><td>11,771.00</td><td>Approved</td></tr><tr><td>8</td><td>02-Dec-2026</td><td>SG-26-1291</td><td>Piazza Italia</td><td>ST-4149</td><td>Zipper</td><td>10,772</td><td>23,282.00</td><td>Running</td></tr><tr><td>9</td><td>03-Dec-2026</td><td>SG-26-1304</td><td>Fashion Linq</td><td>ST-4156</td><td>Zipper</td><td>3,139</td><td>15,061.00</td><td>Approved</td></tr><tr><td>10</td><td>21-Dec-2026</td><td>SG-26-1317</td><td>UCM Sportswear</td><td>ST-4163</td><td>Zipper</td><td>9,000</td><td>46,406.00</td><td>Approved</td></tr><tr><td>11</td><td>21-Dec-2026</td><td>SG-26-1330</td><td>UCM Sportswear</td><td>ST-4170</td><td>Rib 1x1</td><td>5,208</td><td>2,093.00</td><td>Running</td></tr><tr><td>12</td><td>14-Dec-2026</td><td>SG-26-1343</td><td>Fashion Linq</td><td>ST-4177</td><td>Rib 1x1</td><td>10,504</td><td>29,904.00</td><td>Pending</td></tr></tbody></table></div></div></main>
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
