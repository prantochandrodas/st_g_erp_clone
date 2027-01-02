@extends('layouts.app')

@section('title')
@verbatim
Plan Status Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Plan Status Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">484</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">78</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">35</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">49,006</b></div></div>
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
<input name="buyer" placeholder="Buyer" value=""/><input name="our_ref" placeholder="Job No" style="width:120px" value=""/>
<label class="small">PCD</label><input name="start" type="date" value="2026-12-22"/><input name="end" type="date" value="2026-12-22"/>
<select name="active"><option value="">Active + closed</option><option value="1">Active</option><option value="2">Closed</option></select>
<button class="btn" type="submit">Filter</button></form></div>
<div class="card-b small">Total Record <b>0</b> · Batch Qty <b>0</b></div>
<div class="card-b flush"><div class="tablewrap"><table class="grid mr">
<thead><tr><th>Merchandiser</th><th>Account Holder</th><th>Buyer</th><th>Style</th><th>Job No</th><th>Season</th><th class="num">SMV</th><th>Batch No</th><th>Lot</th><th class="num">Batch Quantity</th><th>PCD</th><th>Del Date</th><th>Material Inhouse Date</th><th>Accepted Date</th><th>Validate Date</th></tr></thead><tbody><tr><td>Sumaiya Islam</td><td>389</td><td>UCM Sportswear</td><td>ST-4100</td><td>SG-26-1200</td><td>383</td><td>44</td><td>690</td><td>468</td><td>2,451</td><td>782</td><td>09-Dec-2026</td><td>22-Dec-2026</td><td>13-Dec-2026</td><td>02-Dec-2026</td></tr><tr><td>Sumaiya Islam</td><td>321</td><td>Reliance</td><td>ST-4107</td><td>SG-26-1213</td><td>335</td><td>706</td><td>722</td><td>811</td><td>4,588</td><td>504</td><td>11-Dec-2026</td><td>03-Dec-2026</td><td>08-Dec-2026</td><td>07-Dec-2026</td></tr><tr><td>Nasrin Akter</td><td>15</td><td>Pearltex</td><td>ST-4114</td><td>SG-26-1226</td><td>647</td><td>645</td><td>158</td><td>925</td><td>3,105</td><td>111</td><td>08-Dec-2026</td><td>09-Dec-2026</td><td>12-Dec-2026</td><td>19-Dec-2026</td></tr><tr><td>Sumaiya Islam</td><td>419</td><td>Fashion Linq</td><td>ST-4121</td><td>SG-26-1239</td><td>179</td><td>67</td><td>750</td><td>232</td><td>10,597</td><td>613</td><td>02-Dec-2026</td><td>17-Dec-2026</td><td>19-Dec-2026</td><td>20-Dec-2026</td></tr><tr><td>Rahim Uddin</td><td>302</td><td>Pearltex</td><td>ST-4128</td><td>SG-26-1252</td><td>35</td><td>433</td><td>610</td><td>634</td><td>6,111</td><td>763</td><td>22-Dec-2026</td><td>16-Dec-2026</td><td>14-Dec-2026</td><td>07-Dec-2026</td></tr><tr><td>Nasrin Akter</td><td>103</td><td>Pearltex</td><td>ST-4135</td><td>SG-26-1265</td><td>480</td><td>661</td><td>575</td><td>551</td><td>1,652</td><td>609</td><td>16-Dec-2026</td><td>22-Dec-2026</td><td>12-Dec-2026</td><td>16-Dec-2026</td></tr><tr><td>Sumaiya Islam</td><td>882</td><td>UCM Sportswear</td><td>ST-4142</td><td>SG-26-1278</td><td>914</td><td>322</td><td>377</td><td>516</td><td>11,167</td><td>851</td><td>08-Dec-2026</td><td>18-Dec-2026</td><td>10-Dec-2026</td><td>10-Dec-2026</td></tr><tr><td>Karim Hossain</td><td>670</td><td>Reliance</td><td>ST-4149</td><td>SG-26-1291</td><td>446</td><td>186</td><td>452</td><td>139</td><td>4,694</td><td>819</td><td>16-Dec-2026</td><td>18-Dec-2026</td><td>19-Dec-2026</td><td>03-Dec-2026</td></tr><tr><td>Rahim Uddin</td><td>684</td><td>UCM Sportswear</td><td>ST-4156</td><td>SG-26-1304</td><td>793</td><td>264</td><td>68</td><td>49</td><td>3,291</td><td>492</td><td>02-Dec-2026</td><td>22-Dec-2026</td><td>17-Dec-2026</td><td>14-Dec-2026</td></tr><tr><td>Rahim Uddin</td><td>613</td><td>Fashion Linq</td><td>ST-4163</td><td>SG-26-1317</td><td>629</td><td>55</td><td>150</td><td>64</td><td>8,808</td><td>588</td><td>12-Dec-2026</td><td>19-Dec-2026</td><td>15-Dec-2026</td><td>09-Dec-2026</td></tr><tr><td>Nasrin Akter</td><td>145</td><td>Reliance</td><td>ST-4170</td><td>SG-26-1330</td><td>352</td><td>97</td><td>349</td><td>293</td><td>4,170</td><td>734</td><td>14-Dec-2026</td><td>01-Dec-2026</td><td>13-Dec-2026</td><td>08-Dec-2026</td></tr><tr><td>Nasrin Akter</td><td>409</td><td>Deltex</td><td>ST-4177</td><td>SG-26-1343</td><td>34</td><td>90</td><td>219</td><td>408</td><td>9,209</td><td>732</td><td>08-Dec-2026</td><td>03-Dec-2026</td><td>13-Dec-2026</td><td>10-Dec-2026</td></tr></tbody></table></div></div>
<div class="card-b small muted">Material Inhouse, Accepted and Validate dates were not in the old system's export, so they show "—".</div></div>
<style>.mr td,.mr th{font-size:12px;white-space:nowrap}</style>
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
