@extends('layouts.app')

@section('title')
@verbatim
Admin Panel — Roles &amp; Access · ST G-ERP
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
#rlApp{--ac:#4f46e5;--ink:#0f172a;--mu:#64748b;--ln:#e5e9f0;--ok:#22c55e;color:var(--ink);font-size:13px}
#rlApp *{box-sizing:border-box}
#rlApp button,#rlApp input,#rlApp select{font-family:inherit}
#rlApp .rl-card{background:#fff;border:1px solid var(--ln);border-radius:12px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
#rlApp .rl-info{border-left:4px solid var(--ac);padding:12px 16px;margin-bottom:14px;color:#475569;line-height:1.6}
#rlApp .rl-grid{display:grid;grid-template-columns:290px minmax(0,1fr);gap:16px;align-items:start}
#rlApp .rl-h{padding:12px 14px;border-bottom:1px solid var(--ln);font-weight:800;font-size:14px}
#rlApp input:not([type=checkbox]),#rlApp select{width:100%;height:38px;padding:0 12px;border:1px solid var(--ln);border-radius:9px;background:#fff;color:var(--ink);font-size:13px}
#rlApp input:focus-visible,#rlApp select:focus-visible,#rlApp button:focus-visible{outline:2px solid var(--ac);outline-offset:2px}
#rlApp .rl-find{padding:10px 10px 4px}
#rlApp .rl-list{max-height:calc(100vh - 260px);min-height:260px;overflow-y:auto;padding:6px}
#rlApp .rl-role{display:block;width:100%;text-align:left;border:0;background:none;padding:8px 12px;border-radius:9px;cursor:pointer;color:var(--ink)}
#rlApp .rl-role:hover{background:#f1f5f9}
#rlApp .rl-role b{display:block;font-size:13.5px}
#rlApp .rl-role small{color:var(--mu);font-size:11px}
#rlApp .rl-role.on{background:var(--ac);color:#fff}
#rlApp .rl-role.on small{color:#e0e7ff}
#rlApp .rl-new{border-top:1px solid var(--ln);padding:12px;display:grid;gap:8px;background:#f8fafc;border-radius:0 0 12px 12px}
#rlApp .rl-new summary{font-weight:800;cursor:pointer}
#rlApp .rl-new>div{display:grid;gap:8px;margin-top:10px}
#rlApp .rl-btn{border:0;border-radius:9px;background:#111827;color:#fff;font-weight:700;font-size:13px;padding:9px 18px;cursor:pointer}
#rlApp .rl-btn:disabled{opacity:.4;cursor:default}
#rlApp .rl-btn.alt{background:#eef2ff;color:#3730a3}
#rlApp .rl-meta{display:grid;grid-template-columns:240px minmax(0,1fr);gap:12px;padding:14px;border-bottom:1px solid var(--ln)}
#rlApp .rl-meta label{font-weight:700;font-size:12px;color:#475569;display:grid;gap:5px;margin:0}
#rlApp .rl-tools{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:12px 14px;border-bottom:1px solid var(--ln)}
#rlApp .rl-tools .rl-btn{border-radius:20px;padding:6px 14px;font-size:12px}
#rlApp .rl-tools input{width:220px!important;margin-left:auto}
#rlApp .rl-tip{color:var(--mu);font-size:12px}
#rlApp table{width:100%;border-collapse:collapse;margin:0}
#rlApp th{padding:10px 14px;font-size:11px;font-weight:800;text-transform:uppercase;color:var(--mu);background:#f8fafc;border-bottom:1px solid var(--ln);text-align:left}
#rlApp td{padding:10px 14px;border-bottom:1px solid #f1f5f9;text-align:left;vertical-align:middle;background:#fff}
#rlApp td.n{font-weight:700;white-space:nowrap}
#rlApp td.d{color:var(--mu);font-size:12px}
#rlApp .c{text-align:center;width:90px}
#rlApp .rl-vo{color:#94a3b8;font-size:11.5px}
#rlApp input.rl-sw{appearance:none;-webkit-appearance:none;width:42px!important;height:24px!important;min-width:0!important;min-height:0!important;margin:0;padding:0;border:0;border-radius:20px;background:#d8dee9!important;position:relative;cursor:pointer;vertical-align:middle;transition:background .2s}
#rlApp input.rl-sw::before{display:none}
#rlApp input.rl-sw::after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:transform .2s}
#rlApp input.rl-sw:checked{background:var(--ok)!important}
#rlApp input.rl-sw.e:checked{background:var(--ac)!important}
#rlApp input.rl-sw:checked::after{transform:translateX(18px)}
#rlApp input.rl-sw:disabled{opacity:.55;cursor:not-allowed}
#rlApp .rl-save{position:sticky;bottom:36px;z-index:5;display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:12px 14px;background:#fff;border-top:1px solid var(--ln);border-radius:0 0 12px 12px}
#rlApp .rl-state{margin-left:auto;color:var(--mu);font-size:12px}
#rlApp .rl-pick{display:none}
#rlApp [hidden]{display:none!important}
@media (max-width:1100px){
 #rlApp .rl-grid{grid-template-columns:minmax(0,1fr)}
 #rlApp .rl-pick{display:flex;justify-content:space-between;width:100%;padding:13px 14px;border:0;background:none;font-weight:800;font-size:14px;color:var(--ink)}
 #rlApp .rl-side>.rl-h{display:none}
 #rlApp .rl-body{display:none}
 #rlApp .rl-side.open .rl-body{display:block}
 #rlApp .rl-list{max-height:45vh;min-height:0}
}
@media (max-width:700px){
 #rlApp .rl-meta{grid-template-columns:minmax(0,1fr)}
 #rlApp .rl-tools input{width:100%!important;margin:0}
 #rlApp .rl-tip{width:100%}
 #rlApp table,#rlApp tbody{display:block}
 #rlApp thead{display:none}
 #rlApp tr{display:grid;grid-template-columns:minmax(0,1fr) 58px 58px;align-items:center;padding:10px 12px;border-bottom:1px solid var(--ln)}
 #rlApp td{display:block;border:0;padding:2px 0;width:auto}
 #rlApp td.n{white-space:normal;grid-area:1/1}
 #rlApp td.d{grid-area:2/1/3/4;padding-top:6px}
 #rlApp td.c{grid-row:1;width:auto;text-align:center}
 #rlApp td.c::before{content:attr(data-l);display:block;font-size:10px;font-weight:700;color:var(--mu)}
 #rlApp input,#rlApp select{font-size:16px!important}
 #rlApp .rl-save .rl-btn{flex:1}
 #rlApp .rl-state{width:100%;margin:0;text-align:center}
}
@media print{#rlApp .rl-side,#rlApp .rl-tools,#rlApp .rl-save{display:none!important}#rlApp .rl-grid{display:block}}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Admin Panel — Roles &amp; Access</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="rlApp">
  <div class="rl-card rl-info"><b>View</b> = the screen appears in the menu and can be opened. <b>Edit</b> = the user can add, change or delete data there (Edit always includes View). <b>Administrator</b> always has full access. Changes apply to every user of the role immediately.</div>
  <div class="rl-grid">
    <aside class="rl-card rl-side" id="rlSide">
      <button type="button" class="rl-pick" id="rlPick" aria-expanded="false"><span id="rlPickName"></span><span>Change role ▾</span></button>
      <div class="rl-h">Roles</div>
      <div class="rl-body">
        <div class="rl-find"><input type="search" id="rlRoleQ" placeholder="Find a role" aria-label="Find a role"></div>
        <div class="rl-list" id="rlList"></div>
        <details class="rl-new"><summary>Create a new role</summary><div>
          <input id="rlNewName" placeholder="Role name, e.g. Quality Inspector" aria-label="Role name">
          <input id="rlNewCode" placeholder="Code, e.g. quality" aria-label="Role code">
          <input id="rlNewDesc" placeholder="Short description" aria-label="Short description">
          <select id="rlFrom" aria-label="Start with the access of"></select>
          <button type="button" class="rl-btn" id="rlCreate">Create role</button>
        </div></details>
      </div>
    </aside>
    <section class="rl-card">
      <div class="rl-meta">
        <label>Role name<input id="rlName"></label>
        <label>Description<input id="rlDesc"></label>
      </div>
      <div class="rl-tools">
        <button type="button" class="rl-btn" data-all="view">All view</button>
        <button type="button" class="rl-btn" data-all="edit">All edit</button>
        <button type="button" class="rl-btn" data-all="none">Clear all</button>
        <span class="rl-tip">Edit switches View on automatically</span>
        <input type="search" id="rlModQ" placeholder="Find a screen" aria-label="Find a screen">
      </div>
      <table>
        <thead><tr><th>Screen / Module</th><th>What it covers</th><th class="c">View</th><th class="c">Edit</th></tr></thead>
        <tbody id="rlRows"></tbody>
      </table>
      <div class="rl-save">
        <button type="button" class="rl-btn" id="rlSave">Save access</button>
        <button type="button" class="rl-btn alt" id="rlUndo">Discard changes</button>
        <span class="rl-state" id="rlState" role="status"></span>
      </div>
    </section>
  </div>
</div></main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };

@endverbatim
  var M = {!! json_encode($screens, JSON_HEX_TAG | JSON_HEX_AMP) !!};
  var R = {!! json_encode($roles, JSON_HEX_TAG | JSON_HEX_AMP) !!};
@verbatim
  var cur = 0, draft;
  function copy(r) { return { name: r.name, desc: r.desc, p: r.p.slice() }; }
  function dirty() { var r = R[cur]; return draft.name !== r.name || draft.desc !== r.desc || draft.p.join() !== r.p.join(); }
  function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; }

  function roles() {
    var q = $('rlRoleQ').value.toLowerCase();
    $('rlList').textContent = '';
    R.forEach(function (r, i) {
      if (r.name.toLowerCase().indexOf(q) < 0) return;
      var b = el('button', 'rl-role' + (i === cur ? ' on' : ''));
      b.type = 'button'; b.dataset.i = i;
      b.append(el('b', '', r.name), el('small', '', r.users + (r.users === 1 ? ' user' : ' users') + (r.built ? ' · built-in' : '')));
      $('rlList').appendChild(b);
    });
    $('rlFrom').textContent = '';
    R.forEach(function (r, i) { $('rlFrom').add(new Option('Start with the access of: ' + r.name, i, false, r.name === 'Management viewer')); });
    var sub = document.querySelector('.st-title small');
    if (sub) sub.textContent = R.length + ' role(s) · decide what each role can view and edit';
  }

  function sw(i, kind, on) {
    var c = el('input', 'rl-sw ' + kind);
    c.type = 'checkbox'; c.checked = on; c.disabled = !!R[cur].lock; c.dataset.i = i; c.dataset.k = kind;
    c.setAttribute('aria-label', M[i][0] + (kind === 'e' ? ' edit' : ' view'));
    return c;
  }

  function rows() {
    var q = $('rlModQ').value.toLowerCase();
    $('rlRows').textContent = '';
    M.forEach(function (m, i) {
      if ((m[0] + ' ' + m[1]).toLowerCase().indexOf(q) < 0) return;
      var tr = el('tr'), v = el('td', 'c'), e = el('td', 'c');
      v.dataset.l = 'View'; e.dataset.l = 'Edit';
      v.appendChild(sw(i, 'v', draft.p[i] !== '-'));
      e.appendChild(m[2] ? el('span', 'rl-vo', 'view only') : sw(i, 'e', draft.p[i] === 'e'));
      tr.append(el('td', 'n', m[0]), el('td', 'd', m[1]), v, e);
      $('rlRows').appendChild(tr);
    });
    if (!$('rlRows').children.length) $('rlRows').innerHTML = '<tr><td colspan="4" class="d">No screen found. Try another name.</td></tr>';
  }

  function state(msg) {
    var d = dirty(), v = 0, e = 0;
    draft.p.forEach(function (p) { if (p !== '-') v++; if (p === 'e') e++; });
    $('rlSave').disabled = $('rlUndo').disabled = !d;
    $('rlState').textContent = msg || (R[cur].lock ? 'Administrator access is locked' : (d ? 'Unsaved changes · ' : '') + v + ' view · ' + e + ' edit');
  }

  function open(i) {
    cur = i; draft = copy(R[i]);
    $('rlName').value = draft.name; $('rlDesc').value = draft.desc;
    $('rlName').readOnly = !!(R[i].built || R[i].lock); $('rlDesc').readOnly = !!R[i].lock;
    $('rlPickName').textContent = draft.name;
    document.querySelectorAll('#rlApp [data-all]').forEach(function (b) { b.disabled = !!R[i].lock; });
    roles(); rows(); state();
  }

  function leave() { return !dirty() || $('rlState').dataset.ask === '1'; }

  $('rlList').onclick = function (ev) {
    var b = ev.target.closest('.rl-role'); if (!b) return;
    /* first click warns, second click discards */
    if (+b.dataset.i !== cur && !leave()) { $('rlState').dataset.ask = '1'; state('Unsaved changes. Save, or click the role again to discard.'); $('rlState').scrollIntoView({ block: 'nearest' }); return; }
    $('rlState').dataset.ask = '';
    open(+b.dataset.i);
    $('rlSide').classList.remove('open'); $('rlPick').setAttribute('aria-expanded', 'false');
  };
  $('rlPick').onclick = function () { this.setAttribute('aria-expanded', $('rlSide').classList.toggle('open')); };
  $('rlRoleQ').oninput = roles;
  $('rlModQ').oninput = rows;
  $('rlName').oninput = function () { draft.name = this.value; state(); };
  $('rlDesc').oninput = function () { draft.desc = this.value; state(); };

  $('rlRows').onchange = function (ev) {
    var c = ev.target, i = +c.dataset.i;
    draft.p[i] = c.dataset.k === 'e' ? (c.checked ? 'e' : 'v') : (c.checked ? 'v' : '-');
    rows(); state();
    var again = document.querySelector('#rlRows [data-i="' + i + '"][data-k="' + c.dataset.k + '"]');
    if (again) again.focus();
  };
  document.querySelectorAll('#rlApp [data-all]').forEach(function (b) {
    b.onclick = function () {
      draft.p = M.map(function (m) { return b.dataset.all === 'none' ? '-' : b.dataset.all === 'edit' && !m[2] ? 'e' : 'v'; });
      rows(); state();
    };
  });
  function done(d, msg) {
    R = d.roles;
    open(R.findIndex(function (r) { return r.id === d.current; }));
    state(msg);
  }
  $('rlSave').onclick = function () {
    if (!draft.name.trim()) { state('Enter a role name first.'); $('rlName').focus(); return; }
    window.api('PUT', '/Admin-Panel/roles/' + R[cur].id, { name: draft.name, description: draft.desc, access: draft.p })
      .then(function (d) { done(d, 'Access saved'); }).catch(function (e) { state(e.message); });
  };
  $('rlUndo').onclick = function () { open(cur); };
  $('rlCreate').onclick = function () {
    var body = { name: $('rlNewName').value.trim(), code: $('rlNewCode').value.trim(), description: $('rlNewDesc').value.trim(), from: R[+$('rlFrom').value].id };
    window.api('POST', '/Admin-Panel/roles', body).then(function (d) {
      ['rlNewName','rlNewCode','rlNewDesc','rlRoleQ'].forEach(function (id) { $(id).value = ''; });
      done(d, 'Role created');
    }).catch(function (e) { state(e.message); });
  };

  /* Export Excel: Yes / No for every screen of the open role */
  var x = $('stExport');
  if (x) x.onclick = function () {
    var csv = [['Screen','View','Edit']].concat(M.map(function (m, i) { return [m[0], draft.p[i] !== '-' ? 'Yes' : 'No', draft.p[i] === 'e' ? 'Yes' : 'No']; }))
      .map(function (r) { return '"' + r.join('","') + '"'; }).join('\r\n');
    var a = el('a'); a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' }));
    a.download = 'role-access.csv'; a.click();
  };

  open(cur);
})();
</script>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
