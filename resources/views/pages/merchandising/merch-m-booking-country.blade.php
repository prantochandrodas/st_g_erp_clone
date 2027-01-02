@extends('layouts.app')

@section('title', 'merch-m-booking-country · ST G-ERP')
@section('heading', 'merch-m-booking-country — Floors')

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
            #bs button.pri {
              background: #111827;
              border-color: #111827;
            }
            #bs .gap {
              flex: 1;
            }
            #bs .tools .unit {
              flex-basis: 130px;
            }
            #bs .five {
              grid-template-columns: repeat(5, 1fr);
            }
            #bs em {
              color: #dc2626;
              font-style: normal;
            }
            #bs .acts {
              display: flex;
              justify-content: flex-end;
              gap: 10px;
              margin-bottom: 12px;
            }
            #bs .muted {
              color: var(--mut);
              margin-top: 6px;
            }
            #bs .err {
              margin-bottom: 10px;
            }
            #bs small {
              display: block;
              color: var(--ok);
              white-space: nowrap;
            }
            #bs small.bad {
              color: var(--bad);
            }
            #bs #lines td {
              padding: 9px 6px;
            }
            #bs #lines select {
              min-width: 130px;
            }
            #bs #lines .qin {
              width: 90px;
            }
            @container (max-width:1100px) {
              #bs .five {
                grid-template-columns: repeat(3, 1fr);
              }
            }
            @container (max-width:900px) {
              #bs #lines .qin {
                width: 100%;
              }
              #bs .gap {
                display: none;
              }
            }
            @container (max-width:640px) {
              #bs .five {
                grid-template-columns: 1fr;
              }
              #bs .wide {
                grid-column: auto;
              }
              #bs .acts button {
                flex: 1;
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
              <div class="panel">
                <div class="tools">
                  <label class="unit"
                    >Unit<select id="fU">
                      <option value="">All units</option>
                      <option>FKCL</option>
                      <option>VAL</option>
                    </select></label
                  >
                  <label>Delivery from<input type="date" id="fF" /></label>
                  <label>Delivery to<input type="date" id="fT" /></label>
                  <label class="grow"
                    >Search<input type="search" id="fQ" placeholder="Search"
                  /></label>
                  <button type="button" class="pri" id="bShow">Show</button>
                  <span class="gap"></span>
                  <button type="button" class="pri" id="bCsv">Excel</button>
                  <button type="button" class="pri" id="bNew">
                    + New Country-wise Booking
                  </button>
                </div>
                <div class="scroll">
                  <table>
                    <thead>
                      <tr>
                        <th>Unit</th>
                        <th>Entry No</th>
                        <th>Booking No</th>
                        <th>Supplier</th>
                        <th>Book Date</th>
                        <th>Delivery Date</th>
                        <th>Countries</th>
                        <th class="n">Qty</th>
                        <th>Made By</th>
                      </tr>
                    </thead>
                    <tbody id="rows"></tbody>
                  </table>
                </div>
                <div id="count" class="muted"></div>
              </div>
            </section>
            <section id="vForm" hidden>
              <div class="acts">
                <button type="button" class="pri" id="bBack">Register</button
                ><button type="button" class="pri" id="bSave">Save</button>
              </div>
              <div class="err" id="err" role="alert"></div>
              <div class="panel">
                <div class="grid five">
                  <label
                    >Booking No <em>*</em
                    ><input
                      id="nB"
                      list="nL"
                      placeholder="Type to search"
                      autocomplete="off" /><datalist id="nL"></datalist
                  ></label>
                  <label>Company <em>*</em><input id="nC" disabled /></label>
                  <label>Supplier<input id="nU" disabled /></label>
                  <label
                    >Book Date<span class="step"
                      ><button type="button" disabled>‹</button
                      ><input type="date" id="nK" disabled /><button
                        type="button"
                        disabled
                      >
                        ›
                      </button></span
                    ></label
                  >
                  <label
                    >Delivery Date <em>*</em
                    ><span class="step"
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
                  <label class="wide"
                    >Remarks<textarea id="nR"></textarea>
                  </label>
                </div>
              </div>
              <div class="panel">
                <div class="head">
                  <h3>Country quantity</h3>
                  <span class="muted" id="sum"></span>
                </div>
                <div class="scroll">
                  <table>
                    <thead>
                      <tr>
                        <th>SL</th>
                        <th>Job No</th>
                        <th>PO / Lot</th>
                        <th>Item</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Unit</th>
                        <th class="n">Book Qty</th>
                        <th>Country</th>
                        <th class="n">Qty</th>
                        <th>Note</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="lines"></tbody>
                  </table>
                </div>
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
              /* static data: booking no, unit, supplier, book date, delivery date, lines [job,po,item,color,size,unit,qty] */
              var B = [
                [
                  "25257015/11",
                  "FKCL",
                  "INDEX ACCESSORIES LTD.",
                  "2026-12-13",
                  "2027-01-05",
                  [
                    [
                      "25257015",
                      "PO-4411",
                      "PRICE TAG",
                      "99X",
                      "L",
                      "PCS",
                      8472,
                    ],
                    [
                      "25257015",
                      "PO-4411",
                      "PRICE TAG",
                      "99X",
                      "M",
                      "PCS",
                      9708,
                    ],
                    [
                      "25257015",
                      "PO-4412",
                      "PRICE TAG",
                      "99X",
                      "S",
                      "PCS",
                      6444,
                    ],
                  ],
                ],
                [
                  "26500007/3",
                  "FKCL",
                  "FAST VALUE GLOBAL BD LTD",
                  "2026-12-12",
                  "2027-01-02",
                  [
                    [
                      "26500007",
                      "PO-7301",
                      "MAIN LABEL",
                      "Navy",
                      "",
                      "PCS",
                      12400,
                    ],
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
                      "LOT-02",
                      "SINGLE JERSEY FABRIC",
                      "Black",
                      "",
                      "KG",
                      1610,
                    ],
                  ],
                ],
              ];
              var C = [
                "Poland",
                "Spain",
                "Germany",
                "Italy",
                "France",
                "United Kingdom",
                "Japan",
                "USA",
              ];
              /* entry no, booking index, delivery date, rows [line,country,qty,note], remarks */
              var S = [
                [
                  "CB-2026-001",
                  0,
                  "2027-01-05",
                  [
                    [0, "Poland", 5000, ""],
                    [0, "Spain", 3000, ""],
                    [1, "Germany", 6000, ""],
                  ],
                  "",
                ],
                ["CB-2026-002", 1, "2027-01-02", [[0, "Japan", 12400, ""]], ""],
                [
                  "CB-2026-003",
                  2,
                  "2026-12-31",
                  [
                    [0, "Italy", 900, ""],
                    [0, "France", 500, ""],
                  ],
                  "",
                ],
              ];
              var edit = null,
                cur = -1,
                R = [],
                list = [];
              function esc(v) {
                return String(v).replace(/[&<>"]/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function num(v) {
                return v.toLocaleString("en-US", { maximumFractionDigits: 2 });
              }
              function total(r) {
                return r.reduce(function (t, x) {
                  return t + (+x[2] || 0);
                }, 0);
              }
              function names(r) {
                return r
                  .map(function (x) {
                    return x[1];
                  })
                  .filter(function (v, i, a) {
                    return v && a.indexOf(v) === i;
                  });
              }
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
                $("err").textContent = "";
                list = S.filter(function (s) {
                  var b = B[s[1]];
                  return (
                    (!u || b[1] === u) &&
                    (!a || s[2] >= a) &&
                    (!z || s[2] <= z) &&
                    (!q ||
                      [s[0], b[0], b[2], names(s[3])]
                        .join(" ")
                        .toLowerCase()
                        .indexOf(q) > -1)
                  );
                });
                $("rows").innerHTML =
                  list
                    .map(function (s) {
                      var b = B[s[1]];
                      return (
                        "<tr>" +
                        td("Unit", b[1]) +
                        td(
                          "Entry No",
                          '<button type="button" class="link" data-e="' +
                            s[0] +
                            '">' +
                            s[0] +
                            "</button>",
                        ) +
                        td("Booking No", b[0]) +
                        td("Supplier", esc(b[2]), "full") +
                        td("Book Date", b[3]) +
                        td("Delivery Date", s[2]) +
                        td(
                          "Countries",
                          names(s[3])
                            .map(function (n) {
                              return '<span class="pill">' + n + "</span>";
                            })
                            .join(" "),
                          "full",
                        ) +
                        td("Qty", num(total(s[3])), "n") +
                        td("Made By", "System Administrator") +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="empty" colspan="9">Nothing to show.</td></tr>';
                $("count").textContent =
                  list.length + (list.length === 1 ? " row" : " rows");
              }
              function left(line) {
                var used = 0;
                S.forEach(function (s) {
                  if (s !== edit && s[1] === cur)
                    s[3].forEach(function (x) {
                      if (x[0] === line) used += x[2];
                    });
                });
                return Math.max(0, B[cur][5][line][6] - used);
              }
              function lines() {
                var b = B[cur];
                $("lines").innerHTML = b
                  ? R.map(function (x, i) {
                      var l = b[5][x[0]],
                        first =
                          R.map(function (y) {
                            return y[0];
                          }).indexOf(x[0]) === i;
                      return (
                        "<tr>" +
                        td("SL", i + 1) +
                        td("Job No", l[0]) +
                        td("PO / Lot", l[1]) +
                        td("Item", l[2]) +
                        td("Color", l[3] || "—") +
                        td("Size", l[4] || "—") +
                        td("Unit", l[5]) +
                        td(
                          "Book Qty",
                          num(l[6]) +
                            '<small data-left="' +
                            x[0] +
                            '"></small>',
                          "n",
                        ) +
                        td(
                          "Country",
                          '<select data-i="' +
                            i +
                            '" data-k="1" aria-label="Country"><option value="">Select</option>' +
                            C.map(function (c) {
                              return (
                                "<option" +
                                (c === x[1] ? " selected" : "") +
                                ">" +
                                c +
                                "</option>"
                              );
                            }).join("") +
                            "</select>",
                          "full",
                        ) +
                        td(
                          "Qty",
                          '<input class="qin" type="number" min="0" data-i="' +
                            i +
                            '" data-k="2" aria-label="Quantity" value="' +
                            (x[2] || "") +
                            '">',
                          "n",
                        ) +
                        td(
                          "Note",
                          '<input data-i="' +
                            i +
                            '" data-k="3" aria-label="Note" value="' +
                            esc(x[3]) +
                            '">',
                        ) +
                        td(
                          "",
                          first
                            ? '<button type="button" data-add="' +
                                x[0] +
                                '">+ Country</button>'
                            : '<button type="button" data-del="' +
                                i +
                                '">Remove</button>',
                          "full",
                        ) +
                        "</tr>"
                      );
                    }).join("")
                  : '<tr><td class="empty" colspan="12">Choose the booking; its items come here.</td></tr>';
                tally();
              }
              function tally() {
                [].forEach.call(
                  document.querySelectorAll("#lines [data-left]"),
                  function (e) {
                    var n = +e.dataset.left,
                      r =
                        left(n) -
                        total(
                          R.filter(function (x) {
                            return x[0] === n;
                          }),
                        );
                    e.textContent =
                      r < 0 ? num(-r) + " over" : num(r) + " left";
                    e.className = r < 0 ? "bad" : "";
                  },
                );
                $("sum").textContent =
                  cur < 0
                    ? ""
                    : names(R).length +
                      " countries, total quantity " +
                      num(total(R));
              }
              function pick(i) {
                cur = i;
                var b = B[i];
                $("nC").value = b ? "Shangu Apparels" : "";
                $("nU").value = b ? b[2] : "";
                $("nK").value = b ? b[3] : "";
                $("nD").value = b ? b[4] : "";
                R = b
                  ? b[5].map(function (l, n) {
                      return [n, "", 0, ""];
                    })
                  : [];
                lines();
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
                $("nL").innerHTML = B.map(function (b) {
                  return (
                    '<option value="' + b[0] + '">' + esc(b[2]) + "</option>"
                  );
                }).join("");
                $("nB").value = s ? B[s[1]][0] : "";
                $("nB").disabled = !!s;
                pick(s ? s[1] : -1);
                if (s) {
                  $("nD").value = s[2];
                  R = s[3].map(function (x) {
                    return x.slice();
                  });
                  B[cur][5].forEach(function (l, n) {
                    if (
                      !R.some(function (x) {
                        return x[0] === n;
                      })
                    )
                      R.push([n, "", 0, ""]);
                  });
                  R.sort(function (a, b) {
                    return a[0] - b[0];
                  });
                  lines();
                }
                $("nR").value = s ? s[4] : "";
                show(true);
              }
              function save() {
                var m = "",
                  used = R.filter(function (x) {
                    return x[1] || x[2];
                  });
                if (cur < 0) m = "Choose a booking from the list.";
                else if (!$("nD").value) m = "Enter the delivery date.";
                else if (!used.length)
                  m = "Enter a country and quantity for at least one item.";
                else if (
                  used.some(function (x) {
                    return !x[1] || !(x[2] > 0);
                  })
                )
                  m = "Each entry needs both a country and a quantity above 0.";
                else if (document.querySelector("#lines .bad"))
                  m =
                    "Country quantity is more than the remaining book quantity.";
                $("err").textContent = m;
                if (m) return;
                var row = [
                  edit
                    ? edit[0]
                    : "CB-2026-" + ("00" + (S.length + 1)).slice(-3),
                  cur,
                  $("nD").value,
                  used,
                  $("nR").value.trim(),
                ];
                if (edit) S[S.indexOf(edit)] = row;
                else S.unshift(row);
                show(false);
                $("bsToast").textContent = "Entry " + row[0] + " saved";
                setTimeout(function () {
                  $("bsToast").textContent = "";
                }, 2500);
              }
              function csv() {
                var out = [
                  [
                    "Unit",
                    "Entry No",
                    "Booking No",
                    "Supplier",
                    "Book Date",
                    "Delivery Date",
                    "Countries",
                    "Qty",
                    "Made By",
                  ],
                ].concat(
                  list.map(function (s) {
                    var b = B[s[1]];
                    return [
                      b[1],
                      s[0],
                      b[0],
                      b[2],
                      b[3],
                      s[2],
                      names(s[3]).join(", "),
                      total(s[3]),
                      "System Administrator",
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
                a.download = "Country-wise-Booking.csv";
                a.click();
              }
              $("bs").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.e)
                  open(
                    S.filter(function (s) {
                      return s[0] === d.e;
                    })[0],
                  );
                if (d.add) {
                  var n = +d.add,
                    at = R.map(function (x) {
                      return x[0];
                    }).lastIndexOf(n);
                  R.splice(at + 1, 0, [n, "", 0, ""]);
                  lines();
                }
                if (d.del) {
                  R.splice(+d.del, 1);
                  lines();
                }
                if (d.s) {
                  var v = $("nD").value,
                    x = v ? new Date(v + "T00:00:00Z") : new Date();
                  x.setUTCDate(x.getUTCDate() + +d.s);
                  $("nD").value = x.toISOString().slice(0, 10);
                }
              });
              $("bs").addEventListener("input", function (e) {
                var t = e.target,
                  d = t.dataset;
                if (d.k) {
                  R[d.i][d.k] = d.k === "2" ? +t.value : t.value;
                  tally();
                }
                if (t.id === "fQ") draw();
                if (t.id === "nB") {
                  var i = B.map(function (b) {
                    return b[0];
                  }).indexOf(t.value.trim());
                  if (i !== cur) pick(i);
                }
              });
              $("fU").onchange =
                $("fF").onchange =
                $("fT").onchange =
                $("bShow").onclick =
                  draw;
              $("bNew").onclick = function () {
                open(null);
              };
              $("bBack").onclick = function () {
                show(false);
              };
              $("bSave").onclick = save;
              $("bCsv").onclick = csv;
              draw();
            })();
          </script>
        </main>

@endsection

@push('scripts')

@endpush
