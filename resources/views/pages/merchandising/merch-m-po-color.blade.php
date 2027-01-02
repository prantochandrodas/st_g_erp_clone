@extends('layouts.app')

@section('title', 'merch-m-po-color · ST G-ERP')
@section('heading', 'merch-m-po-color — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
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
            .or {
              --ink: #111827;
              --mut: #64748b;
              --line: #e5e7eb;
              --acc: var(--ac, #4f46e5);
              color: var(--ink);
              min-width: 0;
            }
            .or *,
            .or-dlg * {
              box-sizing: border-box;
            }
            .or [hidden] {
              display: none !important;
            }
            .or-nav {
              display: flex;
              gap: 8px;
              overflow-x: auto;
              margin-bottom: 12px;
              padding: 2px;
              scrollbar-width: none;
            }
            .or-nav a {
              flex: 0 0 auto;
              padding: 8px 14px;
              border: 1px solid #d9dee7;
              border-radius: 9px;
              background: #fff;
              color: var(--ink);
              font-size: 13px;
              font-weight: 600;
              text-decoration: none;
            }
            .or-nav a:hover {
              border-color: #b6c2da;
              color: var(--ink);
            }
            .or-nav a[aria-current="page"] {
              background: #111827;
              border-color: #111827;
              color: #fff !important;
            }
            .or-card {
              background: #fff;
              border: 1px solid var(--line);
              border-radius: 14px;
              box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 12px 32px -24px rgba(15, 23, 42, 0.35);
            }
            .or-bar {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px;
              padding: 12px 14px;
            }
            .or .or-in {
              height: 36px;
              width: auto;
              min-width: 0;
              margin: 0;
              border: 1px solid #d9dee7;
              border-radius: 9px;
              background-color: #fff;
              color: var(--ink);
              font-size: 13px;
              padding: 0 11px;
            }
            .or .or-in:focus {
              outline: 0;
              border-color: var(--acc);
              box-shadow: 0 0 0 3px
                color-mix(in srgb, var(--acc) 18%, transparent);
            }
            .or .or-text {
              width: 150px;
            }
            .or .or-year {
              width: 88px;
            }
            .or .or-search {
              width: 270px;
            }
            .or .or-in[type="date"] {
              width: 146px;
            }
            .or .or-btn,
            .or-dlg .or-btn {
              height: 36px;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 7px;
              margin: 0;
              padding: 0 15px;
              border: 1px solid #111827;
              border-radius: 9px;
              background: #111827;
              color: #fff;
              font-size: 12.5px;
              font-weight: 600;
              white-space: nowrap;
              text-decoration: none;
              cursor: pointer;
            }
            .or .or-btn:hover {
              background: #2b3648;
              color: #fff;
            }
            .or .or-btn.alt,
            .or-dlg .or-btn.alt {
              background: #fff;
              color: #111827;
              border-color: #d9dee7;
            }
            .or .or-btn:disabled {
              opacity: 0.4;
              cursor: default;
            }
            .or .or-btn.sm {
              height: 28px;
              padding: 0 10px;
              font-size: 11.5px;
              border-radius: 7px;
            }
            .or .or-btn:focus-visible,
            .or-th:focus-visible,
            .or-link:focus-visible,
            .or-tab:focus-visible,
            .or-nav a:focus-visible {
              outline: 2px solid var(--acc);
              outline-offset: 2px;
            }
            .or-actions {
              display: flex;
              gap: 8px;
              margin-left: auto;
            }
            .or-tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              padding: 0 12px;
              border-bottom: 1px solid var(--line);
              scrollbar-width: none;
            }
            .or .or-tab {
              border: 0;
              background: none;
              margin: 0;
              padding: 9px 11px;
              font-size: 13px;
              font-weight: 600;
              color: var(--mut);
              border-bottom: 2px solid transparent;
              white-space: nowrap;
              cursor: pointer;
            }
            .or-tab i {
              font-style: normal;
              font-weight: 500;
              font-size: 11.5px;
              margin-left: 4px;
              color: #94a3b8;
            }
            .or .or-tab[aria-selected="true"] {
              color: var(--ink);
              border-bottom-color: var(--ink);
            }
            .or-sum {
              padding: 2px 14px 8px;
              font-size: 12.5px;
            }
            .or-top {
              overflow-x: auto;
              overflow-y: hidden;
              height: 12px;
            }
            .or-top div {
              height: 1px;
            }
            .or-scroll {
              max-height: max(340px, calc(100vh - 300px));
              overflow: auto;
              border-top: 1px solid var(--line);
            }
            .or-table {
              width: 100%;
              border-collapse: separate;
              border-spacing: 0;
              font-size: 12.5px;
            }
            .or-table th {
              position: sticky;
              top: 0;
              z-index: 2;
              background: #fff;
              padding: 0;
              border-top: 0 !important;
              border-bottom: 1px solid var(--line);
              text-align: left;
              white-space: nowrap;
            }
            .or-table th::before {
              content: "";
              position: absolute;
              top: 0;
              left: 2px;
              right: 2px;
              height: 2px;
              background: var(--bar, #111);
            }
            .or .or-th {
              width: 100%;
              margin: 0;
              border: 0;
              background: none;
              padding: 11px 8px 9px;
              text-align: inherit;
              font-size: 11px;
              font-weight: 700;
              text-transform: uppercase;
              color: #5b6472;
              cursor: pointer;
              white-space: nowrap;
            }
            .or th[aria-sort="ascending"] .or-th::after {
              content: " ↑";
              color: var(--acc);
            }
            .or th[aria-sort="descending"] .or-th::after {
              content: " ↓";
              color: var(--acc);
            }
            .or-table td {
              padding: 7px 8px;
              border-bottom: 1px solid #eef0f4;
              background: #fff;
              white-space: nowrap;
              max-width: 230px;
              overflow: hidden;
              text-overflow: ellipsis;
            }
            .or-table tbody tr:hover td {
              background: #f7f8fd;
            }
            .or-table .or-num {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            .or-table .key {
              position: sticky;
              left: 0;
              z-index: 1;
              box-shadow: 1px 0 0 #eef0f4;
            }
            .or-table th.key {
              z-index: 3;
            }
            .or-table tr.late td {
              color: #b91c1c;
            }
            .or .or-link {
              border: 0;
              background: none;
              padding: 0;
              margin: 0;
              font: inherit;
              font-weight: 700;
              color: #14274e;
              cursor: pointer;
            }
            .or-table tr.late .or-link {
              color: #b91c1c;
            }
            .or-mut {
              color: #94a3b8;
            }
            .or-chip {
              display: inline-block;
              padding: 2px 9px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 600;
              background: #eef0f3;
              color: #475569;
            }
            .or-chip.g {
              background: #dcfce7;
              color: #166534;
            }
            .or-chip.y {
              background: #fef3c7;
              color: #92400e;
            }
            .or-chip.r {
              background: #fee2e2;
              color: #991b1b;
            }
            .or-empty {
              display: flex;
              flex-direction: column;
              align-items: center;
              gap: 10px;
              padding: 34px 16px;
              border-top: 1px solid var(--line);
              font-size: 13px;
              color: var(--mut);
            }
            .or-foot {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px 16px;
              padding: 10px 14px;
              border-top: 1px solid var(--line);
              font-size: 12px;
              color: var(--mut);
            }
            .or-note {
              flex: 1 1 320px;
              margin: 0;
            }
            .or-pager {
              display: flex;
              align-items: center;
              gap: 8px;
              margin-left: auto;
            }
            .or-dlg {
              width: min(620px, 94vw);
              max-height: 86vh;
              padding: 0;
              border: 0;
              border-radius: 14px;
              box-shadow: 0 30px 70px rgba(15, 23, 42, 0.35);
              color: #111827;
            }
            .or-dlg::backdrop {
              background: rgba(15, 23, 42, 0.45);
            }
            .or-dlg header {
              position: sticky;
              top: 0;
              display: flex;
              align-items: center;
              justify-content: space-between;
              gap: 12px;
              padding: 12px 16px;
              background: #fff;
              border-bottom: 1px solid #e5e7eb;
            }
            .or-dlg h3 {
              margin: 0;
              font-size: 15px;
              font-weight: 700;
            }
            .or-dlg .body {
              padding: 14px 16px;
              overflow-x: auto;
            }
            .or-dlg dl {
              display: grid;
              grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
              gap: 12px;
              margin: 0;
            }
            .or-dlg dt {
              font-size: 11px;
              font-weight: 500;
              color: #64748b;
            }
            .or-dlg dd {
              margin: 0;
              font-size: 13px;
              font-weight: 600;
              overflow-wrap: anywhere;
            }
            .or-dlg table {
              width: 100%;
              border-collapse: collapse;
              font-size: 12.5px;
            }
            .or-dlg th,
            .or-dlg td {
              padding: 7px 8px;
              border-bottom: 1px solid #eef0f4;
              text-align: right;
              white-space: nowrap;
            }
            .or-dlg th:first-child,
            .or-dlg td:first-child {
              text-align: left;
            }

            /* tablet and phone: each row becomes a card */
            @media screen and (max-width: 991.98px) {
              .or-top {
                display: none;
              }
              .or-scroll {
                max-height: none;
                overflow: visible;
                background: #f4f6fa;
                padding: 10px;
              }
              .or-table,
              .or-table tbody {
                display: block;
              }
              .or-table thead {
                display: none;
              }
              .or-table tbody {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
              }
              .or-table tbody tr {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-content: start;
                gap: 9px 10px;
                padding: 12px;
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 12px;
              }
              .or-table tbody tr.late {
                border-color: #f3b4b4;
              }
              .or-table td,
              .or-table tbody tr:hover td {
                display: block;
                min-width: 0;
                max-width: none;
                padding: 0;
                border: 0;
                background: none;
                white-space: normal;
                overflow-wrap: anywhere;
                text-align: left !important;
              }
              .or-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 10.5px;
                color: var(--mut);
                margin-bottom: 1px;
              }
              .or-table td.blank {
                display: none;
              }
              .or-table td.key {
                position: static;
                box-shadow: none;
                order: -3;
                grid-column: 1/3;
                font-size: 14px;
              }
              .or-table td.key::before,
              .or-table td.head::before {
                display: none;
              }
              .or-table td.head {
                order: -2;
                grid-column: 1/-1;
                font-weight: 600;
                padding-bottom: 8px;
                border-bottom: 1px dashed var(--line);
              }
              .or-table td.badge {
                order: -3;
                justify-self: end;
              }
              .or-table td.badge::before {
                display: none;
              }
            }
            @media screen and (max-width: 767.98px) {
              .or-table tbody {
                grid-template-columns: minmax(0, 1fr);
              }
              .or-bar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              .or .or-bar .or-in {
                width: 100%;
                height: 42px;
                font-size: 16px;
              }
              .or .or-bar .or-search,
              .or-bar .or-go,
              .or-actions {
                grid-column: 1/-1;
              }
              .or .or-btn {
                height: 42px;
              }
              .or-actions {
                margin: 0;
              }
              .or-actions > * {
                flex: 1;
              }
              .or-pager {
                width: 100%;
                margin: 0;
                justify-content: space-between;
              }
            }
            @media print {
              .or-nav,
              .or-bar,
              .or-tabs,
              .or-top,
              .or-pager,
              .or-dlg {
                display: none !important;
              }
              .or-card {
                border: 0;
                box-shadow: none;
              }
              .or-scroll {
                max-height: none;
                overflow: visible;
              }
              .or-table {
                font-size: 7pt;
              }
              .or-table th,
              .or-table td,
              .or-table .key {
                position: static;
                padding: 2px 3px;
                white-space: normal;
              }
              .or .or-th {
                padding: 2px 0;
                font-size: 6.5pt;
              }
            }
          </style>

          <nav class="or-nav no-print" aria-label="Order register views">
            <a href="mbudget-orders.html">Orders</a
            ><a href="../Material-Procurement/merch-ref-status.html"
              >Job No Status</a
            ><a href="../Material-Procurement/merch-po-status.html">PO Status</a
            ><a href="merch-m-po-color.html" aria-current="page"
              >PO &amp; Color Status</a
            >
          </nav>
          <div class="or">
            <div class="or-card">
              <div class="or-bar no-print">
                <select
                  class="or-in"
                  aria-label="Unit"
                  data-filter="company"
                  data-fill="company"
                >
                  <option value="">All units</option>
                </select>
                <select
                  class="or-in"
                  aria-label="Buyer"
                  data-filter="buyer"
                  data-fill="buyer"
                >
                  <option value="">All Buyer</option>
                </select>
                <select
                  class="or-in"
                  aria-label="Merchant"
                  data-filter="merchant"
                  data-fill="merchant"
                >
                  <option value="">All Merchant</option>
                </select>
                <select class="or-in" id="orDateType" aria-label="Date type">
                  <option value="del">Delivery Date</option>
                  <option value="ordered">Order Date</option>
                </select>
                <input
                  class="or-in"
                  type="date"
                  id="orFrom"
                  aria-label="Date from"
                  data-today-btn="1"
                />
                <input
                  class="or-in"
                  type="date"
                  id="orTo"
                  aria-label="Date to"
                  data-today-btn="1"
                />
                <input
                  class="or-in or-search"
                  data-filter="*"
                  placeholder="Search"
                  aria-label="Search"
                  autocomplete="off"
                />
                <button type="button" class="or-btn or-go" id="orShow">
                  Show
                </button>
                <div class="or-actions">
                  <button type="button" class="or-btn" id="orExcel">
                    <i class="fa-solid fa-file-excel"></i> Excel
                  </button>
                </div>
              </div>
              <div class="or-tabs no-print" role="tablist">
                <button
                  type="button"
                  class="or-tab"
                  role="tab"
                  data-tab="running"
                >
                  Running<i></i></button
                ><button
                  type="button"
                  class="or-tab"
                  role="tab"
                  data-tab="late"
                >
                  Late / Behind<i></i></button
                ><button
                  type="button"
                  class="or-tab"
                  role="tab"
                  data-tab="closed"
                >
                  Closed<i></i></button
                ><button type="button" class="or-tab" role="tab" data-tab="all">
                  All<i></i>
                </button>
              </div>
              <div class="or-top no-print" id="orTop" aria-hidden="true">
                <div></div>
              </div>
              <div class="or-scroll" id="orScroll">
                <table class="or-table">
                  <thead>
                    <tr id="orHead"></tr>
                  </thead>
                  <tbody id="orBody"></tbody>
                </table>
              </div>
              <div class="or-empty" id="orEmpty" hidden>
                <span>Nothing to show.</span
                ><button type="button" class="or-btn alt" id="orReset">
                  Clear filters
                </button>
              </div>
              <div class="or-foot">
                <span id="orCount" aria-live="polite"></span>
                <p class="or-note">
                  Rate = the PO’s FOB, else the order’s budget or LC rate. Red =
                  delivery date gone and not shipped.
                </p>
                <div class="or-pager no-print" id="orPager">
                  <button type="button" class="or-btn alt sm" id="orPrev">
                    Previous</button
                  ><span id="orPage"></span
                  ><button type="button" class="or-btn sm" id="orNext">
                    Next
                  </button>
                </div>
              </div>
            </div>
          </div>
          <dialog class="or-dlg" id="orDlg" aria-labelledby="orDlgTitle">
            <header>
              <h3 id="orDlgTitle"></h3>
              <button type="button" class="or-btn alt" id="orDlgClose">
                Close
              </button>
            </header>
            <div class="body" id="orDlgBody"></div>
          </dialog>
          <script>
            /* Static demo data for this page */
            window.OR_PAGE = {
              keys: [
                "company",
                "buyer",
                "dept",
                "job",
                "style",
                "season",
                "holder",
                "lot",
                "merchant",
                "poNo",
                "color",
                "rate",
                "qty",
                "poQty",
                "del",
                "ordered",
                "cut",
                "sewn",
                "shipped",
                "delivery",
              ],
              data: [
                [
                  "VAL",
                  "SILBON CLASICO, S.L.U",
                  "",
                  "26531001",
                  "MENS LS SHIRT.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "1",
                  "munna",
                  "PC26-0111613",
                  "HL-26-0754",
                  17.125,
                  300,
                  300,
                  "2027-01-31",
                  "2026-10-15",
                  180,
                  0,
                  0,
                  "",
                ],
                [
                  "VAL",
                  "SILBON CLASICO, S.L.U",
                  "",
                  "26531001",
                  "MENS LS SHIRT.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "2",
                  "munna",
                  "PC26-001727",
                  "BLANCA",
                  17.125,
                  300,
                  900,
                  "2027-01-31",
                  "2026-10-15",
                  0,
                  0,
                  0,
                  "",
                ],
                [
                  "VAL",
                  "SILBON CLASICO, S.L.U",
                  "",
                  "26531001",
                  "MENS LS SHIRT.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "2",
                  "munna",
                  "PC26-001727",
                  "AZUL",
                  17.125,
                  600,
                  900,
                  "2027-01-31",
                  "2026-10-15",
                  0,
                  0,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "PULL&BEAR",
                  "",
                  "26511028",
                  "3462/522",
                  "Sum",
                  "Mohammad Fazlul Haque",
                  "1",
                  "ZAKAND",
                  "16894-W PRE",
                  "700-BROWN",
                  1.45,
                  12000,
                  12000,
                  "2027-02-18",
                  "2026-10-15",
                  4200,
                  0,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "CIA HERING",
                  "",
                  "26501001",
                  "LZQW.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "1",
                  "MONIRUL7",
                  "AR0171",
                  "19-4129",
                  4.52,
                  2000,
                  6000,
                  "2027-01-30",
                  "2026-10-15",
                  2000,
                  900,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "CIA HERING",
                  "",
                  "26501001",
                  "LZQW.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "1",
                  "MONIRUL7",
                  "AR0171",
                  "19-0510",
                  4.52,
                  2000,
                  6000,
                  "2027-01-30",
                  "2026-10-15",
                  2000,
                  900,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "CIA HERING",
                  "",
                  "26501001",
                  "LZQW.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "1",
                  "MONIRUL7",
                  "AR0171",
                  "17-1312",
                  4.52,
                  2000,
                  6000,
                  "2027-01-30",
                  "2026-10-15",
                  2000,
                  900,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "CIA HERING",
                  "",
                  "26501001",
                  "LZQW.",
                  "Sum",
                  "Ratan Kanti Kar",
                  "2",
                  "MONIRUL7",
                  "AR0171 (SMS)",
                  "19-0510",
                  4.52,
                  130,
                  130,
                  "2027-01-25",
                  "2026-10-15",
                  130,
                  130,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500008",
                  "27M-CSG 206 - SHIRT",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "27M-CSG 206",
                  "BLACK",
                  1.95,
                  1050,
                  2100,
                  "2026-12-22",
                  "2026-10-15",
                  1050,
                  630,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500008",
                  "27M-CSG 206 - SHIRT",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "27M-CSG 206",
                  "PINK",
                  1.95,
                  1050,
                  2100,
                  "2026-12-22",
                  "2026-10-15",
                  1050,
                  630,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500007",
                  "27M-CTG 203 - GIRLS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "27M-CTG203",
                  "YELLOW",
                  1.7,
                  4500,
                  9000,
                  "2026-12-22",
                  "2026-10-15",
                  4500,
                  2700,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500007",
                  "27M-CTG 203 - GIRLS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "27M-CTG203",
                  "ORANGE",
                  1.7,
                  4500,
                  9000,
                  "2026-12-22",
                  "2026-10-15",
                  4500,
                  2700,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500006",
                  "MD7MC27302 - MENS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "MD7MC27302",
                  "GREEN",
                  1.4,
                  9500,
                  20800,
                  "2026-12-10",
                  "2026-10-15",
                  9500,
                  5700,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500006",
                  "MD7MC27302 - MENS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "MD7MC27302",
                  "GREY",
                  1.4,
                  11300,
                  20800,
                  "2026-12-10",
                  "2026-10-15",
                  11300,
                  6780,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500005",
                  "MD7MC57302 - MENS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "MD7MC57302",
                  "GREEN",
                  1.5,
                  5500,
                  11600,
                  "2026-12-10",
                  "2026-10-15",
                  5500,
                  3300,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500005",
                  "MD7MC57302 - MENS TEE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "MD7MC57302",
                  "GREY",
                  1.5,
                  6100,
                  11600,
                  "2026-12-10",
                  "2026-10-15",
                  6100,
                  3660,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500004",
                  "CRP27N27301 - HOODIE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "CRP27N27301",
                  "BLACK",
                  2.52,
                  15800,
                  40000,
                  "2026-12-10",
                  "2026-10-15",
                  15800,
                  9480,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500004",
                  "CRP27N27301 - HOODIE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "CRP27N27301",
                  "BEIGE",
                  2.52,
                  14300,
                  40000,
                  "2026-12-10",
                  "2026-10-15",
                  14300,
                  8580,
                  0,
                  "",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500003",
                  "CRP27N27288 - HOODIE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "CRP27N27288",
                  "NAVY",
                  2.48,
                  8000,
                  15600,
                  "2026-11-28",
                  "2026-10-15",
                  8000,
                  8000,
                  8000,
                  "2026-12-09",
                ],
                [
                  "FKCL",
                  "MARUBENI FASHION LINK",
                  "",
                  "26500003",
                  "CRP27N27288 - HOODIE",
                  "Sum",
                  "Arif Moinuddin",
                  "1",
                  "MANNAN",
                  "CRP27N27288",
                  "GREY MELANGE",
                  2.48,
                  7600,
                  15600,
                  "2026-11-28",
                  "2026-10-15",
                  7600,
                  7600,
                  7600,
                  "2026-12-09",
                ],
              ],
              search: ["job", "style", "buyer", "poNo", "color", "holder"],
              cols: [
                ["company", "Unit"],
                ["buyer", "Buyer", 0, "", "head"],
                ["dept", "Buyer Dept"],
                ["job", "Job No", 0, "", "key"],
                ["style", "Style"],
                ["season", "Season"],
                ["holder", "A/C Holder"],
                ["lot", "Lot"],
                ["merchant", "Merchant"],
                ["poNo", "PO No"],
                ["color", "Color"],
                ["rate", "Rate", "r", "#0f766e"],
                ["qty", "Quantity", "n"],
                ["value", "Value", "m", "#0f766e"],
                ["poQty", "PO Qty", "n", "#4338ca"],
                ["del", "Del Date"],
                ["delivery", "Delivery"],
                ["cut", "Cut", "n"],
                ["sewn", "Sewing", "n"],
                ["shipped", "Shipped", "n"],
              ],
              prepare: function (r, today) {
                r.value = r.rate * r.qty;
                r.closed = r.shipped >= r.qty;
                r.late = !r.closed && r.del < today;
              },
              tabs: [
                [
                  "running",
                  function (r) {
                    return !r.closed;
                  },
                ],
                [
                  "late",
                  function (r) {
                    return r.late;
                  },
                ],
                [
                  "closed",
                  function (r) {
                    return r.closed;
                  },
                ],
                [
                  "all",
                  function () {
                    return true;
                  },
                ],
              ],
              sort: "job",
            };
          </script>
          <script>
            (function () {
              "use strict";
              var P = window.OR_PAGE;
              var nav = document.querySelector(".or-nav"),
                current = nav.querySelector("[aria-current]");
              nav.scrollLeft =
                current.offsetLeft +
                current.offsetWidth -
                nav.offsetLeft -
                nav.clientWidth +
                4;
              var TODAY = (function () {
                var d = new Date();
                return (
                  d.getFullYear() +
                  "-" +
                  String(d.getMonth() + 1).padStart(2, "0") +
                  "-" +
                  String(d.getDate()).padStart(2, "0")
                );
              })();
              function $(id) {
                return document.getElementById(id);
              }
              function esc(s) {
                return String(s).replace(/[&<>"]/g, function (c) {
                  return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                  }[c];
                });
              }
              function int(n) {
                return Number(n).toLocaleString("en-US");
              }
              function dec(n, d) {
                return Number(n).toLocaleString("en-US", {
                  minimumFractionDigits: d,
                  maximumFractionDigits: d,
                });
              }
              function sum(list, k) {
                return list.reduce(function (s, r) {
                  return s + (Number(r[k]) || 0);
                }, 0);
              }

              var rows = P.data.map(function (a) {
                var r = {};
                P.keys.forEach(function (k, i) {
                  r[k] = a[i];
                });
                if (P.prepare) P.prepare(r, TODAY);
                return r;
              });
              if (P.after) P.after(rows);

              /* column: [key, heading, type, header bar colour, card role] ; type: n=integer, m=money, r=rate */
              function text(r, c) {
                var v = r[c[0]];
                if (v === "" || v === undefined || v === null) return "";
                if (c[2] === "n") return int(v);
                if (c[2] === "m") return dec(v, 2);
                if (c[2] === "r") return dec(v, 4);
                return String(v);
              }
              function cellHtml(r, c) {
                var t = text(r, c),
                  cls = [],
                  v = t === "" ? '<span class="or-mut">—</span>' : esc(t);
                if (c[2]) cls.push("or-num");
                if (c[4]) cls.push(c[4]);
                if (t === "" && c[4] !== "key") cls.push("blank");
                if (c[0] === "job")
                  v =
                    '<button type="button" class="or-link" data-job="' +
                    esc(t) +
                    '">' +
                    esc(t) +
                    "</button>";
                if (P.html && P.html[c[0]]) {
                  v = P.html[c[0]](r, v);
                  if (v)
                    cls = cls.filter(function (x) {
                      return x !== "blank";
                    });
                }
                return (
                  '<td class="' +
                  cls.join(" ") +
                  '" data-label="' +
                  c[1] +
                  '" title="' +
                  esc(t) +
                  '">' +
                  v +
                  "</td>"
                );
              }

              var state = {
                sort: P.sort || "job",
                dir: -1,
                page: 1,
                tab: P.tabs ? P.tabs[0][0] : "",
              };
              var size = window.matchMedia("(max-width: 991.98px)").matches
                ? 10
                : 50;
              var controls = [].slice.call(
                document.querySelectorAll("[data-filter]"),
              );
              var list = [];

              [].forEach.call(
                document.querySelectorAll("select[data-fill]"),
                function (s) {
                  var k = s.dataset.fill;
                  rows
                    .map(function (r) {
                      return r[k];
                    })
                    .filter(function (v, i, a) {
                      return v && a.indexOf(v) === i;
                    })
                    .sort()
                    .forEach(function (v) {
                      s.add(new Option(v, v));
                    });
                },
              );

              $("orHead").innerHTML = P.cols
                .map(function (c) {
                  var cls =
                    (c[2] ? "or-num " : "") + (c[4] === "key" ? "key" : "");
                  return (
                    '<th scope="col" data-key="' +
                    c[0] +
                    '" class="' +
                    cls +
                    '"' +
                    (c[3] ? ' style="--bar:' + c[3] + '"' : "") +
                    '><button type="button" class="or-th">' +
                    c[1] +
                    "</button></th>"
                  );
                })
                .join("");

              function matches(r) {
                var from = $("orFrom") ? $("orFrom").value : "",
                  to = $("orTo") ? $("orTo").value : "";
                var dk = $("orDateType") ? $("orDateType").value : "";
                if (from && !(r[dk] >= from)) return false;
                if (to && !(r[dk] && r[dk] <= to)) return false;
                return controls.every(function (c) {
                  var v = c.value.trim().toLowerCase(),
                    k = c.dataset.filter;
                  if (!v) return true;
                  if (k === "*")
                    return (
                      P.search
                        .map(function (x) {
                          return r[x];
                        })
                        .join(" ")
                        .toLowerCase()
                        .indexOf(v) > -1
                    );
                  if (c.tagName === "SELECT")
                    return String(r[k]).toLowerCase() === v;
                  return String(r[k]).toLowerCase().indexOf(v) > -1;
                });
              }

              function syncTop() {
                var table = document.querySelector(".or-table"),
                  sc = $("orScroll");
                $("orTop").firstElementChild.style.width =
                  table.scrollWidth + "px";
                $("orTop").hidden =
                  sc.hidden || table.scrollWidth <= sc.clientWidth + 1;
              }

              function render(all) {
                var pool = rows.filter(matches);
                var tab =
                  P.tabs &&
                  P.tabs.filter(function (t) {
                    return t[0] === state.tab;
                  })[0];
                list = (tab ? pool.filter(tab[1]) : pool).sort(function (a, b) {
                  var x = a[state.sort],
                    y = b[state.sort];
                  return (
                    (typeof x === "number" && typeof y === "number"
                      ? x - y
                      : String(x).localeCompare(String(y), undefined, {
                          numeric: true,
                        })) * state.dir
                  );
                });
                var per = all === true ? Math.max(list.length, 1) : size;
                var pages = Math.max(1, Math.ceil(list.length / per));
                var page =
                  all === true ? 1 : (state.page = Math.min(state.page, pages));
                var start = (page - 1) * per,
                  shown = list.slice(start, start + per);

                $("orBody").innerHTML = shown
                  .map(function (r) {
                    return (
                      "<tr" +
                      (r.late ? ' class="late"' : "") +
                      ">" +
                      P.cols
                        .map(function (c) {
                          return cellHtml(r, c);
                        })
                        .join("") +
                      "</tr>"
                    );
                  })
                  .join("");
                if (P.tabs)
                  [].forEach.call(
                    document.querySelectorAll(".or-tab"),
                    function (b) {
                      var t = P.tabs.filter(function (x) {
                        return x[0] === b.dataset.tab;
                      })[0];
                      b.querySelector("i").textContent = int(
                        pool.filter(t[1]).length,
                      );
                      b.setAttribute(
                        "aria-selected",
                        String(b.dataset.tab === state.tab),
                      );
                    },
                  );
                [].forEach.call($("orHead").cells, function (th) {
                  if (th.dataset.key === state.sort)
                    th.setAttribute(
                      "aria-sort",
                      state.dir > 0 ? "ascending" : "descending",
                    );
                  else th.removeAttribute("aria-sort");
                });
                $("orScroll").hidden = !list.length;
                $("orEmpty").hidden = !!list.length;
                $("orCount").textContent = list.length
                  ? start +
                    1 +
                    "–" +
                    (start + shown.length) +
                    " of " +
                    int(list.length) +
                    " rows"
                  : "0 rows";
                if ($("orSum"))
                  $("orSum").innerHTML =
                    "Total Record <b>" +
                    int(list.length) +
                    "</b> · PO Qty <b>" +
                    int(sum(list, "qty")) +
                    "</b>";
                $("orPager").hidden = pages < 2;
                $("orPage").textContent = "Page " + page + " of " + pages;
                $("orPrev").disabled = page <= 1;
                $("orNext").disabled = page >= pages;
                syncTop();
              }
              function refresh() {
                state.page = 1;
                render();
              }

              /* ---------- details / report pop-up ---------- */
              var dlg = $("orDlg");
              function openDialog(title, html) {
                $("orDlgTitle").textContent = title;
                $("orDlgBody").innerHTML = html;
                if (dlg.showModal) dlg.showModal();
                else dlg.setAttribute("open", "");
              }
              function details(r) {
                return (
                  "<dl>" +
                  P.cols
                    .filter(function (c) {
                      return c[0] !== "act" && c[0] !== "sheet";
                    })
                    .map(function (c) {
                      return (
                        "<div><dt>" +
                        c[1] +
                        "</dt><dd>" +
                        esc(text(r, c) || "—") +
                        "</dd></div>"
                      );
                    })
                    .join("") +
                  "</dl>"
                );
              }
              function report() {
                var by = {};
                list.forEach(function (r) {
                  (by[r.buyer] = by[r.buyer] || []).push(r);
                });
                var line = function (name, l) {
                  return (
                    "<tr><td>" +
                    esc(name) +
                    "</td><td>" +
                    int(l.length) +
                    "</td><td>" +
                    int(sum(l, "qty")) +
                    "</td><td>" +
                    l.filter(function (r) {
                      return r.budget;
                    }).length +
                    "</td></tr>"
                  );
                };
                return (
                  "<table><thead><tr><th>Buyer</th><th>Jobs</th><th>Order Qty</th><th>Budget approved</th></tr></thead><tbody>" +
                  Object.keys(by)
                    .sort()
                    .map(function (b) {
                      return line(b, by[b]);
                    })
                    .join("") +
                  "</tbody><tfoot>" +
                  line("Total", list)
                    .replace(/<td>/g, "<th>")
                    .replace(/<\/td>/g, "</th>") +
                  "</tfoot></table>"
                );
              }

              controls.forEach(function (c) {
                c.addEventListener(
                  c.tagName === "SELECT" ? "change" : "input",
                  refresh,
                );
              });
              ["orFrom", "orTo", "orDateType"].forEach(function (id) {
                if ($(id))
                  $(id).addEventListener("change", function () {
                    if ($("orFrom")) {
                      $("orTo").min = $("orFrom").value;
                      $("orFrom").max = $("orTo").value;
                    }
                    refresh();
                  });
              });
              $("orShow").addEventListener("click", refresh);
              $("orReset").addEventListener("click", function () {
                controls.forEach(function (c) {
                  c.value = "";
                });
                if ($("orFrom")) {
                  $("orFrom").value = $("orTo").value = "";
                  $("orFrom").max = $("orTo").min = "";
                }
                refresh();
              });
              [].forEach.call(
                document.querySelectorAll(".or-tab"),
                function (b) {
                  b.addEventListener("click", function () {
                    state.tab = b.dataset.tab;
                    refresh();
                  });
                },
              );
              $("orHead").addEventListener("click", function (e) {
                var th = e.target.closest("th");
                if (!th) return;
                state.dir = state.sort === th.dataset.key ? -state.dir : 1;
                state.sort = th.dataset.key;
                refresh();
              });
              $("orBody").addEventListener("click", function (e) {
                var b = e.target.closest("[data-job]");
                if (!b) return;
                var index = [].indexOf.call($("orBody").rows, b.closest("tr"));
                var r = list[(state.page - 1) * size + index];
                openDialog("Job " + r.job, details(r));
              });
              if ($("orReport"))
                $("orReport").addEventListener("click", function () {
                  openDialog("Executive report", report());
                });
              $("orDlgClose").addEventListener("click", function () {
                if (dlg.close) dlg.close();
                else dlg.removeAttribute("open");
              });
              dlg.addEventListener("click", function (e) {
                if (e.target === dlg) $("orDlgClose").click();
              });
              $("orPrev").addEventListener("click", function () {
                state.page--;
                render();
                $("orScroll").scrollTop = 0;
              });
              $("orNext").addEventListener("click", function () {
                state.page++;
                render();
                $("orScroll").scrollTop = 0;
              });

              /* scrollbar above the table, kept in step with the table */
              $("orTop").addEventListener("scroll", function () {
                $("orScroll").scrollLeft = this.scrollLeft;
              });
              $("orScroll").addEventListener("scroll", function () {
                $("orTop").scrollLeft = this.scrollLeft;
              });
              if (window.ResizeObserver)
                new ResizeObserver(syncTop).observe($("orScroll"));

              /* CSV with BOM: opens directly in Excel */
              if ($("orExcel"))
                $("orExcel").addEventListener("click", function () {
                  var csv =
                    "\ufeff" +
                    [
                      P.cols.map(function (c) {
                        return c[1];
                      }),
                    ]
                      .concat(
                        list.map(function (r) {
                          return P.cols.map(function (c) {
                            return text(r, c);
                          });
                        }),
                      )
                      .map(function (l) {
                        return l
                          .map(function (v) {
                            return '"' + v.replace(/"/g, '""') + '"';
                          })
                          .join(",");
                      })
                      .join("\r\n");
                  var a = document.createElement("a");
                  a.href = URL.createObjectURL(
                    new Blob([csv], { type: "text/csv;charset=utf-8" }),
                  );
                  a.download = "po-color-status.csv";
                  document.body.appendChild(a);
                  a.click();
                  a.remove();
                  setTimeout(function () {
                    URL.revokeObjectURL(a.href);
                  }, 1000);
                });

              window.addEventListener("beforeprint", function () {
                render(true);
              });
              window.addEventListener("afterprint", function () {
                render();
              });
              render();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
