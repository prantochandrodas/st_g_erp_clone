@extends('layouts.app')

@section('title', 'merch-m-internal-pi · ST G-ERP')
@section('heading', 'merch-m-internal-pi — Floors')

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
            #bs .newpi {
              display: flex;
              flex-wrap: wrap;
              gap: 12px;
              align-items: center;
            }
            #bs .newpi select {
              width: 100px;
            }
            #bs .tools > select {
              width: auto;
              flex: 0 1 170px;
            }
            #bs .date {
              display: flex;
              gap: 5px;
            }
            #bs .date button {
              padding: 0 11px;
            }
            #bs .date input {
              width: 150px;
            }
            #bs .date .today {
              border: 0;
              background: #eef2ff;
              color: #4338ca;
            }
            #bs .sticky {
              max-height: max(360px, calc(100vh - 330px));
              overflow: auto;
            }
            #bs .sticky th {
              position: sticky;
              top: 0;
              background: #fff;
              z-index: 1;
            }
            #bs .sticky td {
              white-space: nowrap;
            }
            #bs button.sort {
              color: var(--mut);
              font-size: 12px;
            }
            @container (max-width:900px) {
              #bs .sticky {
                max-height: none;
                overflow: visible;
              }
              #bs .sticky td {
                white-space: normal;
              }
            }
            @container (max-width:640px) {
              #bs .tools > select,
              #bs .date,
              #bs .tools > .grow,
              #bs .tools > button {
                flex: 1 1 100%;
              }
              #bs .date input {
                width: auto;
                flex: 1;
              }
              #bs .newpi .muted {
                width: 100%;
              }
            }
            #bs .tools > input[type="date"] {
              width: auto;
              flex: 0 1 160px;
            }
            #bs .tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              margin-top: 10px;
              border-bottom: 1px solid var(--ln);
            }
            #bs .tabs button {
              border: 0;
              border-bottom: 3px solid transparent;
              border-radius: 0;
              padding: 0 10px;
              flex: none;
            }
            #bs .tabs button[aria-pressed="true"] {
              border-bottom-color: var(--ink);
            }
            #bs .tabs small {
              color: var(--mut);
              font-weight: 400;
            }
            #bs .pager {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              align-items: center;
              margin-top: 12px;
            }
            #bs button.mini {
              height: 28px;
              padding: 0 9px;
              font-size: 12px;
            }
            #bs .form {
              margin-top: 14px;
            }
            @container (max-width:640px) {
              #bs .tools > input[type="date"] {
                flex: 1 1 calc(50% - 10px);
              }
              #bs .tools > .muted {
                width: 100%;
              }
              #bs .acts button {
                flex: 1;
              }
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
            #bs .head.left {
              justify-content: flex-start;
            }
            #bs .edit td {
              padding: 8px 5px;
            }
            #bs .edit input,
            #bs .edit select {
              min-width: 80px;
            }
            #bs button.x {
              height: 32px;
              padding: 0 11px;
              color: var(--bad);
            }
            #bs .totals {
              display: flex;
              flex-wrap: wrap;
              gap: 14px 34px;
            }
            #bs .totals span {
              display: block;
              color: var(--mut);
            }
            #bs .totals b {
              font-size: 19px;
            }
            @container (max-width:1100px) {
              #bs .five {
                grid-template-columns: repeat(3, 1fr);
              }
            }
            @container (max-width:900px) {
              #bs .five {
                grid-template-columns: repeat(2, 1fr);
              }
            }
            @container (max-width:520px) {
              #bs .five {
                grid-template-columns: 1fr;
              }
              #bs .wide {
                grid-column: auto;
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
            <section id="vList" class="panel">
              <div class="tools">
                <select id="fU" aria-label="Unit">
                  <option value="">All units</option>
                  <option>FKCL</option>
                  <option>VAL</option>
                </select>
                <span class="muted">PI Date</span
                ><input type="date" id="fF" aria-label="PI date from" /><input
                  type="date"
                  id="fT"
                  aria-label="PI date to"
                />
                <input
                  type="search"
                  id="fQ"
                  class="grow"
                  placeholder="Search"
                  aria-label="Search"
                />
                <button type="button" class="pri" id="bShow">Show</button
                ><span class="gap"></span>
                <button type="button" class="pri" id="bCsv">Excel</button
                ><button type="button" class="pri" id="bNew">
                  + New Internal PI
                </button>
              </div>
              <div class="tabs" id="tabs"></div>
              <div class="scroll sticky">
                <table>
                  <thead>
                    <tr id="hd"></tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="pager">
                <span class="muted" id="count"></span
                ><span class="muted"
                  >A PI that is not made from bookings. The old system’s own
                  Internal PI list is not in our data.</span
                >
              </div>
            </section>
            <section id="vForm" hidden>
              <div class="acts">
                <button type="button" class="pri" id="bBack">Register</button
                ><button type="button" class="pri" id="bSave">Save</button>
              </div>
              <div class="err" id="err" role="alert"></div>
              <div class="panel"><div class="grid five" id="hdr"></div></div>
              <div class="panel">
                <div class="head left">
                  <h3>PI lines</h3>
                  <button type="button" class="pri" data-add="l">
                    + Add line
                  </button>
                </div>
                <div class="scroll">
                  <table class="edit">
                    <thead>
                      <tr>
                        <th>SL</th>
                        <th>Job No</th>
                        <th>Buyer</th>
                        <th>Style</th>
                        <th>Season</th>
                        <th>Item *</th>
                        <th>Description</th>
                        <th class="n">Qty *</th>
                        <th>Unit</th>
                        <th class="n">Rate *</th>
                        <th class="n">Amount</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="lb"></tbody>
                  </table>
                </div>
              </div>
              <div class="panel">
                <div class="head left">
                  <h3>Payment charges</h3>
                  <button type="button" class="pri" data-add="c">
                    + Add line
                  </button>
                </div>
                <div class="scroll">
                  <table class="edit">
                    <thead>
                      <tr>
                        <th>SL</th>
                        <th>Particulars *</th>
                        <th>Note</th>
                        <th class="n">Amount *</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="cb"></tbody>
                  </table>
                </div>
              </div>
              <div class="panel">
                <div class="head left">
                  <h3>HS Codes</h3>
                  <button type="button" class="pri" data-add="h">
                    + Add line
                  </button>
                </div>
                <div class="scroll">
                  <table class="edit">
                    <thead>
                      <tr>
                        <th>SL</th>
                        <th>HS Code *</th>
                        <th>Note</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="hb"></tbody>
                  </table>
                </div>
              </div>
              <div class="panel totals" id="tot"></div>
              <datalist id="jl">
                <option>26531001</option>
                <option>26168010</option>
                <option>26500008</option>
              </datalist>
              <datalist id="sl">
                <option>SILVER COMPOSITE TEXTILE MILLS LTD.</option>
                <option>SEVEN SKY ACCESSORIS LTD.</option>
                <option>TRIM CARTA</option>
              </datalist>
            </section>
            <div id="bsToast" role="status"></div>
          </div>
          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              var $ = function (i) {
                return document.getElementById(i);
              };
              var H = [
                "Unit",
                "Entry No",
                "PI No",
                "PI Date",
                "Source",
                "Supplier",
                "Item",
                "Value",
                "Currency",
                "Local Value",
                "HS Codes",
                "Pay Term",
                "LC Open",
                "On Board",
                "ETA Factory",
                "Merchant",
                "Status",
              ];
              var TABS = [
                "All",
                "Draft",
                "Waiting A/C Holder",
                "Waiting Audit",
                "Waiting Accounts",
                "Received",
              ];
              /* static data: saved rows go here, in the order of H */
              var D = [];
              /* form fields: key, label (* = required), type or options */
              var tab = "All",
                edit = null;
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
              function byNo(n) {
                return D.filter(function (r) {
                  return r[1] === n;
                })[0];
              }
              function toast(m) {
                $("bsToast").textContent = m;
                setTimeout(function () {
                  $("bsToast").textContent = "";
                }, 2500);
              }
              function draw() {
                var u = $("fU").value,
                  a = $("fF").value,
                  z = $("fT").value,
                  q = $("fQ").value.trim().toLowerCase();
                var base = D.filter(function (r) {
                  return (
                    (!u || r[0] === u) &&
                    (!a || r[3] >= a) &&
                    (!z || r[3] <= z) &&
                    (!q || r.join(" ").toLowerCase().indexOf(q) > -1)
                  );
                });
                var list = base.filter(function (r) {
                  return tab === "All" || r[16] === tab;
                });
                $("tabs").innerHTML = TABS.map(function (t) {
                  return (
                    '<button type="button" data-t="' +
                    t +
                    '" aria-pressed="' +
                    (t === tab) +
                    '">' +
                    t +
                    " <small>" +
                    base.filter(function (r) {
                      return t === "All" || r[16] === t;
                    }).length +
                    "</small></button>"
                  );
                }).join("");
                $("rows").innerHTML =
                  list
                    .map(function (r) {
                      return (
                        "<tr>" +
                        r
                          .map(function (v, i) {
                            var c =
                                v === ""
                                  ? "—"
                                  : i === 7 || i === 9
                                    ? money(v)
                                    : esc(v),
                              n = TABS[TABS.indexOf(v) + 1];
                            if (i === 2)
                              c =
                                r[16] === "Draft"
                                  ? '<button type="button" class="link" data-e="' +
                                    r[1] +
                                    '">' +
                                    c +
                                    "</button>"
                                  : "<b>" + c + "</b>";
                            if (i === 16)
                              c =
                                '<span class="pill' +
                                (v === "Received" ? "" : " soon") +
                                '">' +
                                c +
                                "</span>" +
                                (n
                                  ? ' <button type="button" class="mini" data-n="' +
                                    r[1] +
                                    '">' +
                                    (v === "Draft" ? "Submit" : "Approve") +
                                    "</button>"
                                  : "");
                            return cell(
                              H[i],
                              c,
                              i === 7 || i === 9
                                ? "n"
                                : i === 5 || i === 16
                                  ? "full"
                                  : "",
                            );
                          })
                          .join("") +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="empty" colspan="17">Nothing to show.</td></tr>';
                $("count").textContent =
                  list.length + (list.length === 1 ? " row" : " rows");
                $("bCsv").onclick = function () {
                  var x = document.createElement("a");
                  x.href = URL.createObjectURL(
                    new Blob(
                      [
                        "\ufeff" +
                          [H]
                            .concat(list)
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
                  x.download = "Internal-PI-Register.csv";
                  x.click();
                };
              }
              function show(f) {
                $("vList").hidden = f;
                $("vForm").hidden = !f;
                if (!f) draw();
              }
              /* form fields: key, label (* = required), type or options, default */
              var F = [
                ["co", "Company *", ["", "FKCL", "VAL"]],
                ["doc", "Document *", ["Internal PI"]],
                ["sup", "Supplier *", "list:sl"],
                ["cty", "Country", "off"],
                ["no", "PI No *", "text"],
                ["pd", "PI Date *", "date"],
                ["ed", "Entry Date", "date"],
                ["item", "Item *", ["", "Accessories", "Fabric", "Service"]],
                ["ot", "Order Type *", ["Without Order", "With Order"]],
                ["src", "Source *", ["Import", "Local"]],
                ["cur", "Currency *", ["", "US Dollar", "BDT"]],
                ["rate", "Rate to Taka", "number"],
                [
                  "pt",
                  "Pay Term *",
                  ["", "LC at 90 Days", "LC at 120 Days", "TT", "FOC"],
                ],
                ["pm", "Pay Mode *", ["", "LC", "TT", "Cash"]],
                ["dm", "Del Mode", ["", "Sea", "Road", "Air"]],
                ["dp", "Del Place", ["", "FKCL", "VAL"]],
                ["pr", "Priority", ["Normal", "Urgent"]],
                ["lct", "LC Type", "text"],
                ["lc", "LC Open Date", "date"],
                ["ob", "On Board Date", "date"],
                ["days", "Days to arrive", "number"],
                ["eta", "ETA Factory", "date"],
                ["mc", "Merchant", ["", "munna", "wahid", "RASHED", "AFTAB"]],
                ["note", "Note", "area"],
              ];
              var JOBS = {
                26531001: ["SILBON", "SB-104", "SS27"],
                26168010: ["PEPCO", "PC-220", "AW26"],
                26500008: ["MARUBENI", "MF-018", "SS27"],
              };
              var L = [],
                C = [],
                S = [];
              function newHs() {
                return { code: "", note: "" };
              }
              function opts(a, v) {
                return a
                  .map(function (o) {
                    return (
                      "<option" +
                      (o === v ? " selected" : "") +
                      ">" +
                      o +
                      "</option>"
                    );
                  })
                  .join("");
              }
              function newLine() {
                return {
                  job: "",
                  item: "",
                  desc: "",
                  qty: "",
                  unit: "PCS",
                  rate: "",
                };
              }
              function newCharge() {
                return { part: "", note: "", amt: "" };
              }
              $("hdr").innerHTML = F.map(function (f) {
                var k = f[0],
                  t = f[2],
                  id = ' id="h_' + k + '"',
                  c;
                if (typeof t !== "string")
                  c = "<select" + id + ">" + opts(t) + "</select>";
                else if (t === "area") c = "<textarea" + id + "></textarea>";
                else if (t === "off") c = "<input" + id + " disabled>";
                else if (t === "date")
                  c =
                    '<span class="step"><button type="button" data-s="-1" data-for="h_' +
                    k +
                    '" aria-label="Previous day">‹</button><input type="date"' +
                    id +
                    '><button type="button" data-s="1" data-for="h_' +
                    k +
                    '" aria-label="Next day">›</button></span>';
                else
                  c =
                    "<input" +
                    id +
                    (t.indexOf("list:") === 0
                      ? ' list="' +
                        t.slice(5) +
                        '" placeholder="Type to search"'
                      : ' type="' + t + '"') +
                    ">";
                return (
                  "<label" +
                  (t === "area" ? ' class="wide"' : "") +
                  ">" +
                  f[1].replace("*", "<em>*</em>") +
                  c +
                  "</label>"
                );
              }).join("");
              function inp(a, i, k, v, extra, label) {
                return (
                  '<input data-a="' +
                  a +
                  '" data-i="' +
                  i +
                  '" data-k="' +
                  k +
                  '" aria-label="' +
                  label +
                  '" value="' +
                  esc(v) +
                  '" ' +
                  (extra || "") +
                  ">"
                );
              }
              function cell(l, v, c) {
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
              function del(a, i) {
                return cell(
                  "",
                  '<button type="button" class="x" data-rm="' +
                    a +
                    '" data-i="' +
                    i +
                    '" aria-label="Remove line ' +
                    (i + 1) +
                    '">×</button>',
                  "full",
                );
              }
              function lines() {
                $("lb").innerHTML =
                  L.map(function (x, i) {
                    return (
                      "<tr>" +
                      cell("SL", i + 1) +
                      cell(
                        "Job No",
                        inp(
                          "l",
                          i,
                          "job",
                          x.job,
                          'list="jl" placeholder="Type to search"',
                          "Job No",
                        ),
                      ) +
                      cell("Buyer", '<span data-j="0"></span>') +
                      cell("Style", '<span data-j="1"></span>') +
                      cell("Season", '<span data-j="2"></span>') +
                      cell(
                        "Item *",
                        inp("l", i, "item", x.item, "", "Item"),
                        "full",
                      ) +
                      cell(
                        "Description",
                        inp("l", i, "desc", x.desc, "", "Description"),
                        "full",
                      ) +
                      cell(
                        "Qty *",
                        inp(
                          "l",
                          i,
                          "qty",
                          x.qty,
                          'type="number" min="0"',
                          "Quantity",
                        ),
                        "n",
                      ) +
                      cell(
                        "Unit",
                        '<select data-a="l" data-i="' +
                          i +
                          '" data-k="unit" aria-label="Unit">' +
                          opts(["PCS", "KG", "YDS", "SET", "JOB"], x.unit) +
                          "</select>",
                      ) +
                      cell(
                        "Rate *",
                        inp(
                          "l",
                          i,
                          "rate",
                          x.rate,
                          'type="number" min="0"',
                          "Rate",
                        ),
                        "n",
                      ) +
                      cell("Amount", '<b class="amt"></b>', "n") +
                      del("l", i) +
                      "</tr>"
                    );
                  }).join("") ||
                  '<tr><td class="empty" colspan="12">No bill line.</td></tr>';
                $("cb").innerHTML =
                  C.map(function (x, i) {
                    return (
                      "<tr>" +
                      cell("SL", i + 1) +
                      cell(
                        "Particulars *",
                        inp("c", i, "part", x.part, "", "Particulars"),
                        "full",
                      ) +
                      cell(
                        "Note",
                        inp("c", i, "note", x.note, "", "Note"),
                        "full",
                      ) +
                      cell(
                        "Amount *",
                        inp(
                          "c",
                          i,
                          "amt",
                          x.amt,
                          'type="number" min="0"',
                          "Amount",
                        ),
                        "n full",
                      ) +
                      del("c", i) +
                      "</tr>"
                    );
                  }).join("") ||
                  '<tr><td class="empty" colspan="5">No payment charge.</td></tr>';
                $("hb").innerHTML =
                  S.map(function (x, i) {
                    return (
                      "<tr>" +
                      cell("SL", i + 1) +
                      cell(
                        "HS Code *",
                        inp("h", i, "code", x.code, "", "HS Code"),
                        "full",
                      ) +
                      cell(
                        "Note",
                        inp("h", i, "note", x.note, "", "Note"),
                        "full",
                      ) +
                      del("h", i) +
                      "</tr>"
                    );
                  }).join("") ||
                  '<tr><td class="empty" colspan="4">No HS code.</td></tr>';
                tally();
              }
              function arrive() {
                var o = $("h_ob").value,
                  n = $("h_days").value;
                if (o && n !== "") {
                  var x = new Date(o + "T00:00:00Z");
                  x.setUTCDate(x.getUTCDate() + +n);
                  $("h_eta").value = x.toISOString().slice(0, 10);
                }
              }
              function sums() {
                var l = L.reduce(function (t, x) {
                    return t + (x.qty * x.rate || 0);
                  }, 0),
                  c = C.reduce(function (t, x) {
                    return t + (+x.amt || 0);
                  }, 0);
                var rate = $("h_cur").value === "BDT" ? 1 : +$("h_rate").value;
                return {
                  l: l,
                  c: c,
                  t: l + c,
                  bdt: $("h_cur").value && rate > 0 ? (l + c) * rate : "",
                };
              }
              function tally() {
                [].forEach.call(
                  $("lb").querySelectorAll("tr"),
                  function (tr, i) {
                    var x = L[i];
                    if (!x) return;
                    var j = JOBS[x.job] || [];
                    [].forEach.call(
                      tr.querySelectorAll("[data-j]"),
                      function (e) {
                        e.textContent = j[e.dataset.j] || "—";
                      },
                    );
                    tr.querySelector(".amt").textContent =
                      x.qty * x.rate ? money(x.qty * x.rate) : "—";
                  },
                );
                var s = sums();
                $("tot").innerHTML = [
                  ["Lines", s.l],
                  ["Charges", s.c],
                  ["Total", s.t],
                  ["Total (Taka)", s.bdt],
                ]
                  .map(function (a) {
                    return (
                      "<div><span>" +
                      a[0] +
                      "</span><b>" +
                      (a[1] === "" ? "—" : money(a[1])) +
                      "</b></div>"
                    );
                  })
                  .join("");
              }
              function today() {
                var d = new Date();
                d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                return d.toISOString().slice(0, 10);
              }
              function open(r) {
                edit = r;
                $("err").textContent = "";
                var d = r && r.form;
                F.forEach(function (f) {
                  var e = $("h_" + f[0]);
                  e.value = d
                    ? d.h[f[0]]
                    : typeof f[2] !== "string"
                      ? f[2][0]
                      : "";
                });
                if (!d) $("h_ed").value = today();
                S = d
                  ? d.s.map(function (x) {
                      return Object.assign({}, x);
                    })
                  : [newHs()];
                L = d
                  ? d.l.map(function (x) {
                      return Object.assign({}, x);
                    })
                  : [newLine()];
                C = d
                  ? d.c.map(function (x) {
                      return Object.assign({}, x);
                    })
                  : [newCharge()];
                lines();
                show(true);
              }
              function save() {
                var h = {};
                F.forEach(function (f) {
                  h[f[0]] = $("h_" + f[0]).value.trim();
                });
                var miss = F.filter(function (f) {
                  return f[1].indexOf("*") > -1 && !h[f[0]];
                }).map(function (f) {
                  return f[1].replace(" *", "");
                });
                var l = L.filter(function (x) {
                    return x.job || x.item || x.desc || x.qty || x.rate;
                  }),
                  c = C.filter(function (x) {
                    return x.part || x.note || x.amt;
                  }),
                  hs = S.filter(function (x) {
                    return x.code || x.note;
                  }),
                  s = sums(),
                  m = "";
                if (miss.length) m = "Fill in: " + miss.join(", ") + ".";
                else if (
                  !l.length ||
                  l.some(function (x) {
                    return !x.item || !(x.qty > 0) || !(x.rate > 0);
                  })
                )
                  m = "Every PI line needs an item, quantity and rate above 0.";
                else if (
                  h.ot === "With Order" &&
                  l.some(function (x) {
                    return !x.job;
                  })
                )
                  m = "Enter a Job No on every line for an order PI.";
                else if (
                  c.some(function (x) {
                    return !x.part || !(x.amt > 0);
                  })
                )
                  m =
                    "Every payment charge needs particulars and an amount above 0.";
                else if (
                  hs.some(function (x) {
                    return !x.code;
                  })
                )
                  m = "Enter the HS Code or remove that line.";
                else if (h.cur !== "BDT" && !(h.rate > 0))
                  m = "Enter the rate to Taka.";
                else if (h.lc && h.ob && h.ob < h.lc)
                  m = "On Board cannot be before LC Open.";
                else if (h.ob && h.eta && h.eta < h.ob)
                  m = "ETA Factory cannot be before On Board.";
                else if (
                  D.some(function (r) {
                    return (
                      r !== edit &&
                      r[2].toLowerCase() === h.no.toLowerCase() &&
                      r[5] === h.sup
                    );
                  })
                )
                  m = "This supplier already has that PI number.";
                $("err").textContent = m;
                if (m) {
                  $("err").scrollIntoView({ block: "center" });
                  return;
                }
                var row = [
                  h.co,
                  edit
                    ? edit[1]
                    : "IPI-261228-" + ("00" + (D.length + 1)).slice(-3),
                  h.no,
                  h.pd,
                  h.src,
                  h.sup,
                  h.item,
                  s.t,
                  h.cur,
                  s.bdt,
                  hs
                    .map(function (x) {
                      return x.code;
                    })
                    .join(", "),
                  h.pt,
                  h.lc,
                  h.ob,
                  h.eta,
                  h.mc,
                  "Draft",
                ];
                row.form = { h: h, l: l, c: c, s: hs };
                if (edit) D[D.indexOf(edit)] = row;
                else D.unshift(row);
                tab = "All";
                show(false);
                toast(
                  "Internal PI saved as draft. Submit it from the register.",
                );
              }
              $("vForm").addEventListener("input", function (e) {
                var t = e.target,
                  d = t.dataset;
                if (d.k) ({ l: L, c: C, h: S })[d.a][d.i][d.k] = t.value;
                if (t.id === "h_ob" || t.id === "h_days") arrive();
                if (t.id === "h_sup")
                  $("h_cty").value = t.value ? "Bangladesh" : "";
                if (t.id === "h_cur" && t.value === "BDT")
                  $("h_rate").value = 1;
                tally();
              });
              $("vForm").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.add) {
                  d.add === "l"
                    ? L.push(newLine())
                    : d.add === "c"
                      ? C.push(newCharge())
                      : S.push(newHs());
                  lines();
                }
                if (d.rm) {
                  ({ l: L, c: C, h: S })[d.rm].splice(+d.i, 1);
                  lines();
                }
                if (d.s) {
                  var i = $(d.for),
                    x = new Date((i.value || today()) + "T00:00:00Z");
                  x.setUTCDate(x.getUTCDate() + +d.s);
                  i.value = x.toISOString().slice(0, 10);
                  if (d.for === "h_ob") arrive();
                }
              });
              $("hd").innerHTML = H.map(function (h) {
                return "<th>" + h + "</th>";
              }).join("");
              $("bs").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.t) {
                  tab = d.t;
                  draw();
                }
                if (d.e) open(byNo(d.e));
                if (d.n) {
                  var r = byNo(d.n);
                  r[16] = TABS[TABS.indexOf(r[16]) + 1];
                  draw();
                  toast("PI " + r[2] + ": " + r[16]);
                }
              });
              $("fU").onchange =
                $("fF").onchange =
                $("fT").onchange =
                $("fQ").oninput =
                $("bShow").onclick =
                  draw;
              $("bNew").onclick = function () {
                open(null);
              };
              $("bBack").onclick = function () {
                show(false);
              };
              $("bSave").onclick = save;
              addEventListener("load", function () {
                var x = $("stExport");
                if (x)
                  x.onclick = function () {
                    $("bCsv").click();
                  };
              });
              draw();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
