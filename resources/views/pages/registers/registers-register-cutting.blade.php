@extends('layouts.app')

@section('title')
@verbatim
Cutting Register · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Cutting Register</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">256</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">50</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">19</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">29,199</b></div></div>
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
<div class="tabs no-print">
</div>
<form class="toolbar no-print" method="get">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>To</label><input name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld"><label>Search</label>
<input autocomplete="off" data-search="" name="q" placeholder="Buyer or style…" type="search" value=""/>
</div>
<button class="btn btn-primary" type="submit">Load</button>
<a class="btn" href="#">Export Excel</a>
<div class="spacer"></div>
<span class="small muted" id="search-note">Blue cells = editable · click a row to edit</span>
</form>
<div class="card"><div class="tablewrap">
<table class="grid compact" data-filterable="" data-register="" data-save-url="@registers.edit?">
<thead><tr>
</tr></thead>
<tbody>
<tr><td class="c muted" colspan="0">No records in this range.</td></tr>
</tbody>
</table>
</div></div>
<div class="modal reg-modal" data-can="0" data-kind="" data-unlock="0" hidden="" id="edit-modal">
<div aria-modal="true" class="em-box reg-box" role="dialog">
<div class="em-head"><div><span class="em-eyebrow"> register</span><h3 id="rgTitle">Edit entry</h3></div>
<div class="em-date"><span>Entry date</span><b id="rgDate">—</b></div>
<button aria-label="Close" class="em-x" data-close="" type="button">×</button></div>
<form id="em-form" onsubmit="return false">
<div class="em-body">
<div class="em-left">
<div class="em-ctx" hidden="" id="em-ctx"></div>
<div class="os-sec">Locked — comes from the Order Sheet <i class="lk">🔒</i></div>
<div class="em-grid rg-locked">
<div class="em-f"><label>Buyer <i class="lk">🔒</i></label><input disabled="" name="buyer"/></div>
<div class="em-f"><label>Style <i class="lk">🔒</i></label><input disabled="" name="style_no"/></div>
<div class="em-f"><label>Item <i class="lk">🔒</i></label><input disabled="" name="item"/></div>
</div>
<div class="os-sec">Editable <span class="rg-why" id="rgWhy"></span></div>
<div class="em-grid rg-edit">
<div class="em-f"><label>Date</label><input name="date" required="" type="date" value="2026-12-22"/></div>
<div class="em-f wide"><label>Remarks</label><input name="remarks"/></div>
</div>
<div class="em-msg" id="em-msg"></div>
</div>
<div class="em-right"><div class="em-status" id="rgStatus"><div class="em-empty">Loading order status…</div></div></div>
</div>
<div class="em-foot">
<span class="em-tip" id="rgTip">× / Back = close · changes are saved straight to the register</span>
<button class="btn em-cancel" data-close="" type="button">Close</button>
<button class="btn btn-primary em-ok" type="submit">Save changes</button>
</div>
</form>
</div>
</div>
<div class="card"><h3 style="padding:12px 16px;margin:0">Cutting Register — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>05-Dec-2026</td><td>SG-26-1200</td><td>Pull&amp;Bear</td><td>ST-4100</td><td>Rib 1x1</td><td>1,694</td><td>12,404.00</td><td>Approved</td></tr><tr><td>2</td><td>01-Dec-2026</td><td>SG-26-1213</td><td>Reliance</td><td>ST-4107</td><td>Single Jersey 160 GSM</td><td>3,829</td><td>24,580.00</td><td>Completed</td></tr><tr><td>3</td><td>15-Dec-2026</td><td>SG-26-1226</td><td>PEPCO</td><td>ST-4114</td><td>Single Jersey 160 GSM</td><td>2,374</td><td>13,204.00</td><td>Approved</td></tr><tr><td>4</td><td>21-Dec-2026</td><td>SG-26-1239</td><td>Reliance</td><td>ST-4121</td><td>Poly Bag</td><td>2,904</td><td>42,345.00</td><td>Completed</td></tr><tr><td>5</td><td>21-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>Single Jersey 160 GSM</td><td>7,579</td><td>29,419.00</td><td>Approved</td></tr><tr><td>6</td><td>16-Dec-2026</td><td>SG-26-1265</td><td>UCM Sportswear</td><td>ST-4135</td><td>Main Label</td><td>7,092</td><td>31,322.00</td><td>Running</td></tr><tr><td>7</td><td>11-Dec-2026</td><td>SG-26-1278</td><td>UCM Sportswear</td><td>ST-4142</td><td>Zipper</td><td>1,165</td><td>20,096.00</td><td>Completed</td></tr><tr><td>8</td><td>21-Dec-2026</td><td>SG-26-1291</td><td>Reliance</td><td>ST-4149</td><td>Sewing Thread</td><td>10,224</td><td>37,713.00</td><td>Completed</td></tr><tr><td>9</td><td>14-Dec-2026</td><td>SG-26-1304</td><td>Pull&amp;Bear</td><td>ST-4156</td><td>Single Jersey 160 GSM</td><td>8,460</td><td>44,221.00</td><td>Pending</td></tr><tr><td>10</td><td>17-Dec-2026</td><td>SG-26-1317</td><td>Reliance</td><td>ST-4163</td><td>Rib 1x1</td><td>5,448</td><td>43,015.00</td><td>Pending</td></tr><tr><td>11</td><td>04-Dec-2026</td><td>SG-26-1330</td><td>Piazza Italia</td><td>ST-4170</td><td>Rib 1x1</td><td>9,256</td><td>40,756.00</td><td>Completed</td></tr><tr><td>12</td><td>07-Dec-2026</td><td>SG-26-1343</td><td>Deltex</td><td>ST-4177</td><td>Main Label</td><td>1,635</td><td>38,814.00</td><td>Pending</td></tr></tbody></table></div></div></main>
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
