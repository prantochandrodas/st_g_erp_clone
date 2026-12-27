@extends('layouts.app')

@section('title')
@verbatim
Fabric Est. Approve Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Fabric Est. Approve Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">437</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">62</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">12</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">48,309</b></div></div>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by</div><div>Head of Merchandising</div><div>Audit</div><div>Management</div></div></template>
<div class="card"><div class="card-b" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select name="status"><option>Option A</option><option>Option B</option><option>Option C</option></select>
<input name="buyer" placeholder="Buyer" value=""/><input name="our_ref" placeholder="Job No" style="width:120px" value=""/>
<input name="start" type="date" value="2026-12-22"/><input name="end" type="date" value="2026-12-22"/><button class="btn" type="submit">Filter</button></form>
<span style="flex:1"></span>
<span class="muted small">Nothing for your role to press at this step.</span>
<a class="btn" href="/Merchandising/merch-estimation-approve-fabric">Fabric register</a></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid mr">
<thead><tr><th><input id="ea-all" type="checkbox"/></th><th>Buyer</th><th>Job No</th><th>Style</th>
<th>File No</th><th>Item Name</th><th>Description</th><th>Season</th><th>Buyer Dept Name</th><th>Merchant</th>
<th class="num">Required Qty</th><th class="num">Budget Rate</th><th class="num">Rate</th><th class="num">Above budget</th><th class="num">Value</th><th>Edit</th><th>Approve Status</th></tr></thead><tbody><tr><td></td><td>Reliance</td><td>SG-26-1200</td><td>ST-4100</td><td>945</td><td>Poly Bag</td><td>Poly Bag</td><td>102</td><td>Deltex</td><td>265</td><td>SG-26-1200</td><td>7,944.00</td><td>45,763.00</td><td>152</td><td>45,273.00</td><td>462</td><td>Approved</td></tr><tr><td></td><td>UCM Sportswear</td><td>SG-26-1213</td><td>ST-4107</td><td>62</td><td>Rib 1x1</td><td>Single Jersey 160 GSM</td><td>750</td><td>UCM Sportswear</td><td>782</td><td>SG-26-1213</td><td>11,204.00</td><td>25,934.00</td><td>554</td><td>10,976.00</td><td>170</td><td>Completed</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1226</td><td>ST-4114</td><td>838</td><td>Sewing Thread</td><td>Single Jersey 160 GSM</td><td>866</td><td>UCM Sportswear</td><td>706</td><td>SG-26-1226</td><td>21,907.00</td><td>21,135.00</td><td>582</td><td>33,100.00</td><td>827</td><td>Approved</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1239</td><td>ST-4121</td><td>456</td><td>Rib 1x1</td><td>Main Label</td><td>648</td><td>Pull&amp;Bear</td><td>142</td><td>SG-26-1239</td><td>38,079.00</td><td>40,490.00</td><td>834</td><td>44,525.00</td><td>551</td><td>Running</td></tr><tr><td></td><td>PEPCO</td><td>SG-26-1252</td><td>ST-4128</td><td>738</td><td>Main Label</td><td>Main Label</td><td>511</td><td>Deltex</td><td>19</td><td>SG-26-1252</td><td>23,328.00</td><td>32,531.00</td><td>741</td><td>27,273.00</td><td>391</td><td>Approved</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1265</td><td>ST-4135</td><td>56</td><td>Single Jersey 160 GSM</td><td>Zipper</td><td>88</td><td>Fashion Linq</td><td>593</td><td>SG-26-1265</td><td>27,429.00</td><td>22,295.00</td><td>248</td><td>18,311.00</td><td>680</td><td>Completed</td></tr><tr><td></td><td>Fashion Linq</td><td>SG-26-1278</td><td>ST-4142</td><td>465</td><td>Poly Bag</td><td>Poly Bag</td><td>465</td><td>Pearltex</td><td>553</td><td>SG-26-1278</td><td>40,702.00</td><td>36,549.00</td><td>365</td><td>33,078.00</td><td>878</td><td>Pending</td></tr><tr><td></td><td>Reliance</td><td>SG-26-1291</td><td>ST-4149</td><td>87</td><td>Zipper</td><td>Single Jersey 160 GSM</td><td>531</td><td>Piazza Italia</td><td>739</td><td>SG-26-1291</td><td>9,467.00</td><td>36,737.00</td><td>442</td><td>44,858.00</td><td>864</td><td>Pending</td></tr><tr><td></td><td>UCM Sportswear</td><td>SG-26-1304</td><td>ST-4156</td><td>236</td><td>Rib 1x1</td><td>Rib 1x1</td><td>359</td><td>PEPCO</td><td>420</td><td>SG-26-1304</td><td>19,135.00</td><td>19,970.00</td><td>67</td><td>2,195.00</td><td>550</td><td>Completed</td></tr><tr><td></td><td>Pearltex</td><td>SG-26-1317</td><td>ST-4163</td><td>699</td><td>Poly Bag</td><td>Zipper</td><td>621</td><td>Pearltex</td><td>788</td><td>SG-26-1317</td><td>38,813.00</td><td>46,366.00</td><td>656</td><td>12,333.00</td><td>492</td><td>Completed</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1330</td><td>ST-4170</td><td>887</td><td>Sewing Thread</td><td>Zipper</td><td>51</td><td>Fashion Linq</td><td>487</td><td>SG-26-1330</td><td>41,584.00</td><td>22,348.00</td><td>200</td><td>42,901.00</td><td>890</td><td>Approved</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1343</td><td>ST-4177</td><td>898</td><td>Rib 1x1</td><td>Rib 1x1</td><td>287</td><td>Piazza Italia</td><td>765</td><td>SG-26-1343</td><td>41,253.00</td><td>40,669.00</td><td>123</td><td>22,744.00</td><td>16</td><td>Running</td></tr></tbody></table></div></div></div>
<style>.mr td,.mr th{font-size:12px;white-space:nowrap}</style>
<p class="muted small" style="margin:8px 2px">Red = the rate is more than % above the budget rate (Approval limits): Management writes a note to approve it. — = no budget line of the same item to compare.</p>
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
