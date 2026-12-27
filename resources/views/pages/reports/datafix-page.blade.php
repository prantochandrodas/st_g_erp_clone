@extends('layouts.app')

@section('title')
@verbatim
Data Check &amp; Fix · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Data Check &amp; Fix</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">647</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">79</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">23</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">53,914</b></div></div>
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
  /* this screen is paper-white */
  .content, .main, body { background: #fff; }
  .card { background: #fff; }
  .df-in { width: 100%; box-sizing: border-box; text-align: right; padding: 3px 2px;
           font-size: 11px; letter-spacing: -.1px; border: 1px solid var(--line);
           border-radius: 6px; background: #fff; font-variant-numeric: tabular-nums; }
  .df-in:focus { outline: 2px solid var(--blue); outline-offset: -1px; border-color: var(--blue); }
  .df-in.changed { background: #fffbeb; border-color: #f59e0b; }
  .df-pct { font-size: 10.5px; padding: 3px 1px; }
  #df-table { table-layout: fixed; }
  #df-table td { overflow-wrap: anywhere; }
  #df-table td:nth-child(3), #df-table td:nth-child(4) { white-space: normal; line-height: 1.3; }
  #df-table tr.picked td { background: #eff6ff; }
  #df-table .df-pick { width: 13px !important; min-width: 13px !important;
                       height: 13px !important; margin: 0 auto !important; padding: 0 !important;
                       display: block !important; }
  .df-note { font-size: 12px; color: var(--muted); margin: 10px 0 14px; line-height: 1.5; }
  /* keep the whole filter bar on one line */
  #df-form { align-items: flex-end; gap: 8px; }
  #df-form .fld { min-width: 0 !important; flex: 0 0 auto !important; }
  #df-form .fld select, #df-form .fld input { max-width: 190px; min-width: 0 !important; }
  .df-ico { border: 1px solid var(--line); background: #fff; border-radius: 6px; cursor: pointer;
            width: 22px; height: 20px; line-height: 1; font-size: 11px; padding: 0;
            display: inline-flex; align-items: center; justify-content: center; color: #334155; }
  .df-ico:hover { background: #f1f5f9; color: #0f172a; }
  .df-ico.del:hover { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
  /* summary strip inside the correction pop-up */
  .df-sum { display: flex; gap: 6px; padding: 10px 14px; border-bottom: 1px solid var(--line);
            background: #f8fafc; flex-wrap: wrap; }
  .df-sum > div { flex: 1 1 90px; min-width: 84px; background: #fff; border: 1px solid var(--line);
                  border-radius: 8px; padding: 6px 8px; }
  .df-sum span { display: block; font-size: 10px; letter-spacing: .03em; text-transform: uppercase;
                 color: var(--muted); }
  .df-sum b { font-size: 16px; font-variant-numeric: tabular-nums; }
  .df-sum i { font-style: normal; font-size: 10.5px; color: #64748b; margin-left: 4px; }
  .df-sum em { display: block; font-style: normal; font-size: 10.5px; color: #64748b; margin-top: 2px; }
  .df-sum em.bad { color: #be123c; }
  .df-sum em.ok { color: #15803d; }
  .df-sum > div.chg b { color: #b45309; }
  .df-sum > div.bad { border-color: #fca5a5; background: #fff1f2; }
  .df-sum > div.bad b { color: #be123c; }
  .df-sum .df-click { cursor: pointer; }
  .df-sum .df-click:hover { border-color: var(--blue); }
  .df-sum .df-click.sel { border-color: var(--blue); box-shadow: 0 0 0 2px rgba(37, 99, 235, .12); }
  .df-pctin { width: 64px; box-sizing: border-box; text-align: right; font-size: 15px; font-weight: 700;
              padding: 1px 4px; border: 1px solid var(--line); border-radius: 6px;
              font-variant-numeric: tabular-nums; }
  .df-pctin.changed { background: #fffbeb; border-color: #f59e0b; }
  /* line-wise picture inside the pop-up */
  .df-lt { width: 100%; border-collapse: collapse; }
  .df-lt th { position: sticky; top: 0; background: #fff; z-index: 1; }
  .df-lt .df-lh td { background: #eef2f7; border-top: 1px solid #cbd5e1;
                     border-bottom: 1px solid #cbd5e1; padding: 5px 8px; }
  .df-lt .df-lh b { font-size: 12.5px; }
  .df-lt .df-lin { color: #475569; font-size: 11.5px; margin-left: 8px; }
  .df-lt .df-lh em { font-style: normal; font-size: 11px; margin-left: 10px; font-weight: 600; }
  .df-lt .df-lh em.bad { color: #be123c; }
  .df-lt .df-lh em.ok { color: #15803d; }
  .df-lt tbody tr:not(.df-lh):hover { background: #f8fafc; }
  .df-caret { display: inline-block; width: 12px; color: #64748b; font-size: 10px; }
  .df-lt .df-lh:hover td { background: #e2e8f0; }
  /* the correction pop-up reuses the entry pop-up look (ep-*) */
  .df-pop .ep-t td, .df-pop .ep-t th { font-size: 11.5px; padding: 3px 6px; }
  .df-pop .ep-t th.r, .df-pop .ep-t td.r { text-align: right; }
  .df-ro { background: #f8fafc; border: 1px solid var(--line); border-radius: 8px;
           padding: 6px 9px; font-size: 12.5px; font-weight: 600; }
  .df-qty { width: 100%; box-sizing: border-box; text-align: right; font-size: 15px; font-weight: 700;
            padding: 7px 9px; border: 1px solid var(--line); border-radius: 8px; }
  .df-qty:disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
  /* a disabled button must look disabled (the theme leaves them purple) */
  .df-pop .ep-foot .btn[disabled] { opacity: .45; cursor: not-allowed; box-shadow: none; }
  .df-pop .ep-foot .btn[disabled]:hover { filter: none; }
</style>
<div class="df-note no-print">
  Cutting ≥ Input ≥ Sewing ≥ Finishing — নিয়ম ভাঙা স্টাইলগুলো এখানে। পাশের <b>▸</b> চাপলে ডেটা এন্ট্রির মতোই
  পপআপ খুলবে — সেখানেই তারিখ/লাইন ধরে ধরে ঠিক করা যাবে। <b>Month</b> দিলে শুধু ওই মাসে চলা স্টাইলগুলো তালিকায়
  আসে — সংখ্যা সবসময় স্টাইলটির <b>পুরো হিসাব</b>।
</div>
<form class="toolbar no-print" id="df-form" method="get">
<div class="fld"><label>Factory</label>
<select name="factory">
<option>Shangu Apparels</option><option>Shangu Knit</option></select>
</div>
<div class="fld"><label>Floor</label>
<select name="floor">
<option value="">All floors</option>
<option>1st Floor</option><option>2nd Floor</option><option>3rd Floor</option></select>
</div>
<div class="fld" style="max-width:96px"><label>Status</label>
<select name="status" style="width:96px">
<option value="running">Running</option>
<option value="all">All styles</option>
</select>
</div>
<div class="fld" style="width:272px;max-width:272px"><label>Month</label>
<input max="" name="month" style="width:148px;max-width:148px" type="month" value="2026-12"/>
</div>
<div class="fld" style="max-width:118px"><label>Show</label>
<select name="all" style="width:118px">
<option value="">Only problems</option>
<option selected="" value="1">Every style</option>
</select>
</div>
<div class="fld" style="max-width:150px"><label>Search</label>
<input name="q" placeholder="buyer / style / PO" style="width:150px" type="search" value=""/>
</div>
<button class="btn btn-primary" type="submit">Load</button>
</form>
<div class="kpis no-print">
<div class="kpi"><div class="lab"><i style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#2563eb;margin-right:6px;vertical-align:middle"></i>Listed</div><div class="val"></div></div>
<div class="kpi"><div class="lab"><i style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#e11d48;margin-right:6px;vertical-align:middle"></i>Input &gt; Cutting</div><div class="val"></div></div>
<div class="kpi"><div class="lab"><i style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#e11d48;margin-right:6px;vertical-align:middle"></i>Sewing &gt; Input</div><div class="val"></div></div>
<div class="kpi"><div class="lab"><i style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#e11d48;margin-right:6px;vertical-align:middle"></i>Finishing &gt; Sewing</div><div class="val"></div></div>
<div class="kpi"><div class="lab"><i style="display:inline-block;width:8px;height:8px;border-radius:2px;background:#f59e0b;margin-right:6px;vertical-align:middle"></i>Over-cut</div><div class="val"></div></div>
</div>
<div class="card"><div class="tablewrap">
<table class="grid" id="df-table">
<thead><tr>
<th style="width:26px"><input id="df-all" title="select all" type="checkbox"/></th>
<th style="width:30px">#</th>
<th style="width:112px">Buyer</th>
<th style="width:122px">Style</th>
<th style="width:62px">PO</th>
<th class="r" style="width:72px">Order Qty</th>
<th class="r" style="width:72px">Allowed</th>
<th class="r" style="width:64px">Cut %</th>
<th class="r" style="width:88px">Cutting</th>
<th class="r" style="width:88px">Input</th>
<th class="r" style="width:88px">Sewing</th>
<th class="r" style="width:88px">Finishing</th>
<th style="width:100px">Problem</th>
<th style="width:52px"></th>
</tr></thead>
<tbody><tr><td></td><td>1</td><td>Pearltex</td><td>ST-4100</td><td>SG-26-1200</td><td>SG-26-1200</td><td>736</td><td>73.5%</td><td>9,577</td><td>8,006</td><td>4,211</td><td>9,367</td><td>596</td><td></td></tr><tr><td></td><td>2</td><td>Fashion Linq</td><td>ST-4107</td><td>SG-26-1213</td><td>SG-26-1213</td><td>763</td><td>74.6%</td><td>10,141</td><td>9,787</td><td>1,814</td><td>7,185</td><td>705</td><td></td></tr><tr><td></td><td>3</td><td>Fashion Linq</td><td>ST-4114</td><td>SG-26-1226</td><td>SG-26-1226</td><td>829</td><td>71.3%</td><td>8,743</td><td>9,520</td><td>8,810</td><td>2,377</td><td>651</td><td></td></tr><tr><td></td><td>4</td><td>Fashion Linq</td><td>ST-4121</td><td>SG-26-1239</td><td>SG-26-1239</td><td>481</td><td>88.5%</td><td>6,921</td><td>9,417</td><td>3,305</td><td>3,639</td><td>586</td><td></td></tr><tr><td></td><td>5</td><td>Pull&amp;Bear</td><td>ST-4128</td><td>SG-26-1252</td><td>SG-26-1252</td><td>803</td><td>56.1%</td><td>6,617</td><td>10,638</td><td>1,442</td><td>7,124</td><td>252</td><td></td></tr><tr><td></td><td>6</td><td>PEPCO</td><td>ST-4135</td><td>SG-26-1265</td><td>SG-26-1265</td><td>391</td><td>53.8%</td><td>12,000</td><td>10,237</td><td>3,991</td><td>8,031</td><td>317</td><td></td></tr><tr><td></td><td>7</td><td>Fashion Linq</td><td>ST-4142</td><td>SG-26-1278</td><td>SG-26-1278</td><td>734</td><td>58.0%</td><td>1,936</td><td>10,677</td><td>3,803</td><td>9,723</td><td>127</td><td></td></tr><tr><td></td><td>8</td><td>Piazza Italia</td><td>ST-4149</td><td>SG-26-1291</td><td>SG-26-1291</td><td>182</td><td>68.1%</td><td>6,093</td><td>11,649</td><td>690</td><td>4,688</td><td>135</td><td></td></tr><tr><td></td><td>9</td><td>UCM Sportswear</td><td>ST-4156</td><td>SG-26-1304</td><td>SG-26-1304</td><td>391</td><td>74.6%</td><td>9,096</td><td>6,348</td><td>8,511</td><td>1,212</td><td>846</td><td></td></tr><tr><td></td><td>10</td><td>Piazza Italia</td><td>ST-4163</td><td>SG-26-1317</td><td>SG-26-1317</td><td>112</td><td>67.7%</td><td>5,863</td><td>10,380</td><td>2,350</td><td>1,059</td><td>942</td><td></td></tr><tr><td></td><td>11</td><td>UCM Sportswear</td><td>ST-4170</td><td>SG-26-1330</td><td>SG-26-1330</td><td>270</td><td>67.6%</td><td>11,869</td><td>7,819</td><td>848</td><td>10,025</td><td>460</td><td></td></tr><tr><td></td><td>12</td><td>Fashion Linq</td><td>ST-4177</td><td>SG-26-1343</td><td>SG-26-1343</td><td>820</td><td>52.9%</td><td>2,309</td><td>1,708</td><td>4,733</td><td>3,535</td><td>163</td><td></td></tr></tbody>
</table>
</div></div>
<div class="df-note no-print">
<b>Save</b> লেখা বদলগুলো আজকের তারিখে adjustment row হিসেবে লিখে (remark “DATA FIX”); কমালে নতুন সারি থেকে
  কাটা হয়। <b>Delete</b> ওই স্টাইলের উৎপাদন সারি মুছে দেয় —
  <b>সব তারিখের</b>। প্রতি পরিবর্তন <code>data_fix_log</code>-এ থাকে।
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
