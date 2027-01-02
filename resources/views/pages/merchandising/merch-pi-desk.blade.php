@extends('layouts.app')

@section('title', 'merch-pi-desk · ST G-ERP')
@section('heading', 'merch-pi-desk — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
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
            #bs .top {
              display: flex;
              flex-wrap: wrap;
              gap: 12px;
              align-items: center;
              margin-bottom: 12px;
            }
            #bs .reg {
              margin-left: auto;
            }
            #bs button.pri,
            #bs .seg button[aria-pressed="true"] {
              background: #111827;
              border-color: #111827;
              color: #fff;
            }
            #bs .seg {
              display: flex;
              gap: 6px;
            }
            #bs .muted {
              color: var(--mut);
            }
            #bs .find {
              display: block;
              max-width: 320px;
              margin: 0 0 12px auto;
            }
            #bs .desk {
              display: grid;
              grid-template-columns: 300px 1fr;
              gap: 14px;
              align-items: start;
            }
            #bs .sup {
              display: block;
              width: 100%;
              height: auto;
              text-align: left;
              white-space: normal;
              padding: 12px;
              margin-top: 10px;
              line-height: 1.5;
            }
            #bs .sup[aria-pressed="true"] {
              border-color: var(--ac);
              background: #eef2ff;
              box-shadow: inset 3px 0 var(--ac);
            }
            #bs .sup span {
              display: block;
              color: var(--mut);
              font-weight: 400;
            }
            #bs input[type="checkbox"] {
              width: 18px;
              height: 18px;
              padding: 0;
            }
            #bs input[type="file"] {
              padding: 8px;
            }
            #bs .form {
              grid-template-columns: repeat(3, 1fr);
              margin-top: 12px;
            }
            #bs .back {
              display: none;
            }
            @container (max-width:900px) {
              #bs .form {
                grid-template-columns: repeat(2, 1fr);
              }
            }
            @media (max-width: 991px) {
              #bs .desk {
                grid-template-columns: 1fr;
              }
              #bs .back {
                display: block;
              }
            }
            @container (max-width:520px) {
              #bs .form {
                grid-template-columns: 1fr;
              }
              #bs .find {
                max-width: none;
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
              <div>Prepared by</div>
              <div>Head of Merchandising</div>
              <div>Audit</div>
              <div>Management</div>
            </div></template
          >
          <div id="bs">
            <div class="top">
              <div class="seg" id="units"></div>
              <span class="muted" id="count"></span>
              <button type="button" class="pri reg" id="bReg">
                PI Register
              </button>
            </div>
            <section id="vDesk">
              <input
                type="search"
                id="q"
                class="find"
                placeholder="Search supplier or booking no"
                aria-label="Search supplier or booking no"
              />
              <div class="desk">
                <aside class="panel">
                  <div class="head">
                    <h3>Suppliers</h3>
                    <span class="muted">oldest booking first</span>
                  </div>
                  <div id="sups"></div>
                </aside>
                <div id="work"></div>
              </div>
            </section>
            <div id="bsToast" role="status"></div>
          </div>
          <script>
            (function () {
              var $ = function (i) {
                return document.getElementById(i);
              };
              /* static data: unit, supplier, booking no, book date, buyer, items, amount USD */
              var B = [
                [
                  "FKCL",
                  "INDEX ACCESSORIES LTD.",
                  "25257015/11",
                  "2026-12-13",
                  "LPP SA",
                  4,
                  672,
                ],
                [
                  "FKCL",
                  "MOTHER DESIGN STITCH",
                  "25257015/10",
                  "2026-12-13",
                  "LPP SA",
                  6,
                  12669.2,
                ],
                [
                  "FKCL",
                  "FAST VALUE GLOBAL BD LTD",
                  "26500007/3",
                  "2026-12-12",
                  "MARUBENI",
                  2,
                  124.43,
                ],
                [
                  "FKCL",
                  "FAST VALUE GLOBAL BD LTD",
                  "26500008/4",
                  "2026-12-08",
                  "MARUBENI",
                  1,
                  28.22,
                ],
                [
                  "FKCL",
                  "SEVEN SKY ACCESSORIS LTD.",
                  "26168012/6",
                  "2026-12-08",
                  "PEPCO",
                  2,
                  125.01,
                ],
                [
                  "FKCL",
                  "SEVEN SKY ACCESSORIS LTD.",
                  "26168006/7",
                  "2026-12-08",
                  "PEPCO",
                  3,
                  85.8,
                ],
                [
                  "VAL",
                  "SILVER COMPOSITE TEXTILE MILLS LTD.",
                  "26531001/2",
                  "2026-12-08",
                  "SILBON",
                  1,
                  1610,
                ],
                [
                  "VAL",
                  "SILVER COMPOSITE TEXTILE MILLS LTD.",
                  "26531001/3",
                  "2026-12-08",
                  "SILBON",
                  2,
                  4125,
                ],
                [
                  "VAL",
                  "TRIM CARTA",
                  "2628019/8",
                  "2026-12-07",
                  "EUROFILE",
                  1,
                  8.6,
                ],
              ];
              var unit = location.hash === "#VAL" ? "VAL" : "FKCL",
                sup = "",
                tick = {},
                PI = [];
              try {
                PI = JSON.parse(sessionStorage.getItem("st-pi")) || [];
              } catch (e) {}
              function esc(v) {
                return String(v).replace(/[&<>"]/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function money(v) {
                return v.toLocaleString("en-US", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
              }
              function today() {
                var d = new Date();
                d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                return d.toISOString().slice(0, 10);
              }
              function open() {
                var done = [].concat.apply(
                  [],
                  PI.map(function (p) {
                    return p.status === "Rejected" ? [] : p.books;
                  }),
                );
                return B.filter(function (b) {
                  return b[0] === unit && done.indexOf(b[2]) < 0;
                });
              }
              function ticked() {
                return open().filter(function (b) {
                  return b[1] === sup && tick[b[2]];
                });
              }
              function total() {
                return ticked().reduce(function (t, b) {
                  return t + b[6];
                }, 0);
              }
              function toast(m) {
                $("bsToast").textContent = m;
                setTimeout(function () {
                  $("bsToast").textContent = "";
                }, 2500);
              }
              function list() {
                var all = open(),
                  q = $("q").value.trim().toLowerCase(),
                  g = {};
                $("units").innerHTML = ["VAL", "FKCL"]
                  .map(function (u) {
                    return (
                      '<button type="button" data-u="' +
                      u +
                      '" aria-pressed="' +
                      (u === unit) +
                      '">' +
                      u +
                      "</button>"
                    );
                  })
                  .join("");
                all.forEach(function (b) {
                  (g[b[1]] = g[b[1]] || []).push(b);
                });
                $("count").textContent =
                  all.length +
                  " bookings with " +
                  Object.keys(g).length +
                  " suppliers";
                var names = Object.keys(g).filter(function (n) {
                  return (
                    (
                      n +
                      " " +
                      g[n]
                        .map(function (b) {
                          return b[2];
                        })
                        .join(" ")
                    )
                      .toLowerCase()
                      .indexOf(q) > -1
                  );
                });
                function old(n) {
                  return g[n]
                    .map(function (b) {
                      return b[3];
                    })
                    .sort()[0];
                }
                names.sort(function (a, b) {
                  return old(a).localeCompare(old(b));
                });
                $("sups").innerHTML =
                  names
                    .map(function (n) {
                      return (
                        '<button type="button" class="sup" data-n="' +
                        esc(n) +
                        '" aria-pressed="' +
                        (n === sup) +
                        '"><b>' +
                        esc(n) +
                        "</b><span>" +
                        g[n].length +
                        " bookings, oldest " +
                        old(n) +
                        "</span><span>USD " +
                        money(
                          g[n].reduce(function (t, b) {
                            return t + b[6];
                          }, 0),
                        ) +
                        "</span></button>"
                      );
                    })
                    .join("") ||
                  '<p class="empty">' +
                    (q
                      ? "No supplier matches your search."
                      : "No confirmed booking of " +
                        unit +
                        " is waiting for a PI.") +
                    "</p>";
              }
              function work() {
                if (!sup) {
                  $("work").innerHTML =
                    '<div class="panel empty">Choose a supplier.</div>';
                  return;
                }
                $("work").innerHTML =
                  '<div class="panel"><div class="head"><h3>' +
                  esc(sup) +
                  '</h3><button type="button" class="back" data-back>Change supplier</button></div>' +
                  '<div class="scroll"><table><thead><tr><th><input type="checkbox" id="all" aria-label="Select all"></th><th>Booking No</th><th>Book Date</th><th>Buyer</th><th class="n">Items</th><th class="n">Amount (USD)</th></tr></thead><tbody>' +
                  open()
                    .filter(function (b) {
                      return b[1] === sup;
                    })
                    .map(function (b) {
                      return (
                        '<tr><td data-l="Select"><input type="checkbox" data-b="' +
                        b[2] +
                        '" aria-label="Select booking ' +
                        b[2] +
                        '"></td><td data-l="Booking No"><b>' +
                        b[2] +
                        '</b></td><td data-l="Book Date">' +
                        b[3] +
                        '</td><td data-l="Buyer">' +
                        b[4] +
                        '</td><td data-l="Items" class="n">' +
                        b[5] +
                        '</td><td data-l="Amount (USD)" class="n">' +
                        money(b[6]) +
                        "</td></tr>"
                      );
                    })
                    .join("") +
                  "</tbody></table></div></div>" +
                  '<div class="panel"><h3>Supplier’s PI</h3><div class="grid form">' +
                  '<label>PI No *<input id="pNo"></label><label>PI Date *<input type="date" id="pDate" value="' +
                  today() +
                  '"></label><label>PI Value (USD) *<input type="number" min="0" step="0.01" id="pVal"></label>' +
                  '<label>Payment Mode<select id="pMode"><option>LC at 90 Days</option><option>LC at 120 Days</option><option>TT</option><option>FOC</option></select></label><label>Attachment<input type="file" id="pFile"></label><label>Reason for difference<input id="pWhy" placeholder="Needed if value differs"></label></div></div>' +
                  '<div class="panel dock"><div class="sum" id="sum"></div><button type="button" data-save="Draft">Save draft</button><button type="button" class="pri" data-save="Submitted">Submit PI</button><div class="err" id="err" role="alert"></div></div>';
                summary();
              }
              function summary() {
                var v = +$("pVal").value,
                  d = v ? v - total() : 0;
                $("sum").innerHTML =
                  "<b>" +
                  ticked().length +
                  "</b> bookings, USD <b>" +
                  money(total()) +
                  "</b>" +
                  (Math.abs(d) > 0.004
                    ? ' <span class="pill late">Difference ' +
                      money(d) +
                      "</span>"
                    : "");
              }
              function save(status) {
                var no = $("pNo").value.trim(),
                  v = +$("pVal").value,
                  m = "";
                if (!ticked().length) m = "Tick at least one booking.";
                else if (!no || !$("pDate").value)
                  m = "Enter the PI number and date.";
                else if (
                  PI.some(function (p) {
                    return (
                      p.status !== "Rejected" &&
                      p.no.toLowerCase() === no.toLowerCase() &&
                      p.sup === sup
                    );
                  })
                )
                  m = "This supplier already has a PI with that number.";
                else if (!(v > 0)) m = "Enter a PI value above 0.";
                else if (
                  Math.abs(v - total()) > 0.004 &&
                  !$("pWhy").value.trim()
                )
                  m =
                    "Give a reason for the difference from the booking total.";
                $("err").textContent = m;
                if (m) return;
                PI.unshift({
                  no: no,
                  date: $("pDate").value,
                  unit: unit,
                  sup: sup,
                  books: ticked().map(function (b) {
                    return b[2];
                  }),
                  val: v,
                  book: total(),
                  why: $("pWhy").value.trim(),
                  status: status,
                });
                try {
                  sessionStorage.setItem("st-pi", JSON.stringify(PI));
                } catch (e) {}
                sup = "";
                tick = {};
                list();
                work();
                toast(
                  "PI " +
                    no +
                    (status === "Draft" ? " saved as draft" : " submitted"),
                );
              }
              function csv() {
                var rows = [
                  [
                    "Unit",
                    "Supplier",
                    "Booking No",
                    "Book Date",
                    "Buyer",
                    "Items",
                    "Amount (USD)",
                  ],
                ].concat(open());
                var a = document.createElement("a");
                a.href = URL.createObjectURL(
                  new Blob(
                    [
                      "\ufeff" +
                        rows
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
                a.download = "PI-Desk.csv";
                a.click();
              }
              $("bs").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.u) {
                  unit = d.u;
                  sup = "";
                  tick = {};
                  list();
                  work();
                }
                if (d.n) {
                  sup = d.n;
                  tick = {};
                  list();
                  work();
                  if (innerWidth < 992) $("work").scrollIntoView();
                }
                if (t.hasAttribute("data-back")) {
                  sup = "";
                  list();
                  work();
                  $("vDesk").scrollIntoView();
                }
                if (d.save) save(d.save);
                if (t.id === "bReg") location.href = "mbudget-pi-list.html";
              });
              $("bs").addEventListener("input", function (e) {
                var t = e.target;
                if (t.id === "q") list();
                if (t.dataset.b) {
                  tick[t.dataset.b] = t.checked;
                  summary();
                }
                if (t.id === "all") {
                  [].forEach.call(
                    document.querySelectorAll("#work [data-b]"),
                    function (c) {
                      c.checked = tick[c.dataset.b] = t.checked;
                    },
                  );
                  summary();
                }
                if (t.id === "pVal") summary();
              });
              addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = csv;
              });
              list();
              work();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
