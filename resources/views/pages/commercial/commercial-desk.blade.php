@extends('layouts.app')

@section('title')
@verbatim
Commercial Desk · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Commercial Desk</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">797</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">59</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">28</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">79,742</b></div></div>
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
<h1>Commercial Desk</h1>
<div class="sub">Everything the commercial desk answers in a morning meeting</div>
</div>
<div class="stamp">
      0 back-to-back LC<br/>
      0 export invoice
    </div>
</div>
<div class="sd-kpis">
<div class="sd-kpi">
<div class="k">Back-to-back LC opened</div>
<div class="v">0</div>
<div class="n">0 LCs · currency not recorded</div>
</div>
<div class="sd-kpi is-good">
<div class="k">Export invoiced (USD)</div>
<div class="v">0</div>
<div class="n">0 invoices · all in US Dollar</div>
</div>
<div class="sd-kpi">
<div class="k">Submitted to bank</div>
<div class="v">0</div>
<div class="n">0 submissions · no currency column</div>
</div>
<div class="sd-kpi is-warn">
<div class="k">Realised</div>
<div class="v">0</div>
<div class="n">on 0 of 0 records</div>
</div>
</div>
<div class="sd-banner">
<b>Only the invoice figure is provably US Dollar.</b> The LC and submission totals carry no currency in
    the capture, so they are printed exactly as recorded, never converted. Invoiced minus realised is
    <b>0</b> — that is arithmetic on the two totals, not a settlement
    statement: realisation exists for 0 of 0 records.
  </div>
<div class="sd-cols">
<div>
<div class="sd-card">
<h2>Year by year <a href="#">Export invoices →</a></h2>
<div class="body flush" style="overflow-x:auto">
<table class="sd-table">
<thead><tr>
<th>Year</th><th class="num">Invoices</th><th class="num">Invoiced value</th>
<th class="num">Submissions</th><th class="num">Submitted value</th><th class="num">Difference</th>
</tr></thead>
<tbody><tr><td>576</td><td>SG-26-1200</td><td>SG-26-1200</td><td>506</td><td>26,217.00</td><td>215</td></tr><tr><td>816</td><td>SG-26-1213</td><td>SG-26-1213</td><td>778</td><td>16,537.00</td><td>326</td></tr><tr><td>631</td><td>SG-26-1226</td><td>SG-26-1226</td><td>68</td><td>45,611.00</td><td>414</td></tr><tr><td>486</td><td>SG-26-1239</td><td>SG-26-1239</td><td>735</td><td>14,738.00</td><td>270</td></tr><tr><td>610</td><td>SG-26-1252</td><td>SG-26-1252</td><td>779</td><td>1,814.00</td><td>820</td></tr><tr><td>404</td><td>SG-26-1265</td><td>SG-26-1265</td><td>480</td><td>36,626.00</td><td>99</td></tr><tr><td>559</td><td>SG-26-1278</td><td>SG-26-1278</td><td>835</td><td>24,472.00</td><td>800</td></tr><tr><td>74</td><td>SG-26-1291</td><td>SG-26-1291</td><td>248</td><td>27,295.00</td><td>603</td></tr><tr><td>543</td><td>SG-26-1304</td><td>SG-26-1304</td><td>928</td><td>18,209.00</td><td>916</td></tr><tr><td>863</td><td>SG-26-1317</td><td>SG-26-1317</td><td>544</td><td>22,236.00</td><td>498</td></tr><tr><td>528</td><td>SG-26-1330</td><td>SG-26-1330</td><td>613</td><td>14,429.00</td><td>203</td></tr><tr><td>227</td><td>SG-26-1343</td><td>SG-26-1343</td><td>206</td><td>7,241.00</td><td>195</td></tr></tbody>
</table>
</div>
<div class="card-b small muted">Difference is invoice value minus submission value for the same year.
          The two are different documents, so a negative figure means a year's submissions carried earlier invoices — not a loss.</div>
</div>
<div class="sd-card">
<h2>Top buyers by invoiced value</h2>
<div class="body">
</div>
</div>
</div>
<div>
<div class="sd-card">
<h2>What the capture does not have</h2>
<div class="body">
<div class="row"><span class="l">LC expiry date empty</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">LC opening bank empty</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">Invoice submit date empty</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">Realisation with no value</span><span class="r">0 / 0</span></div>
<div class="row"><span class="l">LC statuses present</span><span class="r"></span></div>
</div>
<div class="card-b small muted">
          Because expiry, bank and dates are missing, an "LC expiring this month" or "dues by bank" list
          cannot be built from this data — it would be invented. Those screens start working when the
          Forms layer is harvested (the expiry and bank fields exist in the old-system form, not in the extract).
        </div>
</div>
<div class="sd-card">
<h2>Shipment value on record</h2>
<div class="body">
<div class="row"><span class="l">Documents</span><span class="r">0</span></div>
<div class="row"><span class="l">Ship value</span><span class="r">0</span></div>
<div class="row"><span class="l">Pending on realisation</span><span class="r">0</span></div>
</div>
</div>
</div>
</div>
</div>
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
