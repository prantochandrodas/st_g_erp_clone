@extends('layouts.app')

@section('title', 'projection-page · ST G-ERP')
@section('heading', 'projection-page — Floors')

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
                grid-template-columns: repeat(3, 1fr);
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
              <div>Prepared by</div>
              <div>Checked by</div>
              <div>Approved by</div>
            </div></template
          >
          <style>
            .qp {
              --ink: #111827;
              --mut: #64748b;
              --line: #e5e7eb;
              --acc: var(--ac, #4f46e5);
              color: var(--ink);
              min-width: 0;
            }
            .qp * {
              box-sizing: border-box;
            }
            .qp [hidden] {
              display: none !important;
            }
            .qp-card {
              background: #fff;
              border: 1px solid var(--line);
              border-radius: 14px;
              margin-bottom: 14px;
              box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 12px 32px -24px rgba(15, 23, 42, 0.35);
            }
            .qp-kpis {
              display: grid;
              grid-template-columns: repeat(4, minmax(0, 1fr));
              gap: 10px;
              margin-bottom: 14px;
            }
            .qp .qp-kpi {
              display: block;
              width: 100%;
              margin: 0;
              text-align: left;
              background: #fff;
              border: 1px solid #dbe3f0;
              border-radius: 12px;
              padding: 9px 12px;
              color: var(--ink);
              cursor: pointer;
              transition:
                border-color 0.15s,
                box-shadow 0.15s;
            }
            .qp-kpi span {
              display: block;
              font-size: 11px;
              text-transform: uppercase;
              letter-spacing: 0.05em;
              color: var(--mut);
            }
            .qp-kpi b {
              display: block;
              font-size: 19px;
              line-height: 1.3;
              font-variant-numeric: tabular-nums;
            }
            .qp .qp-kpi:hover {
              border-color: #b6c2da;
            }
            .qp .qp-kpi[aria-pressed="true"] {
              border-color: var(--acc);
              box-shadow: inset 0 -3px 0 var(--acc);
            }
            .qp-head {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 4px 12px;
              padding: 11px 16px;
              border-bottom: 1px solid var(--line);
            }
            .qp-head h3 {
              margin: 0;
              font-size: 14px;
              font-weight: 700;
              white-space: nowrap;
            }
            .qp-head small {
              font-size: 12px;
              color: var(--mut);
            }
            .qp-body {
              padding: 14px 16px;
            }
            .qp-grid {
              display: grid;
              grid-template-columns: repeat(4, minmax(0, 1fr));
              gap: 12px 10px;
            }
            .qp-f {
              display: flex;
              flex-direction: column;
              gap: 4px;
              min-width: 0;
            }
            .qp-f > label {
              margin: 0;
              font-size: 12px;
              font-weight: 600;
              color: #475569;
            }
            .qp-f em {
              font-style: normal;
              color: #dc2626;
            }
            .qp-wide {
              grid-column: 1/-1;
            }
            .qp .qp-in {
              width: 100%;
              min-width: 0;
              height: 36px;
              margin: 0;
              border: 1px solid #d9dee7;
              border-radius: 9px;
              background-color: #fff;
              color: var(--ink);
              font-size: 13px;
              padding: 0 11px;
            }
            .qp .qp-in:focus {
              outline: 0;
              border-color: var(--acc);
              box-shadow: 0 0 0 3px
                color-mix(in srgb, var(--acc) 18%, transparent);
            }
            .qp .qp-in[aria-invalid="true"] {
              border-color: #dc2626;
            }
            .qp-err {
              font-size: 11.5px;
              color: #c62828;
            }
            .qp-pick {
              display: flex;
              gap: 6px;
            }
            .qp .qp-btn {
              height: 36px;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 7px;
              margin: 0;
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
            }
            .qp .qp-btn:hover {
              background: #2b3648;
              color: #fff;
            }
            .qp .qp-btn.alt {
              background: #fff;
              color: var(--ink);
              border-color: #d9dee7;
            }
            .qp .qp-btn.alt:hover {
              background: #f8fafc;
            }
            .qp .qp-btn.plus {
              flex: 0 0 36px;
              padding: 0;
              background: #ecfdf3;
              border-color: #bbe5c9;
              color: #15803d;
              font-size: 18px;
            }
            .qp .qp-btn.sm {
              height: 28px;
              padding: 0 10px;
              font-size: 11.5px;
              border-radius: 7px;
            }
            .qp .qp-btn.danger {
              color: #b91c1c;
              border-color: #f3c4c4;
            }
            .qp .qp-btn:focus-visible,
            .qp-kpi:focus-visible,
            .qp-th:focus-visible {
              outline: 2px solid var(--acc);
              outline-offset: 2px;
            }
            .qp-acts {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px;
              margin-top: 14px;
            }
            .qp-value {
              margin-left: auto;
              font-size: 12px;
              color: var(--mut);
            }
            .qp-value b {
              font-size: 15px;
              color: var(--ink);
              font-variant-numeric: tabular-nums;
              margin-left: 4px;
            }
            .qp-note {
              margin: 10px 0 0;
              font-size: 12px;
              color: var(--mut);
            }
            .qp-filter {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              padding: 12px 16px;
            }
            .qp .qp-filter .qp-in {
              width: auto;
            }
            .qp .qp-filter .qp-search {
              flex: 0 1 260px;
            }
            .qp-scroll {
              max-height: max(320px, calc(100vh - 260px));
              overflow: auto;
              border-radius: 0 0 13px 13px;
            }
            .qp-table {
              width: 100%;
              border-collapse: separate;
              border-spacing: 0;
              font-size: 12.5px;
            }
            .qp-table th {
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
            .qp-table th::before {
              content: "";
              position: absolute;
              top: 0;
              left: 2px;
              right: 2px;
              height: 2px;
              background: var(--bar, #111);
            }
            .qp .qp-th {
              width: 100%;
              margin: 0;
              border: 0;
              background: none;
              padding: 11px 9px 9px;
              text-align: inherit;
              font-size: 11px;
              font-weight: 700;
              text-transform: uppercase;
              color: #5b6472;
              cursor: pointer;
              white-space: nowrap;
            }
            .qp th[aria-sort="ascending"] .qp-th::after {
              content: " ↑";
              color: var(--acc);
            }
            .qp th[aria-sort="descending"] .qp-th::after {
              content: " ↓";
              color: var(--acc);
            }
            .qp-table td {
              padding: 8px 9px;
              border-bottom: 1px solid #eef0f4;
              white-space: nowrap;
            }
            .qp-table tbody tr:hover {
              background: #f7f8fd;
            }
            .qp-table tbody tr.editing {
              background: #eef0ff;
            }
            .qp-table .qp-num {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            .qp-table .act {
              text-align: right;
            }
            .qp-table .act > div {
              display: inline-flex;
              gap: 6px;
              align-items: center;
            }
            .qp-table td small {
              display: block;
              font-size: 11px;
              color: var(--mut);
            }
            .qp-chip {
              display: inline-block;
              padding: 2px 9px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 700;
            }
            .qp-chip.Open {
              background: #e0e7ff;
              color: #3730a3;
            }
            .qp-chip.Confirmed {
              background: #dcfce7;
              color: #166534;
            }
            .qp-chip.Cancelled {
              background: #fee2e2;
              color: #991b1b;
            }
            .qp-empty {
              padding: 30px 16px;
              text-align: center;
              font-size: 13px;
              color: var(--mut);
            }
            .qp-toast {
              position: fixed;
              left: 50%;
              bottom: 90px;
              transform: translateX(-50%);
              z-index: 12001;
              max-width: 92vw;
              width: max-content;
              background: #111827;
              color: #fff;
              border-radius: 10px;
              padding: 10px 16px;
              font-size: 13px;
              box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            }

            @media screen and (max-width: 1200px) {
              .qp-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
              }
            }
            /* tablet and phone: each projection becomes a card */
            @media screen and (max-width: 991.98px) {
              .qp-scroll {
                max-height: none;
                overflow: visible;
                background: #f4f6fa;
                padding: 10px;
                border-top: 1px solid var(--line);
              }
              .qp-table,
              .qp-table tbody {
                display: block;
              }
              .qp-table thead {
                display: none;
              }
              .qp-table tbody {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
              }
              .qp-table tbody tr {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-content: start;
                gap: 9px 10px;
                padding: 12px;
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 12px;
              }
              .qp-table tbody tr.editing {
                border-color: var(--acc);
              }
              .qp-table td {
                display: block;
                min-width: 0;
                padding: 0;
                border: 0;
                white-space: normal;
                overflow-wrap: anywhere;
                text-align: left !important;
              }
              .qp-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 10.5px;
                color: var(--mut);
                margin-bottom: 1px;
              }
              .qp-table td.sl {
                display: none;
              }
              .qp-table td.buyer {
                grid-column: 1/3;
                order: -2;
                font-size: 14px;
                font-weight: 700;
              }
              .qp-table td.st {
                order: -1;
                justify-self: end;
              }
              .qp-table td.buyer::before,
              .qp-table td.st::before,
              .qp-table td.act::before {
                display: none;
              }
              .qp-table td.act {
                grid-column: 1/-1;
                padding-top: 9px;
                border-top: 1px dashed var(--line);
              }
              .qp-table .act > div {
                display: flex;
                flex-wrap: wrap;
              }
              .qp .qp-table .qp-btn.sm {
                height: 36px;
                flex: 1;
              }
            }
            @media screen and (max-width: 767.98px) {
              .qp-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              .qp-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              .qp-table tbody {
                grid-template-columns: minmax(0, 1fr);
              }
              .qp .qp-in {
                height: 42px;
                font-size: 16px;
              }
              .qp .qp-btn {
                height: 42px;
              }
              .qp .qp-btn.plus {
                flex-basis: 42px;
              }
              .qp-acts > .qp-btn {
                flex: 1;
              }
              .qp-value {
                width: 100%;
                margin: 0;
              }
              .qp .qp-filter .qp-search {
                flex: 1 1 100%;
              }
              .qp .qp-filter select,
              .qp .qp-filter .qp-btn {
                flex: 1;
              }
            }
            @media screen and (max-width: 479.98px) {
              .qp-grid {
                grid-template-columns: minmax(0, 1fr);
              }
              .qp-body {
                padding: 12px;
              }
            }
            @media print {
              .qp-kpis,
              .qp-form,
              .qp-filter,
              .qp-toast,
              .qp-table .act {
                display: none !important;
              }
              .qp-card {
                border: 0;
                box-shadow: none;
              }
              .qp-scroll {
                max-height: none;
                overflow: visible;
              }
              .qp-table th,
              .qp-table td {
                position: static;
                padding: 3px 4px;
              }
            }
          </style>

          <div class="qp">
            <div class="qp-kpis no-print">
              <button
                type="button"
                class="qp-kpi"
                data-status="Open"
                aria-pressed="false"
              >
                <span>Open</span><b id="qpOpen">0</b>
              </button>
              <button
                type="button"
                class="qp-kpi"
                data-status="Confirmed"
                aria-pressed="false"
              >
                <span>Confirmed</span><b id="qpConfirmed">0</b>
              </button>
              <button
                type="button"
                class="qp-kpi"
                data-status="Cancelled"
                aria-pressed="false"
              >
                <span>Cancelled</span><b id="qpCancelled">0</b>
              </button>
              <button
                type="button"
                class="qp-kpi"
                data-status="Open"
                aria-pressed="false"
              >
                <span>Open Qty</span><b id="qpQty">0</b>
              </button>
            </div>

            <section class="qp-card qp-form no-print" id="qpForm">
              <div class="qp-head">
                <h3 id="qpTitle">New projection</h3>
                <small
                  >Confirm করলে order তৈরি হয়ে Order Entry খুলে যাবে</small
                >
              </div>
              <div class="qp-body">
                <div class="qp-grid">
                  <div class="qp-f">
                    <label for="f_buyer">Buyer <em>*</em></label>
                    <div class="qp-pick">
                      <select class="qp-in" id="f_buyer">
                        <option value="">Select buyer</option>
                      </select>
                      <button
                        type="button"
                        class="qp-btn plus"
                        id="qpBuyerBtn"
                        aria-label="Add a new buyer"
                        title="Add a new buyer"
                        aria-expanded="false"
                      >
                        +
                      </button>
                    </div>
                    <div class="qp-pick" id="qpBuyerAdd" hidden>
                      <input
                        class="qp-in"
                        id="qpBuyerName"
                        placeholder="New buyer name"
                        aria-label="New buyer name"
                        maxlength="60"
                      /><button type="button" class="qp-btn" id="qpBuyerSave">
                        Add
                      </button>
                    </div>
                  </div>
                  <div class="qp-f">
                    <label for="f_style">Style No <em>*</em></label
                    ><input
                      class="qp-in"
                      id="f_style"
                      placeholder="e.g. 32112_AN-BE-LADIES"
                      maxlength="60"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_style_name">Style Name</label
                    ><input
                      class="qp-in"
                      id="f_style_name"
                      placeholder="e.g. Ladies Shorts"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_item">Item</label
                    ><select class="qp-in" id="f_item">
                      <option value="">—</option>
                    </select>
                  </div>
                  <div class="qp-f">
                    <label for="f_order_no">Order No (Non-PO)</label
                    ><input
                      class="qp-in"
                      id="f_order_no"
                      placeholder="optional"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_season">Season</label
                    ><input class="qp-in" id="f_season" placeholder="SS27" />
                  </div>
                  <div class="qp-f">
                    <label for="f_qty">Quantity (pcs)</label
                    ><input
                      class="qp-in"
                      id="f_qty"
                      inputmode="numeric"
                      placeholder="0"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_fob">FOB / Pcs (USD)</label
                    ><input
                      class="qp-in"
                      id="f_fob"
                      inputmode="decimal"
                      placeholder="0.00"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_cm">CM / Pcs (USD)</label
                    ><input
                      class="qp-in"
                      id="f_cm"
                      inputmode="decimal"
                      placeholder="0.00"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_smv">SMV</label
                    ><input
                      class="qp-in"
                      id="f_smv"
                      inputmode="decimal"
                      placeholder="0.00"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_company">Beneficiary Company</label
                    ><select class="qp-in" id="f_company">
                      <option value="">—</option>
                    </select>
                  </div>
                  <div class="qp-f">
                    <label for="f_date">Order Date</label
                    ><input
                      class="qp-in"
                      type="date"
                      id="f_date"
                      data-today-btn="1"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_ship1">Ship From</label
                    ><input
                      class="qp-in"
                      type="date"
                      id="f_ship1"
                      data-today-btn="1"
                    />
                  </div>
                  <div class="qp-f">
                    <label for="f_ship2">Ship To</label
                    ><input
                      class="qp-in"
                      type="date"
                      id="f_ship2"
                      data-today-btn="1"
                    />
                  </div>
                  <div class="qp-f qp-wide">
                    <label for="f_remarks">Remarks</label
                    ><input
                      class="qp-in"
                      id="f_remarks"
                      placeholder="anything to remember"
                    />
                  </div>
                </div>
                <div class="qp-acts">
                  <button type="button" class="qp-btn" id="qpSave">
                    Save projection
                  </button>
                  <button type="button" class="qp-btn alt" id="qpClear">
                    Clear
                  </button>
                  <span class="qp-value"
                    >Order value (USD)<b id="qpValue">0.00</b></span
                  >
                </div>
                <p class="qp-note">
                  Projection থেকে order হলে Job No ওই Order Entry-তেই দেওয়া হবে
                  (company সহ প্রথম Save-এ) — এখানে আলাদা করে কিছু টাইপ করতে হবে
                  না।
                </p>
              </div>
            </section>

            <section class="qp-card">
              <div class="qp-head">
                <h3>Projections</h3>
                <small id="qpCount" aria-live="polite"></small>
              </div>
              <div class="qp-filter no-print">
                <input
                  class="qp-in qp-search"
                  type="search"
                  id="qpSearch"
                  placeholder="Style, buyer, order no or season"
                  aria-label="Search projections"
                  autocomplete="off"
                />
                <select class="qp-in" id="qpStatus" aria-label="Status">
                  <option value="">All statuses</option>
                  <option>Open</option>
                  <option>Confirmed</option>
                  <option>Cancelled</option>
                </select>
                <button type="button" class="qp-btn" id="qpShow">Show</button>
              </div>
              <div class="qp-scroll" id="qpScroll">
                <table class="qp-table">
                  <thead>
                    <tr id="qpHead"></tr>
                  </thead>
                  <tbody id="qpBody"></tbody>
                </table>
              </div>
              <div class="qp-empty" id="qpEmpty" hidden></div>
            </section>
            <div
              class="qp-toast no-print"
              id="qpToast"
              role="status"
              hidden
            ></div>
          </div>

          <script>
            (function () {
              "use strict";
              /* Static demo data (kept in memory only; a reload restores it) */
              var BUYERS = [
                "Fashion Linq",
                "LPP",
                "PEPCO",
                "Piazza Italia",
                "Pull&Bear",
                "Reliance",
                "UCM Sportswear",
              ];
              var ITEMS = [
                "T-Shirt",
                "Polo Shirt",
                "Hoodie",
                "Shorts",
                "Trouser",
                "Jacket",
              ];
              var COMPANIES = [
                "Shangu Valley Ltd.",
                "ST Apparels Ltd.",
                "ST Knitwear Ltd.",
              ];
              var KEYS = [
                "buyer",
                "style",
                "style_name",
                "item",
                "order_no",
                "season",
                "qty",
                "fob",
                "cm",
                "smv",
                "company",
                "date",
                "ship1",
                "ship2",
                "remarks",
              ];
              var NUMERIC = ["qty", "fob", "cm", "smv"];
              var rows = [
                [
                  "UCM Sportswear",
                  "ST-4100",
                  "Mens Crew Tee",
                  "T-Shirt",
                  "PO-7781",
                  "SS27",
                  12500,
                  3.45,
                  0.85,
                  8.5,
                  "Shangu Valley Ltd.",
                  "2026-12-22",
                  "2027-03-05",
                  "2027-03-20",
                  "",
                  "Open",
                ],
                [
                  "PEPCO",
                  "ST-4177",
                  "Kids Fleece Hoodie",
                  "Hoodie",
                  "",
                  "AW27",
                  8400,
                  6.2,
                  1.55,
                  19.4,
                  "ST Knitwear Ltd.",
                  "2026-12-20",
                  "2027-06-10",
                  "2027-06-30",
                  "Lab dip pending",
                  "Open",
                ],
                [
                  "Reliance",
                  "ST-4170",
                  "Ladies Twill Shorts",
                  "Shorts",
                  "RL-2210",
                  "SS27",
                  15600,
                  4.8,
                  1.2,
                  14.2,
                  "ST Apparels Ltd.",
                  "2026-12-17",
                  "2027-02-15",
                  "2027-02-28",
                  "",
                  "Confirmed",
                ],
                [
                  "LPP",
                  "ST-4152",
                  "Pique Polo",
                  "Polo Shirt",
                  "",
                  "SS27",
                  6000,
                  5.1,
                  1.3,
                  15.8,
                  "Shangu Valley Ltd.",
                  "2026-12-14",
                  "2027-03-01",
                  "2027-03-12",
                  "",
                  "Cancelled",
                ],
                [
                  "Piazza Italia",
                  "ST-4135",
                  "Basic Jogger",
                  "Trouser",
                  "PI-0934",
                  "AW27",
                  9800,
                  5.65,
                  1.4,
                  17.1,
                  "ST Apparels Ltd.",
                  "2026-12-10",
                  "2027-07-05",
                  "2027-07-25",
                  "",
                  "Open",
                ],
                [
                  "Pull&Bear",
                  "ST-4142",
                  "Coach Jacket",
                  "Jacket",
                  "",
                  "AW27",
                  4200,
                  11.9,
                  2.95,
                  31.0,
                  "ST Knitwear Ltd.",
                  "2026-12-03",
                  "2027-08-01",
                  "2027-08-18",
                  "",
                  "Confirmed",
                ],
              ].map(function (a, i) {
                var r = { id: i + 1, status: a[KEYS.length] };
                KEYS.forEach(function (k, n) {
                  r[k] = a[n];
                });
                return r;
              });
              /* key, heading, numeric, header bar colour */
              var COLS = [
                ["id", "#"],
                ["buyer", "Buyer"],
                ["style", "Style"],
                ["season", "Season"],
                ["qty", "Qty", 1, "#4338ca"],
                ["fob", "FOB", 1, "#0f766e"],
                ["cm", "CM", 1, "#0f766e"],
                ["ship1", "Ship", 0, "#4338ca"],
                ["status", "Status"],
                ["act", "Order / Action"],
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
              var editId = null,
                askId = null,
                sort = "id",
                dir = -1,
                toastTimer;

              function $(id) {
                return document.getElementById(id);
              }
              function el(k) {
                return $("f_" + k);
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
              function num(s) {
                var v = String(s).replace(/,/g, "").trim();
                return v === "" ? 0 : Number(v);
              }
              function int(n) {
                return n.toLocaleString("en-US");
              }
              function money(n) {
                return n.toLocaleString("en-US", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
              }
              function day(s) {
                if (!s) return "—";
                var p = s.split("-");
                return p[2] + "-" + MON[p[1] - 1] + "-" + p[0].slice(2);
              }
              function today() {
                var d = new Date();
                return (
                  d.getFullYear() +
                  "-" +
                  String(d.getMonth() + 1).padStart(2, "0") +
                  "-" +
                  String(d.getDate()).padStart(2, "0")
                );
              }
              function toast(msg) {
                var t = $("qpToast");
                t.textContent = msg;
                t.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                  t.hidden = true;
                }, 2600);
              }
              function options(select, list) {
                list.forEach(function (v) {
                  select.add(new Option(v, v));
                });
              }
              options(el("buyer"), BUYERS);
              options(el("item"), ITEMS);
              options(el("company"), COMPANIES);

              $("qpHead").innerHTML = COLS.map(function (c) {
                var cls = c[2] ? "qp-num" : c[0] === "act" ? "act" : "";
                return (
                  '<th scope="col" data-key="' +
                  c[0] +
                  '" class="' +
                  cls +
                  '"' +
                  (c[3] ? ' style="--bar:' + c[3] + '"' : "") +
                  ">" +
                  '<button type="button" class="qp-th"' +
                  (c[0] === "act" ? ' tabindex="-1"' : "") +
                  ">" +
                  c[1] +
                  "</button></th>"
                );
              }).join("");

              function actions(r) {
                function b(act, label, cls) {
                  return (
                    '<button type="button" class="qp-btn sm ' +
                    cls +
                    '" data-act="' +
                    act +
                    '">' +
                    label +
                    "</button>"
                  );
                }
                if (r.status === "Open") {
                  return (
                    b("confirm", "Confirm", "") +
                    b("edit", "Edit", "alt") +
                    b(
                      "cancel",
                      askId === r.id ? "Sure? Cancel" : "Cancel",
                      "alt danger",
                    )
                  );
                }
                if (r.status === "Confirmed")
                  return '<a class="qp-btn sm alt" href="merch-page.html">Open Order Entry</a>';
                return b("reopen", "Reopen", "alt");
              }

              function render() {
                var q = $("qpSearch").value.trim().toLowerCase(),
                  st = $("qpStatus").value;
                var list = rows
                  .filter(function (r) {
                    return (
                      (!st || r.status === st) &&
                      (!q ||
                        [r.style, r.style_name, r.buyer, r.order_no, r.season]
                          .join(" ")
                          .toLowerCase()
                          .indexOf(q) > -1)
                    );
                  })
                  .sort(function (a, b) {
                    var x = a[sort],
                      y = b[sort];
                    return (
                      (typeof x === "number"
                        ? x - y
                        : String(x).localeCompare(String(y), undefined, {
                            numeric: true,
                          })) * dir
                    );
                  });

                $("qpBody").innerHTML = list
                  .map(function (r) {
                    return (
                      '<tr data-id="' +
                      r.id +
                      '"' +
                      (r.id === editId ? ' class="editing"' : "") +
                      ">" +
                      '<td class="sl">' +
                      r.id +
                      "</td>" +
                      '<td class="buyer">' +
                      esc(r.buyer) +
                      "</td>" +
                      '<td data-label="Style"><b>' +
                      esc(r.style) +
                      "</b><small>" +
                      esc(r.style_name) +
                      "</small></td>" +
                      '<td data-label="Season">' +
                      esc(r.season || "—") +
                      "</td>" +
                      '<td data-label="Qty" class="qp-num">' +
                      int(r.qty) +
                      "</td>" +
                      '<td data-label="FOB" class="qp-num">' +
                      money(r.fob) +
                      "</td>" +
                      '<td data-label="CM" class="qp-num">' +
                      money(r.cm) +
                      "</td>" +
                      '<td data-label="Ship">' +
                      day(r.ship1) +
                      "<small>" +
                      (r.ship2 ? "to " + day(r.ship2) : "") +
                      "</small></td>" +
                      '<td class="st"><span class="qp-chip ' +
                      r.status +
                      '">' +
                      r.status +
                      "</span></td>" +
                      '<td class="act"><div>' +
                      actions(r) +
                      "</div></td></tr>"
                    );
                  })
                  .join("");

                function count(s) {
                  return rows.filter(function (r) {
                    return r.status === s;
                  });
                }
                $("qpOpen").textContent = count("Open").length;
                $("qpConfirmed").textContent = count("Confirmed").length;
                $("qpCancelled").textContent = count("Cancelled").length;
                $("qpQty").textContent = int(
                  count("Open").reduce(function (s, r) {
                    return s + r.qty;
                  }, 0),
                );
                [].forEach.call(
                  document.querySelectorAll(".qp-kpi"),
                  function (k, i) {
                    k.setAttribute(
                      "aria-pressed",
                      String(i < 3 && k.dataset.status === st),
                    );
                  },
                );
                [].forEach.call($("qpHead").cells, function (th) {
                  if (th.dataset.key === sort)
                    th.setAttribute(
                      "aria-sort",
                      dir > 0 ? "ascending" : "descending",
                    );
                  else th.removeAttribute("aria-sort");
                });
                $("qpCount").textContent = list.length + " row(s)";
                $("qpScroll").hidden = !list.length;
                $("qpEmpty").hidden = !!list.length;
                $("qpEmpty").textContent = rows.length
                  ? "No projection matches this search or status."
                  : "No projection yet. উপরের ফর্মে প্রথমটা লিখুন।";
              }

              /* ---------- form ---------- */
              function setError(input, msg) {
                var box = input.closest(".qp-f"),
                  e = box.querySelector(".qp-err");
                if (!msg) {
                  input.removeAttribute("aria-invalid");
                  if (e) e.remove();
                  return;
                }
                input.setAttribute("aria-invalid", "true");
                if (!e) {
                  e = document.createElement("span");
                  e.className = "qp-err";
                  box.appendChild(e);
                }
                e.textContent = msg;
              }
              function value() {
                var v = num(el("qty").value) * num(el("fob").value);
                $("qpValue").textContent = money(isFinite(v) ? v : 0);
              }
              function reset() {
                editId = null;
                KEYS.forEach(function (k) {
                  el(k).value = "";
                  setError(el(k), "");
                });
                el("date").value = today();
                el("ship2").min = "";
                $("qpTitle").textContent = "New projection";
                $("qpSave").textContent = "Save projection";
                value();
              }
              function read() {
                var d = {},
                  bad = [];
                KEYS.forEach(function (k) {
                  setError(el(k), "");
                  d[k] = el(k).value.trim();
                });
                function fail(k, msg) {
                  setError(el(k), msg);
                  bad.push(el(k));
                }
                if (!d.buyer) fail("buyer", "Select a buyer.");
                if (!d.style) fail("style", "Enter the style number.");
                NUMERIC.forEach(function (k) {
                  var v = num(d[k]);
                  if (!isFinite(v) || v < 0)
                    fail(k, "Enter a positive number.");
                  else if (k === "qty" && v % 1)
                    fail(k, "Pieces must be a whole number.");
                  else d[k] = v;
                });
                if (
                  typeof d.cm === "number" &&
                  typeof d.fob === "number" &&
                  d.fob > 0 &&
                  d.cm > d.fob
                )
                  fail("cm", "CM cannot be higher than FOB.");
                if (d.ship1 && d.ship2 && d.ship2 < d.ship1)
                  fail("ship2", "Ship To is before Ship From.");
                var twin =
                  d.style &&
                  rows.some(function (r) {
                    return (
                      r.id !== editId &&
                      r.status !== "Cancelled" &&
                      r.buyer === d.buyer &&
                      r.season.toLowerCase() === d.season.toLowerCase() &&
                      r.style.toLowerCase() === d.style.toLowerCase()
                    );
                  });
                if (twin)
                  fail(
                    "style",
                    "This style is already projected for the buyer and season.",
                  );
                if (bad.length) {
                  bad[0].focus();
                  return null;
                }
                return d;
              }
              function save() {
                var d = read();
                if (!d) return;
                if (editId) {
                  var r = rows.filter(function (x) {
                    return x.id === editId;
                  })[0];
                  KEYS.forEach(function (k) {
                    r[k] = d[k];
                  });
                  toast("Projection updated: " + d.style);
                } else {
                  d.id =
                    rows.reduce(function (m, x) {
                      return Math.max(m, x.id);
                    }, 0) + 1;
                  d.status = "Open";
                  rows.push(d);
                  $("qpSearch").value = "";
                  $("qpStatus").value = "";
                  sort = "id";
                  dir = -1;
                  toast("Projection saved: " + d.style);
                }
                reset();
                render();
              }
              function addBuyer() {
                var name = $("qpBuyerName").value.trim();
                if (!name) {
                  $("qpBuyerName").focus();
                  return;
                }
                var found = [].filter.call(el("buyer").options, function (o) {
                  return o.value.toLowerCase() === name.toLowerCase();
                })[0];
                if (!found) el("buyer").add(new Option(name, name));
                el("buyer").value = found ? found.value : name;
                setError(el("buyer"), "");
                toggleBuyer(false);
              }
              function toggleBuyer(open) {
                $("qpBuyerAdd").hidden = !open;
                $("qpBuyerBtn").setAttribute("aria-expanded", String(open));
                $("qpBuyerName").value = "";
                if (open) $("qpBuyerName").focus();
              }

              $("qpSave").addEventListener("click", save);
              $("qpClear").addEventListener("click", function () {
                reset();
                render();
              });
              $("qpBuyerBtn").addEventListener("click", function () {
                toggleBuyer($("qpBuyerAdd").hidden);
              });
              $("qpBuyerSave").addEventListener("click", addBuyer);
              $("qpBuyerName").addEventListener("keydown", function (e) {
                if (e.key === "Enter") {
                  e.preventDefault();
                  addBuyer();
                }
                if (e.key === "Escape") toggleBuyer(false);
              });
              el("qty").addEventListener("input", value);
              el("fob").addEventListener("input", value);
              el("ship1").addEventListener("change", function () {
                el("ship2").min = this.value;
              });
              $("qpForm").addEventListener("input", function (e) {
                if (e.target.getAttribute("aria-invalid"))
                  setError(e.target, "");
              });

              $("qpSearch").addEventListener("input", render);
              $("qpStatus").addEventListener("change", render);
              $("qpShow").addEventListener("click", render);
              [].forEach.call(
                document.querySelectorAll(".qp-kpi"),
                function (k) {
                  k.addEventListener("click", function () {
                    $("qpStatus").value =
                      $("qpStatus").value === k.dataset.status
                        ? ""
                        : k.dataset.status;
                    render();
                  });
                },
              );
              $("qpHead").addEventListener("click", function (e) {
                var th = e.target.closest("th");
                if (!th || th.dataset.key === "act") return;
                dir = sort === th.dataset.key ? -dir : 1;
                sort = th.dataset.key;
                render();
              });
              $("qpBody").addEventListener("click", function (e) {
                var b = e.target.closest("[data-act]");
                if (!b) return;
                var r = rows.filter(function (x) {
                    return x.id === +b.closest("tr").dataset.id;
                  })[0],
                  act = b.dataset.act;
                if (act === "cancel" && askId !== r.id) {
                  askId = r.id;
                  render();
                  return;
                }
                askId = null;
                if (act === "edit") {
                  reset();
                  editId = r.id;
                  KEYS.forEach(function (k) {
                    el(k).value = r[k];
                  });
                  el("ship2").min = r.ship1;
                  $("qpTitle").textContent = "Edit projection #" + r.id;
                  $("qpSave").textContent = "Update projection";
                  value();
                  $("qpForm").scrollIntoView({
                    block: "start",
                    behavior: "smooth",
                  });
                } else {
                  r.status =
                    act === "confirm"
                      ? "Confirmed"
                      : act === "cancel"
                        ? "Cancelled"
                        : "Open";
                  if (editId === r.id) reset();
                  toast(
                    r.style +
                      " is now " +
                      r.status +
                      (act === "confirm"
                        ? ". Order Entry থেকে Job No দিন।"
                        : "."),
                  );
                }
                render();
              });

              reset();
              render();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
