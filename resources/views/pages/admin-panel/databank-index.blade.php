@extends('layouts.app')

@section('title')
@verbatim
Data Archive · ST G-ERP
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
<link href="/assets/css/databank.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Data Archive</h1><small>Every dataset the old system’s API returned, kept read-only inside this ERP</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="da">
  <section class="da-card da-top no-print">
    <div class="da-row">
      <div class="da-stats">
        <span><b>938</b>datasets</span>
        <span><b>2,197,818</b>records</span>
        <span><b>761.0</b>MB source</span>
      </div>
      <div class="da-search">
        <input id="daQ" type="search" placeholder="Dataset name (e.g. PI_LIST, EMPLOYEE)" aria-label="Dataset name">
        <button type="button" id="daGo">Search</button>
      </div>
    </div>
    <div class="da-chips" id="daChips"></div>
  </section>

  <section class="da-card">
    <div class="da-wrap">
      <table>
        <thead><tr>
          <th><button type="button" data-s="0">Dataset ↕</button></th>
          <th><button type="button" data-s="1">Module ↕</button></th>
          <th><button type="button" data-s="2">Records ↕</button></th>
          <th><button type="button" data-s="3">Size ↕</button></th>
          <th><button type="button" data-s="4">Captured ↕</button></th>
          <th></th>
        </tr></thead>
        <tbody id="daBody"></tbody>
      </table>
    </div>
    <div class="da-foot" id="daInfo" aria-live="polite"></div>
  </section>

  <dialog id="daDlg">
    <h2 id="daName"></h2>
    <div id="daMeta"></div>
    <button type="button" class="da-x" id="daClose">Close</button>
  </dialog>
</div>

<div class="dv" id="dv" hidden>
  <div class="dv-bar">
    <button type="button" class="dv-btn" id="dvBack">← All datasets</button>
    <span class="dv-pill"><b id="dvTotal"></b>records</span>
    <span class="dv-pill" id="dvDate"></span>
    <div class="dv-find">
      <input id="dvQ" type="search" placeholder="Search inside the records" aria-label="Search inside the records">
      <button type="button" class="dv-btn" id="dvGo">Search</button>
      <button type="button" class="dv-btn" id="dvCsv">Download CSV</button>
    </div>
  </div>
  <div class="dv-wrap" id="dvWrap">
    <table>
      <thead id="dvHead"></thead>
      <tbody id="dvBody"></tbody>
    </table>
  </div>
  <div class="dv-pager">
    <button type="button" class="dv-btn" id="dvPrev">← Prev</button>
    <span id="dvInfo" aria-live="polite"></span>
    <button type="button" class="dv-btn" id="dvNext">Next →</button>
  </div>
</div>
</main>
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
  // name, module, records, size (MB), captured
  var D = [
    ['FG_IN_COMM_REQ_INFO','IN',207909,8.81,'2026-12-15 13:32'],
    ['FG_IN1007_REQ_LIST','IN',207620,11.37,'2026-12-15 13:27'],
    ['FG_IN1045_REQ_STATUS','IN',185189,109.67,'2026-12-14 08:01'],
    ['FG_IN1123_GATEPASSDETAIL_LIST','IN',123422,146.62,'2026-12-14 08:04'],
    ['FG_IN1166_REQ_REG','IN',93476,54.61,'2026-12-14 08:04'],
    ['FG_IN_COMM_BILL_LIST','IN',78538,9.83,'2026-12-15 13:31'],
    ['FG_IN_COMM_GATEPASS_LIST','IN',68802,4.46,'2026-12-15 13:32'],
    ['FG_GR1785_INPUTRCV_LIST','GR',60620,12.26,'2026-12-15 12:55'],
    ['FG_IN1153_TRN_LIST','IN',39935,2.3,'2026-12-15 13:31'],
    ['FG_GR1347_TNAJOBDTL','GR',34380,39.57,'2026-12-14 08:00'],
    ['FG_GR1613_ACC_REQ_APRVL','GR',28017,9.12,'2026-12-15 13:00'],
    ['FG_IN_COMM_WO','IN',26590,1.38,'2026-12-15 13:32'],
    ['FG_IN_COMM_WORKORDER_LIST','IN',26590,4.04,'2026-12-15 13:24'],
    ['FG_IN_COMM_WO_LIST','IN',26547,6.53,'2026-12-15 13:31'],
    ['FG_IN_COMM_PURREQ_LIST','IN',22406,2.96,'2026-12-15 13:31'],
    ['FG_SA_COMM_REQUISITION_LIST','SA',22406,2.77,'2026-12-15 13:31'],
    ['FG_IN1194_PURREQ_PROC','IN',22059,18.41,'2026-12-15 13:41'],
    ['FG_GR1698_BATCH_COLOR_WIP','GR',19623,9.28,'2026-12-15 12:50'],
    ['FG_COMM_EMP_LOV','COMM',15504,2.57,'2026-12-15 09:09'],
    ['FG_FS1001_EMP_LOV','FS',15504,3.4,'2026-12-15 09:08'],
    ['FG_HR1063_EMP','HR',15504,5.39,'2026-12-15 13:12']
  ];
  // module counts for the whole archive
  var M = [['All',938],['IN',228],['GR',269],['HR',174],['SA',87],['SL',75],['AC',61],['COMM',8],['FS',6],['FA',1],['HC',20],['LC',1],['AP',1],['OTHER',1],['COM',1],['MK',1],['OWNBANK',1],['EMP',1],['PR',1],['REPORT',1]];
  var mod = 'All', key = 2, dir = -1;
  var $ = function (id) { return document.getElementById(id); };
  var n = function (v) { return v.toLocaleString('en-US'); };

  $('daChips').innerHTML = M.map(function (m) {
    return '<button type="button" data-m="' + m[0] + '" aria-pressed="' + (m[0] === mod) + '">' + m[0] + '<small>' + m[1] + '</small></button>';
  }).join('');

  function draw() {
    var q = $('daQ').value.trim().toLowerCase();
    var rows = D.filter(function (r) {
      return (mod === 'All' || r[1] === mod) && r[0].toLowerCase().indexOf(q) > -1;
    }).sort(function (a, b) {
      return (a[key] > b[key] ? 1 : a[key] < b[key] ? -1 : 0) * dir;
    });
    $('daBody').innerHTML = rows.map(function (r) {
      return '<tr><td>' + r[0] + '</td><td data-l="Module">' + r[1] + '</td><td data-l="Records">' + n(r[2]) +
        '</td><td data-l="Size">' + r[3] + ' MB</td><td data-l="Captured">' + r[4] + '</td><td>' +
        '<button type="button" data-open="' + r[0] + '">Open</button> · <button type="button" data-csv="' + r[0] + '">CSV</button></td></tr>';
    }).join('') || '<tr><td colspan="6">No sample dataset matches. Clear the search or choose All.</td></tr>';
    $('daInfo').textContent = 'Showing ' + rows.length + ' of ' + D.length + ' sample datasets';
  }
  function find(name) { return D.filter(function (r) { return r[0] === name; })[0]; }

  document.querySelector('.da').addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) return;
    var d = b.dataset;
    if (d.m) {
      mod = d.m;
      [].forEach.call($('daChips').children, function (c) { c.setAttribute('aria-pressed', c === b); });
      draw();
    } else if (d.s) {
      dir = key === +d.s ? -dir : 1;
      key = +d.s;
      draw();
    } else if (d.open) {
      var r = find(d.open);
      $('daName').textContent = r[0];
      $('daMeta').innerHTML = '<p>Module: ' + r[1] + '</p><p>Records: ' + n(r[2]) + '</p><p>Size: ' + r[3] + ' MB</p><p>Captured: ' + r[4] + '</p>';
      $('daDlg').showModal();
    } else if (d.csv) {
      var c = find(d.csv), a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob(['Dataset,Module,Records,Size MB,Captured\n' + c.join(',')], { type: 'text/csv' }));
      a.download = c[0] + '.csv';
      a.click();
      setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
    } else if (b.id === 'daGo') {
      draw();
    } else if (b.id === 'daClose') {
      $('daDlg').close();
    }
  });
  $('daQ').addEventListener('input', draw);
  draw();
})();
</script>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var n = function (v) { return v.toLocaleString('en-US'); };
  var NAMES = { IN: 'Store / Inventory', GR: 'Merchandising', HR: 'HR & Payroll', SA: 'Sample', COMM: 'Commercial', FS: 'Finance' };
  var list = document.querySelector('.da'), view = $('dv');
  var title = document.querySelector('.st-title h1'), sub = document.querySelector('.st-title small');
  var subText = sub.textContent, SIZE = 100;
  var cur = null, cols = [], all = [], rows = [], page = 0;

  // Real rows from your archive. Add more datasets here in the same shape.
  var REAL = {
    FG_IN_COMM_REQ_INFO: {
      cols: ['REQ_ID', 'REQ_NO'],
      rows: '240416680:138497 240314655:135786 240314656:135788 240314657:135789 240314658:135790 240314659:135793 240314660:135796 240314661:135797 240314662:135798 240314665:135802 240314666:135803 240314670:135808 240314672:135812 240314673:135813 240314674:135815 240314679:135821 240314680:135822 240314681:135823 240314682:135825 240314684:135828 240314685:135829'
        .split(' ').map(function (s) { var p = s.split(':'); return ['IR' + p[0], p[1]]; })
    }
  };

  // Real rows first, then generated demo rows up to the dataset's record count
  function load(name, total) {
    var real = REAL[name] || { cols: ['ID', 'NO'], rows: [] };
    cols = real.cols;
    all = real.rows.slice(0, total);
    for (var i = all.length; i < total; i++) all.push(['IR' + (240314665 + i), String(135809 + i)]);
    cur.real = real.rows.length;
  }

  function draw() {
    var pages = Math.max(1, Math.ceil(rows.length / SIZE));
    var from = page * SIZE, part = rows.slice(from, from + SIZE);
    $('dvHead').innerHTML = '<tr><th>#</th>' + cols.map(function (c) { return '<th>' + c + '</th>'; }).join('') + '</tr>';
    $('dvBody').innerHTML = part.map(function (r, i) {
      return '<tr><td>' + (from + i + 1) + '</td>' + r.map(function (v) { return '<td>' + v + '</td>'; }).join('') + '</tr>';
    }).join('') || '<tr><td colspan="' + (cols.length + 1) + '">No record matches your search.</td></tr>';
    $('dvInfo').textContent = rows.length
      ? 'Page ' + n(page + 1) + ' of ' + n(pages) + ' · rows ' + n(from + 1) + '–' + n(from + part.length) + ' of ' + n(rows.length) + (cur.real < all.length ? ' · demo data after row ' + cur.real : '')
      : '0 rows';
    $('dvPrev').disabled = page === 0;
    $('dvNext').disabled = page >= pages - 1;
    $('dvWrap').scrollTop = 0;
  }

  function search() {
    var q = $('dvQ').value.trim().toLowerCase();
    rows = q ? all.filter(function (r) { return r.join(' ').toLowerCase().indexOf(q) > -1; }) : all;
    page = 0;
    draw();
  }

  function csv() {
    var text = [cols].concat(rows).map(function (r) { return r.join(','); }).join('\r\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + text], { type: 'text/csv' }));
    a.download = cur.name + '.csv';
    a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  }

  // Which screen to show comes from the URL: #DATASET_NAME
  function route() {
    var name = location.hash.slice(1);
    var btn = name && [].filter.call(document.querySelectorAll('#daBody [data-open]'), function (b) { return b.dataset.open === name; })[0];
    if (!btn) {
      cur = null;
      list.hidden = false; view.hidden = true;
      title.textContent = 'Data Archive';
      sub.textContent = subText;
      return;
    }
    var td = btn.closest('tr').cells;
    cur = { name: name, mod: td[1].textContent, total: +td[2].textContent.replace(/,/g, ''), date: td[4].textContent };
    load(name, cur.total);
    list.hidden = true; view.hidden = false;
    title.textContent = name;
    sub.textContent = 'Data Archive · ' + cur.mod + (NAMES[cur.mod] ? ' · ' + NAMES[cur.mod] : '');
    $('dvTotal').textContent = n(cur.total);
    $('dvDate').textContent = 'captured ' + cur.date;
    $('dvQ').value = '';
    search();
    window.scrollTo(0, 0);
  }

  // Row (or Open) click: go to the records screen. CSV keeps its own job.
  $('daBody').addEventListener('click', function (e) {
    if (e.target.closest('[data-csv]')) return;
    var open = e.target.closest('tr').querySelector('[data-open]');
    if (!open) return;
    e.stopPropagation();
    location.hash = open.dataset.open;
  }, true);

  // Header "Export Excel" exports the open dataset on the records screen
  document.addEventListener('click', function (e) {
    if (cur && e.target.closest('#stExport')) { e.stopPropagation(); csv(); }
  }, true);

  $('dvBack').onclick = function () { history.pushState(null, '', location.pathname + location.search); route(); };
  $('dvGo').onclick = search;
  $('dvQ').onkeydown = function (e) { if (e.key === 'Enter') search(); };
  $('dvQ').onsearch = search;
  $('dvCsv').onclick = csv;
  $('dvPrev').onclick = function () { page--; draw(); };
  $('dvNext').onclick = function () { page++; draw(); };
  addEventListener('hashchange', route);
  addEventListener('popstate', route);
  route();
})();
</script>
@endverbatim
@endsection
