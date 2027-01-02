@extends('layouts.app')

@section('title', 'mbudget-budget-list · ST G-ERP')
@section('heading', 'mbudget-budget-list — Floors')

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
                <div>Prepared by</div>
                <div>Checked by</div>
                <div>Approved by</div>
            </div>
        </template>
        <style>
            .br {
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

            .br * {
                box-sizing: border-box;
            }

            .br-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                padding: 14px;
            }

            .br .br-in {
                height: 36px;
                width: auto;
                min-width: 0;
                margin: 0;
                padding: 0 11px;
                border: 1px solid #d9dee7;
                border-radius: 9px;
                background-color: #fff;
                color: var(--ink);
                font-size: 13px;
            }

            .br .br-in:focus {
                outline: 0;
                border-color: var(--acc);
                box-shadow: 0 0 0 3px color-mix(in srgb, var(--acc) 18%, transparent);
            }

            .br .br-year {
                width: 90px;
            }

            .br .br-step {
                width: 260px;
            }

            .br .br-buyer {
                width: 200px;
            }

            .br .br-job {
                width: 120px;
            }

            .br .br-btn {
                height: 36px;
                margin: 0;
                padding: 0 18px;
                border: 1px solid #111827;
                border-radius: 9px;
                background: #111827;
                color: #fff;
                font-size: 12.5px;
                font-weight: 600;
                cursor: pointer;
            }

            .br .br-btn.alt {
                background: #fff;
                color: #111827;
                border-color: #d9dee7;
            }

            .br-top {
                overflow-x: auto;
                overflow-y: hidden;
                height: 13px;
            }

            .br-top div {
                height: 1px;
            }

            .br-scroll {
                max-height: max(360px, calc(100vh - 290px));
                overflow: auto;
                border-top: 1px solid var(--line);
            }

            .br table {
                width: 100%;
                margin: 0;
                border-collapse: separate;
                border-spacing: 0;
                font-size: 12.5px;
            }

            .br thead th {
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

            .br thead th::before {
                content: "";
                position: absolute;
                top: 0;
                left: 2px;
                right: 2px;
                height: 2px;
                background: var(--bar, #111);
            }

            .br .br-th {
                width: 100%;
                margin: 0;
                padding: 12px 9px 10px;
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

            .br th[aria-sort="ascending"] .br-th::after {
                content: " ↑";
                color: var(--acc);
            }

            .br th[aria-sort="descending"] .br-th::after {
                content: " ↓";
                color: var(--acc);
            }

            .br tbody td {
                padding: 8px 9px;
                border: 0;
                border-bottom: 1px solid #eef0f4;
                background: #fff;
                white-space: nowrap;
            }

            .br tbody tr:hover td {
                background: #f6f7fd;
            }

            .br .num {
                text-align: right;
                font-variant-numeric: tabular-nums;
            }

            .br .key {
                position: sticky;
                left: 0;
                z-index: 1;
                font-weight: 700;
                box-shadow: 1px 0 0 var(--line);
            }

            .br thead th.key {
                z-index: 3;
            }

            .br .rep {
                position: sticky;
                right: 0;
                z-index: 1;
                box-shadow: -1px 0 0 var(--line);
                text-align: center;
            }

            .br thead th.rep {
                z-index: 3;
            }

            .br .br-chip {
                display: inline-block;
                padding: 2px 9px;
                border-radius: 99px;
                font-size: 11.5px;
                font-weight: 600;
                background: #eef2ff;
                color: #3730a3;
            }

            .br .br-chip.s5 {
                background: #dcfce7;
                color: #166534;
            }

            .br .neg {
                color: #e11d48;
                font-weight: 700;
            }

            .br .rlink {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 4px 10px;
                border: 1px solid #d9dee7;
                border-radius: 7px;
                color: var(--ink);
                font-size: 12px;
                font-weight: 600;
                text-decoration: none;
            }

            .br .rlink:hover {
                background: #111827;
                border-color: #111827;
                color: #fff;
            }

            .br button:focus-visible,
            .br a:focus-visible {
                outline: 2px solid var(--acc);
                outline-offset: 2px;
            }

            .br-empty {
                padding: 34px 16px;
                text-align: center;
                color: var(--mut);
                border-top: 1px solid var(--line);
            }

            .br-foot {
                display: flex;
                flex-wrap: wrap;
                gap: 6px 22px;
                padding: 11px 14px;
                border-top: 1px solid var(--line);
                font-size: 12px;
                color: var(--mut);
            }

            .br-foot b {
                color: var(--ink);
                font-variant-numeric: tabular-nums;
            }

            .br [hidden] {
                display: none !important;
            }

            @media screen and (max-width: 991.98px) {
                .br-bar {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .br .br-in,
                .br .br-btn {
                    width: 100%;
                    height: 42px;
                }

                .br input.br-in,
                .br select.br-in {
                    font-size: 16px;
                }

                .br-top {
                    display: none;
                }

                .br-scroll {
                    max-height: none;
                    overflow: visible;
                    padding: 10px;
                    background: #f4f6fa;
                }

                .br table,
                .br tbody {
                    display: block;
                    min-width: 0 !important;
                }

                .br thead {
                    display: none;
                }

                .br tbody {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 10px;
                }

                .br tbody tr {
                    display: grid;
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                    align-content: start;
                    gap: 9px 10px;
                    padding: 12px;
                    background: #fff;
                    border: 1px solid var(--line);
                    border-radius: 12px;
                }

                .br tbody td,
                .br tbody tr:hover td {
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

                .br #fShow:has(+ [hidden]) {
                    grid-column: 1/-1;
                }

                .br tbody td::before {
                    content: attr(data-l);
                    display: block;
                    font-size: 10.5px;
                    font-weight: 400;
                    color: var(--mut);
                }

                .br tbody td.key {
                    grid-column: 1/-1;
                    order: -3;
                    font-size: 15px;
                }

                .br tbody td.wide {
                    grid-column: 1/-1;
                    order: -2;
                }

                .br tbody td.rep {
                    grid-column: 1/-1;
                }

                .br tbody td.rep::before {
                    display: none;
                }

                .br .rlink {
                    justify-content: center;
                    width: 100%;
                    height: 40px;
                }
            }

            @media screen and (max-width: 639.98px) {
                .br tbody {
                    grid-template-columns: minmax(0, 1fr);
                }

                .br .br-step {
                    grid-column: 1/-1;
                }
            }
        </style>
        <div class="br">
            <div class="br-bar no-print">
                <select class="br-in" id="fCompany" aria-label="Company">
                    <option value="">All companies</option>
                    <option>VAL</option>
                </select>
                <input class="br-in br-year" id="fYear" inputmode="numeric" maxlength="4" placeholder="Year"
                    aria-label="Year" />
                <select class="br-in br-step" id="fStep" aria-label="Approval step">
                    <option value="">Every step</option>
                </select>
                <input class="br-in br-buyer" id="fBuyer" list="buyers" placeholder="Buyer"
                    aria-label="Buyer" /><datalist id="buyers"></datalist>
                <input class="br-in br-job" id="fJob" inputmode="numeric" placeholder="Job No"
                    aria-label="Job number" />
                <button type="button" class="br-btn" id="fShow">Show</button>
                <button type="button" class="br-btn alt" id="fReset" hidden>
                    Clear
                </button>
            </div>
            <div class="br-top no-print" id="brTop">
                <div></div>
            </div>
            <div class="br-scroll tablewrap" id="brScroll">
                <table id="brTable">
                    <thead>
                        <tr id="brHead"></tr>
                    </thead>
                    <tbody id="brBody"></tbody>
                </table>
            </div>
            <div class="br-empty" id="brEmpty" hidden>
                কোনো budget পাওয়া যায়নি। Filter বদলে আবার দেখুন।
            </div>
            <div class="br-foot" id="brFoot" aria-live="polite"></div>
        </div>
        <script>
            (function() {
                "use strict";
                var ROWS = [{
                        id: "18080001",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-08-29",
                        job: "1887012",
                        buyer: "TERRANOVA",
                        style: "CAKU51065PMED",
                        type: "",
                        smv: 0.0,
                        first: "",
                        last: "",
                        qty: 30000.0,
                        gmt: 110000.0,
                        budget: 0.0,
                        cm: 0.0,
                        surplus: 110000.0,
                        am: 0.0,
                    },
                    {
                        id: "18090001",
                        step: 1.0,
                        company: "",
                        budgetNo: "01",
                        date: "2018-09-09",
                        job: "1888004",
                        buyer: "GPA",
                        style: "WI19M_ARKITECT_SHIRT02",
                        type: "",
                        smv: 0.0,
                        first: "",
                        last: "",
                        qty: 30000.0,
                        gmt: 90100.0,
                        budget: 91700.0,
                        cm: 0.0,
                        surplus: -1600.0,
                        am: 0.0,
                    },
                    {
                        id: "18090002",
                        step: 2.0,
                        company: "",
                        budgetNo: "1",
                        date: "2018-09-09",
                        job: "1887013",
                        buyer: "TERRANOVA",
                        style: "CABU50439P19",
                        type: "",
                        smv: 0.0,
                        first: "",
                        last: "",
                        qty: 15000.0,
                        gmt: 35000.0,
                        budget: 120050.0,
                        cm: 50000.0,
                        surplus: -136372.0,
                        am: 0.0,
                    },
                    {
                        id: "18090003",
                        step: 5.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-22",
                        job: "1823004",
                        buyer: "BEST AND LESS PTY LIMITED",
                        style: "MW19200",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-10",
                        last: "2019-02-05",
                        qty: 44757.0,
                        gmt: 158887.35,
                        budget: 94259.55,
                        cm: 64450.08,
                        surplus: 177.72,
                        am: 0.0,
                    },
                    {
                        id: "18090004",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-23",
                        job: "1881008",
                        buyer: "SPRING FIELD",
                        style: "5CA061",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-30",
                        last: "2018-12-02",
                        qty: 19158.0,
                        gmt: 1.0,
                        budget: 0.0,
                        cm: 0.0,
                        surplus: 1.0,
                        am: 0.0,
                    },
                    {
                        id: "18090005",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-23",
                        job: "1881008",
                        buyer: "SPRING FIELD",
                        style: "5CA061",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-30",
                        last: "2018-12-02",
                        qty: 19158.0,
                        gmt: 1.0,
                        budget: 49308.03,
                        cm: 19158.0,
                        surplus: -68465.03,
                        am: 1.0,
                    },
                    {
                        id: "18090006",
                        step: 5.0,
                        company: "VAL",
                        budgetNo: "01",
                        date: "2018-09-23",
                        job: "1814005",
                        buyer: "AEQUO- TEX S.L",
                        style: "820938",
                        type: "Regular",
                        smv: 22.0,
                        first: "2018-12-20",
                        last: "2019-02-13",
                        qty: 72644.0,
                        gmt: 212846.92,
                        budget: 123884.48,
                        cm: 88770.97,
                        surplus: 191.47,
                        am: 0.0,
                    },
                    {
                        id: "18090007",
                        step: 2.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-25",
                        job: "1844004",
                        buyer: "JUST GROUP LIMITED",
                        style: "931825",
                        type: "Regular",
                        smv: 18.0,
                        first: "2018-10-15",
                        last: "2018-10-15",
                        qty: 10180.0,
                        gmt: 40211.0,
                        budget: 25955.37,
                        cm: 14001.57,
                        surplus: -0.44,
                        am: 3.0,
                    },
                    {
                        id: "18090008",
                        step: 5.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-25",
                        job: "1824010",
                        buyer: "PIAZZA ITALIA S.P.A",
                        style: "14919",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-20",
                        last: "2018-11-20",
                        qty: 8980.0,
                        gmt: 36728.2,
                        budget: 36657.28,
                        cm: 0.0,
                        surplus: 70.92,
                        am: 0.0,
                    },
                    {
                        id: "18090009",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "01",
                        date: "2018-09-26",
                        job: "1804001",
                        buyer: "WEATHERPROOF",
                        style: "S9-4689",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-15",
                        last: "2018-11-15",
                        qty: 4906.0,
                        gmt: 4.3,
                        budget: 17992.31,
                        cm: 3103.49,
                        surplus: -21091.5,
                        am: 0.0,
                    },
                    {
                        id: "18090010",
                        step: 5.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-29",
                        job: "1823002",
                        buyer: "BEST AND LESS PTY LIMITED",
                        style: "W19TB025",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-12-15",
                        last: "2018-12-15",
                        qty: 4000.0,
                        gmt: 2.88,
                        budget: 7956.7,
                        cm: 3560.0,
                        surplus: -11513.82,
                        am: 0.0,
                    },
                    {
                        id: "18090011",
                        step: 5.0,
                        company: "VAL",
                        budgetNo: "2",
                        date: "2018-09-29",
                        job: "1823003",
                        buyer: "BEST AND LESS PTY LIMITED",
                        style: "w19tb024",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-12-15",
                        last: "2018-12-15",
                        qty: 3008.0,
                        gmt: 7670.4,
                        budget: 3612.48,
                        cm: 4030.72,
                        surplus: 27.2,
                        am: 0.0,
                    },
                    {
                        id: "18090012",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "1",
                        date: "2018-09-29",
                        job: "1806001",
                        buyer: "NONI B GROUP (S.F.G)",
                        style: "W19-002WWTOP",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-18",
                        last: "2018-11-18",
                        qty: 11200.0,
                        gmt: 45360.0,
                        budget: 32917.98,
                        cm: 12442.02,
                        surplus: -0.001,
                        am: 0.0,
                    },
                    {
                        id: "18090014",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "2",
                        date: "2018-09-29",
                        job: "1806002",
                        buyer: "NONI B GROUP (S.F.G)",
                        style: "W19-003WWTOP",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-12-03",
                        last: "2018-12-03",
                        qty: 12500.0,
                        gmt: 48125.0,
                        budget: 33572.94,
                        cm: 14552.06,
                        surplus: -0.001,
                        am: 0.0,
                    },
                    {
                        id: "18090015",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "02",
                        date: "2018-09-30",
                        job: "1804002",
                        buyer: "WEATHERPROOF",
                        style: "S9-4640",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-15",
                        last: "2018-11-15",
                        qty: 11548.0,
                        gmt: 5.3,
                        budget: 0.0,
                        cm: 0.0,
                        surplus: 5.3,
                        am: 0.0,
                    },
                    {
                        id: "18090016",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "02",
                        date: "2018-09-30",
                        job: "1804003",
                        buyer: "WEATHERPROOF",
                        style: "S9-4697",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-15",
                        last: "2018-11-15",
                        qty: 3753.0,
                        gmt: 4.9,
                        budget: 15011.98,
                        cm: 3377.7,
                        surplus: -18384.78,
                        am: 0.0,
                    },
                    {
                        id: "18100001",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "02",
                        date: "2018-10-01",
                        job: "1804002",
                        buyer: "WEATHERPROOF",
                        style: "S9-4640",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-15",
                        last: "2018-11-15",
                        qty: 11548.0,
                        gmt: 61204.4,
                        budget: 50478.12,
                        cm: 10739.64,
                        surplus: -13.36,
                        am: 0.0,
                    },
                    {
                        id: "18100002",
                        step: 1.0,
                        company: "VAL",
                        budgetNo: "04",
                        date: "2018-10-01",
                        job: "1804004",
                        buyer: "WEATHERPROOF",
                        style: "S9-4621",
                        type: "Regular",
                        smv: 20.0,
                        first: "2018-11-15",
                        last: "2018-11-15",
                        qty: 5252.0,
                        gmt: 25734.8,
                        budget: 21538.39,
                        cm: 3466.32,
                        surplus: 730.09,
                        am: 0.0,
                    },
                ];
                var STEPS = {
                    1: "Budget Create By Merchant",
                    2: "Budget Approved By Merchant",
                    4: "Passed",
                    5: "Budget Approved By MANAGEMENT",
                    6: "Closed",
                };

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
                    var t = n.toLocaleString("en-US", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                    return t;
                }

                function int(n) {
                    return n.toLocaleString("en-US");
                }
                /* [key, heading, numeric, top bar colour] */
                var COLS = [
                    ["id", "Budget ID"],
                    ["step", "Budget Approval Status"],
                    ["company", "Company"],
                    ["budgetNo", "Budget No"],
                    ["date", "Budget Date"],
                    ["job", "Job No"],
                    ["buyer", "Buyer"],
                    ["style", "Style"],
                    ["type", "Order Type"],
                    ["smv", "SMV", 1, "#7c3aed"],
                    ["first", "First Del"],
                    ["last", "Last Del"],
                    ["qty", "GMT Qty", 1, "#4338ca"],
                    ["gmt", "GMT Value", 1, "#0f766e"],
                    ["budget", "Budget Value", 1, "#0f766e"],
                    ["cm", "CM Cost", 1, "#0f766e"],
                    ["surplus", "Surplus", 1],
                    ["am", "AM No"],
                    ["rep", "Report"],
                ];
                var sort = "id",
                    dir = 1;

                function cell(r, k) {
                    if (k === "step")
                        return (
                            '<span class="br-chip s' +
                            r.step +
                            '">' +
                            STEPS[r.step] +
                            "</span>"
                        );
                    if (k === "smv") return r.smv ? r.smv.toFixed(2) : "—";
                    if (k === "qty") return int(r.qty);
                    if (k === "am") return String(r.am);
                    if (k === "surplus")
                        return r.surplus < 0 ?
                            '<span class="neg">' + money(r.surplus) + "</span>" :
                            money(r.surplus);
                    if (k === "gmt" || k === "budget" || k === "cm")
                        return money(r[k]);
                    if (k === "rep")
                        return (
                            '<a class="rlink" href="budget-report.html?id=' +
                            r.id +
                            '" target="_blank" rel="opener" aria-label="Open report of budget ' +
                            r.id +
                            '"><i class="fa-solid fa-file-lines"></i> Report</a>'
                        );
                    return r[k] ? esc(r[k]) : "—";
                }

                function cls(c) {
                    return [
                            c[2] ? "num" : "",
                            c[0] === "id" ? "key" : "",
                            c[0] === "rep" ? "rep" : "",
                            c[0] === "buyer" || c[0] === "step" ? "wide" : "",
                        ]
                        .join(" ")
                        .trim();
                }

                function filtered() {
                    var co = $("fCompany").value,
                        yr = $("fYear").value.trim(),
                        st = $("fStep").value,
                        by = $("fBuyer").value.trim().toLowerCase(),
                        job = $("fJob").value.trim();
                    $("fReset").hidden = !(co || yr || st || by || job);
                    return ROWS.filter(function(r) {
                        return (
                            (!co || r.company === co) &&
                            (!yr || r.date.indexOf(yr) === 0) &&
                            (!st || String(r.step) === st) &&
                            (!by || r.buyer.toLowerCase().indexOf(by) > -1) &&
                            (!job || r.job.indexOf(job) > -1)
                        );
                    }).sort(function(a, b) {
                        var x = a[sort],
                            y = b[sort];
                        return (
                            dir *
                            (typeof x === "number" ?
                                x - y :
                                String(x).localeCompare(String(y)))
                        );
                    });
                }

                function draw() {
                    var list = filtered();
                    $("brHead").innerHTML = COLS.map(function(c) {
                        var on =
                            c[0] === sort ?
                            ' aria-sort="' +
                            (dir > 0 ? "ascending" : "descending") +
                            '"' :
                            "";
                        return (
                            '<th class="' +
                            cls(c) +
                            '"' +
                            on +
                            (c[3] ? ' style="--bar:' + c[3] + '"' : "") +
                            '><button type="button" class="br-th" data-k="' +
                            c[0] +
                            '">' +
                            c[1] +
                            "</button></th>"
                        );
                    }).join("");
                    $("brBody").innerHTML = list
                        .map(function(r) {
                            return (
                                "<tr>" +
                                COLS.map(function(c) {
                                    return (
                                        '<td data-l="' +
                                        c[1] +
                                        '" class="' +
                                        cls(c) +
                                        '">' +
                                        cell(r, c[0]) +
                                        "</td>"
                                    );
                                }).join("") +
                                "</tr>"
                            );
                        })
                        .join("");

                    function total(k) {
                        return list.reduce(function(s, r) {
                            return s + r[k];
                        }, 0);
                    }
                    var s = total("surplus");
                    $("brFoot").innerHTML =
                        "<span><b>" +
                        list.length +
                        "</b> of " +
                        ROWS.length +
                        " budgets</span><span>GMT qty <b>" +
                        int(total("qty")) +
                        "</b></span><span>GMT value <b>" +
                        money(total("gmt")) +
                        "</b></span><span>Budget value <b>" +
                        money(total("budget")) +
                        "</b></span><span>Surplus <b" +
                        (s < 0 ? ' class="neg"' : "") +
                        ">" +
                        money(s) +
                        "</b></span>";
                    $("brEmpty").hidden = list.length > 0;
                    $("brScroll").hidden = !list.length;
                    size();
                }

                function size() {
                    $("brTop").firstElementChild.style.width =
                        $("brTable").scrollWidth + "px";
                }

                Object.keys(STEPS).forEach(function(k) {
                    $("fStep").add(new Option(STEPS[k], k));
                });
                ROWS.map(function(r) {
                        return r.buyer;
                    })
                    .filter(function(b, i, a) {
                        return a.indexOf(b) === i;
                    })
                    .sort()
                    .forEach(function(b) {
                        $("buyers").appendChild(new Option(b, b));
                    });
                ["fCompany", "fStep"].forEach(function(id) {
                    $(id).addEventListener("change", draw);
                });
                ["fYear", "fBuyer", "fJob"].forEach(function(id) {
                    $(id).addEventListener("input", draw);
                    $(id).addEventListener("keydown", function(e) {
                        if (e.key === "Enter") draw();
                    });
                });
                $("fShow").addEventListener("click", draw);
                $("fReset").addEventListener("click", function() {
                    ["fCompany", "fYear", "fStep", "fBuyer", "fJob"].forEach(
                        function(id) {
                            $(id).value = "";
                        },
                    );
                    draw();
                });
                $("brHead").addEventListener("click", function(e) {
                    var b = e.target.closest("[data-k]");
                    if (!b || b.dataset.k === "rep") return;
                    dir = sort === b.dataset.k ? -dir : 1;
                    sort = b.dataset.k;
                    draw();
                });
                $("brTop").addEventListener("scroll", function() {
                    $("brScroll").scrollLeft = this.scrollLeft;
                });
                $("brScroll").addEventListener("scroll", function() {
                    $("brTop").scrollLeft = this.scrollLeft;
                });
                window.addEventListener("resize", size);
                if (window.ResizeObserver)
                    new ResizeObserver(size).observe($("brScroll"));
                draw();
            })();
        </script>
    </main>

@endsection

@push('scripts')
@endpush
