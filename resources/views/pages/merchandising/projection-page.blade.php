@extends('layouts.app')

@section('title')
@verbatim
Order Projection · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Order Projection</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">473</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">59</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">7</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">74,273</b></div></div>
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
<style>
  .pj-wrap{display:block}
  .pj-wrap > *{min-width:0}
  .pj-tw{overflow:auto;max-height:calc(100vh - 300px);border-radius:0 0 8px 8px}
  .pj-tw table.grid{width:auto;min-width:100%}
  .pj-tw .btn.sm{height:28px;padding:0 9px;font-size:12px}
  .card-h h3{white-space:nowrap}
  .pj-form{max-width:none}
  .pj-f{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
  @media(max-width:1200px){.pj-f{grid-template-columns:repeat(3,minmax(0,1fr))}}
  @media(max-width:820px){.pj-f{grid-template-columns:repeat(2,minmax(0,1fr))}}
  .pj-f label{display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600;color:#334155}
  .pj-f .lb{display:block;white-space:nowrap}
  .pj-f .lb em{font-style:normal;color:#dc2626;margin-left:2px}
  .pj-f .span2{grid-column:span 2}
  .pj-f .span4{grid-column:span 4}
  .pj-f input,.pj-f select{height:36px;border:1px solid #cfd8e6;border-radius:8px;padding:0 9px;background:#fff;font:inherit;color:inherit}
  .pj-f input:focus,.pj-f select:focus{outline:2px solid #e2eafc;border-color:#2563eb}
  .pj-kpi{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:12px}
  .pj-kpi div{border:1px solid #dbe3f0;border-radius:10px;padding:8px 10px;background:#fff}
  .pj-kpi b{display:block;font-size:18px;line-height:1.2}
  .pj-kpi span{font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#64748b}
  .pj-st{display:inline-block;padding:2px 9px;border-radius:999px;font-size:11.5px;font-weight:700}
  .pj-st.Open{background:#fff7e6;color:#92400e;border:1px solid #f6d9a8}
  .pj-st.Confirmed{background:#e8f8ee;color:#166534;border:1px solid #bfe8cd}
  .pj-st.Cancelled{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0}
  .pj-a{display:flex;gap:6px;flex-wrap:nowrap;justify-content:center}
  .pj-tw td:last-child,.pj-tw th:last-child{min-width:200px}
  .pj-pick{display:flex;gap:6px;align-items:center}
  .pj-pick select{flex:1 1 auto;min-width:0}
  .pj-plus{width:36px;height:36px;border-radius:8px;border:1px solid #bfe8cd;background:#e8f8ee;color:#166534;
    font-weight:800;font-size:17px;cursor:pointer;line-height:1}
  .pj-plus:hover{background:#d7f3e1}
  .pj-ov{position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:6000;display:flex;align-items:center;justify-content:center;padding:18px}
  .pj-md{background:#fff;border-radius:14px;width:430px;max-width:100%;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,.32)}
  .pj-md-h{padding:14px 18px;border-bottom:1px solid #e9eef6;display:flex;flex-direction:column;gap:2px}
  .pj-md-h b{font-size:15px}.pj-md-h span{font-size:12px;color:#64748b}
  .pj-md-f{padding:14px 18px;display:flex;flex-direction:column;gap:10px}
  .pj-md-f label{display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600;color:#334155}
  .pj-md-f input{height:36px;border:1px solid #cfd8e6;border-radius:8px;padding:0 9px;font:inherit}
  .pj-md-a{padding:12px 18px;border-top:1px solid #e9eef6;display:flex;justify-content:flex-end;gap:8px;background:#f8fafc}
</style>
<div class="pj-kpi">
<div><span>Open</span><b></b></div>
<div><span>Confirmed</span><b></b></div>
<div><span>Cancelled</span><b></b></div>
<div><span>Open Qty</span><b></b></div>
</div>
<div class="pj-wrap">
<!-- ------------------------------------------------ new / edit projection -->
<div class="card" style="margin-bottom:14px">
<div class="card-h"><h3 id="pjTitle">New projection</h3>
<span class="hint">Confirm করলে order তৈরি হয়ে Order Entry খুলে যাবে</span></div>
<div class="card-b">
<div class="pj-f">
<label><span class="lb">Buyer <em>*</em></span>
<span class="pj-pick"><select id="f_buyer"><option value="">Select buyer</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
<button class="pj-plus" id="btnBuyer" title="Add a new buyer" type="button">+</button></span></label>
<label><span class="lb">Style No <em>*</em></span><input id="f_style" placeholder="e.g. 32112_AN-BE-LADIES"/></label>
<label>Style Name<input id="f_style_name" placeholder="e.g. Ladies Shorts"/></label>
<label>Item<select id="f_item"><option value="">—</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></label>
<label>Order No (Non-PO)<input id="f_order_no" placeholder="optional"/></label>
<label>Season<input id="f_season" placeholder="SS27"/></label>
<label>Quantity (pcs)<input id="f_qty" inputmode="numeric" placeholder="0"/></label>
<label>FOB / Pcs (USD)<input id="f_fob" inputmode="decimal" placeholder="0.00"/></label>
<label>CM / Pcs (USD)<input id="f_cm" inputmode="decimal" placeholder="0.00"/></label>
<label>SMV<input id="f_smv" inputmode="decimal" placeholder="0.00"/></label>
<label>Beneficiary Company<select id="f_company"><option value="">—</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select></label>
<label>Order Date<input id="f_date" type="date" value="2026-12-22"/></label>
<label>Ship From<input id="f_ship1" type="date" value="2026-12-22"/></label>
<label>Ship To<input id="f_ship2" type="date" value="2026-12-22"/></label>
<label class="span4">Remarks<input id="f_remarks" placeholder="anything to remember"/></label>
</div>
<div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
<span class="muted">Read-only for your role.</span>
</div>
<div class="muted small" style="margin-top:10px">Projection থেকে order হলে Job No ওই Order Entry-তেই দেওয়া হবে
        (company সহ প্রথম Save-এ) — এখানে আলাদা করে কিছু টাইপ করতে হবে না।</div>
</div>
</div>
<!-- ------------------------------------------------ the list -->
<div class="card">
<div class="card-h"><h3>Projections</h3><span class="hint">0 row(s)</span></div>
<div class="card-b">
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<input name="q" placeholder="Style, buyer, order no or season" style="min-width:240px" value=""/>
<select name="status"><option value="">All statuses</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
<button class="btn" type="submit">Show</button>
</form>
</div>
<div class="card-b flush"><div class="pj-tw">
<table class="grid">
<thead><tr><th>#</th><th>Buyer</th><th>Style</th><th>Season</th>
<th class="num">Qty</th><th class="num">FOB</th><th class="num">CM</th><th>Ship</th>
<th>Status</th><th class="c">Order / Action</th></tr></thead>
<tbody><tr><td>1</td><td>Fashion Linq</td><td>ST-4100</td><td>914</td><td>2,954</td><td>32,236.00</td><td>46,733.00</td><td>7,519</td><td>Running</td><td>SG-26-1200</td></tr><tr><td>2</td><td>PEPCO</td><td>ST-4107</td><td>237</td><td>5,574</td><td>19,761.00</td><td>21,344.00</td><td>3,764</td><td>Completed</td><td>SG-26-1213</td></tr><tr><td>3</td><td>Pull&amp;Bear</td><td>ST-4114</td><td>721</td><td>8,337</td><td>38,297.00</td><td>33,162.00</td><td>6,079</td><td>Pending</td><td>SG-26-1226</td></tr><tr><td>4</td><td>Deltex</td><td>ST-4121</td><td>824</td><td>2,736</td><td>22,527.00</td><td>4,571.00</td><td>7,040</td><td>Completed</td><td>SG-26-1239</td></tr><tr><td>5</td><td>Piazza Italia</td><td>ST-4128</td><td>755</td><td>4,932</td><td>1,711.00</td><td>28,927.00</td><td>6,920</td><td>Running</td><td>SG-26-1252</td></tr><tr><td>6</td><td>Piazza Italia</td><td>ST-4135</td><td>545</td><td>10,930</td><td>12,608.00</td><td>44,414.00</td><td>11,992</td><td>Pending</td><td>SG-26-1265</td></tr><tr><td>7</td><td>Pull&amp;Bear</td><td>ST-4142</td><td>792</td><td>9,563</td><td>47,703.00</td><td>38,042.00</td><td>7,272</td><td>Completed</td><td>SG-26-1278</td></tr><tr><td>8</td><td>UCM Sportswear</td><td>ST-4149</td><td>384</td><td>3,901</td><td>21,711.00</td><td>34,807.00</td><td>4,000</td><td>Pending</td><td>SG-26-1291</td></tr><tr><td>9</td><td>Fashion Linq</td><td>ST-4156</td><td>778</td><td>8,659</td><td>35,778.00</td><td>41,549.00</td><td>11,806</td><td>Completed</td><td>SG-26-1304</td></tr><tr><td>10</td><td>Piazza Italia</td><td>ST-4163</td><td>839</td><td>5,576</td><td>44,374.00</td><td>22,975.00</td><td>8,833</td><td>Completed</td><td>SG-26-1317</td></tr><tr><td>11</td><td>Piazza Italia</td><td>ST-4170</td><td>531</td><td>10,471</td><td>39,342.00</td><td>5,713.00</td><td>7,887</td><td>Completed</td><td>SG-26-1330</td></tr><tr><td>12</td><td>UCM Sportswear</td><td>ST-4177</td><td>594</td><td>8,721</td><td>6,110.00</td><td>32,609.00</td><td>8,414</td><td>Running</td><td>SG-26-1343</td></tr></tbody>
</table>
</div></div>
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
