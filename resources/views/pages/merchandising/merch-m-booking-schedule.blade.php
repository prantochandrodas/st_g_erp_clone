@extends('layouts.app')

@section('title', 'merch-m-booking-schedule · ST G-ERP')
@section('heading', 'merch-m-booking-schedule — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <link href="../../assets/css/datepicker.css" rel="stylesheet" />
          <style>
            #bs {
              --ink: #14284b;
              --mut: #64748b;
              --ln: #e4e8f0;
              --ac: #4f46e5;
              --ok: #0f766e;
              --bad: #be123c;
              color: var(--ink);
              container-type: inline-size;
              font-size: 13px;
            }
            #bs * {
              box-sizing: border-box;
              min-width: 0;
            }
            #bs [hidden] {
              display: none !important;
            }
            #bs button {
              font-family: inherit;
              font-size: 13px;
              font-weight: 600;
              line-height: 1;
              height: 40px;
              padding: 0 16px;
              margin: 0;
              width: auto;
              border: 1px solid var(--ln);
              border-radius: 10px;
              background: #fff;
              color: var(--ink);
              cursor: pointer;
              white-space: nowrap;
            }
            #bs button.pri {
              background: var(--ac);
              border-color: var(--ac);
              color: #fff;
            }
            #bs input,
            #bs select,
            #bs textarea {
              width: 100%;
              height: 40px;
              margin: 0;
              padding: 0 12px;
              border: 1px solid var(--ln);
              border-radius: 10px;
              background: #fff;
              color: var(--ink);
              font-size: 13px;
            }
            #bs textarea {
              height: 62px;
              padding: 9px 12px;
            }
            #bs :disabled {
              background: #f4f6fa;
              color: var(--mut);
            }
            #bs :focus-visible {
              outline: 2px solid var(--ac);
              outline-offset: 1px;
            }
            #bs .panel {
              background: #fff;
              border: 1px solid var(--ln);
              border-radius: 14px;
              padding: 16px;
              margin-bottom: 14px;
            }
            #bs .stats {
              display: grid;
              grid-template-columns: repeat(4, 1fr);
              gap: 12px;
              margin-bottom: 14px;
            }
            #bs .stats button {
              height: auto;
              text-align: left;
              padding: 14px 16px;
              border-radius: 14px;
              border-left: 4px solid var(--c);
            }
            #bs .stats b {
              display: block;
              font-size: 24px;
              margin-top: 8px;
            }
            #bs .stats button[aria-pressed="true"] {
              background: #eef2ff;
              border-color: var(--c);
            }
            #bs .tools {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: flex-end;
            }
            #bs label {
              display: block;
              margin: 0;
              font-size: 12px;
              font-weight: 600;
              color: var(--mut);
            }
            #bs label > input,
            #bs label > select,
            #bs label > textarea {
              margin-top: 5px;
            }
            #bs .tools label {
              flex: 0 1 160px;
            }
            #bs .tools .grow {
              flex: 1 1 220px;
            }
            #bs .scroll {
              overflow-x: auto;
              margin-top: 14px;
            }
            #bs table {
              width: 100%;
              border-collapse: collapse;
              margin: 0;
            }
            #bs th {
              font-size: 12px;
              color: var(--mut);
              text-align: left;
              padding: 10px;
              border-bottom: 2px solid var(--ink);
              white-space: nowrap;
            }
            #bs td {
              padding: 11px 10px;
              border-bottom: 1px solid var(--ln);
              vertical-align: middle;
            }
            #bs tbody tr:hover {
              background: #f7f8ff;
            }
            #bs .n {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            #bs .link {
              height: auto;
              padding: 0;
              border: 0;
              background: none;
              color: var(--ac);
            }
            #bs .pill {
              display: inline-block;
              padding: 3px 9px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 700;
              white-space: nowrap;
              background: #ccfbf1;
              color: var(--ok);
            }
            #bs .pill.late {
              background: #ffe4e6;
              color: var(--bad);
            }
            #bs .pill.soon {
              background: #fef3c7;
              color: #92400e;
            }
            #bs .empty {
              text-align: center;
              padding: 36px;
              color: var(--mut);
            }
            #bs .grid {
              display: grid;
              grid-template-columns: repeat(4, 1fr);
              gap: 14px;
            }
            #bs .wide {
              grid-column: span 2;
            }
            #bs .step {
              display: flex;
              gap: 6px;
              margin-top: 5px;
            }
            #bs .step button {
              padding: 0 12px;
            }
            #bs .head {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              justify-content: space-between;
              align-items: center;
            }
            #bs h3 {
              font-size: 16px;
              font-weight: 700;
              margin: 0;
            }
            #bs .qin {
              width: 110px;
              text-align: right;
            }
            #bs .bar {
              height: 5px;
              width: 110px;
              margin: 6px 0 0 auto;
              border-radius: 9px;
              background: var(--ln);
              overflow: hidden;
            }
            #bs .bar i {
              display: block;
              height: 100%;
              background: var(--ok);
            }
            #bs .over .bar i {
              background: var(--bad);
            }
            #bs .over input {
              border-color: var(--bad);
            }
            #bs .dock {
              position: sticky;
              bottom: 10px;
              z-index: 5;
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: center;
              box-shadow: 0 8px 24px #14284b22;
            }
            #bs .dock .sum {
              margin-right: auto;
            }
            #bs .err {
              color: var(--bad);
              font-weight: 600;
              width: 100%;
            }
            #bs .err:empty {
              display: none;
            }
            #bsToast {
              position: fixed;
              right: 16px;
              bottom: 70px;
              z-index: 9999;
              background: #14284b;
              color: #fff;
              padding: 12px 18px;
              border-radius: 10px;
            }
            #bsToast:empty {
              display: none;
            }
            @container (max-width:900px) {
              #bs .stats,
              #bs .grid {
                grid-template-columns: repeat(2, 1fr);
              }
              #bs thead {
                display: none;
              }
              #bs table,
              #bs tbody {
                display: block;
              }
              #bs tbody tr {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                border: 1px solid var(--ln);
                border-radius: 12px;
                padding: 8px;
                margin-bottom: 10px;
              }
              #bs td {
                display: block;
                border: 0;
                padding: 6px;
                text-align: left;
                overflow-wrap: anywhere;
              }
              #bs td:before {
                content: attr(data-l);
                display: block;
                font-size: 11px;
                color: var(--mut);
              }
              #bs td.full,
              #bs td.empty {
                grid-column: 1/-1;
              }
              #bs .qin {
                width: 100%;
              }
              #bs .bar {
                width: 100%;
              }
            }
            @container (max-width:520px) {
              #bs .grid {
                grid-template-columns: 1fr;
              }
              #bs .wide {
                grid-column: auto;
              }
              #bs .tools label,
              #bs .tools .grow {
                flex: 1 1 calc(50% - 10px);
              }
              #bs .tools .grow,
              #bs .tools button {
                flex-basis: 100%;
              }
              #bs input,
              #bs select,
              #bs textarea {
                font-size: 16px;
              }
              #bs .dock button {
                flex: 1;
              }
              #bs .dock .sum {
                width: 100%;
              }
            }
            @media print {
              #bs .tools,
              #bs .dock {
                display: none;
              }
            }
          </style>
          <style>
            .pk-only {
              display: none;
            }
            @media print {
              html.pk .pk-only {
                display: block;
              }
              html.pk body {
                background: #fff;
                color: #111;
              }
              html.pk .sidebar,
              html.pk .topbar,
              html.pk .no-print,
              html.pk .flash,
              html.pk nav.sis,
              html.pk .pk-hide,
              html.pk button,
              html.pk .btn,
              html.pk .pager,
              html.pk .pagination,
              html.pk .flt-kept {
                display: none !important;
              }
              html.pk .main {
                margin: 0 !important;
                padding: 0 !important;
                width: auto !important;
              }
              html.pk .content {
                padding: 0 !important;
                margin: 0 !important;
                max-width: none !important;
              }
              html.pk .card,
              html.pk .card-b {
                border: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 0 4px !important;
                background: #fff !important;
              }
              html.pk .tablewrap {
                max-height: none !important;
                overflow: visible !important;
              }
              html.pk table {
                font-size: 8.2pt !important;
                border-collapse: collapse !important;
                width: 100% !important;
              }
              html.pk table th,
              html.pk table td {
                padding: 2px 4px !important;
                border: 1px solid #b9c0c8 !important;
                color: #111 !important;
                background: #fff !important;
                position: static !important;
                box-shadow: none !important;
              }
              html.pk table thead th {
                background: #eceff3 !important;
                font-weight: 700 !important;
              }
              html.pk thead {
                display: table-header-group;
              }
              html.pk tr {
                break-inside: avoid;
                page-break-inside: avoid;
              }
              html.pk a {
                color: #111 !important;
                text-decoration: none !important;
              }
              html.pk input,
              html.pk select,
              html.pk textarea {
                border: 0 !important;
                background: transparent !important;
                -webkit-appearance: none;
                appearance: none;
                box-shadow: none !important;
                color: #111 !important;
                padding: 0 !important;
              }
              html.pk .pk-head,
              html.pk-brand .pk-head {
                display: flex !important;
                align-items: flex-start;
                gap: 10px;
                border-bottom: 1.5px solid #111;
                padding-bottom: 5px;
                margin-bottom: 6px;
              }
              html.pk .pk-head img,
              html.pk-brand .pk-head img {
                width: 88px;
                height: 34px;
                object-fit: contain;
              }
              html.pk .pk-head .g,
              html.pk-brand .pk-head .g {
                font: bold 14pt Arial;
              }
              html.pk .pk-head .a,
              html.pk-brand .pk-head .a {
                font-size: 7.5pt;
                color: #333;
              }
              html.pk .pk-head .t,
              html.pk-brand .pk-head .t {
                font: bold 12pt Arial;
                margin-top: 3px;
              }
              html.pk .pk-head .s,
              html.pk-brand .pk-head .s {
                font-size: 8.5pt;
                color: #333;
              }
              html.pk .pk-head .r,
              html.pk-brand .pk-head .r {
                margin-left: auto;
                text-align: right;
                font-size: 7.5pt;
                color: #333;
              }
              html.pk .pk-flt {
                font-size: 8pt;
                color: #222;
                margin: 0 0 5px;
              }
              html.pk .pk-sign {
                display: grid !important;
                grid-template-columns: repeat(4, 1fr);
                gap: 22px;
                margin-top: 42px;
                break-inside: avoid;
                page-break-inside: avoid;
              }
              html.pk .pk-sign div {
                border-top: 1px solid #111;
                padding-top: 3px;
                text-align: center;
                font-size: 8.5pt;
                font-weight: 600;
              }
            }
          </style>
          <div class="pk-only pk-head" style="display: none">
            <img
              alt="ST G-ERP"
              src="../../assets/images/brand/shangu-report.jpg"
            />
            <div>
              <div class="g">ST G-ERP</div>
              <div class="a">
                Shangu Valley, House - 5/A, Road - 33, Sector - 7, Uttara,
                Dhaka- 1230
              </div>
              <div class="t" id="pkTitle"></div>
              <div class="s" id="pkSub"></div>
            </div>
            <div class="r">
              Printed <span id="pkWhen"></span><br />by System Administrator
            </div>
          </div>
          <div class="pk-only pk-flt" id="pkFlt"></div>
          <template id="pkSignT"
            ><div class="pk-only pk-sign">
              <div>Merchandiser</div>
              <div>Sr. Merchandiser</div>
              <div>Head of Merchandising</div>
              <div>Approved by</div>
            </div></template
          >
          <div id="bs">
            <section id="vList">
              <div class="stats" id="stats"></div>
              <div class="panel">
                <div class="tools">
                  <label
                    >Unit<select id="fU">
                      <option value="">All units</option>
                      <option>FKCL</option>
                      <option>VAL</option>
                    </select></label
                  >
                  <label>Delivery from<input type="date" id="fF" /></label>
                  <label>Delivery to<input type="date" id="fT" /></label>
                  <label class="grow"
                    >Search<input
                      type="search"
                      id="fQ"
                      placeholder="Schedule, booking or supplier"
                  /></label>
                  <button type="button" id="bReset">Reset</button>
                  <button type="button" id="bCsv">Export Excel</button>
                  <button type="button" class="pri" id="bNew">
                    + New schedule
                  </button>
                </div>
                <div class="scroll">
                  <table>
                    <thead>
                      <tr>
                        <th>Schedule</th>
                        <th>Booking No</th>
                        <th>Unit</th>
                        <th>Supplier</th>
                        <th>Schedule Date</th>
                        <th>Delivery Date</th>
                        <th>Place</th>
                        <th class="n">Items</th>
                        <th class="n">Qty</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody id="rows"></tbody>
                  </table>
                </div>
                <div
                  id="count"
                  style="color: var(--mut); margin-top: 10px"
                ></div>
              </div>
            </section>
            <section id="vForm" hidden>
              <div class="panel">
                <div class="head" style="margin-bottom: 14px">
                  <h3 id="fTitle"></h3>
                  <button type="button" id="bBack">Back to register</button>
                </div>
                <div class="grid">
                  <label
                    >Booking No *<input
                      id="nB"
                      list="nL"
                      placeholder="Type to search"
                      autocomplete="off" /><datalist id="nL"></datalist
                  ></label>
                  <label>Company<input id="nC" disabled /></label>
                  <label>Supplier<input id="nU" disabled /></label>
                  <label>Book Date<input type="date" id="nK" disabled /></label>
                  <label
                    >Schedule Date *<span class="step"
                      ><button
                        type="button"
                        data-s="-1"
                        aria-label="Previous day"
                      >
                        ‹</button
                      ><input type="date" id="nS" /><button
                        type="button"
                        data-s="1"
                        aria-label="Next day"
                      >
                        ›
                      </button></span
                    ></label
                  >
                  <label
                    >Delivery Date *<span class="step"
                      ><button
                        type="button"
                        data-s="-1"
                        aria-label="Previous day"
                      >
                        ‹</button
                      ><input type="date" id="nD" /><button
                        type="button"
                        data-s="1"
                        aria-label="Next day"
                      >
                        ›
                      </button></span
                    ></label
                  >
                  <label
                    >Delivery Place<select id="nP">
                      <option>FKCL</option>
                      <option>VAL</option>
                    </select></label
                  >
                  <label>Remarks<textarea id="nR"></textarea></label>
                </div>
              </div>
              <div class="panel">
                <div class="head">
                  <h3>Booked items</h3>
                  <button type="button" id="bFill">Fill all remaining</button>
                </div>
                <div class="scroll">
                  <table>
                    <thead>
                      <tr>
                        <th>Job No</th>
                        <th>Item</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Unit</th>
                        <th class="n">Book Qty</th>
                        <th class="n">Scheduled</th>
                        <th class="n">Remaining</th>
                        <th class="n">This Schedule</th>
                      </tr>
                    </thead>
                    <tbody id="lines"></tbody>
                  </table>
                </div>
              </div>
              <div class="panel dock">
                <div class="sum" id="sum"></div>
                <button type="button" id="bCancel">Cancel</button
                ><button type="button" class="pri" id="bSave">
                  Save schedule
                </button>
                <div class="err" id="err" role="alert"></div>
              </div>
            </section>
            <div id="bsToast" role="status"></div>
          </div>
          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              var $ = function (i) {
                return document.getElementById(i);
              };
              /* static data: booking no, unit, supplier, book date, delivery date, lines [job,item,color,size,unit,qty] */
              var B = [
                [
                  "25257015/11",
                  "FKCL",
                  "INDEX ACCESSORIES LTD.",
                  "2026-12-13",
                  "2027-01-05",
                  [
                    ["25257015", "PRICE TAG", "99X", "L", "PCS", 8472],
                    ["25257015", "PRICE TAG", "99X", "M", "PCS", 9708],
                    ["25257015", "PRICE TAG", "99X", "S", "PCS", 6444],
                    ["25257015", "PRICE TAG", "99X", "XL", "PCS", 6612],
                  ],
                ],
                [
                  "26500007/3",
                  "FKCL",
                  "FAST VALUE GLOBAL BD LTD",
                  "2026-12-12",
                  "2027-01-02",
                  [
                    ["26500007", "MAIN LABEL", "Navy", "", "PCS", 12400],
                    ["26500007", "CARE LABEL", "White", "", "PCS", 12400],
                  ],
                ],
                [
                  "26531001/2",
                  "VAL",
                  "SILVER COMPOSITE TEXTILE MILLS LTD.",
                  "2026-12-08",
                  "2026-12-31",
                  [
                    [
                      "26531001",
                      "SINGLE JERSEY FABRIC",
                      "Black",
                      "",
                      "KG",
                      1610,
                    ],
                  ],
                ],
                [
                  "26168012/6",
                  "FKCL",
                  "SEVEN SKY ACCESSORIS LTD.",
                  "2026-12-08",
                  "2027-01-12",
                  [
                    ["26168012", "POLY BAG", "Clear", "M", "PCS", 5000],
                    ["26168012", "POLY BAG", "Clear", "L", "PCS", 4200],
                  ],
                ],
                [
                  "1913019/3",
                  "FKCL",
                  "SHAH ALI ACCESSORIES LTD.",
                  "2026-12-08",
                  "2026-12-24",
                  [["1913019", "CARTON", "Brown", "", "PCS", 1008]],
                ],
              ];
              /* schedule no, booking index, schedule date, delivery date, qty per line, remarks */
              var S = [
                [
                  "BS-2026-001",
                  0,
                  "2026-12-18",
                  "2027-01-05",
                  [4000, 5000, 3000, 3000],
                  "",
                ],
                ["BS-2026-002", 1, "2026-12-20", "2027-01-02", [12400, 0], ""],
                [
                  "BS-2026-003",
                  2,
                  "2026-12-21",
                  "2026-12-31",
                  [800],
                  "First lot",
                ],
                [
                  "BS-2026-004",
                  3,
                  "2026-12-22",
                  "2027-01-12",
                  [2500, 2000],
                  "",
                ],
                ["BS-2026-005", 4, "2026-12-19", "2026-12-24", [1008], ""],
              ];
              var view = "all",
                edit = null,
                cur = -1,
                list = [];
              function esc(v) {
                return String(v).replace(/[&<>"]/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function num(v) {
                return v.toLocaleString("en-US", { maximumFractionDigits: 2 });
              }
              function iso(d) {
                return (
                  d.getFullYear() +
                  "-" +
                  ("0" + (d.getMonth() + 1)).slice(-2) +
                  "-" +
                  ("0" + d.getDate()).slice(-2)
                );
              }
              function add(s, n) {
                var d = s ? new Date(s + "T00:00") : new Date();
                d.setDate(d.getDate() + n);
                return iso(d);
              }
              function sum(a) {
                return a.reduce(function (t, v) {
                  return t + v;
                }, 0);
              }
              function state(s) {
                var t = add("", 0);
                return s[3] < t ? "late" : s[3] <= add("", 7) ? "soon" : "ok";
              }
              var NAME = {
                ok: "Upcoming",
                soon: "Due in 7 days",
                late: "Date passed",
              };
              function td(l, v, c) {
                return (
                  '<td data-l="' +
                  l +
                  '"' +
                  (c ? ' class="' + c + '"' : "") +
                  ">" +
                  v +
                  "</td>"
                );
              }
              function draw() {
                var q = $("fQ").value.toLowerCase(),
                  u = $("fU").value,
                  a = $("fF").value,
                  z = $("fT").value;
                var base = S.filter(function (s) {
                  var b = B[s[1]];
                  return (
                    (!u || b[1] === u) &&
                    (!a || s[3] >= a) &&
                    (!z || s[3] <= z) &&
                    (!q ||
                      [s[0], b[0], b[2]].join(" ").toLowerCase().indexOf(q) >
                        -1)
                  );
                });
                $("stats").innerHTML = [
                  ["all", "All schedules", "#4f46e5"],
                  ["ok", "Upcoming", "#0f766e"],
                  ["soon", "Due in 7 days", "#d97706"],
                  ["late", "Date passed", "#be123c"],
                ]
                  .map(function (k) {
                    return (
                      '<button type="button" data-v="' +
                      k[0] +
                      '" aria-pressed="' +
                      (view === k[0]) +
                      '" style="--c:' +
                      k[2] +
                      '">' +
                      k[1] +
                      "<b>" +
                      base.filter(function (s) {
                        return k[0] === "all" || state(s) === k[0];
                      }).length +
                      "</b></button>"
                    );
                  })
                  .join("");
                list = base.filter(function (s) {
                  return view === "all" || state(s) === view;
                });
                $("rows").innerHTML =
                  list
                    .map(function (s) {
                      var b = B[s[1]],
                        k = state(s);
                      return (
                        "<tr>" +
                        td(
                          "Schedule",
                          '<button type="button" class="link" data-e="' +
                            s[0] +
                            '">' +
                            s[0] +
                            "</button>",
                        ) +
                        td("Booking No", b[0]) +
                        td("Unit", b[1]) +
                        td("Supplier", esc(b[2]), "full") +
                        td("Schedule Date", s[2]) +
                        td("Delivery Date", s[3]) +
                        td("Place", s[6] || b[1]) +
                        td("Items", s[4].filter(Boolean).length, "n") +
                        td("Qty", num(sum(s[4])), "n") +
                        td(
                          "Status",
                          '<span class="pill ' + k + '">' + NAME[k] + "</span>",
                        ) +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="empty" colspan="10">No schedule matches. Reset the filters or add a new one.</td></tr>';
                $("count").textContent =
                  list.length + " of " + S.length + " schedules";
              }
              function used(i) {
                return sum(
                  S.filter(function (s) {
                    return s !== edit && s[1] === cur;
                  }).map(function (s) {
                    return s[4][i] || 0;
                  }),
                );
              }
              function pick(i, vals) {
                cur = i;
                var b = B[i];
                $("nC").value = b ? "Shangu Apparels" : "";
                $("nU").value = b ? b[2] : "";
                $("nK").value = b ? b[3] : "";
                if (b) {
                  $("nD").value = b[4];
                  $("nP").value = b[1];
                }
                $("lines").innerHTML = b
                  ? b[5]
                      .map(function (l, n) {
                        var left = Math.max(0, l[5] - used(n));
                        return (
                          '<tr data-max="' +
                          left +
                          '">' +
                          td("Job No", l[0]) +
                          td("Item", l[1], "full") +
                          td("Color", l[2] || "—") +
                          td("Size", l[3] || "—") +
                          td("Unit", l[4]) +
                          td("Book Qty", num(l[5]), "n") +
                          td("Scheduled", num(used(n)), "n") +
                          td("Remaining", num(left), "n") +
                          td(
                            "This Schedule",
                            '<input class="qin" type="number" min="0" step="0.01" aria-label="Quantity, ' +
                              l[1] +
                              " " +
                              l[3] +
                              '" value="' +
                              ((vals && vals[n]) || "") +
                              '"><div class="bar"><i></i></div>',
                            "n full",
                          ) +
                          "</tr>"
                        );
                      })
                      .join("")
                  : '<tr><td class="empty" colspan="9">Choose a booking to see its items.</td></tr>';
                total();
              }
              function inputs() {
                return [].slice.call(document.querySelectorAll("#lines .qin"));
              }
              function total() {
                var t = 0,
                  c = 0;
                inputs().forEach(function (e) {
                  var r = e.closest("tr"),
                    v = +e.value || 0,
                    m = +r.dataset.max;
                  t += v;
                  if (v > 0) c++;
                  r.classList.toggle("over", v > m || v < 0);
                  r.querySelector(".bar i").style.width =
                    (m ? Math.min(100, (v / m) * 100) : 0) + "%";
                });
                $("sum").innerHTML =
                  "<b>" +
                  c +
                  "</b> items, total quantity <b>" +
                  num(t) +
                  "</b>";
              }
              function show(form) {
                $("vList").hidden = form;
                $("vForm").hidden = !form;
                if (form) $("bs").scrollIntoView();
                else draw();
              }
              function open(s) {
                edit = s;
                $("err").textContent = "";
                $("fTitle").textContent = s
                  ? "Edit " + s[0]
                  : "New booking schedule";
                $("nL").innerHTML = B.map(function (b) {
                  return (
                    '<option value="' + b[0] + '">' + esc(b[2]) + "</option>"
                  );
                }).join("");
                $("nB").value = s ? B[s[1]][0] : "";
                $("nB").disabled = !!s;
                $("nD").value = "";
                pick(s ? s[1] : -1, s && s[4]);
                $("nS").value = s ? s[2] : add("", 0);
                if (s) {
                  $("nD").value = s[3];
                  $("nP").value = s[6] || B[s[1]][1];
                }
                $("nR").value = s ? s[5] : "";
                show(true);
              }
              function save() {
                var q = inputs().map(function (e) {
                    return +e.value || 0;
                  }),
                  m = "";
                if (cur < 0) m = "Choose a booking from the list.";
                else if (!$("nS").value || !$("nD").value)
                  m = "Enter both the schedule date and the delivery date.";
                else if ($("nD").value < $("nS").value)
                  m = "Delivery date cannot be before the schedule date.";
                else if (document.querySelector("#lines .over"))
                  m =
                    "Keep each quantity between 0 and the remaining quantity.";
                else if (!sum(q)) m = "Enter a quantity for at least one item.";
                $("err").textContent = m;
                if (m) return;
                var row = [
                  edit
                    ? edit[0]
                    : "BS-" +
                      $("nS").value.slice(0, 4) +
                      "-" +
                      ("00" + (S.length + 1)).slice(-3),
                  cur,
                  $("nS").value,
                  $("nD").value,
                  q,
                  $("nR").value.trim(),
                  $("nP").value,
                ];
                if (edit) S[S.indexOf(edit)] = row;
                else S.unshift(row);
                view = "all";
                show(false);
                $("bsToast").textContent = "Schedule " + row[0] + " saved";
                setTimeout(function () {
                  $("bsToast").textContent = "";
                }, 2500);
              }
              function csv() {
                var out = [
                  [
                    "Schedule",
                    "Booking No",
                    "Unit",
                    "Supplier",
                    "Schedule Date",
                    "Delivery Date",
                    "Qty",
                    "Status",
                  ],
                ].concat(
                  list.map(function (s) {
                    var b = B[s[1]];
                    return [
                      s[0],
                      b[0],
                      b[1],
                      b[2],
                      s[2],
                      s[3],
                      sum(s[4]),
                      NAME[state(s)],
                    ];
                  }),
                );
                var a = document.createElement("a");
                a.href = URL.createObjectURL(
                  new Blob(
                    [
                      "\ufeff" +
                        out
                          .map(function (r) {
                            return r
                              .map(function (v) {
                                return (
                                  '"' + String(v).replace(/"/g, '""') + '"'
                                );
                              })
                              .join(",");
                          })
                          .join("\r\n"),
                    ],
                    { type: "text/csv" },
                  ),
                );
                a.download = "Booking-Schedule.csv";
                a.click();
              }
              $("bs").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                if (t.dataset.v) {
                  view = t.dataset.v;
                  draw();
                }
                if (t.dataset.e)
                  open(
                    S.filter(function (s) {
                      return s[0] === t.dataset.e;
                    })[0],
                  );
                if (t.dataset.s) {
                  var i = t.parentNode.querySelector("input");
                  i.value = add(i.value, +t.dataset.s);
                }
              });
              $("bs").addEventListener("input", function (e) {
                if (e.target.closest(".tools")) draw();
                if (e.target.classList.contains("qin")) total();
                if (e.target.id === "nB") {
                  var i = B.map(function (b) {
                    return b[0];
                  }).indexOf(e.target.value.trim());
                  if (i !== cur) pick(i);
                }
              });
              $("fU").onchange = $("fF").onchange = $("fT").onchange = draw;
              $("bReset").onclick = function () {
                ["fU", "fF", "fT", "fQ"].forEach(function (i) {
                  $(i).value = "";
                });
                view = "all";
                draw();
              };
              $("bNew").onclick = function () {
                open(null);
              };
              $("bBack").onclick = $("bCancel").onclick = function () {
                show(false);
              };
              $("bFill").onclick = function () {
                inputs().forEach(function (e) {
                  e.value = +e.closest("tr").dataset.max || "";
                });
                total();
              };
              $("bSave").onclick = save;
              $("bCsv").onclick = csv;
              addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = csv;
              });
              draw();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
