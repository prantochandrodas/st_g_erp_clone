@extends('layouts.app')

@section('title')
@verbatim
Fabric Status · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Fabric Status</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">485</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">68</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">24</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">26,140</b></div></div>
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
<template id="pkSignT"><div class="pk-only pk-sign"><div>Store Keeper</div><div>Store In-charge</div><div>Head of Store</div><div>Approved by</div></div></template>
<style>
.ck{color:#111;font-size:14px}.ck *{box-sizing:border-box}.ck .bx{border:1px solid #e5e7eb;border-radius:12px;background:#fff;padding:15px 17px;margin-bottom:13px}.ck .hd{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.ck h3{font-size:16.5px;font-weight:700;margin:0 auto 0 0}
.ck .b{background:#fff;color:#111;border:1px solid #111;border-radius:8px;padding:8px 15px;font-weight:600;font-size:14px;cursor:pointer;text-decoration:none}.ck .b.k,.ck a.b.k{background:#111!important;color:#fff!important}.ck td.w{white-space:normal;text-align:left}.ck td.w .b{margin:1px 0}.ck .b:disabled{opacity:.45;cursor:default}.ck .b.sm{padding:4px 10px;font-size:13px}
.ck .g{display:grid;gap:11px 14px;margin-top:12px;grid-template-columns:repeat(var(--n,7),minmax(0,1fr))}.ck label{display:block;font-size:12px;font-weight:600;color:#4b5563}.ck input,.ck select{width:100%;border:1px solid #9ca3af;border-radius:7px;padding:7px 9px;font-size:14px;font-weight:600;color:#111;background:#fff;height:37px;margin-top:4px}.ck input:disabled,.ck select:disabled,.ck .ro{background:#f3f4f6;border-color:#e5e7eb;font-weight:500}
.ck .ro{border:1px solid #e5e7eb;border-radius:7px;padding:8px 10px;height:37px;margin-top:4px;color:#111;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ck .kp{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:13px;margin-bottom:13px}.ck .kp>div{border:1px solid #e5e7eb;border-radius:12px;background:#fff;padding:11px 15px}.ck .kp b{display:block;font-size:22px;margin:2px 0}.ck .kp span{color:#6b7280;font-size:12.5px}
.ck .two{display:grid;grid-template-columns:1fr 1fr;gap:13px}.ck .two.w{grid-template-columns:5fr 4fr}.ck .sc{overflow-x:auto}
.ck table{border-collapse:collapse;width:100%;margin-top:11px}.ck th,.ck td{border:1px solid #e5e7eb;padding:7px 9px;font-size:14px;text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}.ck th{background:#f3f4f6;color:#374151;font-size:12.5px;text-align:center;position:static}.ck td.a{text-align:left}.ck td input{margin:0;height:32px;text-align:right;min-width:52px;padding:5px 7px}.ck td.a input{text-align:left}.ck tr.tt td{background:#002060;color:#fff;font-weight:700}
.ck .ok{color:#047857;font-weight:700}.ck .bad{color:#b91c1c;font-weight:700}.ck .s{color:#6b7280;font-size:12.5px}.ck .pk{position:relative}.ck .dd{position:absolute;z-index:60;top:64px;left:0;width:520px;max-height:340px;overflow:auto;background:#fff;border:1px solid #9ca3af;border-radius:9px;box-shadow:0 10px 28px rgba(0,0,0,.16)}.ck .dd div{padding:8px 12px;cursor:pointer;border-bottom:1px solid #f1f3f5}.ck .dd div:hover{background:#f3f4f6}
.ck .bar{height:26px;display:flex;border-radius:7px;overflow:hidden;margin:12px 0 5px;font-size:12px;font-weight:700;color:#fff}.ck .bar div{display:flex;align-items:center;justify-content:center;white-space:nowrap;overflow:hidden}.ck .msg{padding:10px 14px;border-radius:9px;margin-bottom:12px;font-weight:600;border:1px solid}.ck .msg.e{background:#fef2f2;border-color:#fecaca;color:#b91c1c}.ck .msg.g{background:#ecfdf5;border-color:#a7f3d0;color:#047857}
.ck .msg.g{display:block;margin-top:0}.ck .kp b span{font-size:inherit;color:inherit}.ck .kp b span.ok{color:#047857}.ck .kp b span.bad{color:#b91c1c}
.ck .tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:13px}
@media(max-width:1100px){.ck .two,.ck .two.w{grid-template-columns:1fr}.ck .g{grid-template-columns:repeat(3,minmax(0,1fr))}.ck .kp{grid-template-columns:repeat(2,minmax(0,1fr))}.ck .dd{width:90vw;max-width:520px}}
</style>
<style>
.ck .tabs .b{text-decoration:none}
.ck .pill{display:inline-block;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:700}
.ck .pill.g{background:#d1fae5;color:#065f46}.ck .pill.y{background:#fef3c7;color:#92400e}.ck .pill.r{background:#fee2e2;color:#991b1b}.ck .pill.n{background:#e5e7eb;color:#374151}.ck .pill.b{background:#dbeafe;color:#1e40af}
.ck .rid{font-family:Consolas,monospace;font-weight:700;color:#1e40af;white-space:nowrap}
.ck .note{font-size:12px;color:#6b7280;margin-top:6px}
.ck textarea{width:100%;border:1px solid #9ca3af;border-radius:7px;padding:8px;font:13px Consolas,monospace;min-height:90px;margin-top:6px}
.ck .scan{display:flex;gap:10px;align-items:center;border:2px solid #2563eb;border-radius:10px;padding:10px 14px;background:#eff6ff;margin-bottom:13px}
.ck .scan input{font-size:18px;height:44px;border-color:#2563eb;margin:0;max-width:420px}
.ck .lay{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,320px);gap:13px;align-items:start}.ck .lay>div{min-width:0}.ck .side td,.ck .side th{font-size:12.5px;padding:6px 7px;white-space:normal}
.ck .tl{border-left:2px solid #d1d5db;margin:8px 0 0 6px;padding-left:12px}.ck .tl div{margin-bottom:8px;font-size:13px}.ck .tl b{display:block}
.ck tr.lk td{background:#f9fafb;color:#4b5563}
@media(max-width:1100px){.ck .lay{grid-template-columns:1fr}}
</style>
<style>.ck .fs td,.ck .fs th{font-size:12.5px;padding:5px 7px}.ck .fs td.c{max-width:210px;white-space:normal;text-align:left}.ck .fs tr.jh td{background:#eef2ff;font-weight:700;border-top:2px solid #c7d2fe}.ck .fs tr.jh td a{color:#1e3a8a}.ck .reg{max-height:70vh;overflow:auto}.ck .reg thead th{position:sticky;top:0;z-index:2}.ck .kp b{font-size:20px}</style>
<div class="ck">
<div class="kp">
<div><span>Jobs shown</span><b></b><span> need a look</span></div>
<div><span>Booked less than required</span><b class=""> jobs</b><span>0 yds to book</span></div>
<div><span>Still to come</span><b>0</b><span>yds booked, not received · —% received</span></div>
<div><span>In store</span><b>0</b><span>yds of these jobs</span></div>
<div><span>Issued to cutting</span><b>0</b><span>yds (old system)</span></div>
</div>
<div class="bx"><form class="g" method="get" style="--n:7;margin-top:0">
<div><label>Buyer</label><select name="buyer"><option value="">All buyers</option><option>PEPCO</option><option>Fashion Linq</option><option>Deltex</option><option>UCM Sportswear</option><option>Pearltex</option><option>Piazza Italia</option><option>Reliance</option><option>Pull&amp;Bear</option></select></div>
<div><label>Style</label><input name="style" placeholder="part of the style" value=""/></div>
<div><label>Job No</label><input name="job" placeholder="e.g. 25168024" value=""/></div>
<div><label>PO</label><input name="po" placeholder="part of the PO" value=""/></div>
<div><label>Colour</label><input name="color" placeholder="part of the colour" value=""/></div>
<div><label>Show</label><select name="only"><option value="">All jobs</option><option value="problem">Needs a look</option><option value="short">Booked less than required</option><option value="to_come">Fabric still to come</option><option value="open">Still cutting or fabric in store</option></select></div>
<div><label> </label><div style="display:flex;gap:6px"><button class="b k" style="flex:1">Show</button><a class="b" href="/Cutting/fabric-status" style="text-decoration:none">Clear</a></div></div>
</form><div class="hd" style="margin-top:8px"><span class="s" style="margin-left:auto">old-system figures as of — + ERP receives, rolls and cuts live</span></div>
<div class="reg"><table class="fs"><thead><tr><th>Colour / used place</th><th>Order pcs</th><th>Yds/dz</th><th>Required</th><th>Booked</th><th>Enough for pcs</th><th>Received</th><th>Rcv %</th><th>To come</th><th>Issued</th><th>In store</th><th>Rolls pass / hold / QC</th><th>Look at</th></tr></thead>
<tr><td class="a s" colspan="13">No job.</td></tr>
<tbody><tr><td>Navy</td><td>SG-26-1200</td><td>612</td><td>SG-26-1200</td><td>906</td><td>4,600</td><td>9,321</td><td>95.9%</td><td>789</td><td>4,902</td><td>464</td><td>24</td><td>35</td></tr><tr><td>White</td><td>SG-26-1213</td><td>164</td><td>SG-26-1213</td><td>508</td><td>8,721</td><td>8,429</td><td>90.4%</td><td>829</td><td>1,080</td><td>86</td><td>196</td><td>645</td></tr><tr><td>Red</td><td>SG-26-1226</td><td>411</td><td>SG-26-1226</td><td>873</td><td>8,294</td><td>3,093</td><td>82.5%</td><td>469</td><td>6,945</td><td>244</td><td>903</td><td>635</td></tr><tr><td>Red</td><td>SG-26-1239</td><td>87</td><td>SG-26-1239</td><td>379</td><td>5,894</td><td>9,155</td><td>61.5%</td><td>925</td><td>2,645</td><td>613</td><td>649</td><td>54</td></tr><tr><td>Navy</td><td>SG-26-1252</td><td>183</td><td>SG-26-1252</td><td>848</td><td>6,414</td><td>8,163</td><td>66.6%</td><td>489</td><td>6,855</td><td>372</td><td>331</td><td>16</td></tr><tr><td>White</td><td>SG-26-1265</td><td>603</td><td>SG-26-1265</td><td>505</td><td>5,968</td><td>4,212</td><td>52.9%</td><td>480</td><td>10,472</td><td>56</td><td>656</td><td>159</td></tr><tr><td>Navy</td><td>SG-26-1278</td><td>289</td><td>SG-26-1278</td><td>403</td><td>4,978</td><td>1,540</td><td>74.0%</td><td>278</td><td>6,346</td><td>592</td><td>597</td><td>550</td></tr><tr><td>Red</td><td>SG-26-1291</td><td>152</td><td>SG-26-1291</td><td>725</td><td>1,058</td><td>9,685</td><td>91.7%</td><td>107</td><td>3,764</td><td>802</td><td>446</td><td>658</td></tr><tr><td>Red</td><td>SG-26-1304</td><td>659</td><td>SG-26-1304</td><td>111</td><td>6,445</td><td>5,113</td><td>86.9%</td><td>253</td><td>2,812</td><td>707</td><td>83</td><td>321</td></tr><tr><td>White</td><td>SG-26-1317</td><td>767</td><td>SG-26-1317</td><td>381</td><td>8,837</td><td>10,907</td><td>62.8%</td><td>903</td><td>9,523</td><td>742</td><td>425</td><td>352</td></tr><tr><td>Black</td><td>SG-26-1330</td><td>731</td><td>SG-26-1330</td><td>355</td><td>11,506</td><td>5,795</td><td>90.9%</td><td>811</td><td>8,388</td><td>525</td><td>386</td><td>925</td></tr><tr><td>Navy</td><td>SG-26-1343</td><td>838</td><td>SG-26-1343</td><td>250</td><td>6,221</td><td>2,970</td><td>58.0%</td><td>17</td><td>11,500</td><td>474</td><td>424</td><td>466</td></tr></tbody></table></div>
<div class="note">Enough for pcs = booked yards ÷ yds/dz × 12 (red when below the order). Yds/dz = required ÷ colour pieces × 12. Metres are shown in yards; fabric by weight in its own unit. Issued = old system; ERP issues are on the job page.</div></div>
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
