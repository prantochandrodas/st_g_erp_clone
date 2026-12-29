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
#rlApp{--ac:#4f46e5;--ink:#0f172a;--mu:#64748b;--ln:#e5e9f0;--ok:#22c55e;--bg:#f8fafc;color:var(--ink);font-size:13px}
#rlApp *{box-sizing:border-box}
#rlApp button,#rlApp input,#rlApp select{font-family:inherit}
#rlApp .rl-card{background:#fff;border:1px solid var(--ln);border-radius:12px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
#rlApp .rl-info{border-left:4px solid var(--ac);padding:12px 16px;margin-bottom:14px;color:#475569;line-height:1.6}
#rlApp .rl-grid{display:grid;grid-template-columns:290px minmax(0,1fr);gap:16px;align-items:start}
#rlApp .rl-h{padding:12px 14px;border-bottom:1px solid var(--ln);font-weight:800;font-size:14px}
#rlApp input:not([type=checkbox]),#rlApp select{width:100%;height:38px;padding:0 12px;border:1px solid var(--ln);border-radius:9px;background:#fff;color:var(--ink);font-size:13px}
#rlApp input:focus-visible,#rlApp select:focus-visible,#rlApp button:focus-visible{outline:2px solid var(--ac);outline-offset:2px}
#rlApp .rl-find{padding:10px 10px 4px}
#rlApp .rl-list{max-height:calc(100vh - 280px);min-height:260px;overflow-y:auto;padding:6px}
#rlApp .rl-role{display:block;width:100%;text-align:left;border:0;background:none;padding:8px 12px;border-radius:9px;cursor:pointer;color:var(--ink)}
#rlApp .rl-role:hover{background:#f1f5f9}
#rlApp .rl-role b{display:block;font-size:13.5px}
#rlApp .rl-role small{color:var(--mu);font-size:11px}
#rlApp .rl-role.on{background:var(--ac);color:#fff}
#rlApp .rl-role.on small{color:#e0e7ff}
#rlApp .rl-new{border-top:1px solid var(--ln);padding:12px;display:grid;gap:8px;background:var(--bg);border-radius:0 0 12px 12px}
#rlApp .rl-new summary{font-weight:800;cursor:pointer}
#rlApp .rl-new>div{display:grid;gap:8px;margin-top:10px}
#rlApp .rl-btn{border:0;border-radius:9px;background:#111827;color:#fff;font-weight:700;font-size:13px;padding:9px 18px;cursor:pointer}
#rlApp .rl-btn:disabled{opacity:.4;cursor:default}
#rlApp .rl-btn.alt{background:#eef2ff;color:#3730a3}
#rlApp .rl-btn.ghost{background:#f1f5f9;color:#0f172a}
#rlApp .rl-meta{display:grid;grid-template-columns:240px minmax(0,1fr);gap:12px;padding:14px;border-bottom:1px solid var(--ln)}
#rlApp .rl-meta label{font-weight:700;font-size:12px;color:#475569;display:grid;gap:5px;margin:0}
#rlApp .rl-tabs{display:flex;gap:6px;padding:10px 14px 0;border-bottom:1px solid var(--ln);background:var(--bg)}
#rlApp .rl-tab{border:1px solid transparent;border-bottom:0;background:none;padding:9px 16px;border-radius:9px 9px 0 0;font-weight:700;font-size:13px;color:var(--mu);cursor:pointer;position:relative;top:1px}
#rlApp .rl-tab:hover{color:var(--ink)}
#rlApp .rl-tab.on{background:#fff;border-color:var(--ln);color:var(--ac)}
#rlApp .rl-tools{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:12px 14px;border-bottom:1px solid var(--ln)}
#rlApp .rl-tools .rl-btn{border-radius:20px;padding:6px 14px;font-size:12px}
#rlApp .rl-tools input{width:240px!important;margin-left:auto}
#rlApp .rl-tip{color:var(--mu);font-size:12px}
#rlApp .rl-groups{padding:12px 14px;display:grid;gap:12px;background:#f8fafc}
#rlApp .rl-grp{background:#fff;border:1px solid var(--ln);border-radius:10px;overflow:hidden}
#rlApp .rl-grp-h{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#f1f5f9;border-bottom:1px solid var(--ln);user-select:none}
#rlApp .rl-grp.closed .rl-grp-h{border-bottom:0}
#rlApp .rl-grp.closed .rl-grp-b{display:none}
#rlApp .rl-grp-toggle{display:flex;align-items:center;gap:8px;border:0;background:none;padding:0;font-weight:800;font-size:13.5px;color:var(--ink);cursor:pointer;flex:1;text-align:left}
#rlApp .rl-grp-toggle i{transition:transform .15s;color:var(--mu);font-size:11px}
#rlApp .rl-grp.closed .rl-grp-toggle i{transform:rotate(-90deg)}
#rlApp .rl-badge{font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;background:#e2e8f0;color:#334155}
#rlApp .rl-badge.full{background:#dcfce7;color:#166534}
#rlApp .rl-badge.part{background:#e0e7ff;color:#3730a3}
#rlApp .rl-grp-b{overflow-x:auto}
#rlApp table{width:100%;border-collapse:collapse;margin:0}
#rlApp th{padding:9px 10px;font-size:11px;font-weight:800;text-transform:uppercase;color:var(--mu);background:#f8fafc;border-bottom:1px solid var(--ln);text-align:left;white-space:nowrap}
#rlApp td{padding:9px 10px;border-bottom:1px solid #f1f5f9;text-align:left;vertical-align:middle;background:#fff}
#rlApp tbody tr:last-child td{border-bottom:0}
#rlApp tbody tr:hover td{background:#f8fafc}
#rlApp td.n{font-weight:700;white-space:nowrap}
#rlApp td.d{color:var(--mu);font-size:12px}
#rlApp .c{text-align:center;width:78px}
#rlApp .c-all{text-align:center;width:54px;background:#f8fafc}
#rlApp .rl-na{color:#cbd5e1;font-size:12px}
#rlApp .rl-vo{color:#94a3b8;font-size:11.5px}
#rlApp input.rl-chk{width:17px;height:17px;cursor:pointer;accent-color:var(--ac);vertical-align:middle;margin:0}
#rlApp input.rl-chk.view{accent-color:var(--ok)}
#rlApp input.rl-chk:disabled{cursor:not-allowed;opacity:.6}
#rlApp input.rl-sw{appearance:none;-webkit-appearance:none;width:42px!important;height:24px!important;min-width:0!important;min-height:0!important;margin:0;padding:0;border:0;border-radius:20px;background:#d8dee9!important;position:relative;cursor:pointer;vertical-align:middle;transition:background .2s}
#rlApp input.rl-sw::before{display:none}
#rlApp input.rl-sw::after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:transform .2s}
#rlApp input.rl-sw:checked{background:var(--ok)!important}
#rlApp input.rl-sw.e:checked{background:var(--ac)!important}
#rlApp input.rl-sw:checked::after{transform:translateX(18px)}
#rlApp input.rl-sw:disabled{opacity:.55;cursor:not-allowed}
#rlApp .rl-save{position:sticky;bottom:36px;z-index:5;display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:12px 14px;background:#fff;border-top:1px solid var(--ln);border-radius:0 0 12px 12px}
#rlApp .rl-state{margin-left:auto;color:var(--mu);font-size:12px;font-weight:600}
#rlApp .rl-empty{padding:24px;text-align:center;color:var(--mu)}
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
 #rlApp .rl-save .rl-btn{flex:1}
 #rlApp .rl-state{width:100%;margin:0;text-align:center}
}
@media print{#rlApp .rl-side,#rlApp .rl-tools,#rlApp .rl-save,#rlApp .rl-tabs{display:none!important}#rlApp .rl-grid{display:block}}
</style>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">
<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Admin Panel — Roles &amp; Access</h1><small>Spatie grouped permissions</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div id="rlApp">
  <div class="rl-card rl-info"><b>Spatie Role &amp; Permission System:</b> Prottek <b>Main Menu</b> ebong tar under-er prottek <b>Submenu</b>-r jonno alada <b>View / Create / Edit / Delete / Status / Import / Template</b> permission ache. Kono action on korle <b>View / Show</b> automatically on hoy; <b>View / Show</b> off korle oi submenu-r sob action off hoy. <b>Administrator</b> sobsomoy locked &amp; full access.</div>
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
      <div class="rl-tabs" role="tablist">
        <button type="button" class="rl-tab on" data-tab="spatie" role="tab" aria-selected="true">Grouped Menu &amp; Action Permissions</button>
        <button type="button" class="rl-tab" data-tab="screens" role="tab" aria-selected="false">Quick View / Edit (Legacy Screens)</button>
      </div>

      <div id="rlPaneSpatie">
        <div class="rl-tools">
          <button type="button" class="rl-btn" id="rlPermAll">Select all</button>
          <button type="button" class="rl-btn alt" id="rlPermView">All view only</button>
          <button type="button" class="rl-btn ghost" id="rlPermNone">Clear all</button>
          <button type="button" class="rl-btn ghost" id="rlExpandAll">Expand all</button>
          <button type="button" class="rl-btn ghost" id="rlCollapseAll">Collapse all</button>
          <input type="search" id="rlPermQ" placeholder="Search main menu or submenu..." aria-label="Search permissions">
        </div>
        <div class="rl-groups" id="rlGroups"></div>
      </div>

      <div id="rlPaneScreens" hidden>
        <div class="rl-tools">
          <button type="button" class="rl-btn" data-all="view">All view</button>
          <button type="button" class="rl-btn" data-all="edit">All edit</button>
          <button type="button" class="rl-btn ghost" data-all="none">Clear all</button>
          <span class="rl-tip">Edit switches View on automatically (syncs Spatie permissions too)</span>
          <input type="search" id="rlModQ" placeholder="Find a screen" aria-label="Find a screen">
        </div>
        <table>
          <thead><tr><th>Screen / Module</th><th>What it covers</th><th class="c">View</th><th class="c">Edit</th></tr></thead>
          <tbody id="rlRows"></tbody>
        </table>
      </div>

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
  var G = {!! json_encode($permissionGroups, JSON_HEX_TAG | JSON_HEX_AMP) !!};
  var COLS = {!! json_encode($actionColumns, JSON_HEX_TAG | JSON_HEX_AMP) !!};
  var TOTAL_PERMS = {!! json_encode($totalPermissions) !!};
  var R = {!! json_encode($roles, JSON_HEX_TAG | JSON_HEX_AMP) !!};
@verbatim
  var cur = 0, activeTab = 'spatie', draft, openGroups = {};
  if (G.length) {
    G.forEach(function (g) {
      openGroups[g.name] = (g.name === 'Master Data Setup' || g.name === 'Merchandising Masters' || g.name === 'Admin Panel');
    });
  }

  function sortedKey(arr) { return arr.slice().sort().join('|'); }
  function copy(r) {
    return {
      name: r.name,
      desc: r.desc,
      p: r.p.slice(),
      perms: new Set(r.perms || [])
    };
  }
  function permKeyFromSet(s) { return sortedKey(Array.from(s)); }
  function dirty() {
    var r = R[cur];
    if (draft.name !== r.name || draft.desc !== r.desc) return true;
    if (activeTab === 'spatie') {
      return permKeyFromSet(draft.perms) !== sortedKey(r.perms || []);
    }
    return draft.p.join() !== r.p.join();
  }
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined && text !== null) n.textContent = text;
    return n;
  }

  function allGroupPermNames(g) {
    var names = [];
    g.submenus.forEach(function (s) { s.actions.forEach(function (a) { names.push(a.name); }); });
    return names;
  }

  function submenuActionMap(s) {
    var m = {};
    s.actions.forEach(function (a) { m[a.action] = a; });
    return m;
  }

  function roles() {
    var q = $('rlRoleQ').value.toLowerCase();
    $('rlList').textContent = '';
    R.forEach(function (r, i) {
      if (r.name.toLowerCase().indexOf(q) < 0) return;
      var b = el('button', 'rl-role' + (i === cur ? ' on' : ''));
      b.type = 'button'; b.dataset.i = i;
      var pc = r.lock ? TOTAL_PERMS : (r.perms ? r.perms.length : 0);
      b.append(
        el('b', '', r.name),
        el('small', '', r.users + (r.users === 1 ? ' user' : ' users') + ' · ' + pc + ' perms' + (r.built ? ' · built-in' : ''))
      );
      $('rlList').appendChild(b);
    });
    $('rlFrom').textContent = '';
    R.forEach(function (r, i) {
      $('rlFrom').add(new Option('Start with the access of: ' + r.name, i, false, r.name === 'Management viewer'));
    });
    var sub = document.querySelector('.st-title small');
    if (sub) sub.textContent = R.length + ' role(s) · ' + TOTAL_PERMS + ' Spatie permissions across ' + G.length + ' menu groups';
  }

  function renderGroups() {
    var q = $('rlPermQ').value.trim().toLowerCase();
    var container = $('rlGroups');
    container.textContent = '';
    var locked = !!R[cur].lock;
    var renderedAny = false;

    G.forEach(function (g) {
      var groupHit = !q || g.name.toLowerCase().indexOf(q) >= 0;
      var matchedSubmenus = groupHit ? g.submenus : g.submenus.filter(function (s) {
        return s.label.toLowerCase().indexOf(q) >= 0 || s.key.toLowerCase().indexOf(q) >= 0;
      });
      if (!matchedSubmenus.length) return;
      renderedAny = true;

      var allNames = allGroupPermNames(g);
      var checkedInGroup = 0;
      allNames.forEach(function (n) { if (draft.perms.has(n)) checkedInGroup++; });

      var isOpen = q ? true : !!openGroups[g.name];
      var card = el('div', 'rl-grp' + (isOpen ? '' : ' closed'));
      card.dataset.group = g.name;

      var head = el('div', 'rl-grp-h');
      var gChk = el('input', 'rl-chk');
      gChk.type = 'checkbox';
      gChk.disabled = locked;
      gChk.checked = allNames.length > 0 && checkedInGroup === allNames.length;
      gChk.indeterminate = checkedInGroup > 0 && checkedInGroup < allNames.length;
      gChk.title = 'Select / unselect all permissions in ' + g.name;
      gChk.setAttribute('aria-label', 'Toggle all permissions in ' + g.name);
      gChk.onchange = function () {
        var on = this.checked;
        allNames.forEach(function (n) { on ? draft.perms.add(n) : draft.perms.delete(n); });
        renderGroups(); state();
      };

      var toggle = el('button', 'rl-grp-toggle');
      toggle.type = 'button';
      var caret = el('i', 'fa-solid fa-chevron-down');
      toggle.append(caret, document.createTextNode(' ' + g.name));
      toggle.onclick = function () {
        openGroups[g.name] = !openGroups[g.name];
        card.classList.toggle('closed', !openGroups[g.name]);
      };

      var badgeCls = 'rl-badge' + (checkedInGroup === allNames.length && allNames.length > 0 ? ' full' : (checkedInGroup > 0 ? ' part' : ''));
      var badge = el('span', badgeCls, checkedInGroup + ' / ' + allNames.length);
      head.append(gChk, toggle, badge);
      card.appendChild(head);

      var body = el('div', 'rl-grp-b');
      var tbl = el('table');
      var thead = el('thead');
      var htr = el('tr');
      htr.append(el('th', '', 'Submenu / Page'), el('th', 'c-all', 'All'));
      COLS.forEach(function (col) { htr.append(el('th', 'c', col.label)); });
      thead.appendChild(htr);
      tbl.appendChild(thead);

      var tbody = el('tbody');
      matchedSubmenus.forEach(function (s) {
        var tr = el('tr');
        tr.append(el('td', 'n', s.label));

        var sNames = s.actions.map(function (a) { return a.name; });
        var sChecked = 0;
        sNames.forEach(function (n) { if (draft.perms.has(n)) sChecked++; });

        var allTd = el('td', 'c-all');
        var rChk = el('input', 'rl-chk');
        rChk.type = 'checkbox';
        rChk.disabled = locked;
        rChk.checked = sNames.length > 0 && sChecked === sNames.length;
        rChk.indeterminate = sChecked > 0 && sChecked < sNames.length;
        rChk.setAttribute('aria-label', 'Toggle all actions for ' + s.label);
        rChk.onchange = function () {
          var on = this.checked;
          sNames.forEach(function (n) { on ? draft.perms.add(n) : draft.perms.delete(n); });
          renderGroups(); state();
        };
        allTd.appendChild(rChk);
        tr.appendChild(allTd);

        var amap = submenuActionMap(s);
        COLS.forEach(function (col) {
          var td = el('td', 'c');
          var act = amap[col.key];
          if (!act) {
            td.appendChild(el('span', 'rl-na', '—'));
          } else {
            var chk = el('input', 'rl-chk' + (col.key === 'view' ? ' view' : ''));
            chk.type = 'checkbox';
            chk.disabled = locked;
            chk.checked = draft.perms.has(act.name);
            chk.setAttribute('aria-label', s.label + ' ' + col.label);
            chk.onchange = function () {
              if (col.key === 'view') {
                if (this.checked) {
                  draft.perms.add(act.name);
                } else {
                  sNames.forEach(function (n) { draft.perms.delete(n); });
                }
              } else {
                if (this.checked) {
                  draft.perms.add(act.name);
                  if (amap.view) draft.perms.add(amap.view.name);
                } else {
                  draft.perms.delete(act.name);
                }
              }
              renderGroups(); state();
            };
            td.appendChild(chk);
          }
          tr.appendChild(td);
        });

        tbody.appendChild(tr);
      });

      tbl.appendChild(tbody);
      body.appendChild(tbl);
      card.appendChild(body);
      container.appendChild(card);
    });

    if (!renderedAny) {
      container.appendChild(el('div', 'rl-empty', 'No menu or submenu found. Try another search term.'));
    }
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
    var d = dirty();
    $('rlSave').disabled = $('rlUndo').disabled = !d || !!R[cur].lock;
    if (msg) { $('rlState').textContent = msg; return; }
    if (R[cur].lock) {
      $('rlState').textContent = 'Administrator access is locked (' + TOTAL_PERMS + ' / ' + TOTAL_PERMS + ' permissions)';
      return;
    }
    if (activeTab === 'spatie') {
      $('rlState').textContent = (d ? 'Unsaved changes · ' : '') + draft.perms.size + ' / ' + TOTAL_PERMS + ' permissions';
    } else {
      var v = 0, e = 0;
      draft.p.forEach(function (p) { if (p !== '-') v++; if (p === 'e') e++; });
      $('rlState').textContent = (d ? 'Unsaved changes · ' : '') + v + ' view · ' + e + ' edit';
    }
  }

  function setTab(tab) {
    activeTab = tab;
    document.querySelectorAll('#rlApp .rl-tab').forEach(function (b) {
      var on = b.dataset.tab === tab;
      b.classList.toggle('on', on);
      b.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    $('rlPaneSpatie').hidden = tab !== 'spatie';
    $('rlPaneScreens').hidden = tab !== 'screens';
    state();
  }

  function open(i) {
    cur = i;
    draft = copy(R[i]);
    $('rlName').value = draft.name; $('rlDesc').value = draft.desc;
    $('rlName').readOnly = !!(R[i].built || R[i].lock); $('rlDesc').readOnly = !!R[i].lock;
    $('rlPickName').textContent = draft.name;
    var lock = !!R[i].lock;
    document.querySelectorAll('#rlApp [data-all]').forEach(function (b) { b.disabled = lock; });
    ['rlPermAll', 'rlPermView', 'rlPermNone'].forEach(function (id) { $(id).disabled = lock; });
    roles(); renderGroups(); rows(); state();
  }

  function leave() { return !dirty() || $('rlState').dataset.ask === '1'; }

  document.querySelectorAll('#rlApp .rl-tab').forEach(function (b) {
    b.onclick = function () { setTab(b.dataset.tab); };
  });

  $('rlList').onclick = function (ev) {
    var b = ev.target.closest('.rl-role'); if (!b) return;
    if (+b.dataset.i !== cur && !leave()) {
      $('rlState').dataset.ask = '1';
      state('Unsaved changes. Save, or click the role again to discard.');
      $('rlState').scrollIntoView({ block: 'nearest' });
      return;
    }
    $('rlState').dataset.ask = '';
    open(+b.dataset.i);
    $('rlSide').classList.remove('open'); $('rlPick').setAttribute('aria-expanded', 'false');
  };
  $('rlPick').onclick = function () { this.setAttribute('aria-expanded', $('rlSide').classList.toggle('open')); };
  $('rlRoleQ').oninput = roles;
  $('rlPermQ').oninput = renderGroups;
  $('rlModQ').oninput = rows;
  $('rlName').oninput = function () { draft.name = this.value; state(); };
  $('rlDesc').oninput = function () { draft.desc = this.value; state(); };

  $('rlPermAll').onclick = function () {
    G.forEach(function (g) { allGroupPermNames(g).forEach(function (n) { draft.perms.add(n); }); });
    renderGroups(); state();
  };
  $('rlPermView').onclick = function () {
    draft.perms = new Set();
    G.forEach(function (g) {
      g.submenus.forEach(function (s) {
        s.actions.forEach(function (a) { if (a.action === 'view') draft.perms.add(a.name); });
      });
    });
    renderGroups(); state();
  };
  $('rlPermNone').onclick = function () {
    draft.perms = new Set();
    renderGroups(); state();
  };
  $('rlExpandAll').onclick = function () {
    G.forEach(function (g) { openGroups[g.name] = true; });
    renderGroups();
  };
  $('rlCollapseAll').onclick = function () {
    G.forEach(function (g) { openGroups[g.name] = false; });
    renderGroups();
  };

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
    if (d.permissionGroups) G = d.permissionGroups;
    var idx = R.findIndex(function (r) { return r.id === d.current; });
    open(idx >= 0 ? idx : 0);
    state(msg);
  }

  $('rlSave').onclick = function () {
    if (!draft.name.trim()) { state('Enter a role name first.'); $('rlName').focus(); return; }
    var body = {
      name: draft.name,
      description: draft.desc,
      mode: activeTab
    };
    if (activeTab === 'spatie') {
      body.permissions = Array.from(draft.perms);
    } else {
      body.access = draft.p;
    }
    window.api('PUT', '/Admin-Panel/roles/' + R[cur].id, body)
      .then(function (d) { done(d, 'Access saved'); })
      .catch(function (e) { state(e.message); });
  };
  $('rlUndo').onclick = function () { open(cur); };
  $('rlCreate').onclick = function () {
    var body = {
      name: $('rlNewName').value.trim(),
      code: $('rlNewCode').value.trim(),
      description: $('rlNewDesc').value.trim(),
      from: R[+$('rlFrom').value].id
    };
    window.api('POST', '/Admin-Panel/roles', body).then(function (d) {
      ['rlNewName','rlNewCode','rlNewDesc','rlRoleQ'].forEach(function (id) { $(id).value = ''; });
      done(d, 'Role created');
    }).catch(function (e) { state(e.message); });
  };

  /* Export Excel (CSV) */
  var x = $('stExport');
  if (x) x.onclick = function () {
    var data;
    if (activeTab === 'spatie') {
      data = [['Main Menu', 'Submenu', 'Action', 'Permission', 'Allowed']];
      G.forEach(function (g) {
        g.submenus.forEach(function (s) {
          s.actions.forEach(function (a) {
            data.push([g.name, s.label, a.label, a.name, draft.perms.has(a.name) ? 'Yes' : 'No']);
          });
        });
      });
    } else {
      data = [['Screen', 'View', 'Edit']].concat(M.map(function (m, i) {
        return [m[0], draft.p[i] !== '-' ? 'Yes' : 'No', draft.p[i] === 'e' ? 'Yes' : 'No'];
      }));
    }
    var csv = data.map(function (r) {
      return r.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(',');
    }).join('\r\n');
    var a = el('a'); a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' }));
    a.download = 'role-access.csv'; a.click();
  };

  open(cur);
})();
</script>
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
