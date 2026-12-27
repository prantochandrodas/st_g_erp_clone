@extends('layouts.app')

@section('title')
@verbatim
PO Status · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>PO Status</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">269</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">75</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">39</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">83,223</b></div></div>
<nav aria-label="Same subject" class="sis no-print"><a href="#">Orders</a><a href="/Material-Procurement/merch-ref-status">Job No Status</a><a aria-current="page" class="on" href="/Material-Procurement/merch-po-status">PO Status</a><a href="/Merchandising/merch-m-po-color">PO &amp; Color Status</a></nav>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Merchandiser</div><div>Sr. Merchandiser</div><div>Head of Merchandising</div><div>Approved by</div></div></template>
<div class="card"><div class="card-b"><form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<button class="btn" type="submit">Filter</button>
</form>
<style>.mr td,.mr th{font-size:12px;white-space:nowrap}.mr .sub td{background:#f8fafc;font-size:11.5px}.mr .neg{color:#b42318;font-weight:600}</style></div>
<div class="card-b small">Total Record <b>0</b> · PO Qty <b>0</b></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid mr">
<thead><tr><th>Company Name</th><th>Buyer Name</th><th>Buyer Department Name</th><th>Job No</th><th>Style</th><th>Season</th><th>Year</th><th>Account Holder</th><th>Lot</th><th>Merchant</th><th>Po No</th><th>Status</th><th class="num">Rate</th><th class="num">Po Qty</th><th class="num">Po Value</th><th>Del Date</th><th>PCD</th></tr></thead><tbody><tr><td>Rahim Uddin</td><td>PEPCO</td><td>Deltex</td><td>SG-26-1200</td><td>ST-4100</td><td>553</td><td>394</td><td>280</td><td>198</td><td>42</td><td>SG-26-1200</td><td>Pending</td><td>38,632.00</td><td>SG-26-1200</td><td>SG-26-1200</td><td>21-Dec-2026</td><td>876</td></tr><tr><td>Jahid Hasan</td><td>PEPCO</td><td>Deltex</td><td>SG-26-1213</td><td>ST-4107</td><td>328</td><td>250</td><td>605</td><td>730</td><td>436</td><td>SG-26-1213</td><td>Pending</td><td>24,404.00</td><td>SG-26-1213</td><td>SG-26-1213</td><td>03-Dec-2026</td><td>173</td></tr><tr><td>Nasrin Akter</td><td>Pearltex</td><td>Pearltex</td><td>SG-26-1226</td><td>ST-4114</td><td>491</td><td>718</td><td>903</td><td>157</td><td>20</td><td>SG-26-1226</td><td>Approved</td><td>16,473.00</td><td>SG-26-1226</td><td>SG-26-1226</td><td>04-Dec-2026</td><td>329</td></tr><tr><td>Sumaiya Islam</td><td>UCM Sportswear</td><td>Piazza Italia</td><td>SG-26-1239</td><td>ST-4121</td><td>407</td><td>369</td><td>457</td><td>926</td><td>532</td><td>SG-26-1239</td><td>Completed</td><td>34,390.00</td><td>SG-26-1239</td><td>SG-26-1239</td><td>22-Dec-2026</td><td>522</td></tr><tr><td>Sumaiya Islam</td><td>Fashion Linq</td><td>Pearltex</td><td>SG-26-1252</td><td>ST-4128</td><td>826</td><td>872</td><td>300</td><td>532</td><td>378</td><td>SG-26-1252</td><td>Pending</td><td>15,379.00</td><td>SG-26-1252</td><td>SG-26-1252</td><td>09-Dec-2026</td><td>804</td></tr><tr><td>Karim Hossain</td><td>Fashion Linq</td><td>Fashion Linq</td><td>SG-26-1265</td><td>ST-4135</td><td>674</td><td>940</td><td>310</td><td>535</td><td>850</td><td>SG-26-1265</td><td>Running</td><td>34,225.00</td><td>SG-26-1265</td><td>SG-26-1265</td><td>06-Dec-2026</td><td>773</td></tr><tr><td>Sumaiya Islam</td><td>Pull&amp;Bear</td><td>Deltex</td><td>SG-26-1278</td><td>ST-4142</td><td>382</td><td>257</td><td>362</td><td>145</td><td>375</td><td>SG-26-1278</td><td>Running</td><td>17,032.00</td><td>SG-26-1278</td><td>SG-26-1278</td><td>06-Dec-2026</td><td>253</td></tr><tr><td>Sumaiya Islam</td><td>Fashion Linq</td><td>Deltex</td><td>SG-26-1291</td><td>ST-4149</td><td>807</td><td>541</td><td>209</td><td>232</td><td>509</td><td>SG-26-1291</td><td>Approved</td><td>5,304.00</td><td>SG-26-1291</td><td>SG-26-1291</td><td>08-Dec-2026</td><td>504</td></tr><tr><td>Jahid Hasan</td><td>PEPCO</td><td>UCM Sportswear</td><td>SG-26-1304</td><td>ST-4156</td><td>423</td><td>769</td><td>655</td><td>692</td><td>569</td><td>SG-26-1304</td><td>Completed</td><td>19,305.00</td><td>SG-26-1304</td><td>SG-26-1304</td><td>19-Dec-2026</td><td>199</td></tr><tr><td>Jahid Hasan</td><td>Piazza Italia</td><td>UCM Sportswear</td><td>SG-26-1317</td><td>ST-4163</td><td>97</td><td>48</td><td>769</td><td>439</td><td>801</td><td>SG-26-1317</td><td>Running</td><td>29,700.00</td><td>SG-26-1317</td><td>SG-26-1317</td><td>17-Dec-2026</td><td>797</td></tr><tr><td>Karim Hossain</td><td>Pull&amp;Bear</td><td>Piazza Italia</td><td>SG-26-1330</td><td>ST-4170</td><td>837</td><td>243</td><td>914</td><td>50</td><td>216</td><td>SG-26-1330</td><td>Completed</td><td>38,679.00</td><td>SG-26-1330</td><td>SG-26-1330</td><td>04-Dec-2026</td><td>888</td></tr><tr><td>Jahid Hasan</td><td>Fashion Linq</td><td>Piazza Italia</td><td>SG-26-1343</td><td>ST-4177</td><td>356</td><td>257</td><td>395</td><td>453</td><td>289</td><td>SG-26-1343</td><td>Running</td><td>20,764.00</td><td>SG-26-1343</td><td>SG-26-1343</td><td>14-Dec-2026</td><td>768</td></tr></tbody></table></div></div></div>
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
