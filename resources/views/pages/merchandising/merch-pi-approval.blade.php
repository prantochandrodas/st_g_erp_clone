@extends('layouts.app')

@section('title', 'merch-pi-approval · ST G-ERP')
@section('heading', 'merch-pi-approval — Floors')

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
            #bs .tools > select {
              width: auto;
              flex: 0 1 190px;
            }
            #bs .tools > input {
              width: auto;
              flex: 0 1 180px;
            }
            #bs .note {
              margin-left: auto;
              color: var(--mut);
            }
            #bs b.bad {
              color: var(--bad);
            }
            #bs dialog {
              width: min(480px, calc(100% - 24px));
              max-height: 90vh;
              border: 0;
              border-radius: 16px;
              padding: 20px;
              color: var(--ink);
            }
            #bs dialog::backdrop {
              background: #0f172a99;
            }
            #bs .flow {
              padding-left: 20px;
              line-height: 2;
              color: var(--mut);
            }
            #bs .flow .done {
              color: var(--ok);
              font-weight: 700;
            }
            #bs .flow .now {
              color: var(--ink);
              font-weight: 700;
            }
            #bs .dact {
              display: flex;
              flex-wrap: wrap;
              justify-content: flex-end;
              gap: 8px;
              margin-top: 12px;
            }
            #bs #bNo {
              color: var(--bad);
              border-color: var(--bad);
            }
            @container (max-width:640px) {
              #bs .tools > select,
              #bs .tools > input {
                flex: 1 1 calc(50% - 10px);
              }
              #bs .tools > button {
                flex: 1 1 100%;
              }
              #bs .note {
                margin: 0;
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
            <div class="panel">
              <div class="tools">
                <select id="fU" aria-label="Company">
                  <option value="">All companies</option>
                  <option>FKCL</option>
                  <option>VAL</option>
                </select>
                <select id="fS" aria-label="Step">
                  <option value="wait">Waiting for me</option>
                  <option value="Approved">Approved</option>
                  <option value="Rejected">Rejected</option>
                  <option value="">All</option>
                </select>
                <input id="fP" placeholder="Supplier" aria-label="Supplier" />
                <input id="fJ" placeholder="Job No" aria-label="Job No" />
                <button type="button" class="pri" id="bShow">Show</button>
                <span class="note"
                  >New orders only. Old PIs stay as they are.</span
                >
              </div>
              <div class="scroll">
                <table>
                  <thead>
                    <tr>
                      <th>PI No</th>
                      <th>Supplier</th>
                      <th>Job No</th>
                      <th>Merchant</th>
                      <th class="n">Booking $</th>
                      <th class="n">PI $</th>
                      <th class="n">Diff</th>
                      <th>Step</th>
                    </tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="muted" id="count"></div>
            </div>
            <dialog id="dlg" aria-labelledby="dTitle">
              <h3 id="dTitle"></h3>
              <div id="dBody"></div>
              <label
                >Remarks (required to reject)<textarea id="why"></textarea>
              </label>
              <div class="err" id="err" role="alert"></div>
              <div class="dact">
                <button type="button" id="bClose">Close</button
                ><button type="button" id="bNo">Reject</button
                ><button type="button" class="pri" id="bYes">Approve</button>
              </div>
            </dialog>
            <div id="bsToast" role="status"></div>
          </div>
          <script>
            (function () {
              var $ = function (i) {
                return document.getElementById(i);
              };
              var STEPS = ["Head of Merchandising", "Audit", "Management"];
              /* static data */
              var D = [
                {
                  no: "ELITE/FARSEEING/2026/02",
                  unit: "FKCL",
                  sup: "ELITE TRIMS & PACKAGING",
                  job: "26500002",
                  by: "wahid",
                  book: 6609.47,
                  val: 6609.47,
                  step: 0,
                },
                {
                  no: "LULB-3-26-0688",
                  unit: "FKCL",
                  sup: "FAST VALUE GLOBAL BD LTD",
                  job: "26500008",
                  by: "wahid",
                  book: 283.37,
                  val: 291.5,
                  step: 1,
                  why: "Price revised by supplier",
                },
                {
                  no: "MDS/200/2026",
                  unit: "FKCL",
                  sup: "MOTHER DESIGN STITCH",
                  job: "25257015",
                  by: "RASHED",
                  book: 12669.2,
                  val: 12669.2,
                  step: 2,
                },
              ];
              var saved = {},
                made = [];
              try {
                saved = JSON.parse(sessionStorage.getItem("st-appr")) || {};
                made = JSON.parse(sessionStorage.getItem("st-pi")) || [];
              } catch (e) {}
              /* PIs submitted on the PI Desk join the queue */
              made.forEach(function (p) {
                if (p.status !== "Draft")
                  D.unshift({
                    no: p.no,
                    unit: p.unit,
                    sup: p.sup,
                    job: p.books
                      .map(function (b) {
                        return b.split("/")[0];
                      })
                      .filter(function (v, i, a) {
                        return a.indexOf(v) === i;
                      })
                      .join(", "),
                    by: "System Administrator",
                    book: p.book == null ? p.val : p.book,
                    val: p.val,
                    step: 0,
                    pi: p,
                  });
              });
              D.forEach(function (r) {
                var k = r.sup + "|" + r.no,
                  s = saved[k];
                r.k = k;
                r.state = s ? s.state : "wait";
                if (s) {
                  r.step = s.step;
                  r.note = s.note;
                }
              });
              var list = [],
                cur = null;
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
              function diff(r) {
                var d = r.val - r.book;
                return Math.abs(d) < 0.005 ? 0 : d;
              }
              function stepName(r) {
                return r.state === "wait" ? STEPS[r.step] : r.state;
              }
              function pill(r) {
                return (
                  '<span class="pill' +
                  (r.state === "wait"
                    ? " soon"
                    : r.state === "Rejected"
                      ? " late"
                      : "") +
                  '">' +
                  stepName(r) +
                  "</span>"
                );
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
                var u = $("fU").value,
                  s = $("fS").value,
                  p = $("fP").value.trim().toLowerCase(),
                  j = $("fJ").value.trim().toLowerCase();
                list = D.filter(function (r) {
                  return (
                    (!u || r.unit === u) &&
                    (!s || r.state === s) &&
                    r.sup.toLowerCase().indexOf(p) > -1 &&
                    r.job.toLowerCase().indexOf(j) > -1
                  );
                });
                $("rows").innerHTML =
                  list
                    .map(function (r) {
                      var d = diff(r);
                      return (
                        "<tr>" +
                        td(
                          "PI No",
                          '<button type="button" class="link" data-k="' +
                            esc(r.k) +
                            '">' +
                            esc(r.no) +
                            "</button>",
                          "full",
                        ) +
                        td("Supplier", esc(r.sup), "full") +
                        td("Job No", r.job) +
                        td("Merchant", r.by) +
                        td("Booking $", money(r.book), "n") +
                        td("PI $", money(r.val), "n") +
                        td(
                          "Diff",
                          d ? '<b class="bad">' + money(d) + "</b>" : "0.00",
                          "n",
                        ) +
                        td("Step", pill(r)) +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="empty" colspan="8">' +
                    (s === "wait" && !u && !p && !j
                      ? "No PI waits for you."
                      : "No PI matches these filters.") +
                    "</td></tr>";
                $("count").textContent = list.length
                  ? list.length +
                    (list.length === 1 ? " PI" : " PIs") +
                    ", PI value $ " +
                    money(
                      list.reduce(function (t, r) {
                        return t + r.val;
                      }, 0),
                    )
                  : "";
              }
              function open(r) {
                cur = r;
                $("dTitle").textContent = r.no;
                $("why").value = r.note || "";
                $("err").textContent = "";
                var why = r.why || (r.pi && r.pi.why);
                $("dBody").innerHTML =
                  "<p>" +
                  esc(r.sup) +
                  ", " +
                  r.unit +
                  ", Job " +
                  r.job +
                  "</p><p>Booking $ " +
                  money(r.book) +
                  ", PI $ " +
                  money(r.val) +
                  ", difference $ " +
                  money(diff(r)) +
                  "</p>" +
                  (why ? "<p>Reason: " + esc(why) + "</p>" : "") +
                  '<ol class="flow">' +
                  STEPS.map(function (n, i) {
                    return (
                      '<li class="' +
                      (r.state === "Approved" || i < r.step
                        ? "done"
                        : i === r.step
                          ? "now"
                          : "") +
                      '">' +
                      n +
                      "</li>"
                    );
                  }).join("") +
                  "</ol>";
                $("bYes").hidden = $("bNo").hidden = r.state !== "wait";
                $("why").disabled = r.state !== "wait";
                $("dlg").showModal();
              }
              function act(ok) {
                var note = $("why").value.trim();
                if (!ok && !note) {
                  $("err").textContent = "Write why you are rejecting this PI.";
                  $("why").focus();
                  return;
                }
                var msg;
                if (!ok) {
                  cur.state = "Rejected";
                  msg = "rejected";
                } else if (cur.step < STEPS.length - 1) {
                  cur.step++;
                  msg = "sent to " + STEPS[cur.step];
                } else {
                  cur.state = "Approved";
                  msg = "approved";
                }
                cur.note = note;
                saved[cur.k] = { state: cur.state, step: cur.step, note: note };
                if (cur.pi && cur.state !== "wait") cur.pi.status = cur.state;
                try {
                  sessionStorage.setItem("st-appr", JSON.stringify(saved));
                  sessionStorage.setItem("st-pi", JSON.stringify(made));
                } catch (e) {}
                $("dlg").close();
                draw();
                $("bsToast").textContent = "PI " + cur.no + " " + msg;
                setTimeout(function () {
                  $("bsToast").textContent = "";
                }, 2500);
              }
              function csv() {
                var a = document.createElement("a");
                a.href = URL.createObjectURL(
                  new Blob(
                    [
                      "\ufeff" +
                        [
                          [
                            "PI No",
                            "Supplier",
                            "Job No",
                            "Merchant",
                            "Booking $",
                            "PI $",
                            "Diff",
                            "Step",
                          ],
                        ]
                          .concat(
                            list.map(function (r) {
                              return [
                                r.no,
                                r.sup,
                                r.job,
                                r.by,
                                r.book,
                                r.val,
                                diff(r).toFixed(2),
                                stepName(r),
                              ];
                            }),
                          )
                          .map(function (x) {
                            return x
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
                a.download = "PI-Approval.csv";
                a.click();
              }
              $("rows").onclick = function (e) {
                var t = e.target.closest("[data-k]");
                if (t)
                  open(
                    D.filter(function (r) {
                      return r.k === t.dataset.k;
                    })[0],
                  );
              };
              $("fU").onchange =
                $("fS").onchange =
                $("fP").oninput =
                $("fJ").oninput =
                $("bShow").onclick =
                  draw;
              $("bYes").onclick = function () {
                act(true);
              };
              $("bNo").onclick = function () {
                act(false);
              };
              $("bClose").onclick = function () {
                $("dlg").close();
              };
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
