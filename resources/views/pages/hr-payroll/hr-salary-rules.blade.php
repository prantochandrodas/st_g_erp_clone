@extends('layouts.app')

@section('title')
@verbatim
Salary Rules · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Salary Rules</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">149</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">75</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">21</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">34,420</b></div></div>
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
<div class="card"><div class="card-b small">The HR user enters the <b>gross</b>; the ERP splits it: basic = (gross − medical − transport − food) ÷ (1 + house rent %), house rent = the rest.
  A new wage gazette is entered here with its effective date - old salaries keep the rule of their own date. A gross under the grade minimum is refused.</div>
</div>
<div class="card"><div class="card-h"><h3>Salary split rule</h3></div><div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Job type</th><th>From</th><th class="num">House rent % of basic</th><th class="num">Medical</th><th class="num">Transport</th><th class="num">Food</th><th>Note</th><th>By</th></tr></thead>
<tbody><tr><td>SG-26-1200</td><td>43</td><td>55.9%</td><td>260</td><td>SG-26-1200</td><td>161</td><td>—</td><td>Jahid Hasan</td></tr><tr><td>SG-26-1213</td><td>705</td><td>59.4%</td><td>826</td><td>SG-26-1213</td><td>362</td><td>—</td><td>Karim Hossain</td></tr><tr><td>SG-26-1226</td><td>218</td><td>60.7%</td><td>234</td><td>SG-26-1226</td><td>712</td><td>—</td><td>Nasrin Akter</td></tr><tr><td>SG-26-1239</td><td>735</td><td>94.9%</td><td>12</td><td>SG-26-1239</td><td>820</td><td>—</td><td>Sumaiya Islam</td></tr><tr><td>SG-26-1252</td><td>48</td><td>73.9%</td><td>807</td><td>SG-26-1252</td><td>347</td><td>—</td><td>Rahim Uddin</td></tr><tr><td>SG-26-1265</td><td>779</td><td>78.6%</td><td>74</td><td>SG-26-1265</td><td>213</td><td>—</td><td>Rahim Uddin</td></tr><tr><td>SG-26-1278</td><td>876</td><td>68.1%</td><td>431</td><td>SG-26-1278</td><td>104</td><td>—</td><td>Nasrin Akter</td></tr><tr><td>SG-26-1291</td><td>606</td><td>59.1%</td><td>514</td><td>SG-26-1291</td><td>698</td><td>—</td><td>Sumaiya Islam</td></tr><tr><td>SG-26-1304</td><td>148</td><td>63.4%</td><td>720</td><td>SG-26-1304</td><td>320</td><td>—</td><td>Rahim Uddin</td></tr><tr><td>SG-26-1317</td><td>772</td><td>72.5%</td><td>817</td><td>SG-26-1317</td><td>831</td><td>—</td><td>Jahid Hasan</td></tr><tr><td>SG-26-1330</td><td>178</td><td>71.2%</td><td>854</td><td>SG-26-1330</td><td>665</td><td>—</td><td>Jahid Hasan</td></tr><tr><td>SG-26-1343</td><td>316</td><td>84.9%</td><td>617</td><td>SG-26-1343</td><td>554</td><td>—</td><td>Rahim Uddin</td></tr></tbody></table></div></div>
</div>
<div class="card"><div class="card-h"><h3>Grade minimum gross</h3></div><div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>Job type</th><th>Grade</th><th>From</th><th class="num">Minimum gross</th><th>Note</th><th>By</th></tr></thead>
<tbody></tbody></table></div></div>
</div>
<style>.hr-add{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.hr-add input{max-width:150px}</style>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script>
document.querySelectorAll('.hr-add').forEach(function (f) {
  f.addEventListener('submit', function (e) {
    e.preventDefault(); var d = { kind: f.getAttribute('data-kind') }; new FormData(f).forEach(function (v, k) { d[k] = v; });
    fetch('/hr/salary-rules', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(d), credentials: 'same-origin' }).then(function (r) { return r.json(); })
      .then(function (j) { if (window.ShToast) window.ShToast(j.msg, j.ok ? 'ok' : 'error'); else alert(j.msg); if (j.ok) setTimeout(function () { location.reload(); }, 600); });
  });
});
</script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
