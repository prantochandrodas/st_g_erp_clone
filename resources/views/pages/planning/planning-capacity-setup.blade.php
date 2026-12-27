@extends('layouts.app')

@section('title')
@verbatim
Capacity Setup · ST G-ERP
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
<link href="/assets/css/planning-capacity-setup.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Capacity Setup</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="cs">
  <div class="cs-bar no-print"><h2>Capacity Setup</h2><span>Holds from</span>
    <span class="cs-step"><button type="button" data-n="-1" aria-label="Previous month">‹</button> <input type="month" data-dp-month required id="csMonth" value="2026-12" aria-label="Holds from"> <button type="button" data-n="1" aria-label="Next month">›</button></span>
    <button type="button" class="k" id="csReport">Report</button><button type="button" class="k" id="csSave">Save</button></div>
  <div class="cs-kpi" id="csKpi" aria-live="polite"></div>
  <section class="cs-card"><h3>FKCL lines</h3><p>Grey beside each line: what the daily line entry of the last 3 months says. Check the figures, then Save.</p>
    <div class="cs-warn" id="csWarn">Nothing saved yet: until you save, capacity still takes FKCL lines from the daily line entry.</div>
    <p><button type="button" class="k" id="csFill">Fill empty lines from the line entry</button> <span id="csFk"></span></p><div id="csFkcl"></div></section>
  <section class="cs-card"><h3>VAL lines</h3><p>Lines come from Master Data Setup, Sewing Lines.</p><div id="csVal"></div><p><b id="csVs"></b></p></section>
  <section class="cs-card"><h3>Figures</h3><p id="csDays"></p><div class="cs-fields" id="csFig"></div></section>
  <section class="cs-card"><h3>Item SMV</h3><p>An SMV written here is used first. Blank = as before (line entry).</p><div class="cs-fields" id="csSmv"></div></section>
  <section class="cs-card"><h3>Salary rule against Accounts</h3><p>FKCL. Rule = minutes really run × CPM × salary % × dollar rate.</p><div class="cs-scroll"><table id="csSal"></table></div></section>
  <section class="cs-card"><h3>Item of each garment</h3><p>Every garment item of the last 12 months and the group it goes to.</p><input type="search" id="csFind" placeholder="Find garment item…" aria-label="Find garment item"><div class="cs-scroll"><table id="csGar"></table></div></section>
</div></main>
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
  var num = function (v) { return Math.round(v).toLocaleString('en-US'); };
  /* ===== STATIC DATA (edit here) ===== */
  var ITEMS = ['Mens Shirt / Ladies Shirt', 'Ladies Dress', 'Basic Pant', 'Jacket / Sherpa', 'Pant', 'Denim Pant', 'Payjama', 'Sewing Short', 'Other items'];
  var LE = [14.9, 12.07, '', 30.21, 15.73, '', 5.77, 18.35, 18.36];   /* SMV from line entry */
  /* line: item no, people, hours, days  (empty = no entry) */
  var FK = [
    ['1st Floor', ['', '', '0,20,9.7,11', '0,37,10.6,58', '4,44,9.9,64', '4,49,10.7,63', '4,56,10.8,64', '7,49,10.7,64', '3,58,10.7,63', '0,58,10.8,64', '4,48,10.7,64', '4,51,9.1,64']],
    ['2nd Floor', ['4,50,10,64', '1,33,10.3,64', '1,62,10.3,64', '1,42,10,64', '0,42,9.9,64', '1,41,10,64', '0,40,10,64', '0,37,9.6,64', '1,51,10,64', '0,40,9.7,64', '7,54,10.2,64', '0,36,9.6,64', '1,39,10,64', '0,43,9.8,64', '0,38,10.3,64']],
    ['3rd Floor (Hanger)', ['4,17,9.4,27', '4,32,10.4,34', '']]];
  var VAL = ['PADMA(A)', 'MEGHNA(B)', 'JAMUNA(C)', 'BROMOPUTRO(D)', 'SURMA(E)', 'KARNAFULLY(F)', 'TITAS(G)'];
  var FIG = [['eff', 'Target efficiency %', 70], ['sal', 'Salary, % of the total cost', 55], ['fk', 'FKCL target pcs a day', 32000], ['val', 'VAL target pcs a day', 8500]];
  var SAL = [['Jun 2026', 13186740, 28807752, 32903945], ['Jul 2026', 17476380, 38178900, 38732440], ['Aug 2026', 17874300, 39048196, 40382417], ['Sep 2026', 17322780, 37843345, 40317121], ['Oct 2026', 18549900, 40524112, 41550182]];
  var GAR = [['MENS L/S SHIRT', 2376164, 0], ['LADIES L/S SHIRT', 1562960, 0], ['LADIES DRESS', 1471573, 1], ['MENS S/S SHIRT', 1021659, 0], ['LADIES PANTS', 952640, 4], ['LADIES SHORTS', 906706, 7], ['MENS PANT', 690552, 4], ['MENS WOVEN SHORTS', 468180, 7], ['LADIES LONG PANT', 447084, 4]];
  var HOLIDAY_DAYS = { '2026-12': 26 };
  /* ===== END STATIC DATA ===== */

  var KEY = 'capSetup', store = {}, dirty = false, lines = [];
  try { store = JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) {}
  FK.forEach(function (f, fi) { f[1].forEach(function (s, i) { lines.push({ id: (fi + 1) + 'F-' + (i + 1), floor: f[0], le: s ? s.split(',').map(Number) : null }); }); });
  VAL.forEach(function (n, i) { lines.push({ id: n, val: true, def: [i < 5 ? 0 : 1, 55, 10] }); });

  function options(sel, blank) {
    return (blank ? '<option value="">— not counted —</option>' : '') + ITEMS.map(function (t, i) { return '<option value="' + i + '"' + (String(i) === String(sel) ? ' selected' : '') + '>' + t + '</option>'; }).join('');
  }
  /* figures saved for a month hold until a later month has its own */
  function load() {
    var m = $('csMonth').value, key = Object.keys(store).filter(function (k) { return k <= m; }).sort().pop(), d = store[key] || {};
    var floor = '', html = { f: '', v: '' };
    var head = '<div class="cs-line cs-head"><span>Line</span><span>Item</span><span>Manpower</span><span>Work Hour</span><span>';
    lines.forEach(function (l) {
      var v = (d.lines || {})[l.id] || l.def || ['', '', ''], le = l.le || [];
      var f = function (k, max, step, label, ph) { return '<input type="number" min="0" max="' + max + '" step="' + step + '" data-k="' + k + '" value="' + v[k] + '" placeholder="' + (ph || label) + '" aria-label="' + l.id + ' ' + label + '">'; };
      var h = '';
      if (!l.val && l.floor !== floor) { floor = l.floor; h = '<div class="cs-floor">' + floor + '</div>'; }
      h += '<div class="cs-line" data-id="' + l.id + '"><b>' + l.id + '</b><select data-k="0" aria-label="' + l.id + ' item">' + options(v[0], 1) + '</select>' +
        f(1, 200, 1, 'Manpower', le[1]) + f(2, 16, 0.1, 'Work hour', le[2]) +
        (l.val ? '' : '<small>' + (l.le ? ITEMS[le[0]] + ' · ' + le[1] + ' people · ' + le[2] + ' h · ' + le[3] + ' days' : 'no entry') + '</small>') + '</div>';
      html[l.val ? 'v' : 'f'] += h;
    });
    $('csFkcl').innerHTML = head + 'Line entry, last 3 months</span></div>' + html.f;
    $('csVal').innerHTML = head + '</span></div>' + html.v;
    $('csFig').innerHTML = FIG.map(function (x) { return '<label>' + x[1] + '<input type="number" min="1" data-fig="' + x[0] + '" value="' + ((d.fig || {})[x[0]] || x[2]) + '"></label>'; }).join('');
    $('csSmv').innerHTML = ITEMS.map(function (t, i) { return '<label>' + t + '<input type="number" min="0" step="0.01" data-smv="' + i + '" value="' + ((d.smv || {})[i] || '') + '" placeholder="' + LE[i] + '"><small>' + (LE[i] ? 'line entry ' + LE[i] : 'no line entry') + '</small></label>'; }).join('');
    $('csGar').innerHTML = '<tr><th>Garment item</th><th>Pcs</th><th>Goes to</th></tr>' + GAR.map(function (g, i) {
      var s = (d.gar || {})[g[0]];
      return '<tr><td>' + g[0] + '</td><td>' + num(g[1]) + '</td><td><select data-gar="' + i + '" aria-label="' + g[0] + '">' + options(s === undefined ? g[2] : s) + '</select></td></tr>';
    }).join('');
    $('csWarn').hidden = !!(d.lines);
    dirty = false; find(); calc();
  }

  function read() {
    var d = { lines: {}, fig: {}, smv: {}, gar: {} };
    [].forEach.call(document.querySelectorAll('.cs-line[data-id]'), function (r) { d.lines[r.dataset.id] = [].map.call(r.querySelectorAll('[data-k]'), function (e) { return e.value; }); });
    [].forEach.call(document.querySelectorAll('.cs [data-fig]'), function (e) { d.fig[e.dataset.fig] = e.value; });
    [].forEach.call(document.querySelectorAll('.cs [data-smv]'), function (e) { d.smv[e.dataset.smv] = e.value; });
    [].forEach.call(document.querySelectorAll('.cs [data-gar]'), function (e) { d.gar[GAR[e.dataset.gar][0]] = e.value; });
    return d;
  }

  function calc() {
    var d = read(), m = $('csMonth').value.split('-'), eff = d.fig.eff / 100, errors = 0;
    var sum = { false: [0, 0, 0], true: [0, 0, 0] };   /* lines, people, pcs a day */
    lines.forEach(function (l) {
      var v = d.lines[l.id], row = document.querySelector('[data-id="' + l.id + '"]'), on = v[0] !== '';
      var badP = on ? !(v[1] > 0 && v[1] <= 200) : v[1] !== '' && (v[1] < 0 || v[1] > 200);
      var badH = on ? !(v[2] > 0 && v[2] <= 16) : v[2] !== '' && (v[2] < 0 || v[2] > 16);
      row.children[2].classList.toggle('bad', badP); row.children[3].classList.toggle('bad', badH);
      if (badP || badH) errors++;
      else if (on) {
        var s = sum[!!l.val], smv = +d.smv[v[0]] || +LE[v[0]];
        s[0]++; s[1] += +v[1]; if (smv) s[2] += v[1] * v[2] * 60 * eff / smv;
      }
    });
    if (!(eff > 0 && eff <= 1)) errors++;
    var fr = 0, days = new Date(m[0], m[1], 0).getDate();
    for (var i = 1; i <= days; i++) if (new Date(m[0], m[1] - 1, i).getDay() === 5) fr++;
    $('csDays').textContent = 'Working days: ' + (HOLIDAY_DAYS[$('csMonth').value] || days - fr) + ' this month. CPM $0.0331 from Master Data, Tk 120 a dollar from Accounts.';
    $('csFk').textContent = sum.false[0] + ' of ' + (lines.length - VAL.length) + ' lines with figures, ' + sum.false[1] + ' people';
    $('csVs').textContent = sum.true[0] + ' lines, ' + sum.true[1] + ' people';
    var card = function (t, v, sub) { return '<div class="cs-card"><small>' + t + '</small><b>' + v + '</b><small>' + sub + '</small></div>'; };
    var pcs = function (k, name, target) { return card(name + ' estimated pcs a day', num(sum[k][2]), Math.round(sum[k][2] / target * 100 || 0) + '% of target ' + num(target)); };
    $('csKpi').innerHTML = card('Lines counted', sum.false[0] + sum.true[0], 'of ' + lines.length) + card('People', num(sum.false[1] + sum.true[1]), 'FKCL + VAL') + pcs(false, 'FKCL', +d.fig.fk) + pcs(true, 'VAL', +d.fig.val);
    $('csSave').disabled = errors > 0;
    $('csSave').textContent = errors ? 'Fix ' + errors + ' field(s)' : dirty ? 'Save •' : 'Save';
    var rate = d.fig.sal;   /* rule figures were worked out at 55% */
    $('csSal').innerHTML = '<tr><th>Month</th><th>Available Min</th><th>By the rule, Tk</th><th>Voucher, Tk</th><th>Difference</th></tr>' + SAL.map(function (r) {
      var rule = r[2] * rate / 55;
      return '<tr><td>' + r[0] + '</td><td>' + num(r[1]) + '</td><td>' + num(rule) + '</td><td>' + num(r[3]) + '</td><td>' + ((rule / r[3] - 1) * 100).toFixed(1) + '%</td></tr>';
    }).join('');
  }
  function find() {
    var q = $('csFind').value.toLowerCase();
    [].slice.call($('csGar').rows, 1).forEach(function (r) { r.hidden = r.cells[0].textContent.toLowerCase().indexOf(q) < 0; });
  }
  function excel() {
    var d = read(), rows = [['Line', 'Item', 'Manpower', 'Work Hour']].concat(lines.map(function (l) { var v = d.lines[l.id]; return [l.id, v[0] === '' ? 'not counted' : ITEMS[v[0]], v[1], v[2]]; }));
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + rows.map(function (r) { return '"' + r.join('","') + '"'; }).join('\r\n')], { type: 'text/csv' }));
    a.download = 'Capacity-Setup-' + $('csMonth').value + '.csv';
    a.click();
  }

  var root = document.querySelector('.cs'), month = $('csMonth').value;
  function changed(e) {
    if (e.target.id === 'csFind') return find();
    if (e.target.id === 'csMonth') {
      if (e.target.value === month) return;
      if (dirty && !confirm('Discard the changes that are not saved?')) { e.target.value = month; return; }
      month = e.target.value; return load();
    }
    dirty = true; calc();
  }
  root.addEventListener('input', function (e) { if (e.target.id !== 'csMonth') changed(e); });
  root.addEventListener('change', changed);
  root.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    if (b.dataset.n) {
      var p = month.split('-'), t = new Date(Date.UTC(+p[0], p[1] - 1 + +b.dataset.n, 1));
      $('csMonth').value = t.toISOString().slice(0, 7); changed({ target: $('csMonth') });
    } else if (b.id === 'csFill') {
      lines.forEach(function (l) {
        if (!l.le) return;
        var c = document.querySelector('[data-id="' + l.id + '"]').querySelectorAll('[data-k]');
        [0, 1, 2].forEach(function (k) { if (c[k].value === '') { c[k].value = l.le[k]; dirty = true; } });
      });
      calc();
    } else if (b.id === 'csSave') {
      store[month] = read();
      try { localStorage.setItem(KEY, JSON.stringify(store)); } catch (x) { alert('The browser could not save.'); return; }
      dirty = false; $('csWarn').hidden = true; calc(); b.textContent = 'Saved ✓';
    } else if (b.id === 'csReport') location.href = '/Planning/planning-capacity-report';
  });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  document.addEventListener('click', function (e) { if (e.target.closest('#stExport')) { e.stopPropagation(); excel(); } }, true);
  load();
})();
</script>
@endverbatim
@endsection
