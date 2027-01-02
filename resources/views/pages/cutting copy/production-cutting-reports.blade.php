@extends('layouts.app')

@section('title')
@verbatim
Cutting Reports · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Cutting Reports</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">451</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">60</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">22</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">83,003</b></div></div>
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
.crl h3{font-size:15px;margin:22px 0 8px;color:#374151}.crl h3:first-child{margin-top:4px}.crl .g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.crl .c{display:flex;align-items:center;gap:12px;text-align:left;background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:15px 18px;cursor:pointer;font:inherit;color:#111}.crl .c:hover,.crl .c:focus-visible{border-color:#111;outline:none;box-shadow:0 0 0 1px #111}
.crl .c span{flex:1}.crl .c b{display:block;font-size:16px}.crl .c em{font-style:normal;font-size:13px;color:#4b5563}.crl .c i{font-style:normal;font-size:20px}
.crd{border:0;border-radius:14px;padding:0;width:760px;max-width:94vw;color:#111;background:#fff;overflow:visible}.crd::backdrop{background:rgba(17,24,39,.5)}.crd .h{display:flex;align-items:center;padding:16px 22px;border-bottom:1px solid #e5e7eb}.crd .h b{flex:1;font-size:19px}.crd .h button{border:0;background:none;font-size:20px;cursor:pointer;color:#111}
.crd .f{display:grid;grid-template-columns:1fr 1fr;gap:14px 18px;padding:18px 22px}.crd label{display:block;font-size:13px;color:#374151}.crd .w{grid-column:1/-1}.crd .d{display:flex;flex-wrap:wrap;align-items:center;gap:4px}.crd .d>span:first-child{flex:0 0 100%}.crd .d input{margin:0;flex:1}.crd input,.crd select{display:block;width:100%;height:40px;margin-top:4px;border:1px solid #9ca3af;border-radius:8px;padding:0 11px;font:600 14px inherit;font-family:inherit;background:#fff;color:#111;box-sizing:border-box}
.crd .e{grid-column:1/-1;color:#b91c1c;font-size:13.5px;font-weight:600}.crd .b{display:flex;justify-content:flex-end;gap:10px;padding:14px 22px;border-top:1px solid #e5e7eb}.crd .b button{border:1px solid #111;background:#fff;color:#111;border-radius:8px;padding:9px 18px;font:600 14px inherit;font-family:inherit;cursor:pointer}.crd .b .k{background:#111;color:#fff}
.crd .p{position:relative}.crd ul{position:absolute;left:0;right:0;top:100%;z-index:5;margin:2px 0 0;padding:4px;list-style:none;background:#fff;border:1px solid #9ca3af;border-radius:8px;max-height:250px;overflow:auto;box-shadow:0 10px 24px rgba(0,0,0,.16)}.crd li{padding:8px 10px;border-radius:6px;cursor:pointer;font-size:13.5px;color:#111}.crd li:hover,.crd li.on{background:#f3f4f6}
</style>
<div class="crl">
</div>
<dialog class="crd" id="crd"><div class="h"><b></b><button aria-label="Close" data-a="x" type="button">✕</button></div><div class="f"></div><div class="b"><button data-a="x" type="button">Cancel</button><button data-a="xls" type="button">Excel</button><button data-a="print" type="button">Print</button><button class="k" data-a="show" type="button">Show Report</button></div></dialog>
<div class="card"><h3 style="padding:12px 16px;margin:0">Cutting Reports — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>04-Dec-2026</td><td>SG-26-1200</td><td>Pearltex</td><td>ST-4100</td><td>Zipper</td><td>3,981</td><td>40,939.00</td><td>Pending</td></tr><tr><td>2</td><td>11-Dec-2026</td><td>SG-26-1213</td><td>UCM Sportswear</td><td>ST-4107</td><td>Zipper</td><td>784</td><td>20,539.00</td><td>Running</td></tr><tr><td>3</td><td>19-Dec-2026</td><td>SG-26-1226</td><td>Pearltex</td><td>ST-4114</td><td>Single Jersey 160 GSM</td><td>8,299</td><td>33,755.00</td><td>Running</td></tr><tr><td>4</td><td>09-Dec-2026</td><td>SG-26-1239</td><td>Fashion Linq</td><td>ST-4121</td><td>Rib 1x1</td><td>6,761</td><td>32,644.00</td><td>Completed</td></tr><tr><td>5</td><td>20-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>Single Jersey 160 GSM</td><td>4,246</td><td>9,639.00</td><td>Completed</td></tr><tr><td>6</td><td>01-Dec-2026</td><td>SG-26-1265</td><td>Fashion Linq</td><td>ST-4135</td><td>Zipper</td><td>3,265</td><td>28,757.00</td><td>Running</td></tr><tr><td>7</td><td>06-Dec-2026</td><td>SG-26-1278</td><td>UCM Sportswear</td><td>ST-4142</td><td>Single Jersey 160 GSM</td><td>11,562</td><td>33,757.00</td><td>Pending</td></tr><tr><td>8</td><td>22-Dec-2026</td><td>SG-26-1291</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>Zipper</td><td>615</td><td>25,145.00</td><td>Approved</td></tr><tr><td>9</td><td>03-Dec-2026</td><td>SG-26-1304</td><td>Piazza Italia</td><td>ST-4156</td><td>Sewing Thread</td><td>8,052</td><td>14,346.00</td><td>Pending</td></tr><tr><td>10</td><td>09-Dec-2026</td><td>SG-26-1317</td><td>Pearltex</td><td>ST-4163</td><td>Rib 1x1</td><td>5,750</td><td>9,667.00</td><td>Approved</td></tr><tr><td>11</td><td>02-Dec-2026</td><td>SG-26-1330</td><td>Pull&amp;Bear</td><td>ST-4170</td><td>Single Jersey 160 GSM</td><td>2,925</td><td>24,509.00</td><td>Running</td></tr><tr><td>12</td><td>12-Dec-2026</td><td>SG-26-1343</td><td>PEPCO</td><td>ST-4177</td><td>Zipper</td><td>8,653</td><td>34,160.00</td><td>Running</td></tr></tbody></table></div></div></main>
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
