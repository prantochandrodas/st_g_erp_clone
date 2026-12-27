@extends('layouts.app')

@section('title')
@verbatim
Hourly Production Dashboard · ST G-ERP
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
<link href="/assets/css/hourly-dash.css" rel="stylesheet"/>
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Hourly Production Dashboard</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="hd">
  <div class="hd-bar no-print">
    <div class="hd-fld hd-date"><label for="hd-date">Date</label>
      <div class="hd-step">
        <button type="button" data-step="-1" aria-label="Previous day">‹</button>
        <input type="date" id="hd-date" data-today-btn="1" value="2026-11-16">
        <button type="button" data-step="1" aria-label="Next day">›</button>
      </div>
      <button type="button" class="hd-today" id="hd-today">Today</button>
    </div>
    <label class="hd-fld hd-floor">Floor<select id="hd-floor"><option value="">All floors</option><option value="1">1st Floor</option><option value="2">2nd Floor</option></select></label>
    <div class="hd-seg" id="hd-metric" role="group" aria-label="Hour cell value">
      <button type="button" class="on" data-m="out">Output</button>
      <button type="button" data-m="eff">Efficiency %</button>
      <button type="button" data-m="pl">Profit / Loss</button>
    </div>
    <div class="hd-live" id="hd-live"><i></i><b id="hd-clock">16-11-2026</b><span id="hd-cur">full day · lunch 1-2 · demo data</span></div>
    <label class="hd-auto"><input type="checkbox" id="hd-auto" checked=""> Auto refresh (1 min)</label>
    <div class="hd-acts">
      <button type="button" class="hd-btn" id="hd-refresh">↻ Refresh</button>
      <button type="button" class="hd-btn" id="hd-print">Print / PDF</button>
    </div>
  </div>
  <div class="hd-kpis" data-kpi=""><div class="hd-kpi "><span>Output</span><b>21,650</b><small>Target 31,028</small></div>
<div class="hd-kpi "><span>Achievement</span><b>69.8%</b><small><span class="st-bad-t">✕ vs target</span></small></div>
<div class="hd-kpi "><span>Efficiency</span><b>63.6%</b><small>Target eff. 91.6%</small></div>
<div class="hd-kpi "><span>CM earned</span><b>$23,688.40</b><small>3,45,261 earned min</small></div>
<div class="hd-kpi "><span>Cost</span><b>$17,961.38</b><small>5,42,750 available min</small></div>
<div class="hd-kpi pos"><span>Profit / Loss</span><b>$5,727.02</b><small><span class="st-good-t">▲ profit</span></small></div>
<div class="hd-kpi "><span>Manpower</span><b>793</b><small>18 line(s) running</small></div>
<div class="hd-kpi neg"><span>Lines behind</span><b>15</b><small>below 90% of target</small></div></div>
<div class="hd-kpis" data-kpi="1" hidden=""><div class="hd-kpi "><span>Output</span><b>11,900</b><small>Target 15,065</small></div>
<div class="hd-kpi "><span>Achievement</span><b>79.0%</b><small><span class="st-bad-t">✕ vs target</span></small></div>
<div class="hd-kpi "><span>Efficiency</span><b>55.9%</b><small>Target eff. 71.7%</small></div>
<div class="hd-kpi "><span>CM earned</span><b>$13,105.50</b><small>1,84,589 earned min</small></div>
<div class="hd-kpi "><span>Cost</span><b>$10,930.94</b><small>3,30,323 available min</small></div>
<div class="hd-kpi pos"><span>Profit / Loss</span><b>$2,174.56</b><small><span class="st-good-t">▲ profit</span></small></div>
<div class="hd-kpi "><span>Manpower</span><b>481</b><small>10 line(s) running</small></div>
<div class="hd-kpi neg"><span>Lines behind</span><b>7</b><small>below 90% of target</small></div></div>
<div class="hd-kpis" data-kpi="2" hidden=""><div class="hd-kpi "><span>Output</span><b>9,750</b><small>Target 15,963</small></div>
<div class="hd-kpi "><span>Achievement</span><b>61.1%</b><small><span class="st-bad-t">✕ vs target</span></small></div>
<div class="hd-kpi "><span>Efficiency</span><b>75.6%</b><small>Target eff. 122.3%</small></div>
<div class="hd-kpi "><span>CM earned</span><b>$10,582.90</b><small>1,60,673 earned min</small></div>
<div class="hd-kpi "><span>Cost</span><b>$7,030.44</b><small>2,12,427 available min</small></div>
<div class="hd-kpi pos"><span>Profit / Loss</span><b>$3,552.46</b><small><span class="st-good-t">▲ profit</span></small></div>
<div class="hd-kpi "><span>Manpower</span><b>312</b><small>8 line(s) running</small></div>
<div class="hd-kpi neg"><span>Lines behind</span><b>8</b><small>below 90% of target</small></div></div>
  <section class="hd-card">
    <header><h3>Line wise · hour by hour</h3><div class="hd-legend" id="hd-legend"><span data-legend="out" ><span><i class="st-good"></i>✓ ≥ 100% of hour target</span><span><i class="st-warn"></i>! 90–99%</span><span><i class="st-bad"></i>✕ below 90%</span><span><i class="st-now"></i>current hour</span></span><span data-legend="pl" hidden=""><span><i class="st-good"></i>▲ profit</span> <span><i class="st-bad"></i>▼ loss</span></span></div></header>

    <div class="hd-note" id="hd-note" aria-live="polite"><b>Full day:</b> totals equal the Efficiency Report. <span class="warn">Hourly output not entered for line 1F-3, 1F-4, 1F-5, 1F-6, 1F-7, 1F-8, 1F-9, 1F-10, 1F-11, 1F-12, 2F-1, 2F-2, 2F-3, 2F-4, 2F-5, 2F-6, 2F-7, 2F-8 — their day total is used (Sewing entry → Show hourly).</span></div>
    <div class="hd-scroll"><table class="hd-t" id="hd-t"><thead><tr><th class="sl">Line</th><th class="sl2">Buyer · Style</th><th>SMV</th><th>MP</th><th>Tgt/hr</th><th>Tgt eff</th><th class="sm">Output</th><th class="sm">Target</th><th class="sm">Ach %</th><th class="sm">Eff %</th><th class="sm">CM $</th><th class="sm">Cost $</th><th class="sm last">P/L $</th><th class="hh">8-9</th><th class="hh">9-10</th><th class="hh">10-11</th><th class="hh">11-12</th><th class="hh">12-1</th><th class="hh al" title="after lunch break (1-2 · demo data)">2-3</th><th class="hh">3-4</th><th class="hh">4-5</th><th class="hh">5-6</th><th class="hh">6-7</th><th class="hh">7-8</th><th class="hh">8-9</th><th class="hh">9-10</th></tr>
</thead>
<tbody>
<tr class="fl" data-floor="1"><td colspan="26">1st Floor · 10 line(s)</td></tr>
<tr data-floor="1"><td class="sl bd">1F-3 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO089-SL</td><td class="num">8.88</td><td class="num">27</td><td class="num">100</td><td class="num">54.8%</td><td class="num bd">825</td><td class="num">1,111</td><td class="num st-bad"><span class="ic">✕</span>74.3%</td><td class="num bd">40.7%</td><td class="num">940.50</td><td class="num">595.80</td><td class="num bd last pos">344.70</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-4 <span class="tag">day total</span></td><td class="sl2"><span class="by">PIAZZA ITALIA S.P.A</span> 69122</td><td class="num">9.50</td><td class="num">46</td><td class="num">120</td><td class="num">41.3%</td><td class="num bd">925</td><td class="num">1,369</td><td class="num st-bad"><span class="ic">✕</span>67.6%</td><td class="num bd">27.9%</td><td class="num">1,110.00</td><td class="num">1,042.65</td><td class="num bd last pos">67.35</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-5 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO70-WI</td><td class="num">13.54</td><td class="num">51</td><td class="num">210</td><td class="num">92.9%</td><td class="num bd">1,925</td><td class="num">2,409</td><td class="num st-bad"><span class="ic">✕</span>79.9%</td><td class="num bd">74.3%</td><td class="num">1,809.50</td><td class="num">1,161.81</td><td class="num bd last pos">647.69</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-6 <span class="tag">day total</span></td><td class="sl2"><span class="by">DELTEX</span> 32774 _AV_L-DENIM PANT</td><td class="num">11.08</td><td class="num">45</td><td class="num">150</td><td class="num">61.6%</td><td class="num bd">1,525</td><td class="num">1,683</td><td class="num st-warn"><span class="ic">!</span>90.6%</td><td class="num bd">55.8%</td><td class="num">1,296.25</td><td class="num">1,002.93</td><td class="num bd last pos">293.32</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-7 <span class="tag">day total</span></td><td class="sl2"><span class="by">WEATHERPROOF</span> S27 70466</td><td class="num">21.20</td><td class="num">50</td><td class="num">50</td><td class="num">35.3%</td><td class="num bd">225</td><td class="num">570</td><td class="num st-bad"><span class="ic">✕</span>39.5%</td><td class="num bd">13.9%</td><td class="num">337.50</td><td class="num">1,132.02</td><td class="num bd last neg">−794.52</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-8 <span class="tag">day total</span></td><td class="sl2"><span class="by">(TAG) PIAZZA ITALIA S.P.A</span> SH040</td><td class="num">23.68</td><td class="num">51</td><td class="num">100</td><td class="num">77.4%</td><td class="num bd">1,025</td><td class="num">1,137</td><td class="num st-warn"><span class="ic">!</span>90.1%</td><td class="num bd">69.7%</td><td class="num">1,035.25</td><td class="num">1,151.88</td><td class="num bd last neg">−116.63</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-9 <span class="tag">day total</span></td><td class="sl2"><span class="by">UCM SPORTSWEAR SRL</span> PA054</td><td class="num">22.09</td><td class="num">54</td><td class="num">140</td><td class="num">95.5%</td><td class="num bd">1,275</td><td class="num">1,564</td><td class="num st-bad"><span class="ic">✕</span>81.5%</td><td class="num bd">77.8%</td><td class="num">1,963.50</td><td class="num">1,197.56</td><td class="num bd last pos">765.94</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-10 <span class="tag">day total</span></td><td class="sl2"><span class="by">PULL&amp;BEAR</span> 3660/518</td><td class="num">16.00</td><td class="num">54</td><td class="num">120</td><td class="num">59.3%</td><td class="num bd">1,225</td><td class="num">1,640</td><td class="num st-bad"><span class="ic">✕</span>74.7%</td><td class="num bd">44.3%</td><td class="num">1,225.00</td><td class="num">1,465.67</td><td class="num bd last neg">−240.67</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-11 <span class="tag">day total</span></td><td class="sl2"><span class="by">UCM SPORTSWEAR SRL</span> PA054</td><td class="num">22.09</td><td class="num">53</td><td class="num">130</td><td class="num">90.3%</td><td class="num bd">1,025</td><td class="num">1,444</td><td class="num st-bad"><span class="ic">✕</span>71.0%</td><td class="num bd">64.1%</td><td class="num">1,578.50</td><td class="num">1,169.75</td><td class="num bd last pos">408.75</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="1"><td class="sl bd">1F-12 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO70-WI</td><td class="num">13.54</td><td class="num">50</td><td class="num">210</td><td class="num">94.8%</td><td class="num bd">1,925</td><td class="num">2,138</td><td class="num st-warn"><span class="ic">!</span>90.0%</td><td class="num bd">85.3%</td><td class="num">1,809.50</td><td class="num">1,010.87</td><td class="num bd last pos">798.63</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr class="ft" data-floor="1"><td class="sl">1st Floor</td><td class="sl2">Floor total</td><td></td><td class="num">481</td><td></td><td class="num">71.7%</td><td class="num bd">11,900</td><td class="num">15,065</td><td class="num st-bad"><span class="ic">✕</span>79.0%</td><td class="num bd">55.9%</td><td class="num">13,105.50</td><td class="num">10,930.94</td><td class="num bd last pos">2,174.56</td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc   al"></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td></tr>
<tr class="fl" data-floor="2"><td colspan="26">2nd Floor · 8 line(s)</td></tr>
<tr data-floor="2"><td class="sl bd">2F-1 <span class="tag">day total</span></td><td class="sl2"><span class="by">(TAG) PIAZZA ITALIA S.P.A</span> 69118</td><td class="num">16.06</td><td class="num">30</td><td class="num">100</td><td class="num">89.2%</td><td class="num bd">725</td><td class="num">1,067</td><td class="num st-bad"><span class="ic">✕</span>67.9%</td><td class="num bd">60.6%</td><td class="num">812.00</td><td class="num">635.52</td><td class="num bd last pos">176.48</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-2 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO388-G</td><td class="num">17.72</td><td class="num">38</td><td class="num">180</td><td class="num">139.9%</td><td class="num bd">1,325</td><td class="num">2,122</td><td class="num st-bad"><span class="ic">✕</span>62.4%</td><td class="num bd">87.3%</td><td class="num">1,285.25</td><td class="num">889.73</td><td class="num bd last pos">395.52</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-3 <span class="tag">day total</span></td><td class="sl2"><span class="by">FASHION LINQ</span> CX80200R3</td><td class="num">16.77</td><td class="num">56</td><td class="num">300</td><td class="num">149.7%</td><td class="num bd">2,275</td><td class="num">3,756</td><td class="num st-bad"><span class="ic">✕</span>60.6%</td><td class="num bd">90.7%</td><td class="num">2,866.50</td><td class="num">1,392.19</td><td class="num bd last pos">1,474.31</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-4 <span class="tag">day total</span></td><td class="sl2"><span class="by">PULL&amp;BEAR</span> 3462/509</td><td class="num">16.84</td><td class="num">34</td><td class="num">150</td><td class="num">123.8%</td><td class="num bd">1,125</td><td class="num">1,677</td><td class="num st-bad"><span class="ic">✕</span>67.1%</td><td class="num bd">83.1%</td><td class="num">1,068.75</td><td class="num">754.68</td><td class="num bd last pos">314.07</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-5 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO386-SL</td><td class="num">13.27</td><td class="num">42</td><td class="num">220</td><td class="num">115.8%</td><td class="num bd">1,675</td><td class="num">2,629</td><td class="num st-bad"><span class="ic">✕</span>63.7%</td><td class="num bd">73.8%</td><td class="num">1,892.75</td><td class="num">996.97</td><td class="num bd last pos">895.78</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-6 <span class="tag">day total</span></td><td class="sl2"><span class="by">PETROL INDUSTRIES B.V.</span> M-1070</td><td class="num">18.00</td><td class="num">29</td><td class="num">100</td><td class="num">103.4%</td><td class="num bd">725</td><td class="num">1,103</td><td class="num st-bad"><span class="ic">✕</span>65.7%</td><td class="num bd">68.0%</td><td class="num">804.75</td><td class="num">635.52</td><td class="num bd last pos">169.23</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-7 <span class="tag">day total</span></td><td class="sl2"><span class="by">PEPCO (POLAND)</span> SS27LO388-W</td><td class="num">17.72</td><td class="num">45</td><td class="num">200</td><td class="num">131.3%</td><td class="num bd">1,570</td><td class="num">2,378</td><td class="num st-bad"><span class="ic">✕</span>66.0%</td><td class="num bd">86.7%</td><td class="num">1,522.90</td><td class="num">1,062.51</td><td class="num bd last pos">460.39</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr data-floor="2"><td class="sl bd">2F-8 <span class="tag">day total</span></td><td class="sl2"><span class="by">FASHION LINQ</span> GTSK8048</td><td class="num">16.23</td><td class="num">38</td><td class="num">140</td><td class="num">99.7%</td><td class="num bd">330</td><td class="num">1,231</td><td class="num st-bad"><span class="ic">✕</span>26.8%</td><td class="num bd">26.7%</td><td class="num">330.00</td><td class="num">663.32</td><td class="num bd last neg">−333.32</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc al na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td><td class="hc na">·</td></tr>
<tr class="ft" data-floor="2"><td class="sl">2nd Floor</td><td class="sl2">Floor total</td><td></td><td class="num">312</td><td></td><td class="num">122.3%</td><td class="num bd">9,750</td><td class="num">15,963</td><td class="num st-bad"><span class="ic">✕</span>61.1%</td><td class="num bd">75.6%</td><td class="num">10,582.90</td><td class="num">7,030.44</td><td class="num bd last pos">3,552.46</td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc   al"></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td></tr>
</tbody>
<tfoot><tr><td class="sl">Total</td><td class="sl2">Factory</td><td></td><td class="num">793</td><td></td><td class="num">91.6%</td><td class="num bd">21,650</td><td class="num">31,028</td><td class="num st-bad"><span class="ic">✕</span>69.8%</td><td class="num bd">63.6%</td><td class="num">23,688.40</td><td class="num">17,961.38</td><td class="num bd last pos">5,727.02</td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc   al"></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td><td class="hc  "></td></tr>
</tfoot><tbody id="hd-none" hidden="">
<tr><td colspan="26" class="empty">No sewing entry for this date yet.</td></tr>
</tbody>
</table></div>
  </section>
</div></main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
<script src="/assets/js/datepicker.js"></script>
<script src="/assets/js/hourly-pro.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
