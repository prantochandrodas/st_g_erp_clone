@extends('layouts.app')

@section('title')
@verbatim
Operator Assessment (IE) · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Operator Assessment (IE)</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">894</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">57</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">30</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">39,889</b></div></div>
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
.gb{display:inline-grid;place-items:center;min-width:26px;height:26px;border-radius:13px;font-weight:800;background:#e2e8f0;padding:0 6px}
.gb.g1{background:#059669;color:#fff}.gb.g2{background:#2563eb;color:#fff}.gb.g3{background:#f59e0b;color:#fff}.gb.gFAIL{background:#dc2626;color:#fff;font-size:10px}
</style>
<form class="toolbar no-print" method="get">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-12-22"/></div>
<div class="fld"><label>To</label><input name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Grade</label><select name="grade"><option value="">All</option><option>1</option><option>2</option><option>3</option><option>FAIL</option></select></div>
<div class="fld"><label>Search</label><input name="q" placeholder="name / ID / mobile / factory" value=""/></div>
<button class="btn btn-primary" type="submit">Show</button>
<a class="btn" href="/Reports/opassess-web-list">Clear</a>
<div class="spacer"></div>
<a class="btn" href="#">⚙ Operation list (SMV / target)</a>
<span class="hint">0 applicants · new test: phone → Capacity → Assessment</span>
</form>
<div class="card"><div class="tablewrap"><table class="grid">
<thead><tr><th>Date</th><th>Applicant</th><th>Gender</th><th>Previous factory</th><th class="r">Exp. (yr)</th><th class="r">Operations</th>
<th class="r">Critical</th><th class="r">Semi crit.</th><th class="r">Basic</th><th class="r">Average skill</th><th>Grade</th><th>Designation</th>
<th class="r">Expected TK</th><th class="r">Proposed TK</th><th>Checked by</th><th></th></tr></thead>
<tbody><tr><td>18-Dec-2026</td><td>338</td><td>678</td><td>Shangu Apparels</td><td>565</td><td>37</td><td>359</td><td>717</td><td>710</td><td>406</td><td>822</td><td>61</td><td>129</td><td>SG-26-1200</td><td>Karim Hossain</td><td></td></tr><tr><td>17-Dec-2026</td><td>688</td><td>823</td><td>Shangu Apparels</td><td>314</td><td>218</td><td>177</td><td>414</td><td>665</td><td>379</td><td>807</td><td>264</td><td>265</td><td>SG-26-1213</td><td>Jahid Hasan</td><td></td></tr><tr><td>07-Dec-2026</td><td>223</td><td>196</td><td>Shangu Apparels</td><td>718</td><td>738</td><td>553</td><td>218</td><td>253</td><td>567</td><td>156</td><td>659</td><td>223</td><td>SG-26-1226</td><td>Karim Hossain</td><td></td></tr><tr><td>08-Dec-2026</td><td>934</td><td>437</td><td>Shangu Apparels</td><td>46</td><td>253</td><td>462</td><td>688</td><td>168</td><td>255</td><td>500</td><td>282</td><td>451</td><td>SG-26-1239</td><td>Sumaiya Islam</td><td></td></tr><tr><td>07-Dec-2026</td><td>183</td><td>366</td><td>Shangu Apparels</td><td>62</td><td>339</td><td>102</td><td>496</td><td>14</td><td>227</td><td>700</td><td>273</td><td>60</td><td>SG-26-1252</td><td>Nasrin Akter</td><td></td></tr><tr><td>16-Dec-2026</td><td>214</td><td>920</td><td>Shangu Apparels</td><td>786</td><td>639</td><td>769</td><td>323</td><td>826</td><td>421</td><td>566</td><td>447</td><td>616</td><td>SG-26-1265</td><td>Nasrin Akter</td><td></td></tr><tr><td>17-Dec-2026</td><td>65</td><td>365</td><td>Shangu Apparels</td><td>170</td><td>195</td><td>156</td><td>544</td><td>222</td><td>433</td><td>348</td><td>408</td><td>115</td><td>SG-26-1278</td><td>Jahid Hasan</td><td></td></tr><tr><td>06-Dec-2026</td><td>214</td><td>103</td><td>Shangu Apparels</td><td>532</td><td>502</td><td>719</td><td>780</td><td>519</td><td>704</td><td>768</td><td>608</td><td>808</td><td>SG-26-1291</td><td>Nasrin Akter</td><td></td></tr><tr><td>15-Dec-2026</td><td>338</td><td>227</td><td>Shangu Apparels</td><td>286</td><td>53</td><td>173</td><td>719</td><td>380</td><td>386</td><td>736</td><td>307</td><td>276</td><td>SG-26-1304</td><td>Rahim Uddin</td><td></td></tr><tr><td>07-Dec-2026</td><td>194</td><td>622</td><td>Shangu Apparels</td><td>923</td><td>266</td><td>493</td><td>249</td><td>877</td><td>53</td><td>874</td><td>461</td><td>264</td><td>SG-26-1317</td><td>Karim Hossain</td><td></td></tr><tr><td>08-Dec-2026</td><td>184</td><td>917</td><td>Shangu Apparels</td><td>816</td><td>252</td><td>44</td><td>622</td><td>824</td><td>486</td><td>288</td><td>444</td><td>101</td><td>SG-26-1330</td><td>Sumaiya Islam</td><td></td></tr><tr><td>21-Dec-2026</td><td>733</td><td>297</td><td>Shangu Apparels</td><td>239</td><td>716</td><td>59</td><td>405</td><td>32</td><td>222</td><td>559</td><td>565</td><td>637</td><td>SG-26-1343</td><td>Karim Hossain</td><td></td></tr></tbody></table></div></div>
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
