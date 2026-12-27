@extends('layouts.app')

@section('title')
@verbatim
Finishing · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Finishing</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">353</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">73</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">22</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">42,067</b></div></div>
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
<style>
tr.fin-blocked td{background:#fef2f2 !important}tr.fin-capped td{background:#fffbeb !important}
.fin-msg{font-size:11px;font-weight:600;line-height:1.25;margin-top:3px;white-space:normal}.fin-msg.bad{color:#b91c1c}.fin-msg.warn{color:#92400e}
</style>
<form class="toolbar no-print" method="get">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>To</label><input max="" name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory" onchange="this.form.elements.floor.value=''; this.form.submit()">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor" onchange="this.form.submit()">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld"><label>Search</label>
<input autocomplete="off" data-search="" name="q" placeholder="Buyer or style…" type="search" value=""/>
</div>
<button class="btn btn-primary" type="submit">Load</button>
<div class="sep"></div>
<span class="small muted">Today poly: <b data-total="today"></b> pcs
    · Cumulative: <b data-total="cum">—</b> · Today ship: <b></b> pcs</span>
</form>
<form action="#" data-grid="finishing" method="post">
<input name="factory" type="hidden" value=""/><input name="floor" type="hidden" value=""/>
<input name="payload" type="hidden"/>
<div class="toolbar no-print">
<span class="small bad">Read-only for your role.</span>
<div class="spacer"></div>
<span class="small muted">Poly above the step before it in the style’s flow (sewing output, or e.g. wash received) is blocked.</span>
</div>
<div class="card"><div class="tablewrap">
<table class="grid" data-filterable="" data-grid="finishing" data-stage="finishing">
<thead><tr>
<th style="width:36px">#</th>
<th class="w110">Buyer</th>
<th class="w150">Style</th>
<th class="w100">Item</th>
<th class="w110">Fin. Start</th>
<th class="w70 r" data-sum="sum">Target</th>
<th class="w90 r">Today Finishing RCV</th>
<th class="w80 r" data-sum="sum">Today Poly</th>
<th class="w80 r" data-sum="sum" title="Only for orders whose process has Pack">Today Pack</th>
<th class="w80 r" data-sum="sum">Today Ship</th>
<th class="w80 r">Total Poly</th>
<th class="w80 r">Total Output</th>
<th class="w80 r">Backload</th>
<th class="w80 r">Total Ship</th>
<th class="w80 r">Ship Bal.</th>
<th class="w150">Remarks</th>
<th style="width:40px"></th>
</tr></thead>
<tbody><tr><td>1</td><td>PEPCO</td><td>ST-4100</td><td>Main Label</td><td>229</td><td>11,907</td><td>9,613</td><td>SG-26-1200</td><td>918</td><td>8,523</td><td>SG-26-1200</td><td>30,944.00</td><td>811</td><td>46,868.00</td><td>7,523</td><td>—</td><td></td></tr><tr><td>2</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>Zipper</td><td>329</td><td>9,168</td><td>5,075</td><td>SG-26-1213</td><td>50</td><td>3,108</td><td>SG-26-1213</td><td>37,349.00</td><td>694</td><td>40,423.00</td><td>9,258</td><td>—</td><td></td></tr><tr><td>3</td><td>Pearltex</td><td>ST-4114</td><td>Zipper</td><td>134</td><td>5,272</td><td>9,216</td><td>SG-26-1226</td><td>268</td><td>3,208</td><td>SG-26-1226</td><td>35,808.00</td><td>26</td><td>34,619.00</td><td>9,903</td><td>—</td><td></td></tr><tr><td>4</td><td>PEPCO</td><td>ST-4121</td><td>Rib 1x1</td><td>810</td><td>9,228</td><td>11,562</td><td>SG-26-1239</td><td>595</td><td>5,824</td><td>SG-26-1239</td><td>27,544.00</td><td>187</td><td>33,623.00</td><td>11,720</td><td>—</td><td></td></tr><tr><td>5</td><td>Fashion Linq</td><td>ST-4128</td><td>Sewing Thread</td><td>324</td><td>7,489</td><td>3,136</td><td>SG-26-1252</td><td>710</td><td>11,996</td><td>SG-26-1252</td><td>35,572.00</td><td>719</td><td>7,438.00</td><td>951</td><td>—</td><td></td></tr><tr><td>6</td><td>PEPCO</td><td>ST-4135</td><td>Main Label</td><td>258</td><td>5,458</td><td>3,449</td><td>SG-26-1265</td><td>521</td><td>2,216</td><td>SG-26-1265</td><td>7,478.00</td><td>569</td><td>29,279.00</td><td>9,539</td><td>—</td><td></td></tr><tr><td>7</td><td>Deltex</td><td>ST-4142</td><td>Main Label</td><td>353</td><td>6,142</td><td>2,357</td><td>SG-26-1278</td><td>32</td><td>1,000</td><td>SG-26-1278</td><td>14,374.00</td><td>568</td><td>32,067.00</td><td>7,139</td><td>—</td><td></td></tr><tr><td>8</td><td>Pearltex</td><td>ST-4149</td><td>Sewing Thread</td><td>324</td><td>9,933</td><td>8,999</td><td>SG-26-1291</td><td>293</td><td>9,137</td><td>SG-26-1291</td><td>27,735.00</td><td>577</td><td>24,471.00</td><td>7,087</td><td>—</td><td></td></tr><tr><td>9</td><td>Pull&amp;Bear</td><td>ST-4156</td><td>Poly Bag</td><td>186</td><td>6,221</td><td>9,555</td><td>SG-26-1304</td><td>876</td><td>1,389</td><td>SG-26-1304</td><td>2,208.00</td><td>217</td><td>40,445.00</td><td>7,044</td><td>—</td><td></td></tr><tr><td>10</td><td>Reliance</td><td>ST-4163</td><td>Single Jersey 160 GSM</td><td>746</td><td>10,129</td><td>3,070</td><td>SG-26-1317</td><td>399</td><td>8,281</td><td>SG-26-1317</td><td>42,423.00</td><td>214</td><td>7,149.00</td><td>4,573</td><td>—</td><td></td></tr><tr><td>11</td><td>Pearltex</td><td>ST-4170</td><td>Zipper</td><td>443</td><td>11,016</td><td>9,387</td><td>SG-26-1330</td><td>200</td><td>11,223</td><td>SG-26-1330</td><td>19,069.00</td><td>254</td><td>5,003.00</td><td>2,696</td><td>—</td><td></td></tr><tr><td>12</td><td>Piazza Italia</td><td>ST-4177</td><td>Poly Bag</td><td>278</td><td>11,569</td><td>7,091</td><td>SG-26-1343</td><td>256</td><td>4,739</td><td>SG-26-1343</td><td>35,604.00</td><td>793</td><td>14,149.00</td><td>3,220</td><td>—</td><td></td></tr></tbody>
</table>
</div></div>
</form>
<template data-row-for="finishing">
<tr data-order-id="" data-orig="0" data-text="">
<td class="rowno c muted"></td>
<td><select data-role="buyer"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-field="order_id" data-role="style">
<option value="">— select style —</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><input data-role="item" readonly=""/></td>
<td class="calc">auto</td>
<td><input class="num" data-field="target"/></td>
<td><input class="num" data-field="today_finishing_rcv"/></td>
<td><input class="num" data-field="today_poly" data-role="qty"/></td>
<td><input class="num" data-field="today_pack"/></td>
<td><input class="num" data-field="today_ship"/></td>
<td class="calc r" data-cell="total">—</td>
<td class="calc r">—</td>
<td class="calc r" data-cell="balance">—</td>
<td class="calc r">—</td>
<td class="calc r">—</td>
<td><input data-field="remarks"/></td>
<td class="c"><button class="btn btn-sm btn-ghost" data-del-row="" type="button">✕</button></td>
</tr>
</template>
<script id="balance-data" type="application/json"></script>
<div class="bal" hidden="" id="bal">
<div class="bal-h">
<b data-bal-title="">Balance</b>
<button aria-label="Close" class="bal-x" data-bal-close="" type="button">×</button>
</div>
<div class="bal-b" data-bal-body=""></div>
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
