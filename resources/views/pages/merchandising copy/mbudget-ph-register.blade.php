@extends('layouts.app')

@section('title')
@verbatim
Purchase History · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Purchase History</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">320</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">79</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">30</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">78,191</b></div></div>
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
<div class="card"><div class="card-b">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<select name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<input name="our_ref" placeholder="Job No" style="width:110px" value=""/>
<input name="buyer" placeholder="Buyer" value=""/>
<input name="supplier" placeholder="Supplier" value=""/>
<input name="item" placeholder="Item" style="width:120px" value=""/>
<select name="head"><option value="">Every cost head</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<input name="start" title="PI date from" type="date" value="2026-12-22"/><input name="end" title="PI date to" type="date" value="2026-12-22"/>
<input name="q" placeholder="Style, description, PI or LC file" style="min-width:200px" value=""/>
<button class="btn" type="submit">Show</button>
<a class="btn" href="#">Export CSV</a>
</form></div>
<div class="card-b" style="display:flex;gap:12px;flex-wrap:wrap">
<div class="ph-k"><span>Lines</span><b>0</b></div>
</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid ph-grid">
<thead><tr><th>PI Date</th><th>PI No</th><th>PI ID</th><th>Job No</th><th>Buyer</th><th>Style</th><th>Cost Head</th><th>Item</th><th>Description</th>
<th class="num">Qty</th><th>Unit</th><th class="num">Rate</th><th class="num">Value</th><th>Cur.</th><th>Supplier</th><th>BBLC</th><th>LC File</th><th>Merchandiser</th></tr></thead><tbody><tr><td>12-Dec-2026</td><td>529</td><td>SG-26-1200</td><td>SG-26-1200</td><td>Fashion Linq</td><td>ST-4100</td><td>3,699.00</td><td>Sewing Thread</td><td>Sewing Thread</td><td>11,078</td><td>Pcs</td><td>18,252.00</td><td>44,618.00</td><td>290</td><td>Coats BD</td><td>SG-26-1200</td><td>SG-26-1200</td><td>Jahid Hasan</td></tr><tr><td>15-Dec-2026</td><td>470</td><td>SG-26-1213</td><td>SG-26-1213</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>31,811.00</td><td>Poly Bag</td><td>Sewing Thread</td><td>2,298</td><td>Pcs</td><td>46,332.00</td><td>41,809.00</td><td>189</td><td>Envoy Textiles</td><td>SG-26-1213</td><td>SG-26-1213</td><td>Karim Hossain</td></tr><tr><td>22-Dec-2026</td><td>703</td><td>SG-26-1226</td><td>SG-26-1226</td><td>Deltex</td><td>ST-4114</td><td>14,930.00</td><td>Rib 1x1</td><td>Rib 1x1</td><td>8,577</td><td>Pcs</td><td>44,942.00</td><td>23,111.00</td><td>202</td><td>YKK Bangladesh</td><td>SG-26-1226</td><td>SG-26-1226</td><td>Sumaiya Islam</td></tr><tr><td>16-Dec-2026</td><td>822</td><td>SG-26-1239</td><td>SG-26-1239</td><td>PEPCO</td><td>ST-4121</td><td>42,600.00</td><td>Rib 1x1</td><td>Single Jersey 160 GSM</td><td>3,358</td><td>Pcs</td><td>30,430.00</td><td>6,181.00</td><td>78</td><td>Coats BD</td><td>SG-26-1239</td><td>SG-26-1239</td><td>Rahim Uddin</td></tr><tr><td>01-Dec-2026</td><td>914</td><td>SG-26-1252</td><td>SG-26-1252</td><td>Pull&amp;Bear</td><td>ST-4128</td><td>28,204.00</td><td>Poly Bag</td><td>Single Jersey 160 GSM</td><td>7,277</td><td>Pcs</td><td>16,403.00</td><td>10,261.00</td><td>808</td><td>Envoy Textiles</td><td>SG-26-1252</td><td>SG-26-1252</td><td>Jahid Hasan</td></tr><tr><td>14-Dec-2026</td><td>253</td><td>SG-26-1265</td><td>SG-26-1265</td><td>Piazza Italia</td><td>ST-4135</td><td>21,177.00</td><td>Main Label</td><td>Zipper</td><td>7,311</td><td>Pcs</td><td>27,091.00</td><td>4,953.00</td><td>671</td><td>Envoy Textiles</td><td>SG-26-1265</td><td>SG-26-1265</td><td>Nasrin Akter</td></tr><tr><td>02-Dec-2026</td><td>631</td><td>SG-26-1278</td><td>SG-26-1278</td><td>Reliance</td><td>ST-4142</td><td>14,475.00</td><td>Rib 1x1</td><td>Sewing Thread</td><td>697</td><td>Pcs</td><td>2,958.00</td><td>7,345.00</td><td>872</td><td>Envoy Textiles</td><td>SG-26-1278</td><td>SG-26-1278</td><td>Sumaiya Islam</td></tr><tr><td>16-Dec-2026</td><td>724</td><td>SG-26-1291</td><td>SG-26-1291</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>25,685.00</td><td>Single Jersey 160 GSM</td><td>Poly Bag</td><td>6,701</td><td>Pcs</td><td>39,237.00</td><td>21,883.00</td><td>22</td><td>Coats BD</td><td>SG-26-1291</td><td>SG-26-1291</td><td>Nasrin Akter</td></tr><tr><td>14-Dec-2026</td><td>645</td><td>SG-26-1304</td><td>SG-26-1304</td><td>Fashion Linq</td><td>ST-4156</td><td>33,947.00</td><td>Poly Bag</td><td>Poly Bag</td><td>6,653</td><td>Pcs</td><td>7,994.00</td><td>33,442.00</td><td>110</td><td>Coats BD</td><td>SG-26-1304</td><td>SG-26-1304</td><td>Rahim Uddin</td></tr><tr><td>16-Dec-2026</td><td>759</td><td>SG-26-1317</td><td>SG-26-1317</td><td>Reliance</td><td>ST-4163</td><td>34,271.00</td><td>Poly Bag</td><td>Single Jersey 160 GSM</td><td>2,397</td><td>Pcs</td><td>40,465.00</td><td>31,978.00</td><td>901</td><td>YKK Bangladesh</td><td>SG-26-1317</td><td>SG-26-1317</td><td>Rahim Uddin</td></tr><tr><td>20-Dec-2026</td><td>909</td><td>SG-26-1330</td><td>SG-26-1330</td><td>Reliance</td><td>ST-4170</td><td>44,782.00</td><td>Poly Bag</td><td>Sewing Thread</td><td>11,450</td><td>Pcs</td><td>1,383.00</td><td>32,300.00</td><td>926</td><td>Square Fashions</td><td>SG-26-1330</td><td>SG-26-1330</td><td>Nasrin Akter</td></tr><tr><td>19-Dec-2026</td><td>489</td><td>SG-26-1343</td><td>SG-26-1343</td><td>Reliance</td><td>ST-4177</td><td>7,982.00</td><td>Sewing Thread</td><td>Main Label</td><td>10,385</td><td>Pcs</td><td>41,604.00</td><td>4,641.00</td><td>349</td><td>YKK Bangladesh</td><td>SG-26-1343</td><td>SG-26-1343</td><td>Jahid Hasan</td></tr></tbody></table></div></div></div>
<style>.ph-k{border:1px solid #e2e8f0;border-radius:10px;padding:6px 12px}.ph-k span{display:block;font-size:11px;color:#64748b}.ph-k b{font-size:18px}
.ph-grid td,.ph-grid th{font-size:12px;white-space:nowrap}.ph-grid td.small{white-space:normal;min-width:150px}</style>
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
