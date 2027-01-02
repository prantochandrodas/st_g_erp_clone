@extends('layouts.app')

@section('title', 'merch-budget-approval-approval · ST G-ERP')
@section('heading', 'merch-budget-approval-approval — Floors')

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
                <img alt="ST G-ERP" src="../../assets/images/brand/shangu-report.jpg" />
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
            <template id="pkSignT">
                <div class="pk-only pk-sign">
                    <div>Merchandiser</div>
                    <div>Sr. Merchandiser</div>
                    <div>Head of Merchandising</div>
                    <div>Approved by</div>
                </div>
            </template>
            <link rel="stylesheet" href="../../assets/css/datepicker.css" />
            <style>
                .ap {
                    --ink: #111827;
                    --mut: #64748b;
                    --line: #e5e7eb;
                    --acc: var(--ac, #4f46e5);
                    color: var(--ink);
                    min-width: 0;
                    background: #fff;
                    border: 1px solid var(--line);
                    border-radius: 14px;
                    box-shadow: 0 12px 32px -24px rgba(15, 23, 42, 0.35);
                }

                .ap * {
                    box-sizing: border-box;
                }

                .ap [hidden] {
                    display: none !important;
                }

                .ap-bar {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 8px;
                    padding: 14px;
                }

                .ap .ap-in {
                    height: 36px;
                    width: auto;
                    margin: 0;
                    padding: 0 10px;
                    border: 1px solid #d9dee7;
                    border-radius: 9px;
                    background-color: #fff;
                    color: var(--ink);
                    font-size: 13px;
                }

                .ap-date {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                }

                .ap-date .dn-wrap {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                }

                .ap .ap-date input {
                    width: 150px;
                }

                .ap .ap-btn {
                    height: 36px;
                    margin: 0;
                    padding: 0 15px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 7px;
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

                .ap .ap-btn.alt {
                    background: #fff;
                    color: #111827;
                    border-color: #d9dee7;
                }

                .ap .ap-btn.soft {
                    background: #eef2ff;
                    border-color: #eef2ff;
                    color: #3730a3;
                    padding: 0 11px;
                }

                .ap .ap-btn:disabled {
                    opacity: 0.45;
                    cursor: default;
                }

                .ap button:focus-visible,
                .ap a:focus-visible,
                .ap input:focus-visible {
                    outline: 2px solid var(--acc);
                    outline-offset: 2px;
                }

                .ap-end {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px;
                    margin-left: auto;
                }

                .ap-ask {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 10px;
                    margin: 0 14px 12px;
                    padding: 10px 12px;
                    border-radius: 10px;
                    background: #eef2ff;
                    font-size: 12.5px;
                }

                .ap-ask span {
                    flex: 1 1 220px;
                }

                .ap-top {
                    overflow-x: auto;
                    overflow-y: hidden;
                    height: 13px;
                }

                .ap-top div {
                    height: 1px;
                }

                .ap-scroll {
                    max-height: max(360px, calc(100vh - 290px));
                    overflow: auto;
                    border-top: 1px solid var(--line);
                }

                .ap table {
                    width: 100%;
                    margin: 0;
                    border-collapse: separate;
                    border-spacing: 0;
                    font-size: 12.5px;
                }

                .ap thead th {
                    position: sticky;
                    top: 0;
                    z-index: 2;
                    padding: 0;
                    background: #fff;
                    border: 0;
                    border-bottom: 1px solid var(--line);
                    text-align: left;
                    white-space: nowrap;
                }

                .ap .ap-th {
                    width: 100%;
                    margin: 0;
                    padding: 13px 9px;
                    border: 0;
                    background: none;
                    text-align: inherit;
                    font-size: 11px;
                    font-weight: 700;
                    text-transform: uppercase;
                    color: #5b6472;
                    white-space: nowrap;
                    cursor: pointer;
                }

                .ap th[aria-sort="ascending"] .ap-th::after {
                    content: " ↑";
                    color: var(--acc);
                }

                .ap th[aria-sort="descending"] .ap-th::after {
                    content: " ↓";
                    color: var(--acc);
                }

                .ap tbody td {
                    padding: 7px 9px;
                    border: 0;
                    border-bottom: 1px solid #eef0f4;
                    background: #fff;
                    white-space: nowrap;
                }

                .ap tbody tr:hover td {
                    background: #f6f7fd;
                }

                .ap tbody tr.on td {
                    background: #eef2ff;
                }

                .ap input[type="checkbox"] {
                    width: 16px;
                    height: 16px;
                    margin: 0;
                    accent-color: var(--acc);
                    vertical-align: middle;
                }

                .ap .pick {
                    text-align: center;
                    padding-left: 10px;
                }

                .ap .old {
                    display: block;
                    font-size: 10px;
                    color: #94a3b8;
                    line-height: 1.2;
                }

                .ap .num {
                    text-align: right;
                    font-variant-numeric: tabular-nums;
                }

                .ap .jobc {
                    font-weight: 700;
                }

                .ap .neg {
                    color: #e11d48;
                    font-weight: 700;
                }

                .ap .done {
                    display: inline-block;
                    padding: 2px 9px;
                    border-radius: 99px;
                    background: #dcfce7;
                    color: #166534;
                    font-size: 11.5px;
                    font-weight: 600;
                }

                .ap .repc {
                    position: sticky;
                    right: 0;
                    z-index: 1;
                    text-align: center;
                    box-shadow: -1px 0 0 var(--line);
                }

                .ap thead th.repc {
                    z-index: 3;
                }

                .ap .rl {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 6px;
                    min-width: 32px;
                    height: 28px;
                    border: 1px solid #d9dee7;
                    border-radius: 7px;
                    color: var(--ink);
                    text-decoration: none;
                }

                .ap .rl span {
                    display: none;
                }

                .ap .rl:hover {
                    background: #111827;
                    border-color: #111827;
                    color: #fff;
                }

                .ap-empty {
                    padding: 34px 16px;
                    text-align: center;
                    color: var(--mut);
                    border-top: 1px solid var(--line);
                }

                .ap-foot {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 6px 22px;
                    padding: 11px 14px;
                    border-top: 1px solid var(--line);
                    font-size: 12px;
                    color: var(--mut);
                }

                .ap-foot b {
                    color: var(--ink);
                    font-variant-numeric: tabular-nums;
                }

                .ap-all {
                    display: none;
                    align-items: center;
                    gap: 8px;
                    font-size: 13px;
                    font-weight: 600;
                }

                @media screen and (max-width: 991.98px) {
                    .ap-bar {
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }

                    .ap .ap-in,
                    .ap .ap-btn {
                        height: 42px;
                    }

                    .ap select.ap-in,
                    .ap .ap-date input {
                        font-size: 16px;
                    }

                    .ap .ap-bar>.ap-in,
                    .ap-date,
                    .ap-end {
                        grid-column: 1/-1;
                        width: 100%;
                    }

                    .ap-date .dn-wrap {
                        flex: 1;
                        min-width: 0;
                    }

                    .ap .ap-date input {
                        flex: 1;
                        width: 100%;
                        min-width: 0;
                    }

                    .ap-end {
                        margin: 0;
                    }

                    .ap-end .ap-btn {
                        flex: 1;
                    }

                    .ap-bar>.ap-btn {
                        grid-column: 1/-1;
                    }

                    .ap-all {
                        display: flex;
                        grid-column: 1/-1;
                    }

                    .ap-top {
                        display: none;
                    }

                    .ap-scroll {
                        max-height: none;
                        overflow: visible;
                        padding: 10px;
                        background: #f4f6fa;
                    }

                    .ap table,
                    .ap tbody {
                        display: block;
                    }

                    .ap thead {
                        display: none;
                    }

                    .ap tbody {
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 10px;
                    }

                    .ap tbody tr {
                        display: grid;
                        grid-template-columns: repeat(3, minmax(0, 1fr));
                        align-content: start;
                        gap: 9px 10px;
                        padding: 12px;
                        background: #fff;
                        border: 1px solid var(--line);
                        border-radius: 12px;
                    }

                    .ap tbody tr.on {
                        border-color: var(--acc);
                        background: #eef2ff;
                    }

                    .ap tbody td,
                    .ap tbody tr:hover td,
                    .ap tbody tr.on td {
                        display: block;
                        position: static;
                        min-width: 0;
                        padding: 0;
                        border: 0;
                        background: none;
                        box-shadow: none !important;
                        white-space: normal;
                        overflow-wrap: anywhere;
                        text-align: left !important;
                    }

                    .ap tbody td::before {
                        content: attr(data-l);
                        display: block;
                        font-size: 10.5px;
                        font-weight: 400;
                        color: var(--mut);
                    }

                    .ap tbody td.wide {
                        grid-column: 1/-1;
                    }

                    .ap tbody td.pick {
                        order: -2;
                    }

                    .ap tbody td.pick::before {
                        display: none;
                    }

                    .ap .old {
                        display: inline;
                        margin-left: 6px;
                    }

                    .ap tbody td.pick input {
                        width: 22px;
                        height: 22px;
                    }

                    .ap tbody td.jobc {
                        order: -1;
                        grid-column: span 2;
                        font-size: 15px;
                    }

                    .ap tbody td.repc {
                        grid-column: 1/-1;
                    }

                    .ap tbody td.repc::before {
                        display: none;
                    }

                    .ap .rl {
                        width: 100%;
                        height: 40px;
                    }

                    .ap .rl span {
                        display: inline;
                        font-size: 12.5px;
                        font-weight: 600;
                    }
                }

                @media screen and (max-width: 639.98px) {
                    .ap tbody {
                        grid-template-columns: minmax(0, 1fr);
                    }
                }

                @media print {
                    .ap-scroll {
                        max-height: none !important;
                        overflow: visible !important;
                    }

                    .ap-top,
                    .ap-ask {
                        display: none !important;
                    }
                }
            </style>
            <div class="ap">
                <div class="ap-bar no-print">
                    <select class="ap-in" id="fCompany" aria-label="Company">
                        <option value="">All companies</option>
                        <option>FKCL</option>
                    </select>
                    <div class="ap-date">
                        <input type="date" class="ap-in" id="fFrom" aria-label="From date" />
                    </div>
                    <div class="ap-date">
                        <input type="date" class="ap-in" id="fTo" aria-label="To date" />
                    </div>
                    <button type="button" class="ap-btn" id="fGo">Filter</button>
                    <button type="button" class="ap-btn alt" id="fClear" hidden>
                        Clear
                    </button>
                    <label class="ap-all"><input type="checkbox" id="allM" /> Select all</label>
                    <div class="ap-end">
                        <button type="button" class="ap-btn" id="pass" disabled>
                            Passed (ticked)
                        </button>
                        <a class="ap-btn" href="merch-budget-approval-final.html">Final Approval Register</a>
                    </div>
                </div>
                <div class="ap-ask no-print" id="ask" hidden>
                    <span id="askText"></span>
                    <button type="button" class="ap-btn" id="yes">
                        Yes, mark Passed
                    </button>
                    <button type="button" class="ap-btn alt" id="no">Cancel</button>
                </div>
                <div class="ap-top no-print" id="top">
                    <div></div>
                </div>
                <div class="ap-scroll" id="scroll">
                    <table id="table">
                        <thead>
                            <tr id="head"></tr>
                        </thead>
                        <tbody id="body"></tbody>
                    </table>
                </div>
                <div class="ap-empty" id="empty" hidden>
                    এই filter এ কোনো budget নেই। Date বা company বদলে দেখুন।
                </div>
                <div class="ap-foot" id="foot" aria-live="polite"></div>
            </div>
            <script src="../../assets/js/datepicker.js"></script>
            <script src="../../assets/js/date-nav.js"></script>
            <script>
                (function() {
                    "use strict";
                    var ROWS = [{
                            id: "326110035",
                            date: "2026-11-26",
                            buyer: "PULL & BEAR",
                            dept: "Men's",
                            job: "26390006",
                            style: "3040/502",
                            item: "MENS BOXER",
                            holder: "FAZLUL",
                            qty: 132600.0,
                            fabric: 25.49,
                            acc: 14897.23,
                            budget: 14922.72,
                            surplus: 989.28,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "326030004",
                            date: "2026-03-04",
                            buyer: "SHANGU GROUP",
                            dept: "Gift's Shirt",
                            job: "25278003",
                            style: "SHANGU 04",
                            item: "MENS S/S SHIRT",
                            holder: "arif",
                            qty: 4500.0,
                            fabric: 0.0,
                            acc: null,
                            budget: 0.0,
                            surplus: 11250.0,
                            company: "FKCL",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219110035",
                            date: "2019-11-25",
                            buyer: "GENTLE PARK",
                            dept: "Mens",
                            job: "19125002",
                            style: "CASUAL SHIRT GP 03/19",
                            item: "MENS L/S SHIRT",
                            holder: "ratan",
                            qty: 3586.0,
                            fabric: null,
                            acc: 771.76,
                            budget: 7621.02,
                            surplus: -0.77,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219110037",
                            date: "2019-11-25",
                            buyer: "GENTLE PARK",
                            dept: "Mens",
                            job: "19125004",
                            style: "CASUAL SHIRT GP 05/19",
                            item: "MENS L/S SHIRT",
                            holder: "ratan",
                            qty: 7990.0,
                            fabric: null,
                            acc: 1997.04,
                            budget: 14980.79,
                            surplus: 0.46,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319110010",
                            date: "2019-11-09",
                            buyer: "M & CO.",
                            dept: "MENS",
                            job: "19114001",
                            style: "MW06779",
                            item: "MENS S/S SHIRT",
                            holder: "mahbubul",
                            qty: 2180.0,
                            fabric: 6540.0,
                            acc: 633.32,
                            budget: 11380.72,
                            surplus: 64.28,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319110013",
                            date: "2019-11-09",
                            buyer: "M & CO.",
                            dept: "MENS",
                            job: "19114009",
                            style: "MW06777",
                            item: "MENS L/S SHIRT",
                            holder: "mahbubul",
                            qty: 2239.0,
                            fabric: 7612.6,
                            acc: 650.46,
                            budget: 13688.9,
                            surplus: 125.73,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319110003",
                            date: "2019-11-07",
                            buyer: "CARRY SP.Z.O.O",
                            dept: "Ladies",
                            job: "1950014",
                            style: "BL03J---S20J",
                            item: "LADIES L/S SHIRT",
                            holder: "mahbubul",
                            qty: 2400.0,
                            fabric: 5482.08,
                            acc: 503.18,
                            budget: 10065.26,
                            surplus: 14.74,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319110005",
                            date: "2019-11-07",
                            buyer: "CARRY SP.Z.O.O",
                            dept: "Ladies",
                            job: "1950017",
                            style: "DR10J-S20J",
                            item: "LADIES L/S SHIRT",
                            holder: "mahbubul",
                            qty: 2400.0,
                            fabric: 6143.04,
                            acc: 432.22,
                            budget: 11159.26,
                            surplus: 0.74,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319100034",
                            date: "2019-10-21",
                            buyer: "RIACHUELO",
                            dept: "Ladies",
                            job: "2064002",
                            style: "FAKP3767-PLUS SIZE (PRINT)",
                            item: "LADIES L/S SHIRT",
                            holder: "mahbubul",
                            qty: 7500.0,
                            fabric: 15840.0,
                            acc: 3294.0,
                            budget: 30884.0,
                            surplus: 16.0,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219100021",
                            date: "2019-10-14",
                            buyer: "BEST AND LESS PTY LIMITED",
                            dept: "MAN",
                            job: "1823021",
                            style: "MW20200 ( PO NO: 633335-0)",
                            item: "MENS L/S SHIRT",
                            holder: "mahbubul",
                            qty: 14990.0,
                            fabric: 28286.13,
                            acc: 3945.84,
                            budget: 50057.57,
                            surplus: 9.03,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319090047",
                            date: "2019-09-22",
                            buyer: "RIACHUELO",
                            dept: "Ladies",
                            job: "1964019",
                            style: "FAK20CAM-3767-SOLID-DEC.10.19",
                            item: "LADIES L/S SHIRT",
                            holder: "mahbubul",
                            qty: 33500.0,
                            fabric: 50571.6,
                            acc: 14713.2,
                            budget: 115423.13,
                            surplus: 151.87,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090014",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "MENS",
                            job: "1817012",
                            style: "ITM1905-000837/MENS PYJAMA SET",
                            item: "MENS PYJAMAS SET",
                            holder: "ratan",
                            qty: 31906.0,
                            fabric: 116747.5,
                            acc: 9336.51,
                            budget: 160487.12,
                            surplus: 0.06,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090016",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "WOMENS",
                            job: "1817013",
                            style: "ITM1905-000841/WOMENS PYJAMA SET",
                            item: "WOMENS PYJAMAS SET",
                            holder: "ratan",
                            qty: 62100.0,
                            fabric: 215730.0,
                            acc: 16587.31,
                            budget: 298079.66,
                            surplus: 0.34,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090017",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "BOYS",
                            job: "1817014",
                            style: "ITM1905-000826/BOYS 1-7 PYJAMA SET",
                            item: "BOYS PYJAMAS SET",
                            holder: "ratan",
                            qty: 45936.0,
                            fabric: 67379.5,
                            acc: 9752.34,
                            budget: 116217.99,
                            surplus: 0.09,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090020",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "BOYS",
                            job: "1817015",
                            style: "ITM1905-000831/ BOYS 8-14 PYJAMA SET",
                            item: "BOYS PYJAMAS SET",
                            holder: "ratan",
                            qty: 41988.0,
                            fabric: 96390.0,
                            acc: 9456.33,
                            budget: 146537.95,
                            surplus: 0.17,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090021",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "GIRLS",
                            job: "1917001",
                            style: "ITM1905-000834/ GIRLS 1-7 PYJAMA SET",
                            item: "GIRLS PYJAMAS SET",
                            holder: "ratan",
                            qty: 42036.0,
                            fabric: 61455.0,
                            acc: 8629.91,
                            budget: 110133.98,
                            surplus: 0.34,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "219090022",
                            date: "2019-09-09",
                            buyer: "WAREHOUSE LIMITED",
                            dept: "GIRLS",
                            job: "1917002",
                            style: "ITM1905-000836/ GIRLS 8-14 PYJAMA SET",
                            item: "GIRLS PYJAMAS SET",
                            holder: "ratan",
                            qty: 34776.0,
                            fabric: 79407.0,
                            acc: 7802.06,
                            budget: 121368.05,
                            surplus: 0.19,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                        {
                            id: "319040025",
                            date: "2019-04-29",
                            buyer: "RIACHUELO",
                            dept: "Ladies",
                            job: "1964003",
                            style: "FAK19CAM3767-JUNE",
                            item: "LADIES L/S SHIRT",
                            holder: "mahbubul",
                            qty: 8857.0,
                            fabric: 13439.35,
                            acc: 3833.41,
                            budget: 30189.21,
                            surplus: -5245.07,
                            company: "",
                            type: "Regular",
                            step: 2,
                        },
                    ];
                    var COLS = [
                        ["id", "Budget ID"],
                        ["date", "Date"],
                        ["type", "Order Type"],
                        ["buyer", "Buyer"],
                        ["dept", "Buyer Dept"],
                        ["job", "Job No"],
                        ["style", "Style"],
                        ["item", "GMT Item"],
                        ["holder", "A/C Holder"],
                        ["qty", "GMT Qty", 1],
                        ["fabric", "Fabric", 1],
                        ["acc", "Accessories", 1],
                        ["budget", "Budget Value", 1],
                        ["surplus", "Surplus", 1],
                        ["step", "Status"],
                    ];
                    var sort = "",
                        dir = 1,
                        ticked = {};

                    function $(id) {
                        return document.getElementById(id);
                    }

                    function esc(s) {
                        return String(s).replace(/[&<>"]/g, function(c) {
                            return {
                                "&": "&amp;",
                                "<": "&lt;",
                                ">": "&gt;",
                                '"': "&quot;",
                            } [c];
                        });
                    }

                    function money(n) {
                        return n.toLocaleString("en-US", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });
                    }

                    function iso(d) {
                        return (
                            d.getFullYear() +
                            "-" +
                            String(d.getMonth() + 1).padStart(2, "0") +
                            "-" +
                            String(d.getDate()).padStart(2, "0")
                        );
                    }

                    function filtered() {
                        var co = $("fCompany").value,
                            from = $("fFrom").value,
                            to = $("fTo").value;
                        $("fClear").hidden = !(co || from || to);
                        var list = ROWS.filter(function(r) {
                            return (
                                (!co || r.company === co) &&
                                (!from || r.date >= from) &&
                                (!to || r.date <= to)
                            );
                        });
                        if (sort)
                            list.sort(function(a, b) {
                                var x = a[sort],
                                    y = b[sort];
                                return (
                                    dir *
                                    (typeof x === "number" || typeof y === "number" ?
                                        (x || 0) - (y || 0) :
                                        String(x).localeCompare(String(y)))
                                );
                            });
                        return list;
                    }

                    function cell(r, k) {
                        if (k === "step")
                            return r.step === 4 ?
                                '<span class="done">Passed</span>' :
                                "Budget Approved By Merchant";
                        if (k === "qty") return r.qty.toLocaleString("en-US");
                        if (k === "fabric" || k === "acc" || k === "budget")
                            return r[k] === null ? "" : money(r[k]);
                        if (k === "surplus")
                            return r.surplus < 0 ?
                                '<span class="neg">' + money(r.surplus) + "</span>" :
                                money(r.surplus);
                        return esc(r[k]);
                    }

                    function cls(k, num) {
                        return (
                            (num ? "num " : "") +
                            (k === "job" ? "jobc " : "") +
                            (k === "buyer" || k === "style" || k === "step" ? "wide" : "")
                        );
                    }

                    function draw() {
                        var list = filtered();
                        var open = list.filter(function(r) {
                            return r.step === 2;
                        });
                        $("head").innerHTML =
                            '<th class="pick"><input type="checkbox" id="all" aria-label="Select all"></th>' +
                            COLS.map(function(c) {
                                var on =
                                    c[0] === sort ?
                                    ' aria-sort="' +
                                    (dir > 0 ? "ascending" : "descending") +
                                    '"' :
                                    "";
                                return (
                                    '<th class="' +
                                    (c[2] ? "num" : "") +
                                    '"' +
                                    on +
                                    '><button type="button" class="ap-th" data-k="' +
                                    c[0] +
                                    '">' +
                                    c[1] +
                                    "</button></th>"
                                );
                            }).join("") +
                            '<th class="repc"><span class="ap-th">Report</span></th>';
                        $("body").innerHTML = list
                            .map(function(r) {
                                return (
                                    "<tr" +
                                    (ticked[r.id] ? ' class="on"' : "") +
                                    '><td class="pick"><input type="checkbox" data-id="' +
                                    r.id +
                                    '" aria-label="Select budget ' +
                                    r.id +
                                    '"' +
                                    (ticked[r.id] ? " checked" : "") +
                                    (r.step !== 2 ? " disabled" : "") +
                                    '><span class="old">old</span></td>' +
                                    COLS.map(function(c) {
                                        return (
                                            '<td data-l="' +
                                            c[1] +
                                            '" class="' +
                                            cls(c[0], c[2]) +
                                            '">' +
                                            (cell(r, c[0]) || "") +
                                            "</td>"
                                        );
                                    }).join("") +
                                    '<td class="repc"><a class="rl" target="_blank" rel="opener" href="budget-report.html?id=' +
                                    r.id +
                                    "&from=approval" +
                                    (r.step === 4 ? "&step=4" : "") +
                                    '" aria-label="Open report of budget ' +
                                    r.id +
                                    '"><i class="fa-solid fa-file-lines"></i><span>Report</span></a></td></tr>'
                                );
                            })
                            .join("");
                        var n = Object.keys(ticked).length;
                        $("pass").textContent =
                            "Passed (ticked)" + (n ? " · " + n : "");
                        $("pass").disabled = !n;
                        if (!n) $("ask").hidden = true;
                        [$("all"), $("allM")].forEach(function(a) {
                            var c = open.filter(function(r) {
                                return ticked[r.id];
                            }).length;
                            a.checked = open.length > 0 && c === open.length;
                            a.indeterminate = c > 0 && c < open.length;
                            a.disabled = !open.length;
                        });

                        function total(k) {
                            return list.reduce(function(s, r) {
                                return s + (r[k] || 0);
                            }, 0);
                        }
                        $("foot").innerHTML =
                            "<span><b>" +
                            list.length +
                            "</b> of " +
                            ROWS.length +
                            " budgets</span><span>GMT qty <b>" +
                            total("qty").toLocaleString("en-US") +
                            "</b></span><span>Budget value <b>" +
                            money(total("budget")) +
                            "</b></span><span>Surplus <b>" +
                            money(total("surplus")) +
                            "</b></span><span>Passed <b>" +
                            (list.length - open.length) +
                            "</b></span>";
                        $("empty").hidden = list.length > 0;
                        $("scroll").hidden = !list.length;
                        size();
                    }

                    function size() {
                        $("top").firstElementChild.style.width =
                            $("table").scrollWidth + "px";
                    }
                    /* ticks on rows hidden by a filter are dropped, so only visible rows can be passed */
                    function refilter() {
                        ticked = {};
                        draw();
                    }

                    function tickAll(on) {
                        filtered().forEach(function(r) {
                            if (r.step === 2 && on) ticked[r.id] = true;
                            else delete ticked[r.id];
                        });
                        draw();
                    }

                    ["fCompany", "fFrom", "fTo"].forEach(function(id) {
                        $(id).addEventListener("change", refilter);
                    });
                    $("fGo").addEventListener("click", refilter);
                    $("fClear").addEventListener("click", function() {
                        ["fCompany", "fFrom", "fTo"].forEach(function(id) {
                            $(id).value = "";
                            if (window.DN && id !== "fCompany") window.DN.sync($(id));
                        });
                        refilter();
                    });
                    $("head").addEventListener("click", function(e) {
                        var b = e.target.closest("[data-k]");
                        if (!b) return;
                        dir = sort === b.dataset.k ? -dir : 1;
                        sort = b.dataset.k;
                        draw();
                    });
                    $("head").addEventListener("change", function(e) {
                        if (e.target.id === "all") tickAll(e.target.checked);
                    });
                    $("allM").addEventListener("change", function() {
                        tickAll(this.checked);
                    });
                    $("body").addEventListener("change", function(e) {
                        var id = e.target.dataset.id;
                        if (!id) return;
                        if (e.target.checked) ticked[id] = true;
                        else delete ticked[id];
                        draw();
                    });
                    $("pass").addEventListener("click", function() {
                        $("askText").textContent =
                            Object.keys(ticked).length + " টি budget Passed করবেন?";
                        $("ask").hidden = false;
                        $("yes").focus();
                    });
                    $("no").addEventListener("click", function() {
                        $("ask").hidden = true;
                    });
                    $("yes").addEventListener("click", function() {
                        ROWS.forEach(function(r) {
                            if (ticked[r.id]) r.step = 4;
                        });
                        ticked = {};
                        draw();
                    });
                    $("top").addEventListener("scroll", function() {
                        $("scroll").scrollLeft = this.scrollLeft;
                    });
                    $("scroll").addEventListener("scroll", function() {
                        $("top").scrollLeft = this.scrollLeft;
                    });
                    window.addEventListener("resize", size);
                    draw();
                })();
            </script>
        </main>


@endsection

@push('scripts')
@endpush
