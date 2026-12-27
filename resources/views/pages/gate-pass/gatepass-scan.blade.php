@extends('layouts.app')

@section('title')
@verbatim
Gate Scan · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Gate Scan</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">649</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">62</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">37</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">59,079</b></div></div><div class="card"><h3 style="padding:12px 16px;margin:0">Gate Scan — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>13-Dec-2026</td><td>SG-26-1200</td><td>Reliance</td><td>ST-4100</td><td>Zipper</td><td>11,034</td><td>2,877.00</td><td>Approved</td></tr><tr><td>2</td><td>19-Dec-2026</td><td>SG-26-1213</td><td>Pull&amp;Bear</td><td>ST-4107</td><td>Zipper</td><td>11,984</td><td>29,781.00</td><td>Completed</td></tr><tr><td>3</td><td>16-Dec-2026</td><td>SG-26-1226</td><td>Deltex</td><td>ST-4114</td><td>Single Jersey 160 GSM</td><td>7,706</td><td>27,258.00</td><td>Completed</td></tr><tr><td>4</td><td>05-Dec-2026</td><td>SG-26-1239</td><td>PEPCO</td><td>ST-4121</td><td>Main Label</td><td>4,307</td><td>14,323.00</td><td>Completed</td></tr><tr><td>5</td><td>18-Dec-2026</td><td>SG-26-1252</td><td>PEPCO</td><td>ST-4128</td><td>Main Label</td><td>5,316</td><td>37,497.00</td><td>Running</td></tr><tr><td>6</td><td>13-Dec-2026</td><td>SG-26-1265</td><td>Pull&amp;Bear</td><td>ST-4135</td><td>Single Jersey 160 GSM</td><td>1,975</td><td>15,664.00</td><td>Approved</td></tr><tr><td>7</td><td>19-Dec-2026</td><td>SG-26-1278</td><td>PEPCO</td><td>ST-4142</td><td>Single Jersey 160 GSM</td><td>8,641</td><td>6,983.00</td><td>Pending</td></tr><tr><td>8</td><td>19-Dec-2026</td><td>SG-26-1291</td><td>Pull&amp;Bear</td><td>ST-4149</td><td>Single Jersey 160 GSM</td><td>11,657</td><td>14,296.00</td><td>Running</td></tr><tr><td>9</td><td>16-Dec-2026</td><td>SG-26-1304</td><td>PEPCO</td><td>ST-4156</td><td>Poly Bag</td><td>11,821</td><td>28,589.00</td><td>Pending</td></tr><tr><td>10</td><td>14-Dec-2026</td><td>SG-26-1317</td><td>PEPCO</td><td>ST-4163</td><td>Main Label</td><td>2,884</td><td>22,203.00</td><td>Running</td></tr><tr><td>11</td><td>07-Dec-2026</td><td>SG-26-1330</td><td>PEPCO</td><td>ST-4170</td><td>Rib 1x1</td><td>9,329</td><td>19,200.00</td><td>Running</td></tr><tr><td>12</td><td>03-Dec-2026</td><td>SG-26-1343</td><td>Piazza Italia</td><td>ST-4177</td><td>Zipper</td><td>4,678</td><td>44,712.00</td><td>Running</td></tr></tbody></table></div></div></main>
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
