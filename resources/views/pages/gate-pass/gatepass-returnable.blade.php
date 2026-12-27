@extends('layouts.app')

@section('title')
@verbatim
Returnable / Overdue · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Returnable / Overdue</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">161</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">74</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">33</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">53,729</b></div></div>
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
<div class="card"><div class="card-b gp-top">
<a class="gp-k" href="/Gate-Pass/gatepass-approval"><b></b> waiting approval</a>
<a class="gp-k" href="/Gate-Pass/gatepass-register"><b></b> approved, not out</a>
<a class="gp-k" href="/Gate-Pass/gatepass-returnable"><b></b> returnable outside</a>
<a class="gp-k bad" href="/Gate-Pass/gatepass-returnable"><b></b> overdue</a>
</div></div>
<div class="card">
<div class="card-b">
<form class="gp-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select aria-label="Type" name="type"><option value="">Every type</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<select aria-label="Status" name="status"><option value="">Every status</option><option>Option A</option><option>Option B</option><option>Option C</option></select>
<input aria-label="From" name="start" type="date" value="2026-12-22"/><input aria-label="To" name="end" type="date" value="2026-12-22"/>
<input aria-label="Search" name="q" placeholder="Gate pass no, party, buyer, style, Job No, sample" style="min-width:270px" value=""/>
<button class="btn" type="submit">Show</button>
</form>
</div>
<div class="card-b flush"><div class="tablewrap">
<table class="grid">
<thead><tr><th>Gate Pass No</th><th>Date</th><th>Type</th><th>To (party / buying house) · contact · bearer</th><th>Sample / Buyer · Style</th><th>Job No</th>
<th class="num">Qty</th><th>Status</th><th>Return</th><th>By</th></tr></thead>
<tbody><tr><td>544</td><td>19-Dec-2026</td><td>498</td><td>Square Fashions</td><td>Deltex</td><td>SG-26-1200</td><td>1,578</td><td>Running</td><td>546</td><td>Karim Hossain</td></tr><tr><td>550</td><td>06-Dec-2026</td><td>842</td><td>YKK Bangladesh</td><td>UCM Sportswear</td><td>SG-26-1213</td><td>11,537</td><td>Pending</td><td>166</td><td>Sumaiya Islam</td></tr><tr><td>191</td><td>21-Dec-2026</td><td>857</td><td>Envoy Textiles</td><td>Piazza Italia</td><td>SG-26-1226</td><td>6,746</td><td>Running</td><td>862</td><td>Sumaiya Islam</td></tr><tr><td>135</td><td>14-Dec-2026</td><td>167</td><td>YKK Bangladesh</td><td>Reliance</td><td>SG-26-1239</td><td>2,184</td><td>Running</td><td>375</td><td>Jahid Hasan</td></tr><tr><td>543</td><td>10-Dec-2026</td><td>473</td><td>Envoy Textiles</td><td>Pearltex</td><td>SG-26-1252</td><td>6,980</td><td>Running</td><td>466</td><td>Rahim Uddin</td></tr><tr><td>470</td><td>21-Dec-2026</td><td>499</td><td>Square Fashions</td><td>Deltex</td><td>SG-26-1265</td><td>596</td><td>Pending</td><td>385</td><td>Sumaiya Islam</td></tr><tr><td>543</td><td>22-Dec-2026</td><td>253</td><td>YKK Bangladesh</td><td>Piazza Italia</td><td>SG-26-1278</td><td>6,744</td><td>Running</td><td>28</td><td>Jahid Hasan</td></tr><tr><td>215</td><td>01-Dec-2026</td><td>594</td><td>YKK Bangladesh</td><td>PEPCO</td><td>SG-26-1291</td><td>10,176</td><td>Pending</td><td>323</td><td>Jahid Hasan</td></tr><tr><td>291</td><td>11-Dec-2026</td><td>271</td><td>Square Fashions</td><td>Pearltex</td><td>SG-26-1304</td><td>7,677</td><td>Approved</td><td>547</td><td>Sumaiya Islam</td></tr><tr><td>889</td><td>03-Dec-2026</td><td>216</td><td>Square Fashions</td><td>Reliance</td><td>SG-26-1317</td><td>5,258</td><td>Running</td><td>54</td><td>Sumaiya Islam</td></tr><tr><td>394</td><td>12-Dec-2026</td><td>52</td><td>YKK Bangladesh</td><td>Reliance</td><td>SG-26-1330</td><td>7,560</td><td>Running</td><td>370</td><td>Karim Hossain</td></tr><tr><td>404</td><td>19-Dec-2026</td><td>142</td><td>Square Fashions</td><td>Piazza Italia</td><td>SG-26-1343</td><td>1,538</td><td>Pending</td><td>347</td><td>Rahim Uddin</td></tr></tbody>
</table>
</div></div>
</div>
<style>
.gp-top{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.gp-k{padding:6px 12px;border:1px solid #e2e8f0;border-radius:8px;color:#334155;text-decoration:none;font-size:13px}
.gp-k b{font-size:16px;margin-right:4px}.gp-k.on{border-color:#4f46e5;background:#eef2ff}.gp-k.bad b{color:#b91c1c}
.gp-f{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}.pill.st2{background:#fef9c3;color:#854d0e}.pill.st3{background:#dcfce7;color:#166534}
.pill.st4{background:#e0f2fe;color:#075985}.pill.st0{background:#fee2e2;color:#991b1b}.pill.st9{background:#f1f5f9;color:#64748b}.pill.r{background:#ffedd5;color:#9a3412}.pill.k{background:#f1f5f9;color:#334155}
tr.late td{background:#fff7f7}.bad{color:#b91c1c;font-weight:600}
</style>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script>
document.addEventListener('click', function (e) {
  var b = e.target.closest('[data-approve]'); if (!b) return;
  b.disabled = true;
  fetch('/gatepass/' + b.getAttribute('data-approve') + '/approve', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ seen_status: 1 }), credentials: 'same-origin' })
    .then(function (r) { return r.json(); }).then(function (j) { if (window.ShToast) window.ShToast(j.msg, j.ok ? 'ok' : 'error'); else alert(j.msg); if (j.ok) setTimeout(function () { location.reload(); }, 600); else b.disabled = false; });
});
</script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
