@extends('layouts.app')

@section('title', 'mbudget-pi-list · ST G-ERP')
@section('heading', 'mbudget-pi-list — Floors')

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
              <div>Checked by</div>
              <div>Approved by</div>
            </div></template
          >
          <div id="bs">
            <div class="panel newpi">
              <b>New PI for</b
              ><select id="nu" aria-label="Unit for new PI">
                <option>FKCL</option>
                <option>VAL</option></select
              ><button type="button" class="pri" id="bStart">Start</button
              ><span class="muted"
                >You will then choose the Confirmed bookings of one
                supplier.</span
              >
            </div>
            <div class="panel">
              <div class="tools">
                <select id="fU" aria-label="Company">
                  <option value="">All companies</option>
                  <option>FKCL</option>
                  <option>VAL</option>
                </select>
                <select id="fI" aria-label="Item">
                  <option value="">Every item</option>
                  <option>Accessories</option>
                  <option>Fabric</option>
                  <option>Service</option>
                </select>
                <select id="fS" aria-label="Step">
                  <option value="">Every step</option>
                  <option>Draft</option>
                  <option>Submitted</option>
                  <option>Approved</option>
                  <option>Rejected</option>
                  <option>Approved (old system)</option>
                </select>
                <span class="date"
                  ><button
                    type="button"
                    data-s="-1"
                    data-for="fF"
                    aria-label="From: previous day"
                  >
                    ‹</button
                  ><input type="date" id="fF" aria-label="From date" /><button
                    type="button"
                    data-s="1"
                    data-for="fF"
                    aria-label="From: next day"
                  >
                    ›</button
                  ><button type="button" class="today" data-today="fF">
                    Today
                  </button></span
                >
                <span class="date"
                  ><button
                    type="button"
                    data-s="-1"
                    data-for="fT"
                    aria-label="To: previous day"
                  >
                    ‹</button
                  ><input type="date" id="fT" aria-label="To date" /><button
                    type="button"
                    data-s="1"
                    data-for="fT"
                    aria-label="To: next day"
                  >
                    ›</button
                  ><button type="button" class="today" data-today="fT">
                    Today
                  </button></span
                >
                <input
                  type="search"
                  id="fQ"
                  class="grow"
                  placeholder="PI no, supplier, Job No or booking no"
                  aria-label="Search"
                />
                <button type="button" class="pri" id="bShow">Show</button>
              </div>
              <div class="err" id="err" role="alert"></div>
              <div class="scroll sticky">
                <table>
                  <thead>
                    <tr id="hd"></tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="muted" id="count"></div>
            </div>
          </div>
          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              var $ = function (i) {
                return document.getElementById(i);
              };
              var A = "Approved (old system)";
              /* static data: entry, pi no, supplier pi no, unit, date, value, item, supplier, merchant, bookings, job no */
              var D = [
                [
                  "26120813886",
                  "24392",
                  "5CTML(UNIT-3)/INV/2026/NFI/303",
                  "VAL",
                  "2026-11-21",
                  1610,
                  "Fabric",
                  "SILVER COMPOSITE TEXTILE MILLS LTD.(UNIT-3,TEXTILE)",
                  "munna",
                  1,
                  "26531001",
                ],
                [
                  "26120813885",
                  "24391",
                  "5CTML(UNIT-3)/INV/2026/NFL/303",
                  "VAL",
                  "2026-11-21",
                  4125,
                  "Fabric",
                  "SILVER COMPOSITE TEXTILE MILLS LTD.(UNIT-3,TEXTILE)",
                  "munna",
                  1,
                  "26531001",
                ],
                [
                  "26120813884",
                  "24390",
                  "0000578",
                  "",
                  "2026-05-31",
                  43506.92,
                  "Service",
                  "MOVIMODA BANGLADESH LTD.",
                  "munna",
                  0,
                  "",
                ],
                [
                  "26120813883",
                  "24389",
                  "0000599",
                  "",
                  "2026-07-31",
                  87013.84,
                  "Service",
                  "MOVIMODA BANGLADESH LTD.",
                  "munna",
                  0,
                  "",
                ],
                [
                  "26120800001",
                  "24388",
                  "MBDS011-OFKCL00220261206",
                  "FKCL",
                  "2026-12-06",
                  2442.11,
                  "Accessories",
                  "MAXIM LABEL & PACKAGING BD (PVT.) LTD.",
                  "AFTAB",
                  2,
                  "26168010",
                ],
                [
                  "26120700004",
                  "24386",
                  "SEVEN SKY/AMIRA/162/2026",
                  "FKCL",
                  "2026-11-24",
                  8336.83,
                  "Accessories",
                  "SEVEN SKY ACCESSORIS LTD.",
                  "emran",
                  3,
                  "26168005",
                ],
                [
                  "26120700003",
                  "24385",
                  "SEVEN SKY/AMIRA/165/2026",
                  "FKCL",
                  "2026-11-24",
                  9163.56,
                  "Accessories",
                  "SEVEN SKY ACCESSORIS LTD.",
                  "emran",
                  2,
                  "26168002",
                ],
                [
                  "26120700002",
                  "24384",
                  "701/88480/00140412202",
                  "FKCL",
                  "2026-12-01",
                  1121.1,
                  "Accessories",
                  "ADVANCE TRIMS SOLUTION BD LTD",
                  "wahid",
                  2,
                  "26500008",
                ],
                [
                  "26120700001",
                  "24383",
                  "ORIX/26-2020",
                  "FKCL",
                  "2026-12-03",
                  1173.69,
                  "Accessories",
                  "ORIX PACKAGING & ACCESSORIES.",
                  "emran",
                  1,
                  "26168006",
                ],
                [
                  "26120613882",
                  "24382",
                  "SAL/FKCL-26/26",
                  "VAL",
                  "2026-11-18",
                  4177.1,
                  "Accessories",
                  "SHAH ALI ACCESSORIES LTD.",
                  "emran",
                  4,
                  "2524048",
                ],
                [
                  "26120613881",
                  "24381",
                  "TR/VOY/2026/57",
                  "VAL",
                  "2026-12-02",
                  1726.02,
                  "Accessories",
                  "TRIM CARTA",
                  "AFTAB",
                  1,
                  "2624012",
                ],
                [
                  "26120613880",
                  "24380",
                  "TR/VOY/2026/51",
                  "FKCL",
                  "2026-11-12",
                  651.02,
                  "Accessories",
                  "TRIM CARTA",
                  "AFTAB",
                  3,
                  "26416004",
                ],
                [
                  "26120613879",
                  "24379",
                  "TR/VOY/2026/54",
                  "FKCL",
                  "2026-11-19",
                  4504.68,
                  "Accessories",
                  "TRIM CARTA",
                  "emran",
                  1,
                  "26168005",
                ],
                [
                  "26120613877",
                  "24377",
                  "RPH/VAL/19/2026",
                  "VAL",
                  "2026-11-19",
                  2206.86,
                  "Accessories",
                  "R.PH.LABEL & ACCESSORIES",
                  "munna",
                  10,
                  "2104003",
                ],
                [
                  "26120613876",
                  "24376",
                  "APIL/VAL/2026/603",
                  "FKCL",
                  "2026-11-30",
                  208,
                  "Accessories",
                  "AL-ARAFAH PACKAGING IND LTD.",
                  "osman",
                  1,
                  "2422012",
                ],
                [
                  "26120613875",
                  "24375",
                  "UNION 03090/SEP/2026",
                  "FKCL",
                  "2026-11-30",
                  53813.42,
                  "Accessories",
                  "UNION LABEL & ACCESSORIES LTD",
                  "wahid",
                  3,
                  "26318042",
                ],
                [
                  "26120613874",
                  "24373",
                  "26RK5858",
                  "VAL",
                  "2026-11-21",
                  624,
                  "Accessories",
                  "ECOTRIMS BANGLADESH LTD",
                  "munna",
                  1,
                  "1913016",
                ],
              ].map(function (r) {
                return [
                  r[0],
                  r[1],
                  r[2],
                  A,
                  r[3],
                  r[4],
                  r[5],
                  r[3] ? "US Dollar" : r[6] === "Service" ? "" : "US Dollar",
                  r[6],
                  r[7],
                  r[8],
                  r[9],
                  r[10],
                ];
              });
              /* PIs made on the PI Desk in this browser tab */
              var made = [];
              try {
                made = JSON.parse(sessionStorage.getItem("st-pi")) || [];
              } catch (e) {}
              D = made
                .map(function (p, i) {
                  var n = made.length - i;
                  return [
                    "2612280000" + n,
                    String(24392 + n),
                    p.no,
                    p.status,
                    p.unit,
                    p.date,
                    p.val,
                    "US Dollar",
                    "Accessories",
                    p.sup,
                    "System Administrator",
                    p.books.length,
                    p.books
                      .map(function (b) {
                        return b.split("/")[0];
                      })
                      .filter(function (v, k, a) {
                        return a.indexOf(v) === k;
                      })
                      .join(","),
                  ];
                })
                .concat(D);
              var H = [
                  "Entry No",
                  "PI No",
                  "Supplier PI No",
                  "Status",
                  "Unit",
                  "Date",
                  "PI Value",
                  "Currency",
                  "Item",
                  "Supplier Name",
                  "Merchant",
                  "Bookings",
                  "Job No",
                ],
                list = [],
                sk = -1,
                dir = 1;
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
              function iso(d) {
                return (
                  d.getFullYear() +
                  "-" +
                  ("0" + (d.getMonth() + 1)).slice(-2) +
                  "-" +
                  ("0" + d.getDate()).slice(-2)
                );
              }
              function draw() {
                var u = $("fU").value,
                  it = $("fI").value,
                  s = $("fS").value,
                  a = $("fF").value,
                  z = $("fT").value,
                  q = $("fQ").value.trim().toLowerCase();
                $("err").textContent =
                  a && z && a > z ? "From date is after To date." : "";
                list = D.filter(function (r) {
                  return (
                    (!u || r[4] === u) &&
                    (!it || r[8] === it) &&
                    (!s || r[3] === s) &&
                    (!a || r[5] >= a) &&
                    (!z || r[5] <= z) &&
                    (!q || r.join(" ").toLowerCase().indexOf(q) > -1)
                  );
                });
                if (sk > -1)
                  list.sort(function (x, y) {
                    return (
                      dir *
                      String(x[sk]).localeCompare(String(y[sk]), undefined, {
                        numeric: true,
                      })
                    );
                  });
                $("hd").innerHTML = H.map(function (h, i) {
                  return (
                    '<th aria-sort="' +
                    (i === sk
                      ? dir > 0
                        ? "ascending"
                        : "descending"
                      : "none") +
                    '"><button type="button" class="link sort" data-k="' +
                    i +
                    '">' +
                    h +
                    (i === sk ? (dir > 0 ? " ▲" : " ▼") : "") +
                    "</button></th>"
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
                              i === 6 ? money(v) : esc(v === "" ? "—" : v);
                            if (i === 1) c = "<b>" + c + "</b>";
                            if (i === 3)
                              c =
                                '<span class="pill' +
                                (v === "Draft"
                                  ? " soon"
                                  : v === "Rejected"
                                    ? " late"
                                    : "") +
                                '">' +
                                c +
                                "</span>";
                            return (
                              '<td data-l="' +
                              H[i] +
                              '"' +
                              (i === 2 || i === 9
                                ? ' class="full"'
                                : i === 6 || i === 11
                                  ? ' class="n"'
                                  : "") +
                              ">" +
                              c +
                              "</td>"
                            );
                          })
                          .join("") +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="empty" colspan="13">No PI matches these filters.</td></tr>';
                $("count").textContent =
                  list.length +
                  (list.length === 1 ? " row" : " rows") +
                  ", PI value USD " +
                  money(
                    list.reduce(function (t, r) {
                      return t + r[6];
                    }, 0),
                  );
              }
              function csv() {
                var a = document.createElement("a");
                a.href = URL.createObjectURL(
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
                a.download = "PI-Register.csv";
                a.click();
              }
              $("bs").addEventListener("click", function (e) {
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.s) {
                  var i = $(d.for),
                    x = i.value ? new Date(i.value + "T00:00") : new Date();
                  x.setDate(x.getDate() + +d.s);
                  i.value = iso(x);
                  draw();
                }
                if (d.today) {
                  $(d.today).value = iso(new Date());
                  draw();
                }
                if (d.k) {
                  dir = sk === +d.k ? -dir : 1;
                  sk = +d.k;
                  draw();
                }
              });
              $("bs").addEventListener("input", function (e) {
                if (e.target.id !== "nu") draw();
              });
              $("fF").onchange = $("fT").onchange = $("bShow").onclick = draw;
              $("bStart").onclick = function () {
                location.href = "merch-pi-desk.html#" + $("nu").value;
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
