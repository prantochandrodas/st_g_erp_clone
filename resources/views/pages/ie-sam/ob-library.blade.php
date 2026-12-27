@extends('layouts.app')

@section('title')
@verbatim
Operation Bulletin · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Operation Bulletin</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">177</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">64</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">5</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">21,928</b></div></div>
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
  .obl-tools{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:12px}
  .obl-tools .sp{flex:1}
  .obl-tools input,.obl-tools select{height:34px;border:1px solid #d7dfe9;border-radius:8px;padding:0 10px;font-size:13px;background:#fff}
  table.obl{border-collapse:separate;border-spacing:0;width:100%;font-size:12.8px;background:#fff}
  .obl th{background:#1e3a8a;color:#fff;font-size:10.5px;letter-spacing:.04em;text-transform:uppercase;padding:9px 10px;text-align:left;white-space:nowrap}
  .obl th.r,.obl td.r{text-align:right}
  .obl td{padding:8px 10px;border-bottom:1px solid #eef2f7;vertical-align:middle}
  .obl tr.rw{cursor:pointer}.obl tr.rw:hover td{background:#f8fafc}
  .obl .pic{width:46px;height:38px;border-radius:6px;object-fit:cover;background:#f1f5f9;display:block}
  .obl .st b{font-size:13.5px;color:#0f172a}.obl .st small{display:block;color:#64748b}
  .obl .obl-bal{display:inline-block;padding:2px 8px;border-radius:6px;font-weight:700}
  .obl .obl-bal.g{background:#dcfce7;color:#166534}.obl .obl-bal.y{background:#fef9c3;color:#854d0e}.obl .obl-bal.r{background:#fee2e2;color:#991b1b}
  .obl .acts button,.obl .acts a{font-size:12px}
  .obl-empty{padding:50px;text-align:center;color:#64748b;background:#fff;border:1px solid var(--line,#e5e7eb);border-radius:12px}
</style>
<div class="obl-tools no-print">
<span class="sp"></span>
<select id="f-buyer" onchange="F()"><option value="">All buyers</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<input id="f-q" oninput="F()" placeholder="Search style / item / operation…" style="width:280px" type="search"/>
</div>
<style>
  #obl-ov{position:fixed;inset:0;background:rgba(10,15,35,.5);backdrop-filter:blur(4px);z-index:4000;display:none;align-items:center;justify-content:center;padding:18px}
  #obl-ov.open{display:flex}
  #obl-md{background:#fff;border-radius:16px;width:560px;max-width:100%;max-height:90vh;overflow:auto;box-shadow:0 30px 80px rgba(0,0,0,.3)}
  #obl-md .h{background:linear-gradient(135deg,#1e3a8a,#4f46e5);color:#fff;padding:14px 18px;font-weight:800;font-size:16px;display:flex;justify-content:space-between;align-items:center}
  #obl-md .h button{background:rgba(255,255,255,.15);border:0;color:#fff;width:30px;height:30px;border-radius:8px;cursor:pointer;font-size:17px}
  #obl-md .b{padding:16px 18px;font-size:13px}
  #obl-md .f{padding:12px 18px;border-top:1px solid #eef2f7;display:flex;gap:8px;justify-content:flex-end}
  #obl-md label.l{display:block;font-size:10.5px;letter-spacing:.05em;text-transform:uppercase;color:#64748b;font-weight:700;margin:10px 0 3px}
  #obl-md input[type=text],#obl-md input[type=number],#obl-md select{width:100%;height:34px;border:1px solid #d7dfe9;border-radius:8px;padding:0 10px;font-size:13px}
  #obl-md .drop{border:2px dashed #93c5fd;border-radius:12px;padding:22px;text-align:center;background:#eff6ff;color:#1e40af;cursor:pointer}
  #obl-md .drop.over{background:#dbeafe}
  #obl-md .found{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;margin-top:10px;line-height:1.6}
  #obl-md .found b{color:#0f172a}
  #obl-md .warn{background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:9px;padding:8px 10px;margin-top:10px}
  #obl-md .err{color:#b91c1c;font-weight:700;margin-top:8px}
</style>
<div id="obl-ov" onclick="if(event.target.id==='obl-ov')OBL.close()"><div id="obl-md"><div class="h"><span id="obl-t"></span><button onclick="OBL.close()" type="button">×</button></div>
<div class="b" id="obl-b"></div><div class="f" id="obl-f"></div></div></div>
<datalist id="obl-buyers"></datalist>
<div class="card"><h3 style="padding:12px 16px;margin:0">Operation Bulletin — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>13-Dec-2026</td><td>SG-26-1200</td><td>UCM Sportswear</td><td>ST-4100</td><td>Main Label</td><td>11,335</td><td>3,584.00</td><td>Running</td></tr><tr><td>2</td><td>10-Dec-2026</td><td>SG-26-1213</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>Sewing Thread</td><td>1,878</td><td>29,740.00</td><td>Pending</td></tr><tr><td>3</td><td>14-Dec-2026</td><td>SG-26-1226</td><td>UCM Sportswear</td><td>ST-4114</td><td>Rib 1x1</td><td>3,225</td><td>17,563.00</td><td>Pending</td></tr><tr><td>4</td><td>09-Dec-2026</td><td>SG-26-1239</td><td>Pearltex</td><td>ST-4121</td><td>Zipper</td><td>7,342</td><td>37,349.00</td><td>Completed</td></tr><tr><td>5</td><td>15-Dec-2026</td><td>SG-26-1252</td><td>PEPCO</td><td>ST-4128</td><td>Sewing Thread</td><td>5,715</td><td>34,502.00</td><td>Approved</td></tr><tr><td>6</td><td>02-Dec-2026</td><td>SG-26-1265</td><td>Pull&amp;Bear</td><td>ST-4135</td><td>Zipper</td><td>11,619</td><td>29,942.00</td><td>Completed</td></tr><tr><td>7</td><td>16-Dec-2026</td><td>SG-26-1278</td><td>PEPCO</td><td>ST-4142</td><td>Single Jersey 160 GSM</td><td>11,665</td><td>38,962.00</td><td>Running</td></tr><tr><td>8</td><td>11-Dec-2026</td><td>SG-26-1291</td><td>Pearltex</td><td>ST-4149</td><td>Rib 1x1</td><td>7,910</td><td>45,888.00</td><td>Running</td></tr><tr><td>9</td><td>15-Dec-2026</td><td>SG-26-1304</td><td>Deltex</td><td>ST-4156</td><td>Poly Bag</td><td>9,573</td><td>11,864.00</td><td>Approved</td></tr><tr><td>10</td><td>17-Dec-2026</td><td>SG-26-1317</td><td>Fashion Linq</td><td>ST-4163</td><td>Zipper</td><td>5,764</td><td>28,435.00</td><td>Running</td></tr><tr><td>11</td><td>09-Dec-2026</td><td>SG-26-1330</td><td>Pull&amp;Bear</td><td>ST-4170</td><td>Zipper</td><td>1,669</td><td>32,269.00</td><td>Approved</td></tr><tr><td>12</td><td>05-Dec-2026</td><td>SG-26-1343</td><td>Deltex</td><td>ST-4177</td><td>Single Jersey 160 GSM</td><td>9,163</td><td>4,532.00</td><td>Completed</td></tr></tbody></table></div></div></main>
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
