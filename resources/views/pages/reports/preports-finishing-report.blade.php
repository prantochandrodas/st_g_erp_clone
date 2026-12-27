@extends('layouts.app')

@section('title')
@verbatim
Finishing Report · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Finishing Report</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">144</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">67</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">25</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">46,177</b></div></div>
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
<div class="fld"><label>Report date</label><input max="" name="date" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Styles: today + running in line, last</label>
<select name="days"><option>Option A</option><option>Option B</option><option>Option C</option></select></div>
<button class="btn btn-primary" type="submit">Generate</button>
<div class="sep"></div>
<button class="btn" onclick="window.print()" type="button">Print / Save as PDF</button>
<div class="spacer"></div>
<span class="small muted">A4 landscape · finishing backlog (WIP) = total sewing output − total poly</span>
</form>
<div class="report-sheet sec-sheet premium">
<div class="rh sec-h">
<div class="sec-badge"><span></span><b></b></div>
<img alt="" class="rh-logo" src="/assets/images/brand/logo.png"/>
<div class="co">ST G-ERP</div>
<div class="ti"></div>
<div class="dept">Industrial Engineering Department</div>
</div>
<div class="frep-strip kstrip">
<div class="k k-fin"><span>Today Finishing (Poly)</span><b></b><em> styles</em></div>
<div class="k k-cut"><span>Month to Date</span><b></b><em>since 01</em></div>
<div class="k k-sew"><span>Today Sewing Output</span><b></b><em>coming to finishing</em></div>
<div class="k k-blg"><span>Finishing Backlog</span><b></b><em> styles · sewn, not finished</em></div>
<div class="k k-inp"><span>Ship Balance</span><b></b><em>today's styles · qty 2% − poly</em></div>
</div>
<div class="sec-title rose">A · Today's Finishing — </div>
<table class="rep">
<thead><tr>
<th>#</th><th>Buyer</th><th>Style</th><th>Item</th><th class="r">Order Qty 2%</th><th class="r">Today Poly</th>
<th class="r">Total Sewn</th><th class="r">Total Poly</th><th class="r">Finishing %</th>
<th class="r">Finishing Backlog</th><th class="r">Ship Balance</th>
</tr></thead>
<tbody><tr><td>1</td><td>Deltex</td><td>ST-4100</td><td>Main Label</td><td>SG-26-1200</td><td>SG-26-1200</td><td>21,776.00</td><td>SG-26-1200</td><td>76.1%</td><td>6,638</td><td>47,289.00</td></tr><tr><td>2</td><td>Reliance</td><td>ST-4107</td><td>Poly Bag</td><td>SG-26-1213</td><td>SG-26-1213</td><td>8,918.00</td><td>SG-26-1213</td><td>55.3%</td><td>1,935</td><td>8,878.00</td></tr><tr><td>3</td><td>Piazza Italia</td><td>ST-4114</td><td>Zipper</td><td>SG-26-1226</td><td>SG-26-1226</td><td>12,646.00</td><td>SG-26-1226</td><td>74.5%</td><td>7,854</td><td>42,606.00</td></tr><tr><td>4</td><td>Reliance</td><td>ST-4121</td><td>Zipper</td><td>SG-26-1239</td><td>SG-26-1239</td><td>47,838.00</td><td>SG-26-1239</td><td>70.6%</td><td>10,839</td><td>14,557.00</td></tr><tr><td>5</td><td>Piazza Italia</td><td>ST-4128</td><td>Sewing Thread</td><td>SG-26-1252</td><td>SG-26-1252</td><td>23,427.00</td><td>SG-26-1252</td><td>90.1%</td><td>11,572</td><td>2,168.00</td></tr><tr><td>6</td><td>Fashion Linq</td><td>ST-4135</td><td>Rib 1x1</td><td>SG-26-1265</td><td>SG-26-1265</td><td>26,520.00</td><td>SG-26-1265</td><td>63.7%</td><td>2,112</td><td>3,371.00</td></tr><tr><td>7</td><td>UCM Sportswear</td><td>ST-4142</td><td>Rib 1x1</td><td>SG-26-1278</td><td>SG-26-1278</td><td>22,193.00</td><td>SG-26-1278</td><td>89.1%</td><td>3,084</td><td>2,178.00</td></tr><tr><td>8</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>Single Jersey 160 GSM</td><td>SG-26-1291</td><td>SG-26-1291</td><td>14,307.00</td><td>SG-26-1291</td><td>95.6%</td><td>2,840</td><td>40,307.00</td></tr><tr><td>9</td><td>Fashion Linq</td><td>ST-4156</td><td>Rib 1x1</td><td>SG-26-1304</td><td>SG-26-1304</td><td>45,604.00</td><td>SG-26-1304</td><td>89.1%</td><td>5,187</td><td>45,234.00</td></tr><tr><td>10</td><td>Deltex</td><td>ST-4163</td><td>Sewing Thread</td><td>SG-26-1317</td><td>SG-26-1317</td><td>34,820.00</td><td>SG-26-1317</td><td>87.5%</td><td>1,120</td><td>37,639.00</td></tr><tr><td>11</td><td>Piazza Italia</td><td>ST-4170</td><td>Single Jersey 160 GSM</td><td>SG-26-1330</td><td>SG-26-1330</td><td>25,973.00</td><td>SG-26-1330</td><td>56.0%</td><td>10,847</td><td>6,509.00</td></tr><tr><td>12</td><td>UCM Sportswear</td><td>ST-4177</td><td>Poly Bag</td><td>SG-26-1343</td><td>SG-26-1343</td><td>20,824.00</td><td>SG-26-1343</td><td>58.8%</td><td>6,420</td><td>23,273.00</td></tr></tbody>
</table>
<div class="sec-title red">B · Finishing Backlog / WIP — sewn but not yet finished (as of ) · finished today or running in a line  – </div>
<table class="rep">
<thead><tr>
<th>#</th><th>Buyer</th><th>Style</th><th>Item</th><th class="r">Order Qty 2%</th><th class="r">Total Sewn</th>
<th class="r">Total Poly</th><th class="r">Finishing Backlog</th><th class="r">Ship Balance</th><th>Last Sewing</th><th>Last Finishing</th>
</tr></thead>
<tbody><tr><td>1</td><td>Piazza Italia</td><td>ST-4100</td><td>Poly Bag</td><td>SG-26-1200</td><td>31,935.00</td><td>SG-26-1200</td><td>1,713</td><td>37,092.00</td><td>7,399</td><td>7,783</td></tr><tr><td>2</td><td>Pearltex</td><td>ST-4107</td><td>Main Label</td><td>SG-26-1213</td><td>21,199.00</td><td>SG-26-1213</td><td>7,307</td><td>6,075.00</td><td>6,503</td><td>4,148</td></tr><tr><td>3</td><td>Pull&amp;Bear</td><td>ST-4114</td><td>Main Label</td><td>SG-26-1226</td><td>6,925.00</td><td>SG-26-1226</td><td>9,661</td><td>25,925.00</td><td>5,394</td><td>8,871</td></tr><tr><td>4</td><td>PEPCO</td><td>ST-4121</td><td>Zipper</td><td>SG-26-1239</td><td>32,801.00</td><td>SG-26-1239</td><td>2,395</td><td>22,818.00</td><td>7,481</td><td>9,317</td></tr><tr><td>5</td><td>Piazza Italia</td><td>ST-4128</td><td>Zipper</td><td>SG-26-1252</td><td>21,674.00</td><td>SG-26-1252</td><td>9,139</td><td>38,636.00</td><td>1,043</td><td>1,293</td></tr><tr><td>6</td><td>Deltex</td><td>ST-4135</td><td>Poly Bag</td><td>SG-26-1265</td><td>22,270.00</td><td>SG-26-1265</td><td>4,018</td><td>9,517.00</td><td>10,021</td><td>3,379</td></tr><tr><td>7</td><td>PEPCO</td><td>ST-4142</td><td>Rib 1x1</td><td>SG-26-1278</td><td>15,796.00</td><td>SG-26-1278</td><td>3,678</td><td>46,411.00</td><td>9,551</td><td>5,718</td></tr><tr><td>8</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>Single Jersey 160 GSM</td><td>SG-26-1291</td><td>23,197.00</td><td>SG-26-1291</td><td>3,143</td><td>9,029.00</td><td>4,881</td><td>1,453</td></tr><tr><td>9</td><td>Pearltex</td><td>ST-4156</td><td>Zipper</td><td>SG-26-1304</td><td>47,384.00</td><td>SG-26-1304</td><td>8,679</td><td>5,238.00</td><td>7,492</td><td>8,617</td></tr><tr><td>10</td><td>Piazza Italia</td><td>ST-4163</td><td>Zipper</td><td>SG-26-1317</td><td>5,416.00</td><td>SG-26-1317</td><td>778</td><td>44,236.00</td><td>1,266</td><td>11,260</td></tr><tr><td>11</td><td>UCM Sportswear</td><td>ST-4170</td><td>Main Label</td><td>SG-26-1330</td><td>42,763.00</td><td>SG-26-1330</td><td>3,032</td><td>14,682.00</td><td>4,524</td><td>8,066</td></tr><tr><td>12</td><td>PEPCO</td><td>ST-4177</td><td>Zipper</td><td>SG-26-1343</td><td>42,432.00</td><td>SG-26-1343</td><td>3,428</td><td>39,007.00</td><td>6,991</td><td>6,211</td></tr></tbody>
</table>
<div class="rep-charts">
<div class="report-chart"><div class="section-title">Finishing backlog · top 15 styles</div>
<div class="echart" data-color="rose" data-kind="hbar" style="height:320px"></div>
<script type="application/json">null</script></div>
<div class="report-chart"><div class="section-title">Sewing output vs finishing · last 30 days</div>
<div class="echart" data-kind="sewpoly" style="height:320px"></div>
<script type="application/json">null</script></div>
</div>
<div class="signrow">
<div><div class="line"></div>Prepared by</div>
<div><div class="line"></div>Checked by (PM)</div>
<div><div class="line"></div>Approved by (GM)</div>
</div>
<div class="sec-foot">Printed  · ST G-ERP</div>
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
