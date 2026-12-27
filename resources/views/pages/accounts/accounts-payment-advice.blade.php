@extends('layouts.app')

@section('title')
@verbatim
Payment Advice · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Payment Advice</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">347</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">57</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">7</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">20,156</b></div></div>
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
<link href="/assets/css/store-desk.css" rel="stylesheet"/>
<div class="sd-wrap">
<div class="sd-head">
<div>
<h1>Payment Advice Register</h1>
<div class="sub">no advice in this filter</div>
</div>
<div class="stamp">
      0 advices<br/>
      0 invoice lines
    </div>
</div>
<div class="card"><div class="card-b">
<form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
<label class="small">From<input name="start" style="display:block" type="date" value="2026-12-22"/></label>
<label class="small">To<input name="end" style="display:block" type="date" value="2026-12-22"/></label>
<label class="small">Search<input name="q" placeholder="advice, invoice, buyer, LC, file, bank ref" style="display:block;min-width:280px" value=""/></label>
<button class="btn btn-primary" type="submit">Filter</button>
<a class="btn" href="/Accounts/accounts-payment-advice">Reset</a>
</form>
</div></div>
<div class="sd-kpis" style="grid-template-columns:repeat(4,minmax(0,1fr))">
<div class="sd-kpi"><div class="k">Advices</div><div class="v">0</div><div class="n">0 invoice lines</div></div>
<div class="sd-kpi is-good"><div class="k">Invoiced value</div><div class="v">0</div><div class="n">sum of invoice lines</div></div>
<div class="sd-kpi"><div class="k">Advised value</div><div class="v">0</div><div class="n">per-invoice portion</div></div>
<div class="sd-kpi is-warn"><div class="k">Short / deduction</div><div class="v">0</div><div class="n">0 realised of 0</div></div>
</div>
<div class="sd-banner">
<b>Use these totals, not the advice column.</b> In the capture an advice carries its header total on
    every line — advice 2497 repeats 17,319.48 three times. So the sums above use the per-invoice columns;
    adding the header column would count the same money up to three times.
  </div>
<div class="sd-card">
<h2>Advice lines</h2>
<div class="body flush" style="overflow-x:auto">
<table class="sd-table">
<thead><tr>
<th>Advice</th><th>Date</th><th>Buyer</th><th>Bank ref</th><th>File</th><th>LC</th>
<th>Invoice</th><th class="num">Qty</th><th class="num">Invoice value</th>
<th class="num">Advised</th><th class="num">Short</th><th>Realised</th><th>A/C holder</th>
</tr></thead>
<tbody><tr><td>534</td><td>12-Dec-2026</td><td>PEPCO</td><td>SG-26-1200</td><td>145</td><td>SG-26-1200</td><td>SG-26-1200</td><td>8,501</td><td>SG-26-1200</td><td>242</td><td>637</td><td>678</td><td>56</td></tr><tr><td>32</td><td>02-Dec-2026</td><td>PEPCO</td><td>SG-26-1213</td><td>590</td><td>SG-26-1213</td><td>SG-26-1213</td><td>6,315</td><td>SG-26-1213</td><td>321</td><td>118</td><td>545</td><td>375</td></tr><tr><td>556</td><td>08-Dec-2026</td><td>Reliance</td><td>SG-26-1226</td><td>607</td><td>SG-26-1226</td><td>SG-26-1226</td><td>5,434</td><td>SG-26-1226</td><td>613</td><td>146</td><td>219</td><td>385</td></tr><tr><td>648</td><td>16-Dec-2026</td><td>Deltex</td><td>SG-26-1239</td><td>147</td><td>SG-26-1239</td><td>SG-26-1239</td><td>731</td><td>SG-26-1239</td><td>830</td><td>259</td><td>734</td><td>162</td></tr><tr><td>471</td><td>04-Dec-2026</td><td>Fashion Linq</td><td>SG-26-1252</td><td>663</td><td>SG-26-1252</td><td>SG-26-1252</td><td>2,870</td><td>SG-26-1252</td><td>902</td><td>691</td><td>810</td><td>286</td></tr><tr><td>421</td><td>09-Dec-2026</td><td>PEPCO</td><td>SG-26-1265</td><td>67</td><td>SG-26-1265</td><td>SG-26-1265</td><td>11,066</td><td>SG-26-1265</td><td>850</td><td>585</td><td>924</td><td>368</td></tr><tr><td>618</td><td>21-Dec-2026</td><td>Pull&amp;Bear</td><td>SG-26-1278</td><td>626</td><td>SG-26-1278</td><td>SG-26-1278</td><td>8,980</td><td>SG-26-1278</td><td>761</td><td>514</td><td>264</td><td>179</td></tr><tr><td>935</td><td>01-Dec-2026</td><td>PEPCO</td><td>SG-26-1291</td><td>73</td><td>SG-26-1291</td><td>SG-26-1291</td><td>9,208</td><td>SG-26-1291</td><td>35</td><td>425</td><td>200</td><td>253</td></tr><tr><td>173</td><td>02-Dec-2026</td><td>Fashion Linq</td><td>SG-26-1304</td><td>22</td><td>SG-26-1304</td><td>SG-26-1304</td><td>10,537</td><td>SG-26-1304</td><td>574</td><td>682</td><td>211</td><td>155</td></tr><tr><td>433</td><td>07-Dec-2026</td><td>Reliance</td><td>SG-26-1317</td><td>842</td><td>SG-26-1317</td><td>SG-26-1317</td><td>10,546</td><td>SG-26-1317</td><td>188</td><td>530</td><td>326</td><td>75</td></tr><tr><td>317</td><td>21-Dec-2026</td><td>PEPCO</td><td>SG-26-1330</td><td>920</td><td>SG-26-1330</td><td>SG-26-1330</td><td>8,330</td><td>SG-26-1330</td><td>742</td><td>561</td><td>16</td><td>394</td></tr><tr><td>874</td><td>14-Dec-2026</td><td>Pull&amp;Bear</td><td>SG-26-1343</td><td>92</td><td>SG-26-1343</td><td>SG-26-1343</td><td>11,240</td><td>SG-26-1343</td><td>473</td><td>189</td><td>241</td><td>117</td></tr></tbody>
</table>
</div>
</div>
</div>
<style>.nowrap{white-space:nowrap}</style>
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
