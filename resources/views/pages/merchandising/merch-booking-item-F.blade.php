@extends('layouts.app')

@section('title', 'merch-booking-item-F · ST G-ERP')
@section('heading', 'merch-booking-item-F — Floors')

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

                    #fe .flt>* {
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
                    #fe .flt>.dt {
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
                    <div>Head of Merchandising</div>
                    <div>Audit</div>
                    <div>Management</div>
                </div>
            </template>
            <style>
                #fe .kept {
                    border-color: #bfdbfe;
                    background: #eff6ff;
                    color: #1d4ed8;
                    font-weight: 600;
                }

                #fe .st.old {
                    background: #f1f5f9;
                    color: #475569;
                }

                #fe dialog label {
                    display: block;
                    font-size: 12.5px;
                    color: var(--mut);
                }

                #fe dialog select {
                    width: 100%;
                    margin: 8px 0;
                }

                @media (max-width: 767px) {
                    #fe .new>b {
                        flex: 1 1 100%;
                    }

                    #fe .new input,
                    #fe .new select {
                        flex: 1;
                    }
                }
            </style>
            <div id="fe">
                <div class="box no-print">
                    <div class="row new">
                        <b>New booking for Job No</b><input id="feNj" inputmode="numeric" placeholder="e.g. 26531001"
                            aria-label="Job No for new booking" style="width: 130px" /><select id="feNi"
                            aria-label="Booking type">
                            <option>Fabric</option>
                            <option>Accessories</option>
                        </select><button class="btn" type="button" id="feStart">Start</button><button type="button"
                            class="chip kept" id="feClear" hidden>
                            📌 Filter kept · Clear</button><span class="err" id="feErr" role="alert"></span>
                    </div>
                </div>
                <div class="box">
                    <div class="row flt no-print">
                        <select data-f="co" aria-label="Company">
                            <option value="">All companies</option>
                            <option>Shangu Apparels</option>
                            <option>Shangu Knit</option>
                        </select>
                        <select data-f="item" aria-label="Item">
                            <option value="">Fabric + accessories</option>
                            <option selected>Fabric</option>
                            <option>Accessories</option>
                        </select>
                        <select data-f="st" aria-label="Step">
                            <option value="">Every step</option>
                            <option>Draft</option>
                            <option>Confirmed</option>
                            <option>Old system</option>
                        </select>
                        <span class="dt"><input type="date" data-f="from" aria-label="Book date from" /><button
                                type="button" class="today">Today</button></span>
                        <span class="dt"><input type="date" data-f="to" aria-label="Book date to" /><button
                                type="button" class="today">Today</button></span>
                        <input data-f="job" placeholder="Job No" aria-label="Job No" style="width: 110px" />
                        <input data-f="q" placeholder="Booking no, supplier, buyer or PI"
                            aria-label="Booking no, supplier, buyer or PI" style="min-width: 230px" />
                        <button class="btn" type="button" id="feShow">Show</button>
                    </div>
                    <div class="row" style="margin-top: 10px">
                        <span class="err" id="feFe" role="alert"></span><span class="sum"
                            id="feSum"></span>
                    </div>
                    <div class="top no-print" id="feTop">
                        <div></div>
                    </div>
                    <div class="scr" id="feScr">
                        <table>
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <p class="note" style="margin-top: 10px">
                        Shows the latest 1,000 bookings that match. Narrow it with the
                        dates, Job No or search.
                    </p>
                </div>
                <dialog id="feDlg"></dialog>
            </div>
            <script src="../../assets/js/datepicker.js"></script>
            <script src="../../assets/js/date-nav.js"></script>
            <script>
                (function() {
                    function $(i) {
                        return document.getElementById(i);
                    }

                    function all(x) {
                        return [].slice.call(document.querySelectorAll("#fe " + x));
                    }

                    function esc(v) {
                        return String(v).replace(/[&<>"]/g, function(c) {
                            return {
                                "&": "&amp;",
                                "<": "&lt;",
                                ">": "&gt;",
                                '"': "&quot;",
                            } [c];
                        });
                    }

                    function num(v) {
                        return v == null ?
                            "" :
                            v.toLocaleString("en-US", {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2,
                            });
                    }
                    var SIL = "SILBON CLASICO, S.L.U",
                        PB = "PULL & BEAR",
                        MAX = "MAX FASHION",
                        DN = "DE NITTIS MICHELE & C.SAS",
                        SV = "SILVER COMPOSITE TEXTILE MILLS LTD.(UNIT-3,TEXTILE)",
                        JD = "SHANGHAI JINDA GARMENT CO.,LTD.",
                        JY = "JIANGSU YUYIYANG TEXTILE CO., LTD",
                        DE = "DINESH EXPORTS PRIVATE LIMITED",
                        LY = "SHAOXING LYDIA IMPORT AND EXPORT CO.,LTD.";
                    /* booking no, buyer, job, book date, amount, supplier, delivery date, unit */
                    var data = [
                        [
                            "31898",
                            SIL,
                            "26531001",
                            "2026-12-08",
                            4125,
                            SV,
                            "2026-12-31",
                            "VAL",
                        ],
                        [
                            "31897",
                            SIL,
                            "26531001",
                            "2026-12-08",
                            1610,
                            SV,
                            "2026-12-31",
                            "VAL",
                        ],
                        [
                            "31896",
                            "",
                            "26531001",
                            "2026-12-08",
                            null,
                            SV,
                            "2026-12-31",
                            "VAL",
                        ],
                        ["31861", PB, "26390006", "2026-12-06", 1.96, JD, "2026-12-07"],
                        ["31860", PB, "26390006", "2026-12-06", 2.94, JD, "2026-12-06"],
                        ["31859", PB, "26390006", "2026-12-06", 2.94, JD, "2026-12-06"],
                        [
                            "31809",
                            MAX,
                            "26339010",
                            "2026-12-02",
                            7180.95,
                            "RA INTERNATIONAL",
                            "2026-12-10",
                        ],
                        [
                            "31785",
                            DN,
                            "2641001",
                            "2026-11-30",
                            77097,
                            "TESSILQUATTRO SRL",
                            "2026-12-20",
                        ],
                        [
                            "31784",
                            "ATLAS",
                            "26302012",
                            "2026-11-30",
                            42780,
                            JY,
                            "2026-12-20",
                        ],
                        [
                            "31782",
                            "ATLAS",
                            "26302007",
                            "2026-11-30",
                            4686,
                            JY,
                            "2026-12-20",
                        ],
                        [
                            "31781",
                            DN,
                            "2541009",
                            "2026-11-30",
                            25740,
                            "NANTONG FENGLAN TEXTILE CO. LTD",
                            "2026-12-24",
                        ],
                        [
                            "31715",
                            "SOL CO.",
                            "26416002",
                            "2026-11-26",
                            817.74,
                            "SUZHOU CITY JINRONG IMPORT AND EXPORT CO., LTD.",
                            "2026-11-30",
                        ],
                        [
                            "31596",
                            MAX,
                            "26339006",
                            "2026-11-21",
                            19836,
                            DE,
                            "2026-11-30",
                        ],
                        [
                            "31594",
                            MAX,
                            "26339008",
                            "2026-11-21",
                            3680.5,
                            DE,
                            "2026-11-25",
                        ],
                        [
                            "31593",
                            MAX,
                            "26339009",
                            "2026-11-21",
                            7278.9,
                            DE,
                            "2026-12-05",
                        ],
                        [
                            "31592",
                            MAX,
                            "26339011",
                            "2026-11-21",
                            5850,
                            DE,
                            "2026-11-28",
                        ],
                        [
                            "31582",
                            "TAKKO",
                            "1913017",
                            "2026-11-19",
                            41565,
                            LY,
                            "2026-12-10",
                        ],
                        [
                            "31581",
                            "TAKKO",
                            "1913018",
                            "2026-11-19",
                            40950,
                            LY,
                            "2026-12-10",
                        ],
                    ].map(function(r) {
                        var u = r[7] || "FKCL";
                        return {
                            no: r[0],
                            st: "Old system",
                            item: "Fabric",
                            buyer: r[1],
                            job: r[2],
                            desc: "",
                            date: r[3],
                            amt: r[4],
                            cur: "US Dollar",
                            sup: r[5],
                            del: r[6],
                            unit: u,
                            place: u,
                            merchant: "",
                            mode: "",
                            term: "",
                            pi: "",
                            recv: "",
                            co: "Shangu Apparels",
                        };
                    });
                    var K = [
                        "no",
                        "st",
                        "item",
                        "buyer",
                        "job",
                        "desc",
                        "date",
                        "amt",
                        "cur",
                        "sup",
                        "del",
                        "unit",
                        "place",
                        "merchant",
                        "mode",
                        "term",
                        "pi",
                        "recv",
                    ];
                    var H = [
                        "Booking No",
                        "Status",
                        "Item",
                        "Buyer",
                        "Job No",
                        "Booking Desc",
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
                        "PI No",
                        "Receive",
                    ];
                    var fields = all("[data-f]"),
                        initial = fields.map(function(e) {
                            return e.value;
                        }),
                        f = {},
                        list = [],
                        sort = "",
                        dir = 1,
                        KEY = "fe-booking-filter";
                    var dlg = $("feDlg"),
                        head = document.querySelector("#fe thead tr"),
                        body = document.querySelector("#fe tbody"),
                        scr = $("feScr"),
                        top_ = $("feTop");

                    function text(o, k) {
                        return k === "amt" ? num(o.amt) : o[k];
                    }

                    function badge(v) {
                        return (
                            '<span class="st' +
                            (v === "Old system" ? " old" : v === "Draft" ? " new" : "") +
                            '">' +
                            v +
                            "</span>"
                        );
                    }
                    head.innerHTML = H.map(function(h, i) {
                        return (
                            '<th tabindex="0" data-k="' +
                            K[i] +
                            '"' +
                            (K[i] === "amt" ? ' class="n"' : "") +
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
                        function has(v, x) {
                            return !x || v.toLowerCase().indexOf(x.toLowerCase()) > -1;
                        }
                        list = data.filter(function(o) {
                            return (
                                (!f.co || o.co === f.co) &&
                                (!f.item || o.item === f.item) &&
                                (!f.st || o.st === f.st) &&
                                (!f.from || o.date >= f.from) &&
                                (!f.to || o.date <= f.to) &&
                                has(o.job, f.job) &&
                                has([o.no, o.sup, o.buyer, o.pi].join(" "), f.q)
                            );
                        });
                        if (sort)
                            list.sort(function(a, b) {
                                var x = a[sort],
                                    y = b[sort];
                                return (
                                    dir *
                                    (sort === "amt" ?
                                        (x || 0) - (y || 0) :
                                        x.localeCompare(y, undefined, {
                                            numeric: true
                                        }))
                                );
                            });
                        body.innerHTML =
                            list
                            .map(function(o) {
                                return (
                                    "<tr>" +
                                    K.map(function(k, i) {
                                        var v = esc(text(o, k));
                                        if (k === "no")
                                            v =
                                            '<a class="job" tabindex="0" data-no="' +
                                            v +
                                            '">' +
                                            v +
                                            "</a>";
                                        if (k === "st") v = badge(o.st);
                                        return (
                                            '<td data-l="' +
                                            H[i] +
                                            '" class="' +
                                            (k === "amt" ?
                                                "n" :
                                                k === "sup" || k === "buyer" || k === "desc" ?
                                                "w" :
                                                "") +
                                            '">' +
                                            (v || "—") +
                                            "</td>"
                                        );
                                    }).join("") +
                                    "</tr>"
                                );
                            })
                            .join("") ||
                            '<tr><td class="none" colspan="18">No booking matches these filters. Change a filter and press Show.</td></tr>';
                        all("th").forEach(function(th) {
                            if (th.dataset.k === sort)
                                th.setAttribute(
                                    "aria-sort",
                                    dir > 0 ? "ascending" : "descending",
                                );
                            else th.removeAttribute("aria-sort");
                        });
                        $("feSum").innerHTML =
                            list.length +
                            " bookings · Total amount <b>" +
                            num(
                                list.reduce(function(t, o) {
                                    return t + (o.amt || 0);
                                }, 0),
                            ) +
                            "</b> US Dollar";
                        fit();
                    }

                    function apply() {
                        fields.forEach(function(e) {
                            f[e.dataset.f] = e.value.trim();
                        });
                        var bad = f.from && f.to && f.from > f.to;
                        $("feFe").textContent = bad ?
                            "From date is after To date." :
                            "";
                        if (bad) return;
                        var changed = fields.some(function(e, i) {
                            return e.value !== initial[i];
                        });
                        try {
                            if (changed) sessionStorage.setItem(KEY, JSON.stringify(f));
                            else sessionStorage.removeItem(KEY);
                        } catch (x) {}
                        $("feClear").hidden = !changed;
                        draw();
                    }

                    function show(html) {
                        dlg.innerHTML = html;
                        dlg.showModal();
                        dlg.querySelector("[data-x]").onclick = function() {
                            dlg.close();
                        };
                    }

                    function detail(no) {
                        var o = data.filter(function(x) {
                            return x.no === no;
                        })[0];
                        show(
                            "<h2>Booking " +
                            esc(no) +
                            "</h2><p>" +
                            K.slice(1)
                            .map(function(k, i) {
                                return (
                                    '<span style="color:var(--mut)">' +
                                    H[i + 1] +
                                    ":</span> " +
                                    esc(text(o, k) || "—")
                                );
                            })
                            .join("<br>") +
                            '</p><div class="row"><button type="button" class="btn" data-x>Close</button></div>',
                        );
                    }

                    function start() {
                        var job = $("feNj").value.trim(),
                            item = $("feNi").value;
                        $("feErr").textContent = /^\d{7,8}$/.test(job) ?
                            "" :
                            "Enter a Job No of 7 or 8 digits.";
                        if ($("feErr").textContent) return;
                        var known = data.filter(function(o) {
                            return o.job === job;
                        })[0];
                        show(
                            "<h2>New " +
                            item.toLowerCase() +
                            " booking · Job " +
                            job +
                            '</h2><label>Supplier<input id="feSup"></label><label>Book amount (US Dollar)<input id="feAmt" type="number" min="0" step="0.01"></label><label>Delivery date<input id="feDel" type="date"></label><div class="err"></div><div class="row"><button type="button" class="chip" data-x>Cancel</button><button type="button" class="btn" data-ok>Save draft</button></div>',
                        );
                        dlg.querySelector("[data-ok]").onclick = function() {
                            var sup = $("feSup").value.trim(),
                                amt = parseFloat($("feAmt").value),
                                del = $("feDel").value,
                                d = new Date();
                            d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                            var today = d.toISOString().slice(0, 10);
                            if (!sup || !(amt > 0) || !del) {
                                dlg.querySelector(".err").textContent =
                                    "Fill in supplier, amount and delivery date.";
                                return;
                            }
                            if (del < today) {
                                dlg.querySelector(".err").textContent =
                                    "Delivery date cannot be before today.";
                                return;
                            }
                            var no = String(
                                Math.max.apply(
                                    null,
                                    data.map(function(o) {
                                        return +o.no;
                                    }),
                                ) + 1,
                            );
                            data.unshift({
                                no: no,
                                st: "Draft",
                                item: item,
                                buyer: known ? known.buyer : "",
                                job: job,
                                desc: "",
                                date: today,
                                amt: amt,
                                cur: "US Dollar",
                                sup: sup,
                                del: del,
                                unit: "",
                                place: "",
                                merchant: "",
                                mode: "",
                                term: "",
                                pi: "",
                                recv: "",
                                co: known ? known.co : "",
                            });
                            dlg.close();
                            reset();
                        };
                    }

                    function reset() {
                        fields.forEach(function(e, i) {
                            e.value = initial[i];
                            e.dispatchEvent(new Event("input", {
                                bubbles: true
                            }));
                        });
                        apply();
                    }
                    $("feStart").onclick = start;
                    $("feNj").onkeydown = function(e) {
                        if (e.key === "Enter") start();
                    };
                    $("feClear").onclick = reset;
                    $("feShow").onclick = apply;
                    fields.forEach(function(e) {
                        e.addEventListener("keydown", function(v) {
                            if (v.key === "Enter") apply();
                        });
                    });
                    all(".today").forEach(function(btn) {
                        btn.onclick = function() {
                            var i = btn.parentNode.querySelector("input[data-f]"),
                                d = new Date();
                            d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
                            i.value = d.toISOString().slice(0, 10);
                            i.dispatchEvent(new Event("input", {
                                bubbles: true
                            }));
                            i.dispatchEvent(new Event("change", {
                                bubbles: true
                            }));
                        };
                    });

                    function sorter(e) {
                        var th = e.target.closest("th");
                        if (!th || (e.type === "keydown" && e.key !== "Enter")) return;
                        dir = sort === th.dataset.k ? -dir : 1;
                        sort = th.dataset.k;
                        draw();
                    }
                    head.onclick = sorter;
                    head.onkeydown = sorter;
                    body.onclick = body.onkeydown = function(e) {
                        var x = e.target.closest("[data-no]");
                        if (x && (e.type === "click" || e.key === "Enter"))
                            detail(x.dataset.no);
                    };
                    top_.onscroll = function() {
                        scr.scrollLeft = top_.scrollLeft;
                    };
                    scr.onscroll = function() {
                        top_.scrollLeft = scr.scrollLeft;
                    };
                    if (window.ResizeObserver) new ResizeObserver(fit).observe(scr);
                    addEventListener("load", function() {
                        var x = $("stExport");
                        if (x)
                            x.onclick = function() {
                                var csv = [H]
                                    .concat(
                                        list.map(function(o) {
                                            return K.map(function(k) {
                                                return text(o, k);
                                            });
                                        }),
                                    )
                                    .map(function(r) {
                                        return r
                                            .map(function(v) {
                                                return '"' + String(v).replace(/"/g, '""') + '"';
                                            })
                                            .join(",");
                                    })
                                    .join("\r\n");
                                var a = document.createElement("a");
                                a.href = URL.createObjectURL(
                                    new Blob(["\ufeff" + csv], {
                                        type: "text/csv"
                                    }),
                                );
                                a.download = "Fabric-Booking.csv";
                                a.click();
                            };
                    });
                    try {
                        var saved = JSON.parse(sessionStorage.getItem(KEY));
                        if (saved)
                            fields.forEach(function(e) {
                                if (saved[e.dataset.f] != null)
                                    e.value = saved[e.dataset.f];
                            });
                    } catch (x) {}
                    apply();
                })();
            </script>
        </main>


@endsection

@push('scripts')
@endpush
