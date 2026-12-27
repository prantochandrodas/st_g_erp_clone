@extends('layouts.app')

@section('title')
@verbatim
Ledger (old copy) · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Ledger (old copy)</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">354</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">61</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">21</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">38,122</b></div></div>
<nav aria-label="Same subject" class="sis no-print"><a href="/Accounts/accounts-pride-tb">Trial Balance (old system)</a><a aria-current="page" class="on" href="/Accounts/accounts-gl">Ledger (old copy)</a><a href="/Accounts/accounts-tb">Trial Balance (this ERP)</a><a href="/Accounts/accounts-ledger">Ledger (this ERP)</a></nav>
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
  html.pk .pk-sign{display:grid!important;grid-template-columns:repeat(4,1fr);gap:22px;margin-top:42px;break-inside:avoid;page-break-inside:avoid}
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Prepared by (Accounts)</div><div>Account Officer</div><div>CFO</div><div>Director</div></div></template>
<div class="card"><div class="card-b"><form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
<input name="date" type="date" value="2026-12-22"/>
<select name="head"><option value="">Every head</option>
<option>Option A</option><option>Option B</option><option>Option C</option></select>
<label style="font-size:13px"><input name="zero" type="checkbox" value="1"/> include accounts with no posting</label>
<button class="btn" type="submit">Show</button>
<a class="btn" href="#">Completeness check</a>
</form></div>
<div class="card-b" style="display:flex;gap:26px;flex-wrap:wrap;font-size:13px">
<div><span class="muted">Accounts with postings</span><br/><b style="font-size:17px">0</b> of 0</div>
<div><span class="muted">Postings held</span><br/><b style="font-size:17px">0</b></div>
<div><span class="muted">Reconciles</span><br/><b style="font-size:17px;color:#147a3d">0</b></div>
<div><span class="muted">Still short</span><br/><b style="font-size:17px;color:#147a3d">0</b></div>
<div><span class="muted">Net difference in the books</span><br/><b style="font-size:17px;color:#147a3d">0.00</b></div>
</div>
<div class="card-b" style="font-weight:800;color:#b42318">
  NOT balanced · Debit 0.00 · Credit 0.00
  · 0 account(s) with a balance
</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid"><thead><tr>
<th>Account</th><th>Name</th><th>Head</th><th class="num">Total Dr</th><th class="num">Total Cr</th>
<th class="num">Debit balance</th><th class="num">Credit balance</th></tr></thead><tbody><tr><td>353</td><td>Jahid Hasan</td><td>54</td><td>18,381.00</td><td>46,392.00</td><td>21,941.00</td><td>19,263.00</td></tr><tr><td>314</td><td>Rahim Uddin</td><td>748</td><td>40,231.00</td><td>42,748.00</td><td>5,481.00</td><td>2,789.00</td></tr><tr><td>855</td><td>Karim Hossain</td><td>119</td><td>32,341.00</td><td>31,722.00</td><td>26,530.00</td><td>17,652.00</td></tr><tr><td>945</td><td>Sumaiya Islam</td><td>844</td><td>33,540.00</td><td>9,897.00</td><td>33,741.00</td><td>13,189.00</td></tr><tr><td>18</td><td>Nasrin Akter</td><td>852</td><td>46,558.00</td><td>11,116.00</td><td>40,997.00</td><td>16,675.00</td></tr><tr><td>345</td><td>Nasrin Akter</td><td>481</td><td>24,914.00</td><td>40,240.00</td><td>6,378.00</td><td>34,746.00</td></tr><tr><td>212</td><td>Sumaiya Islam</td><td>780</td><td>11,681.00</td><td>17,407.00</td><td>27,922.00</td><td>5,442.00</td></tr><tr><td>675</td><td>Rahim Uddin</td><td>503</td><td>37,414.00</td><td>36,891.00</td><td>22,548.00</td><td>11,731.00</td></tr><tr><td>446</td><td>Rahim Uddin</td><td>83</td><td>18,559.00</td><td>42,133.00</td><td>6,710.00</td><td>14,853.00</td></tr><tr><td>108</td><td>Sumaiya Islam</td><td>520</td><td>47,715.00</td><td>30,492.00</td><td>12,550.00</td><td>16,548.00</td></tr><tr><td>146</td><td>Sumaiya Islam</td><td>481</td><td>41,852.00</td><td>45,378.00</td><td>16,596.00</td><td>36,495.00</td></tr><tr><td>877</td><td>Rahim Uddin</td><td>808</td><td>20,462.00</td><td>20,453.00</td><td>19,510.00</td><td>38,351.00</td></tr></tbody></table></div></div></div>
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
