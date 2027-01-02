@extends('layouts.app')

@section('title', 'merch-m-local-doc · ST G-ERP')
@section('heading', 'merch-m-local-doc — Floors')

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

            /* toolbar */
            #ld .ld-bar {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              align-items: center;
            }
            #ld .ld-filters {
              display: contents;
            }
            #ld .ld-filters select {
              width: auto;
              flex: 0 1 150px;
            }
            #ld .ld-filters input[type="date"] {
              width: auto;
              flex: 0 1 146px;
            }
            #ld .ld-search {
              flex: 1 1 180px;
            }
            #ld .ld-actions {
              display: flex;
              gap: 8px;
              margin-left: auto;
            }
            #ld button.ld-toggle {
              display: none;
            }

            /* tabs */
            #ld .ld-tabs {
              display: flex;
              gap: 2px;
              margin-top: 8px;
              overflow-x: auto;
              border-bottom: 1px solid var(--ln);
              scrollbar-width: none;
            }
            #ld .ld-tabs button {
              flex: none;
              height: 42px;
              padding: 0 12px;
              border: 0;
              border-bottom: 3px solid transparent;
              border-radius: 0;
              background: none;
            }
            #ld .ld-tabs button[aria-pressed="true"] {
              border-bottom-color: var(--btn);
            }
            #ld .ld-tabs small {
              font-size: 12px;
              font-weight: 500;
              color: var(--mut);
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
              max-height: max(380px, calc(100vh - 340px));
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
            #ld button.ld-doc {
              height: auto;
              padding: 0;
              border: 0;
              background: none;
              font-weight: 800;
              color: #14284b;
            }
            #ld button.ld-doc:hover {
              background: none !important;
              color: var(--ac);
              text-decoration: underline;
            }
            #ld th:nth-child(2),
            #ld .ld-reg td:nth-child(2) {
              position: sticky;
              left: 0;
              z-index: 1;
              box-shadow: 1px 0 0 var(--ln);
            }
            #ld th:nth-child(2) {
              z-index: 3;
            }
            #ld .ld-pill {
              display: inline-block;
              padding: 4px 10px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 700;
              white-space: nowrap;
              background: #dcfce7;
              color: #166534;
            }
            #ld .ld-pill.wait {
              background: #fef3c7;
              color: #92400e;
            }
            #ld .ld-pill.draft {
              background: var(--acs);
              color: #3730a3;
            }
            #ld button.ld-send {
              height: 26px;
              margin-left: 6px;
              padding: 0 9px;
              font-size: 11.5px;
            }
            #ld .ld-empty {
              text-align: center;
              padding: 44px 16px;
              color: var(--mut);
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

            /* entry form */
            #ld .ld-acts {
              display: flex;
              flex-wrap: wrap;
              justify-content: flex-end;
              align-items: center;
              gap: 8px;
              margin-bottom: 12px;
            }
            #ld .ld-acts h2 {
              margin: 0 auto 0 0;
              font-size: 17px;
              font-weight: 800;
              color: var(--ink);
            }
            #ld .ld-err {
              margin: 0 0 12px;
              padding: 11px 14px;
              border: 1px solid #fecdd3;
              border-radius: 12px;
              background: #fff1f2;
              color: #be123c;
              font-weight: 600;
            }
            #ld .ld-err:empty {
              display: none;
            }
            #ld .ld-grid {
              display: grid;
              grid-template-columns: repeat(5, minmax(0, 1fr));
              gap: 12px 14px;
            }
            #ld label {
              display: block;
              margin: 0;
              font-size: 12px;
              font-weight: 600;
              color: #56627a;
            }
            #ld label > :is(input, select, textarea, .ld-step) {
              margin-top: 5px;
            }
            #ld label em {
              color: #dc2626;
              font-style: normal;
            }
            #ld .ld-wide {
              grid-column: span 2;
            }
            #ld .ld-step {
              display: flex;
              gap: 5px;
            }
            #ld .ld-step button {
              flex: none;
              width: 30px;
              padding: 0;
              font-size: 16px;
            }
            #ld .ld-head {
              display: flex;
              flex-wrap: wrap;
              gap: 12px;
              align-items: center;
              margin-bottom: 10px;
            }
            #ld .ld-head h3 {
              margin: 0;
              font-size: 14px;
              font-weight: 700;
              color: var(--ink);
            }
            #ld .ld-head button {
              height: 32px;
              padding: 0 12px;
              font-size: 12px;
            }
            #ld .ld-lines {
              overflow-x: auto;
            }
            #ld .ld-lines th {
              position: static;
              border-top: 1px solid var(--ln);
            }
            #ld .ld-lines th:nth-child(2) {
              box-shadow: none;
            }
            #ld .ld-lines th.n {
              text-align: right;
            }
            #ld .ld-lines td {
              padding: 8px 5px;
            }
            #ld .ld-lines input,
            #ld .ld-lines select {
              min-width: 80px;
            }
            #ld .ld-lines input[type="date"] {
              min-width: 136px;
            }
            #ld .ld-lines td.ld-sl {
              width: 36px;
              padding-left: 10px;
              color: var(--ac);
              font-weight: 700;
            }
            #ld button.ld-x {
              width: 32px;
              height: 32px;
              padding: 0;
              background: var(--btn);
              border-color: var(--btn);
              color: #fff;
              font-size: 16px;
            }
            #ld button.ld-x:hover {
              background: #be123c !important;
              border-color: #be123c !important;
            }
            #ld .ld-totals {
              display: flex;
              flex-wrap: wrap;
              gap: 12px 40px;
            }
            #ld .ld-totals span {
              display: block;
              font-size: 12px;
              color: var(--mut);
            }
            #ld .ld-totals b {
              display: block;
              margin-top: 3px;
              font-size: 19px;
              font-variant-numeric: tabular-nums;
            }
            #ld .ld-totals b.neg {
              color: #be123c;
            }
            #ldToast {
              position: fixed;
              right: 16px;
              bottom: 56px;
              z-index: 9999;
              max-width: calc(100vw - 32px);
              padding: 12px 18px;
              border-radius: 12px;
              background: #111827;
              color: #fff;
              font-size: 13px;
              font-weight: 600;
              box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            }
            #ldToast:empty {
              display: none;
            }

            /* tablet and phone: rows become cards */
            @container ld (max-width:1150px) {
              #ld .ld-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
              }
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
                width: auto;
                max-width: none;
                padding: 5px 0 !important;
                border: 0;
                background: none !important;
                text-align: left !important;
                white-space: normal;
                overflow-wrap: anywhere;
                position: static !important;
                box-shadow: none !important;
              }
              #ld tbody td::before {
                content: attr(data-l);
                display: block;
                font-size: 11px;
                font-weight: 600;
                color: var(--mut);
              }
              #ld .ld-reg td[data-l="Doc No"] {
                order: -2;
                font-size: 15px;
              }
              #ld .ld-reg td[data-l="Status"] {
                order: -1;
                grid-column: 1/-1;
                border-bottom: 1px solid var(--ln);
                padding-bottom: 10px !important;
              }
              #ld .ld-reg td::before {
                margin-bottom: 1px;
              }
              #ld .ld-reg td[data-l="Doc No"]::before,
              #ld .ld-reg td[data-l="Status"]::before {
                display: none;
              }
              #ld .ld-reg td[data-l="Doc No"] {
                grid-column: 1/-1;
              }
              #ld .ld-reg tr:not(.open) td.ld-more {
                display: none;
              }
              #ld .ld-reg td.ld-exp {
                display: block;
                grid-column: 1/-1;
                order: 9;
              }
              #ld .ld-reg td.ld-exp button {
                width: 100%;
                height: 34px;
              }
              #ld tbody td.ld-empty {
                grid-column: 1/-1;
                text-align: center;
              }
              #ld .ld-reg tr.ld-none {
                grid-column: 1/-1;
                display: block;
              }
              #ld .ld-lines {
                overflow: visible;
              }
              #ld .ld-lines tbody {
                grid-template-columns: 1fr;
              }
              #ld .ld-lines td.ld-full {
                grid-column: 1/-1;
              }
              #ld .ld-lines td.ld-sl {
                padding-left: 0 !important;
              }
              #ld .ld-lines td.n {
                text-align: left;
              }
              #ld .ld-lines input,
              #ld .ld-lines select {
                min-width: 0;
              }
              #ld button.ld-x {
                width: 100%;
              }
            }
            @media (min-width: 0) {
              #ld .ld-exp {
                display: none;
              }
            }
            @container ld (max-width:900px) {
              #ld .ld-reg td.ld-exp {
                display: block;
              }
            }
            @container ld (max-width:760px) {
              #ld .ld-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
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
              #ld .ld-filters :is(select, input[type="date"]) {
                width: 100%;
              }
              #ld .ld-actions {
                order: 6;
                flex: 1 1 100%;
              }
              #ld .ld-actions button {
                flex: 1;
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
              #ld .ld-grid {
                grid-template-columns: minmax(0, 1fr);
              }
              #ld .ld-wide {
                grid-column: auto;
              }
              #ld input,
              #ld select,
              #ld textarea {
                font-size: 16px;
              }
              #ld .ld-acts h2 {
                flex-basis: 100%;
              }
              #ld .ld-acts button {
                flex: 1;
              }
              #ld .ld-totals {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              #ld .ld-pager .ld-nav {
                flex: 1 1 100%;
              }
              #ld .ld-pager .ld-nav button {
                flex: 1;
              }
            }
            @media (prefers-reduced-motion: reduce) {
              #ld * {
                transition: none;
              }
            }
            @media print {
              #ld .ld-bar,
              #ld .ld-top,
              #ld .ld-pager,
              #ld .ld-acts,
              #ld .ld-send {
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
              #ld th:nth-child(2),
              #ld td {
                position: static !important;
              }
            }
          </style>

          <div id="ld">
            <section id="vList" class="ld-card">
              <div class="ld-bar">
                <div class="ld-filters" id="filters">
                  <select id="fU" aria-label="Unit">
                    <option value="">All units</option>
                    <option>FKCL</option>
                    <option>VAL</option>
                  </select>
                  <select id="fS" aria-label="Supplier"></select>
                  <select id="fM" aria-label="Merchandiser"></select>
                  <select id="fK" aria-label="Date type">
                    <option value="15">Doc Rcv Date</option>
                    <option value="5">BBLC Date</option>
                  </select>
                  <input
                    type="date"
                    id="fF"
                    aria-label="Date from"
                    data-dn-ready="1"
                    data-today-btn="1"
                  />
                  <input
                    type="date"
                    id="fT"
                    aria-label="Date to"
                    data-dn-ready="1"
                    data-today-btn="1"
                  />
                </div>
                <input
                  type="search"
                  id="fQ"
                  class="ld-search"
                  placeholder="Search"
                  aria-label="Search"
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
                <div class="ld-actions">
                  <button type="button" class="ld-pri" id="bCsv">Excel</button>
                  <button type="button" class="ld-pri" id="bNew">
                    + New Local Document
                  </button>
                </div>
              </div>
              <div class="ld-tabs" id="tabs"></div>
              <div class="ld-top" id="topScroll"><div></div></div>
              <div class="ld-scroll" id="wrap">
                <table class="ld-reg">
                  <thead>
                    <tr id="hd"></tr>
                  </thead>
                  <tbody id="rows"></tbody>
                </table>
              </div>
              <div class="ld-pager">
                <span id="count" role="status"></span>
                <select id="fSize" aria-label="Rows per page">
                  <option value="18">18 per page</option>
                  <option value="50">50 per page</option>
                  <option value="100">100 per page</option>
                </select>
                <div class="ld-nav">
                  <button type="button" id="bPrev">Previous</button
                  ><button type="button" class="ld-pri" id="bNext">Next</button>
                </div>
              </div>
            </section>

            <section id="vForm" hidden>
              <div class="ld-acts">
                <h2 id="fTitle"></h2>
                <button type="button" class="ld-pri" id="bBack">Register</button
                ><button type="button" class="ld-pri" id="bSave">Save</button>
              </div>
              <div class="ld-err" id="err" role="alert"></div>
              <div class="ld-card"><div class="ld-grid" id="frm"></div></div>
              <div class="ld-card">
                <div class="ld-head">
                  <h3>Documents received</h3>
                  <button type="button" class="ld-pri" id="bAdd">
                    + Add line
                  </button>
                </div>
                <div class="ld-lines">
                  <table>
                    <thead>
                      <tr>
                        <th>SL</th>
                        <th>Document *</th>
                        <th>No</th>
                        <th>Date</th>
                        <th class="n">Original</th>
                        <th class="n">Copy</th>
                        <th>Remarks</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="lb"></tbody>
                  </table>
                </div>
              </div>
              <div class="ld-card ld-totals" id="tot"></div>
              <datalist id="bl"></datalist><datalist id="byl"></datalist>
            </section>
            <div id="ldToast" role="status"></div>
          </div>

          <script src="../../assets/js/datepicker.js"></script>
          <script>
            (function () {
              "use strict";
              var $ = function (i) {
                return document.getElementById(i);
              };

              /* ---------- static data ---------- */
              /* unit|doc|buyer|merchandiser|bblc|bblc date|bblc value|item (F/A)|invoice no|invoice value|mrr|audited|acceptance|supplier|status|rcv date|party accept */
              var RAW = [
                "VAL|04|PIAZZA ITALIA S.P.A|Emran Kibria|405396|11-25|4292.2|A|OBD/FKCL-10|4292.2||||ONATEX BD.|c|12-10|",
                "VAL|03|UCM SPORTSWEAR SRL|Md Monirul Islam|404915|11-04|5503.4|A|897/2026|926.94|893.2|||BROTHERS WASHING PLANT|s|12-10|",
                "FKCL|10|PETROL INDUSTRIES B.V.|Md Monirul Islam|404803|10-28|10486.9|A|1588/2026|8339.9|8339.9|||ECOTRIMS BANGLADESH LTD|r|12-10|",
                "FKCL|11|PETROL INDUSTRIES B.V.|Md Monirul Islam|405133|11-15|6721.58|A|104/2026|6707.85||||TRIMS COLLECTION|c|12-10|",
                "VAL|05|EUROFILE CONFECCION|Shahriar Hasan Shoeb|404365|10-04|2731.45|A|2612101101|2731.45||||ETAFILE ACCESSORIES LIMITED|c|12-10|",
                "FKCL|14|PEPCO (POLAND)|Aftab Khan|403855|09-08|9943.51|A|26102574|3203.47|3223.18|||MONTRIMS LTD|s|12-10|",
                "FKCL|13|PEPCO (POLAND)|Aftab Khan|403855|09-08|9943.51|A|26102738|2618.9|2619.19|||MONTRIMS LTD|s|12-10|",
                "VAL|06|UCM SPORTSWEAR SRL|Md Monirul Islam|405268|11-19|1694.62|A|BTL-2273/2026|1694.62|1711.2|||BABYLON TRIMS LTD|s|12-10|",
                "FKCL|12|MAX FASHION|Samia Alam Chowdhury|404873|11-02|3198.04|A|MLPFKC-12|1774.67|1774.68|1774.67|1774.67|MAXIM LABEL AND PACKAGING|m|12-10|12-13",
                "FKCL|09|DIAL TRANSPORT|Shahriar Hasan Shoeb|402575|08-20|10192.32|F|IN/ATPML/30/2026|6531.84||||ABED TEXTILE PROCESSING MILLS|c|12-07|",
                "FKCL|06|PEPCO (POLAND)|Emran Kibria|404210|09-24|57960|A|345/2025|24910|24888|||SOURCING FAIR|s|12-06|",
                "FKCL|07|PIAZZA (TAG)|Md Monirul Islam|404945|11-05|22420.7|A|010/02-03/26|22420.7|21366.8|||SME INTERNATIONAL LIMITED|s|12-06|",
                "FKCL|08|ARCADIA FASHION S.P.A|Masud Rana Munna|405424|11-26|11448.25|A|CI089|11438.87|11536.1|11438.87|11438.87|SEVEN SKY ACCESSORIS LTD.|m|12-06|12-08",
                "VAL|02|PIAZZA ITALIA S.P.A|Emran Kibria|405173|11-16|3170.42|A|FIZ-265268|3170.42||||FAIZA BUTTON AND ZIPPER LTD.|c|12-06|",
                "FKCL|05|PULL&BEAR (SUB)|ZUNAED AKAND|405327|11-23|4049.3|A|1279|2549.3|2587.26|||ALEYA EMBROIDERY|s|12-06|",
                "FKCL|03|FASHION LINQ,REEBOK|Md. Osman Gani|405421|11-26|1073.88|A|2026-07|1073.88|1067.97|1073.88|1073.88|R.B. PACKAGING & PRINTERS LTD.|m|12-02|12-06",
                "FKCL|04|DELTEX|MD WAHID KADER|403951|09-13|7571.88|A|0913-26|7571.88|7571.88|7571.88|7571.88|KHAN ACCESSORIES & PACKAGING|m|12-02|12-13",
                "VAL|01|PIAZZA ITALIA S.P.A|Emran Kibria|405395|11-25|3978.72|A|0046|3978.72|3978.72|||AFFAN INTERLININGS LTD|s|12-02|",
                "FKCL|02|EUROFILE CONFECCION|Samia Alam Chowdhury|405121|11-15|3586.65|A|15921|3586.65|3577.11|3586.65|3586.65|UNITEX LABELS LTD.|m|12-02|12-13",
                "FKCL|01|FASHION LINQ|Md. Osman Gani|405066|11-11|27233.3|A|MSIL/FKC/028/2026|27233.3|27228.56|27233.3|27233.3|MIAH & SON’S INDUSTRIES LTD.|m|12-01|12-06",
              ];
              var STATUS = {
                c: "Document Approved By Commercial",
                s: "Verify By Store",
                r: "Document Approved By Merchant",
                m: "Document Approved By Managment",
              };
              /* column index: 0 unit ... 13 supplier, 14 status, 15 rcv, 16 party, 17 bank, 18 maturity, 19 payment */
              var H = [
                "Unit",
                "Doc No",
                "Buyer",
                "Merchandiser",
                "BBLC No",
                "BBLC Date",
                "BBLC Value",
                "Item",
                "Invoice No",
                "Invoice Value",
                "MRR Value",
                "Audited Value",
                "Acceptance Value",
                "Supplier",
                "Status",
                "Doc Rcv Date",
                "Party Accept.",
                "Bank Accept.",
                "Maturity",
                "Payment",
              ];
              var ORDER = [
                0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 15, 16, 17, 18,
                19, 14,
              ];
              var MONEY = { 6: 1, 9: 1, 10: 1, 11: 1, 12: 1 },
                CLIP = { 2: 1, 13: 1 },
                MORE = {
                  3: 1,
                  4: 1,
                  5: 1,
                  7: 1,
                  10: 1,
                  11: 1,
                  12: 1,
                  15: 1,
                  16: 1,
                  17: 1,
                  18: 1,
                  19: 1,
                };
              function num(v) {
                return v === "" ? "" : +v;
              }
              var D = RAW.map(function (s) {
                var a = s.split("|");
                return [
                  a[0],
                  a[0] + "2612000" + a[1],
                  a[2],
                  a[3],
                  (a[4] === "402575" ? "1082260" : "2969260") + a[4],
                  "2026-" + a[5],
                  +a[6],
                  a[7] === "F" ? "FABRIC" : "ACCESSORIES",
                  a[8],
                  +a[9],
                  num(a[10]),
                  num(a[11]),
                  num(a[12]),
                  a[13],
                  STATUS[a[14]],
                  "2026-" + a[15],
                  a[16] ? "2026-" + a[16] : "",
                  "",
                  "",
                  "",
                ];
              });
              /* BBLC master, built once from the register plus one unused LC for trying a new entry */
              var LC = {};
              D.forEach(function (r, i) {
                if (!LC[r[4]])
                  LC[r[4]] = {
                    no: r[4],
                    co: r[0],
                    sup: r[13],
                    date: r[5],
                    val: r[6],
                    file: "LCF-" + (1001 + i),
                  };
              });
              LC["2969260405500"] = {
                no: "2969260405500",
                co: "FKCL",
                sup: "TRIM CARTA",
                date: "2026-12-10",
                val: 8500,
                file: "LCF-1066",
              };

              var FLOW = [
                "Draft",
                "Store",
                "Merchant",
                "Audit",
                "Management",
                "Accounts",
                "Done",
              ];
              var TABS = ["All"].concat(FLOW, ["Old system, open", "Not paid"]);
              var S = { tab: "All", page: 0, size: 18, sort: null, dir: 1 },
                list = [],
                edit = null,
                L = [],
                dirty = false,
                timer;

              /* ---------- helpers ---------- */
              function esc(v) {
                return String(v).replace(/[&<>"']/g, function (c) {
                  return "&#" + c.charCodeAt(0) + ";";
                });
              }
              function money(v) {
                return v.toLocaleString("en-US", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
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
              function opts(a, v) {
                return a
                  .map(function (o) {
                    return (
                      "<option" +
                      (o === v ? " selected" : "") +
                      ">" +
                      esc(o) +
                      "</option>"
                    );
                  })
                  .join("");
              }
              function today() {
                var d = new Date();
                d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                return d.toISOString().slice(0, 10);
              }
              function toast(m) {
                clearTimeout(timer);
                $("ldToast").textContent = m;
                timer = setTimeout(function () {
                  $("ldToast").textContent = "";
                }, 2800);
              }
              function byNo(n) {
                return D.filter(function (r) {
                  return r[1] === n;
                })[0];
              }

              /* ---------- register ---------- */
              function inTab(r, t) {
                var s = r[14];
                if (t === "All") return true;
                if (t === "Not paid") return !r[19];
                if (t === "Done") return s === "Done" || /Managment/.test(s);
                if (t === "Old system, open")
                  return /Verify By Store|Commercial|Approved By Merchant/.test(
                    s,
                  );
                return s === t;
              }
              function filtered() {
                var u = $("fU").value,
                  s = $("fS").value,
                  m = $("fM").value,
                  k = +$("fK").value,
                  a = $("fF").value,
                  z = $("fT").value,
                  q = $("fQ").value.trim().toLowerCase();
                $("bClear").hidden = !(u || s || m || a || z || q);
                var n = [s, m, u, a, z].filter(Boolean).length;
                $("bFilter").textContent =
                  "Filters" + (n ? " (" + n + ")" : "");
                return D.filter(function (r) {
                  var d = r[k];
                  return (
                    (!u || r[0] === u) &&
                    (!s || r[13] === s) &&
                    (!m || r[3] === m) &&
                    (!a || d >= a) &&
                    (!z || d <= z) &&
                    (!q || r.join(" ").toLowerCase().indexOf(q) > -1)
                  );
                });
              }
              function cellHtml(r, i) {
                var v = r[i];
                if (i === 1)
                  return (
                    '<button type="button" class="ld-doc" data-e="' +
                    esc(v) +
                    '">' +
                    esc(v) +
                    "</button>"
                  );
                if (i === 14) {
                  var k = FLOW.indexOf(v),
                    next = k > -1 && k < FLOW.length - 1 ? FLOW[k + 1] : "";
                  var cls =
                    v === "Draft"
                      ? " draft"
                      : v === "Done" || /Approved/.test(v)
                        ? ""
                        : " wait";
                  return (
                    '<span class="ld-pill' +
                    cls +
                    '">' +
                    esc(v) +
                    "</span>" +
                    (next
                      ? '<button type="button" class="ld-send" data-n="' +
                        esc(r[1]) +
                        '">Send to ' +
                        next +
                        "</button>"
                      : "")
                  );
                }
                if (v === "") return '<span class="ld-nil">—</span>';
                return MONEY[i] ? money(v) : esc(v);
              }
              function draw() {
                var base = filtered();
                list = base.filter(function (r) {
                  return inTab(r, S.tab);
                });
                if (S.sort !== null)
                  list.sort(function (a, b) {
                    var x = a[S.sort],
                      y = b[S.sort];
                    if (x === "" || y === "")
                      return x === y ? 0 : x === "" ? 1 : -1;
                    return (
                      (MONEY[S.sort]
                        ? x - y
                        : String(x).localeCompare(String(y), undefined, {
                            numeric: true,
                          })) * S.dir
                    );
                  });
                var pages = Math.max(1, Math.ceil(list.length / S.size));
                S.page = Math.min(S.page, pages - 1);
                $("tabs").innerHTML = TABS.map(function (t) {
                  return (
                    '<button type="button" data-t="' +
                    t +
                    '" aria-pressed="' +
                    (t === S.tab) +
                    '">' +
                    t +
                    " <small>" +
                    base
                      .filter(function (r) {
                        return inTab(r, t);
                      })
                      .length.toLocaleString("en-US") +
                    "</small></button>"
                  );
                }).join("");
                $("hd").innerHTML = ORDER.map(function (i) {
                  return (
                    '<th tabindex="0" data-c="' +
                    i +
                    '"' +
                    (MONEY[i] ? ' class="n ld-money"' : "") +
                    (S.sort === i
                      ? ' aria-sort="' +
                        (S.dir > 0 ? "ascending" : "descending") +
                        '"'
                      : "") +
                    ">" +
                    H[i] +
                    "</th>"
                  );
                }).join("");
                $("rows").innerHTML =
                  list
                    .slice(S.page * S.size, (S.page + 1) * S.size)
                    .map(function (r) {
                      return (
                        "<tr>" +
                        ORDER.map(function (i) {
                          var c = [
                            MONEY[i] ? "n" : "",
                            CLIP[i] ? "ld-clip" : "",
                            MORE[i] ? "ld-more" : "",
                          ]
                            .join(" ")
                            .trim();
                          return (
                            '<td data-l="' +
                            H[i] +
                            '"' +
                            (c ? ' class="' + c + '"' : "") +
                            (CLIP[i] ? ' title="' + esc(r[i]) + '"' : "") +
                            ">" +
                            cellHtml(r, i) +
                            "</td>"
                          );
                        }).join("") +
                        '<td class="ld-exp"><button type="button" data-x aria-expanded="false">Show details</button></td></tr>'
                      );
                    })
                    .join("") ||
                  '<tr class="ld-none"><td class="ld-empty" colspan="20">No document matches these filters.<br><button type="button" data-clear>Clear filters</button></td></tr>';
                $("count").textContent =
                  list.length.toLocaleString("en-US") +
                  " rows · page " +
                  (S.page + 1) +
                  " of " +
                  pages;
                $("bPrev").disabled = !S.page;
                $("bNext").disabled = S.page >= pages - 1;
                fit();
              }
              function clearFilters() {
                ["fU", "fS", "fM", "fF", "fT", "fQ"].forEach(function (i) {
                  $(i).value = "";
                });
                S.tab = "All";
                S.page = 0;
                draw();
              }

              /* top scrollbar kept in step with the table */
              var wrap = $("wrap"),
                top_ = $("topScroll");
              function fit() {
                top_.firstElementChild.style.width = wrap.scrollWidth + "px";
                top_.style.visibility =
                  wrap.scrollWidth > wrap.clientWidth + 1 ? "" : "hidden";
              }
              top_.addEventListener("scroll", function () {
                wrap.scrollLeft = top_.scrollLeft;
              });
              wrap.addEventListener("scroll", function () {
                top_.scrollLeft = wrap.scrollLeft;
              });
              if (window.ResizeObserver) new ResizeObserver(fit).observe(wrap);

              /* ---------- entry form ---------- */
              /* key, label, type or options */
              var F = [
                ["lc", "BBLC No *", "list:bl"],
                ["co", "Company *", ["", "FKCL", "VAL"]],
                ["sup", "Supplier", "off"],
                ["ld", "BBLC Date", "offdate"],
                ["lv", "BBLC Value", "off"],
                ["file", "LC File No", "off"],
                ["item", "Item", ["", "ACCESSORIES", "FABRIC"]],
                ["buyer", "Buyer", "list:byl"],
                ["mc", "Merchandiser", [""].concat(uniq(3))],
                ["rcv", "Doc Rcv Date *", "date"],
                ["inv", "Invoice No *", "text"],
                ["iv", "Invoice Value *", "number"],
                ["av", "Acceptance Value", "number"],
                ["tol", "Tolerance %", "number"],
                ["pa", "Party Accept. Date", "date"],
                ["ba", "Bank Accept. Date", "date"],
                ["mat", "Maturity Date", "date"],
                ["pay", "Payment Date", "date"],
                ["bt", "BTMEA No", "text"],
                ["btd", "BTMEA Date", "date"],
                ["qty", "Qty", "number"],
                ["unit", "Unit", ["", "PCS", "KG", "YDS", "SET"]],
                ["nw", "Net Weight", "number"],
                ["gw", "Gross Weight", "number"],
                ["note", "Comment", "area"],
              ];
              function arrow(dir, off) {
                return (
                  '<button type="button" data-s="' +
                  dir +
                  '"' +
                  (off ? " disabled" : "") +
                  ' aria-label="' +
                  (dir < 0 ? "Previous" : "Next") +
                  ' day">' +
                  (dir < 0 ? "‹" : "›") +
                  "</button>"
                );
              }
              function stepper(attr, off) {
                return (
                  '<span class="ld-step">' +
                  arrow(-1, off) +
                  '<input type="date" data-dn-ready="1" data-today-btn="1" ' +
                  attr +
                  (off ? " disabled" : "") +
                  ">" +
                  arrow(1, off) +
                  "</span>"
                );
              }
              $("frm").innerHTML = F.map(function (f) {
                var t = f[2],
                  id = 'id="h_' + f[0] + '"',
                  c;
                if (typeof t !== "string")
                  c = "<select " + id + ">" + opts(t) + "</select>";
                else if (t === "area") c = "<textarea " + id + "></textarea>";
                else if (t === "date" || t === "offdate")
                  c = stepper(id, t === "offdate");
                else if (t === "off") c = "<input " + id + " disabled>";
                else if (t.indexOf("list:") === 0)
                  c =
                    "<input " +
                    id +
                    ' list="' +
                    t.slice(5) +
                    '" placeholder="Type to search" autocomplete="off">';
                else
                  c =
                    "<input " +
                    id +
                    ' type="' +
                    t +
                    '"' +
                    (t === "number"
                      ? ' min="0" step="any" inputmode="decimal"'
                      : "") +
                    ">";
                return (
                  "<label" +
                  (t === "area" ? ' class="ld-wide"' : "") +
                  ">" +
                  f[1].replace("*", "<em>*</em>") +
                  c +
                  "</label>"
                );
              }).join("");

              function newLine() {
                return {
                  doc: "",
                  no: "",
                  date: "",
                  org: "",
                  copy: "",
                  rem: "",
                };
              }
              function inp(i, k, label, type) {
                return (
                  '<input type="' +
                  type +
                  '"' +
                  (type === "number" ? ' min="0" inputmode="numeric"' : "") +
                  ' data-i="' +
                  i +
                  '" data-k="' +
                  k +
                  '" aria-label="' +
                  label +
                  '" value="' +
                  esc(L[i][k]) +
                  '">'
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
              function lines() {
                $("lb").innerHTML =
                  L.map(function (x, i) {
                    return (
                      "<tr>" +
                      td("SL", i + 1, "ld-sl ld-full") +
                      td(
                        "Document *",
                        '<select data-i="' +
                          i +
                          '" data-k="doc" aria-label="Document">' +
                          opts(
                            [
                              "",
                              "Commercial Invoice",
                              "Packing List",
                              "Delivery Challan",
                              "Bill of Exchange",
                              "Certificate of Origin",
                            ],
                            x.doc,
                          ) +
                          "</select>",
                        "ld-full",
                      ) +
                      td("No", inp(i, "no", "No", "text"), "ld-full") +
                      td(
                        "Date",
                        '<span class="ld-step">' +
                          arrow(-1) +
                          '<input type="date" data-dn-ready="1" data-today-btn="1" data-i="' +
                          i +
                          '" data-k="date" aria-label="Date" value="' +
                          esc(x.date) +
                          '">' +
                          arrow(1) +
                          "</span>",
                        "ld-full",
                      ) +
                      td("Original", inp(i, "org", "Original", "number"), "n") +
                      td("Copy", inp(i, "copy", "Copy", "number"), "n") +
                      td(
                        "Remarks",
                        inp(i, "rem", "Remarks", "text"),
                        "ld-full",
                      ) +
                      td(
                        "",
                        '<button type="button" class="ld-x" data-rm="' +
                          i +
                          '" aria-label="Remove line">×</button>',
                        "ld-full",
                      ) +
                      "</tr>"
                    );
                  }).join("") ||
                  '<tr><td class="ld-empty ld-full" colspan="8">No document line. Use “+ Add line”.</td></tr>';
              }
              function lc() {
                return LC[$("h_lc").value.trim()];
              }
              function others(x) {
                return D.filter(function (r) {
                  return r !== edit && r[4] === x.no;
                });
              }
              function sum(a, i) {
                return a.reduce(function (t, r) {
                  return t + (+r[i] || 0);
                }, 0);
              }
              function summary() {
                var x = lc(),
                  a = x ? others(x) : [],
                  earlier = sum(a, 9),
                  bal = x ? x.val - earlier - (+$("h_iv").value || 0) : 0,
                  mrr = sum(a, 10) + (edit ? +edit[10] || 0 : 0);
                $("tot").innerHTML = [
                  ["Earlier documents", earlier],
                  ["LC balance", bal],
                  ["Store received value", mrr],
                ]
                  .map(function (p) {
                    return (
                      "<div><span>" +
                      p[0] +
                      "</span><b" +
                      (x && p[1] < -0.001 ? ' class="neg"' : "") +
                      ">" +
                      (x ? money(Math.abs(p[1]) < 0.001 ? 0 : p[1]) : "—") +
                      "</b></div>"
                    );
                  })
                  .join("");
              }
              function pick() {
                var x = lc();
                $("h_sup").value = x ? x.sup : "";
                $("h_ld").value = x ? x.date : "";
                $("h_lv").value = x ? money(x.val) : "";
                $("h_file").value = x ? x.file : "";
                if (x) $("h_co").value = x.co;
              }
              function formOf(r) {
                if (r.form) return r.form;
                return {
                  h: {
                    lc: r[4],
                    co: r[0],
                    item: r[7],
                    buyer: r[2],
                    mc: r[3],
                    rcv: r[15],
                    inv: r[8],
                    iv: r[9],
                    av: r[12],
                    pa: r[16],
                    ba: r[17],
                    mat: r[18],
                    pay: r[19],
                  },
                  l: [
                    {
                      doc: "Commercial Invoice",
                      no: r[8],
                      date: r[15],
                      org: "1",
                      copy: "2",
                      rem: "",
                    },
                  ],
                };
              }
              function show(form) {
                $("vList").hidden = form;
                $("vForm").hidden = !form;
                if (!form) draw();
                var m = $("ld").getBoundingClientRect();
                if (m.top < 0) $("ld").scrollIntoView();
              }
              function open(r) {
                edit = r;
                dirty = false;
                $("err").textContent = "";
                $("fTitle").textContent = r ? r[1] : "New local document";
                $("bl").innerHTML = Object.keys(LC)
                  .map(function (k) {
                    return (
                      '<option value="' +
                      k +
                      '">' +
                      esc(LC[k].sup) +
                      "</option>"
                    );
                  })
                  .join("");
                $("byl").innerHTML = opts(uniq(2));
                var data = r ? formOf(r) : null;
                F.forEach(function (f) {
                  var el = $("h_" + f[0]);
                  el.classList.remove("ld-bad");
                  el.value =
                    data && data.h[f[0]] !== undefined ? data.h[f[0]] : "";
                });
                if (!r) $("h_rcv").value = today();
                L = data
                  ? data.l.map(function (x) {
                      return Object.assign({}, x);
                    })
                  : [newLine()];
                pick();
                lines();
                summary();
                show(true);
              }
              function fail(msg, keys) {
                $("err").textContent = msg;
                keys.forEach(function (k) {
                  $("h_" + k).classList.add("ld-bad");
                });
                $("err").scrollIntoView({ block: "center" });
                if (keys[0]) $("h_" + keys[0]).focus({ preventScroll: true });
              }
              function save() {
                var h = {};
                F.forEach(function (f) {
                  h[f[0]] = $("h_" + f[0]).value.trim();
                  $("h_" + f[0]).classList.remove("ld-bad");
                });
                var miss = F.filter(function (f) {
                  return f[1].indexOf("*") > -1 && !h[f[0]];
                });
                if (miss.length)
                  return fail(
                    "Fill in: " +
                      miss
                        .map(function (f) {
                          return f[1].replace(" *", "");
                        })
                        .join(", ") +
                      ".",
                    miss.map(function (f) {
                      return f[0];
                    }),
                  );
                var x = lc();
                if (!x) return fail("Choose a BBLC No from the list.", ["lc"]);
                if (!(+h.iv > 0))
                  return fail("Invoice value must be above 0.", ["iv"]);
                if (
                  sum(others(x), 9) + +h.iv >
                  x.val * (1 + (+h.tol || 0) / 100) + 0.001
                )
                  return fail(
                    "Invoice value is more than the LC balance, including tolerance.",
                    ["iv"],
                  );
                if (
                  D.some(function (r) {
                    return (
                      r !== edit &&
                      r[13] === x.sup &&
                      r[8].toLowerCase() === h.inv.toLowerCase()
                    );
                  })
                )
                  return fail(
                    "This supplier already has that invoice number.",
                    ["inv"],
                  );
                var l = L.filter(function (y) {
                  return y.doc || y.no || y.date || y.org || y.copy || y.rem;
                });
                if (
                  l.some(function (y) {
                    return !y.doc;
                  })
                )
                  return fail(
                    "Choose the document on every line, or remove the line.",
                    [],
                  );
                var seq =
                    D.filter(function (r) {
                      return r[0] === h.co;
                    }).length + 1,
                  no;
                if (edit) no = edit[1];
                else
                  do {
                    no = h.co + "261200" + ("00" + seq++).slice(-3);
                  } while (byNo(no));
                var row = [
                  h.co,
                  no,
                  h.buyer,
                  h.mc,
                  x.no,
                  x.date,
                  x.val,
                  h.item,
                  h.inv,
                  +h.iv,
                  edit ? edit[10] : "",
                  edit ? edit[11] : "",
                  num(h.av),
                  x.sup,
                  edit ? edit[14] : "Draft",
                  h.rcv,
                  h.pa,
                  h.ba,
                  h.mat,
                  h.pay,
                ];
                row.form = { h: h, l: l };
                if (edit) D[D.indexOf(edit)] = row;
                else D.unshift(row);
                var msg = edit ? no + " updated" : no + " saved as draft";
                dirty = false;
                fillLists();
                S.tab = "All";
                S.page = 0;
                show(false);
                toast(msg);
              }
              function back() {
                if (
                  dirty &&
                  !window.confirm("Leave without saving your changes?")
                )
                  return;
                show(false);
              }

              /* ---------- export ---------- */
              function csv() {
                var rows = [
                  ORDER.map(function (i) {
                    return H[i];
                  }),
                ].concat(
                  list.map(function (r) {
                    return ORDER.map(function (i) {
                      return r[i];
                    });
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
                a.download = "Local-Document-Register.csv";
                a.click();
                setTimeout(function () {
                  URL.revokeObjectURL(a.href);
                }, 1000);
              }

              /* ---------- events ---------- */
              function fillLists() {
                [
                  ["fS", "All Supplier", 13],
                  ["fM", "All Merchandiser", 3],
                ].forEach(function (c) {
                  var el = $(c[0]),
                    v = el.value;
                  el.innerHTML =
                    '<option value="">' +
                    c[1] +
                    "</option>" +
                    opts(uniq(c[2]), v);
                });
              }
              $("ld").addEventListener("click", function (e) {
                var th = e.target.closest("th[data-c]");
                if (th) {
                  var c = +th.dataset.c;
                  S.dir = S.sort === c ? -S.dir : 1;
                  S.sort = c;
                  S.page = 0;
                  var x = wrap.scrollLeft;
                  draw();
                  wrap.scrollLeft = x;
                  return;
                }
                var t = e.target.closest("button");
                if (!t) return;
                var d = t.dataset;
                if (d.t) {
                  S.tab = d.t;
                  S.page = 0;
                  draw();
                }
                if (d.e) open(byNo(d.e));
                if (d.n) {
                  var r = byNo(d.n);
                  r[14] = FLOW[FLOW.indexOf(r[14]) + 1];
                  draw();
                  toast(r[1] + " sent to " + r[14]);
                }
                if ("x" in d) {
                  var o = t.closest("tr").classList.toggle("open");
                  t.setAttribute("aria-expanded", o);
                  t.textContent = o ? "Hide details" : "Show details";
                }
                if ("clear" in d) clearFilters();
                if (d.rm) {
                  L.splice(+d.rm, 1);
                  dirty = true;
                  lines();
                }
                if (d.s) {
                  var i = t.parentNode.querySelector("input"),
                    dt = new Date((i.value || today()) + "T00:00:00Z");
                  dt.setUTCDate(dt.getUTCDate() + +d.s);
                  i.value = dt.toISOString().slice(0, 10);
                  dirty = true;
                  if (i.dataset.k) L[i.dataset.i][i.dataset.k] = i.value;
                }
              });
              $("hd").addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === " ") {
                  e.preventDefault();
                  e.target.click();
                }
              });
              function onForm(e) {
                var t = e.target,
                  d = t.dataset;
                dirty = true;
                t.classList.remove("ld-bad");
                if (d.k) L[d.i][d.k] = t.value;
                if (t.id === "h_lc") pick();
                summary();
              }
              $("vForm").addEventListener("input", onForm);
              $("vForm").addEventListener("change", onForm);
              ["fU", "fS", "fM", "fK", "fF", "fT"].forEach(function (i) {
                $(i).addEventListener("change", function () {
                  S.page = 0;
                  draw();
                });
              });
              $("fQ").addEventListener("input", function () {
                S.page = 0;
                draw();
              });
              $("fSize").onchange = function () {
                S.size = +this.value;
                S.page = 0;
                draw();
              };
              $("bShow").onclick = function () {
                S.page = 0;
                draw();
              };
              $("bClear").onclick = clearFilters;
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
              $("bNew").onclick = function () {
                open(null);
              };
              $("bBack").onclick = back;
              $("bSave").onclick = save;
              $("bCsv").onclick = csv;
              $("bAdd").onclick = function () {
                L.push(newLine());
                dirty = true;
                lines();
              };
              document.addEventListener("keydown", function (e) {
                if (
                  (e.ctrlKey || e.metaKey) &&
                  e.key.toLowerCase() === "s" &&
                  !$("vForm").hidden
                ) {
                  e.preventDefault();
                  save();
                }
              });
              window.addEventListener("load", function () {
                var x = $("stExport");
                if (x) x.onclick = csv;
              });

              fillLists();
              draw();
            })();
          </script>
        </main>


@endsection

@push('scripts')

@endpush
