@extends('layouts.app')

@section('title')
@verbatim
Input · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Input</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">265</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">57</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">15</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">46,145</b></div></div>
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
<form class="toolbar no-print" method="get">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>To</label><input max="" name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory" onchange="this.form.elements.floor.value=''; this.form.elements.line.value=''; this.form.submit()">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor" onchange="this.form.elements.line.value=''; this.form.submit()">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld"><label>Line</label>
<select name="line" onchange="this.form.submit()">
<option value="">All lines</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
</div>
<div class="fld"><label>Search</label>
<input autocomplete="off" data-search="" name="q" placeholder="Buyer or style…" type="search" value=""/>
</div>
<button class="btn btn-primary" type="submit">Load</button>
<div class="sep"></div>
<span class="small muted">Today: <b data-total="today"></b> pcs
    · Cumulative: <b data-total="cum">—</b></span>
<div class="spacer"></div>
<span class="small muted">Input above the step before it in the style’s flow (total cutting, or e.g. print / embroidery received) is blocked.</span>
</form>
<form action="#" data-grid="input" method="post">
<input name="factory" type="hidden" value=""/><input name="floor" type="hidden" value=""/>
<input name="payload" type="hidden"/>
<div class="toolbar no-print">
<span class="small bad">Read-only for your role.</span>
</div>
<div class="card"><div class="tablewrap">
<table class="grid" data-filterable="" data-grid="input" data-stage="input">
<thead><tr>
<th style="width:36px">#</th>
<th class="w80">Line</th>
<th class="w110">Buyer</th>
<th class="w150">Style</th>
<th class="w100">Item</th>
<th class="w110" title="Input date of the style on this line - click a date to modify it">Line Input Date</th>
<th class="w80 r" data-sum="sum">Today Input</th>
<th class="w80 r" data-sum="sum">Total Input</th>
<th class="w80 r">Total Cut</th>
<th class="w90 r">Cutting In-hand</th>
<th class="w150">Remarks</th>
<th style="width:40px"></th>
</tr></thead>
<tbody><tr><td>1</td><td>2F-9</td><td>Reliance</td><td>ST-4100</td><td>Sewing Thread</td><td>01-Dec-2026</td><td>6,782</td><td>5,044.00</td><td>45,309.00</td><td>11,092</td><td>—</td><td></td></tr><tr><td>2</td><td>2F-7</td><td>Deltex</td><td>ST-4107</td><td>Poly Bag</td><td>05-Dec-2026</td><td>8,235</td><td>35,598.00</td><td>13,122.00</td><td>11,843</td><td>—</td><td></td></tr><tr><td>3</td><td>2F-12</td><td>PEPCO</td><td>ST-4114</td><td>Single Jersey 160 GSM</td><td>04-Dec-2026</td><td>1,028</td><td>17,527.00</td><td>43,148.00</td><td>6,798</td><td>—</td><td></td></tr><tr><td>4</td><td>2F-3</td><td>Fashion Linq</td><td>ST-4121</td><td>Sewing Thread</td><td>10-Dec-2026</td><td>7,589</td><td>22,273.00</td><td>10,148.00</td><td>10,717</td><td>—</td><td></td></tr><tr><td>5</td><td>1F-12</td><td>Pull&amp;Bear</td><td>ST-4128</td><td>Rib 1x1</td><td>08-Dec-2026</td><td>6,789</td><td>45,041.00</td><td>37,805.00</td><td>8,741</td><td>—</td><td></td></tr><tr><td>6</td><td>1F-5</td><td>Pull&amp;Bear</td><td>ST-4135</td><td>Single Jersey 160 GSM</td><td>12-Dec-2026</td><td>9,879</td><td>34,844.00</td><td>16,277.00</td><td>6,030</td><td>—</td><td></td></tr><tr><td>7</td><td>2F-14</td><td>Piazza Italia</td><td>ST-4142</td><td>Sewing Thread</td><td>04-Dec-2026</td><td>4,781</td><td>19,421.00</td><td>38,428.00</td><td>11,798</td><td>—</td><td></td></tr><tr><td>8</td><td>2F-15</td><td>Deltex</td><td>ST-4149</td><td>Main Label</td><td>05-Dec-2026</td><td>3,163</td><td>16,566.00</td><td>43,261.00</td><td>6,508</td><td>—</td><td></td></tr><tr><td>9</td><td>2F-10</td><td>Fashion Linq</td><td>ST-4156</td><td>Poly Bag</td><td>20-Dec-2026</td><td>2,912</td><td>41,146.00</td><td>15,371.00</td><td>5,761</td><td>—</td><td></td></tr><tr><td>10</td><td>2F-2</td><td>Piazza Italia</td><td>ST-4163</td><td>Rib 1x1</td><td>01-Dec-2026</td><td>1,979</td><td>31,588.00</td><td>16,621.00</td><td>9,561</td><td>—</td><td></td></tr><tr><td>11</td><td>2F-8</td><td>UCM Sportswear</td><td>ST-4170</td><td>Rib 1x1</td><td>03-Dec-2026</td><td>3,291</td><td>5,854.00</td><td>37,133.00</td><td>2,065</td><td>—</td><td></td></tr><tr><td>12</td><td>2F-6</td><td>Deltex</td><td>ST-4177</td><td>Sewing Thread</td><td>19-Dec-2026</td><td>8,883</td><td>4,067.00</td><td>39,938.00</td><td>5,081</td><td>—</td><td></td></tr></tbody>
</table>
</div></div>
</form>
<template data-row-for="input">
<tr data-order-id="" data-orig="0" data-text="">
<td class="rowno c muted"></td>
<td><select data-field="line_id" data-role="line"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-role="buyer"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-field="order_id" data-role="style">
<option value="">— select style —</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><input data-role="item" readonly=""/></td>
<td class="calc">auto</td>
<td><input class="num" data-field="today_input" data-role="qty"/></td>
<td class="calc r" data-cell="total">—</td>
<td class="calc r">—</td>
<td class="calc r" data-cell="balance">—</td>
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
