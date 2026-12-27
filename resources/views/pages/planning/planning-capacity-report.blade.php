@extends('layouts.app')

@section('title')
@verbatim
Capacity Report · ST G-ERP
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
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
<link href="/assets/css/planning-capacity-report.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Capacity Report</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>

<main class="content"><div class="cr"><div class="cr-box">
<div class="cr-top"><span style="display:grid;place-items:center;width:40px;height:40px;border-radius:10px;background:#111827;color:#fff"><i class="fa-solid fa-chart-column"></i></span><div><h2>Capacity Report</h2><p>Choose the criteria, then Generate. The sheets open in a new tab. Empty = all.</p></div>
  <a class="btn2 cr-push" href="/Planning/planning-capacity-orders">← Month &amp; Unit</a><a class="btn2" href="/Planning/planning-capacity-setup">Capacity Setup</a></div>
<div class="cr-steps"><button type="button" data-go="s1"><b>1</b>Period and how to count</button><button type="button" data-go="s2"><b>2</b>Which part of the group</button><button type="button" data-go="s3"><b>3</b>Which sheets</button><button type="button" data-go="crGen"><b>4</b>Generate</button></div>
<div class="cr-grid">
  <fieldset id="s1"><legend>Period<small>required, at most 24 months</small></legend><div class="cr-row">
    <span class="cr-step"><button type="button" data-t="crFrom" data-n="-1" aria-label="Previous">‹</button><input type="month" data-dp-month required id="crFrom" aria-label="From"><button type="button" data-t="crFrom" data-n="1" aria-label="Next">›</button></span>to
    <span class="cr-step"><button type="button" data-t="crTo" data-n="-1" aria-label="Previous">‹</button><input type="month" data-dp-month required id="crTo" aria-label="To"><button type="button" data-t="crTo" data-n="1" aria-label="Next">›</button></span></div></fieldset>
  <fieldset><legend>Count by</legend><div class="cr-row cr-half" id="crCount"></div></fieldset>
  <fieldset id="s2"><legend>View</legend><div class="cr-row" id="crView"></div></fieldset>
  <fieldset><legend>Factory &amp; type</legend><div class="cr-row">
    <select id="crFac" aria-label="Factory"><option value="">All factories</option><option>FKCL</option><option>VAL</option></select>
    <select id="crType" aria-label="Type"><option value="">Orders + projections</option><option value="O">Orders only</option><option value="P">Projections only</option></select></div></fieldset>
  <fieldset><legend>Floor<small>FKCL; choosing one shows floor wise</small></legend><div class="cr-row" id="crFloor"></div></fieldset>
  <fieldset><legend>Item group</legend><div class="cr-row" id="crItem"></div></fieldset>
  <fieldset><legend>Merchant<small>booking only</small></legend><div class="cr-row" id="crMer"></div></fieldset>
  <fieldset class="cr-full" id="s3"><legend>Sheets</legend><div class="cr-row" id="crSheet"></div></fieldset>
  <fieldset><legend>Buyer<small id="crBN"></small></legend><input type="search" id="crFind" placeholder="Find buyer…"><div id="crBuyers" class="cr-row"></div></fieldset>
</div>
<div class="cr-foot" id="crGen"><span id="crMsg" aria-live="polite"></span><button type="button" class="btn2 cr-push" id="crClear">Clear</button><button type="button" class="btn2" id="crXls">Excel</button><button type="button" class="btn2 k" id="crRun">Generate report ↗</button></div>
</div></div></main>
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
<script src="/assets/js/datepicker.js"></script>
<script>
(function () {
  var $ = function (i) { return document.getElementById(i); };
  /* ===== STATIC DATA (edit here) ===== */
  var FLOORS = ['1st Floor', '2nd Floor', '3rd Floor (Hanger)'];
  var ITEMS = ['Mens Shirt / Ladies Shirt', 'Ladies Dress', 'Basic Pant', 'Jacket / Sherpa', 'Pant', 'Denim Pant', 'Payjama', 'Sewing Short', 'Other items'];
  var MERS = ['Mr. Emran', 'Mr. Fazlu', 'Mr. Mahbub', 'Mr. Ratan', 'Mr. Rupan', 'Arif Sir'];
  var BUYERS = ['(TAG) PIAZZA ITALIA S.P.A', 'A.M. LONDON FASHION LTD', 'ACOOLA', 'AEON', 'AEQUO- TEX S.L', 'AEROPOSTALE', 'ATLAS', 'MARUBENI FASHION LINK, LTD (JAP)', 'PEPCO (POLAND)', 'PULL&BEAR', 'REEBOK- USA LEGWEAR', 'TAKKO'];
  var SHEETS = ['PLN_11 Capacity vs Load - Month by Month', 'PLN_12 Capacity by Item Group', 'PLN_13 Merchant Wise Confirm & Projection'];
  var START = '2026-12';   /* first month of the figures below */
  var CAP = { FKCL: [782088, 792366, 728956, 825699, 764536, 825699], VAL: [301062, 301062, 277904, 312642, 289483, 312642] };
  var LOAD = { FKCL: [1313192, 1077556, 451581, 674877, 22202, 0], VAL: [212072, 1200, 71890, 98469, 130339, 0] };
  var FLOORCAP = [0.4, 0.4, 0.2];
  /* share of booking: [factory, floor no, item no, merchant no, buyer no, O=order P=projection, share] */
  var MIX = [['FKCL',0,0,0,8,'O',.22],['FKCL',0,7,1,9,'O',.2],['FKCL',1,0,2,8,'O',.18],['FKCL',1,4,3,7,'O',.12],['FKCL',2,3,4,0,'P',.1],['FKCL',2,5,5,11,'O',.08],['FKCL',0,1,1,3,'P',.06],['FKCL',1,2,0,6,'P',.04],
    ['VAL',-1,2,2,10,'O',.4],['VAL',-1,6,3,1,'O',.25],['VAL',-1,4,4,2,'P',.2],['VAL',-1,8,5,5,'P',.15]];
  /* ===== END STATIC DATA ===== */

  var M = 'Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec'.split(' '), KEY = 'crFilter';
  var idx = function (s) { return s.slice(0, 4) * 12 + (+s.slice(5)) - 1; };
  var ym = function (t) { return Math.floor(t / 12) + '-' + ('0' + (t % 12 + 1)).slice(-2); };
  var name = function (t) { return M[t % 12] + ' ' + Math.floor(t / 12); };
  var num = function (v) { return Math.round(v).toLocaleString('en-US'); };
  var esc = function (s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;'); };

  function boxes(id, type, list) {
    $(id).innerHTML = list.map(function (t, i) { return '<label><input type="' + type + '" name="' + id + '" value="' + i + '">' + esc(t) + '</label>'; }).join('');
  }
  boxes('crView', 'radio', ['Group wise', 'Factory wise', 'Floor wise']);
  boxes('crFloor', 'checkbox', FLOORS); boxes('crItem', 'checkbox', ITEMS); boxes('crMer', 'checkbox', MERS);
  boxes('crSheet', 'checkbox', SHEETS); boxes('crBuyers', 'checkbox', BUYERS);
  $('crCount').innerHTML = [['by', ['Production month', 'Ship month']], ['eff', ['Target efficiency', 'Actual efficiency']]].map(function (g) {
    return g[1].map(function (t, i) { return '<label><input type="radio" name="' + g[0] + '" value="' + i + '">' + t + '</label>'; }).join('');
  }).join('');
  $('crBN').textContent = 'booking only · ' + BUYERS.length + ' buyers';

  var root = document.querySelector('.cr');
  var picked = function (n) { return [].map.call(root.querySelectorAll('[name="' + n + '"]:checked'), function (e) { return +e.value; }); };
  function setState(s) {
    $('crFrom').value = s.from; $('crTo').value = s.to; $('crFac').value = s.fac; $('crType').value = s.type;
    [].forEach.call(root.querySelectorAll('[name]'), function (e) { e.checked = (s[e.name] || []).indexOf(+e.value) > -1; });
  }
  var DEF = { from: START, to: ym(idx(START) + 5), fac: '', type: '', by: [0], eff: [0], crView: [1], crSheet: [0, 1, 2] };
  function getState() {
    var s = { from: $('crFrom').value, to: $('crTo').value, fac: $('crFac').value, type: $('crType').value };
    ['by', 'eff', 'crView', 'crFloor', 'crItem', 'crMer', 'crSheet', 'crBuyers'].forEach(function (n) { s[n] = picked(n); });
    return s;
  }
  function problem(s) {
    var n = idx(s.to) - idx(s.from) + 1;
    return n < 1 ? '"To" month is before "From" month.' : n > 24 ? 'Choose 24 months or fewer.' : !s.crSheet.length ? 'Tick at least one sheet.' :
      s.crFloor.length && s.fac === 'VAL' ? 'Floors belong to FKCL. Change the factory or untick the floors.' : '';
  }
  function check() {
    var s = getState(), bad = problem(s), c = s.crFloor.length + s.crItem.length + s.crMer.length + s.crBuyers.length;
    $('crMsg').className = bad ? 'bad' : '';
    $('crMsg').textContent = bad || (idx(s.to) - idx(s.from) + 1) + ' months · ' + (s.fac || 'all factories') + ' · ' + (c ? c + ' filter(s) ticked' : 'all floors, items, merchants and buyers');
    $('crRun').disabled = $('crXls').disabled = !!bad;
    try { localStorage.setItem(KEY, JSON.stringify(s)); } catch (e) {}
  }

  function build() {
    var s = getState(), months = [], floors = s.crFloor, view = floors.length ? 2 : s.crView[0];
    for (var t = idx(s.from); t <= idx(s.to); t++) months.push(t);
    var has = function (list, v) { return !list.length || list.indexOf(v) > -1; };
    var at = function (t) { return t - idx(START) - (s.by[0] === 1 ? 1 : 0); };   /* ship month = production month + 1 (demo) */
    var mix = MIX.filter(function (x) {
      return (!s.fac || x[0] === s.fac) && has(floors, x[1]) && has(s.crItem, x[2]) && has(s.crMer, x[3]) && has(s.crBuyers, x[4]) && (!s.type || x[5] === s.type);
    });
    var load = function (rows, t) { return rows.reduce(function (a, x) { return a + (LOAD[x[0]][at(t)] || 0) * x[6]; }, 0); };
    var cap = function (fac, fl, t) { return (CAP[fac][t - idx(START)] || 0) * (fl < 0 ? 1 : FLOORCAP[fl]) * (s.eff[0] === 1 ? 0.86 : 1); };
    var facs = ['FKCL', 'VAL'].filter(function (f) { return (!s.fac || f === s.fac) && (!floors.length || f === 'FKCL'); });
    var units = [];
    facs.forEach(function (f) {
      if (view === 2 && f === 'FKCL') FLOORS.forEach(function (n, i) { if (has(floors, i)) units.push([f + ' · ' + n, [[f, i]]]); });
      else units.push([f, [[f, -1]]]);
    });
    if (view === 0) units = [['Group', [].concat.apply([], units.map(function (u) { return u[1]; }))]];
    var head = ['Unit'].concat(months.map(name), 'Total');
    var sum = function (a) { return a.reduce(function (x, y) { return x + y; }, 0); };
    var line = function (label, v) { return [label].concat(v.map(num), num(sum(v))); };
    var out = [];
    s.crSheet.forEach(function (k) {
      var rows = [];
      if (k === 0) units.forEach(function (u) {
        var c = months.map(function (t) { return sum(u[1].map(function (p) { return cap(p[0], p[1], t); })); });
        var l = months.map(function (t) { return load(mix.filter(function (x) { return u[1].some(function (p) { return x[0] === p[0] && (p[1] < 0 || x[1] === p[1]); }); }), t); });
        var pc = function (a, b) { return b ? Math.round(a / b * 100) + '%' : '—'; };
        rows.push(line(u[0] + ' · Capacity', c), line(u[0] + ' · Load', l), [u[0] + ' · Used'].concat(l.map(function (v, i) { return pc(v, c[i]); }), pc(sum(l), sum(c))));
      });
      else (k === 1 ? ITEMS : MERS).forEach(function (n, i) {
        var own = mix.filter(function (x) { return x[k === 1 ? 2 : 3] === i; });
        if (!own.length) return;
        (k === 1 ? [''] : ['O', 'P']).forEach(function (ty) {
          var r = ty ? own.filter(function (x) { return x[5] === ty; }) : own;
          if (r.length) rows.push(line(n + (ty ? ty === 'O' ? ' · Confirm' : ' · Projection' : ''), months.map(function (t) { return load(r, t); })));
        });
      });
      out.push({ title: SHEETS[k], head: head, rows: rows });
    });
    return { sheets: out, note: 'Demo data · ' + name(months[0]) + ' to ' + name(months[months.length - 1]) + ' · ' + (s.by[0] ? 'Ship month' : 'Production month') + ' · ' + (s.eff[0] ? 'Actual' : 'Target') + ' efficiency · pcs' };
  }

  function run() {
    var w = window.open('/Planning/planning-capacity-sheets?s=' + getState().crSheet.join(','), '_blank');

    if (!w) {
      $('crMsg').className = 'bad';
      $('crMsg').textContent = 'The browser blocked the new tab. Allow pop-ups for this site.';
    }
  }
  function excel() {
    var r = build(), rows = [[r.note]];
    r.sheets.forEach(function (sh) { rows.push([], [sh.title], sh.head); rows = rows.concat(sh.rows); });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + rows.map(function (x) { return x.map(function (v) { return '"' + v + '"'; }).join(','); }).join('\r\n')], { type: 'text/csv' }));
    a.download = 'Capacity-Report.csv';
    a.click();
  }

  root.addEventListener('change', check);
  root.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var d = b.dataset;
    if (d.t) { $(d.t).value = ym(idx($(d.t).value) + +d.n); check(); }
    else if (d.go) $(d.go).scrollIntoView({ behavior: 'smooth', block: 'center' });
    else if (b.id === 'crClear') { setState(DEF); $('crFind').value = ''; find(); check(); }
    else if (b.id === 'crRun') run();
    else if (b.id === 'crXls') excel();
  });
  function find() {
    var q = $('crFind').value.toLowerCase();
    [].forEach.call($('crBuyers').children, function (l) { l.style.display = l.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none'; });
  }
  $('crFind').addEventListener('input', find);
  document.addEventListener('click', function (e) { if (e.target.closest('#stExport')) { e.stopPropagation(); if (!problem(getState())) excel(); } }, true);
  var kept; try { kept = JSON.parse(localStorage.getItem(KEY)); } catch (e) {}
  setState(kept || DEF); check();
})();
</script>
@endverbatim
@endsection
