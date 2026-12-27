@extends('layouts.app')

@section('title')
@verbatim
Order Status · ST G-ERP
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
<link href="/assets/css/planning-order-status.css" rel="stylesheet"/>
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
<link href="/assets/css/responsive.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Order Status</h1><small>Order → Plan → Cutting → Input → Sewing → Finishing → Shipment · click a number for date-wise details</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content"><div class="os">
  <section class="os-card os-bar no-print">
    <label>Orders by<select id="osBy"><option value="plan">Production / plan date</option><option value="ship">Ship date</option></select></label>
    <label>From<input type="date" id="osFrom" value="2026-11-24"></label>
    <label>To<input type="date" id="osTo" value="2027-02-22"></label>
    <label>Numbers<select><option>Whole order (till today)</option></select></label>
    <label class="os-grow">Buyer<select id="osBuyer"><option value="">All buyers</option></select></label>
    <label>Search<input type="search" id="osQ" placeholder="Style / PO / colour / buyer…"></label>
    <button type="button" class="os-btn" id="osXls">⬇ Excel</button>
  </section>
  <section class="os-stats" id="osStats"></section>
  <section class="os-card os-wrap">
    <table>
      <thead id="osHead"></thead>
      <tbody id="osBody"></tbody>
      <tfoot id="osFoot"></tfoot>
    </table>
  </section>
</div>

<dialog class="sp" id="osDlg" aria-labelledby="spTitle" tabindex="-1" autofocus>
  <div class="sp-head">
    <div><small id="spSub"></small><h2 id="spTitle"></h2></div>
    <button type="button" class="sp-x" data-close aria-label="Close">×</button>
  </div>
  <div class="sp-chips" id="spChips"></div>
  <div class="sp-wrap" id="spWrap"><table id="spTable"></table></div>
  <div class="sp-foot">
    <span id="spNote"></span>
    <div>
      <button type="button" class="sp-btn alt" id="spCsv">⬇ CSV</button>
      <button type="button" class="sp-btn" data-close>Close</button>
    </div>
  </div>
</dialog>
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
<script src="/assets/js/datepicker.js"></script>

<script>
(function () {
  var TODAY = new Date('2026-12-24');
  // buyer, style, ship date, order, allowed, plan, cutting, input, sewing, finishing, shipment, lines
  var D = [
    ['ATLAS','Q9122','',4842,4939,4939,0,0,1567,1567,0,'1F-10'],
    ['PEPCO (POLAND)','LO591-BEIGE','2025-09-30',75024,76524,76524,0,0,0,0,0,'2F-3'],
    ['REEBOK- USA LEGWEAR','JOGGER- REPEAT 1 MAY 2026','2026-04-30',29484,30074,30074,30746,30425,30397,30397,0,'1F-7'],
    ['TAKKO','2080282 00','2026-04-30',23460,23929,23929,24695,24656,24601,24601,0,'2F-10'],
    ['PEPCO (POLAND)','MOW012-2SL','2026-10-15',52008,53048,53048,52283,52283,52093,52093,0,'2F-10, 2F-12'],
    ['PEPCO (POLAND)','SS27LO089-SL','2026-11-30',97040,98981,98981,90350,77511,71801,66850,0,'1F-4, 1F-10, 1F-11'],
    ['PEPCO (POLAND)','SS27LO386-SL','2026-11-30',84960,86659,0,76804,61612,57630,57630,0,''],
    ['PEPCO (POLAND)','SS27LO70-WINETESTING','2026-11-30',88280,90046,30000,86144,65744,48564,39190,0,'1F-5'],
    ['PIAZZA ITALIA S.P.A','70792','2026-12-30',22304,22750,22750,0,0,0,0,0,'2F-5, 2F-11']
  ];
  // label, value of a row
  var C = [['Buyer',0],['Style / PO / Colour',1],['Ship date',2],['Order qty',3],['Plan',5],['Cutting',6],['Input',7],['Sewing',8],['Finishing',9],['Shipment',10],['Sew balance','bal'],['Lines',11]];
  // data index, name, colour, base index, base name
  var S = [[5,'Plan','#7c3aed',4,'allowed'],[6,'Cutting','#0ea5e9',4,'allowed'],[7,'Input','#14b8a6',6,'cut'],[8,'Sewing','#2563eb',7,'input'],[9,'Finishing','#f59e0b',8,'sewn'],[10,'Shipment','#16a34a',3,'order']];
  var $ = function (id) { return document.getElementById(id); };
  var n = function (v) { return v.toLocaleString('en-US'); };
  var pct = function (v, b) { return b ? Math.round(v / b * 100) : 0; };
  var bal = function (r) { return r[4] - r[8]; };
  var val = function (r, k) { return k === 'bal' ? bal(r) : r[k]; };
  var sort = 2, dir = 1, shown = [];

  function shipText(r) {
    return r[2] ? new Date(r[2]).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: '2-digit', timeZone: 'UTC' }).replace('Sept', 'Sep') : '—';
  }
  function shipCell(r) {
    if (!r[2]) return '—';
    var d = Math.round((new Date(r[2]) - TODAY) / 864e5);
    return '<span class="' + (d < 0 ? 'late' : d <= 14 ? 'soon' : '') + '">' + shipText(r) + '</span><small>' + Math.abs(d) + 'd ' + (d < 0 ? 'passed' : 'left') + '</small>';
  }
  function stage(r, i, s) {
    var v = r[s[0]];
    if (!v && !(s[0] === 8 && r[9])) return '—';
    var p = pct(v, r[s[3]]);
    return '<button type="button" class="os-num" style="--c:' + s[2] + ';--w:' + Math.min(p, 100) + '%" data-r="' + i + '" data-s="' + s[0] + '"><b>' + n(v) + '</b><i></i><small>' + p + '% of ' + s[4] + '</small></button>';
  }
  function cellText(r, k) { return k === 2 ? shipText(r) : String(val(r, k)); }

  // header + column filters (built once, so typing keeps focus)
  $('osHead').innerHTML = '<tr><th class="l">#</th>' + C.map(function (c, i) {
    return '<th class="' + (i < 2 || i === 11 ? 'l' : '') + '"><button type="button" data-sort="' + i + '">' + c[0] + '</button></th>';
  }).join('') + '</tr><tr class="f"><td></td>' + C.map(function (c, i) {
    return '<td><input data-col="' + i + '" placeholder="filter" aria-label="Filter ' + c[0] + '"></td>';
  }).join('') + '</tr>';
  D.map(function (r) { return r[0]; }).filter(function (b, i, a) { return a.indexOf(b) === i; }).forEach(function (b) { $('osBuyer').add(new Option(b, b)); });

  function draw() {
    var q = $('osQ').value.trim().toLowerCase(), buyer = $('osBuyer').value;
    var byShip = $('osBy').value === 'ship', from = $('osFrom').value, to = $('osTo').value;
    var filters = [].slice.call(document.querySelectorAll('.os [data-col]'));
    shown = D.filter(function (r) {
      return (!buyer || r[0] === buyer) && (r[0] + ' ' + r[1]).toLowerCase().indexOf(q) > -1 &&
        (!byShip || (r[2] && (!from || r[2] >= from) && (!to || r[2] <= to))) &&
        filters.every(function (f) {
          var t = f.value.trim().toLowerCase().replace(/,/g, ''), k = C[f.dataset.col][1];
          var text = cellText(r, k);
          return !t || (k === 11 ? text.replace(/,/g, '') : text).toLowerCase().indexOf(t) > -1;
        });
    }).sort(function (a, b) {
      var x = val(a, C[sort][1]), y = val(b, C[sort][1]);
      return (x > y ? 1 : x < y ? -1 : 0) * dir;
    });

    [].forEach.call(document.querySelectorAll('.os [data-sort]'), function (b) {
      var i = +b.dataset.sort;
      b.textContent = C[i][0] + (i === sort ? (dir > 0 ? ' ↑' : ' ↓') : '');
    });

    $('osBody').innerHTML = shown.map(function (r, i) {
      var b = bal(r);
      return '<tr><td class="l hide">' + (i + 1) + '</td>' +
        '<td class="l full" data-l="Buyer">' + r[0] + '</td>' +
        '<td class="l full"><b>' + r[1] + '</b><small>—</small></td>' +
        '<td data-l="Ship date">' + shipCell(r) + '</td>' +
        '<td data-l="Order qty"><b>' + n(r[3]) + '</b><small>allowed ' + n(r[4]) + '</small></td>' +
        S.map(function (s) { return '<td data-l="' + s[1] + '">' + stage(r, i, s) + '</td>'; }).join('') +
        '<td data-l="Sew balance" class="' + (b > 0 ? 'bad' : 'ok') + '">' + (b > 0 ? n(b) : '✓ ' + n(-b)) + '</td>' +
        '<td class="l" data-l="Lines">' + (r[11] || '<small>not planned</small>') + '</td></tr>';
    }).join('') || '<tr><td class="l full" colspan="13">No order matches. Clear the search or filters.</td></tr>';

    var sum = function (k) { return shown.reduce(function (t, r) { return t + r[k]; }, 0); };
    var balance = shown.reduce(function (t, r) { return t + Math.max(bal(r), 0); }, 0);
    var cards = [['Orders', shown.length, '', '#64748b'], ['Order qty', sum(3), 'allowed ' + n(sum(4)), '#1e293b']].concat(S.map(function (s) {
      return [s[1], sum(s[0]), pct(sum(s[0]), sum(s[3])) + '% of ' + s[4], s[2]];
    }));
    $('osStats').innerHTML = cards.map(function (c) {
      return '<div class="os-card os-stat" style="--c:' + c[3] + '"><small>' + c[0] + '</small><b>' + n(c[1]) + '</b><small>' + (c[2] || '&nbsp;') + '</small></div>';
    }).join('');

    $('osFoot').innerHTML = '<tr><td></td><td class="l">TOTAL</td><td class="l">' + shown.length + ' order(s)</td><td></td>' +
      [[3,'Order']].concat(S.map(function (s) { return [s[0], s[1]]; })).map(function (s) {
        return '<td data-l="' + s[1] + '">' + n(sum(s[0])) + '</td>';
      }).join('') + '<td data-l="Balance">' + n(balance) + '</td><td></td></tr>';
  }

  function exportCsv() {
    var rows = [['Buyer','Style','Ship date','Order qty','Allowed','Plan','Cutting','Input','Sewing','Finishing','Shipment','Lines','Sew balance']]
      .concat(shown.map(function (r) { return r.concat(bal(r)); }));
    var text = rows.map(function (r) { return r.map(function (v) { return '"' + v + '"'; }).join(','); }).join('\r\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + text], { type: 'text/csv' }));
    a.download = 'Order-Status.csv';
    a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  }

  var root = document.querySelector('.os');
  root.addEventListener('input', draw);
  root.addEventListener('change', draw);
  root.addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.sort) {
      dir = sort === +b.dataset.sort ? -dir : 1;
      sort = +b.dataset.sort;
      draw();
    } else if (b.dataset.s) {
      osPopup(shown[b.dataset.r], +b.dataset.s);
    } else if (b.id === 'osXls') {
      exportCsv();
    }
  });
  // header "Export Excel" gives the same clean file
  document.addEventListener('click', function (e) {
    if (e.target.closest('#stExport')) { e.stopPropagation(); exportCsv(); }
  }, true);
  draw();
})();
</script>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var n = function (v) { return v.toLocaleString('en-US'); };
  var TITLE = { 5: 'Plan (date × line)', 6: 'Cutting', 7: 'Input (date × line)', 8: 'Sewing output (date × line)', 9: 'Finishing' };
  var NAME = { 5: 'Plan', 6: 'Cutting', 7: 'Input', 8: 'Sewing output', 9: 'Finishing' };
  var file = '', csvRows = [];

  // "MM-DD:qty:qty" (year 2026), one qty per line, 0 = nothing that day
  function parse(s) {
    return s.split(' ').map(function (p) { var a = p.split(':'); return ['2026-' + a[0]].concat(a.slice(1).map(Number)); });
  }
  var SEW = parse('04-30:50:0 05-02:200:300 05-03:300:550 05-04:450:725 05-05:700:850 05-06:700:1000 05-07:800:1050 05-08:800:900 05-09:1000:1150 05-10:1000:1150 05-11:1150:1200 05-12:1300:1300 05-13:1300:1400 05-14:1400:1400 05-15:1300:1400 05-16:1500:1500 05-17:303:269');

  // Real entries. Key = style | column (5 plan, 6 cutting, 7 input, 8 sewing, 9 finishing)
  var REAL = {
    'Q9122|5': { lines: ['1F-10'], rows: parse('12-14:176 12-15:640 12-17:960 12-19:960 12-20:960 12-21:960 12-22:283') },
    'JOGGER- REPEAT 1 MAY 2026|6': { rows: parse('04-16:102 04-23:684 04-25:2352 04-28:4340 04-29:1750 05-02:4200 05-04:4368 05-06:4414 05-10:4200 05-11:1440 05-12:2796 05-14:100') },
    'JOGGER- REPEAT 1 MAY 2026|7': { lines: ['2F-1', '2F-11'], rows: parse('04-28:492:0 04-29:0:1242 04-30:1372:0 05-03:0:620 05-04:0:1240 05-05:530:965 05-06:1860:2107 05-07:0:2184 05-09:2982:0 05-10:2107:2184 05-11:0:1204 05-12:2100:903 05-13:0:2100 05-14:1440:1398 05-15:1395:0') },
    'JOGGER- REPEAT 1 MAY 2026|8': { lines: ['2F-1', '2F-11'], rows: SEW },
    'JOGGER- REPEAT 1 MAY 2026|9': { rows: SEW.map(function (r) { return [r[0], r[1] + r[2]]; }) }
  };

  // Orders without real entries: split the total into demo days
  function demo(r, col) {
    var total = r[col], lined = col === 5 || col === 7 || col === 8;
    var lines = lined ? (r[11] ? r[11].split(', ') : ['No line']) : null;
    var days = Math.min(14, Math.max(5, Math.round(total / 4000))), cols = lines ? lines.length : 1;
    var end = new Date(r[2] && r[2] < '2026-12-22' ? r[2] : '2026-12-22');
    var cells = days * cols, base = Math.floor(total / cells), extra = total % cells, rows = [];
    for (var d = 0; d < days; d++) {
      var row = [new Date(end - (days - 1 - d) * 864e5).toISOString().slice(0, 10)];
      for (var c = 0; c < cols; c++) row.push(base + (d * cols + c < extra ? 1 : 0));
      rows.push(row);
    }
    return { lines: lines, rows: rows, demo: true };
  }

  function date(iso) {
    var d = new Date(iso);
    return d.getUTCDate() + ' ' + d.toLocaleString('en-US', { month: 'short', timeZone: 'UTC' }) + ' ' + String(d.getUTCFullYear()).slice(2);
  }
  function day(iso) { return new Date(iso).toLocaleString('en-US', { weekday: 'short', timeZone: 'UTC' }); }
  function cells(list, tag) {
    return '<tr>' + list.map(function (v) {
      return '<' + tag + (v && v.left ? ' class="l"' : '') + '>' + (v && v.html !== undefined ? v.html : v) + '</' + tag + '>';
    }).join('') + '</tr>';
  }
  var bold = function (v) { return { html: '<b>' + v + '</b>' }; };
  var left = function (v) { return { html: v, left: true }; };

  window.osPopup = function (r, col) {
    var set = REAL[r[1] + '|' + col] || demo(r, col);
    var running = 0, total = 0, head, body = [], foot, plain = [];
    var sums = (set.lines || ['']).map(function (_, i) {
      return set.rows.reduce(function (t, x) { return t + x[i + 1]; }, 0);
    });
    sums.forEach(function (v) { total += v; });

    if (set.lines) head = ['Date'].concat(set.lines, ['Day Total', 'Cumulative']);
    else if (col === 6) head = ['Date', left('Lot'), left('PO'), 'Cutting', 'Total Cut', left('Remarks')];
    else head = ['Date', 'Finishing RCV', 'Poly', 'Total Poly', 'Shipment', left('Remarks')];

    set.rows.forEach(function (x) {
      var sum = x.slice(1).reduce(function (a, b) { return a + b; }, 0);
      running += sum;
      var label = { html: date(x[0]) + '<small class="' + (day(x[0]) === 'Fri' ? 'fri' : '') + '">' + day(x[0]) + '</small>' };
      var mid;
      if (set.lines) mid = x.slice(1).map(function (v) { return v ? n(v) : '·'; }).concat(bold(n(sum)), n(running));
      else if (col === 6) mid = [left(''), left(''), bold(n(sum)), n(running), left('')];
      else mid = [n(sum), bold(n(sum)), n(running), '·', left('')];
      body.push(cells([label].concat(mid), 'td'));
      plain.push([x[0]].concat(x.slice(1), set.lines ? [sum, running] : [running]));
    });

    if (set.lines) foot = ['Line total'].concat(sums.map(n), n(total), '');
    else if (col === 6) foot = ['TOTAL', '', '', n(total), '', ''];
    else foot = ['TOTAL', n(total), n(total), '', '0', ''];

    var balance = r[4] - total, count = set.rows.length;
    var chips = [['Order Qty', n(r[3])], ['Allowed', n(r[4])], ['Ship', r[2] ? date(r[2]) : '—'], [NAME[col] + ' total', n(total)], ['Balance', n(balance)],
      ['Days', count + ' (' + date(set.rows[0][0]) + ' – ' + date(set.rows[count - 1][0]) + ')']];
    if (set.lines) chips.push(['Lines', set.lines.length]);

    var note = set.lines ? 'Line-wise: every column is one line, every row one date.' : count + ' entries';
    if (col === 5) note = 'Plan bars: ' + set.lines.map(function (l, i) {
      return l + ' ' + date(set.rows[0][0]) + ' → ' + date(set.rows[count - 1][0]) + ' (' + n(sums[i]) + ')';
    }).join(', ');

    $('spSub').textContent = r[0] + ' · ' + r[1];
    $('spTitle').textContent = TITLE[col];
    $('spChips').innerHTML = chips.map(function (c) { return '<span>' + c[0] + ': <b>' + c[1] + '</b></span>'; }).join('');
    $('spTable').innerHTML = '<thead>' + cells(head, 'th') + '</thead><tbody>' + body.join('') + '</tbody><tfoot>' + cells(foot, 'td') + '</tfoot>';
    $('spNote').textContent = (set.demo ? 'Demo breakdown, not real entries. ' : '') + note;

    file = r[1] + '-' + NAME[col] + (set.demo ? '-demo' : '') + '.csv';
    csvRows = [['Date'].concat(set.lines ? set.lines.concat('Day Total', 'Cumulative') : [NAME[col], 'Cumulative'])].concat(plain);
    $('osDlg').showModal();
    $('spWrap').scrollTop = $('spWrap').scrollLeft = 0;
  };

  $('osDlg').addEventListener('click', function (e) {
    // close on ×, Close, or a click on the dark background
    if (e.target === this || e.target.closest('[data-close]')) this.close();
  });
  $('spCsv').addEventListener('click', function () {
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + csvRows.map(function (r) { return r.join(','); }).join('\r\n')], { type: 'text/csv' }));
    a.download = file;
    a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  });
})();
</script>
@endverbatim
@endsection
