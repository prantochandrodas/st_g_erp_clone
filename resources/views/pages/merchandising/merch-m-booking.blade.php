@extends('layouts.app')

@section('title', 'merch-m-booking · ST G-ERP')
@section('heading', 'merch-m-booking — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <style>
            #fe {
              --ln: #e6e8ee;
              --mut: #667085;
              --ink: #111827;
              --job: #14284b;
              color: var(--ink);
              min-width: 0;
            }
            #fe * {
              box-sizing: border-box;
            }
            #fe .box {
              background: #fff;
              border: 1px solid var(--ln);
              border-radius: 12px;
              padding: 14px 16px;
              margin-bottom: 12px;
              min-width: 0;
            }
            #fe .row {
              display: flex;
              flex-wrap: wrap;
              gap: 10px;
              align-items: center;
            }
            #fe input,
            #fe select {
              height: 38px;
              margin: 0;
              border: 1px solid var(--ln);
              border-radius: 9px;
              padding: 0 12px;
              background: #fff;
              color: var(--ink);
              font-size: 13px;
              min-width: 0;
            }
            #fe input:focus,
            #fe select:focus,
            #fe a:focus-visible,
            #fe th:focus-visible,
            #fe .chip:focus-visible {
              outline: 2px solid #6366f1;
              outline-offset: 1px;
            }
            #fe .btn {
              height: 38px;
              padding: 0 18px;
              border-radius: 9px;
            }
            #fe .err {
              color: #b42318;
              font-size: 13px;
            }
            #fe .chip {
              border: 1px solid var(--ln);
              background: #fff;
              color: var(--ink);
              border-radius: 99px;
              padding: 5px 12px;
              font-size: 12.5px;
              cursor: pointer;
            }
            #fe .chip.on {
              background: var(--job);
              border-color: var(--job);
              color: #fff;
            }
            #fe .sum {
              margin-left: auto;
              font-size: 13px;
              color: var(--mut);
            }
            #fe .sum b {
              color: var(--ink);
            }
            #fe .top {
              overflow-x: auto;
              height: 14px;
              margin-top: 10px;
            }
            #fe .top div {
              height: 1px;
            }
            #fe .scr {
              overflow: auto;
              max-height: max(320px, calc(100vh - 360px));
              border-top: 2px solid #111;
            }
            #fe table {
              width: max-content;
              min-width: 100%;
              border-collapse: separate;
              border-spacing: 0;
              font-size: 12.5px;
              margin: 0;
            }
            #fe th,
            #fe td {
              padding: 9px 10px;
              border-bottom: 1px solid var(--ln);
              white-space: nowrap;
              text-align: left;
              vertical-align: middle;
            }
            #fe th {
              position: sticky;
              top: 0;
              z-index: 2;
              background: #fff;
              color: var(--mut);
              font-size: 11.5px;
              text-transform: uppercase;
              cursor: pointer;
              user-select: none;
            }
            #fe th[aria-sort="ascending"]:after {
              content: " ▲";
            }
            #fe th[aria-sort="descending"]:after {
              content: " ▼";
            }
            #fe .n {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            #fe tbody tr:hover td {
              background: #f5f6ff;
            }
            #fe .job {
              font-weight: 700;
              color: var(--job);
              cursor: pointer;
              text-decoration: none;
            }
            #fe .st {
              display: inline-block;
              border-radius: 99px;
              padding: 3px 10px;
              font-weight: 600;
              font-size: 12px;
              background: #dcfce7;
              color: #166534;
            }
            #fe .st.new {
              background: #eef2ff;
              color: #3730a3;
            }
            #fe .none {
              padding: 36px;
              text-align: center;
              color: var(--mut);
            }
            #fe .foot {
              justify-content: space-between;
              margin-top: 10px;
              font-size: 13px;
              color: var(--mut);
            }
            #fe dialog {
              width: min(560px, 100%);
              height: 100%;
              max-height: 100%;
              margin: 0 0 0 auto;
              border: 0;
              padding: 0;
              background: #fff;
              color: var(--ink);
            }
            #fe dialog::backdrop {
              background: rgba(15, 23, 42, 0.5);
            }
            #fe .dh {
              position: sticky;
              top: 0;
              background: #0f172a;
              color: #fff;
              padding: 16px 18px;
              display: flex;
              justify-content: space-between;
              gap: 12px;
            }
            #fe .dh b {
              font-size: 18px;
              display: block;
            }
            #fe .dh button {
              background: none;
              border: 0;
              color: #fff;
              font-size: 20px;
              cursor: pointer;
              min-width: 40px;
            }
            #fe .it {
              margin: 12px 16px;
              border: 1px solid var(--ln);
              border-radius: 10px;
              padding: 12px;
              font-size: 13px;
            }
            #fe .it p {
              margin: 6px 0;
              color: var(--mut);
              overflow-wrap: anywhere;
            }
            @media (max-width: 767px) {
              #fe .box {
                padding: 12px;
              }
              #fe .flt > * {
                flex: 1 1 calc(50% - 10px);
              }
              #fe .flt [data-f="q"],
              #fe .flt .btn {
                flex-basis: 100%;
              }
              #fe input,
              #fe select {
                font-size: 16px;
                height: 42px;
              }
              #fe .sum {
                margin-left: 0;
                width: 100%;
              }
              #fe .top,
              #fe thead {
                display: none;
              }
              #fe .scr {
                border: 0;
                max-height: none;
                overflow: visible;
                margin-top: 12px;
              }
              #fe table,
              #fe tbody {
                display: block;
                width: 100%;
                min-width: 0;
              }
              #fe tbody tr {
                display: grid;
                grid-template-columns: 1fr 1fr;
                border: 1px solid var(--ln);
                border-radius: 10px;
                padding: 8px;
                margin-bottom: 10px;
              }
              #fe td {
                display: block;
                border: 0;
                padding: 5px 6px;
                white-space: normal;
                text-align: left;
                overflow-wrap: anywhere;
                min-width: 0;
              }
              #fe td:before {
                content: attr(data-l);
                display: block;
                font-size: 11px;
                color: var(--mut);
              }
              #fe td.w,
              #fe td.none {
                grid-column: 1/-1;
              }
            }
            @media print {
              #fe .top,
              #fe .flt,
              #fe .foot,
              #fe .chips {
                display: none !important;
              }
              #fe .scr {
                max-height: none;
                overflow: visible;
              }
              #fe table {
                width: 100%;
              }
              #fe th,
              #fe td {
                white-space: normal;
              }
              #fe th {
                position: static;
              }
            }
          </style>
          <link href="../../assets/css/datepicker.css" rel="stylesheet" />
          <style>
            #fe .flt .dt {
              display: flex;
              gap: 6px;
              align-items: center;
            }
            #fe .dt input {
              width: 150px;
            }
            #fe .today {
              border: 0;
              background: #eef2ff;
              color: #4338ca;
              border-radius: 8px;
              height: 34px;
              padding: 0 10px;
              font-size: 12px;
              cursor: pointer;
            }
            #fe .end {
              margin-left: auto;
            }
            #fe button:disabled {
              opacity: 0.5;
              cursor: not-allowed;
            }
            #fe input[type="checkbox"] {
              width: 20px;
              height: 20px;
              padding: 0;
              accent-color: #4f46e5;
              cursor: pointer;
            }
            #fe tr.sel td {
              background: #eef2ff;
            }
            #fe td.over {
              color: #b42318;
              font-weight: 700;
            }
            #fe .note {
              font-size: 12.5px;
              color: var(--mut);
              margin: 0 2px;
            }
            #fe dialog {
              width: min(440px, calc(100% - 24px));
              height: auto;
              max-height: 90vh;
              margin: auto;
              border-radius: 14px;
              padding: 20px;
            }
            #fe dialog h2 {
              font-size: 17px;
              margin: 0 0 8px;
            }
            #fe dialog input,
            #fe dialog textarea {
              width: 100%;
              margin: 8px 0;
              border: 1px solid var(--ln);
              border-radius: 9px;
              padding: 8px 12px;
              font-size: 16px;
            }
            #fe dialog .row {
              justify-content: flex-end;
              margin-top: 12px;
            }
            @media (max-width: 767px) {
              #fe .flt > .dt {
                flex: 1 1 100%;
              }
              #fe .dt .dn-wrap {
                flex: 1;
                min-width: 0;
              }
              #fe .dt input {
                width: 100%;
              }
              #fe .flt .end,
              #fe .flt a.btn {
                flex: 1 1 100%;
                margin: 0;
              }
              #fe td.w {
                grid-column: 1/-1;
              }
            }
            #fe a.btn {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              text-decoration: none;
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
          <style>
            #fe .tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              margin-top: 8px;
              border-bottom: 1px solid var(--ln);
            }
            #fe .tab {
              border: 0;
              background: none;
              border-bottom: 3px solid transparent;
              padding: 10px 12px;
              font-weight: 600;
              font-size: 13px;
              white-space: nowrap;
              cursor: pointer;
              color: var(--ink);
            }
            #fe .tab small {
              color: var(--mut);
              font-weight: 400;
              margin-left: 4px;
            }
            #fe .tab.on {
              border-bottom-color: var(--ink);
            }
            #fe .cut {
              display: block;
              max-width: 190px;
              overflow: hidden;
              text-overflow: ellipsis;
            }
            #fe .st.old {
              background: #f1f5f9;
              color: #475569;
            }
            #fe .st.part {
              background: #fef3c7;
              color: #92400e;
            }
            #fe .mid {
              color: var(--mut);
              font-size: 12.5px;
            }
            @media (max-width: 767px) {
              #fe .flt .mid {
                flex-basis: 100%;
              }
              #fe .flt input[type="date"] {
                flex: 1 1 calc(50% - 10px);
              }
              #fe .cut {
                max-width: none;
                white-space: normal;
              }
            }
            @media print {
              #fe .tabs {
                display: none;
              }
              #fe .cut {
                max-width: none;
                white-space: normal;
              }
            }
          </style>
          <style>
            #fe [hidden] {
              display: none !important;
            }
            #fe .hd {
              display: flex;
              justify-content: space-between;
              gap: 12px;
              flex-wrap: wrap;
              align-items: flex-start;
            }
            #fe .hd h2 {
              font-size: 19px;
              margin: 0;
              font-weight: 700;
            }
            #fe .sub {
              font-size: 12.5px;
              color: var(--mut);
              margin: 4px 0 0;
            }
            #fe .warn {
              margin-top: 14px;
              background: #fff7e6;
              border: 1px solid #fde2b0;
              color: #a16207;
              border-radius: 10px;
              padding: 10px 14px;
              font-weight: 600;
              font-size: 13px;
            }
            #fe .form {
              display: grid;
              grid-template-columns: repeat(6, minmax(0, 1fr));
              gap: 10px 12px;
            }
            #fe .form label {
              display: block;
              font-size: 12.5px;
              color: var(--mut);
              min-width: 0;
              margin: 0;
            }
            #fe .form input {
              width: 100%;
              margin-top: 4px;
              background: #f8fafc;
              color: var(--ink);
            }
            #fe .form .wide {
              grid-column: span 2;
            }
            #fe .step {
              display: flex;
              gap: 4px;
              align-items: flex-end;
            }
            #fe .step button {
              height: 38px;
              margin-top: 4px;
              border: 1px solid var(--ln);
              background: #fff;
              border-radius: 8px;
              color: var(--mut);
              padding: 0 8px;
            }
            #fe .det h3 {
              font-size: 14.5px;
              font-weight: 700;
              margin: 0 0 10px;
            }
            #fe .det th {
              cursor: default;
            }
            #fe .neg {
              color: #e11d48;
              font-weight: 700;
            }
            #fe .amt {
              display: flex;
              justify-content: space-between;
              font-weight: 700;
              padding: 10px;
              border-bottom: 1px solid var(--ln);
            }
            @media (max-width: 1199px) {
              #fe .form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
              }
            }
            @media (max-width: 767px) {
              #fe .form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              #fe .form .wide {
                grid-column: 1/-1;
              }
              #fe .lines table {
                display: none;
              }
              #fe .lines .lm {
                display: block;
              }
            }
            @media (max-width: 479px) {
              #fe .form {
                grid-template-columns: 1fr;
              }
            }
            #fe .lm {
              display: none;
            }
            @media print {
              #fe .det .form {
                grid-template-columns: repeat(3, 1fr);
              }
              #fe .step button {
                display: none;
              }
              #fe .lines table {
                display: table;
              }
            }
          </style>
          <div id="fe">
            <div id="feList">
              <div class="box">
                <div class="row flt no-print">
                  <select data-f="unit" aria-label="Unit">
                    <option value="">All units</option>
                    <option>FKCL</option>
                    <option>VAL</option>
                  </select>
                  <select
                    data-f="sup"
                    aria-label="Supplier"
                    style="max-width: 200px"
                  >
                    <option value="">All Supplier</option>
                  </select>
                  <select data-f="merchant" aria-label="Merchant">
                    <option value="">All Merchant</option>
                  </select>
                  <span class="mid">Book Date</span>
                  <input
                    type="date"
                    data-f="from"
                    aria-label="Book date from"
                  /><input type="date" data-f="to" aria-label="Book date to" />
                  <input
                    data-f="q"
                    placeholder="Search"
                    aria-label="Search"
                    style="flex: 1; min-width: 180px"
                  />
                  <button class="btn" type="button" id="feShow">Show</button>
                  <button class="btn end" type="button" id="feXls">
                    Excel
                  </button>
                </div>
                <span class="err" id="feFe" role="alert"></span>
                <div class="tabs no-print" id="feTabs"></div>
                <div class="top no-print" id="feTop"><div></div></div>
                <div class="scr" id="feScr">
                  <table>
                    <thead>
                      <tr></tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
                <div class="row foot">
                  <span id="feInfo"></span>
                  <div class="row">
                    <span class="sum" id="feSum"></span
                    ><select
                      id="feSize"
                      class="no-print"
                      aria-label="Rows per page"
                    >
                      <option value="100">100 rows</option>
                      <option value="25">25 rows</option>
                      <option value="10">10 rows</option></select
                    ><button type="button" class="btn no-print" id="fePrev">
                      Previous</button
                    ><button type="button" class="btn no-print" id="feNext">
                      Next
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="det" id="feDet" hidden></div>
          </div>
          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              function $(i) {
                return document.getElementById(i);
              }
              function all(x) {
                return [].slice.call(document.querySelectorAll("#fe " + x));
              }
              function esc(v) {
                return String(v).replace(/[&<>"]/g, function (c) {
                  return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                  }[c];
                });
              }
              function num(v) {
                return v == null
                  ? ""
                  : v.toLocaleString("en-US", {
                      minimumFractionDigits: 2,
                      maximumFractionDigits: 2,
                    });
              }
              var L = "LPP SA",
                MB = "MARUBENI FASHION LINK, JAP",
                SH = "SHANGHAI TEXTILE IMPORT & EXPORT CO. LTD",
                PP = "PEPCO (POLAND)",
                SIL = "SILBON CLASICO, S.L.U",
                FK = "FARSEEING KNIT COMPOSITE LTD",
                FV = "FAST VALUE GLOBAL BD LTD",
                SV = "SILVER COMPOSITE TEXTILE MILLS LTD.(UNIT-3,TEXTILE)",
                SS = "SEVEN SKY ACCESSORIS LTD.",
                CT = "5CTML(UNIT-3)/INV/2026/NF…",
                T1 = "LC at 120 Days",
                T9 = "LC at 90 Days";
              /* unit, item (F/A), buyer, booking no, book date, amount, supplier, del date, merchant, mode, term, source (O/N), PI no, PI date, PI value, receive */
              var data = [
                [
                  "FKCL",
                  "A",
                  L,
                  "25257015/11",
                  "2026-12-13",
                  672,
                  "INDEX ACCESSORIES LTD.",
                  "2026-12-13",
                  "RASHED",
                  "Sea",
                  T1,
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  L,
                  "25257015/10",
                  "2026-12-13",
                  12669.2,
                  "MOTHER DESIGN STITCH",
                  "2026-12-13",
                  "RASHED",
                  "Sea",
                  T1,
                  "N",
                  "MDS/200/2026",
                  "2026-12-12",
                  12669.2,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  MB,
                  "26500007/3",
                  "2026-12-12",
                  124.43,
                  FV,
                  "2026-12-20",
                  "wahid",
                  "Sea",
                  T9,
                  "N",
                  "LULB-3-26-0724",
                  "2026-12-10",
                  124.43,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  SH,
                  "25285008/3",
                  "2026-12-10",
                  0.63,
                  FK,
                  "2026-12-10",
                  "RASHED",
                  "Road",
                  "FOC",
                  "N",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  L,
                  "25257015/9",
                  "2026-12-09",
                  1264.2,
                  FK,
                  "2026-12-10",
                  "RASHED",
                  "Road",
                  "FOC",
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  SH,
                  "25285008/2",
                  "2026-12-09",
                  5.4,
                  FK,
                  "2026-12-09",
                  "RASHED",
                  "Road",
                  "FOC",
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  MB,
                  "26500008/4",
                  "2026-12-08",
                  28.22,
                  FV,
                  "2026-12-21",
                  "wahid",
                  "Sea",
                  T9,
                  "N",
                  "LULB-3-26-0688",
                  "2026-11-29",
                  283.37,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  MB,
                  "26500002/5",
                  "2026-12-08",
                  1394.3,
                  "ELITE TRIMS & PACKAGING",
                  "2026-12-14",
                  "wahid",
                  "Sea",
                  T9,
                  "N",
                  "ELITE/FARSEEING/2026/02",
                  "2026-12-03",
                  6609.47,
                  "PARTIAL",
                ],
                [
                  "VAL",
                  "F",
                  "",
                  "26531001/1",
                  "2026-12-08",
                  null,
                  SV,
                  "2026-12-31",
                  "munna",
                  "Sea",
                  T9,
                  "O",
                  "",
                  "",
                  null,
                  "",
                ],
                [
                  "FKCL",
                  "A",
                  "TAKKO",
                  "1913019/3",
                  "2026-12-08",
                  1008,
                  "SHAH ALI ACCESSORIES LTD.",
                  "2026-12-20",
                  "munna",
                  "Sea",
                  T1,
                  "N",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  L,
                  "25257015/7",
                  "2026-12-08",
                  1240,
                  FK,
                  "2026-12-08",
                  "RASHED",
                  "Road",
                  "FOC",
                  "N",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  PP,
                  "26168012/6",
                  "2026-12-08",
                  125.01,
                  SS,
                  "2026-12-10",
                  "AFTAB",
                  "Sea",
                  T1,
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "VAL",
                  "F",
                  SIL,
                  "26531001/2",
                  "2026-12-08",
                  1610,
                  SV,
                  "2026-12-31",
                  "munna",
                  "Sea",
                  T9,
                  "O",
                  CT,
                  "2026-11-21",
                  1610,
                  "",
                ],
                [
                  "VAL",
                  "F",
                  SIL,
                  "26531001/3",
                  "2026-12-08",
                  4125,
                  SV,
                  "2026-12-31",
                  "munna",
                  "Sea",
                  T9,
                  "O",
                  CT,
                  "2026-11-21",
                  4125,
                  "",
                ],
                [
                  "FKCL",
                  "A",
                  PP,
                  "26168006/7",
                  "2026-12-08",
                  85.8,
                  SS,
                  "2026-12-10",
                  "AFTAB",
                  "Sea",
                  T1,
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  PP,
                  "26168010/6",
                  "2026-12-08",
                  0.32,
                  "DAFFODILS INTERNATIONAL",
                  "2026-12-07",
                  "AFTAB",
                  "Sea",
                  T1,
                  "N",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
                [
                  "FKCL",
                  "A",
                  "",
                  "25339010/12",
                  "2026-12-07",
                  null,
                  "BABYLON TRIMS LTD",
                  "2026-12-12",
                  "SAMIYA4",
                  "Road",
                  "FOC",
                  "N",
                  "",
                  "",
                  null,
                  "",
                ],
                [
                  "VAL",
                  "A",
                  "EUROFILE CONFECCION",
                  "2628019/8",
                  "2026-12-07",
                  8.6,
                  "TRIM CARTA",
                  "2026-12-07",
                  "SAMIYA4",
                  "Sea",
                  T1,
                  "O",
                  "",
                  "",
                  null,
                  "PENDING",
                ],
              ].map(function (r) {
                return {
                  unit: r[0],
                  item: r[1] === "F" ? "Fabric" : "Accessories",
                  buyer: r[2],
                  no: r[3],
                  job: r[3].split("/")[0],
                  date: r[4],
                  amt: r[5],
                  cur: "US Dollar",
                  sup: r[6],
                  del: r[7],
                  bunit: r[0],
                  place: r[0],
                  merchant: r[8],
                  mode: r[9],
                  term: r[10],
                  source: r[11] === "O" ? "Own Source" : "Nominated",
                  type: "PI",
                  pino: r[12],
                  pidate: r[13],
                  pival: r[14],
                  got: 0,
                  recv: r[15],
                  st: "Old system",
                };
              });
              var K = [
                "unit",
                "item",
                "buyer",
                "no",
                "job",
                "date",
                "amt",
                "cur",
                "sup",
                "del",
                "bunit",
                "place",
                "merchant",
                "mode",
                "term",
                "source",
                "type",
                "pino",
                "pidate",
                "pival",
                "got",
                "recv",
                "st",
              ];
              var H = [
                "Unit",
                "Item",
                "Buyer",
                "Booking No",
                "Job No",
                "Book Date",
                "Book Amount",
                "Currency",
                "Supplier",
                "Del. Date",
                "Booked Unit",
                "Delivery Place",
                "Merchant",
                "Del Mode",
                "Payment Term",
                "Source",
                "PI / Bill",
                "PI No",
                "PI Date",
                "PI Value",
                "Received",
                "Receive",
                "Status",
              ];
              var NUM = { amt: 1, pival: 1, got: 1 },
                CUT = { buyer: 1, sup: 1, pino: 1 };
              var TABS = [
                [
                  "All",
                  function () {
                    return true;
                  },
                ],
                [
                  "Fabric",
                  function (o) {
                    return o.item === "Fabric";
                  },
                ],
                [
                  "Accessories",
                  function (o) {
                    return o.item === "Accessories";
                  },
                ],
                [
                  "Without PI / Bill",
                  function (o) {
                    return !o.pino;
                  },
                ],
                [
                  "Receive pending",
                  function (o) {
                    return o.recv === "PENDING" || o.recv === "PARTIAL";
                  },
                ],
              ];
              var f = {},
                tab = 0,
                list = [],
                sort = "",
                dir = 1,
                page = 1,
                size = 100,
                printing = false;
              var fields = all("[data-f]"),
                det = $("feDet"),
                head = document.querySelector("#fe thead tr"),
                body = document.querySelector("#fe tbody"),
                scr = $("feScr"),
                top_ = $("feTop");
              ["sup", "merchant"].forEach(function (k) {
                var sel = document.querySelector("#fe [data-f=" + k + "]");
                data
                  .map(function (o) {
                    return o[k];
                  })
                  .filter(function (v, i, a) {
                    return a.indexOf(v) === i;
                  })
                  .sort()
                  .forEach(function (v) {
                    sel.add(new Option(v, v));
                  });
              });
              function text(o, k) {
                return NUM[k] ? num(o[k]) : o[k];
              }
              head.innerHTML = H.map(function (h, i) {
                return (
                  '<th tabindex="0" data-k="' +
                  K[i] +
                  '"' +
                  (NUM[K[i]] ? ' class="n"' : "") +
                  ">" +
                  h +
                  "</th>"
                );
              }).join("");
              function fit() {
                var t = scr.firstElementChild;
                top_.firstElementChild.style.width = t.scrollWidth + "px";
                top_.style.visibility =
                  t.scrollWidth > scr.clientWidth ? "visible" : "hidden";
              }
              function draw() {
                var q = (f.q || "").toLowerCase();
                var base = data.filter(function (o) {
                  return (
                    (!f.unit || o.unit === f.unit) &&
                    (!f.sup || o.sup === f.sup) &&
                    (!f.merchant || o.merchant === f.merchant) &&
                    (!f.from || o.date >= f.from) &&
                    (!f.to || o.date <= f.to) &&
                    (!q ||
                      K.map(function (k) {
                        return o[k];
                      })
                        .join(" ")
                        .toLowerCase()
                        .indexOf(q) > -1)
                  );
                });
                list = base.filter(TABS[tab][1]);
                if (sort)
                  list.sort(function (a, b) {
                    var x = a[sort],
                      y = b[sort];
                    return (
                      dir *
                      (NUM[sort]
                        ? (x || 0) - (y || 0)
                        : x.localeCompare(y, undefined, { numeric: true }))
                    );
                  });
                var pages = Math.max(1, Math.ceil(list.length / size));
                page = Math.min(page, pages);
                body.innerHTML =
                  (printing ? list : list.slice((page - 1) * size, page * size))
                    .map(function (o) {
                      return (
                        "<tr>" +
                        K.map(function (k, i) {
                          var raw = text(o, k),
                            v = esc(raw);
                          if (v && CUT[k])
                            v =
                              '<span class="cut" title="' +
                              v +
                              '">' +
                              v +
                              "</span>";
                          if (k === "no")
                            v =
                              '<a class="job" tabindex="0" data-no="' +
                              v +
                              '">' +
                              v +
                              "</a>";
                          if (v && (k === "recv" || k === "st"))
                            v =
                              '<span class="st ' +
                              (raw === "PARTIAL" ? "part" : "old") +
                              '">' +
                              v +
                              "</span>";
                          return (
                            '<td data-l="' +
                            H[i] +
                            '" class="' +
                            (NUM[k] ? "n" : CUT[k] ? "w" : "") +
                            '">' +
                            (v || "—") +
                            "</td>"
                          );
                        }).join("") +
                        "</tr>"
                      );
                    })
                    .join("") ||
                  '<tr><td class="none" colspan="23">No booking matches. Change a filter or choose another tab.</td></tr>';
                $("feTabs").innerHTML = TABS.map(function (t, i) {
                  return (
                    '<button type="button" class="tab' +
                    (i === tab ? " on" : "") +
                    '" data-t="' +
                    i +
                    '" aria-pressed="' +
                    (i === tab) +
                    '">' +
                    t[0] +
                    "<small>" +
                    base.filter(t[1]).length.toLocaleString("en-US") +
                    "</small></button>"
                  );
                }).join("");
                all("th").forEach(function (th) {
                  if (th.dataset.k === sort)
                    th.setAttribute(
                      "aria-sort",
                      dir > 0 ? "ascending" : "descending",
                    );
                  else th.removeAttribute("aria-sort");
                });
                $("feInfo").textContent =
                  list.length.toLocaleString("en-US") +
                  " rows · page " +
                  page +
                  " of " +
                  pages;
                $("feSum").innerHTML =
                  "Book amount <b>" +
                  num(
                    list.reduce(function (t, o) {
                      return t + (o.amt || 0);
                    }, 0),
                  ) +
                  "</b>";
                $("fePrev").hidden = page < 2;
                $("feNext").disabled = page >= pages;
                fit();
              }
              function apply() {
                fields.forEach(function (e) {
                  f[e.dataset.f] = e.value.trim();
                });
                var bad = f.from && f.to && f.from > f.to;
                $("feFe").textContent = bad
                  ? "From date is after To date."
                  : "";
                if (bad) return;
                page = 1;
                draw();
              }
              function excel() {
                var o = current(),
                  rows = o
                    ? [SH2].concat(status(o))
                    : [H].concat(
                        list.map(function (o) {
                          return K.map(function (k) {
                            return text(o, k);
                          });
                        }),
                      );
                var csv = rows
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
                  new Blob(["\ufeff" + csv], { type: "text/csv" }),
                );
                a.download = o
                  ? "Booking-" + o.job + "-status.csv"
                  : "Booking-Register.csv";
                a.click();
              }
              /* old-system booking number and PI number, keyed by register reference */
              var OLD = {
                "25257015/11": "31993",
                "25257015/10": "31989",
                "26500007/3": "31956",
                "25285008/3": "31954",
                "25257015/9": "31932",
                "25285008/2": "31933",
                "26500008/4": "31907",
                "26500002/5": "31911",
                "26531001/1": "31896",
                "1913019/3": "31903",
                "25257015/7": "31899",
                "26168012/6": "31902",
                "26531001/2": "31897",
                "26531001/3": "31898",
                "26168006/7": "31901",
                "26168010/6": "31900",
              };
              var PIN = {
                "25257015/10": "24413",
                "26500007/3": "24408",
                "26500002/5": "24401",
                "26500008/4": "24394",
              };
              var SH2 = [
                "SL",
                "Job No",
                "PO No",
                "Name",
                "Item Description",
                "Item Color",
                "Code Spec",
                "Size",
                "UOM",
                "Required Qty",
                "Booking",
                "Rcv Qty",
                "Supp Balance",
                "Issue Qty",
                "Balance",
              ];
              function status(o) {
                if (o.job !== "25257015") return [];
                return [
                  ["L", 705.25, 8472],
                  ["M", 808.85, 9708],
                  ["S", 536.9, 6444],
                  ["XL", 550.2, 6612],
                ].map(function (r, i) {
                  return [
                    i + 1,
                    o.job,
                    "",
                    "PRICE TAG",
                    "Price TAg",
                    "99X",
                    "",
                    r[0],
                    "PCS",
                    num(r[1]),
                    num(r[2]),
                    num(0),
                    num(-r[2]),
                    num(0),
                    num(0),
                  ];
                });
              }
              function current() {
                var m = /^#b=(.+)$/.exec(location.hash);
                if (!m) return null;
                var no = decodeURIComponent(m[1]);
                return (
                  data.filter(function (x) {
                    return x.no === no;
                  })[0] || null
                );
              }
              function us(d) {
                return d
                  ? d.slice(5, 7) + "/" + d.slice(8) + "/" + d.slice(0, 4)
                  : "";
              }
              function field(label, v, cls, ph) {
                return (
                  '<label class="' +
                  (cls || "") +
                  '">' +
                  label +
                  '<input readonly value="' +
                  esc(v || "") +
                  '" placeholder="' +
                  (ph || "") +
                  '"></label>'
                );
              }
              function date(label, v) {
                return (
                  "<label>" +
                  label +
                  '<span class="step"><button type="button" disabled aria-hidden="true">‹</button><input readonly value="' +
                  us(v) +
                  '" placeholder="mm/dd/yyyy"><button type="button" disabled aria-hidden="true">›</button></span></label>'
                );
              }
              function route() {
                var o = current();
                $("feList").hidden = !!o;
                det.hidden = !o;
                if (!o) {
                  det.innerHTML = "";
                  fit();
                  return;
                }
                var ours = o.job === "25257015",
                  rows = status(o),
                  pi = [PIN[o.no] || o.pino, o.pidate]
                    .filter(Boolean)
                    .join(" · ");
                det.innerHTML =
                  '<div class="box"><div class="hd"><div><h2>Booking No ' +
                  esc(OLD[o.no] || o.no) +
                  ' <span class="st old">' +
                  o.st +
                  '</span></h2><p class="sub">' +
                  [
                    o.unit,
                    "Job No " + o.job,
                    o.no,
                    o.buyer,
                    ours ? "Budget: <b>326110001</b>" : "",
                    ours ? "Budget Approved By MANAGEMENT" : "",
                  ]
                    .map(function (v, i) {
                      return i > 3 ? v : esc(v);
                    })
                    .filter(Boolean)
                    .join(" · ") +
                  '</p></div><div class="row no-print"><button type="button" class="chip" data-print>Print booking</button><button type="button" class="btn" data-back>Register</button></div></div><div class="warn">This booking came from the old system. Its lines were not kept there; the header is shown as it was stored and it is read-only.</div></div>' +
                  '<div class="box"><div class="form">' +
                  field("Supplier Name *", o.sup) +
                  field("Origin Name", ours ? "Bangladesh" : "") +
                  field("Con. Person", "") +
                  field("Status", "N") +
                  date("Book Date *", o.date) +
                  date("Del. Date *", o.del) +
                  date("Required Date") +
                  date("ETD Date") +
                  date("ETA Port") +
                  date("Inhouse Date") +
                  field("Del Mode", o.mode) +
                  field("Load Port", "") +
                  field("Destination", "") +
                  field("Del Place", o.place) +
                  field("Booking Unit", o.bunit) +
                  field("Currency", o.cur) +
                  field(
                    "Exch. Rate (Taka / US$)",
                    "",
                    "",
                    "needed for a Taka booking",
                  ) +
                  field("Pay Term", o.term) +
                  field("Booking Desc", "", "wide") +
                  field("Note", "", "wide") +
                  field("PI NO", pi) +
                  field("Receive", o.recv) +
                  "</div></div>" +
                  '<div class="box lines"><h3>Booking lines</h3><div class="scr"><table><thead><tr>' +
                  [
                    "SL",
                    "PO/Lot",
                    "Item Name",
                    "Desc",
                    "GMT Color",
                    "GMT Size",
                    "Item Size",
                    "Code Spec",
                    "GMT Qty",
                    "Req Qty",
                    "Excess Book",
                    "Unit",
                    "W(%)",
                    "Booking Qty",
                    "Rate",
                    "Total Amount",
                  ]
                    .map(function (h) {
                      return "<th>" + h + "</th>";
                    })
                    .join("") +
                  '</tr></thead><tbody><tr><td colspan="16">The old system did not keep booking lines.</td></tr></tbody></table></div><p class="note lm">The old system did not keep booking lines.</p><div class="amt"><span>Book Amount</span><span>' +
                  (num(o.amt) || "—") +
                  '</span></div><p class="note" style="margin-top:10px">Total Amount = Booking Qty × Rate · Excess = Booking Qty − Req Qty · * line not from the ' +
                  o.item.toLowerCase() +
                  " estimation</p></div>" +
                  '<div class="box"><h3>' +
                  o.item +
                  " Booking Status of Job " +
                  esc(o.job) +
                  ' (old system)</h3><p class="note">' +
                  (rows.length
                    ? "Showing 4 of 272 line(s) · required, booked, received, issued per item · read-only"
                    : "No status lines are stored for this job.") +
                  "</p>" +
                  (rows.length
                    ? '<div class="scr" style="margin-top:8px"><table><thead><tr>' +
                      SH2.map(function (h, i) {
                        return (
                          "<th" +
                          (i > 8 ? ' class="n"' : "") +
                          ">" +
                          h +
                          "</th>"
                        );
                      }).join("") +
                      "</tr></thead><tbody>" +
                      rows
                        .map(function (r) {
                          return (
                            "<tr>" +
                            r
                              .map(function (v, i) {
                                return (
                                  '<td data-l="' +
                                  SH2[i] +
                                  '" class="' +
                                  (i > 8 ? "n" : "") +
                                  (i === 12 ? " neg" : "") +
                                  (i === 3 || i === 4 ? " w" : "") +
                                  '">' +
                                  (v === "" ? "—" : esc(v)) +
                                  "</td>"
                                );
                              })
                              .join("") +
                            "</tr>"
                          );
                        })
                        .join("") +
                      "</tbody></table></div>"
                    : "") +
                  "</div>";
                det.scrollIntoView({ block: "start" });
              }
              det.onclick = function (e) {
                if (e.target.closest("[data-print]")) print();
                if (e.target.closest("[data-back]")) location.hash = "";
              };
              addEventListener("hashchange", route);
              $("feShow").onclick = apply;
              $("feXls").onclick = excel;
              fields.forEach(function (e) {
                e.addEventListener(
                  e.tagName === "SELECT" ? "change" : "keydown",
                  function (v) {
                    if (v.type === "change" || v.key === "Enter") apply();
                  },
                );
              });
              $("feTabs").onclick = function (e) {
                var t = e.target.closest("[data-t]");
                if (t) {
                  tab = +t.dataset.t;
                  page = 1;
                  draw();
                }
              };
              function sorter(e) {
                var th = e.target.closest("th");
                if (!th || (e.type === "keydown" && e.key !== "Enter")) return;
                dir = sort === th.dataset.k ? -dir : 1;
                sort = th.dataset.k;
                draw();
              }
              head.onclick = sorter;
              head.onkeydown = sorter;
              body.onclick = body.onkeydown = function (e) {
                var x = e.target.closest("[data-no]");
                if (x && (e.type === "click" || e.key === "Enter"))
                  location.hash = "b=" + encodeURIComponent(x.dataset.no);
              };
              $("fePrev").onclick = function () {
                page--;
                draw();
              };
              $("feNext").onclick = function () {
                page++;
                draw();
              };
              $("feSize").onchange = function () {
                size = +this.value;
                page = 1;
                draw();
              };
              top_.onscroll = function () {
                scr.scrollLeft = top_.scrollLeft;
              };
              scr.onscroll = function () {
                top_.scrollLeft = scr.scrollLeft;
              };
              if (window.ResizeObserver) new ResizeObserver(fit).observe(scr);
              addEventListener("beforeprint", function () {
                printing = true;
                draw();
              });
              addEventListener("afterprint", function () {
                printing = false;
                draw();
              });
              addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = excel;
              });
              apply();
              route();
            })();
          </script>
        </main>

@endsection

@push('scripts')

@endpush
