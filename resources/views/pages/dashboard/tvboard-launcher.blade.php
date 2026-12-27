@extends('layouts.app')

@section('title')
@verbatim
TV Dashboard · ST G-ERP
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
<link href="/assets/css/tv-dash.css" rel="stylesheet"/>
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
<link href="/assets/css/tv-pro.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>TV Dashboard</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="tv"><aside class="tv-aside"><nav class="tv-card tv-tree" aria-label="Factory and floor"><div><button type="button" data-f="0" data-l="-1" class="tv-fac on">Farseeing</button><button type="button" data-f="0" data-l="0" class="">1st Floor</button><button type="button" data-f="0" data-l="1" class="">2nd Floor</button><button type="button" data-f="0" data-l="2" class="">3rd Floor (Hanger)</button></div>
<div><button type="button" data-f="1" data-l="-1" class="tv-fac">Voyager</button><button type="button" data-f="1" data-l="0" class="">VAL</button></div></nav><details class="tv-card tv-cal" open=""><summary>Calendar</summary><div><div class="tv-month"><button type="button" data-m="-1" aria-label="Previous month">‹</button><strong>November 2026</strong><button type="button" data-m="1" aria-label="Next month">›</button></div>
<div class="tv-days"></div><p class="tv-key"><i></i>data ache · <u>aj</u></p></div></details></aside>
    <section class="tv-main"><div class="tv-tools"><h3>Farseeing · All floors</h3><button type="button" class="tv-btn" data-s="-1">‹ Back</button><input type="date" class="tv-date" value="2026-11-16" data-today-btn="1" aria-label="Date"><button type="button" class="tv-today" data-a="today">Today</button><button type="button" class="tv-btn" data-s="1">Next ›</button><button type="button" class="tv-btn" data-a="today">Today</button>
      <span class="tv-badge">Past date · 16-11-2026</span>
      <span class="tv-gap"></span><button type="button" class="tv-btn" data-a="copy">Copy TV link</button><button type="button" class="tv-btn" data-a="full">Open full screen</button></div>
<div class="tv-screen"><div class="tv-board"><header class="tv-top"><div class="tv-co"><h2>Farseeing Knit Composite Ltd.</h2><small>Hourly Production Dashboard · 2026-11-16 · WIP = line input − line output of its style</small></div>
      <div class="tv-kpis" data-kpi="-1"><div><span>Lines</span><strong class="">27</strong></div>
<div><span>Manpower</span><strong class="">1,160</strong></div>
<div><span>Output</span><strong class="">33,011</strong></div>
<div><span>Target till now</span><strong class="">53,581</strong></div>
<div><span>Day target</span><strong class="">—</strong></div>
<div><span>Ach% now</span><strong class="tv-low">61.6%</strong></div>
<div><span>Efficiency</span><strong class="">64.6%</strong></div>
<div><span>Profit / Loss ($)</span><strong class="tv-ok">9,803</strong></div>
<div><span>Lines behind (&lt;90%)</span><strong class="tv-low">24</strong></div>
<div><span>Line WIP</span><strong class="">93,495</strong></div></div>
<div class="tv-kpis" data-kpi="0" hidden=""><div><span>Lines</span><strong class="">10</strong></div>
<div><span>Manpower</span><strong class="">481</strong></div>
<div><span>Output</span><strong class="">11,900</strong></div>
<div><span>Target till now</span><strong class="">15,065</strong></div>
<div><span>Day target</span><strong class="">—</strong></div>
<div><span>Ach% now</span><strong class="tv-low">79.0%</strong></div>
<div><span>Efficiency</span><strong class="">55.9%</strong></div>
<div><span>Profit / Loss ($)</span><strong class="tv-ok">2,175</strong></div>
<div><span>Lines behind (&lt;90%)</span><strong class="tv-low">7</strong></div>
<div><span>Line WIP</span><strong class="">28,957</strong></div></div>
<div class="tv-kpis" data-kpi="1" hidden=""><div><span>Lines</span><strong class="">15</strong></div>
<div><span>Manpower</span><strong class="">612</strong></div>
<div><span>Output</span><strong class="">18,651</strong></div>
<div><span>Target till now</span><strong class="">34,337</strong></div>
<div><span>Day target</span><strong class="">—</strong></div>
<div><span>Ach% now</span><strong class="tv-low">54.3%</strong></div>
<div><span>Efficiency</span><strong class="">72.8%</strong></div>
<div><span>Profit / Loss ($)</span><strong class="tv-ok">6,208</strong></div>
<div><span>Lines behind (&lt;90%)</span><strong class="tv-low">15</strong></div>
<div><span>Line WIP</span><strong class="">59,158</strong></div></div>
<div class="tv-kpis" data-kpi="2" hidden=""><div><span>Lines</span><strong class="">2</strong></div>
<div><span>Manpower</span><strong class="">67</strong></div>
<div><span>Output</span><strong class="">2,460</strong></div>
<div><span>Target till now</span><strong class="">4,179</strong></div>
<div><span>Day target</span><strong class="">—</strong></div>
<div><span>Ach% now</span><strong class="tv-low">58.9%</strong></div>
<div><span>Efficiency</span><strong class="">51.3%</strong></div>
<div><span>Profit / Loss ($)</span><strong class="tv-ok">1,420</strong></div>
<div><span>Lines behind (&lt;90%)</span><strong class="tv-low">2</strong></div>
<div><span>Line WIP</span><strong class="">5,380</strong></div></div>
      <div class="tv-clock"><time>05:18</time><small>Updated 05:18</small></div></header>
<div class="tv-scroll"><table class="tv-t"><thead><tr><th>Line</th><th>Buyer / Style</th><th>SMV</th><th>MP</th><th>Tgt/hr</th><th>8-9</th><th>9-10</th><th>10-11</th><th>11-12</th><th>12-1</th><th>2-3</th><th>3-4</th><th>4-5</th><th>5-6</th><th>6-7</th><th>Output</th><th>Target</th><th>Ach%</th><th>Eff%</th><th>P/L $</th><th>WIP</th></tr>
</thead>
<tbody data-floor="0">
<tr class="tv-floor"><td colspan="21">1st Floor</td></tr>
<tr class="tv-idle"><td>1F-1</td><td colspan="20"></td></tr>
<tr class="tv-idle"><td>1F-2</td><td colspan="20"></td></tr>
<tr><td>1F-3</td><td>PEPCO (POLAND) · SS27LO089-SL</td><td>8.88</td><td>27</td><td>100</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">825</td><td>1,111</td>
      <td class="tv-low">74.3</td><td>40.7</td><td class="tv-ok">345</td><td class="tv-strong">694</td></tr>
<tr><td>1F-4</td><td>PIAZZA ITALIA S.P.A · 69122</td><td>9.50</td><td>46</td><td>120</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">925</td><td>1,369</td>
      <td class="tv-low">67.6</td><td>27.9</td><td class="tv-ok">67</td><td class="tv-strong">7,745</td></tr>
<tr><td>1F-5</td><td>PEPCO (POLAND) · SS27LO70-WINETESTING</td><td>13.54</td><td>51</td><td>210</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,925</td><td>2,409</td>
      <td class="tv-low">79.9</td><td>74.3</td><td class="tv-ok">648</td><td class="tv-strong">9,041</td></tr>
<tr><td>1F-6</td><td>DELTEX · 32774 _AV_L-DENIM PANTS (TENCIL)</td><td>11.08</td><td>45</td><td>150</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,525</td><td>1,683</td>
      <td class="tv-mid">90.6</td><td>55.8</td><td class="tv-ok">293</td><td class="tv-strong">215</td></tr>
<tr><td>1F-7</td><td>WEATHERPROOF · S27 70466</td><td>21.20</td><td>50</td><td>50</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">225</td><td>570</td>
      <td class="tv-low">39.5</td><td>13.9</td><td class="tv-low">-795</td><td class="tv-strong">1,179</td></tr>
<tr><td>1F-8</td><td>(TAG) PIAZZA ITALIA S.P.A · SH040</td><td>23.68</td><td>51</td><td>100</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,025</td><td>1,137</td>
      <td class="tv-mid">90.1</td><td>69.7</td><td class="tv-low">-117</td><td class="tv-strong">5,333</td></tr>
<tr><td>1F-9</td><td>UCM SPORTSWEAR SRL · PA054 SHORT PANT</td><td>22.09</td><td>54</td><td>140</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,275</td><td>1,564</td>
      <td class="tv-low">81.5</td><td>77.8</td><td class="tv-ok">766</td><td class="tv-strong">1,436</td></tr>
<tr><td>1F-10</td><td>PULL&amp;BEAR · 3660/518</td><td>16.00</td><td>54</td><td>120</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,225</td><td>1,640</td>
      <td class="tv-low">74.7</td><td>44.3</td><td class="tv-low">-241</td><td class="tv-strong">843</td></tr>
<tr><td>1F-11</td><td>UCM SPORTSWEAR SRL · PA054 SHORT PANT</td><td>22.09</td><td>53</td><td>130</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,025</td><td>1,444</td>
      <td class="tv-low">71.0</td><td>64.1</td><td class="tv-ok">409</td><td class="tv-strong">1,822</td></tr>
<tr><td>1F-12</td><td>PEPCO (POLAND) · SS27LO70-WINETESTING</td><td>13.54</td><td>50</td><td>210</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,925</td><td>2,138</td>
      <td class="tv-mid">90.0</td><td>85.3</td><td class="tv-ok">799</td><td class="tv-strong">649</td></tr>
<tr class="tv-sub"><td colspan="2">1st Floor total</td><td>16.16</td><td>481</td><td>1,330</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>11,900</td><td>15,065</td><td>79.0</td><td>55.9</td><td>2,175</td><td>28,957</td></tr>
</tbody>
<tbody data-floor="1">
<tr class="tv-floor"><td colspan="21">2nd Floor</td></tr>
<tr><td>2F-1</td><td>(TAG) PIAZZA ITALIA S.P.A · 69118</td><td>16.06</td><td>30</td><td>100</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">725</td><td>1,067</td>
      <td class="tv-low">67.9</td><td>60.6</td><td class="tv-ok">176</td><td class="tv-strong">2,735</td></tr>
<tr><td>2F-2</td><td>PEPCO (POLAND) · SS27LO388-GRANADA SKY</td><td>17.72</td><td>38</td><td>180</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,325</td><td>2,122</td>
      <td class="tv-low">62.4</td><td>87.3</td><td class="tv-ok">396</td><td class="tv-strong">4,450</td></tr>
<tr><td>2F-3</td><td>FASHION LINQ · CX80200R3</td><td>16.77</td><td>56</td><td>300</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">2,275</td><td>3,756</td>
      <td class="tv-low">60.6</td><td>90.7</td><td class="tv-ok">1,474</td><td class="tv-strong">3,519</td></tr>
<tr><td>2F-4</td><td>PULL&amp;BEAR · 3462/509</td><td>16.84</td><td>34</td><td>150</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,125</td><td>1,677</td>
      <td class="tv-low">67.1</td><td>83.1</td><td class="tv-ok">314</td><td class="tv-strong">5,555</td></tr>
<tr><td>2F-5</td><td>PEPCO (POLAND) · SS27LO386-SL</td><td>13.27</td><td>42</td><td>220</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,675</td><td>2,629</td>
      <td class="tv-low">63.7</td><td>73.8</td><td class="tv-ok">896</td><td class="tv-strong">3,683</td></tr>
<tr><td>2F-6</td><td>PETROL INDUSTRIES B.V. · M-1070-SIS419</td><td>18.00</td><td>29</td><td>100</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">725</td><td>1,103</td>
      <td class="tv-low">65.7</td><td>68.0</td><td class="tv-ok">169</td><td class="tv-strong">684</td></tr>
<tr><td>2F-7</td><td>PEPCO (POLAND) · SS27LO388-WINETESTING</td><td>17.72</td><td>45</td><td>200</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,570</td><td>2,378</td>
      <td class="tv-low">66.0</td><td>86.7</td><td class="tv-ok">460</td><td class="tv-strong">16,430</td></tr>
<tr><td>2F-8</td><td>FASHION LINQ · GTSK8048</td><td>16.23</td><td>38</td><td>140</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">330</td><td>1,231</td>
      <td class="tv-low">26.8</td><td>26.7</td><td class="tv-low">-333</td><td class="tv-strong">898</td></tr>
<tr><td>2F-9</td><td>FASHION LINQ · CX80200R3</td><td>16.77</td><td>55</td><td>300</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">2,275</td><td>3,681</td>
      <td class="tv-low">61.8</td><td>94.2</td><td class="tv-ok">1,526</td><td class="tv-strong">3,922</td></tr>
<tr><td>2F-10</td><td>SOL CO. · 816-00 / 817-04</td><td>21.00</td><td>33</td><td>280</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1</td><td>2,579</td>
      <td class="tv-low">0.0</td><td>0.1</td><td class="tv-low">-602</td><td class="tv-strong">611</td></tr>
<tr><td>2F-11</td><td>(TAG) PIAZZA ITALIA S.P.A · 69118</td><td>16.06</td><td>44</td><td>150</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,125</td><td>1,688</td>
      <td class="tv-low">66.6</td><td>60.8</td><td class="tv-ok">277</td><td class="tv-strong">1,465</td></tr>
<tr><td>2F-12</td><td>PEPCO (POLAND) · SS27LO388-GRANADA SKY</td><td>17.72</td><td>46</td><td>250</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,625</td><td>2,870</td>
      <td class="tv-low">56.6</td><td>90.9</td><td class="tv-ok">528</td><td class="tv-strong">6,275</td></tr>
<tr><td>2F-13</td><td>(TAG) PIAZZA ITALIA S.P.A · 70248</td><td>10.77</td><td>30</td><td>220</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,025</td><td>2,493</td>
      <td class="tv-low">41.1</td><td>54.1</td><td class="tv-ok">94</td><td class="tv-strong">3,925</td></tr>
<tr><td>2F-14</td><td>PEPCO (POLAND) · SS27LO388-GRANADA SKY</td><td>17.72</td><td>48</td><td>220</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,625</td><td>2,559</td>
      <td class="tv-low">63.5</td><td>86.0</td><td class="tv-ok">468</td><td class="tv-strong">2,616</td></tr>
<tr><td>2F-15</td><td>PULL&amp;BEAR · 3463/500</td><td>18.38</td><td>44</td><td>180</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,225</td><td>2,504</td>
      <td class="tv-low">48.9</td><td>61.3</td><td class="tv-ok">365</td><td class="tv-strong">2,390</td></tr>
<tr class="tv-sub"><td colspan="2">2nd Floor total</td><td>16.74</td><td>612</td><td>2,990</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>18,651</td><td>34,337</td><td>54.3</td><td>72.8</td><td>6,208</td><td>59,158</td></tr>
</tbody>
<tbody data-floor="2">
<tr class="tv-floor"><td colspan="21">3rd Floor (Hanger)</td></tr>
<tr><td>3F-1</td><td>PIAZZA ITALIA S.P.A · 69122</td><td>9.50</td><td>32</td><td>180</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,325</td><td>1,951</td>
      <td class="tv-low">67.9</td><td>60.5</td><td class="tv-ok">901</td><td class="tv-strong">2,265</td></tr>
<tr><td>3F-2</td><td>PEPCO (POLAND) · SS27LO089-SL</td><td>8.88</td><td>35</td><td>200</td>
      <td class="tv-none" colspan="10">hourly not entered</td><td class="tv-strong">1,135</td><td>2,228</td>
      <td class="tv-low">50.9</td><td>43.1</td><td class="tv-ok">519</td><td class="tv-strong">3,115</td></tr>
<tr class="tv-idle"><td>3F-3</td><td colspan="20"></td></tr>
<tr class="tv-sub"><td colspan="2">3rd Floor (Hanger) total</td><td>9.19</td><td>67</td><td>380</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>2,460</td><td>4,179</td><td>58.9</td><td>51.3</td><td>1,420</td><td>5,380</td></tr>
</tbody>
<tbody data-floor="all">
<tr class="tv-grand"><td colspan="2">Factory total</td><td>15.96</td><td>1,160</td><td>4,700</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>33,011</td><td>53,581</td><td>61.6</td><td>64.6</td><td>9,803</td><td>93,495</td></tr>
</tbody>
</table></div><p class="tv-empty" hidden=""><b>No data for this date</b>Pick a date with a green dot in the calendar.</p></div>
<div class="tv-dock"><button type="button" class="tv-btn" data-s="-1">‹ Back</button><input type="date" class="tv-date" value="2026-11-16" data-today-btn="1" data-dn-ready="1" aria-label="Date"><button type="button" class="tv-btn" data-s="1">Next ›</button><button type="button" class="tv-btn tv-accent" data-a="dock"><span class="tv-go">⛶ Full screen</span><span class="tv-ex">Exit full screen</span></button></div></div></section></div></main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>

<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
<script src="/assets/js/datepicker.js"></script>
<script src="/assets/js/date-nav.js"></script>
<script>
/* TV Dashboard: behaviour only, the data is in the HTML above */
(function () {
  var root = document.getElementById('tv'), $ = function (s) { return root.querySelector(s); }, all = function (s) { return root.querySelectorAll(s); };
  var DATA = '2026-11-16', q = new URLSearchParams(location.hash.slice(1));
  var S = { d: q.get('d') || DATA, f: q.get('f') || '0', l: q.get('l') || '-1' }, month;
  function pad(n) { return String(n).padStart(2, '0'); }
  function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function calendar() {
    var y = month.getFullYear(), m = month.getMonth(), h = '', i;
    ['Mo','Tu','We','Th','Fr','Sa','Su'].forEach(function (d) { h += '<b>' + d + '</b>'; });
    for (i = 0; i < (new Date(y, m, 1).getDay() + 6) % 7; i++) h += '<span></span>';
    for (i = 1; i <= new Date(y, m + 1, 0).getDate(); i++) {
      var d = iso(new Date(y, m, i));
      h += '<button type="button" data-d="' + d + '" class="' + (d === S.d ? 'on ' : '') + (d === iso(new Date()) ? 'now ' : '') + (d === DATA ? 'has' : '') + '">' + i + '</button>';
    }
    $('.tv-days').innerHTML = h;
    $('.tv-month strong').textContent = month.toLocaleString('en-US', { month: 'long', year: 'numeric' });
  }
  function show() {
    var has = S.d === DATA && S.f === '0', today = iso(new Date()), tree = $('[data-f="' + S.f + '"][data-l="' + S.l + '"]');
    if (!tree) { S.f = '0'; S.l = '-1'; return show(); }
    all('.tv-tree button').forEach(function (x) { x.classList.toggle('on', x === tree); });
    $('.tv-tools h3').textContent = (S.f === '0' ? 'Farseeing' : 'Voyager') + ' · ' + (S.l === '-1' ? 'All floors' : tree.textContent);
    $('.tv-co h2').textContent = S.f === '0' ? 'Farseeing Knit Composite Ltd.' : 'Voyager';
    all('.tv-date').forEach(function (x) { x.value = S.d; });
    all('[data-kpi]').forEach(function (x) { x.hidden = !has || x.dataset.kpi !== S.l; });
    all('.tv-t tbody').forEach(function (x) { x.hidden = S.l !== '-1' && x.dataset.floor !== S.l; });
    $('.tv-scroll').hidden = !has; $('.tv-empty').hidden = has;
    var b = $('.tv-badge');
    b.classList.toggle('live', S.d === today);
    b.textContent = S.d === today ? 'Live · today' : (S.d < today ? 'Past' : 'Future') + ' date · ' + S.d.split('-').reverse().join('-');
    calendar();
  }
  function go(v) { S.d = v; month = new Date(v + 'T00:00'); show(); }
  function full(on) {
    $('.tv-screen').classList.toggle('full', on);
    var d = document, p = on ? !d.fullscreenElement && d.documentElement.requestFullscreen && d.documentElement.requestFullscreen() : d.fullscreenElement && d.exitFullscreen();
    if (p) p.catch(function () {});
  }
  function tick() { var n = new Date(), t = pad(n.getHours()) + ':' + pad(n.getMinutes()); $('.tv-clock time').textContent = t; $('.tv-clock small').textContent = 'Updated ' + t; }
  root.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var k = b.dataset;
    if (k.f) { S.f = k.f; S.l = k.l; show(); }
    else if (k.d) go(k.d);
    else if (k.m) { month = new Date(month.getFullYear(), month.getMonth() + +k.m, 1); calendar(); }
    else if (k.s) { var d = new Date(S.d + 'T00:00'); d.setDate(d.getDate() + +k.s); go(iso(d)); }
    else if (k.a === 'today') go(iso(new Date()));
    else if (k.a === 'full') full(true);
    else if (k.a === 'dock') full(!$('.tv-screen').classList.contains('full'));
    else if (k.a === 'copy') {
      var url = location.href.split('#')[0] + '#d=' + S.d + '&f=' + S.f + '&l=' + S.l + '&tv=1';
      var done = function () { b.textContent = 'Link copied ✓'; setTimeout(function () { b.textContent = 'Copy TV link'; }, 1800); };
      if (navigator.clipboard) navigator.clipboard.writeText(url).then(done, function () { prompt('Copy this link', url); }); else prompt('Copy this link', url);
    }
  });
  root.addEventListener('change', function (e) { if (e.target.matches('.tv-date') && e.target.value) go(e.target.value); });
  document.addEventListener('fullscreenchange', function () { if (!document.fullscreenElement) $('.tv-screen').classList.remove('full'); });
  addEventListener('keydown', function (e) { if (e.key === 'Escape') full(false); });
  if (window.matchMedia('(max-width:991px)').matches) $('.tv-cal').open = false;
  if (q.get('tv')) $('.tv-screen').classList.add('full');
  /* search + "behind only" filter, and labels for the phone card view */
  var find = document.createElement('div'), behind = false;
  find.className = 'tv-find';
  find.innerHTML = '<input type="search" placeholder="Line, buyer or style" aria-label="Search lines"><button type="button" aria-pressed="false">Behind only (&lt;90%)</button>';
  $('.tv-tools').insertBefore(find, $('.tv-gap'));
  var heads = all('.tv-t thead th');
  all('.tv-t tbody tr').forEach(function (r) {
    var col = 0;
    Array.prototype.forEach.call(r.cells, function (c) {
      c.classList.add('c' + col);
      if (col >= 5 && col < heads.length - 6 && c.colSpan === 1) c.classList.add('hr');
      if (col > 1 && c.colSpan === 1 && !r.matches('.tv-idle')) c.dataset.label = heads[col].textContent;
      col += c.colSpan;
    });
  });
  function filter() {
    var q = find.firstChild.value.trim().toLowerCase(), on = !!q || behind;
    $('.tv-t').classList.toggle('tv-filtering', on);
    all('.tv-t tbody[data-floor]').forEach(function (body) {
      var found = 0;
      Array.prototype.forEach.call(body.rows, function (r) {
        if (r.matches('.tv-floor,.tv-sub,.tv-grand')) return;
        var ach = r.querySelector('.c' + (heads.length - 4));
        var ok = !on || (!r.matches('.tv-idle') && (r.cells[0].textContent + ' ' + r.cells[1].textContent).toLowerCase().indexOf(q) > -1 && (!behind || (ach && parseFloat(ach.textContent) < 90)));
        r.hidden = !ok; if (ok) found++;
      });
      var title = body.querySelector('.tv-floor');
      if (title) title.hidden = on && !found;
    });
  }
  find.firstChild.addEventListener('input', filter);
  find.lastChild.addEventListener('click', function () { behind = !behind; this.setAttribute('aria-pressed', behind); filter(); });
  go(S.d); tick(); setInterval(tick, 15000);
})();
</script>
<script src="/assets/js/tv-pro.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
