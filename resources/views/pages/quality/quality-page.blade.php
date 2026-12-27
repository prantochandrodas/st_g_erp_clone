@extends('layouts.app')

@section('title')
@verbatim
Line QC Report · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Line QC Report</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">197</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">71</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">13</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">47,613</b></div></div>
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
.q-tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px}
.q-tabs a{padding:7px 14px;border-radius:999px;border:1px solid #cbd5e1;background:#fff;font-weight:600;font-size:13px;color:#334155;text-decoration:none}
.q-tabs a.on{background:#1e3a8a;border-color:#1e3a8a;color:#fff}
.q-f{display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin-bottom:12px}
.q-f label{font-size:11.5px;color:#64748b;display:flex;flex-direction:column;gap:3px}
.q-h{position:relative;text-align:center;background:linear-gradient(135deg,#0f2747,#1b3d6e);color:#fff;border-radius:14px;padding:14px 120px 12px;margin-bottom:12px}
.q-h img{position:absolute;left:16px;top:50%;transform:translateY(-50%);height:50px;max-width:140px;object-fit:contain;background:#fff;border-radius:8px;padding:4px}
.q-h .co{font-size:21px;font-weight:800}.q-h .ad{font-size:11.5px;color:#c9d7ef}
.q-h .ti{display:inline-block;margin-top:6px;font-size:12.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#0f2747;background:#ffd166;border-radius:999px;padding:3px 14px}
.q-h .dt{margin-top:6px;font-size:12px;color:#d6e2f7}.q-h .dt b{color:#fff}
.q-k{display:grid;grid-template-columns:repeat(8,1fr);gap:8px;margin-bottom:12px}
.q-k div{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:8px;text-align:center}
.q-k small{display:block;font-size:10.5px;color:#64748b;text-transform:uppercase;font-weight:700}.q-k b{font-size:19px}
table.q{width:100%;border-collapse:collapse;font-size:12.5px}
table.q th{background:#1d2939;color:#fff;font-size:11px;padding:7px 6px;text-align:left;white-space:nowrap}
table.q td{padding:6px;border-bottom:1px solid #e2e8f0;vertical-align:top}
table.q .r{text-align:right}
table.q td:first-child{white-space:nowrap}
table.q tr.sub td{background:#eef2ff;font-weight:700}
table.q tr.tot td{background:#1e3a8a;color:#fff;font-weight:800}
table.q tr.tot td b{color:#fff}
.q-ok{color:#059669}.q-warn{color:#b45309}.q-bad{color:#dc2626}
.q-chip{display:inline-block;background:#fff1f2;color:#991b1b;border-radius:999px;padding:1px 8px;margin:1px 2px;font-size:11.5px;white-space:nowrap}
.q-note{font-size:11.5px;color:#475569}
.hc{text-align:center;font-size:11.5px;min-width:46px}
.hc b{display:block;font-size:12.5px}.hc small{color:#64748b}
.hc.g{background:#ecfdf5}.hc.y{background:#fffbeb}.hc.rd{background:#fef2f2}.hc.e{color:#cbd5e1}
.bar{position:relative;height:12px;background:#f1f5f9;border-radius:4px;min-width:120px}
.bar i{position:absolute;left:0;top:0;bottom:0;border-radius:4px;background:#f87171}
.bar.b i{background:#60a5fa}
.q-two{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.vbars{display:flex;gap:4px;align-items:flex-end;height:150px;padding:6px 4px 0;overflow-x:auto}
.vbars{justify-content:center}
.vbars div{flex:1 0 22px;max-width:56px;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%}
.vbars i{display:block;width:70%;border-radius:4px 4px 0 0;background:#60a5fa}
.vbars i.w{background:#fbbf24}.vbars i.x{background:#f87171}
.vbars small{font-size:9.5px;color:#64748b}.vbars b{font-size:9.5px}
.empty{text-align:center;color:#94a3b8;padding:40px}
@media print{
  @page{size:A4 landscape;margin:7mm}
  html,body,.main{background:#fff !important}
  .sidebar,.topbar,.no-print{display:none !important}
  .main{margin:0 !important;padding:0 !important}
  .q-h,table.q th,table.q tr.sub td,table.q tr.tot td,.hc,.bar i,.vbars i,.q-chip{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .q-h{border-radius:0;padding:6px 110px}.q-h .co{font-size:16px}.q-h img{height:36px;left:8px}
  table.q{font-size:9px}table.q th{font-size:8px;padding:4px}table.q td{padding:3px 4px}
  .card,.tablewrap{overflow:visible !important;box-shadow:none !important}
  .q-k b{font-size:14px}
}
</style>
<div class="no-print">
<div class="q-tabs"></div>
<form class="q-f" method="get">
<input name="view" type="hidden" value=""/>
<label>From<input name="from" type="date" value="2026-12-22"/></label><label>To<input name="to" type="date" value="2026-12-22"/></label>
<label>Factory<select name="factory"><option>Shangu Apparels</option><option>Shangu Knit</option></select></label>
<label>Floor<select name="floor"><option value="">All floors</option><option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select></label>
<button class="btn btn-primary" type="submit">Show</button>
<span class="spacer"></span>
<a class="btn" href="#">Export Excel</a>
<button class="btn" onclick="window.print()" type="button">🖨 Print / PDF</button>
</form>
</div>
<div class="q-h">
<div class="co"></div>
<div class="ti"> Quality Report</div>
<div class="dt">Period <b></b></div></div>
<div class="q-k">
<div><small>Checked</small><b>0</b></div>
<div><small>Pass</small><b class="q-ok">0</b></div>
<div><small>Alter</small><b>0</b></div>
<div><small>Reject</small><b class="">0</b></div>
<div><small>Defects</small><b>0</b></div>
<div><small>DHU %</small><b class="q-ok">0.0%</b></div>
<div><small>Defect %</small><b>0.0%</b></div>
<div><small>NPT</small><b>'</b></div>
</div>
<div class="card"></div>
<div class="card"><h3 style="padding:12px 16px;margin:0">Line QC Report — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>21-Dec-2026</td><td>SG-26-1200</td><td>UCM Sportswear</td><td>ST-4100</td><td>Zipper</td><td>8,437</td><td>29,609.00</td><td>Pending</td></tr><tr><td>2</td><td>20-Dec-2026</td><td>SG-26-1213</td><td>Deltex</td><td>ST-4107</td><td>Zipper</td><td>11,560</td><td>46,135.00</td><td>Running</td></tr><tr><td>3</td><td>15-Dec-2026</td><td>SG-26-1226</td><td>PEPCO</td><td>ST-4114</td><td>Rib 1x1</td><td>11,595</td><td>30,594.00</td><td>Pending</td></tr><tr><td>4</td><td>19-Dec-2026</td><td>SG-26-1239</td><td>Piazza Italia</td><td>ST-4121</td><td>Main Label</td><td>4,321</td><td>9,511.00</td><td>Approved</td></tr><tr><td>5</td><td>16-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>Sewing Thread</td><td>6,100</td><td>13,077.00</td><td>Running</td></tr><tr><td>6</td><td>06-Dec-2026</td><td>SG-26-1265</td><td>Pull&amp;Bear</td><td>ST-4135</td><td>Single Jersey 160 GSM</td><td>9,513</td><td>8,910.00</td><td>Pending</td></tr><tr><td>7</td><td>04-Dec-2026</td><td>SG-26-1278</td><td>Piazza Italia</td><td>ST-4142</td><td>Sewing Thread</td><td>4,866</td><td>12,938.00</td><td>Pending</td></tr><tr><td>8</td><td>03-Dec-2026</td><td>SG-26-1291</td><td>PEPCO</td><td>ST-4149</td><td>Poly Bag</td><td>6,872</td><td>3,455.00</td><td>Pending</td></tr><tr><td>9</td><td>15-Dec-2026</td><td>SG-26-1304</td><td>Pull&amp;Bear</td><td>ST-4156</td><td>Poly Bag</td><td>6,635</td><td>30,336.00</td><td>Running</td></tr><tr><td>10</td><td>10-Dec-2026</td><td>SG-26-1317</td><td>UCM Sportswear</td><td>ST-4163</td><td>Sewing Thread</td><td>2,593</td><td>43,371.00</td><td>Completed</td></tr><tr><td>11</td><td>15-Dec-2026</td><td>SG-26-1330</td><td>Reliance</td><td>ST-4170</td><td>Zipper</td><td>2,143</td><td>19,636.00</td><td>Running</td></tr><tr><td>12</td><td>14-Dec-2026</td><td>SG-26-1343</td><td>PEPCO</td><td>ST-4177</td><td>Single Jersey 160 GSM</td><td>1,866</td><td>28,687.00</td><td>Approved</td></tr></tbody></table></div></div></main>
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
