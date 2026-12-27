@extends('layouts.app')

@section('title')
@verbatim
Order Sheet · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Order Sheet</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">375</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">77</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">34</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">52,849</b></div></div>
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
<div class="fld"><label>Buyer</label>
<select name="buyer" onchange="this.form.submit()">
<option value="">All buyers</option>
<option>PEPCO</option><option>Fashion Linq</option><option>Deltex</option><option>UCM Sportswear</option><option>Pearltex</option><option>Piazza Italia</option><option>Reliance</option><option>Pull&amp;Bear</option></select>
</div>
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld"><label>Status</label>
<select name="status" onchange="this.form.submit()">
<option value="all">All</option>
<option value="running">Running</option>
<option value="closed">Closed</option>
</select>
</div>
<div class="fld"><label>Search</label><input name="q" placeholder="Style, buyer, color, merchandiser…" type="search" value=""/></div>
<button class="btn" type="submit">Search</button>
<div class="spacer"></div>
</form>
<div class="toolbar no-print os-tools">
<a class="btn btn-sm" href="#">⤓ Export Excel</a>
<a class="btn btn-sm" href="#">Download template</a>
<span class="spacer"></span>
<span class="small muted">Import adds <b>only new orders</b> — styles already in the sheet are left as they are. Columns: Buyer · Style No · Color · Item · Merchandiser · Season · PO · Order Qty · Extra % · CM/Pcs · FOB/Pcs · Sewing SMV · Finishing SMV · Ship Date · Status</span>
</div>
<div class="card"><div class="tablewrap os-scroll">
<table class="grid compact os-table" data-filterable="">
<thead><tr>
<th style="width:44px">#</th><th>Buyer</th><th>Style No</th><th>Color</th><th>Item</th><th>Process Flow</th><th>Merchandiser</th>
<th>Season</th><th>PO</th>
<th class="r" data-sum="sum">Order Qty</th><th class="r">Extra %</th><th class="r" data-nokpi="" data-sum="sum">Qty + %</th>
<th class="r">CM $</th><th class="r" data-sum="sum">CM Value $</th><th class="r">FOB $</th><th class="r" data-sum="sum">FOB Value $</th>
<th class="r">SMV</th><th>Ship Date</th>
<th class="r" data-nokpi="" data-sum="sum">Cut</th><th class="r" data-sum="sum">Sewn</th><th class="r" data-nokpi="" data-sum="sum">Poly</th>
<th class="r" data-sum="sum">Ship Qty</th><th class="r" data-nokpi="" data-sum="sum">Ship Bal.</th>
<th class="r" data-sum="sum">Balance</th><th style="width:110px">Progress</th><th>Status</th><th style="width:54px"></th>
</tr></thead>
<tbody><tr><td>1</td><td>Fashion Linq</td><td>ST-4100</td><td>Navy</td><td>Poly Bag</td><td>275</td><td>Nasrin Akter</td><td>234</td><td>SG-26-1200</td><td>SG-26-1200</td><td>55.5%</td><td>77.8%</td><td>41,465.00</td><td>5,968.00</td><td>29,403.00</td><td>30,292.00</td><td>287</td><td>12-Dec-2026</td><td>5,461</td><td>4,307</td><td>SG-26-1200</td><td>11,648</td><td>6,752</td><td>27,410.00</td><td>740</td><td>Pending</td><td></td></tr><tr><td>2</td><td>Pearltex</td><td>ST-4107</td><td>White</td><td>Main Label</td><td>18</td><td>Sumaiya Islam</td><td>949</td><td>SG-26-1213</td><td>SG-26-1213</td><td>76.8%</td><td>85.3%</td><td>20,381.00</td><td>7,698.00</td><td>10,709.00</td><td>13,601.00</td><td>25</td><td>13-Dec-2026</td><td>8,505</td><td>10,180</td><td>SG-26-1213</td><td>9,827</td><td>2,884</td><td>25,868.00</td><td>870</td><td>Pending</td><td></td></tr><tr><td>3</td><td>Pearltex</td><td>ST-4114</td><td>Black</td><td>Poly Bag</td><td>815</td><td>Jahid Hasan</td><td>186</td><td>SG-26-1226</td><td>SG-26-1226</td><td>81.4%</td><td>81.7%</td><td>42,517.00</td><td>40,619.00</td><td>26,002.00</td><td>22,308.00</td><td>316</td><td>04-Dec-2026</td><td>5,981</td><td>746</td><td>SG-26-1226</td><td>4,710</td><td>11,212</td><td>20,467.00</td><td>907</td><td>Pending</td><td></td></tr><tr><td>4</td><td>PEPCO</td><td>ST-4121</td><td>Black</td><td>Main Label</td><td>813</td><td>Rahim Uddin</td><td>199</td><td>SG-26-1239</td><td>SG-26-1239</td><td>93.1%</td><td>78.0%</td><td>45,440.00</td><td>19,470.00</td><td>20,066.00</td><td>45,912.00</td><td>421</td><td>22-Dec-2026</td><td>8,172</td><td>6,993</td><td>SG-26-1239</td><td>9,777</td><td>11,732</td><td>36,631.00</td><td>904</td><td>Pending</td><td></td></tr><tr><td>5</td><td>Pearltex</td><td>ST-4128</td><td>Navy</td><td>Main Label</td><td>130</td><td>Karim Hossain</td><td>130</td><td>SG-26-1252</td><td>SG-26-1252</td><td>75.9%</td><td>61.5%</td><td>21,288.00</td><td>20,503.00</td><td>2,739.00</td><td>21,440.00</td><td>771</td><td>06-Dec-2026</td><td>2,123</td><td>10,459</td><td>SG-26-1252</td><td>6,276</td><td>3,746</td><td>5,493.00</td><td>545</td><td>Approved</td><td></td></tr><tr><td>6</td><td>Pearltex</td><td>ST-4135</td><td>Black</td><td>Sewing Thread</td><td>355</td><td>Karim Hossain</td><td>889</td><td>SG-26-1265</td><td>SG-26-1265</td><td>92.3%</td><td>91.4%</td><td>39,400.00</td><td>33,174.00</td><td>40,112.00</td><td>25,594.00</td><td>180</td><td>11-Dec-2026</td><td>5,190</td><td>1,277</td><td>SG-26-1265</td><td>1,977</td><td>7,949</td><td>3,184.00</td><td>900</td><td>Approved</td><td></td></tr><tr><td>7</td><td>Pull&amp;Bear</td><td>ST-4142</td><td>Navy</td><td>Rib 1x1</td><td>188</td><td>Rahim Uddin</td><td>844</td><td>SG-26-1278</td><td>SG-26-1278</td><td>61.1%</td><td>55.7%</td><td>17,482.00</td><td>47,900.00</td><td>37,128.00</td><td>4,512.00</td><td>318</td><td>07-Dec-2026</td><td>3,425</td><td>3,735</td><td>SG-26-1278</td><td>1,795</td><td>2,910</td><td>32,551.00</td><td>80</td><td>Pending</td><td></td></tr><tr><td>8</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>Navy</td><td>Main Label</td><td>456</td><td>Jahid Hasan</td><td>163</td><td>SG-26-1291</td><td>SG-26-1291</td><td>66.8%</td><td>59.3%</td><td>26,205.00</td><td>36,753.00</td><td>20,569.00</td><td>39,300.00</td><td>13</td><td>10-Dec-2026</td><td>6,312</td><td>1,680</td><td>SG-26-1291</td><td>8,025</td><td>9,554</td><td>9,876.00</td><td>179</td><td>Running</td><td></td></tr><tr><td>9</td><td>Pull&amp;Bear</td><td>ST-4156</td><td>Red</td><td>Poly Bag</td><td>216</td><td>Nasrin Akter</td><td>101</td><td>SG-26-1304</td><td>SG-26-1304</td><td>84.4%</td><td>56.3%</td><td>47,475.00</td><td>14,387.00</td><td>3,543.00</td><td>44,137.00</td><td>369</td><td>20-Dec-2026</td><td>3,236</td><td>9,047</td><td>SG-26-1304</td><td>3,729</td><td>2,265</td><td>34,022.00</td><td>872</td><td>Pending</td><td></td></tr><tr><td>10</td><td>Piazza Italia</td><td>ST-4163</td><td>Red</td><td>Single Jersey 160 GSM</td><td>670</td><td>Rahim Uddin</td><td>600</td><td>SG-26-1317</td><td>SG-26-1317</td><td>70.8%</td><td>60.9%</td><td>12,115.00</td><td>7,774.00</td><td>39,781.00</td><td>31,985.00</td><td>358</td><td>18-Dec-2026</td><td>3,730</td><td>11,956</td><td>SG-26-1317</td><td>5,958</td><td>3,650</td><td>12,818.00</td><td>523</td><td>Pending</td><td></td></tr><tr><td>11</td><td>Fashion Linq</td><td>ST-4170</td><td>Black</td><td>Rib 1x1</td><td>124</td><td>Rahim Uddin</td><td>256</td><td>SG-26-1330</td><td>SG-26-1330</td><td>67.9%</td><td>70.3%</td><td>44,294.00</td><td>13,938.00</td><td>29,350.00</td><td>10,740.00</td><td>602</td><td>09-Dec-2026</td><td>7,231</td><td>6,772</td><td>SG-26-1330</td><td>4,841</td><td>4,554</td><td>1,535.00</td><td>406</td><td>Running</td><td></td></tr><tr><td>12</td><td>Pearltex</td><td>ST-4177</td><td>Black</td><td>Zipper</td><td>11</td><td>Sumaiya Islam</td><td>770</td><td>SG-26-1343</td><td>SG-26-1343</td><td>60.3%</td><td>62.7%</td><td>39,709.00</td><td>45,545.00</td><td>27,681.00</td><td>26,212.00</td><td>557</td><td>06-Dec-2026</td><td>8,570</td><td>7,175</td><td>SG-26-1343</td><td>5,315</td><td>7,346</td><td>3,896.00</td><td>450</td><td>Completed</td><td></td></tr></tbody>
</table>
</div></div>
<script id="osLists" type="application/json">{"buyers": [], "buyer_names": [], "items": [], "item_names": [], "merch": [], "merch_names": [], "can_edit": null, "default_extra_pct": null, "processes": null}</script>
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
