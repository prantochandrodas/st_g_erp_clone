@extends('layouts.app')

@section('title')
@verbatim
Layout Manpower · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Layout Manpower</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">102</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">76</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">8</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">8,013</b></div></div>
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
<div class="fld"><label>Date</label><input max="" name="date" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<button class="btn" type="submit">Load</button>
<div class="spacer"></div>
<span class="small muted">Difference = existing − layout (negative means the line is under-staffed).</span>
</form>
<form action="#" data-grid="layout" method="post">
<input name="payload" type="hidden"/>
<div class="toolbar no-print">
</div>
<div class="card"><div class="tablewrap">
<table class="grid" data-grid="layout">
<thead>
<tr>
<th rowspan="2" style="width:36px">#</th><th class="w80" rowspan="2">Line</th>
<th class="w110" rowspan="2">Buyer</th><th class="w150" rowspan="2">Style</th>
<th class="c" colspan="4">Layout Manpower</th>
<th class="c" colspan="4">Existing Manpower</th>
<th class="w70 r" rowspan="2">Difference</th><th rowspan="2" style="width:40px"></th>
</tr>
<tr>
<th class="w60 r">OP</th><th class="w60 r">HP</th><th class="w60 r">Iron</th><th class="w60 r">Total</th>
<th class="w60 r">OP</th><th class="w60 r">HP</th><th class="w60 r">Iron</th><th class="w60 r">Total</th>
</tr>
</thead>
<tbody><tr><td>532</td><td>815</td><td>921</td><td>26,209.00</td><td>948</td><td>910</td><td>12</td><td>5,927.00</td></tr><tr><td>881</td><td>40</td><td>579</td><td>43,684.00</td><td>851</td><td>97</td><td>524</td><td>38,006.00</td></tr><tr><td>644</td><td>637</td><td>618</td><td>36,425.00</td><td>89</td><td>732</td><td>65</td><td>44,548.00</td></tr><tr><td>568</td><td>639</td><td>307</td><td>31,155.00</td><td>416</td><td>696</td><td>17</td><td>37,893.00</td></tr><tr><td>772</td><td>223</td><td>34</td><td>13,479.00</td><td>859</td><td>529</td><td>841</td><td>31,214.00</td></tr><tr><td>223</td><td>135</td><td>735</td><td>43,802.00</td><td>763</td><td>222</td><td>697</td><td>29,318.00</td></tr><tr><td>123</td><td>637</td><td>98</td><td>36,990.00</td><td>542</td><td>370</td><td>703</td><td>7,362.00</td></tr><tr><td>99</td><td>757</td><td>254</td><td>7,846.00</td><td>101</td><td>386</td><td>290</td><td>21,039.00</td></tr><tr><td>326</td><td>790</td><td>312</td><td>10,887.00</td><td>515</td><td>630</td><td>600</td><td>23,144.00</td></tr><tr><td>797</td><td>206</td><td>17</td><td>6,367.00</td><td>86</td><td>54</td><td>126</td><td>45,953.00</td></tr><tr><td>719</td><td>795</td><td>623</td><td>15,216.00</td><td>542</td><td>404</td><td>476</td><td>27,898.00</td></tr><tr><td>635</td><td>598</td><td>674</td><td>15,016.00</td><td>948</td><td>786</td><td>760</td><td>6,430.00</td></tr></tbody>
</table>
</div></div>
</form>
<template data-row-for="layout">
<tr>
<td class="rowno c muted"></td>
<td><select data-field="line_id"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-role="buyer"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-field="order_id" data-role="style">
<option value="">—</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><input class="num" data-field="layout_op"/></td>
<td><input class="num" data-field="layout_hp"/></td>
<td><input class="num" data-field="layout_iron"/></td>
<td class="calc r">0</td>
<td><input class="num" data-field="existing_op"/></td>
<td><input class="num" data-field="existing_hp"/></td>
<td><input class="num" data-field="existing_iron"/></td>
<td class="calc r">0</td>
<td class="calc r">0</td>
<td class="c"><button class="btn btn-sm btn-ghost" data-del-row="" type="button">✕</button></td>
</tr>
</template>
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
