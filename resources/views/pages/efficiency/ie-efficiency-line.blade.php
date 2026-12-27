@extends('layouts.app')

@section('title')
@verbatim
Line-wise · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Line-wise</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">259</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">72</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">27</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">59,183</b></div></div>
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
<tbody><tr><td>237</td><td>2F-9</td><td>45,210.00</td><td>Rib 1x1</td><td>74.0%</td><td>929</td><td>299</td><td>91.5%</td><td>84.7%</td><td>850</td><td>674</td><td>400</td><td>20,040.00</td><td>144</td></tr><tr><td>672</td><td>2F-7</td><td>47,344.00</td><td>Main Label</td><td>68.9%</td><td>927</td><td>291</td><td>83.3%</td><td>85.9%</td><td>629</td><td>854</td><td>531</td><td>19,093.00</td><td>632</td></tr><tr><td>228</td><td>2F-12</td><td>15,871.00</td><td>Sewing Thread</td><td>56.1%</td><td>702</td><td>592</td><td>94.9%</td><td>87.3%</td><td>378</td><td>33</td><td>726</td><td>35,099.00</td><td>83</td></tr><tr><td>134</td><td>2F-3</td><td>22,508.00</td><td>Rib 1x1</td><td>52.2%</td><td>654</td><td>792</td><td>58.1%</td><td>64.1%</td><td>70</td><td>466</td><td>614</td><td>37,566.00</td><td>619</td></tr><tr><td>836</td><td>1F-12</td><td>3,314.00</td><td>Single Jersey 160 GSM</td><td>75.7%</td><td>488</td><td>123</td><td>73.3%</td><td>64.9%</td><td>358</td><td>348</td><td>553</td><td>38,454.00</td><td>245</td></tr><tr><td>233</td><td>1F-5</td><td>37,677.00</td><td>Rib 1x1</td><td>64.4%</td><td>838</td><td>601</td><td>75.6%</td><td>53.3%</td><td>806</td><td>187</td><td>39</td><td>34,274.00</td><td>284</td></tr><tr><td>444</td><td>2F-14</td><td>25,737.00</td><td>Single Jersey 160 GSM</td><td>94.0%</td><td>290</td><td>751</td><td>55.9%</td><td>56.9%</td><td>409</td><td>534</td><td>612</td><td>28,006.00</td><td>241</td></tr><tr><td>692</td><td>2F-15</td><td>4,786.00</td><td>Sewing Thread</td><td>94.3%</td><td>347</td><td>683</td><td>95.4%</td><td>55.1%</td><td>499</td><td>599</td><td>146</td><td>29,467.00</td><td>474</td></tr><tr><td>709</td><td>2F-10</td><td>47,626.00</td><td>Poly Bag</td><td>72.0%</td><td>359</td><td>640</td><td>60.4%</td><td>69.7%</td><td>299</td><td>787</td><td>208</td><td>6,210.00</td><td>763</td></tr><tr><td>928</td><td>2F-2</td><td>35,030.00</td><td>Single Jersey 160 GSM</td><td>71.3%</td><td>212</td><td>819</td><td>83.0%</td><td>60.7%</td><td>281</td><td>216</td><td>583</td><td>47,155.00</td><td>868</td></tr><tr><td>313</td><td>2F-8</td><td>2,701.00</td><td>Main Label</td><td>83.8%</td><td>746</td><td>26</td><td>54.8%</td><td>61.0%</td><td>23</td><td>865</td><td>894</td><td>43,246.00</td><td>749</td></tr><tr><td>775</td><td>2F-6</td><td>42,500.00</td><td>Poly Bag</td><td>63.6%</td><td>373</td><td>652</td><td>59.2%</td><td>79.8%</td><td>373</td><td>323</td><td>117</td><td>4,099.00</td><td>767</td></tr></tbody>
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
