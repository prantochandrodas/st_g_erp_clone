@extends('layouts.app')

@section('title')
@verbatim
Employees · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Employees</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">91</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">60</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">31</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">57,360</b></div></div>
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
<div class="card"><div class="card-b hr-top">
<span class="hr-k"><b></b> active</span><span class="hr-k"><b></b> workers</span><span class="hr-k"><b></b> staff</span>
<a class="hr-k" href="/HR-Payroll/hr-register"><b></b> left</a>
</div>
</div>
<div class="card">
<div class="card-b"><form class="hr-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select aria-label="Job type" name="job_type"><option value="">Every job type</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<select aria-label="Section" name="section"><option value="">Every section</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<select aria-label="Payment" name="pay"><option value="">Every payment</option><option value="BANK">Bank</option><option value="MOBILE">bKash / Nagad</option><option value="CASH">Cash</option></select>
<select aria-label="Status" name="status"><option value="active">Active</option><option value="left">Left</option><option value="all">All</option></select>
<input aria-label="Search" name="q" placeholder="ID, name, designation, punch ID, mobile, NID" style="min-width:260px" value=""/>
<button class="btn" type="submit">Show</button></form></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>ID</th><th>Name</th><th>Company</th><th>Job type</th><th>Designation</th><th>Grade</th><th>Section / line</th><th>Joined</th><th>Punch ID</th><th class="num">Gross</th><th>Paid by</th><th>Status</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>Karim Hossain</td><td>Shangu Apparels</td><td>SG-26-1200</td><td>518</td><td>286</td><td>2F-9</td><td>558</td><td>SG-26-1200</td><td>564</td><td>SG-26-1200</td><td>Approved</td></tr><tr><td>SG-26-1213</td><td>Nasrin Akter</td><td>Shangu Apparels</td><td>SG-26-1213</td><td>489</td><td>261</td><td>2F-7</td><td>177</td><td>SG-26-1213</td><td>592</td><td>SG-26-1213</td><td>Approved</td></tr><tr><td>SG-26-1226</td><td>Jahid Hasan</td><td>Shangu Apparels</td><td>SG-26-1226</td><td>272</td><td>385</td><td>2F-12</td><td>212</td><td>SG-26-1226</td><td>300</td><td>SG-26-1226</td><td>Completed</td></tr><tr><td>SG-26-1239</td><td>Jahid Hasan</td><td>Shangu Apparels</td><td>SG-26-1239</td><td>218</td><td>140</td><td>2F-3</td><td>940</td><td>SG-26-1239</td><td>255</td><td>SG-26-1239</td><td>Pending</td></tr><tr><td>SG-26-1252</td><td>Rahim Uddin</td><td>Shangu Apparels</td><td>SG-26-1252</td><td>25</td><td>118</td><td>1F-12</td><td>64</td><td>SG-26-1252</td><td>510</td><td>SG-26-1252</td><td>Pending</td></tr><tr><td>SG-26-1265</td><td>Karim Hossain</td><td>Shangu Apparels</td><td>SG-26-1265</td><td>99</td><td>778</td><td>1F-5</td><td>185</td><td>SG-26-1265</td><td>167</td><td>SG-26-1265</td><td>Running</td></tr><tr><td>SG-26-1278</td><td>Rahim Uddin</td><td>Shangu Apparels</td><td>SG-26-1278</td><td>444</td><td>412</td><td>2F-14</td><td>649</td><td>SG-26-1278</td><td>540</td><td>SG-26-1278</td><td>Approved</td></tr><tr><td>SG-26-1291</td><td>Nasrin Akter</td><td>Shangu Apparels</td><td>SG-26-1291</td><td>593</td><td>921</td><td>2F-15</td><td>133</td><td>SG-26-1291</td><td>96</td><td>SG-26-1291</td><td>Pending</td></tr><tr><td>SG-26-1304</td><td>Karim Hossain</td><td>Shangu Apparels</td><td>SG-26-1304</td><td>259</td><td>619</td><td>2F-10</td><td>803</td><td>SG-26-1304</td><td>812</td><td>SG-26-1304</td><td>Approved</td></tr><tr><td>SG-26-1317</td><td>Karim Hossain</td><td>Shangu Apparels</td><td>SG-26-1317</td><td>84</td><td>623</td><td>2F-2</td><td>355</td><td>SG-26-1317</td><td>110</td><td>SG-26-1317</td><td>Approved</td></tr><tr><td>SG-26-1330</td><td>Karim Hossain</td><td>Shangu Apparels</td><td>SG-26-1330</td><td>643</td><td>801</td><td>2F-8</td><td>718</td><td>SG-26-1330</td><td>188</td><td>SG-26-1330</td><td>Running</td></tr><tr><td>SG-26-1343</td><td>Nasrin Akter</td><td>Shangu Apparels</td><td>SG-26-1343</td><td>96</td><td>840</td><td>2F-6</td><td>787</td><td>SG-26-1343</td><td>482</td><td>SG-26-1343</td><td>Pending</td></tr></tbody>
</table></div></div>
</div>
<style>.hr-top{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.hr-k{padding:6px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;color:#334155;text-decoration:none}.hr-k b{font-size:16px;margin-right:3px}.hr-k.warn b{color:#b45309}
.hr-f{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.pill{padding:2px 8px;border-radius:10px;font-size:12px;white-space:nowrap}.pill.ok{background:#dcfce7;color:#166534}.pill.no{background:#fee2e2;color:#991b1b}.pill.k{background:#f1f5f9;color:#475569}</style>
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
