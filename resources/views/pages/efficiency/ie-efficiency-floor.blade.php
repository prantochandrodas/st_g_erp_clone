@extends('layouts.app')

@section('title')
@verbatim
Floor-wise · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Floor-wise</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">775</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">75</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">13</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">23,812</b></div></div>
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
<tbody><tr><td>801</td><td>2F-9</td><td>36,870.00</td><td>Single Jersey 160 GSM</td><td>70.5%</td><td>427</td><td>674</td><td>55.7%</td><td>93.8%</td><td>664</td><td>399</td><td>514</td><td>47,710.00</td><td>378</td></tr><tr><td>717</td><td>2F-7</td><td>19,384.00</td><td>Sewing Thread</td><td>59.1%</td><td>598</td><td>517</td><td>88.3%</td><td>86.9%</td><td>365</td><td>925</td><td>153</td><td>14,358.00</td><td>538</td></tr><tr><td>836</td><td>2F-12</td><td>5,240.00</td><td>Rib 1x1</td><td>65.6%</td><td>543</td><td>184</td><td>82.0%</td><td>91.9%</td><td>611</td><td>314</td><td>402</td><td>24,800.00</td><td>720</td></tr><tr><td>201</td><td>2F-3</td><td>19,048.00</td><td>Sewing Thread</td><td>91.2%</td><td>496</td><td>212</td><td>79.3%</td><td>92.8%</td><td>422</td><td>121</td><td>707</td><td>18,253.00</td><td>380</td></tr><tr><td>413</td><td>1F-12</td><td>22,147.00</td><td>Zipper</td><td>86.9%</td><td>493</td><td>283</td><td>56.9%</td><td>92.7%</td><td>647</td><td>471</td><td>523</td><td>27,955.00</td><td>662</td></tr><tr><td>173</td><td>1F-5</td><td>21,827.00</td><td>Single Jersey 160 GSM</td><td>58.7%</td><td>785</td><td>558</td><td>72.7%</td><td>76.6%</td><td>696</td><td>431</td><td>780</td><td>6,211.00</td><td>291</td></tr><tr><td>411</td><td>2F-14</td><td>24,972.00</td><td>Main Label</td><td>92.4%</td><td>552</td><td>840</td><td>64.7%</td><td>79.7%</td><td>275</td><td>470</td><td>799</td><td>1,969.00</td><td>52</td></tr><tr><td>554</td><td>2F-15</td><td>46,950.00</td><td>Poly Bag</td><td>65.4%</td><td>626</td><td>378</td><td>63.7%</td><td>62.7%</td><td>81</td><td>906</td><td>571</td><td>7,517.00</td><td>781</td></tr><tr><td>627</td><td>2F-10</td><td>45,637.00</td><td>Zipper</td><td>88.7%</td><td>738</td><td>123</td><td>92.9%</td><td>59.3%</td><td>190</td><td>750</td><td>659</td><td>46,551.00</td><td>130</td></tr><tr><td>803</td><td>2F-2</td><td>27,665.00</td><td>Zipper</td><td>89.0%</td><td>818</td><td>770</td><td>88.9%</td><td>69.6%</td><td>521</td><td>835</td><td>354</td><td>24,119.00</td><td>895</td></tr><tr><td>200</td><td>2F-8</td><td>47,872.00</td><td>Rib 1x1</td><td>75.4%</td><td>543</td><td>433</td><td>81.5%</td><td>91.7%</td><td>146</td><td>228</td><td>356</td><td>45,889.00</td><td>77</td></tr><tr><td>433</td><td>2F-6</td><td>5,577.00</td><td>Poly Bag</td><td>52.1%</td><td>597</td><td>693</td><td>62.4%</td><td>71.0%</td><td>229</td><td>597</td><td>756</td><td>19,144.00</td><td>814</td></tr></tbody>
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
