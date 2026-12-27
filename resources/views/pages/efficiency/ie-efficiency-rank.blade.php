@extends('layouts.app')

@section('title')
@verbatim
Line Ranking · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Line Ranking</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">710</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">66</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">25</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">17,866</b></div></div>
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
<div class="fld"><label>Month</label><input name="month" type="month" value="2026-12"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor" onchange="this.form.submit()">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select></div>
<button class="btn" type="submit">Apply</button>
<div class="spacer"></div>
<a class="btn" href="/Efficiency/ie-efficiency-line">Line-wise</a>
<a class="btn" href="/Efficiency/ie-efficiency-floor">Floor-wise</a>
<a class="btn" href="/Efficiency/ie-efficiency-rank">Ranking</a>
</form>
<div class="card"><div class="tablewrap">
<table class="grid">
<thead>
<tr>
<th style="width:56px">Rank</th><th class="w80">Line</th>
<th class="r">Total Target</th>
<th class="r">Total Production</th>
<th class="r">Achieve %</th>
<th class="r">Available Min</th>
<th class="r">Produce Min</th>
<th class="r">Efficiency %</th>
<th class="r">Eff. On Standard %</th>
<th class="r">Avg WH</th>
<th class="r">Avg MP</th>
<th class="r">Earn $</th>
<th class="r">Cost $</th>
<th class="r">P / L $</th>
</tr>
</thead>
<tbody><tr><td>930</td><td>2F-9</td><td>3,125.00</td><td>Main Label</td><td>72.0%</td><td>114</td><td>361</td><td>56.7%</td><td>58.8%</td><td>806</td><td>915</td><td>492</td><td>33,051.00</td><td>94</td></tr><tr><td>943</td><td>2F-7</td><td>23,327.00</td><td>Sewing Thread</td><td>73.0%</td><td>851</td><td>141</td><td>89.4%</td><td>75.2%</td><td>267</td><td>530</td><td>408</td><td>14,915.00</td><td>372</td></tr><tr><td>267</td><td>2F-12</td><td>44,213.00</td><td>Single Jersey 160 GSM</td><td>93.3%</td><td>207</td><td>737</td><td>64.2%</td><td>87.9%</td><td>541</td><td>457</td><td>803</td><td>26,375.00</td><td>174</td></tr><tr><td>841</td><td>2F-3</td><td>29,818.00</td><td>Rib 1x1</td><td>58.1%</td><td>123</td><td>229</td><td>84.0%</td><td>75.4%</td><td>38</td><td>19</td><td>842</td><td>6,839.00</td><td>484</td></tr><tr><td>809</td><td>1F-12</td><td>4,034.00</td><td>Rib 1x1</td><td>91.1%</td><td>557</td><td>945</td><td>55.1%</td><td>66.2%</td><td>649</td><td>583</td><td>916</td><td>31,462.00</td><td>506</td></tr><tr><td>797</td><td>1F-5</td><td>43,108.00</td><td>Rib 1x1</td><td>52.3%</td><td>219</td><td>937</td><td>67.6%</td><td>90.7%</td><td>110</td><td>615</td><td>908</td><td>9,473.00</td><td>214</td></tr><tr><td>460</td><td>2F-14</td><td>31,111.00</td><td>Poly Bag</td><td>77.8%</td><td>661</td><td>711</td><td>83.1%</td><td>71.3%</td><td>79</td><td>593</td><td>751</td><td>4,723.00</td><td>892</td></tr><tr><td>491</td><td>2F-15</td><td>12,273.00</td><td>Zipper</td><td>80.7%</td><td>892</td><td>740</td><td>95.6%</td><td>83.5%</td><td>490</td><td>718</td><td>911</td><td>32,114.00</td><td>630</td></tr><tr><td>155</td><td>2F-10</td><td>8,958.00</td><td>Zipper</td><td>78.4%</td><td>74</td><td>726</td><td>62.5%</td><td>95.4%</td><td>244</td><td>15</td><td>411</td><td>38,298.00</td><td>816</td></tr><tr><td>773</td><td>2F-2</td><td>15,891.00</td><td>Main Label</td><td>84.5%</td><td>673</td><td>49</td><td>62.7%</td><td>92.0%</td><td>214</td><td>831</td><td>10</td><td>3,694.00</td><td>487</td></tr><tr><td>59</td><td>2F-8</td><td>27,544.00</td><td>Rib 1x1</td><td>93.4%</td><td>234</td><td>803</td><td>81.6%</td><td>92.9%</td><td>663</td><td>601</td><td>433</td><td>18,433.00</td><td>52</td></tr><tr><td>167</td><td>2F-6</td><td>31,865.00</td><td>Single Jersey 160 GSM</td><td>73.1%</td><td>116</td><td>787</td><td>94.8%</td><td>83.2%</td><td>201</td><td>156</td><td>836</td><td>35,875.00</td><td>176</td></tr></tbody>
</table>
</div></div>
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
