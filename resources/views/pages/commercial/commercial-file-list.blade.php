@extends('layouts.app')

@section('title')
@verbatim
Export Files &amp; BTB Limit · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Export Files &amp; BTB Limit</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">847</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">54</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">33</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">16,712</b></div></div>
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
<div class="card"><div class="card-b cm-top">
<a class="btn" href="/Commercial/commercial-lc-list">Export LC / SC</a>
<a class="btn" href="/Commercial/commercial-settings">BTB limit settings</a>
<span class="small muted">BTB limit = approved LC value of the file × the file's BTB %. BBLC opened comes from the BBLC list; old BBLCs whose value the old list did not keep are counted but not added.</span>
</div></div>
<div class="card">
<div class="card-b"><form class="cm-f" method="get">
<select aria-label="Company" name="company"><option value="">All companies</option><option>Shangu Apparels</option><option>Shangu Knit</option></select>
<select aria-label="File status" name="status"><option value="">Open and closed</option><option>Open</option><option>Closed</option></select>
<select aria-label="BTB state" name="state"><option value="">Any BTB state</option><option value="WARN">Near the limit</option><option value="OVER">Over the limit</option></select>
<input aria-label="Year" inputmode="numeric" name="year" placeholder="Year" style="max-width:80px" value=""/>
<input aria-label="Search" name="q" placeholder="File, LC no, buyer" style="min-width:220px" value=""/>
<button class="btn" type="submit">Show</button>
</form></div>
<div class="card-b cm-k">
<div><span>Files</span><b>0</b></div>
<div><span>Approved LC value</span><b>0</b></div>
<div><span>BTB limit</span><b>0</b></div>
<div><span>BBLC opened</span><b>0</b></div>
<div><span>Still available</span><b>0</b></div>
</div>
<div class="card-b flush"><div class="tablewrap"><table class="grid">
<thead><tr><th>File</th><th>Date</th><th>Co.</th><th>Buyer</th><th>Bank</th><th class="num">LCs</th><th class="num">LC value</th><th class="num">BTB %</th>
<th class="num">BTB limit</th><th class="num">BBLC</th><th class="num">BBLC opened</th><th class="num">Available</th><th style="min-width:120px">Used</th><th>Status</th></tr></thead>
<tbody><tr><td>587</td><td>12-Dec-2026</td><td>422</td><td>Deltex</td><td>262</td><td>SG-26-1200</td><td>SG-26-1200</td><td>54.0%</td><td>515</td><td>SG-26-1200</td><td>SG-26-1200</td><td>393</td><td>897</td><td>Approved</td></tr><tr><td>390</td><td>21-Dec-2026</td><td>484</td><td>Fashion Linq</td><td>169</td><td>SG-26-1213</td><td>SG-26-1213</td><td>65.9%</td><td>41</td><td>SG-26-1213</td><td>SG-26-1213</td><td>363</td><td>297</td><td>Approved</td></tr><tr><td>106</td><td>02-Dec-2026</td><td>219</td><td>Pull&amp;Bear</td><td>610</td><td>SG-26-1226</td><td>SG-26-1226</td><td>77.0%</td><td>277</td><td>SG-26-1226</td><td>SG-26-1226</td><td>807</td><td>296</td><td>Completed</td></tr><tr><td>109</td><td>15-Dec-2026</td><td>795</td><td>Deltex</td><td>270</td><td>SG-26-1239</td><td>SG-26-1239</td><td>89.1%</td><td>356</td><td>SG-26-1239</td><td>SG-26-1239</td><td>215</td><td>195</td><td>Completed</td></tr><tr><td>95</td><td>01-Dec-2026</td><td>62</td><td>PEPCO</td><td>580</td><td>SG-26-1252</td><td>SG-26-1252</td><td>68.3%</td><td>732</td><td>SG-26-1252</td><td>SG-26-1252</td><td>479</td><td>508</td><td>Approved</td></tr><tr><td>893</td><td>20-Dec-2026</td><td>665</td><td>Reliance</td><td>132</td><td>SG-26-1265</td><td>SG-26-1265</td><td>83.1%</td><td>102</td><td>SG-26-1265</td><td>SG-26-1265</td><td>273</td><td>336</td><td>Pending</td></tr><tr><td>666</td><td>03-Dec-2026</td><td>695</td><td>Reliance</td><td>197</td><td>SG-26-1278</td><td>SG-26-1278</td><td>71.7%</td><td>173</td><td>SG-26-1278</td><td>SG-26-1278</td><td>389</td><td>250</td><td>Pending</td></tr><tr><td>186</td><td>02-Dec-2026</td><td>272</td><td>Piazza Italia</td><td>70</td><td>SG-26-1291</td><td>SG-26-1291</td><td>91.7%</td><td>936</td><td>SG-26-1291</td><td>SG-26-1291</td><td>38</td><td>867</td><td>Approved</td></tr><tr><td>274</td><td>17-Dec-2026</td><td>736</td><td>Pull&amp;Bear</td><td>67</td><td>SG-26-1304</td><td>SG-26-1304</td><td>56.4%</td><td>335</td><td>SG-26-1304</td><td>SG-26-1304</td><td>783</td><td>15</td><td>Pending</td></tr><tr><td>703</td><td>10-Dec-2026</td><td>613</td><td>Pull&amp;Bear</td><td>786</td><td>SG-26-1317</td><td>SG-26-1317</td><td>80.7%</td><td>492</td><td>SG-26-1317</td><td>SG-26-1317</td><td>341</td><td>390</td><td>Running</td></tr><tr><td>409</td><td>04-Dec-2026</td><td>393</td><td>Pull&amp;Bear</td><td>398</td><td>SG-26-1330</td><td>SG-26-1330</td><td>59.4%</td><td>254</td><td>SG-26-1330</td><td>SG-26-1330</td><td>836</td><td>156</td><td>Approved</td></tr><tr><td>489</td><td>07-Dec-2026</td><td>828</td><td>PEPCO</td><td>170</td><td>SG-26-1343</td><td>SG-26-1343</td><td>92.8%</td><td>235</td><td>SG-26-1343</td><td>SG-26-1343</td><td>89</td><td>643</td><td>Running</td></tr></tbody>
</table></div></div>
</div>
<style>.cm-top{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.cm-f{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.nowrap{white-space:nowrap}
.cm-k{display:flex;gap:10px;flex-wrap:wrap}.cm-k>div{background:#eef2ff;border-radius:8px;padding:8px 14px}.cm-k span{display:block;font-size:12px;color:#64748b}.cm-k b{font-size:18px}
.cm-bar{height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;display:inline-block;width:80px;vertical-align:middle;margin-right:6px}.cm-bar i{display:block;height:100%;background:#16a34a}
.cm-bar.warn i{background:#f59e0b}.cm-bar.over i{background:#dc2626}.bad{color:#b91c1c;font-weight:600}
.pill{padding:2px 8px;border-radius:10px;font-size:12px;background:#eef2ff;color:#3730a3;white-space:nowrap}.pill.st3{background:#dcfce7;color:#166534}.pill.old{background:#f1f5f9;color:#64748b}</style>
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
