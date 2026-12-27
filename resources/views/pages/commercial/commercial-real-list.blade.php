@extends('layouts.app')

@section('title')
@verbatim
Realisation · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Realisation</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">189</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">50</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">11</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">13,978</b></div></div>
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
<div class="card"><div class="card-b cm-top">
<a class="btn" href="/Commercial/commercial-outstanding">Outstanding realisation</a>
<span class="small muted">The bank's credit advice: which invoices it paid, how much, at what rate. Net realised and source tax are worked out, never typed.</span>
</div></div>
<div class="card">
<div class="card-b"><form class="cm-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<input aria-label="Year" inputmode="numeric" name="year" placeholder="Year" style="max-width:80px" value=""/>
<input aria-label="Search" name="q" placeholder="Advice no, invoice" style="min-width:200px" value=""/><button class="btn" type="submit">Show</button>
</form></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Realised on</th><th>Advice</th><th>Co.</th><th class="num">Invoices</th><th class="num">Invoice value</th><th class="num">Realised</th><th class="num">Short</th><th class="num">Rate</th><th class="num">Net realised (Tk)</th><th class="num">Source tax (Tk)</th></tr></thead>
<tbody><tr><td>441</td><td>508</td><td>421</td><td>SG-26-1200</td><td>SG-26-1200</td><td>460</td><td>795</td><td>42,134.00</td><td>930</td><td>611</td></tr><tr><td>361</td><td>718</td><td>552</td><td>SG-26-1213</td><td>SG-26-1213</td><td>774</td><td>845</td><td>7,245.00</td><td>184</td><td>381</td></tr><tr><td>335</td><td>385</td><td>86</td><td>SG-26-1226</td><td>SG-26-1226</td><td>855</td><td>328</td><td>34,793.00</td><td>189</td><td>123</td></tr><tr><td>681</td><td>925</td><td>311</td><td>SG-26-1239</td><td>SG-26-1239</td><td>716</td><td>361</td><td>34,549.00</td><td>919</td><td>440</td></tr><tr><td>656</td><td>170</td><td>546</td><td>SG-26-1252</td><td>SG-26-1252</td><td>306</td><td>845</td><td>34,728.00</td><td>222</td><td>527</td></tr><tr><td>924</td><td>202</td><td>432</td><td>SG-26-1265</td><td>SG-26-1265</td><td>196</td><td>71</td><td>42,494.00</td><td>588</td><td>627</td></tr><tr><td>119</td><td>371</td><td>593</td><td>SG-26-1278</td><td>SG-26-1278</td><td>656</td><td>661</td><td>3,973.00</td><td>718</td><td>431</td></tr><tr><td>20</td><td>816</td><td>12</td><td>SG-26-1291</td><td>SG-26-1291</td><td>324</td><td>737</td><td>46,465.00</td><td>576</td><td>14</td></tr><tr><td>949</td><td>321</td><td>417</td><td>SG-26-1304</td><td>SG-26-1304</td><td>872</td><td>110</td><td>39,617.00</td><td>25</td><td>694</td></tr><tr><td>40</td><td>211</td><td>189</td><td>SG-26-1317</td><td>SG-26-1317</td><td>519</td><td>797</td><td>37,457.00</td><td>590</td><td>282</td></tr><tr><td>902</td><td>672</td><td>927</td><td>SG-26-1330</td><td>SG-26-1330</td><td>554</td><td>536</td><td>10,618.00</td><td>598</td><td>213</td></tr><tr><td>430</td><td>626</td><td>134</td><td>SG-26-1343</td><td>SG-26-1343</td><td>158</td><td>170</td><td>35,175.00</td><td>787</td><td>531</td></tr></tbody>
</table></div></div>
</div>
<style>.cm-top{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.cm-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.nowrap{white-space:nowrap}.cm-wrap{max-width:240px;white-space:normal!important}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}.pill.st2{background:#fef9c3;color:#854d0e}.pill.st3,.pill.ok{background:#dcfce7;color:#166534}
.pill.st0,.pill.old{background:#f1f5f9;color:#64748b}.pill.bad{background:#fee2e2;color:#b91c1c}.pill.warn{background:#ffedd5;color:#9a3412}
.cm-k{display:flex;gap:10px;flex-wrap:wrap}.cm-k>div{background:#eef2ff;border-radius:8px;padding:8px 14px;min-width:150px}.cm-k span{display:block;font-size:12px;color:#64748b}.cm-k b{font-size:20px}.cm-k em{display:block;font-size:11px;color:#64748b;font-style:normal}</style>
<style>td.bad{color:#b91c1c}</style>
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
