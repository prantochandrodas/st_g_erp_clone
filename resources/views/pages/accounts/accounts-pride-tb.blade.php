@extends('layouts.app')

@section('title')
@verbatim
Trial Balance &amp; Ledger · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Trial Balance &amp; Ledger</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">244</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">57</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">25</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">28,808</b></div></div>
<nav aria-label="Same subject" class="sis no-print"><a aria-current="page" class="on" href="/Accounts/accounts-pride-tb">Trial Balance (old system)</a><a href="/Accounts/accounts-gl">Ledger (old copy)</a><a href="/Accounts/accounts-tb">Trial Balance (this ERP)</a><a href="/Accounts/accounts-ledger">Ledger (this ERP)</a></nav>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by (Accounts)</div><div>Account Officer</div><div>CFO</div><div>Director</div></div></template>
<style>
.tb-w{background:#fff;border:1px solid #d9dce1;border-radius:8px;color:#111;font-variant-numeric:tabular-nums}
.tb-bar{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;padding:12px 16px;border-bottom:1px solid #e5e7eb;margin:0}
.tb-bar label{font-size:11.5px;color:#555;display:block}
.tb-bar input,.tb-bar select{display:block;margin-top:3px;height:34px;border:1px solid #c9cdd3;border-radius:6px;padding:0 9px;font-size:13px;background:#fff;color:#111}
.tb-bar #tbq{width:190px}.tb-bar input[type=date]{width:138px}.tb-bar #tbv{width:210px}
.tb-b{white-space:nowrap;background:#111!important;color:#fff!important;border:0;border-radius:6px;height:34px;padding:0 14px;font-size:13px;font-weight:600;line-height:34px;display:inline-block;text-decoration:none;cursor:pointer}
.tb-bar label button{display:none!important}
.tb-s{display:flex;gap:10px 18px;align-items:center;flex-wrap:wrap;padding:12px 16px;border-bottom:1px solid #e5e7eb;font-size:12.5px;color:#555}
.tb-s b{display:block;font-size:16px;color:#111;margin-top:2px}.tb-s b.ok{color:#147a3d}.tb-s b.bad{color:#b42318}
.tb-l{display:inline-flex;border:1px solid #111;border-radius:6px;overflow:hidden}
.tb-l button{background:#fff;color:#111;border:0;border-right:1px solid #111;padding:8px 12px;font-size:13px;font-weight:600;cursor:pointer;border-radius:0}
.tb-l button:last-child{border-right:0}.tb-l button.on{background:#111;color:#fff}
table.tb{width:100%;border-collapse:collapse;font-size:13px}
.tb th{background:#fff!important;color:#111!important;text-align:right;padding:9px;border-bottom:2px solid #111;font-size:12px;font-weight:700}
.tb td{padding:6px 9px;text-align:right;border-bottom:1px solid #eef0f2;white-space:nowrap;color:#111}
.tb th:first-child,.tb td:first-child{text-align:left}.tb td:first-child{white-space:normal}
.tb .g td{font-weight:600}.tb .g td:first-child{cursor:pointer}
.tb .l0 td{font-weight:700;background:#f1f2f4}
.tb .sub td{font-weight:700;border-top:1px solid #111;border-bottom:1px solid #cfd3d8}
.tb .tot td{font-weight:800;border-top:2px solid #111;border-bottom:4px double #111;padding:10px 9px}
.tb .c{color:#777;font-weight:400;margin-left:8px;font-size:11.5px}
.tb a{color:#111;text-decoration:underline;text-decoration-color:#b9bec5;text-underline-offset:3px}
.tb .red{color:#b42318!important}.tb .tv{display:inline-block;width:16px;font-size:10px}
.tb-p{display:none}
@media print{@page{size:A4 landscape;margin:9mm}.tb-bar,.tb-s{display:none!important}.tb-w{border:0}.tb-p{display:block;margin-bottom:6px}
 table.tb{font-size:9.5px}.tb .c{font-size:8px!important}.tb td,.tb th,.tb .tot td{padding:2.5px 5px}.tb tr{break-inside:avoid}.tb thead{display:table-header-group}}
</style>
<div class="tb-w">
<form class="tb-bar" id="tbf" method="get">
<label>Find account<input autocomplete="off" id="tbq" placeholder="Name or code" type="search"/></label>
<label>Period<select id="tbp"><option value="all">All years</option><option value="fy">This financial year</option><option value="lfy">Last financial year</option><option value="m">This month</option><option value="lm">Last month</option><option value="x">Custom dates</option></select></label>
<label>From<input data-dn-ready="1" data-dn-stay="1" id="tbd1" name="from" type="date" value="2026-12-22"/></label>
<label>To<input data-dn-ready="1" data-dn-stay="1" id="tbd2" name="to" type="date" value="2026-12-22"/></label>
<label>Vouchers<select id="tbst" name="st"><option value="posted">Posted only</option><option selected="" value="all">Posted + unposted</option></select></label>
<label>Show<select id="tbv"><option value="">All active accounts</option><option value="wrong">Opposite-side balances only</option><option value="zero">Zero accounts too</option></select></label>
<button class="tb-b" type="submit">Show</button>
</form>
<div style="padding:16px;color:#b42318">The account groups are not loaded. Run tools\tb_tree_load.py --apply.</div>
</div>
<div class="card"><h3 style="padding:12px 16px;margin:0">Trial Balance &amp; Ledger — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>19-Dec-2026</td><td>SG-26-1200</td><td>Piazza Italia</td><td>ST-4100</td><td>Poly Bag</td><td>4,769</td><td>39,080.00</td><td>Pending</td></tr><tr><td>2</td><td>10-Dec-2026</td><td>SG-26-1213</td><td>UCM Sportswear</td><td>ST-4107</td><td>Main Label</td><td>4,293</td><td>33,857.00</td><td>Pending</td></tr><tr><td>3</td><td>04-Dec-2026</td><td>SG-26-1226</td><td>Fashion Linq</td><td>ST-4114</td><td>Zipper</td><td>11,922</td><td>37,982.00</td><td>Approved</td></tr><tr><td>4</td><td>21-Dec-2026</td><td>SG-26-1239</td><td>Piazza Italia</td><td>ST-4121</td><td>Sewing Thread</td><td>2,058</td><td>27,497.00</td><td>Completed</td></tr><tr><td>5</td><td>03-Dec-2026</td><td>SG-26-1252</td><td>Reliance</td><td>ST-4128</td><td>Main Label</td><td>912</td><td>25,576.00</td><td>Pending</td></tr><tr><td>6</td><td>10-Dec-2026</td><td>SG-26-1265</td><td>Pearltex</td><td>ST-4135</td><td>Zipper</td><td>9,428</td><td>34,045.00</td><td>Pending</td></tr><tr><td>7</td><td>13-Dec-2026</td><td>SG-26-1278</td><td>UCM Sportswear</td><td>ST-4142</td><td>Zipper</td><td>2,578</td><td>36,035.00</td><td>Approved</td></tr><tr><td>8</td><td>12-Dec-2026</td><td>SG-26-1291</td><td>Piazza Italia</td><td>ST-4149</td><td>Poly Bag</td><td>3,044</td><td>30,711.00</td><td>Running</td></tr><tr><td>9</td><td>06-Dec-2026</td><td>SG-26-1304</td><td>Pull&amp;Bear</td><td>ST-4156</td><td>Zipper</td><td>11,789</td><td>18,056.00</td><td>Pending</td></tr><tr><td>10</td><td>05-Dec-2026</td><td>SG-26-1317</td><td>Piazza Italia</td><td>ST-4163</td><td>Zipper</td><td>11,030</td><td>46,850.00</td><td>Pending</td></tr><tr><td>11</td><td>17-Dec-2026</td><td>SG-26-1330</td><td>UCM Sportswear</td><td>ST-4170</td><td>Sewing Thread</td><td>5,439</td><td>47,282.00</td><td>Pending</td></tr><tr><td>12</td><td>05-Dec-2026</td><td>SG-26-1343</td><td>UCM Sportswear</td><td>ST-4177</td><td>Main Label</td><td>5,850</td><td>40,711.00</td><td>Running</td></tr></tbody></table></div></div></main>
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
