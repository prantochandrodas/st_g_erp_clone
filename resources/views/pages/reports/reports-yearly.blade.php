@extends('layouts.app')

@section('title')
@verbatim
Yearly Summary · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Yearly Summary</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">787</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">68</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">22</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">34,211</b></div></div>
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
<div class="fld"><label>Year</label><input data-year="" max="2100" min="2020" name="year" style="width:100px" type="number" value=""/></div>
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
<div class="fld"><label>Report type</label>
<select name="style" onchange="this.form.submit()">
<option value="premium">Efficiency Report (New)</option>
<option value="classic">Efficiency Report (Old)</option>
</select></div>
<button class="btn btn-primary" type="submit">Load</button>
<select class="btn" id="paperSel" style="padding:6px 8px" title="Print paper size">
<option value="a3l">A3 Landscape</option><option value="a3p">A3 Portrait</option>
<option value="a4l">A4 Landscape</option><option value="a4p">A4 Portrait</option>
</select>
<button class="btn" onclick="window.print()" type="button">Print / PDF</button>
</form>
<div class="report-sheet fitsheet">
<div class="rh">
<img alt="" class="rh-logo" src="/assets/images/brand/logo.png"/>
<div class="co">ST G-ERP</div>
<div class="ti">Yearly Production &amp; Efficiency Summary</div>
<div class="dept">Industrial Engineering Department</div>
<div class="dt"> — </div>
</div>
<table class="rep">
<thead>
<tr>
<th>Month</th><th class="r">Target Pcs</th><th class="r">Output Pcs</th><th class="r">Achieve %</th>
<th class="r">Working Hr</th><th class="r">Avg SMV</th><th class="r">Available Min</th><th class="r">Earned Min</th>
<th class="r">Eff Off Std</th><th class="r">Eff On Std</th><th class="r">Avg CM</th>
<th class="r">Achieved CM $</th><th class="r">Actual Cost $</th><th class="r">P / L</th>
<th class="r cen">Cutting</th><th class="r cen">Finishing<br/><small>Poly</small></th>
</tr>
</thead>
<tbody><tr><td>06-Dec-2026</td><td>2,723</td><td>7,210</td><td>83.0%</td><td>346</td><td>510</td><td>132</td><td>375</td><td>95.6%</td><td>60.1%</td><td>35,284.00</td><td>64.6%</td><td>22,174.00</td><td>634</td><td>11,979</td><td>SG-26-1200</td></tr><tr><td>22-Dec-2026</td><td>10,654</td><td>8,122</td><td>53.5%</td><td>183</td><td>722</td><td>391</td><td>599</td><td>65.0%</td><td>59.9%</td><td>16,246.00</td><td>72.6%</td><td>46,331.00</td><td>816</td><td>7,258</td><td>SG-26-1213</td></tr><tr><td>16-Dec-2026</td><td>589</td><td>7,969</td><td>72.4%</td><td>926</td><td>181</td><td>300</td><td>596</td><td>63.5%</td><td>76.4%</td><td>43,027.00</td><td>66.5%</td><td>12,511.00</td><td>217</td><td>7,840</td><td>SG-26-1226</td></tr><tr><td>03-Dec-2026</td><td>935</td><td>5,440</td><td>65.4%</td><td>233</td><td>303</td><td>494</td><td>812</td><td>86.6%</td><td>76.7%</td><td>39,714.00</td><td>91.9%</td><td>6,430.00</td><td>555</td><td>1,017</td><td>SG-26-1239</td></tr><tr><td>09-Dec-2026</td><td>5,944</td><td>817</td><td>79.2%</td><td>269</td><td>527</td><td>587</td><td>457</td><td>78.9%</td><td>67.0%</td><td>12,851.00</td><td>85.9%</td><td>36,319.00</td><td>790</td><td>9,926</td><td>SG-26-1252</td></tr><tr><td>01-Dec-2026</td><td>10,266</td><td>5,440</td><td>61.5%</td><td>104</td><td>659</td><td>493</td><td>19</td><td>72.7%</td><td>61.0%</td><td>35,634.00</td><td>70.1%</td><td>32,280.00</td><td>851</td><td>7,455</td><td>SG-26-1265</td></tr><tr><td>10-Dec-2026</td><td>4,313</td><td>7,694</td><td>73.0%</td><td>708</td><td>226</td><td>54</td><td>86</td><td>79.4%</td><td>52.2%</td><td>5,543.00</td><td>74.5%</td><td>30,160.00</td><td>596</td><td>645</td><td>SG-26-1278</td></tr><tr><td>17-Dec-2026</td><td>5,473</td><td>8,496</td><td>85.0%</td><td>705</td><td>895</td><td>97</td><td>690</td><td>72.3%</td><td>73.2%</td><td>11,985.00</td><td>82.9%</td><td>21,605.00</td><td>344</td><td>7,043</td><td>SG-26-1291</td></tr><tr><td>08-Dec-2026</td><td>2,911</td><td>5,861</td><td>67.1%</td><td>921</td><td>31</td><td>42</td><td>488</td><td>72.8%</td><td>53.2%</td><td>20,242.00</td><td>91.4%</td><td>18,612.00</td><td>631</td><td>6,787</td><td>SG-26-1304</td></tr><tr><td>10-Dec-2026</td><td>10,066</td><td>10,011</td><td>90.1%</td><td>716</td><td>688</td><td>102</td><td>724</td><td>86.4%</td><td>94.0%</td><td>44,263.00</td><td>61.6%</td><td>34,538.00</td><td>897</td><td>11,390</td><td>SG-26-1317</td></tr><tr><td>16-Dec-2026</td><td>8,978</td><td>11,406</td><td>92.7%</td><td>228</td><td>114</td><td>34</td><td>884</td><td>91.2%</td><td>55.8%</td><td>31,197.00</td><td>86.7%</td><td>35,307.00</td><td>639</td><td>10,753</td><td>SG-26-1330</td></tr><tr><td>17-Dec-2026</td><td>11,346</td><td>9,849</td><td>53.3%</td><td>390</td><td>474</td><td>170</td><td>82</td><td>94.3%</td><td>77.7%</td><td>18,355.00</td><td>65.5%</td><td>32,793.00</td><td>794</td><td>4,029</td><td>SG-26-1343</td></tr></tbody>
</table>
<div class="rep-charts">
<div class="report-chart"><div class="section-title">Month-wise efficiency · average line</div>
<div class="echart" data-kind="trend" style="height:300px"></div>
<script type="application/json">null</script></div>
<div class="report-chart"><div class="section-title">Monthly flow · cutting · sewing · finishing</div>
<div class="echart" data-kind="flow" style="height:300px"></div>
<script type="application/json">null</script></div>
</div>
<div class="signrow">
<div><div class="line"></div>Prepared by (IE)</div>
<div><div class="line"></div>Checked by (PM)</div>
<div><div class="line"></div>Approved by (GM)</div>
</div>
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
