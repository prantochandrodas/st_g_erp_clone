@extends('layouts.app')

@section('title', 'mbudget-ph-register · ST G-ERP')
@section('heading', 'mbudget-ph-register — Floors')

@section('page')
    @include('partials.master-data-tabs')

<main class="content">
          <link href="../../assets/css/datepicker.css" rel="stylesheet" />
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

            /* table */
            #ld .ld-top {
              overflow-x: auto;
              overflow-y: hidden;
              height: 14px;
              margin-top: 6px;
            }
            #ld .ld-top > div {
              height: 1px;
            }
            #ld .ld-scroll {
              overflow: auto;
              max-height: max(360px, calc(100vh - 390px));
              border-bottom: 1px solid var(--ln);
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
              padding: 11px 10px;
              border: 0;
              border-top: 2px solid var(--btn) !important;
              border-bottom: 1px solid var(--ln);
            }
            #ld th[data-c] {
              cursor: pointer;
              user-select: none;
            }
            #ld th.ld-money {
              border-top-color: #0f766e !important;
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
              padding: 9px 10px;
              border: 0;
              border-bottom: 1px solid var(--ln);
              white-space: nowrap;
              vertical-align: middle;
              color: var(--ink);
              background: #fff;
            }
            #ld tbody tr:hover td {
              background: #f5f6ff;
            }
            #ld .n {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            #ld .ld-clip {
              max-width: 210px;
              overflow: hidden;
              text-overflow: ellipsis;
            }
            #ld .ld-nil {
              color: #b6bfd0;
            }
            #ld th.ld-qty {
              border-top-color: var(--ac) !important;
            }
            #ld td {
              font-size: 12.5px;
            }
            #ld .ld-wrap {
              white-space: normal;
              overflow-wrap: anywhere;
            }
            #ld td.ld-desc {
              min-width: 170px;
              max-width: 200px;
              font-size: 12px;
            }
            #ld td.ld-piid {
              min-width: 165px;
              max-width: 200px;
            }
            #ld .ld-nil {
              color: #b6bfd0;
            }
            #ld .ld-bar {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              align-items: center;
            }
            #ld .ld-filters {
              display: contents;
            }
            #ld .ld-filters > select {
              width: auto;
              flex: 0 1 160px;
            }
            #ld .ld-filters > input {
              width: auto;
              flex: 1 1 120px;
              max-width: 200px;
            }
            #ld .ld-date {
              display: flex;
              gap: 5px;
              flex: 0 0 auto;
            }
            #ld .ld-date input {
              width: 148px;
            }
            #ld .ld-date button {
              flex: none;
              padding: 0 11px;
            }
            #ld .ld-date .ld-today {
              border: 0;
              background: var(--acs);
              color: #4338ca;
            }
            #ld .ld-search {
              flex: 0 1 230px;
            }
            #ld button.ld-toggle {
              display: none;
            }
            #ld .ld-kpis {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: center;
              margin-top: 14px;
            }
            #ld .ld-kpi {
              padding: 8px 14px;
              border: 1px solid var(--ln);
              border-radius: 12px;
              background: linear-gradient(#fff, #fbfcfe);
            }
            #ld .ld-kpi span {
              display: block;
              font-size: 11.5px;
              color: var(--mut);
            }
            #ld .ld-kpi b {
              display: block;
              font-size: 19px;
              font-weight: 800;
              font-variant-numeric: tabular-nums;
              overflow-wrap: anywhere;
            }
            #ld .ld-note {
              color: var(--mut);
              font-size: 12px;
            }
            #ld .ld-empty {
              text-align: center;
              padding: 44px 16px;
              color: var(--mut);
              white-space: normal;
            }
            #ld .ld-empty button {
              margin-top: 12px;
            }
            #ld .ld-pager {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: center;
              padding-top: 12px;
              color: var(--mut);
            }
            #ld .ld-pager select {
              width: auto;
              height: 36px;
            }
            #ld .ld-pager .ld-nav {
              display: flex;
              gap: 8px;
              margin-left: auto;
            }
            #ld td.ld-exp {
              display: none;
            }

            @container ld (max-width:900px) {
              #ld .ld-top {
                display: none;
              }
              #ld .ld-scroll {
                max-height: none;
                overflow: visible;
                border: 0;
                margin-top: 12px;
              }
              #ld table,
              #ld tbody {
                display: block;
                background: none;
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
                background: #fff;
              }
              #ld tbody td {
                display: block;
                min-width: 0;
                max-width: none;
                padding: 5px 0 !important;
                border: 0;
                background: none !important;
                text-align: left !important;
                white-space: normal;
                overflow-wrap: anywhere;
              }
              #ld tbody td::before {
                content: attr(data-l);
                display: block;
                font-size: 11px;
                font-weight: 600;
                color: var(--mut);
              }
              #ld td[data-l="Item"] {
                order: -2;
                grid-column: 1/-1;
                font-size: 14px;
                font-weight: 800;
                border-bottom: 1px solid var(--ln);
                padding-bottom: 9px !important;
              }
              #ld td[data-l="Value"] {
                font-size: 16px;
                font-weight: 800;
              }
              #ld td[data-l="Item"]::before {
                display: none;
              }
              #ld tr:not(.open) td.ld-more {
                display: none;
              }
              #ld td.ld-exp {
                display: block;
                grid-column: 1/-1;
                order: 9;
              }
              #ld tbody td.ld-exp::before {
                display: none;
              }
              #ld td.ld-exp button {
                width: 100%;
                height: 34px;
              }
              #ld tbody tr.ld-none {
                grid-column: 1/-1;
                display: block;
              }
              #ld tbody td.ld-empty {
                text-align: center !important;
              }
            }
            @container ld (max-width:760px) {
              #ld .ld-search {
                flex: 1 1 0;
              }
              #ld button.ld-toggle {
                display: inline-flex;
              }
              #ld .ld-filters {
                display: none;
                order: 5;
                flex: 1 1 100%;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
              }
              #ld .ld-filters.open {
                display: grid;
              }
              #ld .ld-filters > select,
              #ld .ld-filters > input {
                width: 100%;
                max-width: none;
              }
              #ld .ld-date {
                grid-column: 1/-1;
              }
              #ld .ld-date input {
                flex: 1;
                width: auto;
              }
              #ld #bCsv {
                order: 6;
                flex: 1 1 100%;
              }
              #ld .ld-kpis {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              #ld .ld-note {
                grid-column: 1/-1;
              }
            }
            @container ld (max-width:560px) {
              #ld .ld-card {
                padding: 11px;
                border-radius: 14px;
              }
              #ld tbody {
                grid-template-columns: minmax(0, 1fr);
              }
              #ld input,
              #ld select {
                font-size: 16px;
              }
              #ld .ld-kpi b {
                font-size: 16px;
              }
              #ld .ld-pager .ld-nav {
                flex: 1 1 100%;
              }
              #ld .ld-pager .ld-nav button {
                flex: 1;
              }
            }
            @media print {
              #ld .ld-bar,
              #ld .ld-top,
              #ld .ld-pager {
                display: none !important;
              }
              #ld .ld-scroll {
                max-height: none;
                overflow: visible;
              }
              #ld .ld-card {
                box-shadow: none;
                border: 0;
                padding: 0;
              }
              #ld th {
                position: static;
              }
              #ld td {
                white-space: normal;
              }
            }
          </style>

          <div id="ld">
            <section class="ld-card">
              <div class="ld-bar">
                <div class="ld-filters" id="filters">
                  <select id="fC" aria-label="Company">
                    <option value="">All companies</option>
                  </select>
                  <input
                    id="fJ"
                    placeholder="Job No"
                    aria-label="Job No"
                    list="lJ"
                    autocomplete="off"
                  />
                  <input
                    id="fB"
                    placeholder="Buyer"
                    aria-label="Buyer"
                    list="lB"
                    autocomplete="off"
                  />
                  <input
                    id="fS"
                    placeholder="Supplier"
                    aria-label="Supplier"
                    list="lS"
                    autocomplete="off"
                  />
                  <input
                    id="fI"
                    placeholder="Item"
                    aria-label="Item"
                    list="lI"
                    autocomplete="off"
                  />
                  <select id="fH" aria-label="Cost head">
                    <option value="">Every cost head</option>
                  </select>
                  <span class="ld-date"
                    ><button
                      type="button"
                      data-s="-1"
                      data-for="fF"
                      aria-label="Previous day"
                    >
                      ‹</button
                    ><input
                      type="date"
                      id="fF"
                      aria-label="PI date from"
                      data-dn-ready="1"
                      data-today-btn="1"
                    /><button
                      type="button"
                      data-s="1"
                      data-for="fF"
                      aria-label="Next day"
                    >
                      ›</button
                    ><button
                      type="button"
                      class="ld-today"
                      data-s="0"
                      data-for="fF"
                    >
                      Today
                    </button></span
                  >
                  <span class="ld-date"
                    ><button
                      type="button"
                      data-s="-1"
                      data-for="fT"
                      aria-label="Previous day"
                    >
                      ‹</button
                    ><input
                      type="date"
                      id="fT"
                      aria-label="PI date to"
                      data-dn-ready="1"
                      data-today-btn="1"
                    /><button
                      type="button"
                      data-s="1"
                      data-for="fT"
                      aria-label="Next day"
                    >
                      ›</button
                    ><button
                      type="button"
                      class="ld-today"
                      data-s="0"
                      data-for="fT"
                    >
                      Today
                    </button></span
                  >
                </div>
                <input
                  type="search"
                  id="fQ"
                  class="ld-search"
                  placeholder="Style, description, PI or LC file"
                  aria-label="Style, description, PI or LC file"
                />
                <button
                  type="button"
                  class="ld-toggle"
                  id="bFilter"
                  aria-expanded="false"
                  aria-controls="filters"
                >
                  Filters
                </button>
                <button type="button" class="ld-pri" id="bShow">Show</button>
                <button type="button" id="bClear" hidden>Clear</button>
                <button type="button" class="ld-pri" id="bCsv">
                  Export CSV
                </button>
              </div>
              <datalist id="lJ"></datalist><datalist id="lB"></datalist
              ><datalist id="lS"></datalist><datalist id="lI"></datalist>
              <div class="ld-kpis" id="kpis"></div>
              <div class="ld-top" id="topScroll"><div></div></div>
              <div class="ld-scroll" id="wrap">
                <table>
                  <thead>
                    <tr id="hd"></tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="ld-pager">
                <span id="count" role="status"></span>
                <select id="fSize" aria-label="Rows per page">
                  <option value="20">20 per page</option>
                  <option value="50">50 per page</option>
                  <option value="100">100 per page</option>
                </select>
                <div class="ld-nav">
                  <button type="button" id="bPrev">Previous</button
                  ><button type="button" class="ld-pri" id="bNext">Next</button>
                </div>
              </div>
            </section>
          </div>

          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              "use strict";
              var $ = function (i) {
                return document.getElementById(i);
              };

              /* ---------- static data ---------- */
              /* suppliers, merchandisers, descriptions used by the rows */
              var SV = "SILVER COMPOSITE TEXTILE MILLS LTD.(UNIT-3,TEXTILE)",
                MV = "MOVIMODA BANGLADESH LTD.",
                MX = "MAXIM LABEL & PACKAGING BD (PVT.) LTD.",
                SS = "SEVEN SKY ACCESSORIS LTD.",
                KH = "KHAN ACCESSORIES & PACKAGING";
              var TAG =
                  "HANG TAG WITH CHIP. AS PER BUYER APPROVAL. Used :Finishing",
                E22 =
                  "Width: 2.20 cm. Quality: 600 dnr. as per pp sample use quality. Used :sewing";
              var BB = "296926040SEVEN",
                CT = "5CTML(UNIT-3)/INV/2026/";
              /* company(A/K), PI date, PI no, PI ID, job no, buyer, style, cost head, item, description, qty, unit, rate, value, currency, supplier, BBLC, LC file, merchandiser */
              var D = [
                [
                  "A",
                  "2026-11-21",
                  "24392",
                  CT + "NFI/303",
                  "26531001",
                  "SILBON CLASICO, S.L.U",
                  "MENS LS SHIRT.",
                  "SHELL",
                  "100 % BCI COTTON CHECK DOBBY",
                  "",
                  700,
                  "YARD",
                  2.3,
                  1610,
                  "US Dollar",
                  SV,
                  "",
                  "",
                  "munna",
                ],
                [
                  "A",
                  "2026-11-21",
                  "24391",
                  CT + "NFL/303",
                  "26531001",
                  "SILBON CLASICO, S.L.U",
                  "MENS LS SHIRT.",
                  "SHELL",
                  "100 % BCI COTTON CHECK DOBBY",
                  "",
                  1650,
                  "YARD",
                  2.5,
                  4125,
                  "US Dollar",
                  SV,
                  "",
                  "",
                  "munna",
                ],
                [
                  "A",
                  "2026-05-31",
                  "24390",
                  "0000578",
                  "23141008",
                  "RENNER",
                  "POO_SS27_BEP_0002",
                  "TEST",
                  "INSPECTION CHARGE",
                  "Inspection FEE",
                  5000,
                  "PCS",
                  8.7014,
                  43506.92,
                  "Taka",
                  MV,
                  "",
                  "SIB-FAR-26-018",
                  "munna",
                ],
                [
                  "A",
                  "2026-07-31",
                  "24389",
                  "0000599",
                  "23141008",
                  "RENNER",
                  "POO_SS27_BEP_0002",
                  "TEST",
                  "INSPECTION FEE",
                  "",
                  12000,
                  "PCS",
                  7.2512,
                  87013.84,
                  "Taka",
                  MV,
                  "",
                  "SIB-FAR-26-018",
                  "munna",
                ],
                [
                  "A",
                  "2026-12-06",
                  "24388",
                  "MBDS011-OFKCL00220261206",
                  "26168010",
                  "PEPCO (POLAND)",
                  "LO339 BLACK",
                  "SEWING TRIMS",
                  "ALARM LABEL",
                  TAG,
                  3167,
                  "DOZEN",
                  0.385,
                  1219.3,
                  "US Dollar",
                  MX,
                  "",
                  "",
                  "AFTAB",
                ],
                [
                  "A",
                  "2026-12-06",
                  "24388",
                  "MBDS011-OFKCL00220261206",
                  "26168012",
                  "PEPCO (POLAND)",
                  "LO70-BLACK ADD. QTY",
                  "SEWING TRIMS",
                  "ALARM LABEL",
                  TAG,
                  3186,
                  "DOZEN",
                  0.385,
                  1226.61,
                  "US Dollar",
                  MX,
                  "",
                  "",
                  "AFTAB",
                ],
                [
                  "A",
                  "2026-11-24",
                  "24386",
                  "SEVEN SKY/AMIRA/162/2026",
                  "26168012",
                  "PEPCO (POLAND)",
                  "LO70-BLACK ADD. QTY",
                  "FINISHING TRIMS",
                  "ELASTIC",
                  "Width: 3.2 cm. Quality: 600 dnr. color: white. as per pp sample approval Used :sewing",
                  38858.4,
                  "YARD",
                  0.034,
                  1321.19,
                  "US Dollar",
                  SS,
                  BB,
                  "",
                  "emran",
                ],
                [
                  "A",
                  "2026-11-24",
                  "24386",
                  "SEVEN SKY/AMIRA/162/2026",
                  "26168005",
                  "PEPCO (POLAND)",
                  "SS27LO616",
                  "SEWING TRIMS",
                  "HANGER LOOP",
                  "Width: 5 mm. as per buyer approval. Used :sewing",
                  111341,
                  "YARD",
                  0.02,
                  2226.82,
                  "US Dollar",
                  SS,
                  BB,
                  "SIB-FAR-26-037",
                  "emran",
                ],
                [
                  "A",
                  "2026-11-24",
                  "24386",
                  "SEVEN SKY/AMIRA/162/2026",
                  "26168005",
                  "PEPCO (POLAND)",
                  "SS27LO616",
                  "FINISHING TRIMS",
                  "ELASTIC",
                  "width: 1.2 cm. quality: 600 dnr. color: white. Used :sewing",
                  239442,
                  "YARD",
                  0.02,
                  4788.84,
                  "US Dollar",
                  SS,
                  BB,
                  "SIB-FAR-26-037",
                  "emran",
                ],
                [
                  "A",
                  "2026-11-24",
                  "24385",
                  "SEVEN SKY/AMIRA/165/2026",
                  "26168006",
                  "PEPCO (POLAND)",
                  "LO089 LT. BLUE",
                  "FINISHING TRIMS",
                  "ELASTIC",
                  E22,
                  34692,
                  "YARD",
                  0.023,
                  797.92,
                  "US Dollar",
                  SS,
                  BB,
                  "",
                  "emran",
                ],
                [
                  "A",
                  "2026-11-24",
                  "24385",
                  "SEVEN SKY/AMIRA/165/2026",
                  "26168007",
                  "PEPCO (POLAND)",
                  "LO094 MD. GREEN",
                  "FINISHING TRIMS",
                  "ELASTIC",
                  E22,
                  105000,
                  "YARD",
                  0.023,
                  2415,
                  "US Dollar",
                  SS,
                  BB,
                  "",
                  "emran",
                ],
                [
                  "K",
                  "2026-11-18",
                  "24380",
                  "KAP/2026/0418",
                  "26102574",
                  "MAX FASHION",
                  "SS27-MX-114",
                  "PACKING",
                  "CARTON",
                  "7 ply export carton with side print",
                  4200,
                  "PCS",
                  1.18,
                  4956,
                  "US Dollar",
                  KH,
                  "",
                  "SIB-FAR-26-029",
                  "Samia",
                ],
                [
                  "K",
                  "2026-11-12",
                  "24372",
                  "INV-UK-0921",
                  "26404011",
                  "DELTEX",
                  "DTX-POLO-09",
                  "TEST",
                  "LAB TEST FEE",
                  "Colour fastness and shrinkage test",
                  12,
                  "PCS",
                  122.45,
                  1469.4,
                  "POUND",
                  "INTERTEK TESTING SERVICES",
                  "",
                  "",
                  "Wahid",
                ],
                [
                  "K",
                  "2026-11-05",
                  "24361",
                  "INV-UK-0877",
                  "26404011",
                  "DELTEX",
                  "DTX-POLO-09",
                  "SEWING TRIMS",
                  "WOVEN LABEL",
                  "Main label as per artwork",
                  17200,
                  "PCS",
                  0.0875,
                  1505.08,
                  "POUND",
                  "AVERY DENNISON",
                  "",
                  "",
                  "Wahid",
                ],
                [
                  "K",
                  "2026-10-28",
                  "24344",
                  "SG-INV-5520",
                  "26531001",
                  "SILBON CLASICO, S.L.U",
                  "MENS LS SHIRT.",
                  "FINISHING TRIMS",
                  "PRICE TICKET",
                  "Barcode sticker with price",
                  7600,
                  "PCS",
                  0.0786,
                  597.08,
                  "Singapore Dollar",
                  "SML SINGAPORE PTE LTD",
                  "",
                  "",
                  "munna",
                ],
              ];
              var CO = { A: "Shangu Apparels", K: "Shangu Knit" };
              var H = [
                "PI Date",
                "PI No",
                "PI ID",
                "Job No",
                "Buyer",
                "Style",
                "Cost Head",
                "Item",
                "Description",
                "Qty",
                "Unit",
                "Rate",
                "Value",
                "Cur.",
                "Supplier",
                "BBLC",
                "LC File",
                "Merchandiser",
              ];
              /* row index = column index + 1 (index 0 is the company) */
              var CLS = {
                  2: "ld-wrap ld-piid",
                  8: "ld-wrap ld-desc",
                  9: "n",
                  11: "n",
                  12: "n",
                },
                TH = {
                  6: "ld-money",
                  9: "ld-qty",
                  11: "ld-money",
                  12: "ld-money",
                };
              var KEEP = {
                0: 1,
                3: 1,
                4: 1,
                7: 1,
                9: 1,
                10: 1,
                12: 1,
                13: 1,
                14: 1,
              };
              var S = { page: 0, size: 20, sort: null, dir: 1 },
                list = D;

              /* ---------- helpers ---------- */
              function esc(v) {
                return String(v).replace(/[&<>"']/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function num(v, max) {
                return v.toLocaleString("en-US", {
                  minimumFractionDigits: max ? 0 : 2,
                  maximumFractionDigits: max || 2,
                });
              }
              function uniq(i) {
                return D.map(function (r) {
                  return r[i];
                })
                  .filter(function (v, k, a) {
                    return v && a.indexOf(v) === k;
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
              function val(i) {
                return $(i).value.trim().toLowerCase();
              }
              function has(v, q) {
                return !q || v.toLowerCase().indexOf(q) > -1;
              }
              function today() {
                var d = new Date();
                d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                return d.toISOString().slice(0, 10);
              }

              /* ---------- filter, summary, table ---------- */
              function apply() {
                var c = $("fC").value,
                  h = $("fH").value,
                  j = val("fJ"),
                  b = val("fB"),
                  s = val("fS"),
                  i = val("fI"),
                  q = val("fQ"),
                  a = $("fF").value,
                  z = $("fT").value;
                var bad = a && z && a > z;
                $("fF").classList.toggle("ld-bad", !!bad);
                $("fT").classList.toggle("ld-bad", !!bad);
                list = D.filter(function (r) {
                  return (
                    (!c || CO[r[0]] === c) &&
                    (!h || r[7] === h) &&
                    has(r[4], j) &&
                    has(r[5], b) &&
                    has(r[15], s) &&
                    has(r[8], i) &&
                    (bad || ((!a || r[1] >= a) && (!z || r[1] <= z))) &&
                    has([r[2], r[3], r[6], r[9], r[17]].join(" "), q)
                  );
                });
                if (S.sort !== null) {
                  var k = S.sort + 1;
                  list.sort(function (x, y) {
                    return (
                      (typeof x[k] === "number"
                        ? x[k] - y[k]
                        : x[k].localeCompare(y[k], undefined, {
                            numeric: true,
                          })) * S.dir
                    );
                  });
                }
                var n = [c, h, j, b, s, i, a, z].filter(Boolean).length;
                $("bFilter").textContent =
                  "Filters" + (n ? " (" + n + ")" : "");
                $("bClear").hidden = !(n || q);
                draw(bad);
              }
              function kpis(bad) {
                var sum = {
                  Taka: 0,
                  "US Dollar": 0,
                  POUND: 0,
                  "Singapore Dollar": 0,
                };
                list.forEach(function (r) {
                  sum[r[14]] = (sum[r[14]] || 0) + r[13];
                });
                var card = function (l, v) {
                  return (
                    '<div class="ld-kpi"><span>' +
                    l +
                    "</span><b>" +
                    v +
                    "</b></div>"
                  );
                };
                $("kpis").innerHTML =
                  card("Lines", list.length.toLocaleString("en-US")) +
                  Object.keys(sum)
                    .filter(function (k) {
                      return sum[k];
                    })
                    .map(function (k) {
                      return card("Value · " + esc(k), num(sum[k]));
                    })
                    .join("") +
                  '<span class="ld-note">' +
                  (bad
                    ? "“From” date is after “To” date, so dates are not applied."
                    : "Export CSV gives all " +
                      list.length.toLocaleString("en-US") +
                      " lines shown by these filters.") +
                  "</span>";
              }
              function cell(r, c) {
                var v = r[c + 1];
                if (v === "") return '<span class="ld-nil">—</span>';
                if (c === 9 || c === 12) return num(v);
                if (c === 11) return String(v);
                return esc(v);
              }
              function draw(bad) {
                var pages = Math.max(1, Math.ceil(list.length / S.size));
                S.page = Math.min(S.page, pages - 1);
                kpis(bad);
                $("hd").innerHTML = H.map(function (h, c) {
                  var k = [
                    TH[c] || "",
                    c === 9 || c === 11 || c === 12 ? "n" : "",
                  ]
                    .join(" ")
                    .trim();
                  return (
                    '<th tabindex="0" data-c="' +
                    c +
                    '"' +
                    (k ? ' class="' + k + '"' : "") +
                    (S.sort === c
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
                    .slice(S.page * S.size, (S.page + 1) * S.size)
                    .map(function (r) {
                      return (
                        "<tr>" +
                        H.map(function (h, c) {
                          var k = (
                            (CLS[c] || "") + (KEEP[c] ? "" : " ld-more")
                          ).trim();
                          return (
                            '<td data-l="' +
                            h +
                            '"' +
                            (k ? ' class="' + k + '"' : "") +
                            ">" +
                            cell(r, c) +
                            "</td>"
                          );
                        }).join("") +
                        '<td class="ld-exp"><button type="button" data-x aria-expanded="false">Show details</button></td></tr>'
                      );
                    })
                    .join("") ||
                  '<tr class="ld-none"><td class="ld-empty" colspan="18">No purchase line matches these filters.<br><button type="button" data-clear>Clear filters</button></td></tr>';
                $("count").textContent =
                  list.length.toLocaleString("en-US") +
                  " lines · page " +
                  (S.page + 1) +
                  " of " +
                  pages;
                $("bPrev").disabled = !S.page;
                $("bNext").disabled = S.page >= pages - 1;
                fit();
              }
              function refresh() {
                S.page = 0;
                apply();
              }
              function clearAll() {
                ["fC", "fJ", "fB", "fS", "fI", "fH", "fF", "fT", "fQ"].forEach(
                  function (i) {
                    $(i).value = "";
                  },
                );
                refresh();
              }

              /* top scrollbar kept in step with the table */
              var wrap = $("wrap"),
                bar = $("topScroll");
              function fit() {
                bar.firstElementChild.style.width = wrap.scrollWidth + "px";
                bar.style.visibility =
                  wrap.scrollWidth > wrap.clientWidth + 1 ? "" : "hidden";
              }
              bar.addEventListener("scroll", function () {
                wrap.scrollLeft = bar.scrollLeft;
              });
              wrap.addEventListener("scroll", function () {
                bar.scrollLeft = wrap.scrollLeft;
              });
              if (window.ResizeObserver) new ResizeObserver(fit).observe(wrap);

              /* ---------- export ---------- */
              function csv() {
                var rows = [["Company"].concat(H)].concat(
                  list.map(function (r) {
                    return [CO[r[0]]].concat(r.slice(1));
                  }),
                );
                var text = rows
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
                a.download = "Purchase-History.csv";
                a.click();
                setTimeout(function () {
                  URL.revokeObjectURL(a.href);
                }, 1000);
              }

              /* ---------- events ---------- */
              $("fC").innerHTML += opts(
                Object.keys(CO).map(function (k) {
                  return CO[k];
                }),
              );
              $("fH").innerHTML += opts(uniq(7));
              $("lJ").innerHTML = opts(uniq(4));
              $("lB").innerHTML = opts(uniq(5));
              $("lS").innerHTML = opts(uniq(15));
              $("lI").innerHTML = opts(uniq(8));
              $("ld").addEventListener("click", function (e) {
                var th = e.target.closest("th[data-c]");
                if (th) {
                  var c = +th.dataset.c,
                    x = wrap.scrollLeft;
                  S.dir = S.sort === c ? -S.dir : 1;
                  S.sort = c;
                  refresh();
                  wrap.scrollLeft = x;
                  return;
                }
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.for) {
                  var f = $(d.for);
                  if (d.s === "0") f.value = today();
                  else {
                    var dt = new Date((f.value || today()) + "T00:00:00Z");
                    dt.setUTCDate(dt.getUTCDate() + +d.s);
                    f.value = dt.toISOString().slice(0, 10);
                  }
                  refresh();
                }
                if ("x" in d) {
                  var o = t.closest("tr").classList.toggle("open");
                  t.setAttribute("aria-expanded", o);
                  t.textContent = o ? "Hide details" : "Show details";
                }
                if ("clear" in d) clearAll();
              });
              $("hd").addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === " ") {
                  e.preventDefault();
                  e.target.click();
                }
              });
              ["fC", "fH", "fF", "fT"].forEach(function (i) {
                $(i).addEventListener("change", refresh);
              });
              ["fJ", "fB", "fS", "fI", "fQ"].forEach(function (i) {
                $(i).addEventListener("input", refresh);
              });
              $("filters").addEventListener("keydown", function (e) {
                if (e.key === "Enter" && e.target.tagName === "INPUT")
                  refresh();
              });
              $("fSize").onchange = function () {
                S.size = +this.value;
                refresh();
              };
              $("bShow").onclick = refresh;
              $("bClear").onclick = clearAll;
              $("bCsv").onclick = csv;
              $("bFilter").onclick = function () {
                this.setAttribute(
                  "aria-expanded",
                  $("filters").classList.toggle("open"),
                );
              };
              $("bPrev").onclick = function () {
                S.page--;
                draw();
                wrap.scrollTop = 0;
              };
              $("bNext").onclick = function () {
                S.page++;
                draw();
                wrap.scrollTop = 0;
              };
              window.addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = csv;
              });
              apply();
            })();
          </script>
        </main>
@endsection

@push('scripts')

@endpush
