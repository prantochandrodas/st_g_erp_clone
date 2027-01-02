@extends('layouts.app')

@section('title', 'mbudget-est-list · ST G-ERP')
@section('heading', 'mbudget-est-list — Floors')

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
        <div id="fe">
            <div class="box no-print">
                <div class="row">
                    <b>Job No</b><input id="feJob" inputmode="numeric" placeholder="e.g. 26531010"
                        aria-label="Job No to open" style="width: 150px" /><button class="btn" type="button"
                        id="feOpen">Open</button><span class="err" id="feErr" role="alert"></span>
                </div>
            </div>
            <div class="box">
                <div class="row flt no-print">
                    <select data-f="co" aria-label="Company">
                        <option value="">All companies</option>
                        <option>Shangu Apparels</option>
                        <option>Shangu Knit</option>
                    </select>
                    <select data-f="st" aria-label="Step">
                        <option value="">Every step</option>
                        <option>Approved By Management</option>
                        <option>Create Estimation</option>
                    </select>
                    <input data-f="buyer" placeholder="Buyer" aria-label="Buyer" />
                    <input data-f="job" placeholder="Job No" aria-label="Job No" style="width: 120px" />
                    <input data-f="q" placeholder="Fabric code, description or style"
                        aria-label="Fabric code, description or style" style="min-width: 250px" />
                    <button class="btn" type="button" id="feShow">Show</button>
                </div>
                <div class="row chips no-print" style="margin-top: 12px" id="feChips"></div>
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
                <div class="row foot">
                    <span id="feInfo"></span>
                    <div class="row">
                        <select id="feSize" aria-label="Rows per page">
                            <option value="25">25 rows</option>
                            <option value="50">50 rows</option>
                            <option value="10">10 rows</option>
                        </select><button type="button" class="chip" id="fePrev">
                            Previous</button><span id="fePg"></span><button type="button" class="chip"
                            id="feNext">Next</button>
                    </div>
                </div>
            </div>
            <dialog id="feDlg" aria-labelledby="feDt"></dialog>
        </div>
        <script>
            (function() {
                var S = "SILBON CLASICO, S.L.U",
                    D = "DE NITTIS MICHELE & C.SAS",
                    P = "(TAG) PIAZZA ITALIA S.P.A",
                    M = "MARUBENI FASHION LINK, LTD (JAP)";
                var TRI =
                    "75% COTTON 24% POLYESTER 1% CONDUCTIVE FIBER::N/A::N/A::75% Cotton 24% Polyester 1% Conductive fiber::PLAIN WEAVE::N/A::310 GSM",
                    PL =
                    "65%POLYESTER 35%COTTON::45X45/110X76::110X76::Y/D::NILL:: T/C Fil a file::N/A GSM",
                    MF =
                    "100% POLYESTER:: 2/1 70+40D*13::N/A::Plain Weave Microfiber Peach Solid::N/A::SOLID DYED::110 GSM",
                    TC =
                    "TC 65 % POLYESTER 35 % COTTON::110 X 70::45 X 45::Y/D::N/A::TC 65 % POLYESTER 35 % COTTON::N/A GSM",
                    RY =
                    "68% RAYON, 28%NYLON, 4%SPANDEX::2/1 70+40D*13::N/A::TWILL BENGALINE::N/A::N/A::210 GSM",
                    R = "68% RAYON, 28%NYLON, 4%SPANDEX",
                    T = "65TC35CTN11045YD",
                    G = "100% Polyester";
                /* buyer, job, style, code, place, description, qty, unit, value, file, booking */
                var raw = [
                    [
                        S,
                        "26531001",
                        "MENS LS SHIRT.",
                        "10CT8460LA59GSMT",
                        "Shell",
                        "100% COTTON::102*84::60S*60S::100 % BCI COTTON CHECK DOBBY::N/A::SOLID::90 GSM",
                        2300.23,
                        "METER",
                        5597.15,
                        "226120001",
                        "31898",
                    ],
                    [
                        D,
                        "2641002",
                        "237. TRIVALENT JACKET- MARCH 2027",
                        "75PONOW571GSMT1",
                        "Shell",
                        TRI,
                        6403,
                        "METER",
                        29773.95,
                        "326110039",
                        "31785",
                    ],
                    [
                        D,
                        "2641001",
                        "235. TRIVALENT TROUSER- MARCH 2027",
                        "75PONOW571GSMT1",
                        "Shell",
                        TRI,
                        10181.4,
                        "METER",
                        47343.51,
                        "326110038",
                        "31785",
                    ],
                    [
                        D,
                        "2641001",
                        "235. TRIVALENT TROUSER- MARCH 2027",
                        "POL50SD01",
                        "Pocketing",
                        "100% POLYESTER::135X75/50D+50+X75D::50::S/D::POPLIN::100% POLYESTER S/D::130 GSM",
                        2556,
                        "Yds",
                        1150.2,
                        "326110038",
                        "",
                    ],
                    [
                        P,
                        "26119003",
                        "CA167",
                        "52PYSTNA80KS",
                        "Shell",
                        "52% POLYESTER 48% COTTON::N/A::N/A::52% Polyester 48% Cotton::N/A::N/A::205 GSM",
                        24200.72,
                        "Kg",
                        27830.83,
                        "326110034",
                        "",
                    ],
                    [
                        P,
                        "26119002",
                        "CA166",
                        "TC110SD001",
                        "Contrast-1",
                        "TC 65% POLYESTER 35% COTTON::110X76::45X45::S/D::POPLIN::TC 65% POLYESTER 35% COTTON::",
                        1042.44,
                        "Yds",
                        1073.71,
                        "326110033",
                        "",
                    ],
                    [
                        P,
                        "26119002",
                        "CA166",
                        "65PL35CTYD0001",
                        "Shell",
                        PL,
                        40279.79,
                        "Yds",
                        41488.18,
                        "326110033",
                        "",
                    ],
                    [
                        P,
                        "26119001",
                        "CA162",
                        "65PL35CTYD0001",
                        "Shell",
                        PL,
                        40780.16,
                        "Yds",
                        42003.56,
                        "326110030",
                        "",
                    ],
                    [
                        M,
                        "26500008",
                        "27M-CSG 206 - GIRLS SHORT PANT (140-160)",
                        G,
                        "Shell",
                        MF,
                        1325.63,
                        "Yds",
                        835.15,
                        "326110005",
                        "31533",
                    ],
                    [
                        M,
                        "26500007",
                        "27M-CTG 203 -GIRLS SHORT PANT (100-120)",
                        T,
                        "Pocketing",
                        TC,
                        1611,
                        "Yds",
                        805.5,
                        "326110004",
                        "",
                        1,
                    ],
                    [
                        M,
                        "26500007",
                        "27M-CTG 203 -GIRLS SHORT PANT (100-120)",
                        G,
                        "Shell",
                        MF,
                        3976.88,
                        "Yds",
                        2505.43,
                        "326110004",
                        "31538",
                    ],
                    [
                        M,
                        "26500006",
                        "MD7MC27302 - BOYS SHORT PANT (100-130)",
                        T,
                        "Pocketing",
                        TC,
                        4305.6,
                        "Yds",
                        2152.8,
                        "326100017",
                        "",
                        1,
                    ],
                    [
                        M,
                        "26500006",
                        "MD7MC27302 - BOYS SHORT PANT (100-130)",
                        G,
                        "Shell",
                        MF,
                        10046.4,
                        "Yds",
                        6329.23,
                        "326100017",
                        "31534",
                    ],
                    [
                        M,
                        "26500005",
                        "MD7MC57302 - BOYS SHORT PANT (140-160)",
                        T,
                        "Pocketing",
                        TC,
                        2459.2,
                        "Yds",
                        1229.6,
                        "326100018",
                        "",
                        1,
                    ],
                    [
                        M,
                        "26500005",
                        "MD7MC57302 - BOYS SHORT PANT (140-160)",
                        G,
                        "Shell",
                        MF,
                        5658.83,
                        "Yds",
                        3565.06,
                        "326100018",
                        "31535",
                    ],
                    [
                        M,
                        "26500004",
                        "CRP27N27301 - BOYS LONG PANT (100-130)",
                        R,
                        "Shell",
                        RY,
                        25640,
                        "Yds",
                        41793.2,
                        "326100013",
                        "31185",
                    ],
                    [
                        M,
                        "26500004",
                        "CRP27N27301 - BOYS LONG PANT (100-130)",
                        R,
                        "Shell",
                        RY,
                        2424,
                        "Yds",
                        3951.12,
                        "326100013",
                        "31528",
                    ],
                    [
                        M,
                        "26500003",
                        "CRP27N28301 - GIRLS LONG PANT (110-130)",
                        R,
                        "Shell",
                        RY,
                        8640,
                        "Yds",
                        14083.2,
                        "326100015",
                        "31187",
                    ],
                ];
                var K = [
                    "buyer",
                    "job",
                    "style",
                    "code",
                    "place",
                    "desc",
                    "color",
                    "qty",
                    "unit",
                    "value",
                    "file",
                    "book",
                    "st",
                ];
                var H = [
                    "Buyer",
                    "Job No",
                    "Style",
                    "Fab Code",
                    "Used Place",
                    "Fab Description",
                    "Color",
                    "Required Qty",
                    "Unit",
                    "Value",
                    "File No",
                    "Booking",
                    "Approve Status",
                ];
                var data = raw.map(function(r) {
                    return {
                        buyer: r[0],
                        job: r[1],
                        style: r[2],
                        code: r[3],
                        place: r[4],
                        desc: r[5],
                        color: "",
                        qty: r[6],
                        unit: r[7],
                        value: r[8],
                        file: r[9],
                        book: r[10],
                        st: r[11] ? "Create Estimation" : "Approved By Management",
                        co: r[0] === M ? "Shangu Knit" : "Shangu Apparels",
                    };
                });

                function $(i) {
                    return document.getElementById(i);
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
                    return v.toLocaleString("en-US", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                }

                function text(o, k) {
                    return k === "qty" || k === "value" ? num(o[k]) : o[k];
                }

                function badge(v) {
                    return (
                        '<span class="st' +
                        (v === "Create Estimation" ? " new" : "") +
                        '">' +
                        v +
                        "</span>"
                    );
                }
                var f = {},
                    sort = "",
                    dir = 1,
                    page = 1,
                    size = 25,
                    list = data,
                    all = false;
                var fields = [].slice.call(
                        document.querySelectorAll("#fe [data-f]"),
                    ),
                    head = document.querySelector("#fe thead tr"),
                    body = document.querySelector("#fe tbody"),
                    scr = $("feScr"),
                    top_ = $("feTop"),
                    dlg = $("feDlg");
                head.innerHTML = H.map(function(h, i) {
                    return (
                        '<th tabindex="0" data-k="' +
                        K[i] +
                        '"' +
                        (K[i] === "qty" || K[i] === "value" ? ' class="n"' : "") +
                        ">" +
                        h +
                        "</th>"
                    );
                }).join("");

                function match(o, skip) {
                    function has(v, q) {
                        return !q || v.toLowerCase().indexOf(q.toLowerCase()) > -1;
                    }
                    return (
                        (!f.co || o.co === f.co) &&
                        (skip || !f.st || o.st === f.st) &&
                        has(o.buyer, f.buyer) &&
                        has(o.job, f.job) &&
                        has(o.code + " " + o.desc + " " + o.style, f.q)
                    );
                }

                function draw() {
                    list = data.filter(function(o) {
                        return match(o);
                    });
                    if (sort)
                        list.sort(function(a, b) {
                            var x = a[sort],
                                y = b[sort];
                            return (
                                dir *
                                (typeof x === "number" ?
                                    x - y :
                                    x.localeCompare(y, undefined, {
                                        numeric: true
                                    }))
                            );
                        });
                    var pages = Math.max(1, Math.ceil(list.length / size));
                    page = Math.min(page, pages);
                    var rows = all ?
                        list :
                        list.slice((page - 1) * size, page * size);
                    body.innerHTML =
                        rows
                        .map(function(o) {
                            return (
                                "<tr>" +
                                K.map(function(k, i) {
                                    var v = esc(text(o, k));
                                    if (k === "job")
                                        v =
                                        '<a class="job" tabindex="0" data-job="' +
                                        v +
                                        '">' +
                                        v +
                                        "</a>";
                                    if (k === "st") v = badge(o.st);
                                    return (
                                        '<td data-l="' +
                                        H[i] +
                                        '" class="' +
                                        (k === "qty" || k === "value" ?
                                            "n" :
                                            k === "desc" || k === "style" || k === "buyer" ?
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
                        '<tr><td class="none" colspan="13">No fabric line matches these filters. Clear a filter and press Show.</td></tr>';
                    var base = data.filter(function(o) {
                        return match(o, 1);
                    });
                    $("feChips").innerHTML = [
                            ["", "All"],
                            ["Approved By Management", "Approved"],
                            ["Create Estimation", "To estimate"],
                        ]
                        .map(function(c) {
                            var n = base.filter(function(o) {
                                return !c[0] || o.st === c[0];
                            }).length;
                            return (
                                '<button type="button" class="chip' +
                                ((f.st || "") === c[0] ? " on" : "") +
                                '" data-st="' +
                                c[0] +
                                '">' +
                                c[1] +
                                " (" +
                                n +
                                ")</button>"
                            );
                        })
                        .join("") +
                        '<span class="sum">Total value <b>' +
                        num(
                            list.reduce(function(t, o) {
                                return t + o.value;
                            }, 0),
                        ) +
                        "</b></span>";
                    [].forEach.call(head.cells, function(th) {
                        if (th.dataset.k === sort)
                            th.setAttribute(
                                "aria-sort",
                                dir > 0 ? "ascending" : "descending",
                            );
                        else th.removeAttribute("aria-sort");
                    });
                    $("feInfo").textContent = list.length ?
                        "Showing " +
                        ((page - 1) * size + 1) +
                        "–" +
                        Math.min(page * size, list.length) +
                        " of " +
                        list.length :
                        "0 lines";
                    $("fePg").textContent = page + " / " + pages;
                    $("fePrev").disabled = page < 2;
                    $("feNext").disabled = page >= pages;
                    fit();
                }

                function fit() {
                    var t = scr.firstElementChild;
                    top_.firstElementChild.style.width = t.scrollWidth + "px";
                    top_.style.visibility =
                        t.scrollWidth > scr.clientWidth ? "visible" : "hidden";
                }

                function apply() {
                    fields.forEach(function(e) {
                        f[e.dataset.f] = e.value.trim();
                    });
                    page = 1;
                    draw();
                }

                function open(job) {
                    var r = data.filter(function(o) {
                        return o.job === job;
                    });
                    $("feErr").textContent = r.length ?
                        "" :
                        job ?
                        "Job No " + job + " was not found." :
                        "Enter a Job No first.";
                    if (!r.length) return;
                    dlg.innerHTML =
                        '<div class="dh"><div><b id="feDt">Job ' +
                        esc(job) +
                        "</b>" +
                        esc(r[0].buyer) +
                        "<br>" +
                        esc(r[0].style) +
                        '</div><button type="button" aria-label="Close">✕</button></div>' +
                        r
                        .map(function(o) {
                            return (
                                '<div class="it"><b>' +
                                esc(o.code) +
                                "</b> · " +
                                o.place +
                                "<p>" +
                                esc(o.desc) +
                                "</p><p>Required " +
                                num(o.qty) +
                                " " +
                                o.unit +
                                " · Value " +
                                num(o.value) +
                                "<br>File " +
                                o.file +
                                " · Booking " +
                                (o.book || "—") +
                                "</p>" +
                                badge(o.st) +
                                "</div>"
                            );
                        })
                        .join("");
                    dlg.showModal();
                }
                fields.forEach(function(e) {
                    e.addEventListener(
                        e.tagName === "SELECT" ? "change" : "keydown",
                        function(v) {
                            if (v.type === "change" || v.key === "Enter") apply();
                        },
                    );
                });
                $("feShow").onclick = apply;
                $("feOpen").onclick = function() {
                    open($("feJob").value.trim());
                };
                $("feJob").onkeydown = function(e) {
                    if (e.key === "Enter") open(this.value.trim());
                };
                $("feChips").onclick = function(e) {
                    var c = e.target.closest("[data-st]");
                    if (!c) return;
                    document.querySelector("#fe [data-f=st]").value = c.dataset.st;
                    apply();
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
                body.onclick = body.onkeydown = function(e) {
                    var a = e.target.closest("[data-job]");
                    if (a && (e.type === "click" || e.key === "Enter"))
                        open(a.dataset.job);
                };
                dlg.onclick = function(e) {
                    if (e.target === dlg || e.target.closest(".dh button"))
                        dlg.close();
                };
                $("fePrev").onclick = function() {
                    page--;
                    draw();
                };
                $("feNext").onclick = function() {
                    page++;
                    draw();
                };
                $("feSize").onchange = function() {
                    size = +this.value;
                    page = 1;
                    draw();
                };
                top_.onscroll = function() {
                    scr.scrollLeft = top_.scrollLeft;
                };
                scr.onscroll = function() {
                    top_.scrollLeft = scr.scrollLeft;
                };
                if (window.ResizeObserver) new ResizeObserver(fit).observe(scr);
                addEventListener("beforeprint", function() {
                    all = true;
                    draw();
                });
                addEventListener("afterprint", function() {
                    all = false;
                    draw();
                });
                /* header Export Excel: export every filtered row, not only the visible page */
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
                            a.download = "Fabric-Estimation.csv";
                            a.click();
                        };
                });
                draw();
            })();
        </script>
    </main>
@endsection

@push('scripts')
@endpush
