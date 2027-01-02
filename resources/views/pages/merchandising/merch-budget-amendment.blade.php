@extends('layouts.app')

@section('title', 'merch-budget-amendment · ST G-ERP')
@section('heading', 'merch-budget-amendment — Floors')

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
            <style>
                .am {
                    --ink: #111827;
                    --mut: #64748b;
                    --line: #e5e7eb;
                    --acc: var(--ac, #4f46e5);
                    color: var(--ink);
                    min-width: 0;
                    display: grid;
                    grid-template-columns: minmax(0, 1fr);
                    gap: 12px;
                }

                .am * {
                    box-sizing: border-box;
                }

                .am [hidden] {
                    display: none !important;
                }

                .am-scroll {
                    overflow-x: auto;
                }

                .am-card {
                    background: #fff;
                    border: 1px solid var(--line);
                    border-radius: 14px;
                    box-shadow: 0 12px 32px -26px rgba(15, 23, 42, 0.4);
                    overflow: hidden;
                }

                .am-open {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 8px 10px;
                    padding: 14px;
                }

                .am .am-in {
                    width: 100%;
                    height: 38px;
                    margin: 0;
                    padding: 0 11px;
                    border: 1px solid #d9dee7;
                    border-radius: 9px;
                    background: #fff;
                    color: var(--ink);
                    font-size: 13px;
                }

                .am .am-in:focus {
                    outline: 0;
                    border-color: var(--acc);
                    box-shadow: 0 0 0 3px color-mix(in srgb, var(--acc) 18%, transparent);
                }

                .am .am-job {
                    width: 160px;
                }

                .am .am-btn {
                    height: 38px;
                    margin: 0;
                    padding: 0 18px;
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
                    cursor: pointer;
                }

                .am .am-btn.alt {
                    background: #fff;
                    color: #111827;
                    border-color: #d9dee7;
                }

                .am .am-btn:disabled {
                    opacity: 0.4;
                    cursor: default;
                }

                .am button:focus-visible {
                    outline: 2px solid var(--acc);
                    outline-offset: 2px;
                }

                .am-msg {
                    flex: 1 1 260px;
                    margin: 0;
                    font-size: 12.5px;
                    color: #b91c1c;
                }

                .am-msg.ok {
                    color: #15803d;
                }

                .am-hint {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 6px;
                    width: 100%;
                    font-size: 11.5px;
                    color: var(--mut);
                }

                .am .am-pick {
                    margin: 0;
                    padding: 3px 10px;
                    border: 1px solid #d9dee7;
                    border-radius: 99px;
                    background: #f8fafc;
                    color: var(--ink);
                    font-size: 11.5px;
                    font-weight: 600;
                    cursor: pointer;
                }

                .am .am-pick:hover {
                    border-color: var(--acc);
                    color: var(--acc);
                }

                .am-head {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: space-between;
                    align-items: center;
                    gap: 8px;
                    padding: 12px 16px;
                    border-bottom: 1px solid var(--line);
                }

                .am-head h3 {
                    margin: 0;
                    font-size: 14px;
                    font-weight: 600;
                }

                .am-head small {
                    color: var(--mut);
                    font-size: 12px;
                }

                .am-body {
                    display: grid;
                    grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
                    gap: 18px;
                    padding: 16px;
                }

                .am table {
                    width: 100%;
                    margin: 0;
                    border-collapse: collapse;
                    font-size: 12.5px;
                }

                .am th {
                    padding: 10px 9px;
                    border: 0;
                    border-bottom: 1px solid var(--line);
                    background: #fff;
                    text-align: left;
                    font-size: 11px;
                    font-weight: 700;
                    text-transform: uppercase;
                    color: #5b6472;
                    white-space: nowrap;
                }

                .am td {
                    padding: 9px;
                    border: 0;
                    border-bottom: 1px solid #eef0f4;
                    vertical-align: middle;
                }

                .am .num {
                    text-align: right;
                    font-variant-numeric: tabular-nums;
                    white-space: nowrap;
                }

                .am td .am-in {
                    max-width: 170px;
                    text-align: right;
                }

                .am .neg {
                    color: #e11d48;
                    font-weight: 700;
                }

                .am-side {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                    padding: 14px;
                    border-radius: 12px;
                    background: #f6f7fb;
                }

                .am-sum {
                    display: flex;
                    justify-content: space-between;
                    gap: 12px;
                    font-size: 12.5px;
                }

                .am-sum b {
                    font-variant-numeric: tabular-nums;
                }

                .am-sum.big {
                    padding-top: 8px;
                    border-top: 1px solid #d9dee7;
                    font-size: 15px;
                }

                .am-side label {
                    margin: 0;
                    font-size: 12px;
                    font-weight: 600;
                }

                .am .am-side textarea.am-in {
                    height: 76px;
                    padding: 8px 11px;
                    resize: vertical;
                }

                .am-acts {
                    display: flex;
                    gap: 8px;
                }

                .am-acts .am-btn {
                    flex: 1;
                }

                .am-empty td {
                    padding: 12px 9px;
                    color: #8b95a7;
                }

                .am-chip {
                    display: inline-block;
                    padding: 2px 9px;
                    border-radius: 99px;
                    background: #fef3c7;
                    color: #92400e;
                    font-size: 11.5px;
                    font-weight: 600;
                    white-space: nowrap;
                }

                .am-why {
                    min-width: 180px;
                    overflow-wrap: anywhere;
                }

                @media screen and (max-width: 991.98px) {
                    .am-body {
                        grid-template-columns: minmax(0, 1fr);
                    }

                    .am .am-in {
                        height: 42px;
                        font-size: 16px;
                    }

                    .am .am-btn {
                        height: 42px;
                    }

                    .am-list table,
                    .am-list tbody {
                        display: block;
                    }

                    .am-list thead {
                        display: none;
                    }

                    .am-list tbody tr {
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 9px 12px;
                        margin: 10px;
                        padding: 12px;
                        border: 1px solid var(--line);
                        border-radius: 12px;
                    }

                    .am-list tbody td {
                        display: block;
                        min-width: 0;
                        padding: 0;
                        border: 0;
                        text-align: left !important;
                        white-space: normal;
                    }

                    .am-list tbody td::before {
                        content: attr(data-label);
                        display: block;
                        font-size: 10.5px;
                        color: var(--mut);
                    }

                    .am-list td.am-why {
                        grid-column: 1/-1;
                    }

                    .am-list .am-empty td {
                        grid-column: 1/-1;
                    }

                    .am-list .am-empty td::before {
                        display: none;
                    }
                }

                @media screen and (max-width: 575.98px) {
                    .am-open>div:first-child {
                        width: 100%;
                    }

                    .am .am-job {
                        width: 100%;
                    }

                    .am-open>.am-btn {
                        width: 100%;
                    }

                    .am-body {
                        padding: 12px;
                    }

                    .am-edit thead {
                        display: none;
                    }

                    .am-edit table,
                    .am-edit tbody,
                    .am-edit tr {
                        display: block;
                    }

                    .am-edit tr {
                        display: grid;
                        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                        align-items: center;
                        gap: 4px 10px;
                        padding: 10px 0;
                        border-bottom: 1px solid var(--line);
                    }

                    .am-edit td {
                        display: block;
                        padding: 0;
                        border: 0;
                        white-space: normal;
                    }

                    .am-edit td:first-child {
                        font-weight: 700;
                    }

                    .am-edit td .am-in {
                        max-width: none;
                    }

                    .am-edit td[data-label]::before {
                        content: attr(data-label) ": ";
                        color: var(--mut);
                        font-size: 11px;
                    }
                }

                @media print {

                    .am-open,
                    .am-editor {
                        display: none !important;
                    }
                }
            </style>
            <div class="am">
                <div class="am-card am-open no-print">
                    <div>
                        <input class="am-in am-job" id="amJob" inputmode="numeric" placeholder="Job No"
                            aria-label="Job number" list="amJobs" autocomplete="off" />
                    </div>
                    <datalist id="amJobs"></datalist>
                    <button type="button" class="am-btn" id="amOpen">
                        Open budget
                    </button>
                    <p class="am-msg" id="amMsg" role="status"></p>
                    <div class="am-hint" id="amHint"><span>Approved jobs:</span></div>
                </div>

                <section class="am-card am-editor" id="amEditor" hidden>
                    <div class="am-head">
                        <h3 id="amTitle"></h3>
                        <small id="amSub"></small>
                    </div>
                    <div class="am-body">
                        <div class="am-edit">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Cost head</th>
                                        <th class="num">Approved</th>
                                        <th class="num">New amount</th>
                                        <th class="num">Change</th>
                                    </tr>
                                </thead>
                                <tbody id="amCosts"></tbody>
                            </table>
                        </div>
                        <div class="am-side">
                            <div class="am-sum">
                                <span>GMT value</span><b id="amGmt"></b>
                            </div>
                            <div class="am-sum">
                                <span>Approved total</span><b id="amOld"></b>
                            </div>
                            <div class="am-sum big">
                                <span>New total</span><b id="amNew"></b>
                            </div>
                            <div class="am-sum">
                                <span>New margin</span><b id="amMargin"></b>
                            </div>
                            <label for="amWhy">Why is it changing?</label>
                            <textarea class="am-in" id="amWhy" maxlength="200" placeholder="e.g. Fabric price increased by supplier"></textarea>
                            <div class="am-acts">
                                <button type="button" class="am-btn alt" id="amCancel">
                                    Cancel
                                </button>
                                <button type="button" class="am-btn" id="amSave" disabled>
                                    Save amendment
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="am-card am-list">
                    <div class="am-head">
                        <h3>Amendments</h3>
                        <small id="amCount"></small>
                    </div>
                    <div class="am-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Job No</th>
                                    <th>Amendment</th>
                                    <th>Date</th>
                                    <th>Why</th>
                                    <th class="num">Approved total</th>
                                    <th class="num">New total</th>
                                    <th class="num">New margin</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="amList"></tbody>
                        </table>
                    </div>
                </section>
            </div>
            <script>
                (function() {
                    "use strict";
                    /* ---------- static data (same budgets as Budget Register) ---------- */
                    var BUDGETS = [{
                            id: "18080001",
                            job: "1887012",
                            buyer: "TERRANOVA",
                            style: "CAKU51065PMED",
                            step: 1.0,
                            qty: 30000.0,
                            gmt: 110000.0,
                            budget: 0.0,
                            cm: 0.0,
                            surplus: 110000.0,
                        },
                        {
                            id: "18090001",
                            job: "1888004",
                            buyer: "GPA",
                            style: "WI19M_ARKITECT_SHIRT02",
                            step: 1.0,
                            qty: 30000.0,
                            gmt: 90100.0,
                            budget: 91700.0,
                            cm: 0.0,
                            surplus: -1600.0,
                        },
                        {
                            id: "18090002",
                            job: "1887013",
                            buyer: "TERRANOVA",
                            style: "CABU50439P19",
                            step: 2.0,
                            qty: 15000.0,
                            gmt: 35000.0,
                            budget: 120050.0,
                            cm: 50000.0,
                            surplus: -136372.0,
                        },
                        {
                            id: "18090003",
                            job: "1823004",
                            buyer: "BEST AND LESS PTY LIMITED",
                            style: "MW19200",
                            step: 5.0,
                            qty: 44757.0,
                            gmt: 158887.35,
                            budget: 94259.55,
                            cm: 64450.08,
                            surplus: 177.72,
                        },
                        {
                            id: "18090004",
                            job: "1881008",
                            buyer: "SPRING FIELD",
                            style: "5CA061",
                            step: 1.0,
                            qty: 19158.0,
                            gmt: 1.0,
                            budget: 0.0,
                            cm: 0.0,
                            surplus: 1.0,
                        },
                        {
                            id: "18090005",
                            job: "1881008",
                            buyer: "SPRING FIELD",
                            style: "5CA061",
                            step: 1.0,
                            qty: 19158.0,
                            gmt: 1.0,
                            budget: 49308.03,
                            cm: 19158.0,
                            surplus: -68465.03,
                        },
                        {
                            id: "18090006",
                            job: "1814005",
                            buyer: "AEQUO- TEX S.L",
                            style: "820938",
                            step: 5.0,
                            qty: 72644.0,
                            gmt: 212846.92,
                            budget: 123884.48,
                            cm: 88770.97,
                            surplus: 191.47,
                        },
                        {
                            id: "18090007",
                            job: "1844004",
                            buyer: "JUST GROUP LIMITED",
                            style: "931825",
                            step: 2.0,
                            qty: 10180.0,
                            gmt: 40211.0,
                            budget: 25955.37,
                            cm: 14001.57,
                            surplus: -0.44,
                        },
                        {
                            id: "18090008",
                            job: "1824010",
                            buyer: "PIAZZA ITALIA S.P.A",
                            style: "14919",
                            step: 5.0,
                            qty: 8980.0,
                            gmt: 36728.2,
                            budget: 36657.28,
                            cm: 0.0,
                            surplus: 70.92,
                        },
                        {
                            id: "18090009",
                            job: "1804001",
                            buyer: "WEATHERPROOF",
                            style: "S9-4689",
                            step: 1.0,
                            qty: 4906.0,
                            gmt: 4.3,
                            budget: 17992.31,
                            cm: 3103.49,
                            surplus: -21091.5,
                        },
                        {
                            id: "18090010",
                            job: "1823002",
                            buyer: "BEST AND LESS PTY LIMITED",
                            style: "W19TB025",
                            step: 5.0,
                            qty: 4000.0,
                            gmt: 2.88,
                            budget: 7956.7,
                            cm: 3560.0,
                            surplus: -11513.82,
                        },
                        {
                            id: "18090011",
                            job: "1823003",
                            buyer: "BEST AND LESS PTY LIMITED",
                            style: "w19tb024",
                            step: 5.0,
                            qty: 3008.0,
                            gmt: 7670.4,
                            budget: 3612.48,
                            cm: 4030.72,
                            surplus: 27.2,
                        },
                        {
                            id: "18090012",
                            job: "1806001",
                            buyer: "NONI B GROUP (S.F.G)",
                            style: "W19-002WWTOP",
                            step: 1.0,
                            qty: 11200.0,
                            gmt: 45360.0,
                            budget: 32917.98,
                            cm: 12442.02,
                            surplus: -0.001,
                        },
                        {
                            id: "18090014",
                            job: "1806002",
                            buyer: "NONI B GROUP (S.F.G)",
                            style: "W19-003WWTOP",
                            step: 1.0,
                            qty: 12500.0,
                            gmt: 48125.0,
                            budget: 33572.94,
                            cm: 14552.06,
                            surplus: -0.001,
                        },
                        {
                            id: "18090015",
                            job: "1804002",
                            buyer: "WEATHERPROOF",
                            style: "S9-4640",
                            step: 1.0,
                            qty: 11548.0,
                            gmt: 5.3,
                            budget: 0.0,
                            cm: 0.0,
                            surplus: 5.3,
                        },
                        {
                            id: "18090016",
                            job: "1804003",
                            buyer: "WEATHERPROOF",
                            style: "S9-4697",
                            step: 1.0,
                            qty: 3753.0,
                            gmt: 4.9,
                            budget: 15011.98,
                            cm: 3377.7,
                            surplus: -18384.78,
                        },
                        {
                            id: "18100001",
                            job: "1804002",
                            buyer: "WEATHERPROOF",
                            style: "S9-4640",
                            step: 1.0,
                            qty: 11548.0,
                            gmt: 61204.4,
                            budget: 50478.12,
                            cm: 10739.64,
                            surplus: -13.36,
                        },
                        {
                            id: "18100002",
                            job: "1804004",
                            buyer: "WEATHERPROOF",
                            style: "S9-4621",
                            step: 1.0,
                            qty: 5252.0,
                            gmt: 25734.8,
                            budget: 21538.39,
                            cm: 3466.32,
                            surplus: 730.09,
                        },
                    ];
                    var APPROVED = 5; /* Budget Approved By MANAGEMENT */
                    var list = [],
                        current = null; /* amendments live until the page reloads */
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

                    function round(n) {
                        return Math.round(n * 100) / 100 || 0;
                    }

                    function money(n) {
                        return n.toLocaleString("en-US", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });
                    }

                    function signed(n) {
                        return (n > 0 ? "+" : "") + money(n);
                    }

                    function margin(gmt, total) {
                        return gmt ? money(((gmt - total) / gmt) * 100) + "%" : "—";
                    }

                    function say(text, ok) {
                        $("amMsg").textContent = text;
                        $("amMsg").className = "am-msg" + (ok ? " ok" : "");
                    }

                    function sum(a) {
                        return round(
                            a.reduce(function(s, v) {
                                return s + v;
                            }, 0),
                        );
                    }

                    function openBudget() {
                        var job = $("amJob").value.trim();
                        close();
                        if (!job) {
                            say("Job No লিখুন।");
                            $("amJob").focus();
                            return;
                        }
                        var same = BUDGETS.filter(function(b) {
                            return b.job === job;
                        });
                        if (!same.length) {
                            say("Job No " + job + " এর কোনো budget পাওয়া যায়নি।");
                            return;
                        }
                        var b = same.filter(function(x) {
                            return x.step === APPROVED;
                        })[0];
                        if (!b) {
                            say(
                                "Job No " +
                                job +
                                " এর budget এখনো Management approve করেনি, তাই amendment করা যাবে না।",
                            );
                            return;
                        }
                        if (
                            list.some(function(a) {
                                return a.budgetId === b.id;
                            })
                        ) {
                            say(
                                "Job No " +
                                job +
                                " এর একটি amendment আগে থেকেই approval এর অপেক্ষায় আছে।",
                            );
                            return;
                        }

                        /* commercial = what is left between GMT value, budget, CM and surplus */
                        var extra = round(b.gmt - b.surplus - b.budget - b.cm);
                        var heads = [
                            ["Material, wash & other", b.budget],
                            ["CM cost", b.cm],
                            ["Commercial cost", extra],
                        ];
                        current = {
                            b: b,
                            heads: heads,
                            total: sum(
                                heads.map(function(h) {
                                    return h[1];
                                }),
                            ),
                        };
                        say("");
                        $("amTitle").textContent = "Job No " + b.job + " · " + b.buyer;
                        $("amSub").textContent =
                            "Budget " +
                            b.id +
                            " · Style " +
                            b.style +
                            " · " +
                            b.qty.toLocaleString("en-US") +
                            " pcs";
                        $("amCosts").innerHTML = heads
                            .map(function(h, i) {
                                return (
                                    "<tr><td>" +
                                    h[0] +
                                    '</td><td class="num" data-label="Approved">' +
                                    money(h[1]) +
                                    '</td><td class="num"><input class="am-in" type="number" min="0" step="0.01" data-i="' +
                                    i +
                                    '" value="' +
                                    h[1].toFixed(2) +
                                    '" aria-label="New ' +
                                    h[0] +
                                    '"></td><td class="num" data-label="Change">0.00</td></tr>'
                                );
                            })
                            .join("");
                        $("amGmt").textContent = money(b.gmt);
                        $("amOld").textContent = money(current.total);
                        $("amWhy").value = "";
                        $("amEditor").hidden = false;
                        calc();
                    }

                    function values() {
                        return [].map.call(
                            $("amCosts").querySelectorAll("input"),
                            function(el) {
                                var v = el.value === "" ? NaN : Number(el.value);
                                return v >= 0 ? round(v) : NaN;
                            },
                        );
                    }

                    function calc() {
                        var v = values(),
                            valid = v.every(function(n) {
                                return !isNaN(n);
                            }),
                            changed = false;
                        [].forEach.call($("amCosts").rows, function(tr, i) {
                            var d =
                                valid || !isNaN(v[i]) ?
                                round(v[i] - current.heads[i][1]) :
                                0;
                            if (d) changed = true;
                            tr.cells[3].textContent = isNaN(v[i]) ? "—" : signed(d);
                            tr.cells[3].className = "num" + (d > 0 ? " neg" : "");
                        });
                        var total = valid ? sum(v) : 0,
                            gmt = current.b.gmt;
                        $("amNew").textContent = valid ? money(total) : "—";
                        $("amMargin").textContent = valid ? margin(gmt, total) : "—";
                        $("amMargin").className = valid && total > gmt ? "neg" : "";
                        $("amSave").disabled = !(
                            valid &&
                            changed &&
                            $("amWhy").value.trim()
                        );
                    }

                    function close() {
                        current = null;
                        $("amEditor").hidden = true;
                    }

                    function save() {
                        var total = sum(values()),
                            d = new Date();
                        list.unshift({
                            budgetId: current.b.id,
                            job: current.b.job,
                            no: list.filter(function(a) {
                                return a.job === current.b.job;
                            }).length + 1,
                            date: String(d.getDate()).padStart(2, "0") +
                                "-" +
                                MON[d.getMonth()] +
                                "-" +
                                d.getFullYear(),
                            why: $("amWhy").value.trim(),
                            old: current.total,
                            total: total,
                            margin: margin(current.b.gmt, total),
                            loss: total > current.b.gmt,
                        });
                        say("Amendment save হয়েছে, approval এর অপেক্ষায় আছে।", true);
                        close();
                        $("amJob").value = "";
                        drawList();
                    }

                    function drawList() {
                        $("amCount").textContent = list.length ?
                            list.length + " waiting for approval" :
                            "";
                        $("amList").innerHTML =
                            list
                            .map(function(a) {
                                function td(label, v, c) {
                                    return (
                                        '<td data-label="' +
                                        label +
                                        '"' +
                                        (c ? ' class="' + c + '"' : "") +
                                        ">" +
                                        v +
                                        "</td>"
                                    );
                                }
                                return (
                                    "<tr>" +
                                    td("Job No", "<b>" + a.job + "</b>") +
                                    td("Amendment", "No. " + a.no) +
                                    td("Date", a.date) +
                                    td("Why", esc(a.why), "am-why") +
                                    td("Approved total", money(a.old), "num") +
                                    td("New total", money(a.total), "num") +
                                    td(
                                        "New margin",
                                        a.margin,
                                        "num" + (a.loss ? " neg" : ""),
                                    ) +
                                    td(
                                        "Status",
                                        '<span class="am-chip">Waiting for approval</span>',
                                    ) +
                                    "</tr>"
                                );
                            })
                            .join("") ||
                            '<tr class="am-empty"><td colspan="8">No amendment yet. Write a Job No above and open its approved budget.</td></tr>';
                    }

                    BUDGETS.filter(function(b) {
                        return b.step === APPROVED;
                    }).forEach(function(b) {
                        $("amJobs").appendChild(new Option(b.buyer, b.job));
                        var chip = document.createElement("button");
                        chip.type = "button";
                        chip.className = "am-pick";
                        chip.textContent = b.job;
                        chip.title = b.buyer;
                        chip.onclick = function() {
                            $("amJob").value = b.job;
                            openBudget();
                        };
                        $("amHint").appendChild(chip);
                    });
                    $("amOpen").addEventListener("click", openBudget);
                    $("amJob").addEventListener("keydown", function(e) {
                        if (e.key === "Enter") {
                            e.preventDefault();
                            openBudget();
                        }
                    });
                    $("amCosts").addEventListener("input", calc);
                    $("amWhy").addEventListener("input", calc);
                    $("amCancel").addEventListener("click", function() {
                        close();
                        say("");
                    });
                    $("amSave").addEventListener("click", save);
                    drawList();
                })();
            </script>
        </main>

@endsection

@push('scripts')
@endpush
