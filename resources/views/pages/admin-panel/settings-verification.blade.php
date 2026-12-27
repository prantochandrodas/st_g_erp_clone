@extends('layouts.app')

@section('title')
@verbatim
Formula Check · ST G-ERP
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
#fvApp{--ln:#e5e9f0;--mu:#64748b;font-size:13px;color:#0f172a;display:grid;grid-template-columns:minmax(0,1fr);gap:14px}
#fvApp *{box-sizing:border-box}
#fvApp [hidden]{display:none!important}
#fvApp .card{background:#fff;border:1px solid var(--ln);border-radius:14px;box-shadow:0 2px 8px rgba(15,23,42,.04);overflow:hidden}
#fvApp .top{display:flex;flex-wrap:wrap;gap:8px;justify-content:space-between;align-items:center;padding:13px 16px;border-bottom:1px solid var(--ln)}
#fvApp h2{margin:0;font-size:14px;font-weight:800}
#fvApp .pill{display:inline-block;padding:3px 11px;border-radius:20px;background:#e6f7f1;color:#0f766e;font-weight:800;font-size:11.5px}
#fvApp .pill.bad{background:#fee2e2;color:#b91c1c}
#fvApp .bar{height:4px;background:#fee2e2}
#fvApp .bar i{display:block;height:100%;background:#10b981;transition:width .3s}
#fvApp .ref{margin:0;padding:14px 16px;color:var(--mu);line-height:1.7}
#fvApp .tools{display:flex;flex-wrap:wrap;gap:8px;padding:0 16px 14px}
#fvApp .btn{flex:0 0 auto!important;min-height:36px;padding:0 14px;border:1px solid var(--ln)!important;border-radius:9px;background:#fff!important;color:#0f172a!important;font:inherit;font-weight:700;cursor:pointer}
#fvApp .btn[aria-pressed=true],#fvApp .btn[aria-expanded=true]{background:#111827!important;color:#fff!important}
#fvApp .btn:focus-visible,#fvApp input:focus-visible,#fvApp a:focus-visible{outline:2px solid #4f46e5;outline-offset:2px}
#fvApp .edit{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;padding:0 16px 14px}
#fvApp label{display:grid;gap:4px;margin:0;font-size:12px;color:var(--mu)}
#fvApp input{width:100%;height:38px;padding:0 10px;border:1px solid var(--ln);border-radius:9px;font:inherit;font-size:13px;color:#0f172a;background:#fff}
#fvApp .scroll{overflow-x:auto}
#fvApp table{width:100%;border-collapse:collapse;margin:0}
#fvApp th{padding:10px 8px;background:#f8fafc;color:var(--mu);font-size:11px;font-weight:800;text-transform:uppercase;text-align:right;border-bottom:1px solid var(--ln);white-space:nowrap}
#fvApp td{padding:9px 8px;text-align:right;border-bottom:1px solid #f1f5f9;background:#fff;font-variant-numeric:tabular-nums;white-space:nowrap}
#fvApp :is(th,td):first-child{text-align:left;padding-left:16px}
#fvApp td small{display:block;color:#94a3b8;font-size:11px;white-space:normal}
#fvApp .st{text-align:center;width:120px}
#fvApp .neg{color:#e11d48;font-weight:800}
#fvApp .note{margin:0;padding:18px 16px;color:var(--mu)}
#fvApp .note a{color:#0f172a;font-weight:700}
@media (max-width:700px){
 #fvApp table,#fvApp tbody,#fvApp tr,#fvApp td{display:block}
 #fvApp thead{display:none}
 #fvApp tr{display:grid;grid-template-columns:1fr 1fr;border-bottom:1px solid var(--ln);padding:8px 2px}
 #fvApp td{border:0;text-align:left;padding:4px 12px!important;white-space:normal;width:auto}
 #fvApp td::before{content:attr(data-l);display:block;font-size:10px;font-weight:700;text-transform:uppercase;color:var(--mu)}
 #fvApp td.name{font-weight:700}
 #fvApp td.name::before,#fvApp #fvChecks td.st::before{display:none}
 #fvApp #fvChecks td.name{grid-area:1/1}
 #fvApp #fvChecks td.st{grid-area:1/2;text-align:right}
 #fvApp input{font-size:16px}
}
@media print{#fvApp .tools,#fvApp .edit{display:none}}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Formula Check</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="fvApp">
  <section class="card">
    <div class="top"><h2>Calculation engine self-test</h2><span class="pill" id="fvScore" role="status"></span></div>
    <div class="bar"><i id="fvBar"></i></div>
    <p class="ref" id="fvRef"></p>
    <div class="tools">
      <button type="button" class="btn" id="fvFail" aria-pressed="false">Show failed only</button>
      <button type="button" class="btn" id="fvToggle" aria-expanded="false">Try other values</button>
      <button type="button" class="btn" id="fvReset" hidden>Reset to reference row</button>
    </div>
    <div class="edit" id="fvEdit" hidden></div>
    <table><thead><tr><th>Metric</th><th>Excel expected</th><th>Engine result</th><th class="st">Status</th></tr></thead><tbody id="fvChecks"></tbody></table>
  </section>

  <section class="card">
    <div class="top"><h2>Reference row stored in the database</h2></div>
    <div class="scroll"><table>
      <thead><tr><th>Date</th><th>Line</th><th>Buyer / Style</th><th>SMV</th><th>OP</th><th>HP</th><th>Target/hr</th><th>Output</th><th>Avail min</th><th>Earned min</th><th>CM $</th><th>Cost $</th><th>P / L</th></tr></thead>
      <tbody><tr>
        <td data-l="Date">16-Nov-2026</td><td data-l="Line">2F-10</td><td data-l="Buyer / Style">SOL CO. — 816-00 / 817-04</td><td data-l="SMV">21.0</td><td data-l="OP">28</td><td data-l="HP">5</td><td data-l="Target/hr">280</td><td data-l="Output">1</td><td data-l="Avail min">18,240</td><td data-l="Earned min">21</td><td data-l="CM $">1.570</td><td data-l="Cost $">603.74</td><td data-l="P / L" class="neg">-602.17</td>
      </tr></tbody>
    </table></div>
    <p class="note">Open the <a href="/Reports/reports-floor-report">1st FLOOR report for 01-Dec-2025</a> to see this row inside the full report.</p>
  </section>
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
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  /* reference row: 01-Dec-2025, Line 1 (1F-1), PIAZZA 78146, PANT */
  var BASE = { smv: 9.04, op: 35, hp: 12, tph: 115, out: 1100, reg: 7, ot1: 47, ot2: 42, ot3: 42, ot4: 15, cm: 0.87, cpm: 0.0331 };
  var LABEL = { smv: 'SMV', op: 'Operators', hp: 'Helpers', tph: 'Target/hr', out: 'Output', reg: 'Regular hours', ot1: 'OT slot 1', ot2: 'OT slot 2', ot3: 'OT slot 3', ot4: 'OT slot 4', cm: 'CM $', cpm: 'CPM $' };

  /* [name, formula, Excel expected, decimals] */
  var CHECKS = [
    ['Manpower', 'OP + HP', 47, 0],
    ['Total Available Min', '(Manpower × Regular hours + total OT) × 60', 28500, 0],
    ['Total HR (working hour)', 'Available min ÷ (Manpower × 60)', 10.11, 2],
    ["Day's Target", 'Target/hr × Total HR', 1162.65, 2],
    ['Earned Min', 'Output × SMV', 9944, 0],
    ['Target Efficiency %', 'Target/hr × SMV ÷ (Manpower × 60) × 100', 36.87, 2],
    ["Today's Efficiency %", 'Earned min ÷ Available min × 100', 34.89, 2],
    ['Achievement %', "Output ÷ Day's Target × 100", 94.61, 2],
    ['Avg Prod / hr', 'Output ÷ Total HR', 108.8, 1],
    ['Target Earn Value $', "Day's Target × CM", 1011.51, 2],
    ['Actual Earn Value $', 'Output × CM', 957, 2],
    ['Cost $', 'Available min × CPM', 943.35, 2],
    ['Profit / Loss $', 'Actual earn value − Cost', 13.65, 2]
  ];

  function round(n, d) { var f = Math.pow(10, d); return Math.round((n + 1e-9) * f) / f; }
  function engine(v) {
    var mp = v.op + v.hp;
    var min = (mp * v.reg + v.ot1 + v.ot2 + v.ot3 + v.ot4) * 60;
    var hr = round(min / (mp * 60), 2);            /* Excel rounds hours before using them */
    var target = round(v.tph * hr, 2), earned = v.out * v.smv;
    var actual = v.out * v.cm, cost = round(min * v.cpm, 2);
    return [mp, min, hr, target, earned, v.tph * v.smv / (mp * 60) * 100, earned / min * 100,
      v.out / target * 100, v.out / hr, target * v.cm, actual, cost, actual - cost];
  }

  var values = Object.assign({}, BASE);

  function draw() {
    var result = engine(values), pass = 0, body = $('fvChecks'), onlyFail = $('fvFail').getAttribute('aria-pressed') === 'true';
    body.textContent = '';
    CHECKS.forEach(function (c, i) {
      var n = isFinite(result[i]) ? round(result[i], c[3]) : NaN, ok = n === c[2];
      if (ok) pass++;
      if (ok && onlyFail) return;
      var money = i >= 10;
      var show = isNaN(n) ? '—' : money ? n.toFixed(2) : String(n);
      if (i === 12 && n > 0) show = '+' + show;
      var tr = body.insertRow();
      tr.innerHTML = '<td class="name">' + c[0] + '<small>' + c[1] + '</small></td>' +
        '<td data-l="Excel expected">' + (money ? c[2].toFixed(2) : c[2]) + '</td>' +
        '<td data-l="Engine result"' + (n < 0 ? ' class="neg"' : '') + '>' + show + '</td>' +
        '<td class="st"><span class="pill' + (ok ? '">PASS' : ' bad">FAIL') + '</span></td>';
    });
    if (!body.rows.length) body.insertRow().innerHTML = '<td colspan="4">No failed checks. All formulas match.</td>';
    $('fvScore').textContent = pass + '/' + CHECKS.length + ' passed';
    $('fvScore').classList.toggle('bad', pass < CHECKS.length);
    $('fvBar').style.width = pass / CHECKS.length * 100 + '%';
    var v = values;
    $('fvRef').textContent = 'Reference row: 01-Dec-2025 · Line 1 (1F-1) · PIAZZA 78146 · PANT · SMV ' + v.smv + ' · OP ' + v.op + ' · HP ' + v.hp +
      ' · Target/hr ' + v.tph + ' · Output ' + v.out + ' · OT ' + [v.ot1, v.ot2, v.ot3, v.ot4].join('/') + ' · CM ' + v.cm + ' · CPM ' + v.cpm + '.';
  }

  function inputs() {
    $('fvEdit').textContent = '';
    Object.keys(BASE).forEach(function (k) {
      var l = document.createElement('label'), i = document.createElement('input');
      i.type = 'number'; i.min = 0; i.step = 'any'; i.value = values[k];
      i.oninput = function () { values[k] = parseFloat(i.value) || 0; $('fvReset').hidden = false; draw(); };
      l.append(LABEL[k], i); $('fvEdit').appendChild(l);
    });
  }

  $('fvFail').onclick = function () { this.setAttribute('aria-pressed', this.getAttribute('aria-pressed') !== 'true'); draw(); };
  $('fvToggle').onclick = function () {
    $('fvEdit').hidden = !$('fvEdit').hidden;
    this.setAttribute('aria-expanded', !$('fvEdit').hidden);
  };
  $('fvReset').onclick = function () { values = Object.assign({}, BASE); this.hidden = true; inputs(); draw(); };

  var h = document.querySelector('.st-title h1'), s = document.querySelector('.st-title small');
  if (h) h.textContent = 'Formula Verification';
  if (s) s.textContent = 'Every §6 formula tested against the verified Excel row';
  document.title = 'Formula Check · ST G-ERP';
  inputs(); draw();
})();
</script>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
