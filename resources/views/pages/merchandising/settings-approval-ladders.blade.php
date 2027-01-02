@extends('layouts.app')

@section('title', 'Settings — Approval Ladders · ST G-ERP')
@section('heading', 'Settings — Approval Ladders')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <style>
            #ld {
              --ink: #111c33;
              --mut: #64748b;
              --ln: #e5e9f1;
              --soft: #f6f8fc;
              --ac: #4f46e5;
              --acs: #eef2ff;
              --btn: #111827;
              container: ld/inline-size;
              color: var(--ink);
              font-size: 13px;
              line-height: 1.4;
            }
            #ld *,
            #ld *::before,
            #ld *::after {
              box-sizing: border-box;
              min-width: 0;
            }
            #ld [hidden] {
              display: none !important;
            }
            #ld .ld-card {
              background: #fff;
              border: 1px solid var(--ln);
              border-radius: 16px;
              box-shadow:
                0 1px 2px rgba(17, 28, 51, 0.04),
                0 10px 30px -22px rgba(17, 28, 51, 0.35);
              padding: 14px;
              margin: 0 0 14px;
            }
            #ld button {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 7px;
              width: auto;
              height: 40px;
              margin: 0;
              padding: 0 16px;
              border: 1px solid var(--ln);
              border-radius: 10px;
              background: #fff;
              color: var(--ink);
              font: 600 13px/1 inherit;
              font-family: inherit;
              white-space: nowrap;
              cursor: pointer;
              box-shadow: none;
              transition:
                background-color 0.15s,
                border-color 0.15s;
            }
            #ld button:hover:not(:disabled) {
              border-color: #c3cbe0;
              background: var(--soft);
            }
            #ld button.ld-pri {
              background: var(--btn);
              border-color: var(--btn);
              color: #fff;
            }
            #ld button.ld-pri:hover:not(:disabled) {
              background: #27324a;
              border-color: #27324a;
            }
            #ld button:disabled {
              opacity: 0.45;
              cursor: not-allowed;
            }
            #ld input,
            #ld select,
            #ld textarea {
              width: 100%;
              height: 40px;
              margin: 0;
              padding: 0 12px;
              border: 1px solid var(--ln);
              border-radius: 10px;
              background-color: #fff;
              color: var(--ink);
              font-size: 13px;
              font-family: inherit;
              box-shadow: none;
            }
            #ld textarea {
              height: 64px;
              padding: 10px 12px;
              resize: vertical;
            }
            #ld input:hover:not(:disabled),
            #ld select:hover:not(:disabled),
            #ld textarea:hover {
              border-color: #c3cbe0;
            }
            #ld :disabled:is(input, select) {
              background: var(--soft);
              color: var(--mut);
            }
            #ld :is(input, select, textarea):focus {
              border-color: var(--ac);
              outline: 3px solid rgba(79, 70, 229, 0.16);
              outline-offset: 0;
            }
            #ld button:focus-visible,
            #ld th:focus-visible {
              outline: 2px solid var(--ac);
              outline-offset: 2px;
            }
            #ld .ld-bad {
              border-color: #e11d48 !important;
              background-color: #fff5f7;
            }

            #ld .ld-card {
              padding: 0;
              overflow: hidden;
            }
            #ld .ld-h {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: center;
              justify-content: space-between;
              padding: 12px 16px;
              border-bottom: 1px solid var(--ln);
            }
            #ld .ld-h h3 {
              margin: 0;
              font-size: 14px;
              font-weight: 800;
              color: var(--ink);
            }
            #ld .ld-b {
              padding: 14px 16px;
            }
            #ld .ld-muted {
              color: var(--mut);
            }
            #ld .ld-scroll {
              overflow: auto;
            }
            #ld .ld-steps {
              max-height: max(360px, calc(100vh - 340px));
            }
            #ld table {
              width: 100%;
              margin: 0;
              border-collapse: separate;
              border-spacing: 0;
              background: #fff;
            }
            #ld th {
              position: sticky;
              top: 0;
              z-index: 2;
              background: #fff;
              color: var(--mut);
              font-size: 11.5px;
              font-weight: 700;
              text-transform: uppercase;
              text-align: left;
              white-space: nowrap;
              padding: 12px 8px;
              border: 0;
              border-top: 2px solid var(--btn) !important;
              border-bottom: 1px solid var(--ln);
            }
            #ld th[data-c] {
              cursor: pointer;
              user-select: none;
            }
            #ld th[aria-sort] {
              color: var(--ink);
            }
            #ld th[aria-sort="ascending"]::after {
              content: " ↑";
            }
            #ld th[aria-sort="descending"]::after {
              content: " ↓";
            }
            #ld td {
              padding: 8px;
              border: 0;
              border-bottom: 1px solid var(--ln);
              vertical-align: middle;
              color: var(--ink);
              background: #fff;
              font-size: 12.5px;
            }
            #ld tbody tr:hover td {
              background: #f5f6ff;
            }
            #ld .ld-code {
              font-weight: 600;
              overflow-wrap: anywhere;
            }
            #ld .ld-state {
              display: inline-flex;
              align-items: center;
              gap: 7px;
              font-weight: 800;
            }
            #ld .ld-state::before {
              content: "";
              width: 8px;
              height: 8px;
              border-radius: 50%;
              background: #16a34a;
              box-shadow: 0 0 0 3px #dcfce7;
            }
            #ld .ld-state.off {
              color: var(--mut);
            }
            #ld .ld-state.off::before {
              background: #94a3b8;
              box-shadow: 0 0 0 3px #eef2f7;
            }
            #ld .ld-switches button {
              height: 30px;
              min-width: 84px;
              padding: 0 12px;
              font-size: 12px;
            }
            #ld .ld-log {
              margin: 0;
              padding: 10px 16px;
              list-style: none;
              background: var(--soft);
              font-size: 12px;
              color: var(--mut);
            }
            #ld .ld-log li {
              padding: 2px 0;
            }
            #ld .ld-tools {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              padding: 0 16px 14px;
            }
            #ld .ld-tools input {
              flex: 1 1 220px;
              width: auto;
            }
            #ld .ld-tools select {
              flex: 0 1 190px;
              width: auto;
            }
            #ld .ld-seg {
              display: flex;
              gap: 4px;
              padding: 3px;
              border: 1px solid var(--ln);
              border-radius: 12px;
              background: var(--soft);
            }
            #ld .ld-seg button {
              height: 32px;
              border: 0;
              background: none;
            }
            #ld .ld-seg button[aria-pressed="true"] {
              background: var(--btn);
              color: #fff;
            }
            #ld .ld-flows {
              display: grid;
              grid-template-columns: repeat(
                auto-fill,
                minmax(min(100%, 340px), 1fr)
              );
              gap: 12px;
              padding: 0 16px 16px;
            }
            #ld .ld-flow {
              border: 1px solid var(--ln);
              border-radius: 14px;
              padding: 14px;
            }
            #ld .ld-flow h4 {
              margin: 0 0 12px;
              font-size: 13px;
              font-weight: 800;
              color: var(--ink);
              overflow-wrap: anywhere;
            }
            #ld .ld-flow ol {
              margin: 0;
              padding: 0;
              list-style: none;
            }
            #ld .ld-flow li {
              position: relative;
              padding: 0 0 14px 36px;
            }
            #ld .ld-flow li:last-child {
              padding-bottom: 0;
            }
            #ld .ld-flow li::before {
              content: attr(data-n);
              position: absolute;
              left: 0;
              top: 0;
              width: 24px;
              height: 24px;
              border-radius: 50%;
              background: var(--acs);
              color: #3730a3;
              font-size: 11.5px;
              font-weight: 800;
              display: flex;
              align-items: center;
              justify-content: center;
            }
            #ld .ld-flow li:not(:last-child)::after {
              content: "";
              position: absolute;
              left: 11px;
              top: 26px;
              bottom: 2px;
              width: 2px;
              background: #dfe3f5;
            }
            #ld .ld-flow b {
              display: block;
              font-size: 12.5px;
            }
            #ld .ld-flow small {
              display: block;
              font-size: 12px;
              color: var(--mut);
            }
            #ld .ld-foot {
              padding: 12px 16px;
              border-top: 1px solid var(--ln);
              color: var(--mut);
              font-size: 12px;
            }
            #ld .ld-foot summary {
              cursor: pointer;
              font-weight: 700;
              color: var(--ink);
            }
            #ld .ld-chips {
              display: flex;
              flex-wrap: wrap;
              gap: 6px;
              margin-top: 10px;
            }
            #ld .ld-chips span {
              padding: 4px 10px;
              border: 1px solid var(--ln);
              border-radius: 99px;
              background: var(--soft);
              overflow-wrap: anywhere;
            }
            #ld .ld-chips b {
              color: var(--ink);
            }
            #ld .ld-people {
              display: flex;
              flex-wrap: wrap;
              gap: 12px;
              align-items: center;
              justify-content: space-between;
            }
            #ld a.ld-link {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              height: 38px;
              padding: 0 16px;
              border-radius: 10px;
              background: var(--btn);
              color: #fff;
              font-weight: 600;
              text-decoration: none;
            }
            #ld .ld-empty {
              text-align: center;
              padding: 36px 16px;
              color: var(--mut);
              grid-column: 1/-1;
            }

            @container ld (max-width:760px) {
              #ld .ld-scroll {
                max-height: none;
                overflow: visible;
                padding: 0 12px 12px;
              }
              #ld table,
              #ld tbody {
                display: block;
              }
              #ld thead {
                display: none;
              }
              #ld tbody {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
              }
              #ld tbody tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-content: start;
                gap: 2px 10px;
                padding: 12px;
                border: 1px solid var(--ln);
                border-radius: 14px;
              }
              #ld tbody td {
                display: block;
                padding: 5px 0;
                border: 0;
                background: none !important;
                overflow-wrap: anywhere;
              }
              #ld tbody td::before {
                content: attr(data-l);
                display: block;
                font-size: 11px;
                font-weight: 600;
                color: var(--mut);
              }
              #ld td.ld-full {
                grid-column: 1/-1;
              }
              #ld .ld-switches {
                padding-top: 12px;
              }
              #ld tbody tr.ld-none {
                display: block;
                grid-column: 1/-1;
              }
              #ld .ld-switches button {
                width: 100%;
                height: 38px;
              }
            }
            @container ld (max-width:560px) {
              #ld tbody {
                grid-template-columns: minmax(0, 1fr);
              }
              #ld input,
              #ld select {
                font-size: 16px;
              }
              #ld .ld-tools input,
              #ld .ld-tools select {
                flex: 1 1 100%;
              }
              #ld .ld-flows {
                padding: 0 12px 12px;
              }
              #ld .ld-tools {
                padding: 0 12px 12px;
              }
              #ld .ld-h .ld-seg,
              #ld .ld-seg button {
                flex: 1;
              }
              #ld .ld-h .ld-seg {
                flex-basis: 100%;
              }
              #ld a.ld-link {
                width: 100%;
              }
            }
            @media print {
              #ld .ld-tools,
              #ld .ld-seg,
              #ld button,
              #ld a.ld-link {
                display: none !important;
              }
              #ld .ld-scroll {
                max-height: none;
                overflow: visible;
              }
              #ld th {
                position: static;
              }
            }
          </style>

          <div id="ld">
            <section class="ld-card">
              <div class="ld-h"><h3>Approval switches</h3></div>
              <div class="ld-b ld-muted">
                Both were turned on on 10-Dec-2026 (“admin k full access die
                deo, pore change kore nibo”). Turn them off here when the real
                approvers are set up; every change is written to the audit log.
              </div>
              <div class="ld-scroll ld-switches">
                <table>
                  <thead>
                    <tr>
                      <th>Switch</th>
                      <th>What it does</th>
                      <th>Now</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody id="sw"></tbody>
                </table>
              </div>
              <ul class="ld-log" id="log" aria-live="polite" hidden></ul>
            </section>

            <section class="ld-card">
              <div class="ld-h">
                <h3>Who approves each step</h3>
                <div class="ld-seg" role="group" aria-label="View">
                  <button type="button" data-v="table" aria-pressed="true">
                    Table</button
                  ><button type="button" data-v="flow" aria-pressed="false">
                    Flow
                  </button>
                </div>
              </div>
              <div class="ld-b ld-muted">
                A document moves one step at a time. Only the role named on a
                step can press its button, and a step can be pressed once. Give
                a person the <b>Merchandiser</b> or <b>Management</b> role in
                Admin Panel → Users.
              </div>
              <div class="ld-tools">
                <input
                  type="search"
                  id="q"
                  placeholder="Search document, button or status"
                  aria-label="Search document, button or status"
                />
                <select id="fD" aria-label="Document">
                  <option value="">All documents</option>
                </select>
                <select id="fW" aria-label="Role">
                  <option value="">All roles</option>
                </select>
              </div>
              <div class="ld-scroll ld-steps" id="tableView">
                <table>
                  <thead>
                    <tr id="hd"></tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="ld-flows" id="flowView" hidden></div>
              <div class="ld-foot"><span id="count" role="status"></span></div>
              <details class="ld-foot" open>
                <summary>A new document starts at step 1</summary>
                <div class="ld-chips" id="starts"></div>
              </details>
            </section>

            <section class="ld-card">
              <div class="ld-h"><h3>People who can approve</h3></div>
              <div class="ld-b ld-people">
                <span
                  >No one has the Merchandiser or Management role yet. Open
                  Admin Panel → Users and set a role for each approver.</span
                ><a class="ld-link" href="../Admin-Panel/settings-index.html"
                  >Open Users</a
                >
              </div>
            </section>
            <div id="ldToast" role="status"></div>
          </div>

          <script>
            (function () {
              "use strict";
              var $ = function (i) {
                return document.getElementById(i);
              };

              /* ---------- static data ---------- */
              var SW = [
                [
                  "ADMIN_FULL_ACCESS",
                  "Admin may press every approval step (normally only the role named on the step).",
                  true,
                ],
                [
                  "ALLOW_LEGACY_APPROVAL",
                  "Old-system estimation rows may be approved here (otherwise they are read-only).",
                  true,
                ],
                [
                  "ORDER_MAKER_CHECKER",
                  "The person who made an order may not approve it himself (another Merch Manager approves).",
                  true,
                ],
                [
                  "ORDER_SHEET_AFTER_APPROVAL",
                  "A new order goes to the Order Sheet (planning / production) only after it is approved.",
                  true,
                ],
              ];
              /* company|document|from|to|who|button|status after */
              var D = `7|WORK_ORDER|1|2|Purchase|Submit|Waiting Audit
7|WORK_ORDER|2|4|Audit|Audit Passed|Waiting Management
7|WORK_ORDER|4|5|Management|Approve|Approved
7|VOUCHER|1|2|Accounts|Post|Posted
7|TNA|1|2|Merchant|Approved By Merch Manager|Approved By Merch Manager
7|STORE_TRANSFER|1|2|Store|Send|Waiting Receiving Store
7|STORE_TRANSFER|2|9|Store|Receive|Received
7|STORE_OPENING|1|2|Store|Submit|Waiting Audit
7|STORE_OPENING|2|4|Audit|Audit Passed|Waiting Management
7|STORE_OPENING|4|9|Management|Approve|Approved
7|STOCK_ADJUST|1|2|Store|Submit|Waiting Audit
7|STOCK_ADJUST|2|4|Audit|Audit Passed|Waiting Management
7|STOCK_ADJUST|4|9|Management|Approve|Approved
7|SERVICE_BILL|1|2|Merchant|Submit|Waiting A/C Holder
7|SERVICE_BILL|2|4|Acc_holder|Passed By A/C Holder|Waiting Audit
7|SERVICE_BILL|4|5|Audit|Audit Passed|Waiting Accounts
7|SERVICE_BILL|5|9|Accounts|Received By Accounts|Received By Accounts
7|REQUISITION|1|2|Store|Approved by Store|Approved by Store
7|REQUISITION|2|3|Store|QC Checked|QC Checked
7|REQUISITION|3|4|Store|Marked Issued|Issued
7|RATE_CORRECTION|1|2|Store|Submit|Waiting Audit`
                .split("\n")
                .map(function (s) {
                  var a = s.split("|");
                  a[2] = +a[2];
                  a[3] = +a[3];
                  return a;
                });

              /* status of a brand-new document */
              var START = {};
              "WORK_ORDER VOUCHER STORE_TRANSFER STORE_OPENING STOCK_ADJUST SERVICE_BILL RATE_CORRECTION QUOTATION PURCHASE_RETURN PURCHASE_REQ PURCHASE_BILL PI_NEW PI MATERIAL_LOAN MANPOWER_BUDGET LOCAL_DOC LOAN_RETURN LOAN_OPENING ITEM_CONVERSION INTER_COMPANY GATE_RETURN GATE_IN FLOOR_RETURN FG_RECEIVE FABRIC_QC EXPORT_LC EXPORT_INVOICE DELIVERY_CHALLAN BUDGET_AMEND BOOKING BBLC"
                .split(" ")
                .forEach(function (k) {
                  START[k] = "Draft";
                });
              Object.assign(START, {
                TNA: "TNA Created",
                REQUISITION: "Requested",
                Budget: "Budget Create By Merchant",
                ORDER: "Order Created",
                GATE_PASS: "Waiting Approval",
                "Fabric Estimation": "Create Estimation",
                CUT_PLAN_OVER: "Waiting CAD Manager",
                CUT_PLAN_OK: "Waiting CAD Manager",
                CUT_CLOSE_OVER: "Waiting Store Manager",
                CUT_CLOSE_OK: "Waiting Store Manager",
                BOM: "BOM Draft",
                ACC_ESTIMATION: "Create Estimation",
              });

              var H = [
                "Company",
                "Document",
                "From step",
                "To step",
                "Who",
                "Button",
                "Status shown after",
              ];
              var S = { view: "table", sort: null, dir: 1 },
                list = D,
                timer;

              function esc(v) {
                return String(v).replace(/[&<>"']/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function uniq(i) {
                return D.map(function (r) {
                  return r[i];
                })
                  .filter(function (v, k, a) {
                    return a.indexOf(v) === k;
                  })
                  .sort();
              }
              function opts(a) {
                return a
                  .map(function (o) {
                    return "<option>" + esc(o) + "</option>";
                  })
                  .join("");
              }
              function toast(m) {
                clearTimeout(timer);
                $("ldToast").textContent = m;
                timer = setTimeout(function () {
                  $("ldToast").textContent = "";
                }, 2800);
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

              /* ---------- switches ---------- */
              function switches() {
                $("sw").innerHTML = SW.map(function (s, i) {
                  return (
                    "<tr>" +
                    td("Switch", s[0], "ld-code ld-full") +
                    td("What it does", s[1], "ld-full") +
                    td(
                      "Now",
                      '<span class="ld-state' +
                        (s[2] ? "" : " off") +
                        '">' +
                        (s[2] ? "ON" : "OFF") +
                        "</span>",
                      "ld-full",
                    ) +
                    td(
                      "",
                      '<button type="button" class="' +
                        (s[2] ? "ld-pri" : "") +
                        '" data-sw="' +
                        i +
                        '" aria-label="Turn ' +
                        (s[2] ? "off " : "on ") +
                        s[0] +
                        '">Turn ' +
                        (s[2] ? "off" : "on") +
                        "</button>",
                      "ld-full",
                    ) +
                    "</tr>"
                  );
                }).join("");
              }
              function flip(i) {
                var s = SW[i],
                  next = s[2] ? "OFF" : "ON";
                if (
                  !window.confirm("Turn " + next + " " + s[0] + "?\n\n" + s[1])
                )
                  return;
                s[2] = !s[2];
                switches();
                var li = document.createElement("li");
                li.textContent =
                  new Date().toLocaleString("en-GB") +
                  " · System Administrator turned " +
                  next +
                  " " +
                  s[0];
                $("log").prepend(li);
                $("log").hidden = false;
                toast(s[0] + " is now " + next);
                document.querySelector('[data-sw="' + i + '"]').focus();
              }

              /* ---------- steps ---------- */
              function draw() {
                var q = $("q").value.trim().toLowerCase(),
                  doc = $("fD").value,
                  who = $("fW").value;
                list = D.filter(function (r) {
                  return (
                    (!doc || r[1] === doc) &&
                    (!who || r[4] === who) &&
                    (!q || r.slice(1).join(" ").toLowerCase().indexOf(q) > -1)
                  );
                });
                if (S.sort !== null)
                  list.sort(function (a, b) {
                    var x = a[S.sort],
                      y = b[S.sort];
                    return (
                      (typeof x === "number" ? x - y : x.localeCompare(y)) *
                      S.dir
                    );
                  });
                $("tableView").hidden = S.view !== "table";
                $("flowView").hidden = S.view !== "flow";
                $("hd").innerHTML = H.map(function (h, i) {
                  return (
                    '<th tabindex="0" data-c="' +
                    i +
                    '"' +
                    (S.sort === i
                      ? ' aria-sort="' +
                        (S.dir > 0 ? "ascending" : "descending") +
                        '"'
                      : "") +
                    ">" +
                    h +
                    "</th>"
                  );
                }).join("");
                $("rows").innerHTML =
                  list
                    .map(function (r) {
                      return (
                        "<tr>" +
                        r
                          .map(function (v, i) {
                            return td(
                              H[i],
                              esc(v),
                              i === 1
                                ? "ld-code ld-full"
                                : i === 6
                                  ? "ld-full"
                                  : "",
                            );
                          })
                          .join("") +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr class="ld-none"><td class="ld-empty ld-full" colspan="7">No step matches this search.</td></tr>';
                /* flow view: one card per document; a role filter keeps the whole chain so the order stays readable */
                var names = list
                  .map(function (r) {
                    return r[1];
                  })
                  .filter(function (v, k, a) {
                    return a.indexOf(v) === k;
                  });
                $("flowView").innerHTML =
                  names
                    .map(function (n) {
                      var steps = D.filter(function (r) {
                        return r[1] === n;
                      }).sort(function (a, b) {
                        return a[2] - b[2];
                      });
                      return (
                        '<article class="ld-flow"><h4>' +
                        esc(n) +
                        '</h4><ol><li data-n="1"><b>' +
                        esc(START[n] || "Draft") +
                        "</b><small>New document</small></li>" +
                        steps
                          .map(function (r) {
                            return (
                              '<li data-n="' +
                              r[3] +
                              '"><b>' +
                              esc(r[6]) +
                              "</b><small>" +
                              esc(r[4]) +
                              " presses “" +
                              esc(r[5]) +
                              "”</small></li>"
                            );
                          })
                          .join("") +
                        "</ol></article>"
                      );
                    })
                    .join("") ||
                  '<div class="ld-empty">No step matches this search.</div>';
                $("count").textContent =
                  list.length +
                  " of " +
                  D.length +
                  " steps · " +
                  names.length +
                  " documents";
                $("starts").innerHTML =
                  Object.keys(START)
                    .filter(function (k) {
                      return (
                        (!doc || k === doc) &&
                        (!q ||
                          (k + " " + START[k]).toLowerCase().indexOf(q) > -1)
                      );
                    })
                    .map(function (k) {
                      return (
                        "<span><b>" +
                        esc(k) +
                        "</b> “" +
                        esc(START[k]) +
                        "”</span>"
                      );
                    })
                    .join("") || "<span>No match.</span>";
              }
              function csv() {
                var text = [H]
                  .concat(list)
                  .map(function (r) {
                    return r
                      .map(function (v) {
                        return '"' + String(v).replace(/"/g, '""') + '"';
                      })
                      .join(",");
                  })
                  .join("\r\n");
                var a = document.createElement("a");
                a.href = URL.createObjectURL(
                  new Blob(["\ufeff" + text], { type: "text/csv" }),
                );
                a.download = "Approval-Steps.csv";
                a.click();
                setTimeout(function () {
                  URL.revokeObjectURL(a.href);
                }, 1000);
              }

              /* ---------- events ---------- */
              $("fD").innerHTML += opts(uniq(1));
              $("fW").innerHTML += opts(uniq(4));
              $("ld").addEventListener("click", function (e) {
                var th = e.target.closest("th[data-c]");
                if (th) {
                  var c = +th.dataset.c;
                  S.dir = S.sort === c ? -S.dir : 1;
                  S.sort = c;
                  draw();
                  return;
                }
                var t = e.target.closest("button");
                if (!t) return;
                if (t.dataset.sw) flip(+t.dataset.sw);
                if (t.dataset.v) {
                  S.view = t.dataset.v;
                  document
                    .querySelectorAll("#ld [data-v]")
                    .forEach(function (b) {
                      b.setAttribute("aria-pressed", b === t);
                    });
                  draw();
                }
              });
              $("hd").addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === " ") {
                  e.preventDefault();
                  e.target.click();
                }
              });
              $("q").addEventListener("input", draw);
              $("fD").addEventListener("change", draw);
              $("fW").addEventListener("change", draw);
              window.addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = csv;
              });
              switches();
              draw();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
