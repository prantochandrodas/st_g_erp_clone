@extends('layouts.app')

@section('title')
@verbatim
SMV &amp; Bulletin Builder · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>SMV &amp; Bulletin Builder</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #2f6fed"><div style="font-size:12px;opacity:.65">Total records</div><b style="font-size:24px">426</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #12a150"><div style="font-size:12px;opacity:.65">Approved / Done</div><b style="font-size:24px">67</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #f08c00"><div style="font-size:12px;opacity:.65">Pending</div><b style="font-size:24px">8</b></div><div class="card" style="padding:14px 18px;flex:1;min-width:170px;border-top:3px solid #7044e0"><div style="font-size:12px;opacity:.65">This month</div><b style="font-size:24px">13,373</b></div></div>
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
#ieRoot{--ink:#0f172a;--mut:#64748b;--ln:#e2e8f0;--acc:#1e3a8a;font-size:13px;color:var(--ink)}
#ieRoot .tb{display:flex;gap:4px;border-bottom:1px solid var(--ln);margin-bottom:14px}
#ieRoot .tbb{border:0;background:none;padding:9px 12px;font:600 13px inherit;color:var(--mut);cursor:pointer;border-bottom:2px solid transparent}
#ieRoot .tbb.on{color:var(--ink);border-bottom-color:var(--acc)}
#ieRoot .hd2{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:12px}
#ieRoot .h1{font-size:18px;font-weight:800}#ieRoot .sb{color:var(--mut);max-width:620px;line-height:1.45;margin-top:2px}
#ieRoot .row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#ieRoot .inp{height:32px;border:1px solid #cfd8e6;border-radius:7px;padding:0 8px;font:13px inherit;background:#fff}
#ieRoot .inp.n{text-align:right}
#ieRoot .pb{white-space:nowrap;height:34px;padding:0 14px;border-radius:8px;border:0;background:var(--ink);color:#fff;font-weight:700;cursor:pointer}
#ieRoot .pb.s{background:#fff;color:var(--ink);border:1px solid #cfd8e6}
#ieRoot .lb{border:1px solid #cfd8e6;background:#fff;border-radius:6px;padding:3px 8px;cursor:pointer;font-size:12px;margin:0 1px}
#ieRoot .lb.b{color:#1d4ed8;border-color:#93c5fd}#ieRoot .lb.x{color:#b42318}
#ieRoot .seg{display:inline-flex;border:1px solid #cfd8e6;border-radius:8px;overflow:hidden}
#ieRoot .sg{border:0;background:#fff;padding:6px 10px;cursor:pointer;font-size:12px;border-right:1px solid #eef2f7}#ieRoot .sg.on{background:var(--acc);color:#fff}
#ieRoot .pn{background:#fff;border:1px solid var(--ln);border-radius:12px;padding:12px;margin-bottom:12px;min-width:0}
#ieRoot .pnh{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;gap:8px}
#ieRoot .two{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(280px,1fr);gap:12px;align-items:start}
#ieRoot .tw{overflow:auto}
#ieRoot .tt{width:100%;border-collapse:collapse}#ieRoot .tt th{font-size:11.5px;color:var(--mut);text-align:left;padding:6px;border-bottom:1px solid var(--ln);white-space:nowrap}
#ieRoot .tt td{padding:6px;border-bottom:1px solid #f1f5f9;vertical-align:top}#ieRoot .tt .r{text-align:right}#ieRoot .tt tr.sel td{background:#eef2ff}
#ieRoot .tt .ac{white-space:nowrap;text-align:right}
#ieRoot .mu{color:var(--mut);font-size:12px}#ieRoot .em{color:var(--mut);padding:18px;text-align:center}#ieRoot .ld{padding:24px;color:var(--mut)}
#ieRoot .kg{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:12px}
#ieRoot .kc{background:#fff;border:1px solid var(--ln);border-radius:10px;padding:10px 12px;display:flex;flex-direction:column}
#ieRoot .kl{color:var(--mut);font-size:12px}#ieRoot .kv{font-size:20px;font-weight:800;margin:2px 0}#ieRoot .ks{color:var(--mut);font-size:11.5px}
#ieRoot .kv.b{color:#1d4ed8}#ieRoot .kv.g{color:#147a3d}#ieRoot .kv.a{color:#b45309}#ieRoot .kv.r{color:#b42318}
#ieRoot .pl{display:inline-block;border-radius:999px;padding:1px 8px;font-size:11.5px;font-weight:700;background:#f1f5f9;color:#334155}
#ieRoot .pl.b{background:#dbeafe;color:#1e40af}#ieRoot .pl.g{background:#dcfce7;color:#166534}#ieRoot .pl.a{background:#fef3c7;color:#92400e}#ieRoot .pl.r{background:#fee2e2;color:#991b1b}
.fz-ov{position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:5000;display:flex;align-items:center;justify-content:center;padding:16px}
.fz-md{background:#fff;border-radius:14px;width:620px;max-width:100%;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 30px 80px rgba(0,0,0,.3)}
.fz-md.wide{width:880px}.fz-h{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #eef2f7;font-size:15px}
.fz-x{border:0;background:none;font-size:22px;cursor:pointer;color:#64748b}.fz-b{padding:14px 16px;overflow:auto}
.fz-f{display:flex;justify-content:flex-end;gap:8px;padding:10px 16px;border-top:1px solid #eef2f7}
.fz-btn{height:34px;padding:0 14px;border-radius:8px;border:1px solid #cfd8e6;background:#fff;cursor:pointer;font-weight:600}.fz-btn.pri{background:#0f172a;color:#fff;border-color:#0f172a}
.fz-form{display:flex;flex-wrap:wrap;gap:0 18px}.fz-col{flex:1 1 240px;min-width:0}.fz-col.full{flex-basis:100%}.fz-sec{flex-basis:100%;height:6px}
.fz-fld{display:block;margin-bottom:10px}.fz-fld span{display:block;font-size:12px;color:#475569;font-weight:600;margin-bottom:3px}
.fz-fld input,.fz-fld select,.fz-fld textarea{width:100%;box-sizing:border-box;border:1px solid #cfd8e6;border-radius:7px;padding:7px 9px;font:13px inherit}
.fz-fld .bad{border-color:#dc2626}.fz-fld small{color:#64748b;font-size:11.5px}
.fz-toast{position:fixed;right:20px;bottom:20px;background:#0f172a;color:#fff;padding:10px 14px;border-radius:10px;z-index:5001}.fz-toast.green{background:#166534}
@media(max-width:900px){#ieRoot .two{grid-template-columns:1fr!important}}
</style>
<div id="ieRoot"><div id="asHost"><div class="ld">Loading…</div></div></div>
<div class="card"><h3 style="padding:12px 16px;margin:0">SMV &amp; Bulletin Builder — list</h3><div class="tablewrap"><table class="grid compact"><thead><tr><th>#</th><th>Date</th><th>Ref No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead><tbody><tr><td>1</td><td>09-Dec-2026</td><td>SG-26-1200</td><td>Fashion Linq</td><td>ST-4100</td><td>Poly Bag</td><td>10,062</td><td>15,831.00</td><td>Approved</td></tr><tr><td>2</td><td>03-Dec-2026</td><td>SG-26-1213</td><td>Pearltex</td><td>ST-4107</td><td>Single Jersey 160 GSM</td><td>4,896</td><td>9,724.00</td><td>Running</td></tr><tr><td>3</td><td>12-Dec-2026</td><td>SG-26-1226</td><td>Deltex</td><td>ST-4114</td><td>Rib 1x1</td><td>6,551</td><td>17,691.00</td><td>Running</td></tr><tr><td>4</td><td>12-Dec-2026</td><td>SG-26-1239</td><td>Deltex</td><td>ST-4121</td><td>Poly Bag</td><td>11,365</td><td>8,505.00</td><td>Pending</td></tr><tr><td>5</td><td>06-Dec-2026</td><td>SG-26-1252</td><td>Pearltex</td><td>ST-4128</td><td>Zipper</td><td>992</td><td>15,878.00</td><td>Pending</td></tr><tr><td>6</td><td>08-Dec-2026</td><td>SG-26-1265</td><td>Reliance</td><td>ST-4135</td><td>Sewing Thread</td><td>4,446</td><td>43,236.00</td><td>Completed</td></tr><tr><td>7</td><td>09-Dec-2026</td><td>SG-26-1278</td><td>PEPCO</td><td>ST-4142</td><td>Single Jersey 160 GSM</td><td>2,131</td><td>44,692.00</td><td>Completed</td></tr><tr><td>8</td><td>12-Dec-2026</td><td>SG-26-1291</td><td>UCM Sportswear</td><td>ST-4149</td><td>Sewing Thread</td><td>981</td><td>32,171.00</td><td>Completed</td></tr><tr><td>9</td><td>16-Dec-2026</td><td>SG-26-1304</td><td>Fashion Linq</td><td>ST-4156</td><td>Single Jersey 160 GSM</td><td>8,035</td><td>37,592.00</td><td>Completed</td></tr><tr><td>10</td><td>03-Dec-2026</td><td>SG-26-1317</td><td>Reliance</td><td>ST-4163</td><td>Single Jersey 160 GSM</td><td>8,445</td><td>32,625.00</td><td>Pending</td></tr><tr><td>11</td><td>08-Dec-2026</td><td>SG-26-1330</td><td>Reliance</td><td>ST-4170</td><td>Zipper</td><td>1,494</td><td>8,953.00</td><td>Pending</td></tr><tr><td>12</td><td>03-Dec-2026</td><td>SG-26-1343</td><td>Pearltex</td><td>ST-4177</td><td>Sewing Thread</td><td>7,773</td><td>31,947.00</td><td>Pending</td></tr></tbody></table></div></div></main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script>
window.IE_USER = "System Administrator";
window.root_element = document.getElementById('ieRoot');
</script>
<script>
(async function () {
  try { const r = await fetch('/ie/tools/api', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: '{"method":"can_write"}' });
        window.IE_CANW = (await r.json()).message || {}; } catch (e) { window.IE_CANW = {}; }
  for (const src of ['/assets/js/ie/fshim.js', '/assets/js/ie/as.js']) {
    await new Promise((ok) => { const s = document.createElement('script'); s.src = src + '?v=1'; s.onload = ok; s.onerror = ok; document.body.appendChild(s); });
  }
})();
</script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
