@extends('layouts.app')

@section('title', 'merch-estimation-approve-acc · ST G-ERP')
@section('heading', 'merch-estimation-approve-acc — Floors')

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

            #fe .btn.mini {
                height: 26px;
                padding: 0 10px;
                font-size: 12px;
                border-radius: 7px;
                margin-left: 4px;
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
        <div id="fe">
            <div class="box">
                <div class="row flt no-print">
                    <select data-f="co" aria-label="Company">
                        <option value="">All companies</option>
                        <option>Shangu Apparels</option>
                        <option>Shangu Knit</option>
                    </select>
                    <select data-f="st" aria-label="Step">
                        <option value="">Every step</option>
                        <option selected>2 · Submission</option>
                        <option>Approved by Management</option>
                    </select>
                    <input data-f="buyer" placeholder="Buyer" aria-label="Buyer" />
                    <input data-f="job" placeholder="Job No" aria-label="Job No" style="width: 120px" />
                    <span class="dt"><input type="date" data-f="from" aria-label="From date" /><button
                            type="button" class="today">Today</button></span>
                    <span class="dt"><input type="date" data-f="to" aria-label="To date" /><button type="button"
                            class="today">
                            Today
                        </button></span>
                    <button class="btn" type="button" id="feShow">Filter</button>
                    <button class="btn end" type="button" id="feOk" disabled>
                        Approved by Management
                    </button>
                    <a class="btn" href="merch-estimation-approve-fabric.html">Fabric register</a>
                </div>
                <div class="row" style="margin-top: 10px">
                    <span class="err" id="feErr" role="alert"></span><span class="sum" id="feSum"></span>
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
            </div>
            <p class="note">
                Red = the rate is more than 5% above the budget rate (Approval
                limits): Management writes a note to approve it. — = no budget
                line of the same item to compare.
            </p>
            <dialog id="feDlg"></dialog>
        </div>
        <script src="../../assets/js/datepicker.js"></script>
        <script src="../../assets/js/date-nav.js"></script>
        <script>
            (function() {
                function $(i) {
                    return document.getElementById(i);
                }

                function q(x) {
                    return document.querySelector("#fe " + x);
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

                function num(v, d) {
                    return v == null ?
                        "—" :
                        v.toLocaleString("en-US", {
                            minimumFractionDigits: d || 2,
                            maximumFractionDigits: d || 2,
                        });
                }
                var P = "(TAG) PIAZZA ITALIA S.P.A",
                    SH = "SHANGHAI TEXTILE IMPORT & EXPORT CO. LTD",
                    DP = "DORTHY PERKINS";
                /* buyer, job, style, file, item, description, season, merchant, qty, rate */
                var data = [
                    [
                        P,
                        "26119029",
                        "CORPA066",
                        "326090006",
                        "POLY BAG",
                        "PE Poly With Print. Thickness:9MM",
                        "SUM",
                        "munna",
                        350.53,
                        0.598,
                    ],
                    [
                        "ATLAS",
                        "26302010",
                        "R3114",
                        "326110006",
                        "EMBRODERY",
                        "",
                        "Sum",
                        "osman",
                        507.6,
                        0.4,
                    ],
                    [
                        "PULL&BEAR",
                        "26390006",
                        "3040/502",
                        "326110035",
                        "DRAW CORD (PCS)",
                        "DTM",
                        "Sum",
                        "MONIR46",
                        136578,
                        0.0001,
                    ],
                    [
                        SH,
                        "25285008",
                        "H51011AK62789A1",
                        "326110011",
                        "WAIST BAND TAG",
                        "WAISTBAND ATTACHEMT TAG",
                        "Sum",
                        "RASHED",
                        3276,
                        0.001,
                    ],
                    [
                        SH,
                        "25285008",
                        "H51011AK62789A1",
                        "326110011",
                        "ELASTIC",
                        "4.2 CM 750D ELASTIC BLACK",
                        "Sum",
                        "RASHED",
                        3120,
                        0.07,
                    ],
                    [
                        "SAM'S CLUB",
                        "19108001",
                        "F9-7649SCM",
                        "19030025",
                        "SEWING THREAD",
                        "label attaching",
                        "SUM",
                        "munna",
                        92.61,
                        0.65,
                    ],
                    [
                        DP,
                        "19103024",
                        "BP3996CORE",
                        "19030017",
                        "fabrics form",
                        "fabrics form",
                        "sum",
                        "emran",
                        83.99,
                        1,
                    ],
                    [
                        DP,
                        "19103024",
                        "BP3996CORE",
                        "19030017",
                        "LOG TAG PIN",
                        "gun tag pin. meas: 75 mm. color: white",
                        "sum",
                        "emran",
                        2.01,
                        null,
                    ],
                    [
                        DP,
                        "19103024",
                        "BP3996CORE",
                        "19030017",
                        "BARCODE STICKER",
                        "CODE: ZLDP",
                        "sum",
                        "emran",
                        10945.67,
                        0.0111,
                    ],
                    [
                        DP,
                        "19103024",
                        "BP3996CORE",
                        "19030017",
                        "HANG TAG",
                        "WITH BARCODE. CODE: CE01",
                        "sum",
                        "emran",
                        10954.8,
                        0.0242,
                    ],
                    [
                        "CARRY SP.Z.O.O",
                        "1950012",
                        "BL03J-RANW9",
                        "19030012",
                        "CARTON",
                        "non erp pi",
                        "Win",
                        "emran",
                        912,
                        1.41,
                    ],
                    [
                        "AEROPOSTALE",
                        "19102001",
                        "5341",
                        "19020002",
                        "TAG PIN",
                        "AS PER THE AERO APPD",
                        "SUM",
                        "mahbubul",
                        1.74,
                        0.0001,
                    ],
                ].map(function(r, i) {
                    return {
                        id: i + 1,
                        buyer: r[0],
                        job: r[1],
                        style: r[2],
                        file: r[3],
                        item: r[4],
                        desc: r[5],
                        season: r[6],
                        dept: "",
                        merchant: r[7],
                        qty: r[8],
                        budget: null,
                        rate: r[9],
                        date: i < 6 ? "2026-12-28" : "2026-12-22",
                        co: "Shangu Apparels",
                        st: "2 · Submission",
                        note: "",
                    };
                });
                var H = [
                    "Buyer",
                    "Job No",
                    "Style",
                    "File No",
                    "Item Name",
                    "Description",
                    "Season",
                    "Buyer Dept Name",
                    "Merchant",
                    "Required Qty",
                    "Budget Rate",
                    "Rate",
                    "Above Budget",
                    "Value",
                    "Edit",
                    "Approve Status",
                ];
                var f = {},
                    ticked = {},
                    list = [],
                    sort = -1,
                    dir = 1,
                    dlg = $("feDlg"),
                    head = q("thead tr"),
                    body = q("tbody"),
                    scr = $("feScr"),
                    top_ = $("feTop");

                function above(o) {
                    return o.budget ? (o.rate / o.budget - 1) * 100 : null;
                }

                function over(o) {
                    return above(o) > 5;
                }

                function open_(o) {
                    return o.st !== "Approved by Management";
                }

                function label(o) {
                    return open_(o) ? "Submission" : o.st;
                }

                function cells(o) {
                    var p = above(o);
                    return [
                        o.buyer,
                        o.job,
                        o.style,
                        o.file,
                        o.item,
                        o.desc,
                        o.season,
                        o.dept,
                        o.merchant,
                        num(o.qty),
                        num(o.budget, 4),
                        o.rate == null ? "" : num(o.rate, 4),
                        p == null ? "" : p.toFixed(1) + "%",
                        num(o.qty * (o.rate || 0)),
                        "",
                        label(o),
                    ];
                }
                var raw = [
                    "buyer",
                    "job",
                    "style",
                    "file",
                    "item",
                    "desc",
                    "season",
                    "dept",
                    "merchant",
                    "qty",
                    "budget",
                    "rate",
                ];

                function val(o, i) {
                    return i < 12 ?
                        o[raw[i]] || "" :
                        i === 12 ?
                        above(o) || 0 :
                        i === 13 ?
                        o.qty * (o.rate || 0) :
                        label(o);
                }
                head.innerHTML =
                    '<th><input type="checkbox" id="feAll" aria-label="Tick all rows"></th>' +
                    H.map(function(h, i) {
                        return '<th tabindex="0" data-i="' + i + '">' + h + "</th>";
                    }).join("");

                function draw() {
                    function has(v, x) {
                        return !x || v.toLowerCase().indexOf(x.toLowerCase()) > -1;
                    }
                    list = data.filter(function(o) {
                        return (
                            (!f.co || o.co === f.co) &&
                            (!f.st || o.st === f.st) &&
                            has(o.buyer, f.buyer) &&
                            has(o.job, f.job) &&
                            (!f.from || o.date >= f.from) &&
                            (!f.to || o.date <= f.to)
                        );
                    });
                    if (sort > -1)
                        list.sort(function(a, b) {
                            var x = val(a, sort),
                                y = val(b, sort);
                            return (
                                dir *
                                (typeof x === "number" && typeof y === "number" ?
                                    x - y :
                                    String(x).localeCompare(String(y), undefined, {
                                        numeric: true,
                                    }))
                            );
                        });
                    body.innerHTML =
                        list
                        .map(function(o) {
                            return (
                                '<tr data-id="' +
                                o.id +
                                '" class="' +
                                (ticked[o.id] ? "sel" : "") +
                                '"><td data-l="Select">' +
                                (open_(o) ?
                                    '<input type="checkbox" aria-label="Tick job ' +
                                    o.job +
                                    '"' +
                                    (ticked[o.id] ? " checked" : "") +
                                    ">" :
                                    "✓") +
                                "</td>" +
                                cells(o)
                                .map(function(v, i) {
                                    var h = esc(v),
                                        c =
                                        i >= 9 && i <= 13 ?
                                        "n" :
                                        i === 0 || i === 2 || i === 5 ?
                                        "w" :
                                        "";
                                    if (i === 1) h = '<b class="job">' + h + "</b>";
                                    if (i === 11) {
                                        if (over(o)) c += " over";
                                        if (open_(o))
                                            h +=
                                            ' <button type="button" class="btn mini" data-edit>Change</button>';
                                    }
                                    if (i === 14)
                                        h =
                                        '<button type="button" class="chip" data-open>Open</button>';
                                    if (i === 15)
                                        h =
                                        '<span class="st' +
                                        (open_(o) ? " new" : "") +
                                        '">' +
                                        h +
                                        "</span>";
                                    return (
                                        '<td data-l="' +
                                        H[i] +
                                        '" class="' +
                                        c +
                                        '">' +
                                        (h || "—") +
                                        "</td>"
                                    );
                                })
                                .join("") +
                                "</tr>"
                            );
                        })
                        .join("") ||
                        '<tr><td class="none" colspan="17">No accessory estimation matches these filters. Change a filter and press Filter.</td></tr>';
                    all("th[data-i]").forEach(function(th) {
                        if (+th.dataset.i === sort)
                            th.setAttribute(
                                "aria-sort",
                                dir > 0 ? "ascending" : "descending",
                            );
                        else th.removeAttribute("aria-sort");
                    });
                    var can = list.filter(open_),
                        n = can.filter(function(o) {
                            return ticked[o.id];
                        }).length;
                    $("feAll").checked = n > 0 && n === can.length;
                    $("feAll").indeterminate = n > 0 && n < can.length;
                    $("feAll").disabled = !can.length;
                    $("feOk").disabled = !n;
                    $("feSum").innerHTML =
                        list.length +
                        " lines · " +
                        n +
                        " ticked · Total value <b>" +
                        num(
                            list.reduce(function(t, o) {
                                return t + o.qty * (o.rate || 0);
                            }, 0),
                        ) +
                        "</b>";
                    var t = scr.firstElementChild;
                    top_.firstElementChild.style.width = t.scrollWidth + "px";
                    top_.style.visibility =
                        t.scrollWidth > scr.clientWidth ? "visible" : "hidden";
                }

                function apply() {
                    all("[data-f]").forEach(function(e) {
                        f[e.dataset.f] = e.value.trim();
                    });
                    var bad = f.from && f.to && f.from > f.to;
                    $("feErr").textContent = bad ?
                        "From date is after To date." :
                        "";
                    if (bad) return;
                    ticked = {};
                    draw();
                }

                function modal(title, inner, ok, fn) {
                    dlg.innerHTML =
                        "<h2>" +
                        title +
                        "</h2>" +
                        inner +
                        '<div class="err"></div><div class="row"><button type="button" class="chip" data-x>Cancel</button><button type="button" class="btn" data-ok>' +
                        ok +
                        "</button></div>";
                    dlg.querySelector("[data-x]").onclick = function() {
                        dlg.close();
                    };
                    dlg.querySelector("[data-ok]").onclick = function() {
                        var e = fn();
                        if (e) dlg.querySelector(".err").textContent = e;
                        else {
                            dlg.close();
                            draw();
                        }
                    };
                    dlg.showModal();
                }
                $("feOk").onclick = function() {
                    var sel = list.filter(function(o) {
                            return ticked[o.id];
                        }),
                        need = sel.some(over);
                    modal(
                        "Approve " + sel.length + " estimation line(s)?",
                        "<p>Job No: " +
                        sel
                        .map(function(o) {
                            return o.job;
                        })
                        .join(", ") +
                        "</p>" +
                        (need ?
                            '<textarea id="feNote" placeholder="Note for rate above budget" aria-label="Approval note"></textarea>' :
                            ""),
                        "Approve",
                        function() {
                            var none = sel.filter(function(o) {
                                return !(o.rate > 0);
                            });
                            if (none.length)
                                return (
                                    "Set a rate first: " +
                                    none
                                    .map(function(o) {
                                        return o.item;
                                    })
                                    .join(", ")
                                );
                            var note = need ? $("feNote").value.trim() : "";
                            if (need && !note)
                                return "Write a note to approve a rate above budget.";
                            sel.forEach(function(o) {
                                o.st = "Approved by Management";
                                o.note = note;
                            });
                            ticked = {};
                        },
                    );
                };
                body.onclick = function(e) {
                    var tr = e.target.closest("tr[data-id]");
                    if (!tr) return;
                    var o = data.filter(function(x) {
                        return x.id == tr.dataset.id;
                    })[0];
                    if (e.target.type === "checkbox") {
                        ticked[o.id] = e.target.checked;
                        draw();
                    }
                    if (e.target.closest("[data-open]")) {
                        dlg.innerHTML =
                            "<h2>" +
                            esc(o.item) +
                            " · Job " +
                            o.job +
                            "</h2><p>" + [
                                o.buyer,
                                "Style: " + o.style,
                                "File No: " + o.file,
                                o.desc || "No description",
                                "Merchant: " + o.merchant,
                                "Required: " + num(o.qty),
                                "Rate: " + num(o.rate, 4),
                                "Value: " + num(o.qty * (o.rate || 0)),
                                "Status: " + label(o),
                            ]
                            .concat(o.note ? ["Note: " + o.note] : [])
                            .map(esc)
                            .join("<br>") +
                            '</p><div class="row"><button type="button" class="btn" data-x>Close</button></div>';
                        dlg.querySelector("[data-x]").onclick = function() {
                            dlg.close();
                        };
                        dlg.showModal();
                    }
                    if (e.target.closest("[data-edit]"))
                        modal(
                            "Change rate · " + esc(o.item) + " · Job " + o.job,
                            '<input id="feRate" type="number" min="0" step="0.0001" value="' +
                            (o.rate == null ? "" : o.rate) +
                            '" aria-label="Rate">',
                            "Save rate",
                            function() {
                                var r = parseFloat($("feRate").value);
                                if (!(r > 0)) return "Enter a rate greater than 0.";
                                o.rate = r;
                            },
                        );
                };
                $("feAll").onclick = function() {
                    var on = this.checked;
                    list.filter(open_).forEach(function(o) {
                        ticked[o.id] = on;
                    });
                    draw();
                };

                function sorter(e) {
                    var th = e.target.closest("th[data-i]");
                    if (!th || (e.type === "keydown" && e.key !== "Enter")) return;
                    dir = sort === +th.dataset.i ? -dir : 1;
                    sort = +th.dataset.i;
                    draw();
                }
                head.addEventListener("click", sorter);
                head.addEventListener("keydown", sorter);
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
                all("[data-f]").forEach(function(e) {
                    e.addEventListener("keydown", function(v) {
                        if (v.key === "Enter") apply();
                    });
                });
                $("feShow").onclick = apply;
                top_.onscroll = function() {
                    scr.scrollLeft = top_.scrollLeft;
                };
                scr.onscroll = function() {
                    top_.scrollLeft = scr.scrollLeft;
                };
                if (window.ResizeObserver)
                    new ResizeObserver(function() {
                        var t = scr.firstElementChild;
                        top_.firstElementChild.style.width = t.scrollWidth + "px";
                    }).observe(scr);
                addEventListener("load", function() {
                    var x = $("stExport");
                    if (x)
                        x.onclick = function() {
                            var keepCol = function(_, i) {
                                return i !== 14;
                            };
                            var csv = [H.filter(keepCol)]
                                .concat(
                                    list.map(function(o) {
                                        return cells(o).filter(keepCol);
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
                            a.download = "Accessories-Estimation-Approve.csv";
                            a.click();
                        };
                });
                apply();
            })();
        </script>
    </main>


@endsection

@push('scripts')
@endpush
