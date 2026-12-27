@extends('layouts.app')

@section('title')
@verbatim
Production Month &amp; Unit · ST G-ERP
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
<style>
.pm{container-type:inline-size;display:grid;gap:12px;color:#0f172a;font-size:13px}
.pm *{box-sizing:border-box}
.pm-bar{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.pm input:not([type=checkbox]),.pm select{height:36px;border:1px solid #dbe1ea;border-radius:10px;background:#fff;padding:0 10px;font:inherit;margin:0;min-width:0;width:auto}
.pm button{height:36px;border:1px solid #dbe1ea;border-radius:10px;background:#fff;padding:0 14px;font:600 13px/1 inherit;cursor:pointer;color:#0f172a}
.pm button.k{background:#111827;border-color:#111827;color:#fff}
.pm button:disabled{opacity:.4;cursor:default}
.pm :focus-visible{outline:2px solid #6366f1;outline-offset:1px}
.pm-step{display:flex;gap:4px}.pm-step button{padding:0 10px}
.pm-push{margin-left:auto}
.pm-card{background:#fff;border:1px solid #e5e9f0;border-radius:14px;box-shadow:0 6px 20px -16px rgba(15,23,42,.35);overflow:auto}
.pm table{width:100%;border-collapse:collapse;margin:0}
.pm th,.pm td{padding:8px 10px;border-bottom:1px solid #eef1f6;text-align:left;vertical-align:top}
.pm th{font-size:12px;color:#475569;background:#fff}
.pm .n{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
.pm-sum td:first-child,.pm-sum th:first-child{position:sticky;left:0;background:#fff;font-weight:700}
.pm .over{color:#b91c1c;font-weight:700}
.pm-list td[data-l="Ship Date"]{white-space:nowrap}.pm-part.auto{flex-wrap:nowrap;white-space:nowrap}
.pm-list{max-height:62vh}.pm-list thead th{position:sticky;top:0;z-index:2}
.pm-sel{padding:10px;border-bottom:1px solid #eef1f6}
.pm-part{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-bottom:4px}
.pm-part.auto{background:#f3f5f9;border-radius:9px;padding:6px 10px;gap:16px}
.pm-part.auto em{margin-left:auto;font-style:normal}.pm-part.auto small{color:#64748b}
.pm .pm-part input[type=number]{width:96px}
.pm .mini{height:28px;padding:0 10px;font-size:12px}
.pm tr.on td{background:#eef2ff}
@container (max-width:1060px){
  .pm-list{max-height:none;background:none;border:0;box-shadow:none}
  .pm-list table,.pm-list tbody{display:block}.pm-list thead tr{display:flex}.pm-list thead th{display:none}
  .pm-list thead th:first-child{display:block;position:static;border:0;background:none}
  .pm-list thead th:first-child::after{content:" Select all"}
  .pm-sel{background:#fff;border:1px solid #e5e9f0;border-radius:14px}
  .pm-list tbody{display:grid;gap:10px;grid-template-columns:repeat(auto-fill,minmax(min(100%,440px),1fr))}
  .pm-list tbody tr{display:grid;grid-template-columns:repeat(3,1fr);align-content:start;background:#fff;border:1px solid #e5e9f0;border-radius:14px;padding:6px}
  .pm-list tbody td{border:0;text-align:left;padding:5px 8px;min-width:0;overflow-wrap:anywhere}
  .pm-list tbody td::before{content:attr(data-l);display:block;font-size:11px;color:#64748b}
  .pm-list tbody td.w{grid-column:1/-1}
}
@container (max-width:600px){
  .pm-bar>*{flex:1 1 calc(50% - 8px)}.pm-bar>.pm-step,.pm-bar>input[type=search],.pm-bar>b{flex-basis:100%}
  .pm-step input{flex:1}.pm-push{margin-left:0}
  .pm input:not([type=checkbox]),.pm select,.pm button{height:42px;font-size:16px}
  .pm-part select,.pm-part input[type=month]{flex:1 1 40%}
}
@container (max-width:1060px){.pm .pm-list tbody td.n{text-align:left}.pm-list thead th:first-child{white-space:nowrap}}
@media print{.pm-bar,.pm-sel{display:none}.pm-list{max-height:none}}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Production Month &amp; Unit</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="pm">
  <div class="pm-bar no-print">
    <span class="pm-step"><button type="button" data-step="pmFrom" data-n="-1" aria-label="Previous month">‹</button><input type="month" id="pmFrom" value="2026-12" aria-label="From month"><button type="button" data-step="pmFrom" data-n="1" aria-label="Next month">›</button></span>
    <select id="pmLen" aria-label="Months"><option value="3">3 months</option><option value="6" selected>6 months</option><option value="12">12 months</option></select>
    <button type="button" class="k" id="pmShow">Show</button>
    <select id="pmFac" aria-label="Factory"><option value="">Every factory</option><option>FKCL</option><option>VAL</option></select>
    <select id="pmKind" aria-label="Orders"><option value="">Every order</option><option value="late">Ship date passed</option><option value="hand">Changed by hand</option><option value="nounit">Unit not written</option></select>
    <input type="search" id="pmQ" placeholder="Job No, buyer or style" aria-label="Search">
    <button type="button" class="k pm-push" id="pmReport">Report</button>
    <button type="button" class="k" id="pmSave" disabled>Save</button>
  </div>
  <div class="pm-card"><table class="pm-sum" id="pmSum"></table></div>
  <div class="pm-bar pm-sel pm-card no-print">
    <b id="pmCount" aria-live="polite">0 selected</b>
    <span class="pm-step"><button type="button" data-step="pmM" data-n="-1" aria-label="Previous month">‹</button><input type="month" id="pmM" aria-label="Production month"><button type="button" data-step="pmM" data-n="1" aria-label="Next month">›</button></span>
    <select id="pmF" aria-label="Set factory"><option value="">Factory</option><option>FKCL</option><option>VAL</option></select>
    <select id="pmFl" aria-label="Set floor"><option value="">Floor</option><option>Any floor</option><option>1st Floor</option><option>2nd Floor</option></select>
    <button type="button" class="k" id="pmSet" disabled>Set for the selected</button>
    <button type="button" id="pmAuto" disabled>Back to automatic</button>
  </div>
  <div class="pm-card pm-list"><table><thead><tr><th><input type="checkbox" id="pmAll" aria-label="Select all"></th><th>Job No</th><th>Buyer</th><th>Style</th><th>Item</th><th>Booked At</th><th>Ship Date</th><th class="n">Order Pcs</th><th class="n">Sewn</th><th class="n">To Make</th><th>Production Month, Factory, Floor</th></tr></thead><tbody id="pmBody"></tbody></table></div>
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
<script>
(function () {
  var $ = function (i) { return document.getElementById(i); };
  var num = function (v) { return v.toLocaleString('en-US'); };
  var M = 'Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec'.split(' ');
  var mName = function (s) { return M[s.slice(5) - 1] + ' ' + s.slice(0, 4); };
  var shift = function (s, n) { var t = s.slice(0, 4) * 12 + (+s.slice(5)) - 1 + n; return Math.floor(t / 12) + '-' + ('0' + (t % 12 + 1)).slice(-2); };

  /* ===== STATIC DATA (edit here) ===== */
  var B = '2nd Floor', A = '1st Floor', MF = 'MARUBENI FASHION LINK, LTD (JAP)';
  function p(m, q, fl, board) { return { m: m, f: 'FKCL', fl: fl || 'Any floor', q: q, b: !!board }; }
  function o(job, buyer, style, item, ship, pcs, sewn, parts) {
    return { job: job, buyer: buyer, style: style, item: item, at: 'FKCL', ship: ship, pcs: pcs, sewn: sewn,
      parts: parts || [p('2026-12', pcs - sewn)] };
  }
  var D = [
    o('24168028', 'PEPCO (POLAND)', 'LO591-BEIGE', 'Mens Shirt / Ladies Shirt', '2025-09-30', 75024, 0,
      [p('2026-12', 18467, B, 1), p('2027-01', 30010, B, 1), p('2027-02', 26547, B, 1)]),
    o('25168025', 'PEPCO (POLAND)', 'SS27LO089-SL', 'Mens Shirt / Ladies Shirt', '2026-11-30', 97040, 71801,
      [p('2026-11', 9529, A, 1), p('2026-12', 15710, A, 1)]),
    o('26168002', 'PEPCO (POLAND)', 'SS27LO70-WINETESTING', 'Pant', '2026-11-30', 88280, 48564,
      [p('2026-11', 11613, A, 1), p('2026-12', 18387, A, 1), p('2026-11', 9716, A)]),
    o('26390002', 'PULL&BEAR', '3668/500', 'Sewing Short', '2026-12-10', 457980, 0),
    o('26500006', MF, 'MD7MC27302 - BOYS SHORT PANT (100-130)', 'Sewing Short', '2026-12-10', 20800, 0),
    o('26500005', MF, 'MD7MC57302 - BOYS SHORT PANT (140-160)', 'Sewing Short', '2026-12-10', 11600, 0),
    o('26500004', MF, 'CRP27N27301 - BOYS LONG PANT (100-130)', 'Pant', '2026-12-10', 40000, 0)
  ];
  /* month: [booked, capacity] */
  var SUM = {
    FKCL: { '2026-12': [1313192, 782088], '2027-01': [1077556, 792366], '2027-02': [451581, 728956], '2027-03': [674877, 825699], '2027-04': [22202, 764536], '2027-05': [0, 825699] },
    VAL: { '2026-12': [212072, 301062], '2027-01': [1200, 301062], '2027-02': [71890, 277904], '2027-03': [98469, 312642], '2027-04': [130339, 289483], '2027-05': [0, 312642] }
  };
  var NOUNIT = { '2027-02': 10365, '2027-03': 33050 };
  /* ===== END STATIC DATA ===== */

  var copy = function (x) { return JSON.parse(JSON.stringify(x)); };
  var auto = D.map(function (r) { return copy(r.parts); }), KEY = 'pmPlan';
  try { var s = JSON.parse(localStorage.getItem(KEY)); if (s) D.forEach(function (r) { if (s[r.job]) r.parts = s[r.job]; }); } catch (e) {}
  var snap = function () { var x = {}; D.forEach(function (r) { x[r.job] = r.parts; }); return JSON.stringify(x); };
  var saved = snap(), sel = {}, shown = [];
  var toMake = function (r) { return r.pcs - r.sewn; };
  var hand = function (i) { return JSON.stringify(D[i].parts) !== JSON.stringify(auto[i]); };
  var free = function (r) { return r.parts.filter(function (x) { return !x.b; }); };

  function summary() {
    var from = $('pmFrom').value || '2026-12', ms = [], add = {};
    for (var i = 0; i < +$('pmLen').value; i++) ms.push(shift(from, i));
    function move(parts, sign) { parts.forEach(function (x) { var k = x.f + x.m; add[k] = (add[k] || 0) + sign * x.q; }); }
    D.forEach(function (r, i) { move(r.parts, 1); move(auto[i], -1); });
    var h = '<tr><th>Booking against capacity, pcs</th>' + ms.map(function (m) { return '<th class="n">' + mName(m) + '</th>'; }).join('') + '</tr>';
    ['FKCL', 'VAL'].filter(function (f) { return !$('pmFac').value || f === $('pmFac').value; }).forEach(function (f) {
      h += '<tr><td>' + f + '</td>' + ms.map(function (m) {
        var c = SUM[f][m], q = (c ? c[0] : 0) + (add[f + m] || 0);
        if (!c) return '<td class="n">' + num(q) + ' / —</td>';
        var pc = Math.round(q / c[1] * 100);
        return '<td class="n' + (pc > 100 ? ' over' : '') + '">' + num(q) + ' / ' + num(c[1]) + ' (' + pc + '%)</td>';
      }).join('') + '</tr>';
    });
    $('pmSum').innerHTML = h + '<tr><td>Unit not written</td>' + ms.map(function (m) { return '<td class="n">' + num((NOUNIT[m] || 0) + (add[m] || 0)) + '</td>'; }).join('') + '</tr>';
  }

  function opts(list, v) { return list.map(function (x) { return '<option value="' + (x === 'Not written' ? '' : x) + '"' + (x === v || (!v && x === 'Not written') ? ' selected' : '') + '>' + x + '</option>'; }).join(''); }

  function partHtml(r, i) {
    var n = free(r).length;
    var h = r.parts.map(function (x, j) {
      if (x.b) return '<div class="pm-part auto"><span>' + mName(x.m) + '</span><span>' + x.f + '</span><span>' + x.fl + '</span><em>' + num(x.q) + ' <small>Planning board</small></em></div>';
      var a = ' data-i="' + i + '" data-j="' + j + '"';
      return '<div class="pm-part"><input type="month" data-k="m" value="' + x.m + '" aria-label="Month"' + a + '>' +
        '<select data-k="f" aria-label="Factory"' + a + '>' + opts(['FKCL', 'VAL', 'Not written'], x.f) + '</select>' +
        '<select data-k="fl" aria-label="Floor"' + a + '>' + opts(['Any floor', '1st Floor', '2nd Floor'], x.fl) + '</select>' +
        (n > 1 ? '<input type="number" min="0" data-k="q" value="' + x.q + '" aria-label="Pieces"' + a + '><button type="button" class="mini" data-del' + a + ' aria-label="Remove split">×</button>' : '<b>' + (r.parts.length > 1 ? num(x.q) : '') + '</b>') + '</div>';
    }).join('');
    if (n) h += '<small>' + (hand(i) ? 'Set by hand' : 'As the order') + '</small> <button type="button" class="mini" data-split="' + i + '">Split</button>';
    return h;
  }

  function draw() {
    var q = $('pmQ').value.trim().toLowerCase(), f = $('pmFac').value, k = $('pmKind').value;
    var from = $('pmFrom').value || '2026-12', to = shift(from, +$('pmLen').value - 1);
    shown = [];
    D.forEach(function (r, i) {
      var ok = (r.job + ' ' + r.buyer + ' ' + r.style).toLowerCase().indexOf(q) > -1 &&
        r.parts.some(function (x) { return x.m >= from && x.m <= to && (!f || x.f === f); }) &&
        (k !== 'late' || r.ship < '2026-12-24') && (k !== 'hand' || hand(i)) && (k !== 'nounit' || r.parts.some(function (x) { return !x.f; }));
      if (ok) shown.push(i);
    });
    Object.keys(sel).forEach(function (i) { if (shown.indexOf(+i) < 0) delete sel[i]; });
    $('pmBody').innerHTML = shown.map(function (i) {
      var r = D[i];
      function td(l, v, c) { return '<td data-l="' + l + '"' + (c ? ' class="' + c + '"' : '') + '>' + v + '</td>'; }
      return '<tr class="' + (sel[i] ? 'on' : '') + '">' + td('Select', '<input type="checkbox" data-sel="' + i + '" aria-label="Select ' + r.job + '"' + (sel[i] ? ' checked' : '') + (free(r).length ? '' : ' disabled') + '>') +
        td('Job No', '<b>' + r.job + '</b>') + td('Buyer', r.buyer) + td('Style', r.style, 'w') + td('Item', r.item) + td('Booked At', r.at) + td('Ship Date', r.ship) +
        td('Order Pcs', num(r.pcs), 'n') + td('Sewn', r.sewn ? num(r.sewn) : '—', 'n') + td('To Make', '<b>' + num(toMake(r)) + '</b>', 'n') +
        td('Production Month, Factory, Floor', partHtml(r, i), 'w') + '</tr>';
    }).join('') || '<tr><td class="w" colspan="11">No order matches. Change the month, factory or search.</td></tr>';
    summary(); state();
  }

  function state() {
    var n = Object.keys(sel).length, can = shown.filter(function (i) { return free(D[i]).length; }).length;
    $('pmCount').textContent = n + ' selected';
    $('pmSet').disabled = !n || !($('pmM').value || $('pmF').value || $('pmFl').value);
    $('pmAuto').disabled = !n;
    $('pmAll').checked = !!n && n === can;
    $('pmSave').disabled = snap() === saved;
    $('pmSave').textContent = 'Save';
  }

  function report() {
    var rows = [['Job No', 'Buyer', 'Style', 'Ship Date', 'Month', 'Factory', 'Floor', 'Pcs']];
    shown.forEach(function (i) { var r = D[i]; r.parts.forEach(function (x) { rows.push([r.job, r.buyer, r.style, r.ship, mName(x.m), x.f, x.fl, x.q]); }); });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + rows.map(function (r) { return r.map(function (v) { return '"' + v + '"'; }).join(','); }).join('\r\n')], { type: 'text/csv' }));
    a.download = 'Production-Month-Unit.csv';
    a.click();
  }

  var root = document.querySelector('.pm');
  root.addEventListener('change', function (e) {
    var t = e.target, d = t.dataset;
    if (d.sel) { if (t.checked) sel[d.sel] = 1; else delete sel[d.sel]; }
    else if (t.id === 'pmAll') { sel = {}; if (t.checked) shown.forEach(function (i) { if (free(D[i]).length) sel[i] = 1; }); }
    else if (d.k) {
      var r = D[d.i], x = r.parts[d.j];
      if (d.k === 'q') {
        /* the other split takes the balance, so the total always equals To Make */
        var other = r.parts.filter(function (y) { return !y.b && y !== x; }).pop();
        var v = Math.max(0, Math.min(Math.round(+t.value || 0), x.q + other.q));
        other.q += x.q - v; x.q = v;
      } else if (d.k !== 'm' || t.value) x[d.k] = t.value;
    } else if (['pmM', 'pmF', 'pmFl'].indexOf(t.id) > -1) return state();
    draw();
  });
  root.addEventListener('click', function (e) {
    var t = e.target.closest('button'); if (!t) return;
    var d = t.dataset;
    if (d.step) { var el = $(d.step); el.value = shift(el.value || '2026-12', +d.n); if (d.step === 'pmFrom') draw(); else state(); }
    else if (d.split) {
      var r = D[d.split], x = free(r).sort(function (a, b) { return b.q - a.q; })[0], half = Math.floor(x.q / 2);
      if (!half) return;
      x.q -= half; r.parts.push({ m: shift(x.m, 1), f: x.f, fl: x.fl, q: half, b: false }); draw();
    } else if (t.hasAttribute('data-del')) {
      var row = D[d.i], gone = row.parts.splice(d.j, 1)[0]; free(row)[0].q += gone.q; draw();
    } else if (t.id === 'pmSet') {
      Object.keys(sel).forEach(function (i) {
        free(D[i]).forEach(function (x) { if ($('pmM').value) x.m = $('pmM').value; if ($('pmF').value) x.f = $('pmF').value; if ($('pmFl').value) x.fl = $('pmFl').value; });
      }); draw();
    } else if (t.id === 'pmAuto') { Object.keys(sel).forEach(function (i) { D[i].parts = copy(auto[i]); }); draw(); }
    else if (t.id === 'pmSave') {
      saved = snap();
      try { localStorage.setItem(KEY, saved); } catch (x) {}
      t.disabled = true; t.textContent = 'Saved ✓';
    } else if (t.id === 'pmReport') location.href = '/Planning/planning-capacity-report';
    else if (t.id === 'pmShow') draw();
  });
  $('pmQ').addEventListener('input', draw);
  document.addEventListener('click', function (e) { if (e.target.closest('#stExport')) { e.stopPropagation(); report(); } }, true);
  draw();
})();
</script>
@endverbatim
@endsection
