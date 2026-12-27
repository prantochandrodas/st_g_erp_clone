@extends('layouts.app')

@section('title')
@verbatim
Sewing · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Sewing</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">527</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">72</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">39</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">33,135</b></div></div>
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
<a class="btn" href="/Data-Entry/production-sewing">Copy Previous Day</a>
<button class="btn" data-clear-copy="sewing" title="One click: the values copied from the previous day in today's entry column become 0 — the rows stay (nothing is deleted)" type="button">Today → 0</button>
<div class="sep"></div>
<span class="small muted">CPM <b>0.0000</b> · regular hours <b></b></span>
<div class="spacer"></div>
<span class="small muted">Today: <b data-total="today"></b> pcs
    · Cumulative: <b data-total="cum">—</b></span>
</form>
<form action="#" data-grid="sewing" method="post">
<input name="factory" type="hidden" value=""/><input name="floor" type="hidden" value=""/>
<input name="payload" type="hidden"/>
<div class="toolbar no-print">
<span class="small bad">Read-only for your role.</span>
<div class="spacer"></div>
<span class="small muted">Tab between cells · paste a block straight from Excel · Enter moves down</span>
</div>
<div class="card"><div class="tablewrap">
<table class="grid hourly-off" data-filterable="" data-grid="sewing" data-stage="sewing">
<thead>
<tr>
<th style="width:34px">#</th>
<th class="w80">Line</th>
<th class="w110">Buyer</th>
<th class="w150">Style</th>
<th class="w90">Item</th>
<th class="w60 r">SMV</th>
<th class="w60 r">CM $</th>
<th class="w50 r" data-sum="sum">OP</th>
<th class="w50 r" data-sum="sum">HP</th>
<th class="w50 r" data-sum="sum">MP</th>
<th class="w60 r" data-sum="sum">Tgt/hr</th>
<th class="w60 r" data-key="out" data-sum="sum">Day Out</th>
<th class="w66 r" data-key="avail" data-sum="sum">Avail Min</th>
<th class="w52 r" data-dec="2" data-sum="wavg" data-w="avail">WH</th>
<th class="w66 r" data-key="tgt" data-sum="sum">Day Tgt</th>
<th class="w60 r" data-den="tgt" data-num="out" data-pct="" data-sum="ratio">Achieve</th>
<th class="w56 r" data-pct="" data-sum="wavg" data-w="avail">Eff %</th>
<th class="w66 r" data-dec="2" data-sum="sum">CM Value</th>
<th class="w64 r" data-dec="2" data-sum="sum">P / L</th>
<th style="min-width:172px">Next Style</th>
<th class="w140">Root Cause</th>
<th style="width:36px"></th>
</tr>
</thead>
<tbody><tr><td>1</td><td>2F-9</td><td>UCM Sportswear</td><td>ST-4100</td><td>Rib 1x1</td><td>656</td><td>15,291.00</td><td>751</td><td>553</td><td>584</td><td>368</td><td>376</td><td>520</td><td>533</td><td>13</td><td>81.4%</td><td>71.2%</td><td>33,414.00</td><td>777</td><td>ST-4100</td><td>461</td><td></td></tr><tr><td>2</td><td>2F-7</td><td>Reliance</td><td>ST-4107</td><td>Rib 1x1</td><td>159</td><td>33,257.00</td><td>187</td><td>792</td><td>313</td><td>415</td><td>585</td><td>914</td><td>70</td><td>778</td><td>65.7%</td><td>58.5%</td><td>36,285.00</td><td>862</td><td>ST-4107</td><td>215</td><td></td></tr><tr><td>3</td><td>2F-12</td><td>Reliance</td><td>ST-4114</td><td>Single Jersey 160 GSM</td><td>533</td><td>24,584.00</td><td>582</td><td>774</td><td>220</td><td>863</td><td>86</td><td>411</td><td>456</td><td>664</td><td>90.7%</td><td>76.8%</td><td>22,843.00</td><td>300</td><td>ST-4114</td><td>207</td><td></td></tr><tr><td>4</td><td>2F-3</td><td>PEPCO</td><td>ST-4121</td><td>Main Label</td><td>840</td><td>5,126.00</td><td>930</td><td>674</td><td>26</td><td>244</td><td>442</td><td>201</td><td>50</td><td>640</td><td>62.3%</td><td>83.2%</td><td>24,358.00</td><td>161</td><td>ST-4121</td><td>818</td><td></td></tr><tr><td>5</td><td>1F-12</td><td>Fashion Linq</td><td>ST-4128</td><td>Zipper</td><td>913</td><td>44,323.00</td><td>642</td><td>662</td><td>13</td><td>277</td><td>360</td><td>572</td><td>624</td><td>670</td><td>62.7%</td><td>57.8%</td><td>34,563.00</td><td>342</td><td>ST-4128</td><td>126</td><td></td></tr><tr><td>6</td><td>1F-5</td><td>Deltex</td><td>ST-4135</td><td>Zipper</td><td>237</td><td>26,455.00</td><td>242</td><td>340</td><td>42</td><td>674</td><td>720</td><td>634</td><td>865</td><td>193</td><td>56.9%</td><td>59.8%</td><td>32,291.00</td><td>518</td><td>ST-4135</td><td>295</td><td></td></tr><tr><td>7</td><td>2F-14</td><td>UCM Sportswear</td><td>ST-4142</td><td>Rib 1x1</td><td>777</td><td>10,443.00</td><td>54</td><td>53</td><td>448</td><td>924</td><td>147</td><td>39</td><td>142</td><td>107</td><td>91.6%</td><td>92.8%</td><td>10,952.00</td><td>362</td><td>ST-4142</td><td>534</td><td></td></tr><tr><td>8</td><td>2F-15</td><td>PEPCO</td><td>ST-4149</td><td>Sewing Thread</td><td>438</td><td>4,900.00</td><td>878</td><td>64</td><td>678</td><td>162</td><td>738</td><td>501</td><td>394</td><td>369</td><td>72.0%</td><td>67.6%</td><td>43,533.00</td><td>819</td><td>ST-4149</td><td>610</td><td></td></tr><tr><td>9</td><td>2F-10</td><td>Reliance</td><td>ST-4156</td><td>Main Label</td><td>579</td><td>6,155.00</td><td>522</td><td>287</td><td>592</td><td>273</td><td>338</td><td>844</td><td>316</td><td>542</td><td>56.1%</td><td>63.5%</td><td>28,395.00</td><td>520</td><td>ST-4156</td><td>263</td><td></td></tr><tr><td>10</td><td>2F-2</td><td>Piazza Italia</td><td>ST-4163</td><td>Poly Bag</td><td>192</td><td>46,420.00</td><td>725</td><td>196</td><td>522</td><td>917</td><td>525</td><td>429</td><td>427</td><td>438</td><td>67.0%</td><td>72.7%</td><td>9,677.00</td><td>185</td><td>ST-4163</td><td>131</td><td></td></tr><tr><td>11</td><td>2F-8</td><td>Deltex</td><td>ST-4170</td><td>Zipper</td><td>175</td><td>2,233.00</td><td>263</td><td>455</td><td>852</td><td>141</td><td>523</td><td>213</td><td>403</td><td>384</td><td>67.8%</td><td>63.5%</td><td>42,785.00</td><td>296</td><td>ST-4170</td><td>812</td><td></td></tr><tr><td>12</td><td>2F-6</td><td>Pearltex</td><td>ST-4177</td><td>Single Jersey 160 GSM</td><td>376</td><td>30,014.00</td><td>328</td><td>729</td><td>305</td><td>836</td><td>329</td><td>25</td><td>27</td><td>625</td><td>74.6%</td><td>68.7%</td><td>30,371.00</td><td>100</td><td>ST-4177</td><td>849</td><td></td></tr></tbody>
</table>
</div></div>
</form>
<template data-row-for="sewing">
<tr>
<td class="rowno c muted"></td>
<td><select data-field="line_id" data-role="line"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select data-role="buyer"><option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><select class="wide" data-field="order_id" data-role="style">
<option value="">— select style —</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></td>
<td><input data-role="item" readonly=""/></td>
<td><input class="num" data-field="smv" data-role="smv" readonly="" style="background:#f8fafc;color:#475569;cursor:not-allowed" tabindex="-1" title="SMV comes from the Order Sheet - change it there"/></td>
<td><input class="num" data-field="cm" data-role="cm" readonly="" style="background:#f8fafc;color:#475569;cursor:not-allowed" tabindex="-1" title="CM comes from the Order Sheet - change it there"/></td>
<td><input class="num" data-field="operator" data-role="operator"/></td>
<td><input class="num" data-field="helper" data-role="helper"/></td>
<td class="calc r" data-calc="mp">0</td>
<td><input class="num" data-field="target_per_hr" data-role="target_per_hr"/></td>
<td class="hcol"><input class="num" data-field="h1" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h2" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h3" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h4" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h5" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h6" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h7" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h8" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h9" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h10" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h11" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h12" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h13" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h14" data-role="hour"/></td><td class="hcol"><input class="num" data-field="h15" data-role="hour"/></td>
<td><input class="num calc" data-field="day_output" data-role="qty"/></td>
<td class="calc r" data-calc="avail">0</td>
<td class="calc r" data-calc="wh">0.00</td>
<td class="calc r" data-calc="target">0</td>
<td class="calc r" data-calc="ach">0%</td>
<td class="calc r" data-calc="eff">0%</td>
<td class="calc r" data-calc="cmv">$0.00</td>
<td class="calc r" data-calc="pl">$0.00</td>
<td><input data-field="next_style" style="min-width:160px"/></td>
<td><input data-field="remarks"/></td>
<td class="c"><button class="btn btn-sm btn-ghost" data-del-row="" type="button">✕</button></td>
</tr>
</template>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script>document.body.dataset.cpm = ""; document.body.dataset.hours = "";</script>
<script id="order-meta" type="application/json"></script>
<script id="balance-data" type="application/json"></script>
<div class="bal" hidden="" id="bal">
<div class="bal-h">
<b data-bal-title="">Balance</b>
<button aria-label="Close" class="bal-x" data-bal-close="" type="button">×</button>
</div>
<div class="bal-b" data-bal-body=""></div>
</div>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
