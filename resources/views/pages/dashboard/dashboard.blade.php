@extends('layouts.app')

@section('title')
@verbatim
Dashboard · ST G-ERP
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



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Production Command Center</h1><small>01-Oct-2026 → 22-Dec-2026 · 39 days with data</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content">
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
<div class="dp">
<!-- ================= hero + filters ================= -->
<form class="dp-hero no-print" id="dashForm" method="get">
<div class="dp-hero-t">
<div>
<div class="dp-eyebrow">ST G-ERP · Live production</div>
<h2>01-Oct-2026 <span>→</span> 22-Dec-2026</h2>
<div class="dp-scope">
<span class="dp-tag">All floors</span>
<span class="dp-tag">All lines</span>
<span class="dp-tag ghost">vs 10-Jul → 30-Sep</span>
</div>
</div>
<div class="dp-hero-r">
<div class="dp-clock" id="dpClock">--:--</div>
<label class="dp-auto"><input id="dpAuto" type="checkbox"/> Auto-refresh 5 min</label>
</div>
</div>
<div class="dp-filters">
<div class="fld"><label>From</label><input name="from" type="date" value="2026-10-01"/></div>
<div class="fld"><label>To</label><input name="to" type="date" value="2026-12-22"/></div>
<div class="fld"><label>Factory</label>
<select name="factory" onchange="this.form.elements.floor.value=''; this.form.elements.line.value=''; this.form.submit()">
<option value="1">Shangu Apparels</option></select></div>
<div class="fld"><label>Floor</label>
<select name="floor" onchange="this.form.submit()"><option value="">All floors</option>
<option value="0">1st Floor</option><option value="1">2nd Floor</option><option value="2">3rd Floor</option></select></div>
<div class="fld"><label>Line</label>
<select name="line" onchange="this.form.submit()"><option value="">All lines</option>
<option value="0">2F-9</option><option value="1">2F-7</option><option value="2">2F-12</option><option value="3">2F-3</option><option value="4">1F-12</option><option value="5">1F-5</option><option value="6">2F-14</option><option value="7">2F-15</option><option value="8">2F-10</option><option value="9">2F-2</option><option value="10">2F-8</option><option value="11">2F-6</option><option value="12">3F-2</option><option value="13">2F-5</option><option value="14">2F-4</option><option value="15">1F-9</option><option value="16">3F-1</option><option value="17">1F-10</option><option value="18">1F-6</option><option value="19">1F-8</option><option value="20">1F-11</option><option value="21">1F-7</option><option value="22">1F-4</option><option value="23">1F-3</option></select></div>
<button class="btn btn-primary" type="submit">Apply</button>
<div class="presets">
<a class="chip" data-r="today">Today</a><a class="chip" data-r="yday">Yesterday</a><a class="chip" data-r="7">7 D</a>
<a class="chip" data-r="30">30 D</a><a class="chip" data-r="mtd">MTD</a><a class="chip" data-r="lm">Last month</a>
</div>
</div>
</form>
<!-- ================= KPI cards with sparkline + delta ================= -->
<div class="dp-kpis">
<div class="dp-kpi" style="--c:#2f6fed">
<div class="dp-kpi-top"><span>Output</span>
<em class="dp-delta down">▼ 0.6%</em>
</div>
<b class="dp-num" data-fmt="num" data-val="1097034">1,097,034</b>
<small>pcs</small>
<div class="dp-spark" data-color="#2f6fed" data-spark="[53, 69, 52, 50, 65, 83, 49, 53, 48, 85, 59, 85, 58, 76, 93, 56, 60, 70, 97, 83, 69, 101, 78, 85, 102, 88, 96, 74, 75, 100]"></div>
</div>
<div class="dp-kpi" style="--c:#64748b">
<div class="dp-kpi-top"><span>Target</span>
<em class="dp-delta up">▲ 4.9%</em>
</div>
<b class="dp-num" data-fmt="num" data-val="1505866">1,505,866</b>
<small>pcs</small>
<div class="dp-spark" data-color="#64748b" data-spark="[69, 71, 72, 62, 49, 54, 52, 94, 69, 96, 66, 81, 96, 63, 87, 56, 69, 90, 81, 68, 104, 95, 63, 111, 97, 84, 107, 72, 112, 85]"></div>
</div>
<div class="dp-kpi" style="--c:#f08c00">
<div class="dp-kpi-top"><span>Achievement</span>
<em class="dp-delta down">▼ 4.0 pp</em>
</div>
<b class="dp-num" data-fmt="pct" data-val="72.8">72.8%</b>
<small>output ÷ target</small>
<div class="dp-spark" data-color="#f08c00" data-spark="[73, 64, 52, 65, 93, 59, 80, 81, 97, 81, 71, 91, 66, 92, 104, 103, 68, 72, 83, 106, 74, 73, 95, 94, 86, 111, 67, 68, 118, 86]"></div>
</div>
<div class="dp-kpi" style="--c:#0e9f8e">
<div class="dp-kpi-top"><span>Efficiency</span>
<em class="dp-delta up">▲ 10.6 pp</em>
</div>
<b class="dp-num" data-fmt="pct" data-val="56.3">56.3%</b>
<small>earned ÷ available</small>
<div class="dp-spark" data-color="#0e9f8e" data-spark="[70, 57, 54, 87, 82, 67, 74, 93, 70, 72, 55, 65, 58, 67, 84, 67, 77, 70, 88, 98, 99, 61, 92, 104, 86, 106, 71, 109, 75, 93]"></div>
</div>
<div class="dp-kpi" style="--c:#7044e0">
<div class="dp-kpi-top"><span>CM Earned</span>
<em class="dp-delta down">▼ 10.5%</em>
</div>
<b class="dp-num" data-fmt="usd" data-val="1184494">$1,184,494</b>
<small>$ 0.041/min</small>
<div class="dp-spark" data-color="#7044e0" data-spark="[90, 86, 90, 55, 74, 56, 73, 97, 88, 70, 55, 97, 77, 82, 79, 102, 61, 103, 68, 69, 68, 62, 71, 100, 93, 106, 75, 106, 106, 99]"></div>
</div>
<div class="dp-kpi" style="--c:#94a3b8">
<div class="dp-kpi-top"><span>Cost</span>
<em class="dp-delta up">▼ 40.3%</em>
</div>
<b class="dp-num" data-fmt="usd" data-val="945703">$945,703</b>
<small>$ 0.033/min</small>
<div class="dp-spark" data-color="#94a3b8" data-spark="[82, 63, 51, 78, 79, 53, 47, 47, 94, 90, 56, 84, 99, 61, 81, 67, 69, 58, 74, 72, 78, 93, 77, 111, 101, 85, 82, 101, 94, 77]"></div>
</div>
<div class="dp-kpi" style="--c:#12a150">
<div class="dp-kpi-top"><span>Profit / Loss</span>
<em class="dp-delta up">▲ 191.9%</em>
</div>
<b class="dp-num" data-fmt="usd" data-val="238791">$238,791</b>
<small>CM earned − cost</small>
<div class="dp-spark" data-color="#12a150" data-spark="[43, 88, 64, 72, 86, 82, 79, 73, 80, 57, 84, 60, 85, 85, 55, 83, 105, 68, 96, 59, 109, 70, 73, 72, 94, 104, 112, 74, 103, 72]"></div>
</div>
<div class="dp-kpi" style="--c:#0f2747">
<div class="dp-kpi-top"><span>Avg Manpower</span>
</div>
<b class="dp-num" data-fmt="num" data-val="42">42</b>
<small>per line-day</small>
<div class="dp-spark" data-color="#0f2747" data-spark="[60, 84, 75, 76, 79, 75, 96, 96, 54, 84, 53, 66, 64, 70, 56, 104, 62, 89, 86, 94, 61, 109, 66, 91, 84, 104, 98, 105, 100, 81]"></div>
</div>
</div>
<!-- ================= pipeline + gauges ================= -->
<div class="dp-card">
<div class="dp-card-h"><h3>Production pipeline</h3><span class="dp-hint">flow in range · cumulative balance as of 22-Dec-2026</span></div>
<div class="dp-pipe">
<div class="dp-stage" style="--c:#2f6fed">
<span>Cutting</span><b>1,305,117</b>
<small>100% of cutting</small>
<i class="dp-meter"><i style="width:100.0%"></i></i>
</div>
<div class="dp-arrow"><span>Ready for input</span><b class="">83,038</b><i>➜</i></div>
<div class="dp-stage" style="--c:#7044e0">
<span>Input</span><b>1,198,375</b>
<small>92% of cutting</small>
<i class="dp-meter"><i style="width:91.82126966394584%"></i></i>
</div>
<div class="dp-arrow"><span>Sewing WIP</span><b class="">140,118</b><i>➜</i></div>
<div class="dp-stage" style="--c:#0e9f8e">
<span>Sewing</span><b>1,097,034</b>
<small>84% of cutting</small>
<i class="dp-meter"><i style="width:84.05637195745669%"></i></i>
</div>
<div class="dp-arrow"><span>Finishing backlog</span><b class="">214,632</b><i>➜</i></div>
<div class="dp-stage" style="--c:#d02b3c">
<span>Finishing</span><b>976,067</b>
<small>75% of cutting</small>
<i class="dp-meter"><i style="width:74.78770102603828%"></i></i>
</div>
</div>
</div>
<div class="dp-row r-pipe">
<div class="dp-card">
<div class="dp-card-h"><h3>Efficiency</h3><span class="dp-hint">earned ÷ available min</span></div>
<div class="ec" data-c="#0e9f8e" data-k="gauge" data-max="100" data-v="56.3" style="height:190px"></div>
</div>
<div class="dp-card">
<div class="dp-card-h"><h3>Achievement</h3><span class="dp-hint">output ÷ target</span></div>
<div class="ec" data-c="#f08c00" data-k="gauge" data-max="120" data-v="72.9" style="height:190px"></div>
</div>
<div class="dp-card dp-last">
<div class="dp-card-h"><h3>Latest day</h3><span class="dp-hint">16-Nov</span></div>
<div class="dp-last-g">
<div><span>Output</span><b>33,011</b></div>
<div><span>Target</span><b>53,579</b></div>
<div><span>Efficiency</span><b class="c-teal">64.6%</b></div>
<div><span>Achieve</span><b class="c-red">61.6%</b></div>
<div class="wide"><span>Profit / Loss</span><b class="pos">$9,802</b></div>
</div>
<a class="dp-link" href="/Reports/reports-floor-report?type=premium&floor=ALL&date=2026-11-16">Open efficiency report →</a>
</div>
</div>
<!-- ================= daily production combo ================= -->
<div class="dp-card">
<div class="dp-card-h"><h3>Daily production · target vs output · efficiency</h3>
<span class="dp-hint">click a day to open its Efficiency Report · drag the slider to zoom</span></div>
<div class="ec" data-k="combo" style="height:340px"></div>
</div>
<div class="dp-row r-2">
<div class="dp-card">
<div class="dp-card-h"><h3>Stage flow · cutting · input · sewing · finishing</h3>
<div class="dp-seg" data-target="stageChart"><button class="on" data-mode="bar" type="button">Bars</button><button data-mode="line" type="button">Lines</button><button data-mode="stack" type="button">Stacked</button></div></div>
<div class="ec" data-k="stage" id="stageChart" style="height:320px"></div>
</div>
<div class="dp-card">
<div class="dp-card-h"><h3>Profit / loss · daily &amp; cumulative</h3><span class="dp-hint">USD</span></div>
<div class="ec" data-k="pl" style="height:320px"></div>
</div>
</div>
<div class="dp-row r-2b">
<div class="dp-card">
<div class="dp-card-h"><h3>Line efficiency ranking</h3><span class="dp-hint">click a line to focus the dashboard on it</span></div>
<div class="ec" data-k="rank" style="height:578px"></div>
</div>
<div class="dp-col">
<div class="dp-card">
<div class="dp-card-h"><h3>Floor comparison</h3></div>
<div class="ec" data-k="floors" style="height:240px"></div>
</div>
<div class="dp-card">
<div class="dp-card-h"><h3>Buyer share of output</h3></div>
<div class="ec" data-k="donut" style="height:260px"></div>
</div>
</div>
</div>
<div class="dp-card">
<div class="dp-card-h"><h3>Efficiency heat-map · line × day</h3><span class="dp-hint">last 14 days of the range · darker green = higher efficiency</span></div>
<div class="ec" data-k="heat" style="height:570px"></div>
</div>
<div class="dp-row r-3">
<div class="dp-card">
<div class="dp-card-h"><h3>Hourly production curve</h3><span class="dp-hint">all days in range</span></div>
<div class="ec" data-k="hourly" style="height:260px"></div>
</div>
<div class="dp-card dp-lines">
<div class="dp-card-h"><h3>Top 5 lines</h3><span class="dp-hint">Efficiency ranking</span></div>
<table class="dp-tbl"><thead><tr><th>Line</th><th class="r">Eff</th><th class="r">Achieve</th><th class="r">Output</th></tr></thead><tbody>
<tr><td><b>2F-9</b></td><td class="r c-teal b">77.4%</td><td class="r c-red">75.5%</td><td class="r">61,845</td></tr><tr><td><b>2F-7</b></td><td class="r c-teal b">76.0%</td><td class="r c-red">77.3%</td><td class="r">44,979</td></tr><tr><td><b>2F-12</b></td><td class="r c-teal b">75.3%</td><td class="r c-red">81.5%</td><td class="r">44,525</td></tr><tr><td><b>2F-3</b></td><td class="r c-teal b">73.2%</td><td class="r c-red">77.0%</td><td class="r">61,705</td></tr><tr><td><b>1F-12</b></td><td class="r c-teal b">70.6%</td><td class="r c-red">83.1%</td><td class="r">55,482</td></tr>
</tbody></table>
<div class="dp-card-h sub"><h3>Bottom 5 lines</h3></div>
<table class="dp-tbl"><tbody>
<tr><td><b>1F-3</b></td><td class="r neg b">31.2%</td><td class="r c-red">69.1%</td><td class="r">4,806</td></tr><tr><td><b>1F-4</b></td><td class="r neg b">34.0%</td><td class="r c-red">69.2%</td><td class="r">38,095</td></tr><tr><td><b>1F-7</b></td><td class="r neg b">39.4%</td><td class="r c-red">62.9%</td><td class="r">31,549</td></tr><tr><td><b>1F-11</b></td><td class="r neg b">40.0%</td><td class="r c-red">68.4%</td><td class="r">34,693</td></tr><tr><td><b>1F-8</b></td><td class="r neg b">43.0%</td><td class="r c-red">62.0%</td><td class="r">26,550</td></tr>
</tbody></table>
</div>
<div class="dp-card dp-live">
<div class="dp-card-h"><h3>Live production alerts</h3><span class="dp-count">10</span></div>
<div class="dp-alerts">
<div class="dp-alert bad"><i></i>Line 2F-4: achievement 69.0% (output 34,200)</div>
<div class="dp-alert bad"><i></i>Line 1F-9: achievement 57.4% (output 30,006)</div>
<div class="dp-alert bad"><i></i>Line 3F-1: achievement 56.0% (output 28,400)</div>
<div class="dp-alert bad"><i></i>Line 1F-10: achievement 75.5% (output 52,805)</div>
<div class="dp-alert bad"><i></i>Line 1F-6: achievement 70.1% (output 38,048)</div>
<div class="dp-alert bad"><i></i>Line 1F-8: achievement 62.0% (output 26,550)</div>
<div class="dp-alert bad"><i></i>Line 1F-11: achievement 68.4% (output 34,693)</div>
<div class="dp-alert bad"><i></i>Line 1F-7: achievement 62.9% (output 31,549)</div>
<div class="dp-alert bad"><i></i>Line 1F-4: achievement 69.2% (output 38,095)</div>
<div class="dp-alert bad"><i></i>Line 1F-3: achievement 69.1% (output 4,806)</div>
</div>
</div>
</div>
<script id="dashData" type="application/json">{"kpis": [{"label": "Output", "val": 1097034, "fmt": "num", "unit": "pcs", "delta": -0.6, "pp": 0, "inverse": false, "c": "#2f6fed", "spark": [53, 69, 52, 50, 65, 83, 49, 53, 48, 85, 59, 85, 58, 76, 93, 56, 60, 70, 97, 83, 69, 101, 78, 85, 102, 88, 96, 74, 75, 100]}, {"label": "Target", "val": 1505866, "fmt": "num", "unit": "pcs", "delta": 4.9, "pp": 0, "inverse": false, "c": "#64748b", "spark": [69, 71, 72, 62, 49, 54, 52, 94, 69, 96, 66, 81, 96, 63, 87, 56, 69, 90, 81, 68, 104, 95, 63, 111, 97, 84, 107, 72, 112, 85]}, {"label": "Achievement", "val": 72.8, "fmt": "pct", "unit": "output \u00f7 target", "delta": -4, "pp": 1, "inverse": false, "c": "#f08c00", "spark": [73, 64, 52, 65, 93, 59, 80, 81, 97, 81, 71, 91, 66, 92, 104, 103, 68, 72, 83, 106, 74, 73, 95, 94, 86, 111, 67, 68, 118, 86]}, {"label": "Efficiency", "val": 56.3, "fmt": "pct", "unit": "earned \u00f7 available", "delta": 10.6, "pp": 1, "inverse": false, "c": "#0e9f8e", "spark": [70, 57, 54, 87, 82, 67, 74, 93, 70, 72, 55, 65, 58, 67, 84, 67, 77, 70, 88, 98, 99, 61, 92, 104, 86, 106, 71, 109, 75, 93]}, {"label": "CM Earned", "val": 1184494, "fmt": "usd", "unit": "$ 0.041/min", "delta": -10.5, "pp": 0, "inverse": false, "c": "#7044e0", "spark": [90, 86, 90, 55, 74, 56, 73, 97, 88, 70, 55, 97, 77, 82, 79, 102, 61, 103, 68, 69, 68, 62, 71, 100, 93, 106, 75, 106, 106, 99]}, {"label": "Cost", "val": 945703, "fmt": "usd", "unit": "$ 0.033/min", "delta": -40.3, "pp": 0, "inverse": true, "c": "#94a3b8", "spark": [82, 63, 51, 78, 79, 53, 47, 47, 94, 90, 56, 84, 99, 61, 81, 67, 69, 58, 74, 72, 78, 93, 77, 111, 101, 85, 82, 101, 94, 77]}, {"label": "Profit / Loss", "val": 238791, "fmt": "usd", "unit": "CM earned \u2212 cost", "delta": 191.9, "pp": 0, "inverse": false, "c": "#12a150", "spark": [43, 88, 64, 72, 86, 82, 79, 73, 80, 57, 84, 60, 85, 85, 55, 83, 105, 68, 96, 59, 109, 70, 73, 72, 94, 104, 112, 74, 103, 72]}, {"label": "Avg Manpower", "val": 42, "fmt": "num", "unit": "per line-day", "delta": null, "pp": 0, "inverse": false, "c": "#0f2747", "spark": [60, 84, 75, 76, 79, 75, 96, 96, 54, 84, 53, 66, 64, 70, 56, 104, 62, 89, 86, 94, 61, 109, 66, 91, 84, 104, 98, 105, 100, 81]}], "prev_label": "vs 10-Jul \u2192 30-Sep", "pipe": [{"name": "Cutting", "flow": 1305117, "c": "#2f6fed"}, {"name": "Input", "flow": 1198375, "c": "#7044e0"}, {"name": "Sewing", "flow": 1097034, "c": "#0e9f8e"}, {"name": "Finishing", "flow": 976067, "c": "#d02b3c"}], "wip": [{"name": "Ready for input", "v": 83038}, {"name": "Sewing WIP", "v": 140118}, {"name": "Finishing backlog", "v": 214632}], "eff_gauge": 56.3, "ach_gauge": 72.9, "last": {"label": "16-Nov", "date": "2026-11-16", "output": 33011, "target": 53579, "eff": 64.6, "ach": 61.6, "pl": 9802}, "daily": {"labels": ["1-Oct", "3-Oct", "4-Oct", "5-Oct", "6-Oct", "7-Oct", "8-Oct", "10-Oct", "11-Oct", "12-Oct", "13-Oct", "14-Oct", "15-Oct", "17-Oct", "18-Oct", "19-Oct", "20-Oct", "21-Oct", "22-Oct", "24-Oct", "25-Oct", "26-Oct", "27-Oct", "28-Oct", "29-Oct", "31-Oct", "1-Nov", "2-Nov", "3-Nov", "4-Nov", "5-Nov", "7-Nov", "8-Nov", "9-Nov", "10-Nov", "11-Nov", "12-Nov", "14-Nov", "15-Nov"], "dates": ["2026-10-01", "2026-10-03", "2026-10-04", "2026-10-05", "2026-10-06", "2026-10-07", "2026-10-08", "2026-10-10", "2026-10-11", "2026-10-12", "2026-10-13", "2026-10-14", "2026-10-15", "2026-10-17", "2026-10-18", "2026-10-19", "2026-10-20", "2026-10-21", "2026-10-22", "2026-10-24", "2026-10-25", "2026-10-26", "2026-10-27", "2026-10-28", "2026-10-29", "2026-10-31", "2026-11-01", "2026-11-02", "2026-11-03", "2026-11-04", "2026-11-05", "2026-11-07", "2026-11-08", "2026-11-09", "2026-11-10", "2026-11-11", "2026-11-12", "2026-11-14", "2026-11-15"], "target": [23152, 22485, 25234, 23145, 24093, 28639, 25771, 28745, 31274, 27725, 32156, 30508, 29807, 30954, 34552, 35175, 33072, 35221, 34743, 39264, 38977, 36734, 41632, 38764, 40328, 44025, 40506, 45477, 46296, 45499, 43406, 45561, 44881, 49810, 47090, 49122, 50933, 49431, 53429], "out": [15002, 15604, 20590, 15345, 18310, 22137, 18271, 21587, 19858, 17577, 21512, 23887, 21550, 21513, 26294, 25642, 22885, 28564, 27377, 26660, 29544, 27403, 34554, 30817, 27785, 37641, 26247, 32743, 37129, 29847, 31990, 28657, 35007, 39997, 35694, 40771, 35398, 38902, 40766], "ach": [64.8, 69.4, 81.6, 66.3, 76.0, 77.3, 70.9, 75.1, 63.5, 63.4, 66.9, 78.3, 72.3, 69.5, 76.1, 72.9, 69.2, 81.1, 78.8, 67.9, 75.8, 74.6, 83.0, 79.5, 68.9, 85.5, 64.8, 72.0, 80.2, 65.6, 73.7, 62.9, 78.0, 80.3, 75.8, 83.0, 69.5, 78.7, 76.3], "eff": [44.6, 44.2, 47.8, 49.2, 46.0, 48.1, 43.8, 49.5, 49.6, 52.9, 52.1, 48.3, 49.7, 52.5, 47.9, 51.9, 50.1, 50.3, 50.4, 56.6, 52.0, 53.5, 55.2, 59.6, 53.8, 57.3, 58.7, 61.9, 62.0, 62.9, 58.7, 60.4, 60.5, 65.2, 66.4, 60.5, 61.2, 62.2, 62.8], "pl": [-4000, -3100, -2200, -1300, -400, -1914, -687, -1554, -424, 454, 116, 1496, 3416, 4689, 4812, 6597, 7219, 7005, 7014, 10128, 10211, 11429, 12382, 13269, 11521, 13970, 15687, 15790, 15107, 15130, 15134, 15114, 13924, 15472, 16098, 15140, 13754, 14280, 13775], "pl_cum": [-4000, -7100, -9300, -10600, -11000, -12914, -13601, -15155, -15579, -15125, -15009, -13513, -10097, -5408, -596, 6001, 13220, 20225, 27239, 37367, 47578, 59007, 71389, 84658, 96179, 110149, 125836, 141626, 156733, 171863, 186997, 202111, 216035, 231507, 247605, 262745, 276499, 290779, 304554]}, "stage": {"labels": ["1-Oct", "3-Oct", "4-Oct", "5-Oct", "6-Oct", "7-Oct", "8-Oct", "10-Oct", "11-Oct", "12-Oct", "13-Oct", "14-Oct", "15-Oct", "17-Oct", "18-Oct", "19-Oct", "20-Oct", "21-Oct", "22-Oct", "24-Oct", "25-Oct", "26-Oct", "27-Oct", "28-Oct", "29-Oct", "31-Oct", "1-Nov", "2-Nov", "3-Nov", "4-Nov", "5-Nov", "7-Nov", "8-Nov", "9-Nov", "10-Nov", "11-Nov", "12-Nov", "14-Nov", "15-Nov"], "cut": [17852, 18568, 24502, 18260, 21788, 26343, 21742, 25688, 23631, 20916, 25599, 28425, 25644, 25600, 31289, 30513, 27233, 33991, 32578, 31725, 35157, 32609, 41119, 36672, 33064, 44792, 31233, 38964, 44183, 35517, 38068, 34101, 41658, 47596, 42475, 48517, 42123, 46293, 48511], "inp": [16352, 17008, 22443, 16726, 19957, 24129, 19915, 23529, 21645, 19158, 23448, 26036, 23489, 23449, 28660, 27949, 24944, 31134, 29840, 29059, 32202, 29869, 37663, 33590, 30285, 41028, 28609, 35689, 40470, 32533, 34869, 31236, 38157, 43596, 38906, 44440, 38583, 42403, 44434], "sew": [15002, 15604, 20590, 15345, 18310, 22137, 18271, 21587, 19858, 17577, 21512, 23887, 21550, 21513, 26294, 25642, 22885, 28564, 27377, 26660, 29544, 27403, 34554, 30817, 27785, 37641, 26247, 32743, 37129, 29847, 31990, 28657, 35007, 39997, 35694, 40771, 35398, 38902, 40766], "fin": [13351, 13887, 18325, 13657, 16295, 19701, 16261, 19212, 17673, 15643, 19145, 21259, 19179, 19146, 23401, 22821, 20367, 25421, 24365, 23727, 26294, 24388, 30753, 27427, 24728, 33500, 23359, 29141, 33044, 26563, 28471, 25504, 31156, 35597, 31767, 36286, 31504, 34622, 36281]}, "rank": [{"id": 0, "rank": 1, "line": "2F-9", "line_code": "2F-9", "eff": 77.4, "ach": 75.5, "out": 61845, "output": 61845, "pl": 10307}, {"id": 1, "rank": 2, "line": "2F-7", "line_code": "2F-7", "eff": 76.0, "ach": 77.3, "out": 44979, "output": 44979, "pl": 7496}, {"id": 2, "rank": 3, "line": "2F-12", "line_code": "2F-12", "eff": 75.3, "ach": 81.5, "out": 44525, "output": 44525, "pl": 7420}, {"id": 3, "rank": 4, "line": "2F-3", "line_code": "2F-3", "eff": 73.2, "ach": 77.0, "out": 61705, "output": 61705, "pl": 10284}, {"id": 4, "rank": 5, "line": "1F-12", "line_code": "1F-12", "eff": 70.6, "ach": 83.1, "out": 55482, "output": 55482, "pl": 9247}, {"id": 5, "rank": 6, "line": "1F-5", "line_code": "1F-5", "eff": 70.6, "ach": 79.8, "out": 55430, "output": 55430, "pl": 9238}, {"id": 6, "rank": 7, "line": "2F-14", "line_code": "2F-14", "eff": 69.3, "ach": 78.0, "out": 41200, "output": 41200, "pl": 6866}, {"id": 7, "rank": 8, "line": "2F-15", "line_code": "2F-15", "eff": 68.0, "ach": 76.0, "out": 39800, "output": 39800, "pl": 6633}, {"id": 8, "rank": 9, "line": "2F-10", "line_code": "2F-10", "eff": 62.4, "ach": 74.0, "out": 40110, "output": 40110, "pl": 6685}, {"id": 9, "rank": 10, "line": "2F-2", "line_code": "2F-2", "eff": 61.9, "ach": 73.0, "out": 38900, "output": 38900, "pl": 6483}, {"id": 10, "rank": 11, "line": "2F-8", "line_code": "2F-8", "eff": 58.7, "ach": 72.0, "out": 37200, "output": 37200, "pl": 6200}, {"id": 11, "rank": 12, "line": "2F-6", "line_code": "2F-6", "eff": 58.3, "ach": 71.0, "out": 36800, "output": 36800, "pl": 6133}, {"id": 12, "rank": 13, "line": "3F-2", "line_code": "3F-2", "eff": 58.1, "ach": 63.0, "out": 30100, "output": 30100, "pl": 5016}, {"id": 13, "rank": 14, "line": "2F-5", "line_code": "2F-5", "eff": 56.9, "ach": 70.0, "out": 35900, "output": 35900, "pl": 5983}, {"id": 14, "rank": 15, "line": "2F-4", "line_code": "2F-4", "eff": 52.9, "ach": 69.0, "out": 34200, "output": 34200, "pl": 5700}, {"id": 15, "rank": 16, "line": "1F-9", "line_code": "1F-9", "eff": 47.2, "ach": 57.4, "out": 30006, "output": 30006, "pl": 5001}, {"id": 16, "rank": 17, "line": "3F-1", "line_code": "3F-1", "eff": 46.4, "ach": 56.0, "out": 28400, "output": 28400, "pl": 4733}, {"id": 17, "rank": 18, "line": "1F-10", "line_code": "1F-10", "eff": 44.1, "ach": 75.5, "out": 52805, "output": 52805, "pl": 8800}, {"id": 18, "rank": 19, "line": "1F-6", "line_code": "1F-6", "eff": 43.7, "ach": 70.1, "out": 38048, "output": 38048, "pl": 6341}, {"id": 19, "rank": 20, "line": "1F-8", "line_code": "1F-8", "eff": 43.0, "ach": 62.0, "out": 26550, "output": 26550, "pl": 4425}, {"id": 20, "rank": 21, "line": "1F-11", "line_code": "1F-11", "eff": 40.0, "ach": 68.4, "out": 34693, "output": 34693, "pl": 5782}, {"id": 21, "rank": 22, "line": "1F-7", "line_code": "1F-7", "eff": 39.4, "ach": 62.9, "out": 31549, "output": 31549, "pl": 5258}, {"id": 22, "rank": 23, "line": "1F-4", "line_code": "1F-4", "eff": 34.0, "ach": 69.2, "out": 38095, "output": 38095, "pl": 6349}, {"id": 23, "rank": 24, "line": "1F-3", "line_code": "1F-3", "eff": 31.2, "ach": 69.1, "out": 4806, "output": 4806, "pl": 801}], "floors": [{"name": "1st Floor", "eff": 47.2, "ach": 70.88}, {"name": "2nd Floor", "eff": 63.19, "ach": 74.98}, {"name": "3rd Floor (Hanger)", "eff": 54.69, "ach": 59.58}], "donut": [{"name": "PEPCO (POLAND)", "value": 415000}, {"name": "FASHION LINQ", "value": 270000}, {"name": "DELTEX", "value": 92000}, {"name": "UCM SPORTSWEAR", "value": 88000}, {"name": "PEARLTEX GLOBAL", "value": 52000}, {"name": "PIAZZA ITALIA", "value": 35000}, {"name": "RELIANCE RETAIL", "value": 33000}, {"name": "PULL\u0026BEAR", "value": 22000}, {"name": "Others", "value": 90034}], "heat": {"lines": ["2F-9", "2F-7", "2F-12", "2F-3", "1F-12", "1F-5", "2F-14", "2F-15", "2F-10", "2F-2", "2F-8", "2F-6", "3F-2", "2F-5", "2F-4", "1F-9", "3F-1", "1F-10", "1F-6", "1F-8", "1F-11", "1F-7", "1F-4", "1F-3"], "dates": ["31-Oct", "1-Nov", "2-Nov", "3-Nov", "4-Nov", "5-Nov", "7-Nov", "8-Nov", "9-Nov", "10-Nov", "11-Nov", "12-Nov", "14-Nov", "15-Nov"], "iso": ["2026-10-31", "2026-11-01", "2026-11-02", "2026-11-03", "2026-11-04", "2026-11-05", "2026-11-07", "2026-11-08", "2026-11-09", "2026-11-10", "2026-11-11", "2026-11-12", "2026-11-14", "2026-11-15"], "data": [[0, 0, 79.7], [1, 0, 76.8], [2, 0, 77.8], [3, 0, 77.1], [4, 0, 82.7], [5, 0, 79.8], [6, 0, 81.9], [7, 0, 82.7], [8, 0, 74.5], [9, 0, 78.1], [10, 0, 82.7], [11, 0, 81.5], [12, 0, 73.0], [13, 0, 72.9], [0, 1, 75.3], [1, 1, 70.9], [2, 1, 72.9], [3, 1, 70.9], [4, 1, 78.0], [5, 1, 79.4], [6, 1, 80.8], [7, 1, 71.9], [8, 1, 78.6], [9, 1, 77.9], [10, 1, 71.7], [11, 1, 80.6], [12, 1, 81.6], [13, 1, 72.6], [0, 2, 80.7], [1, 2, 74.1], [2, 2, 75.1], [3, 2, 81.2], [4, 2, 79.3], [5, 2, 71.2], [6, 2, 74.5], [7, 2, 75.5], [8, 2, 73.4], [9, 2, 71.6], [10, 2, 73.1], [11, 2, 78.0], [12, 2, 69.5], [13, 2, 75.9], [0, 3, 72.5], [1, 3, 67.4], [2, 3, 71.2], [3, 3, 74.7], [4, 3, 73.3], [5, 3, 68.0], [6, 3, 79.0], [7, 3, 76.7], [8, 3, 78.9], [9, 3, 68.5], [10, 3, 70.4], [11, 3, 67.7], [12, 3, 76.5], [13, 3, 70.4], [0, 4, 66.2], [1, 4, 69.7], [2, 4, 75.5], [3, 4, 74.4], [4, 4, 67.7], [5, 4, 66.4], [6, 4, 75.6], [7, 4, 71.4], [8, 4, 73.0], [9, 4, 65.7], [10, 4, 65.3], [11, 4, 72.9], [12, 4, 69.7], [13, 4, 65.5], [0, 5, 75.9], [1, 5, 72.2], [2, 5, 74.2], [3, 5, 65.6], [4, 5, 74.9], [5, 5, 65.4], [6, 5, 75.0], [7, 5, 70.0], [8, 5, 68.7], [9, 5, 71.2], [10, 5, 75.7], [11, 5, 67.8], [12, 5, 66.2], [13, 5, 70.9], [0, 6, 66.2], [1, 6, 64.6], [2, 6, 65.2], [3, 6, 63.9], [4, 6, 65.7], [5, 6, 67.0], [6, 6, 67.0], [7, 6, 72.4], [8, 6, 66.8], [9, 6, 69.3], [10, 6, 65.4], [11, 6, 67.5], [12, 6, 63.5], [13, 6, 66.3], [0, 7, 62.2], [1, 7, 70.8], [2, 7, 68.6], [3, 7, 64.3], [4, 7, 67.7], [5, 7, 73.2], [6, 7, 63.3], [7, 7, 71.8], [8, 7, 67.2], [9, 7, 67.9], [10, 7, 72.0], [11, 7, 66.7], [12, 7, 68.1], [13, 7, 70.3], [0, 8, 68.2], [1, 8, 60.5], [2, 8, 66.4], [3, 8, 64.9], [4, 8, 64.0], [5, 8, 61.3], [6, 8, 60.6], [7, 8, 57.1], [8, 8, 58.0], [9, 8, 57.2], [10, 8, 65.3], [11, 8, 59.5], [12, 8, 58.4], [13, 8, 57.4], [0, 9, 66.0], [1, 9, 66.3], [2, 9, 63.9], [3, 9, 59.3], [4, 9, 58.8], [5, 9, 59.4], [6, 9, 61.4], [7, 9, 57.8], [8, 9, 61.2], [9, 9, 59.1], [10, 9, 67.4], [11, 9, 67.6], [12, 9, 62.5], [13, 9, 58.8], [0, 10, 64.3], [1, 10, 56.4], [2, 10, 57.0], [3, 10, 52.7], [4, 10, 57.3], [5, 10, 58.4], [6, 10, 58.7], [7, 10, 55.1], [8, 10, 58.8], [9, 10, 52.8], [10, 10, 55.9], [11, 10, 53.8], [12, 10, 57.5], [13, 10, 53.2], [0, 11, 52.6], [1, 11, 56.0], [2, 11, 55.1], [3, 11, 59.3], [4, 11, 58.7], [5, 11, 61.3], [6, 11, 60.2], [7, 11, 60.9], [8, 11, 62.8], [9, 11, 57.0], [10, 11, 56.2], [11, 11, 64.1], [12, 11, 54.1], [13, 11, 61.0], [0, 12, 59.8], [1, 12, 52.6], [2, 12, 62.1], [3, 12, 62.8], [4, 12, 59.6], [5, 12, 60.9], [6, 12, 61.8], [7, 12, 53.8], [8, 12, 58.4], [9, 12, 58.2], [10, 12, 62.1], [11, 12, 61.8], [12, 12, 62.0], [13, 12, 59.1], [0, 13, 61.6], [1, 13, 59.1], [2, 13, 59.2], [3, 13, 53.7], [4, 13, 51.3], [5, 13, 52.5], [6, 13, 55.2], [7, 13, 52.2], [8, 13, 60.9], [9, 13, 57.6], [10, 13, 58.4], [11, 13, 58.4], [12, 13, 59.1], [13, 13, 56.8], [0, 14, 46.9], [1, 14, 56.5], [2, 14, 55.9], [3, 14, 52.9], [4, 14, 53.3], [5, 14, 54.8], [6, 14, 47.7], [7, 14, 55.7], [8, 14, 49.9], [9, 14, 47.8], [10, 14, 50.1], [11, 14, 55.7], [12, 14, 49.4], [13, 14, 55.8], [0, 15, 52.9], [1, 15, 47.1], [2, 15, 45.8], [3, 15, 46.9], [4, 15, 49.4], [5, 15, 50.4], [6, 15, 48.6], [7, 15, 48.9], [8, 15, 42.1], [9, 15, 43.0], [10, 15, 44.2], [11, 15, 50.1], [12, 15, 44.9], [13, 15, 48.0], [0, 16, 40.5], [1, 16, 41.1], [2, 16, 43.6], [3, 16, 48.5], [4, 16, 48.7], [5, 16, 48.5], [6, 16, 43.9], [7, 16, 46.6], [8, 16, 46.0], [9, 16, 46.0], [10, 16, 41.8], [11, 16, 51.1], [12, 16, 42.8], [13, 16, 52.1], [0, 17, 49.3], [1, 17, 38.3], [2, 17, 43.6], [3, 17, 47.9], [4, 17, 49.7], [5, 17, 43.5], [6, 17, 41.3], [7, 17, 40.6], [8, 17, 49.4], [9, 17, 40.6], [10, 17, 45.1], [11, 17, 39.8], [12, 17, 44.4], [13, 17, 49.5], [0, 18, 39.3], [1, 18, 47.5], [2, 18, 43.8], [3, 18, 48.3], [4, 18, 46.1], [5, 18, 40.5], [6, 18, 48.5], [7, 18, 43.5], [8, 18, 38.0], [9, 18, 37.7], [10, 18, 43.6], [11, 18, 43.1], [12, 18, 41.3], [13, 18, 39.4], [0, 19, 41.1], [1, 19, 40.8], [2, 19, 47.1], [3, 19, 37.0], [4, 19, 46.0], [5, 19, 47.1], [6, 19, 38.4], [7, 19, 48.1], [8, 19, 45.6], [9, 19, 47.8], [10, 19, 40.5], [11, 19, 41.5], [12, 19, 41.7], [13, 19, 49.0], [0, 20, 41.1], [1, 20, 38.3], [2, 20, 39.1], [3, 20, 37.3], [4, 20, 34.6], [5, 20, 35.2], [6, 20, 44.0], [7, 20, 37.4], [8, 20, 45.2], [9, 20, 37.0], [10, 20, 37.2], [11, 20, 40.1], [12, 20, 36.3], [13, 20, 38.5], [0, 21, 44.9], [1, 21, 44.0], [2, 21, 43.1], [3, 21, 41.0], [4, 21, 44.4], [5, 21, 44.7], [6, 21, 40.0], [7, 21, 42.0], [8, 21, 34.0], [9, 21, 42.2], [10, 21, 38.8], [11, 21, 42.4], [12, 21, 41.1], [13, 21, 36.8], [0, 22, 28.6], [1, 22, 39.1], [2, 22, 29.5], [3, 22, 33.7], [4, 22, 32.1], [5, 22, 31.6], [6, 22, 36.9], [7, 22, 39.7], [8, 22, 31.1], [9, 22, 35.9], [10, 22, 31.6], [11, 22, 34.7], [12, 22, 32.7], [13, 22, 30.0], [0, 23, 27.1], [1, 23, 27.7], [2, 23, 36.1], [3, 23, 31.2], [4, 23, 27.8], [5, 23, 36.1], [6, 23, 37.2], [7, 23, 30.6], [8, 23, 26.9], [9, 23, 27.5], [10, 23, 26.3], [11, 23, 29.3], [12, 23, 26.3], [13, 23, 28.1]]}, "hourly": {"labels": ["8-9", "9-10", "10-11", "11-12", "12-1", "2-3", "3-4", "4-5", "5-6", "6-7"], "values": [310, 402, 438, 425, 330, 395, 441, 420, 360, 280]}}</script>
</div>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/itemprice.js"></script>
<script src="/assets/js/validate.js"></script>
<script src="/assets/js/rowtip.js"></script>
<script src="/assets/js/combo.js"></script>
<script src="/assets/js/neworders.js"></script>
<script src="/assets/js/delete-row.js"></script>
<script src="/assets/js/filters.js"></script>
<script src="/assets/js/vendor/echarts.min.js"></script>
<script src="/assets/js/report-charts.js"></script>
<script src="/assets/js/report-print.js"></script>
<script src="/assets/js/print-kit.js"></script>
<script src="/assets/js/history-edit.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/datepicker.js"></script>
<script src="/assets/js/date-nav.js"></script>
<script src="/assets/js/entry-modal.js"></script>
<script src="/assets/js/entry-clean.js"></script>
<script src="/assets/js/save-result.js"></script>
<script src="/assets/js/dash-pro.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
