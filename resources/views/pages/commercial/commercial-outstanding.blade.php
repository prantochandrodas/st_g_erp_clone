@extends('layouts.app')

@section('title')
@verbatim
Outstanding Realisation · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Outstanding Realisation</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">654</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">79</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">14</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">28,669</b></div></div>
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
<div class="card"><div class="card-b"><form class="cm-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select aria-label="State" name="state"><option value="">All</option><option value="overdue">Overdue</option><option value="alert">Getting late</option><option value="ok">In time</option></select>
<button class="btn" type="submit">Show</button>
<span class="small muted">Invoices with the bank and not realised, oldest first. Age counts from the EXP date (submission date when no EXP). Days: Commercial Settings REALISE_ALERT_DAYS / REALISE_DUE_DAYS.</span>
</form></div>
<div class="card-b cm-k"><div class="b-red"><span>Overdue</span><b>0</b></div><div class="b-amb"><span>Getting late</span><b>0</b></div>
<div><span>In time</span><b>0</b></div><div><span>Invoices</span><b>0</b></div></div></div>
<div class="card"><div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Invoice</th><th>Co.</th><th>Buyer</th><th>LC / SC</th><th>Bank ref</th><th>EXP date</th><th>Submitted</th><th class="num">Days</th><th>Due by</th><th class="num">Net value</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>130</td><td>Pull&amp;Bear</td><td>SG-26-1200</td><td>SG-26-1200</td><td>13-Dec-2026</td><td>595</td><td>163</td><td>Sumaiya Islam</td><td>19,504.00</td></tr><tr><td>SG-26-1213</td><td>903</td><td>Fashion Linq</td><td>SG-26-1213</td><td>SG-26-1213</td><td>13-Dec-2026</td><td>882</td><td>473</td><td>Sumaiya Islam</td><td>20,078.00</td></tr><tr><td>SG-26-1226</td><td>750</td><td>Piazza Italia</td><td>SG-26-1226</td><td>SG-26-1226</td><td>10-Dec-2026</td><td>371</td><td>410</td><td>Jahid Hasan</td><td>37,595.00</td></tr><tr><td>SG-26-1239</td><td>619</td><td>Reliance</td><td>SG-26-1239</td><td>SG-26-1239</td><td>21-Dec-2026</td><td>339</td><td>16</td><td>Sumaiya Islam</td><td>26,147.00</td></tr><tr><td>SG-26-1252</td><td>464</td><td>Pearltex</td><td>SG-26-1252</td><td>SG-26-1252</td><td>06-Dec-2026</td><td>559</td><td>321</td><td>Karim Hossain</td><td>29,750.00</td></tr><tr><td>SG-26-1265</td><td>599</td><td>Reliance</td><td>SG-26-1265</td><td>SG-26-1265</td><td>19-Dec-2026</td><td>247</td><td>100</td><td>Nasrin Akter</td><td>22,424.00</td></tr><tr><td>SG-26-1278</td><td>873</td><td>UCM Sportswear</td><td>SG-26-1278</td><td>SG-26-1278</td><td>11-Dec-2026</td><td>219</td><td>446</td><td>Rahim Uddin</td><td>2,876.00</td></tr><tr><td>SG-26-1291</td><td>58</td><td>Pearltex</td><td>SG-26-1291</td><td>SG-26-1291</td><td>19-Dec-2026</td><td>927</td><td>519</td><td>Nasrin Akter</td><td>36,356.00</td></tr><tr><td>SG-26-1304</td><td>802</td><td>Pearltex</td><td>SG-26-1304</td><td>SG-26-1304</td><td>18-Dec-2026</td><td>644</td><td>457</td><td>Jahid Hasan</td><td>35,099.00</td></tr><tr><td>SG-26-1317</td><td>754</td><td>Reliance</td><td>SG-26-1317</td><td>SG-26-1317</td><td>13-Dec-2026</td><td>485</td><td>376</td><td>Rahim Uddin</td><td>40,175.00</td></tr><tr><td>SG-26-1330</td><td>702</td><td>Piazza Italia</td><td>SG-26-1330</td><td>SG-26-1330</td><td>15-Dec-2026</td><td>20</td><td>702</td><td>Rahim Uddin</td><td>35,622.00</td></tr><tr><td>SG-26-1343</td><td>244</td><td>Fashion Linq</td><td>SG-26-1343</td><td>SG-26-1343</td><td>14-Dec-2026</td><td>393</td><td>522</td><td>Sumaiya Islam</td><td>43,702.00</td></tr></tbody>
</table></div></div></div>
<style>.cm-top{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.cm-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.nowrap{white-space:nowrap}.cm-wrap{max-width:240px;white-space:normal!important}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}.pill.st2{background:#fef9c3;color:#854d0e}.pill.st3,.pill.ok{background:#dcfce7;color:#166534}
.pill.st0,.pill.old{background:#f1f5f9;color:#64748b}.pill.bad{background:#fee2e2;color:#b91c1c}.pill.warn{background:#ffedd5;color:#9a3412}
.cm-k{display:flex;gap:10px;flex-wrap:wrap}.cm-k>div{background:#eef2ff;border-radius:8px;padding:8px 14px;min-width:150px}.cm-k span{display:block;font-size:12px;color:#64748b}.cm-k b{font-size:20px}.cm-k em{display:block;font-size:11px;color:#64748b;font-style:normal}</style>
<style>.cm-k .b-red{background:#fee2e2}.cm-k .b-amb{background:#ffedd5}.os-overdue td{background:#fef2f2}.os-overdue td:nth-child(8) b{color:#b91c1c}.os-alert td{background:#fff7ed}</style>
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
