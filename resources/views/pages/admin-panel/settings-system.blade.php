@extends('layouts.app')

@section('title')
@verbatim
Company, Backup &amp; Audit · ST G-ERP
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
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
<script src="/assets/js/theme.js"></script>
<script src="/assets/js/filter-keep.js"></script>
<link href="/assets/css/ref-theme.css" rel="stylesheet"/><link href="/assets/fa/css/all.min.css" rel="stylesheet"/><link href="/assets/css/chrome.css" rel="stylesheet"/><link rel="stylesheet" href="/assets/css/copyright-footer.css">
<link href="/assets/css/responsive.css" rel="stylesheet"/>
<style>
#cbApp{--ac:#4f46e5;--ink:#0f172a;--mu:#64748b;--ln:#e5e9f0;color:var(--ink);font-size:13px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
#cbApp *{box-sizing:border-box}
#cbApp .cb-card{background:#fff;border:1px solid var(--ln);border-radius:14px;box-shadow:0 2px 8px rgba(15,23,42,.04);min-width:0}
#cbApp .w,#cbApp .cb-stats{grid-column:1/-1}
#cbApp .cb-stats{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
#cbApp .cb-stats>div{padding:14px 16px;min-height:96px}
#cbApp .cb-stats span{display:block;font-weight:600;color:#475569}
#cbApp .cb-stats b{display:block;font-size:26px;font-weight:800;margin-top:4px}
#cbApp small{color:var(--mu);font-size:11.5px}
#cbApp header{display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px;padding:12px 16px;border-bottom:1px solid var(--ln)}
#cbApp header b{font-size:14px}
#cbApp .cb-body{padding:16px}
#cbApp .cb-row{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end}
#cbApp label{display:grid;gap:4px;margin:0;font-size:12px;color:var(--mu)}
#cbApp input,#cbApp select{height:38px;width:100%;padding:0 12px;border:1px solid var(--ln);border-radius:9px;background:#fff;font:inherit;font-size:13px;color:var(--ink)}
#cbApp .cb-btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 18px;border:1px solid #111827;border-radius:9px;background:#111827;color:#fff;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}
#cbApp .cb-btn.alt{background:#fff;color:var(--ink);border-color:var(--ln)}
#cbApp .cb-btn:disabled{opacity:.4;cursor:default}
#cbApp :is(button,input,select,a):focus-visible{outline:2px solid var(--ac);outline-offset:2px}
#cbApp .cb-date{display:grid;grid-template-columns:38px minmax(0,180px) 38px;gap:4px 6px}
#cbApp .cb-date label{grid-column:1/-1}
#cbApp .cb-date .cb-btn{padding:0}
#cbApp .cb-date .td{grid-column:2;justify-self:start;min-height:30px;padding:0 12px;border:0;background:#eef2ff;color:#3730a3}
#cbApp p{margin:10px 0 0;color:var(--mu);font-size:12px;line-height:1.6}
#cbApp .cb-msg{display:block;margin-top:8px;color:#15803d;font-weight:700;font-size:12px}
#cbApp .cb-msg.bad{color:#b91c1c}
#cbApp .cb-drop{display:block;flex:1 1 220px;min-width:0;border:1.5px dashed #cbd5e1;border-radius:10px;padding:8px}
#cbApp .cb-drop.over{border-color:var(--ac);background:#eef2ff}
#cbApp .cb-drop input{border:0;height:auto;padding:4px}
#cbApp .cb-scroll{max-height:440px;overflow:auto}
#cbApp table{width:100%;border-collapse:collapse;margin:0}
#cbApp th{position:sticky;top:0;background:#f8fafc;padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;color:var(--mu);border-bottom:1px solid var(--ln)}
#cbApp td{padding:9px 16px;text-align:left;border-bottom:1px solid #f1f5f9;background:#fff}
#cbApp .tag{display:inline-block;padding:2px 9px;border-radius:20px;background:#eef2ff;color:#3730a3;font-weight:700;font-size:11.5px}
#cbApp .tag.bad{background:#fee2e2;color:#b91c1c}
@media (max-width:1200px){#cbApp .cb-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media (max-width:900px){#cbApp{grid-template-columns:minmax(0,1fr)}}
@media (max-width:640px){
 #cbApp .cb-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
 #cbApp .cb-stats b{font-size:22px}
 #cbApp .cb-row>*{flex:1 1 100%}
 #cbApp .cb-date{grid-template-columns:44px minmax(0,1fr) 44px}
 #cbApp input,#cbApp select{font-size:16px}
 #cbApp table,#cbApp tbody{display:block}
 #cbApp thead{display:none}
 #cbApp tr{display:grid;grid-template-columns:1fr auto;padding:10px 14px;border-bottom:1px solid var(--ln)}
 #cbApp td{display:block;border:0;padding:2px 0}
 #cbApp td[data-l]::before{content:attr(data-l) ": ";color:var(--mu)}
}
@media print{#cbApp .cb-card:not(.log),#cbApp .cb-tools{display:none}#cbApp .cb-scroll{max-height:none}}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Company, Backup &amp; Audit</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="cbApp">
  <div class="cb-stats" id="cbStats"></div>

  <section class="cb-card w">
    <header><b>Company / group</b><small>this name appears in the sidebar, login screen and window title</small></header>
    <div class="cb-body">
      <div class="cb-row">
        <label style="flex:1 1 320px">Factory / group name<input id="cbName" value="Farseeing Knit Composite Ltd."></label>
        <label style="flex:0 1 160px">Short code<input id="cbCode" value="FKCL" maxlength="5"></label>
        <button type="button" class="cb-btn" id="cbSave">Save name</button>
      </div>
      <p>Short code (max 5 letters) is used for the logo mark and report headers. Leave it empty to auto-generate.</p>
      <span class="cb-msg" id="cbNameMsg" role="status"></span>
    </div>
  </section>

  <section class="cb-card w">
    <header><b>Recalculate efficiency &amp; cost</b><small>after changing CPM or Regular Hours (Master Data → CPM &amp; Working Hour)</small></header>
    <div class="cb-body">
      <div class="cb-row">
        <div class="cb-date">
          <label for="cbDate">From date (empty = all)</label>
          <button type="button" class="cb-btn alt" data-day="-1" aria-label="Previous day">‹</button>
          <input type="date" id="cbDate" data-today-btn="1">
          <button type="button" class="cb-btn alt" data-day="1" aria-label="Next day">›</button>
          <button type="button" class="cb-btn alt td" data-day="0">Today</button>
        </div>
        <button type="button" class="cb-btn" id="cbCalc">Recalculate</button>
      </div>
      <p>Available min = morning manpower × Regular Hours × 60 + OT manpower × 60 · cost = available min × CPM. Rows whose figures do not change are left as they are.</p>
      <span class="cb-msg" id="cbCalcMsg" role="status"></span>
    </div>
  </section>

  <section class="cb-card">
    <header><b>Backup</b></header>
    <div class="cb-body">
      <p style="margin:0 0 12px">Daily backup: copy the downloaded file to <code>D:\erp-backup\</code>.</p>
      <button type="button" class="cb-btn" id="cbDown">Download database backup</button>
      <p>Keep 30 days. Copy weekly to USB or a cloud folder.</p>
      <div class="cb-row" style="margin-top:14px">
        <a class="cb-btn" href="/Admin-Panel/settings-erpnext-sync">Import data from ERPNext</a>
        <a class="cb-btn" href="/Merchandising/settings-approval-ladders">Approval steps</a>
      </div>
      <span class="cb-msg" id="cbBackMsg" role="status"></span>
    </div>
  </section>

  <section class="cb-card">
    <header><b>Restore</b></header>
    <div class="cb-body">
      <div class="cb-row">
        <label class="cb-drop" id="cbDrop">Choose or drop a backup file (.json)<input type="file" id="cbFile" accept=".json"></label>
        <button type="button" class="cb-btn" id="cbRestore" disabled>Restore</button>
      </div>
      <p>The current file is kept alongside with a timestamp before replacing.</p>
      <span class="cb-msg" id="cbRestMsg" role="status"></span>
    </div>
  </section>

  <section class="cb-card w log">
    <header><b>Audit log</b><small id="cbCount"></small></header>
    <div class="cb-row cb-tools" style="padding:10px 16px">
      <input type="search" id="cbQ" placeholder="Search user, table, date" aria-label="Search audit log" style="flex:1 1 240px;width:auto">
      <select id="cbAct" aria-label="Filter by action" style="flex:0 1 180px"><option value="">All actions</option></select>
    </div>
    <div class="cb-scroll">
      <table><thead><tr><th>When</th><th>User</th><th>Table</th><th>Record</th><th>Action</th></tr></thead><tbody id="cbRows"></tbody></table>
    </div>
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
  var A = 'System Administrator';

  var stats = [['Order Sheet','7,276','styles'],['Lines','37'],['Cutting rows','2,717'],['Input rows','4,629'],['Sewing rows','6,418'],['Finishing rows','3,546']];

  /* [when, user, table, record, action] */
  var log = [
    ['2026-12-18 16:06:00',A,'users',1,'login'],['2026-12-17 23:17:48',A,'users',1,'login'],
    ['2026-12-17 22:15:03','—','cut_bundle_set',1,'print'],['2026-12-17 22:14:49','—','cut_bundle',1,'make'],
    ['2026-12-17 22:14:35','—','cut_lay',1,'cut'],['2026-12-17 11:06:42',A,'users',1,'login'],
    ['2026-12-16 05:17:52',A,'users',1,'login'],['2026-12-16 05:17:30','—','users',0,'login_fail'],
    ['2026-12-16 05:17:13','—','users',0,'login_fail'],['2026-12-15 14:44:50',A,'users',1,'login'],
    ['2026-12-14 10:14:44',A,'users',1,'login']
  ];

  stats.forEach(function (s) {
    var d = document.createElement('div'); d.className = 'cb-card';
    d.innerHTML = '<span>' + s[0] + '</span><b>' + s[1] + '</b><small>' + (s[2] || '') + '</small>';
    $('cbStats').appendChild(d);
  });

  function pad(n) { return String(n).padStart(2, '0'); }
  function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function now() { var d = new Date(); return ymd(d) + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds()); }
  function say(id, text, bad) { $(id).textContent = text; $(id).classList.toggle('bad', !!bad); }
  function add(table, action) { log.unshift([now(), A, table, 1, action]); log.length = Math.min(log.length, 60); actions(); draw(); }

  function actions() {
    var s = $('cbAct'), keep = s.value;
    s.length = 1;
    log.map(function (r) { return r[4]; }).filter(function (v, i, a) { return a.indexOf(v) === i; })
      .forEach(function (v) { s.add(new Option(v, v)); });
    s.value = keep;
  }

  function draw() {
    var q = $('cbQ').value.toLowerCase(), act = $('cbAct').value, body = $('cbRows');
    var list = log.filter(function (r) { return (!act || r[4] === act) && r.join(' ').toLowerCase().indexOf(q) > -1; });
    body.textContent = '';
    list.forEach(function (r) {
      var tr = body.insertRow();
      r.forEach(function (v, i) {
        var td = tr.insertCell();
        if (i === 2) td.dataset.l = 'Table';
        if (i === 3) td.dataset.l = 'Record';
        if (i < 4) { td.textContent = v; return; }
        var t = document.createElement('span'); t.className = 'tag' + (v === 'login_fail' ? ' bad' : ''); t.textContent = v; td.appendChild(t);
      });
    });
    if (!list.length) { var c = body.insertRow().insertCell(); c.colSpan = 5; c.textContent = 'No matching actions. Clear the search or filter.'; }
    $('cbCount').textContent = list.length + ' of last ' + log.length + ' actions';
  }
  $('cbQ').oninput = $('cbAct').onchange = draw;

  $('cbSave').onclick = function () {
    var n = $('cbName').value.trim();
    if (!n) { say('cbNameMsg', 'Enter the factory or group name.', true); $('cbName').focus(); return; }
    var c = $('cbCode').value.trim() || n.split(/\s+/).map(function (w) { return w.charAt(0); }).join('').slice(0, 5);
    $('cbCode').value = c.toUpperCase();
    document.title = 'Company, Backup & Audit · ' + n;
    add('company', 'update'); say('cbNameMsg', 'Name saved.');
  };

  document.querySelectorAll('#cbApp [data-day]').forEach(function (b) {
    b.onclick = function () {
      var step = +b.dataset.day, v = $('cbDate').value;
      var d = step && v ? new Date(v + 'T00:00:00') : new Date();
      d.setDate(d.getDate() + step);
      $('cbDate').value = ymd(d);
    };
  });
  $('cbCalc').onclick = function () {
    add('efficiency', 'recalculate');
    say('cbCalcMsg', 'Recalculated ' + ($('cbDate').value ? 'from ' + $('cbDate').value : 'all dates') + ' (demo).');
  };

  $('cbDown').onclick = function () {
    var data = { company: $('cbName').value, code: $('cbCode').value, stats: stats, audit: log };
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' }));
    a.download = 'erp-backup-' + ymd(new Date()) + '.json'; a.click();
    add('database', 'backup'); say('cbBackMsg', 'Backup downloaded.');
  };
  var file, armed;
  function pick(f) {
    file = f; armed = false;
    $('cbRestore').disabled = !f; $('cbRestore').textContent = 'Restore';
    say('cbRestMsg', f ? 'Selected: ' + f.name : '');
  }
  $('cbFile').onchange = function () { pick(this.files[0]); };
  ['dragover', 'dragleave', 'drop'].forEach(function (type) {
    $('cbDrop').addEventListener(type, function (e) {
      e.preventDefault();
      this.classList.toggle('over', type === 'dragover');
      if (type === 'drop') pick(e.dataTransfer.files[0]);
    });
  });
  /* two clicks, so data is never replaced by accident */
  $('cbRestore').onclick = function () {
    if (!armed) { armed = true; this.textContent = 'Click again to replace'; return; }
    file.text().then(function (t) {
      var d = JSON.parse(t);
      if (!d.company || !Array.isArray(d.audit)) throw new Error('bad file');
      $('cbName').value = d.company; $('cbCode').value = d.code || '';
      log = d.audit.slice(0, 60); add('database', 'restore');
      pick(); $('cbFile').value = ''; say('cbRestMsg', 'Backup restored.');
    }).catch(function () { pick(); $('cbFile').value = ''; say('cbRestMsg', 'This is not a valid backup file. Choose a .json backup from this page.', true); });
  };

  var sub = document.querySelector('.st-title small');
  if (sub) sub.textContent = 'Admin Panel';
  actions(); draw();
})();
</script>
<script src="/assets/js/datepicker.js"></script>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
