@extends('layouts.app')

@section('title')
@verbatim
Cutting Report · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Cutting Report</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">247</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">54</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">18</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">77,859</b></div></div>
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
<span class="small muted">A4 landscape · ready for input = total cutting − total input</span>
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
<div class="k k-cut"><span>Today Cutting</span><b></b><em> styles</em></div>
<div class="k k-sew"><span>Month to Date</span><b></b><em>since 01</em></div>
<div class="k k-inp"><span>Today Input (sewing)</span><b></b><em>issued to lines</em></div>
<div class="k k-fin"><span>Ready for Input</span><b></b><em> styles waiting</em></div>
<div class="k k-blg"><span>Cut Balance</span><b></b><em>still to cut · today's styles</em></div>
</div>
<div class="sec-title">A · Today's Cutting — </div>
<table class="rep">
<thead><tr>
<th>#</th><th>Buyer</th><th>Style</th><th>Item</th><th>Lot</th><th class="r">Order Qty</th><th class="r">Order Qty 2%</th>
<th class="r">Today Cut</th><th class="r">Total Cut</th><th class="r">Cutting %</th><th class="r">Cut Balance</th>
<th class="r">Total Input</th><th class="r">Ready for Input</th><th>Cut Start</th>
</tr></thead>
<tbody><tr><td>1</td><td>Deltex</td><td>ST-4100</td><td>Main Label</td><td>62</td><td>SG-26-1200</td><td>SG-26-1200</td><td>7,806</td><td>40,135.00</td><td>71.4%</td><td>26,027.00</td><td>19,516.00</td><td>5,262</td><td>10,754</td></tr><tr><td>2</td><td>UCM Sportswear</td><td>ST-4107</td><td>Rib 1x1</td><td>135</td><td>SG-26-1213</td><td>SG-26-1213</td><td>11,144</td><td>25,321.00</td><td>75.4%</td><td>42,952.00</td><td>47,808.00</td><td>11,367</td><td>8,995</td></tr><tr><td>3</td><td>Reliance</td><td>ST-4114</td><td>Main Label</td><td>20</td><td>SG-26-1226</td><td>SG-26-1226</td><td>11,323</td><td>25,011.00</td><td>79.7%</td><td>8,549.00</td><td>42,458.00</td><td>3,767</td><td>11,273</td></tr><tr><td>4</td><td>UCM Sportswear</td><td>ST-4121</td><td>Main Label</td><td>839</td><td>SG-26-1239</td><td>SG-26-1239</td><td>6,242</td><td>3,509.00</td><td>87.0%</td><td>9,690.00</td><td>34,115.00</td><td>4,723</td><td>8,521</td></tr><tr><td>5</td><td>PEPCO</td><td>ST-4128</td><td>Zipper</td><td>515</td><td>SG-26-1252</td><td>SG-26-1252</td><td>11,839</td><td>18,198.00</td><td>75.9%</td><td>9,101.00</td><td>5,374.00</td><td>7,265</td><td>10,245</td></tr><tr><td>6</td><td>Piazza Italia</td><td>ST-4135</td><td>Rib 1x1</td><td>247</td><td>SG-26-1265</td><td>SG-26-1265</td><td>4,226</td><td>33,083.00</td><td>75.3%</td><td>20,403.00</td><td>33,322.00</td><td>6,475</td><td>4,194</td></tr><tr><td>7</td><td>Piazza Italia</td><td>ST-4142</td><td>Sewing Thread</td><td>766</td><td>SG-26-1278</td><td>SG-26-1278</td><td>2,709</td><td>29,654.00</td><td>95.0%</td><td>24,768.00</td><td>14,028.00</td><td>2,283</td><td>8,853</td></tr><tr><td>8</td><td>PEPCO</td><td>ST-4149</td><td>Sewing Thread</td><td>107</td><td>SG-26-1291</td><td>SG-26-1291</td><td>6,531</td><td>37,335.00</td><td>60.1%</td><td>18,791.00</td><td>30,063.00</td><td>7,635</td><td>8,099</td></tr><tr><td>9</td><td>PEPCO</td><td>ST-4156</td><td>Poly Bag</td><td>758</td><td>SG-26-1304</td><td>SG-26-1304</td><td>4,410</td><td>36,771.00</td><td>90.8%</td><td>15,867.00</td><td>16,814.00</td><td>5,965</td><td>2,678</td></tr><tr><td>10</td><td>Deltex</td><td>ST-4163</td><td>Sewing Thread</td><td>336</td><td>SG-26-1317</td><td>SG-26-1317</td><td>4,807</td><td>45,000.00</td><td>62.3%</td><td>7,961.00</td><td>2,807.00</td><td>5,400</td><td>1,243</td></tr><tr><td>11</td><td>Piazza Italia</td><td>ST-4170</td><td>Main Label</td><td>17</td><td>SG-26-1330</td><td>SG-26-1330</td><td>4,405</td><td>34,102.00</td><td>86.4%</td><td>11,569.00</td><td>22,560.00</td><td>11,860</td><td>11,400</td></tr><tr><td>12</td><td>UCM Sportswear</td><td>ST-4177</td><td>Zipper</td><td>770</td><td>SG-26-1343</td><td>SG-26-1343</td><td>1,424</td><td>12,305.00</td><td>87.6%</td><td>14,371.00</td><td>21,654.00</td><td>10,872</td><td>2,046</td></tr></tbody>
</table>
<div class="sec-title amber">B · Ready for Input — cut but not yet given to sewing (as of ) · cut today or running in a line  – </div>
<table class="rep">
<thead><tr>
<th>#</th><th>Buyer</th><th>Style</th><th>Item</th><th class="r">Order Qty 2%</th><th class="r">Total Cut</th>
<th class="r">Total Input</th><th class="r">Ready for Input</th><th class="r">Cut Balance</th>
<th>Last Cut</th><th>Last Input</th><th class="r">Days since cut</th>
</tr></thead>
<tbody>
<tr><td class="c muted" colspan="12">Nothing waiting — every cut piece has been input.</td></tr>
<tr class="tot"><td colspan="4">Total (0 styles)</td><td class="r"></td><td class="r"></td>
<td class="r"></td><td class="r"></td><td class="r"></td><td colspan="3"></td></tr>
</tbody>
</table>
<div class="rep-charts">
<div class="report-chart"><div class="section-title">Ready for input · top 15 styles</div>
<div class="echart" data-color="amber" data-kind="hbar" style="height:320px"></div>
<script type="application/json">null</script></div>
<div class="report-chart"><div class="section-title">Daily cutting · last 30 days</div>
<div class="echart" data-color="blue" data-kind="bars" style="height:320px"></div>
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
