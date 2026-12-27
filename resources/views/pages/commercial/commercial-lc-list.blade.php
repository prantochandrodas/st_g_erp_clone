@extends('layouts.app')

@section('title')
@verbatim
Export LC / SC · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Export LC / SC</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">502</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">77</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">11</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">4,566</b></div></div>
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
<a class="btn" href="/Commercial/commercial-lc-list">Waiting approval <b></b></a>
<a class="btn" href="/Commercial/commercial-lc-list">Draft <b></b></a>
<a class="btn" href="/Commercial/commercial-lc-list">Expiry / last shipment near</a>
<a class="btn" href="/Commercial/commercial-file-list">Export files (0 open)</a>
<span class="small muted">Commercial submits, management approves. An approved LC changes only by an amendment.</span>
</div></div>
<div class="card">
<div class="card-b"><form class="cm-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select aria-label="Status" name="status"><option value="">Any status</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<select aria-label="LC type" name="doctype"><option value="">Any type</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<input aria-label="Year" inputmode="numeric" name="year" placeholder="Year" style="max-width:80px" value=""/>
<input aria-label="Search" name="q" placeholder="LC no, buyer, file, Job No, style" style="min-width:240px" value=""/>
<button class="btn" type="submit">Show</button>
</form></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>LC / SC no</th><th>Date</th><th>Type</th><th>Buyer</th><th>File</th><th>Co.</th><th class="num">Value</th><th class="num">Qty</th>
<th>Last ship · expiry</th><th class="num">Amd</th><th>Status</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>18-Dec-2026</td><td>835</td><td>PEPCO</td><td>646</td><td>112</td><td>17,622.00</td><td>2,493</td><td>9,024</td><td>23</td><td>Completed</td></tr><tr><td>SG-26-1213</td><td>08-Dec-2026</td><td>50</td><td>Pearltex</td><td>125</td><td>322</td><td>23,977.00</td><td>11,108</td><td>3,235</td><td>133</td><td>Approved</td></tr><tr><td>SG-26-1226</td><td>20-Dec-2026</td><td>536</td><td>Pearltex</td><td>96</td><td>487</td><td>39,882.00</td><td>9,246</td><td>2,931</td><td>460</td><td>Approved</td></tr><tr><td>SG-26-1239</td><td>17-Dec-2026</td><td>144</td><td>Pearltex</td><td>947</td><td>426</td><td>39,036.00</td><td>5,223</td><td>4,991</td><td>259</td><td>Approved</td></tr><tr><td>SG-26-1252</td><td>18-Dec-2026</td><td>304</td><td>Pull&amp;Bear</td><td>634</td><td>721</td><td>38,567.00</td><td>4,130</td><td>11,155</td><td>405</td><td>Pending</td></tr><tr><td>SG-26-1265</td><td>18-Dec-2026</td><td>737</td><td>Piazza Italia</td><td>481</td><td>923</td><td>37,115.00</td><td>5,475</td><td>10,540</td><td>499</td><td>Completed</td></tr><tr><td>SG-26-1278</td><td>10-Dec-2026</td><td>41</td><td>UCM Sportswear</td><td>351</td><td>236</td><td>13,573.00</td><td>8,895</td><td>9,444</td><td>402</td><td>Completed</td></tr><tr><td>SG-26-1291</td><td>01-Dec-2026</td><td>371</td><td>Deltex</td><td>892</td><td>254</td><td>22,430.00</td><td>9,620</td><td>5,832</td><td>513</td><td>Running</td></tr><tr><td>SG-26-1304</td><td>10-Dec-2026</td><td>909</td><td>UCM Sportswear</td><td>312</td><td>68</td><td>2,627.00</td><td>3,097</td><td>9,529</td><td>78</td><td>Running</td></tr><tr><td>SG-26-1317</td><td>15-Dec-2026</td><td>683</td><td>PEPCO</td><td>539</td><td>407</td><td>30,029.00</td><td>6,301</td><td>2,289</td><td>543</td><td>Pending</td></tr><tr><td>SG-26-1330</td><td>22-Dec-2026</td><td>766</td><td>Deltex</td><td>436</td><td>355</td><td>44,993.00</td><td>6,274</td><td>2,799</td><td>701</td><td>Pending</td></tr><tr><td>SG-26-1343</td><td>20-Dec-2026</td><td>635</td><td>Pearltex</td><td>850</td><td>869</td><td>35,132.00</td><td>2,057</td><td>8,286</td><td>285</td><td>Pending</td></tr></tbody>
</table></div></div>
</div>
<style>.cm-top{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.cm-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}.pill.st2{background:#fef9c3;color:#854d0e}
.pill.st3{background:#dcfce7;color:#166534}.pill.st0{background:#f1f5f9;color:#64748b}.pill.old{background:#f1f5f9;color:#475569;font-size:11px}
.pill.bad{background:#fee2e2;color:#b91c1c}.pill.warn{background:#ffedd5;color:#9a3412}.cm-alert td{background:#fff7ed}.nowrap{white-space:nowrap}.cm-buyer{max-width:240px;white-space:normal!important;line-height:1.3}</style>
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
