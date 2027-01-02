@extends('layouts.app')

@section('title')
@verbatim
Acc. Est. Approve Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Acc. Est. Approve Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">647</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">79</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">39</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">27,670</b></div></div>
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
<th class="num">Required Qty</th><th class="num">Budget Rate</th><th class="num">Rate</th><th class="num">Above budget</th><th class="num">Value</th><th>Edit</th><th>Approve Status</th></tr></thead><tbody><tr><td></td><td>Pearltex</td><td>SG-26-1200</td><td>ST-4100</td><td>289</td><td>Poly Bag</td><td>Single Jersey 160 GSM</td><td>249</td><td>PEPCO</td><td>96</td><td>SG-26-1200</td><td>41,333.00</td><td>26,225.00</td><td>368</td><td>38,843.00</td><td>201</td><td>Completed</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1213</td><td>ST-4107</td><td>285</td><td>Rib 1x1</td><td>Main Label</td><td>178</td><td>Pearltex</td><td>193</td><td>SG-26-1213</td><td>39,035.00</td><td>8,464.00</td><td>576</td><td>12,609.00</td><td>41</td><td>Pending</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1226</td><td>ST-4114</td><td>536</td><td>Poly Bag</td><td>Zipper</td><td>149</td><td>Reliance</td><td>925</td><td>SG-26-1226</td><td>39,225.00</td><td>31,891.00</td><td>179</td><td>3,948.00</td><td>391</td><td>Approved</td></tr><tr><td></td><td>PEPCO</td><td>SG-26-1239</td><td>ST-4121</td><td>675</td><td>Sewing Thread</td><td>Rib 1x1</td><td>36</td><td>PEPCO</td><td>810</td><td>SG-26-1239</td><td>13,234.00</td><td>9,642.00</td><td>321</td><td>20,490.00</td><td>849</td><td>Approved</td></tr><tr><td></td><td>Deltex</td><td>SG-26-1252</td><td>ST-4128</td><td>823</td><td>Zipper</td><td>Main Label</td><td>169</td><td>Pearltex</td><td>336</td><td>SG-26-1252</td><td>12,712.00</td><td>9,968.00</td><td>469</td><td>11,994.00</td><td>466</td><td>Completed</td></tr><tr><td></td><td>Deltex</td><td>SG-26-1265</td><td>ST-4135</td><td>139</td><td>Sewing Thread</td><td>Zipper</td><td>148</td><td>Piazza Italia</td><td>575</td><td>SG-26-1265</td><td>16,936.00</td><td>27,660.00</td><td>388</td><td>6,956.00</td><td>551</td><td>Running</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1278</td><td>ST-4142</td><td>895</td><td>Main Label</td><td>Single Jersey 160 GSM</td><td>793</td><td>Fashion Linq</td><td>591</td><td>SG-26-1278</td><td>17,936.00</td><td>41,143.00</td><td>109</td><td>11,158.00</td><td>906</td><td>Running</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1291</td><td>ST-4149</td><td>894</td><td>Zipper</td><td>Single Jersey 160 GSM</td><td>561</td><td>Fashion Linq</td><td>113</td><td>SG-26-1291</td><td>13,003.00</td><td>47,455.00</td><td>824</td><td>28,823.00</td><td>825</td><td>Running</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1304</td><td>ST-4156</td><td>66</td><td>Rib 1x1</td><td>Main Label</td><td>789</td><td>Pearltex</td><td>719</td><td>SG-26-1304</td><td>9,390.00</td><td>25,550.00</td><td>365</td><td>23,698.00</td><td>677</td><td>Pending</td></tr><tr><td></td><td>Pull&amp;Bear</td><td>SG-26-1317</td><td>ST-4163</td><td>481</td><td>Main Label</td><td>Single Jersey 160 GSM</td><td>357</td><td>Pearltex</td><td>338</td><td>SG-26-1317</td><td>47,664.00</td><td>34,836.00</td><td>113</td><td>21,815.00</td><td>913</td><td>Approved</td></tr><tr><td></td><td>Piazza Italia</td><td>SG-26-1330</td><td>ST-4170</td><td>738</td><td>Main Label</td><td>Poly Bag</td><td>423</td><td>Piazza Italia</td><td>788</td><td>SG-26-1330</td><td>37,500.00</td><td>37,590.00</td><td>614</td><td>24,957.00</td><td>470</td><td>Running</td></tr><tr><td></td><td>Deltex</td><td>SG-26-1343</td><td>ST-4177</td><td>916</td><td>Single Jersey 160 GSM</td><td>Sewing Thread</td><td>653</td><td>Fashion Linq</td><td>720</td><td>SG-26-1343</td><td>13,985.00</td><td>44,249.00</td><td>450</td><td>3,769.00</td><td>51</td><td>Running</td></tr></tbody></table></div></div></div>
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
