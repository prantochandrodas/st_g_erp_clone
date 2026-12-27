@extends('layouts.app')

@section('title')
@verbatim
Fabric Requisition · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Fabric Requisition</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">433</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">58</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">9</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">27,593</b></div></div>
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
<div class="card"><div class="card-b rk-f">
<form class="rk" method="get">
<input aria-label="Search" name="q" placeholder="Req ID, requisition no, section, style, reason" style="min-width:280px" value=""/>
<button class="btn" type="submit">Search</button>
<a class="btn" href="#">Reset</a>
<a class="btn" href="/Store/store-req-by-kind-fabric">Fabric</a>
<a class="btn" href="/Store/store-req-by-kind-accessories">Accessories</a>
<a class="btn" href="/Store/store-req-by-kind-approval">Approval</a>
<a class="btn" href="/Store/store-req-qc">QC register</a>
</form>
</div></div>
<div class="card"><div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr>
<th>Req ID</th><th>Req no</th><th>Date</th><th>Expected</th><th>Req from</th><th>Store</th>
<th>Style</th><th>Priority</th><th>Reason</th><th class="num">Lines</th>
<th class="num">Requested</th><th class="num">Approved</th><th class="num">Issued</th>
<th>Status</th><th></th>
</tr></thead>
<tbody><tr><td>SG-26-1200</td><td>SG-26-1200</td><td>09-Dec-2026</td><td>607</td><td>SG-26-1200</td><td>868</td><td>ST-4100</td><td>449</td><td>253</td><td>2F-9</td><td>SG-26-1200</td><td>112</td><td>9,523</td><td>Running</td><td></td></tr><tr><td>SG-26-1213</td><td>SG-26-1213</td><td>01-Dec-2026</td><td>806</td><td>SG-26-1213</td><td>389</td><td>ST-4107</td><td>509</td><td>512</td><td>2F-7</td><td>SG-26-1213</td><td>520</td><td>7,864</td><td>Approved</td><td></td></tr><tr><td>SG-26-1226</td><td>SG-26-1226</td><td>01-Dec-2026</td><td>451</td><td>SG-26-1226</td><td>790</td><td>ST-4114</td><td>369</td><td>278</td><td>2F-12</td><td>SG-26-1226</td><td>650</td><td>8,029</td><td>Completed</td><td></td></tr><tr><td>SG-26-1239</td><td>SG-26-1239</td><td>18-Dec-2026</td><td>336</td><td>SG-26-1239</td><td>180</td><td>ST-4121</td><td>505</td><td>930</td><td>2F-3</td><td>SG-26-1239</td><td>566</td><td>2,956</td><td>Approved</td><td></td></tr><tr><td>SG-26-1252</td><td>SG-26-1252</td><td>11-Dec-2026</td><td>872</td><td>SG-26-1252</td><td>268</td><td>ST-4128</td><td>324</td><td>293</td><td>1F-12</td><td>SG-26-1252</td><td>375</td><td>4,033</td><td>Running</td><td></td></tr><tr><td>SG-26-1265</td><td>SG-26-1265</td><td>07-Dec-2026</td><td>385</td><td>SG-26-1265</td><td>296</td><td>ST-4135</td><td>710</td><td>119</td><td>1F-5</td><td>SG-26-1265</td><td>249</td><td>6,685</td><td>Running</td><td></td></tr><tr><td>SG-26-1278</td><td>SG-26-1278</td><td>03-Dec-2026</td><td>603</td><td>SG-26-1278</td><td>311</td><td>ST-4142</td><td>337</td><td>753</td><td>2F-14</td><td>SG-26-1278</td><td>418</td><td>11,214</td><td>Running</td><td></td></tr><tr><td>SG-26-1291</td><td>SG-26-1291</td><td>17-Dec-2026</td><td>300</td><td>SG-26-1291</td><td>919</td><td>ST-4149</td><td>741</td><td>114</td><td>2F-15</td><td>SG-26-1291</td><td>395</td><td>4,212</td><td>Pending</td><td></td></tr><tr><td>SG-26-1304</td><td>SG-26-1304</td><td>22-Dec-2026</td><td>201</td><td>SG-26-1304</td><td>248</td><td>ST-4156</td><td>690</td><td>589</td><td>2F-10</td><td>SG-26-1304</td><td>926</td><td>10,902</td><td>Approved</td><td></td></tr><tr><td>SG-26-1317</td><td>SG-26-1317</td><td>03-Dec-2026</td><td>357</td><td>SG-26-1317</td><td>339</td><td>ST-4163</td><td>301</td><td>27</td><td>2F-2</td><td>SG-26-1317</td><td>564</td><td>7,770</td><td>Running</td><td></td></tr><tr><td>SG-26-1330</td><td>SG-26-1330</td><td>17-Dec-2026</td><td>55</td><td>SG-26-1330</td><td>269</td><td>ST-4170</td><td>498</td><td>223</td><td>2F-8</td><td>SG-26-1330</td><td>792</td><td>10,470</td><td>Approved</td><td></td></tr><tr><td>SG-26-1343</td><td>SG-26-1343</td><td>17-Dec-2026</td><td>245</td><td>SG-26-1343</td><td>104</td><td>ST-4177</td><td>102</td><td>689</td><td>2F-6</td><td>SG-26-1343</td><td>716</td><td>9,606</td><td>Pending</td><td></td></tr></tbody>
</table></div></div>
</div>
<style>.rk-f{display:flex;gap:8px;flex-wrap:wrap}.rk{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.nowrap{white-space:nowrap}.num{text-align:right}.btn.sm{padding:3px 9px;font-size:12px}</style>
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
