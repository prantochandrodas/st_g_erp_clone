@extends('layouts.app')

@section('title')
@verbatim
ERPNext Sync · ST G-ERP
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
#imApp{--ac:#4f46e5;--ln:#e5e9f0;--mu:#64748b;font-size:13px;color:#0f172a;display:grid;gap:14px}
#imApp *{box-sizing:border-box}
#imApp [hidden]{display:none!important}
#imApp .card{background:#fff;border:1px solid var(--ln);border-radius:14px;box-shadow:0 2px 8px rgba(15,23,42,.04);min-width:0}
#imApp h2{margin:0;padding:13px 16px;font-size:14px;font-weight:800;border-bottom:1px solid var(--ln)}
#imApp .body{padding:16px}
#imApp p{margin:0 0 12px;color:var(--mu);line-height:1.6;overflow-wrap:anywhere}
#imApp .row{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
#imApp .drop{flex:0 1 340px;min-width:0;margin:0;border:1.5px dashed #cbd5e1;border-radius:10px;padding:7px 10px}
#imApp .drop.over{border-color:var(--ac);background:#eef2ff}
#imApp .drop input{width:100%;font-size:13px}
#imApp .btn{flex:0 0 auto!important;width:auto;display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 18px;border:1px solid #111827;border-radius:9px;background:#111827;color:#fff;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}
#imApp .btn.alt{background:#fff!important;color:#0f172a!important;border-color:var(--ln)!important}
#imApp .btn:disabled{opacity:.4;cursor:default}
#imApp ul{margin:14px 0 0;padding-left:20px;color:var(--mu);line-height:1.8;list-style:disc}
#imApp .msg{display:block;margin-top:10px;font-weight:700;color:#15803d}
#imApp .msg.bad{color:#b91c1c}
#imApp .scroll{overflow-x:auto}
#imApp table{width:100%;border-collapse:collapse;margin:0 0 14px}
#imApp th,#imApp td{padding:10px 12px;border-bottom:1px solid var(--ln);text-align:right;background:#fff}
#imApp th{font-size:11px;text-transform:uppercase;color:var(--mu);background:#f8fafc}
#imApp :is(th,td):first-child{text-align:left}
@media (max-width:640px){
 #imApp .drop{flex:1 1 100%}
 #imApp .row .btn{flex:1 1 100%!important}
 #imApp thead{display:none}
 #imApp table,#imApp tbody,#imApp tr,#imApp td{display:block}
 #imApp tr{border:1px solid var(--ln);border-radius:10px;margin-bottom:8px}
 #imApp td{display:flex;justify-content:space-between;gap:10px;border:0;padding:6px 12px}
 #imApp td::before{content:attr(data-l);color:var(--mu)}
}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Import data from ERPNext</h1><small>Admin Panel</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="imApp">
  <div><a class="btn alt" href="/Admin-Panel/settings-system">← Company, Backup &amp; Audit</a></div>
  <section class="card">
    <h2>1 · Check the file</h2>
    <div class="body">
      <p>Choose the data backup downloaded from erpnext.shangugroup.com (<code>erpnext-data-backup-*.json</code>). Checking only shows what would change; nothing is saved yet.</p>
      <div class="row">
        <label class="drop" id="imDrop"><input type="file" id="imFile" accept=".json" aria-label="ERPNext backup file"></label>
        <button type="button" class="btn" id="imCheck" disabled>Check file</button>
        <button type="button" class="btn alt" id="imSample">Try sample data</button>
      </div>
      <span class="msg" id="imMsg" role="status"></span>
      <ul>
        <li>Dates after <b>2026-11-16</b>: ERPNext values are used (new rows added, changed rows updated).</li>
        <li>Dates on or before 2026-11-16: rows missing here are added; rows that differ are kept as they are here.</li>
        <li>New orders, buyers and items from ERPNext are added. Running the same file twice changes nothing.</li>
        <li>A database backup is made automatically before anything is written.</li>
      </ul>
    </div>
  </section>
  <section class="card" id="imStep2" hidden>
    <h2>2 · Review and import</h2>
    <div class="body">
      <p id="imName"></p>
      <div class="scroll"><table><thead><tr><th>Data set</th><th>Rows</th><th>After 16 Nov</th><th>On or before</th><th>No date</th></tr></thead><tbody id="imRows"></tbody></table></div>
      <div class="row">
        <button type="button" class="btn" id="imRun">Import data</button>
        <button type="button" class="btn alt" id="imCancel">Cancel</button>
      </div>
      <span class="msg" id="imDone" role="status"></span>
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
  var CUT = '2026-11-16', file, armed;
  var sample = {
    orders: [{ date: '2026-11-10' }, { date: '2026-12-02' }, { date: '2026-12-18' }],
    cutting: [{ date: '2026-11-16' }, { date: '2026-12-01' }],
    buyers: [{ name: 'Sample buyer' }]
  };

  function say(id, text, bad) { $(id).textContent = text; $(id).classList.toggle('bad', !!bad); }
  function reset() { $('imStep2').hidden = true; armed = false; say('imDone', ''); $('imRun').disabled = false; $('imRun').textContent = 'Import data'; }
  function pick(f) { file = f; reset(); $('imCheck').disabled = !f; say('imMsg', f ? 'Selected: ' + f.name : ''); }

  /* every list in the file is one data set */
  function review(data, name) {
    var keys = Object.keys(data || {}).filter(function (k) { return Array.isArray(data[k]); });
    if (!keys.length) throw new Error('no data');
    reset();
    $('imRows').textContent = '';
    keys.forEach(function (k) {
      var after = 0, before = 0, none = 0;
      data[k].forEach(function (r) {
        var d = String((r && (r.date || r.posting_date || r.transaction_date)) || '').slice(0, 10);
        if (!d) none++; else if (d > CUT) after++; else before++;
      });
      var tr = $('imRows').insertRow();
      [['Data set', k], ['Rows', data[k].length], ['After 16 Nov', after], ['On or before', before], ['No date', none]].forEach(function (c) {
        var td = tr.insertCell(); td.dataset.l = c[0]; td.textContent = c[1];
      });
    });
    $('imName').textContent = name + ' · nothing has been saved yet.';
    $('imStep2').hidden = false;
    $('imStep2').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  $('imFile').onchange = function () { pick(this.files[0]); };
  ['dragover', 'dragleave', 'drop'].forEach(function (type) {
    $('imDrop').addEventListener(type, function (e) {
      e.preventDefault();
      this.classList.toggle('over', type === 'dragover');
      if (type === 'drop') pick(e.dataTransfer.files[0]);
    });
  });
  $('imCheck').onclick = function () {
    file.text().then(function (t) { review(JSON.parse(t), file.name); say('imMsg', 'File checked.'); })
      .catch(function () { reset(); say('imMsg', 'This file could not be read. Choose an ERPNext data backup in .json format.', true); });
  };
  $('imSample').onclick = function () { pick(); $('imFile').value = ''; review(sample, 'Sample data'); };
  $('imCancel').onclick = function () { pick(); $('imFile').value = ''; };
  $('imRun').onclick = function () {
    if (!armed) { armed = true; this.textContent = 'Click again to import'; return; }
    this.disabled = true; this.textContent = 'Imported';
    say('imDone', 'Demo import finished. No database is connected, so nothing was written.');
  };
})();
</script>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
