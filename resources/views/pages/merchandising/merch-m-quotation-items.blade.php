@extends('layouts.app')

@section('title', 'merch-m-quotation-items · ST G-ERP')
@section('heading', 'merch-m-quotation-items — Floors')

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
            .qf {
              --ink: #111827;
              --mut: #64748b;
              --line: #e5e7eb;
              --acc: var(--ac, #4f46e5);
              background: #fff;
              border: 1px solid var(--line);
              border-radius: 14px;
              color: var(--ink);
              min-width: 0;
              box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 12px 32px -24px rgba(15, 23, 42, 0.35);
            }
            .qf * {
              box-sizing: border-box;
            }
            .qf [hidden] {
              display: none !important;
            }
            .qf-bar {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px;
              padding: 12px 14px;
            }
            .qf .qf-in {
              height: 36px;
              margin: 0;
              border: 1px solid #d9dee7;
              border-radius: 9px;
              background-color: #fff;
              color: var(--ink);
              font-size: 13px;
              padding: 0 11px;
              min-width: 0;
            }
            .qf .qf-in:focus {
              outline: 0;
              border-color: var(--acc);
              box-shadow: 0 0 0 3px
                color-mix(in srgb, var(--acc) 18%, transparent);
            }
            .qf select.qf-in {
              width: auto;
              padding-right: 6px;
            }
            .qf input[type="date"].qf-in {
              width: 146px;
            }
            .qf .qf-search {
              flex: 1 1 200px;
              max-width: 300px;
            }
            .qf-lbl {
              font-size: 12px;
              color: var(--mut);
            }
            .qf-dates {
              display: contents;
            }
            .qf .qf-btn {
              height: 36px;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 7px;
              padding: 0 15px;
              border: 1px solid var(--ink);
              border-radius: 9px;
              background: var(--ink);
              color: #fff;
              font-size: 12.5px;
              font-weight: 600;
              white-space: nowrap;
              text-decoration: none;
              cursor: pointer;
              transition: background 0.15s;
            }
            .qf .qf-btn:hover {
              background: #2b3648;
              color: #fff;
            }
            .qf .qf-btn.alt {
              background: #fff;
              color: var(--ink);
              border-color: #d9dee7;
            }
            .qf .qf-btn.alt:hover {
              background: #f8fafc;
            }
            .qf .qf-btn:disabled {
              opacity: 0.4;
              cursor: default;
            }
            .qf .qf-btn:focus-visible,
            .qf-tab:focus-visible,
            .qf-th:focus-visible {
              outline: 2px solid var(--acc);
              outline-offset: 2px;
            }
            .qf-actions {
              display: flex;
              gap: 8px;
              margin-left: auto;
            }
            .qf-tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              padding: 0 12px;
              border-bottom: 1px solid var(--line);
              scrollbar-width: none;
            }
            .qf .qf-tab {
              border: 0;
              background: none;
              padding: 9px 11px;
              margin: 0;
              font-size: 13px;
              font-weight: 600;
              color: var(--mut);
              border-bottom: 2px solid transparent;
              white-space: nowrap;
              cursor: pointer;
            }
            .qf-tab i {
              font-style: normal;
              font-weight: 500;
              font-size: 11.5px;
              margin-left: 4px;
              color: #94a3b8;
            }
            .qf .qf-tab[aria-selected="true"] {
              color: var(--ink);
              border-bottom-color: var(--ink);
            }
            .qf-scroll {
              margin-top: 16px;
              max-height: max(320px, calc(100vh - 300px));
              overflow: auto;
            }
            .qf-table {
              width: 100%;
              border-collapse: separate;
              border-spacing: 0;
              font-size: 12px;
            }
            .qf-table th {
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
            .qf-table th::before {
              content: "";
              position: absolute;
              top: 0;
              left: 2px;
              right: 2px;
              height: 2px;
              background: var(--bar, #111);
            }
            .qf .qf-th {
              width: 100%;
              border: 0;
              background: none;
              margin: 0;
              padding: 11px 5px 9px;
              text-align: inherit;
              font-size: 10.5px;
              font-weight: 700;
              text-transform: uppercase;
              color: #5b6472;
              cursor: pointer;
              white-space: nowrap;
            }
            .qf th[aria-sort="ascending"] .qf-th::after {
              content: " ↑";
              color: var(--acc);
            }
            .qf th[aria-sort="descending"] .qf-th::after {
              content: " ↓";
              color: var(--acc);
            }
            .qf-table td {
              padding: 9px 5px;
              border-bottom: 1px solid #eef0f4;
              white-space: nowrap;
              background: #fff;
            }
            .qf-table tbody tr:hover td {
              background: #f7f8fd;
            }
            .qf-table .qf-num {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            .qf-table .k {
              position: sticky;
              left: 0;
              z-index: 1;
              font-weight: 700;
              box-shadow: 1px 0 0 #eef0f4;
            }
            .qf-table th.k {
              z-index: 3;
            }
            .qf-chip {
              display: inline-block;
              padding: 2px 9px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 600;
              background: #eef0f3;
              color: #475569;
            }
            .qf-chip.Approved {
              background: #dcfce7;
              color: #166534;
            }
            .qf-chip.Submitted {
              background: #fef3c7;
              color: #92400e;
            }
            .qf-chip.Rejected {
              background: #fee2e2;
              color: #991b1b;
            }
            .qf-up {
              color: #c62828;
              font-weight: 600;
            }
            .qf-down {
              color: #15803d;
              font-weight: 600;
            }
            .qf-empty {
              display: flex;
              flex-direction: column;
              align-items: center;
              gap: 10px;
              padding: 34px 16px;
              font-size: 13px;
              color: var(--mut);
              text-align: center;
            }
            .qf-foot {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 10px 16px;
              padding: 11px 14px;
              border-top: 1px solid var(--line);
              font-size: 12px;
              color: var(--mut);
            }
            .qf-foot b {
              color: var(--ink);
              font-variant-numeric: tabular-nums;
            }
            .qf-pager {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px;
              margin-left: auto;
            }
            .qf .qf-pager .qf-in,
            .qf .qf-pager .qf-btn {
              height: 32px;
            }

            /* tablet and phone: each row becomes a card */
            @media screen and (max-width: 991.98px) {
              .qf-scroll {
                max-height: none;
                overflow: visible;
                margin-top: 0;
                background: #f4f6fa;
                padding: 10px;
              }
              .qf-table,
              .qf-table tbody {
                display: block;
              }
              .qf-table thead {
                display: none;
              }
              .qf-table tbody {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
              }
              .qf-table tr {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-content: start;
                gap: 9px 10px;
                padding: 12px;
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 12px;
              }
              .qf-table td,
              .qf-table tbody tr:hover td {
                display: block;
                min-width: 0;
                padding: 0;
                border: 0;
                background: none;
                white-space: normal;
                overflow-wrap: anywhere;
                text-align: left !important;
                font-size: 12.5px;
              }
              .qf-table td[data-label="Date"] {
                white-space: nowrap;
              }
              .qf-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 10.5px;
                color: var(--mut);
                margin-bottom: 1px;
              }
              .qf-table td.k {
                position: static;
                box-shadow: none;
                grid-column: 1/3;
                order: -2;
                font-size: 14px;
              }
              .qf-table td.st {
                order: -1;
                justify-self: end;
              }
              .qf-table td.k::before,
              .qf-table td.st::before {
                display: none;
              }
              .qf-table td.item {
                grid-column: 1/-1;
                font-weight: 600;
                padding-bottom: 8px;
                border-bottom: 1px dashed var(--line);
              }
            }
            @media screen and (max-width: 767.98px) {
              .qf-table tbody {
                grid-template-columns: minmax(0, 1fr);
              }
              .qf .qf-in {
                height: 42px;
                font-size: 16px;
              }
              .qf .qf-btn {
                height: 42px;
              }
              .qf .qf-unit,
              .qf .qf-search {
                flex: 1 1 100%;
                width: 100%;
                max-width: none;
              }
              .qf-dates {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                flex: 1 1 100%;
              }
              .qf-dates .qf-lbl {
                grid-column: 1/-1;
                margin-bottom: -3px;
              }
              .qf .qf-dates input[type="date"].qf-in {
                width: 100%;
                min-width: 0;
              }
              .qf-bar > .qf-btn {
                flex: 1;
              }
              .qf-actions {
                width: 100%;
                margin: 0;
              }
              .qf-actions .qf-btn {
                flex: 1;
              }
              .qf-pager {
                width: 100%;
                margin: 0;
                justify-content: space-between;
              }
            }
            @media print {
              .qf {
                border: 0;
                box-shadow: none;
              }
              .qf-bar,
              .qf-tabs,
              .qf-pager {
                display: none !important;
              }
              .qf-scroll {
                max-height: none;
                overflow: visible;
              }
              .qf-table {
                font-size: 7.5pt;
              }
              .qf-table th,
              .qf-table td,
              .qf-table .k {
                position: static;
                padding: 2px 3px;
                white-space: normal;
              }
              .qf .qf-th {
                padding: 2px 0;
                font-size: 7pt;
              }
            }
          </style>

          <div class="qf" id="qf">
            <div class="qf-bar no-print">
              <select class="qf-in qf-unit" id="qfUnit" aria-label="Unit">
                <option value="">All units</option>
              </select>
              <div class="qf-dates">
                <span class="qf-lbl">Quotation Date</span>
                <input
                  class="qf-in"
                  type="date"
                  id="qfFrom"
                  data-today-btn="1"
                  aria-label="Quotation date from"
                />
                <input
                  class="qf-in"
                  type="date"
                  id="qfTo"
                  data-today-btn="1"
                  aria-label="Quotation date to"
                />
              </div>
              <input
                class="qf-in qf-search"
                type="search"
                id="qfSearch"
                placeholder="Search"
                aria-label="Search quotation, buyer, style, item or supplier"
                autocomplete="off"
              />
              <button type="button" class="qf-btn" id="qfShow">Show</button>
              <button type="button" class="qf-btn alt" id="qfClear" hidden>
                Clear
              </button>
              <div class="qf-actions">
                <button type="button" class="qf-btn" id="qfExcel">
                  <i class="fa-solid fa-file-excel"></i> Excel
                </button>
                <a class="qf-btn" href="merch-quotation-new.html"
                  ><i class="fa-solid fa-plus"></i> New Quotation</a
                >
              </div>
            </div>

            <div
              class="qf-tabs no-print"
              role="tablist"
              aria-label="Material head"
            >
              <button
                type="button"
                class="qf-tab"
                role="tab"
                data-head=""
                aria-selected="true"
              >
                All<i></i>
              </button>
              <button
                type="button"
                class="qf-tab"
                role="tab"
                data-head="Fabric"
                aria-selected="false"
              >
                Fabric<i></i>
              </button>
              <button
                type="button"
                class="qf-tab"
                role="tab"
                data-head="Accessories"
                aria-selected="false"
              >
                Accessories<i></i>
              </button>
            </div>

            <div class="qf-scroll" id="qfScroll">
              <table class="qf-table">
                <thead>
                  <tr id="qfHead"></tr>
                </thead>
                <tbody id="qfBody"></tbody>
              </table>
            </div>
            <div class="qf-empty" id="qfEmpty" hidden>
              <span>Nothing to show.</span>
              <button type="button" class="qf-btn alt" id="qfReset">
                Clear filters
              </button>
            </div>

            <div class="qf-foot">
              <span aria-live="polite" id="qfCount"></span>
              <span>Amount / Dz total: <b id="qfTotal"></b></span>
              <div class="qf-pager no-print">
                <select class="qf-in" id="qfSize" aria-label="Rows per page">
                  <option value="10">10 rows</option>
                  <option value="25">25 rows</option>
                  <option value="50">50 rows</option>
                </select>
                <button type="button" class="qf-btn alt" id="qfPrev">
                  Previous
                </button>
                <span id="qfPage"></span>
                <button type="button" class="qf-btn alt" id="qfNext">
                  Next
                </button>
              </div>
            </div>
          </div>

          <script>
            (function () {
              "use strict";
              /* Static demo data: unit, quotation no, date, buyer, style, head, item, used place, color,
     supplier, source, cons/dz, wastage %, uom, last purchase, quoted price, status */
              var DATA = [
                [
                  "Unit-1",
                  "QT-26-0412",
                  "2026-12-22",
                  "UCM Sportswear",
                  "ST-4100",
                  "Fabric",
                  "Single Jersey 160 GSM",
                  "Body",
                  "Navy",
                  "Square Textiles",
                  "Local",
                  4.2,
                  5,
                  "KG",
                  4.85,
                  4.95,
                  "Submitted",
                ],
                [
                  "Unit-1",
                  "QT-26-0412",
                  "2026-12-22",
                  "UCM Sportswear",
                  "ST-4100",
                  "Fabric",
                  "1x1 Rib 220 GSM",
                  "Neck",
                  "Navy",
                  "Square Textiles",
                  "Local",
                  0.28,
                  7,
                  "KG",
                  5.4,
                  5.3,
                  "Submitted",
                ],
                [
                  "Unit-1",
                  "QT-26-0412",
                  "2026-12-22",
                  "UCM Sportswear",
                  "ST-4100",
                  "Accessories",
                  "Main Label",
                  "Neck",
                  "White",
                  "Trims & Co",
                  "Local",
                  12,
                  3,
                  "PCS",
                  0.018,
                  0.019,
                  "Submitted",
                ],
                [
                  "Unit-2",
                  "QT-26-0408",
                  "2026-12-20",
                  "PEPCO",
                  "ST-4177",
                  "Fabric",
                  "CVC Fleece 280 GSM",
                  "Body",
                  "Grey Melange",
                  "DBL Group",
                  "Local",
                  7.6,
                  6,
                  "KG",
                  5.1,
                  5.05,
                  "Approved",
                ],
                [
                  "Unit-2",
                  "QT-26-0408",
                  "2026-12-20",
                  "PEPCO",
                  "ST-4177",
                  "Accessories",
                  "Sewing Thread 40/2",
                  "All seams",
                  "Grey",
                  "Coats Bangladesh",
                  "Local",
                  0.45,
                  8,
                  "CONE",
                  1.2,
                  1.2,
                  "Approved",
                ],
                [
                  "Unit-2",
                  "QT-26-0408",
                  "2026-12-20",
                  "PEPCO",
                  "ST-4177",
                  "Accessories",
                  "Metal Zipper 20 cm",
                  "Front",
                  "Antique Brass",
                  "YKK",
                  "Import",
                  12,
                  2,
                  "PCS",
                  0.34,
                  0.37,
                  "Approved",
                ],
                [
                  "Unit-3",
                  "QT-26-0401",
                  "2026-12-17",
                  "Reliance",
                  "ST-4170",
                  "Fabric",
                  "Cotton Twill 7 oz",
                  "Body",
                  "Khaki",
                  "Arvind Mills",
                  "Import",
                  18.5,
                  4,
                  "YDS",
                  2.65,
                  2.78,
                  "Draft",
                ],
                [
                  "Unit-3",
                  "QT-26-0401",
                  "2026-12-17",
                  "Reliance",
                  "ST-4170",
                  "Fabric",
                  "Pocketing T/C 90 GSM",
                  "Pocket",
                  "White",
                  "Noman Group",
                  "Local",
                  3.1,
                  5,
                  "YDS",
                  0.95,
                  0.92,
                  "Draft",
                ],
                [
                  "Unit-3",
                  "QT-26-0401",
                  "2026-12-17",
                  "Reliance",
                  "ST-4170",
                  "Accessories",
                  "Shank Button",
                  "Waist",
                  "Gunmetal",
                  "Trims & Co",
                  "Local",
                  12,
                  3,
                  "PCS",
                  0.045,
                  0.045,
                  "Draft",
                ],
                [
                  "Unit-1",
                  "QT-26-0395",
                  "2026-12-14",
                  "LPP",
                  "ST-4152",
                  "Fabric",
                  "Pique 200 GSM",
                  "Body",
                  "Black",
                  "Envoy Textiles",
                  "Local",
                  5.3,
                  5,
                  "KG",
                  5.2,
                  5.55,
                  "Rejected",
                ],
                [
                  "Unit-1",
                  "QT-26-0395",
                  "2026-12-14",
                  "LPP",
                  "ST-4152",
                  "Accessories",
                  "Hang Tag",
                  "Side seam",
                  "Multi",
                  "Label Tex",
                  "Local",
                  12,
                  4,
                  "PCS",
                  0.022,
                  0.021,
                  "Rejected",
                ],
                [
                  "Unit-2",
                  "QT-26-0388",
                  "2026-12-10",
                  "UCM Sportswear",
                  "ST-4138",
                  "Accessories",
                  "Poly Bag 30x40 cm",
                  "Packing",
                  "Clear",
                  "Pack Mark",
                  "Local",
                  12,
                  3,
                  "PCS",
                  0.031,
                  0.033,
                  "Approved",
                ],
                [
                  "Unit-2",
                  "QT-26-0388",
                  "2026-12-10",
                  "UCM Sportswear",
                  "ST-4138",
                  "Fabric",
                  "Interlock 240 GSM",
                  "Body",
                  "Red",
                  "DBL Group",
                  "Local",
                  6.1,
                  6,
                  "KG",
                  5.75,
                  5.6,
                  "Approved",
                ],
                [
                  "Unit-3",
                  "QT-26-0372",
                  "2026-12-03",
                  "PEPCO",
                  "ST-4119",
                  "Accessories",
                  "Elastic 32 mm",
                  "Waist",
                  "Black",
                  "Coats Bangladesh",
                  "Local",
                  8.4,
                  5,
                  "YDS",
                  0.11,
                  0.12,
                  "Approved",
                ],
              ];
              /* key, heading, numeric, header bar colour */
              var COLS = [
                ["unit", "Unit"],
                ["no", "Quotation No"],
                ["date", "Date"],
                ["buyer", "Buyer"],
                ["style", "Style"],
                ["head", "Head"],
                ["item", "Item"],
                ["place", "Used Place"],
                ["color", "Color"],
                ["supplier", "Supplier"],
                ["source", "Source"],
                ["cons", "Cons / Dz", 1],
                ["waste", "W %", 1, "#6d28d9"],
                ["total", "Total / Dz", 1, "#0f766e"],
                ["uom", "Unit"],
                ["last", "Last Purchase", 1],
                ["price", "Quoted Price", 1, "#0f766e"],
                ["diff", "Diff %", 1, "#6d28d9"],
                ["amount", "Amount / Dz", 1],
                ["status", "Status"],
              ];
              var KEYS = [
                "unit",
                "no",
                "date",
                "buyer",
                "style",
                "head",
                "item",
                "place",
                "color",
                "supplier",
                "source",
                "cons",
                "waste",
                "uom",
                "last",
                "price",
                "status",
              ];
              var MON = [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug",
                "Sep",
                "Oct",
                "Nov",
                "Dec",
              ];

              var rows = DATA.map(function (a) {
                var r = {};
                KEYS.forEach(function (k, i) {
                  r[k] = a[i];
                });
                r.total = r.cons * (1 + r.waste / 100);
                r.amount = r.total * r.price;
                r.diff = r.last ? ((r.price - r.last) / r.last) * 100 : 0;
                return r;
              });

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
              function text(r, k) {
                var v = r[k];
                if (k === "date") {
                  var p = v.split("-");
                  return p[2] + "-" + MON[p[1] - 1] + "-" + p[0];
                }
                if (k === "last" || k === "price")
                  return v.toFixed(v < 0.1 ? 3 : 2);
                if (k === "cons" || k === "total" || k === "amount")
                  return v.toFixed(2);
                if (k === "diff")
                  return (
                    (v > 0.005 ? "+" : "") +
                    (Math.abs(v) < 0.005 ? 0 : v).toFixed(2)
                  );
                return String(v);
              }

              var state = {
                head: "",
                sort: "date",
                dir: -1,
                page: 1,
                size: 10,
              };
              var tabs = [].slice.call(document.querySelectorAll(".qf-tab"));

              rows
                .map(function (r) {
                  return r.unit;
                })
                .filter(function (u, i, a) {
                  return a.indexOf(u) === i;
                })
                .sort()
                .forEach(function (u) {
                  $("qfUnit").add(new Option(u, u));
                });

              $("qfHead").innerHTML = COLS.map(function (c) {
                return (
                  '<th scope="col" data-key="' +
                  c[0] +
                  '" class="' +
                  (c[2] ? "qf-num " : "") +
                  (c[0] === "no" ? "k" : "") +
                  '"' +
                  (c[3] ? ' style="--bar:' + c[3] + '"' : "") +
                  '><button type="button" class="qf-th">' +
                  c[1] +
                  "</button></th>"
                );
              }).join("");

              /* every filter except the tab, so the tab counts stay truthful */
              function base() {
                var unit = $("qfUnit").value,
                  from = $("qfFrom").value,
                  to = $("qfTo").value;
                var q = $("qfSearch").value.trim().toLowerCase();
                return rows.filter(function (r) {
                  return (
                    (!unit || r.unit === unit) &&
                    (!from || r.date >= from) &&
                    (!to || r.date <= to) &&
                    (!q ||
                      [
                        r.no,
                        r.buyer,
                        r.style,
                        r.item,
                        r.color,
                        r.supplier,
                        r.source,
                        r.status,
                        r.place,
                      ]
                        .join(" ")
                        .toLowerCase()
                        .indexOf(q) > -1)
                  );
                });
              }
              function filtered() {
                return base()
                  .filter(function (r) {
                    return !state.head || r.head === state.head;
                  })
                  .sort(function (a, b) {
                    var x = a[state.sort],
                      y = b[state.sort];
                    return (
                      (typeof x === "number"
                        ? x - y
                        : String(x).localeCompare(String(y), undefined, {
                            numeric: true,
                          })) * state.dir
                    );
                  });
              }
              function cell(r, c) {
                var k = c[0],
                  v = esc(text(r, k)),
                  cls = c[2] ? "qf-num" : "";
                if (k === "no") cls = "k";
                if (k === "item") cls = "item";
                if (k === "status") {
                  cls = "st";
                  v = '<span class="qf-chip ' + v + '">' + v + "</span>";
                }
                if (k === "diff" && Math.abs(r.diff) >= 0.005)
                  v =
                    '<span class="' +
                    (r.diff > 0 ? "qf-up" : "qf-down") +
                    '">' +
                    v +
                    "</span>";
                return (
                  '<td class="' +
                  cls +
                  '" data-label="' +
                  c[1] +
                  '">' +
                  v +
                  "</td>"
                );
              }

              function render(all) {
                var pool = base(),
                  list = filtered();
                var size = all === true ? Math.max(list.length, 1) : state.size;
                var pages = Math.max(1, Math.ceil(list.length / size));
                var page =
                  all === true ? 1 : (state.page = Math.min(state.page, pages));
                var start = (page - 1) * size,
                  shown = list.slice(start, start + size);

                $("qfBody").innerHTML = shown
                  .map(function (r) {
                    return (
                      "<tr>" +
                      COLS.map(function (c) {
                        return cell(r, c);
                      }).join("") +
                      "</tr>"
                    );
                  })
                  .join("");
                tabs.forEach(function (t) {
                  var h = t.dataset.head;
                  t.querySelector("i").textContent = pool.filter(function (r) {
                    return !h || r.head === h;
                  }).length;
                  t.setAttribute("aria-selected", String(h === state.head));
                });
                [].forEach.call($("qfHead").cells, function (th) {
                  if (th.dataset.key === state.sort)
                    th.setAttribute(
                      "aria-sort",
                      state.dir > 0 ? "ascending" : "descending",
                    );
                  else th.removeAttribute("aria-sort");
                });
                $("qfEmpty").hidden = list.length > 0;
                $("qfScroll").hidden = !list.length;
                $("qfCount").textContent = list.length
                  ? start +
                    1 +
                    "–" +
                    (start + shown.length) +
                    " of " +
                    list.length +
                    " rows"
                  : "0 rows";
                $("qfTotal").textContent = list
                  .reduce(function (s, r) {
                    return s + r.amount;
                  }, 0)
                  .toFixed(2);
                $("qfPage").textContent = "Page " + page + " of " + pages;
                $("qfPrev").disabled = page <= 1;
                $("qfNext").disabled = page >= pages;
                $("qfExcel").disabled = !list.length;
                $("qfClear").hidden = !(
                  $("qfUnit").value ||
                  $("qfFrom").value ||
                  $("qfTo").value ||
                  $("qfSearch").value
                );
              }

              function refresh() {
                $("qfTo").min = $("qfFrom").value;
                $("qfFrom").max = $("qfTo").value;
                state.page = 1;
                render();
              }
              function clearAll() {
                ["qfUnit", "qfFrom", "qfTo", "qfSearch"].forEach(function (id) {
                  $(id).value = "";
                });
                state.head = "";
                refresh();
              }

              ["qfUnit", "qfFrom", "qfTo"].forEach(function (id) {
                $(id).addEventListener("change", refresh);
              });
              $("qfSearch").addEventListener("input", refresh);
              $("qfShow").addEventListener("click", refresh);
              $("qfClear").addEventListener("click", clearAll);
              $("qfReset").addEventListener("click", clearAll);
              tabs.forEach(function (t) {
                t.addEventListener("click", function () {
                  state.head = t.dataset.head;
                  refresh();
                });
              });
              $("qfHead").addEventListener("click", function (e) {
                var th = e.target.closest("th");
                if (!th) return;
                state.dir = state.sort === th.dataset.key ? -state.dir : 1;
                state.sort = th.dataset.key;
                refresh();
              });
              $("qfSize").addEventListener("change", function () {
                state.size = +this.value;
                refresh();
              });
              $("qfPrev").addEventListener("click", function () {
                state.page--;
                render();
              });
              $("qfNext").addEventListener("click", function () {
                state.page++;
                render();
              });

              /* CSV with BOM: opens directly in Excel */
              $("qfExcel").addEventListener("click", function () {
                var lines = [
                  COLS.map(function (c) {
                    return c[1];
                  }),
                ].concat(
                  filtered().map(function (r) {
                    return COLS.map(function (c) {
                      return text(r, c[0]);
                    });
                  }),
                );
                var csv =
                  "\ufeff" +
                  lines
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
                a.download = "quotation-fabric-accessories.csv";
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(function () {
                  URL.revokeObjectURL(a.href);
                }, 1000);
              });

              /* print every filtered row, not only the current page */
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
