@extends('layouts.app')

@section('title')
@verbatim
Shipment Alert · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Shipment Alert</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">580</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">67</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">28</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">52,316</b></div></div>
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
.s-f{display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin-bottom:12px}
.s-f label{font-size:11.5px;color:#64748b;display:flex;flex-direction:column;gap:3px}
.s-h{position:relative;text-align:center;background:linear-gradient(135deg,#0f2747,#1b3d6e);color:#fff;border-radius:14px;padding:14px 120px 12px;margin-bottom:12px}
.s-h img{position:absolute;left:16px;top:50%;transform:translateY(-50%);height:50px;max-width:140px;object-fit:contain;background:#fff;border-radius:8px;padding:4px}
.s-h .co{font-size:21px;font-weight:800}.s-h .ad{font-size:11.5px;color:#c9d7ef}
.s-h .ti{display:inline-block;margin-top:6px;font-size:12.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#0f2747;background:#ffd166;border-radius:999px;padding:3px 14px}
.s-h .dt{margin-top:6px;font-size:12px;color:#d6e2f7}.s-h .dt b{color:#fff}
.s-k{display:grid;grid-template-columns:repeat(8,1fr);gap:8px;margin-bottom:12px}
.s-k button{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:8px 6px;text-align:center;cursor:pointer;font:inherit;color:inherit}
.s-k button.on{outline:2px solid #1e3a8a;outline-offset:-2px}
.s-k small{display:block;font-size:10.5px;color:#64748b;text-transform:uppercase;font-weight:700;letter-spacing:.02em}.s-k b{font-size:20px}
.s-k .bad b{color:#dc2626}.s-k .warn b{color:#b45309}.s-k .ok b{color:#059669}
table.s{width:100%;border-collapse:collapse;font-size:12.5px}
table.s th{background:#1d2939;color:#fff;font-size:11px;padding:7px 6px;text-align:left;white-space:nowrap;position:sticky;top:0}
table.s td{padding:6px;border-bottom:1px solid #e2e8f0;vertical-align:top}
table.s .r{text-align:right;white-space:nowrap}
table.s tr.grp td{background:#eef2ff;font-weight:800;color:#1e3a8a;font-size:12px;letter-spacing:.03em}
table.s tr.grp.over td{background:#fee2e2;color:#991b1b}
table.s tr.tot td{background:#1e3a8a;color:#fff;font-weight:800}
.st{display:inline-block;border-radius:999px;padding:2px 9px;font-size:11px;font-weight:800;white-space:nowrap}
.st.late,.st.norate{background:#fee2e2;color:#b91c1c}.st.ok{background:#dcfce7;color:#047857}.st.ready{background:#dbeafe;color:#1d4ed8}.st.shipped{background:#e2e8f0;color:#475569}
.dl{font-weight:800}.dl.bad{color:#dc2626}.dl.warn{color:#b45309}
.fc small{display:block;color:#64748b;font-size:11px}
.pb{position:relative;height:8px;background:#f1f5f9;border-radius:4px;min-width:70px;margin-top:3px}
.pb i{position:absolute;left:0;top:0;bottom:0;border-radius:4px;background:#60a5fa}.pb i.p{background:#34d399}
.left b{color:#b91c1c}
.nd{margin-top:16px}
.nd summary{cursor:pointer;font-weight:800;color:#b45309;padding:8px 0}
.empty{text-align:center;color:#94a3b8;padding:40px}
@media print{
  @page{size:A4 landscape;margin:7mm}
  html,body,.main{background:#fff !important}
  .sidebar,.topbar,.no-print{display:none !important}
  .main{margin:0 !important;padding:0 !important}
  .s-h,table.s th,table.s tr.grp td,table.s tr.tot td,.st,.pb i{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .s-h{border-radius:0;padding:6px 110px}.s-h .co{font-size:16px}.s-h img{height:36px;left:8px}
  table.s{font-size:8.5px}table.s th{font-size:7.5px;padding:3px;position:static}table.s td{padding:3px}
  .s-k b{font-size:13px}.nd{display:none}
  .card,.tablewrap{overflow:visible !important;box-shadow:none !important}
}
</style>
<form class="s-f no-print" method="get">
<label>As of date<input max="" name="date" type="date" value="2026-12-22"/></label>
<label>Ships within<select name="days"><option value="7">7 days</option><option value="14">14 days</option><option value="30">30 days</option><option value="60">60 days</option><option value="90">90 days</option></select></label>
<label>Buyer<select name="buyer"><option value="">All buyers</option><option>PEPCO</option><option>Fashion Linq</option><option>Deltex</option><option>UCM Sportswear</option><option>Pearltex</option><option>Piazza Italia</option><option>Reliance</option><option>Pull&amp;Bear</option></select></label>
<label>Find style / PO<input id="s-q" placeholder="style, PO, buyer…" type="search"/></label>
<button class="btn btn-primary" type="submit">Show</button>
<span class="spacer"></span>
<a class="btn" href="#">Export Excel</a>
<button class="btn" onclick="window.print()" type="button">🖨 Print / PDF</button>
</form>
<div class="s-h">
<div class="co"></div>
<div class="ti">Shipment Alert</div>
<div class="dt">As of <b></b> · ships within <b> days</b> · overdue not shipped included</div></div>
<div class="s-k">
<button class="on" data-f="" type="button"><small>Orders</small><b>0</b></button>
<button class="" data-f="over" type="button"><small>Overdue</small><b></b></button>
<button class="" data-f="week" type="button"><small>This week</small><b></b></button>
<button class="" data-f="risk" type="button"><small>Will be late</small><b>0</b></button>
<button class="" data-f="norate" type="button"><small>No production</small><b>0</b></button>
<button class="ok" data-f="ready" type="button"><small>Ready / shipped</small><b>0</b></button>
<button class="bad" data-f="" type="button"><small>Sewing left</small><b>0</b></button>
<button class="warn" data-f="" type="button"><small>Finishing left</small><b>0</b></button>
</div>
<div class="card tablewrap">
</div>
<div class="card"><h3 style="padding:12px 16px;margin:0">Shipment Alert — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>14-Dec-2026</td><td>SG-26-1200</td><td>Pearltex</td><td>ST-4100</td><td>Poly Bag</td><td>3,314</td><td>28,348.00</td><td>Running</td></tr><tr><td>2</td><td>02-Dec-2026</td><td>SG-26-1213</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>Sewing Thread</td><td>2,570</td><td>5,354.00</td><td>Pending</td></tr><tr><td>3</td><td>11-Dec-2026</td><td>SG-26-1226</td><td>Pull&amp;Bear</td><td>ST-4114</td><td>Main Label</td><td>5,779</td><td>47,553.00</td><td>Running</td></tr><tr><td>4</td><td>04-Dec-2026</td><td>SG-26-1239</td><td>Deltex</td><td>ST-4121</td><td>Rib 1x1</td><td>5,809</td><td>35,087.00</td><td>Running</td></tr><tr><td>5</td><td>21-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>Rib 1x1</td><td>1,470</td><td>3,732.00</td><td>Pending</td></tr><tr><td>6</td><td>22-Dec-2026</td><td>SG-26-1265</td><td>PEPCO</td><td>ST-4135</td><td>Main Label</td><td>4,636</td><td>33,283.00</td><td>Approved</td></tr><tr><td>7</td><td>14-Dec-2026</td><td>SG-26-1278</td><td>UCM Sportswear</td><td>ST-4142</td><td>Main Label</td><td>11,532</td><td>11,789.00</td><td>Approved</td></tr><tr><td>8</td><td>07-Dec-2026</td><td>SG-26-1291</td><td>Piazza Italia</td><td>ST-4149</td><td>Single Jersey 160 GSM</td><td>8,240</td><td>31,298.00</td><td>Pending</td></tr><tr><td>9</td><td>05-Dec-2026</td><td>SG-26-1304</td><td>Fashion Linq</td><td>ST-4156</td><td>Sewing Thread</td><td>10,820</td><td>7,916.00</td><td>Running</td></tr><tr><td>10</td><td>13-Dec-2026</td><td>SG-26-1317</td><td>Pearltex</td><td>ST-4163</td><td>Poly Bag</td><td>5,120</td><td>15,974.00</td><td>Completed</td></tr><tr><td>11</td><td>05-Dec-2026</td><td>SG-26-1330</td><td>Pearltex</td><td>ST-4170</td><td>Single Jersey 160 GSM</td><td>10,416</td><td>13,027.00</td><td>Approved</td></tr><tr><td>12</td><td>17-Dec-2026</td><td>SG-26-1343</td><td>Piazza Italia</td><td>ST-4177</td><td>Zipper</td><td>8,007</td><td>21,372.00</td><td>Approved</td></tr></tbody></table></div></div></main>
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
