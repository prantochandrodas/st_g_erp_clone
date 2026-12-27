@extends('layouts.app')

@section('title')
@verbatim
Management Dashboard · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Management Dashboard</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">202</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">70</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">7</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">22,110</b></div></div>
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
<div style="display:flex;justify-content:space-between;align-items:flex-start"><form class="mis-bar" method="get">
<div class="seg"><button class="on" name="company" value="">Group</button><button class="" name="company" value="3">FKCL</button><button class="" name="company" value="2">VAL</button></div>
</form>
<style>
.mis-bar{display:flex;gap:8px;align-items:center;margin-bottom:12px}.mis-bar .seg{display:inline-flex;border:1px solid #cfd8e6;border-radius:9px;overflow:hidden;background:#fff}
.mis-bar .seg button{border:0;background:#fff;padding:7px 14px;font-weight:600;cursor:pointer;color:#334155}.mis-bar .seg button.on{background:#1e3a8a;color:#fff}
</style>
<a class="btn btn-primary" href="#" target="_blank">🖨 A4 management summary</a></div>
<style>
.mk{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:10px;margin-bottom:14px}
.mk a,.mk div.k{display:block;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;color:#0f172a;text-decoration:none}
.mk a:hover{border-color:#1e3a8a}.mk i{display:block;font-style:normal;color:#64748b;font-size:12px}.mk b{display:block;font-size:22px;margin:2px 0;font-variant-numeric:tabular-nums}
.mk small{color:#64748b;font-size:11.5px}.mk .r{color:#b42318}.mk .g{color:#147a3d}.mk .a{color:#b45309}
.mh{font-weight:800;color:#334155;margin:16px 0 8px;font-size:13.5px}
.m2{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:12px}@media(max-width:1100px){.m2{grid-template-columns:1fr}}
.pn{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px}
.ch{display:flex;align-items:flex-end;gap:14px;height:170px;padding:6px 4px 0;border-bottom:1px solid #e2e8f0}
.ch .c{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%;justify-content:flex-end}
.ch .bars{display:flex;gap:4px;align-items:flex-end;height:100%;width:100%;justify-content:center}.ch .bar{width:38%;border-radius:4px 4px 0 0;min-height:2px}
.ch .x{background:#1e3a8a}.ch .y{background:#16a34a}.ch small{font-size:11px;color:#64748b}
.lg{font-size:12px;color:#64748b;margin-top:6px}.lg i{display:inline-block;width:10px;height:10px;border-radius:2px;margin:0 4px 0 10px;vertical-align:-1px}
table.mt{width:100%;border-collapse:collapse;font-size:12.5px}table.mt th{text-align:left;color:#64748b;font-size:11.5px;border-bottom:1px solid #e2e8f0;padding:5px}
table.mt td{padding:5px;border-bottom:1px solid #f1f5f9;vertical-align:top}table.mt .n{text-align:right;font-variant-numeric:tabular-nums}
.al li{margin:4px 0}.al b{color:#b42318}.muted{color:#64748b}
</style>
<div class="mh">Money</div>
<div class="mk">
<div class="k"><i>Export this month</i><b>$</b><small>This year $</small></div>
<div class="k"><i>Realised this month</i><b class="g">$</b><small>This year $</small></div>
<a href="#"><i>With the bank, not realised</i><b class="a">$</b>
<small>0 invoices · over 120 days $</small></a>
<a href="/Management-MIS/mis-report-exceptions"><i>Invoices not with the bank</i><b class="a">0</b><small>$ with a value</small></a>
<a href="/Management-MIS/mis-report-btb"><i>BTB use (open files)</i><b class="">0.0%</b>
<small>BBLC $ of LC $ · 0 files over limit</small></a>
<a href="/Management-MIS/mis-recon" style="border-color:#c7d2fe"><i>Order reconciliation ·  Jobs</i><b></b>
<small><span style="color:#b42318;font-weight:700"> need action</span> · <span style="color:#b45309"> watch</span> ·  clean</small></a>
<a href="/Management-MIS/mis-report-payable"><i>BBLC bills due in 30 days</i><b>0</b><small>$</small></a>
</div>
<div class="m2">
<div class="pn"><b>Export vs realisation · last 6 months</b>
<div class="ch"></div>
<div class="lg"><i style="background:#1e3a8a"></i>Export (invoice value)<i style="background:#16a34a"></i>Realised</div>
</div>
<div class="pn"><b>Alerts</b><ul class="al">
<li class="muted">Nothing needs attention.</li>
</ul></div>
</div>
<div class="mh">Waiting for MD / Director / CFO (0)</div>
<div class="pn"><p class="muted">Nothing is waiting for approval.</p></div>
<div class="mh">Orders and production</div>
<div class="mk">
<div class="k"><i>Order book (Job Nos delivering from today)</i><b></b><small> pcs · $</small></div>
<div class="k"><i>Sewing output today</i><b>0</b><small>efficiency 0.0%</small></div>
<a href="/Management-MIS/mis-report-production"><i>Sewing output this month</i><b>0</b><small> days · efficiency 0.0%</small></a>
<a href="/Management-MIS/mis-report-production"><i>CM earned this month</i><b class="g">$</b><small>today $</small></a>
</div>
<div class="mh">Reports</div>
<div class="mk"></div>
<div class="card"><h3 style="padding:12px 16px;margin:0">Management Dashboard — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>19-Dec-2026</td><td>SG-26-1200</td><td>Fashion Linq</td><td>ST-4100</td><td>Sewing Thread</td><td>6,212</td><td>11,879.00</td><td>Approved</td></tr><tr><td>2</td><td>20-Dec-2026</td><td>SG-26-1213</td><td>Pearltex</td><td>ST-4107</td><td>Zipper</td><td>1,536</td><td>26,005.00</td><td>Approved</td></tr><tr><td>3</td><td>08-Dec-2026</td><td>SG-26-1226</td><td>Reliance</td><td>ST-4114</td><td>Poly Bag</td><td>9,598</td><td>27,044.00</td><td>Pending</td></tr><tr><td>4</td><td>22-Dec-2026</td><td>SG-26-1239</td><td>Pearltex</td><td>ST-4121</td><td>Rib 1x1</td><td>9,892</td><td>29,326.00</td><td>Running</td></tr><tr><td>5</td><td>02-Dec-2026</td><td>SG-26-1252</td><td>Deltex</td><td>ST-4128</td><td>Zipper</td><td>4,203</td><td>16,059.00</td><td>Running</td></tr><tr><td>6</td><td>11-Dec-2026</td><td>SG-26-1265</td><td>Fashion Linq</td><td>ST-4135</td><td>Single Jersey 160 GSM</td><td>2,799</td><td>24,991.00</td><td>Approved</td></tr><tr><td>7</td><td>05-Dec-2026</td><td>SG-26-1278</td><td>Deltex</td><td>ST-4142</td><td>Sewing Thread</td><td>11,229</td><td>21,177.00</td><td>Running</td></tr><tr><td>8</td><td>05-Dec-2026</td><td>SG-26-1291</td><td>Reliance</td><td>ST-4149</td><td>Poly Bag</td><td>4,526</td><td>17,386.00</td><td>Pending</td></tr><tr><td>9</td><td>14-Dec-2026</td><td>SG-26-1304</td><td>UCM Sportswear</td><td>ST-4156</td><td>Rib 1x1</td><td>7,497</td><td>41,925.00</td><td>Pending</td></tr><tr><td>10</td><td>07-Dec-2026</td><td>SG-26-1317</td><td>Reliance</td><td>ST-4163</td><td>Rib 1x1</td><td>11,687</td><td>25,769.00</td><td>Running</td></tr><tr><td>11</td><td>07-Dec-2026</td><td>SG-26-1330</td><td>Pearltex</td><td>ST-4170</td><td>Poly Bag</td><td>9,125</td><td>16,466.00</td><td>Approved</td></tr><tr><td>12</td><td>20-Dec-2026</td><td>SG-26-1343</td><td>Pearltex</td><td>ST-4177</td><td>Sewing Thread</td><td>8,415</td><td>13,349.00</td><td>Approved</td></tr></tbody></table></div></div></main>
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
