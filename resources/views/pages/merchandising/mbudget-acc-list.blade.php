@extends('layouts.app')

@section('title', 'mbudget-acc-list · ST G-ERP')
@section('heading', 'mbudget-acc-list — Floors')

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
                        <option>Approved by Management</option>
                        <option>Create Estimation</option>
                    </select>
                    <input data-f="buyer" placeholder="Buyer" aria-label="Buyer" />
                    <input data-f="job" placeholder="Job No" aria-label="Job No" style="width: 120px" />
                    <input data-f="q" placeholder="Item, description or style" aria-label="Item, description or style"
                        style="min-width: 250px" />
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
                var J = [
                        "2641002",
                        "237. TRIVALENT JACKET- MARCH 2027",
                        "326110039",
                        "MEN'S JACKET",
                    ],
                    T = [
                        "2641001",
                        "235. TRIVALENT TROUSER- MARCH 2027",
                        "326110038",
                        "MENS PANT",
                    ];
                /* job group, item, description, qty, value, 1 = still to estimate */
                var raw = [
                    [J, "POLY STICKER", "", 342, 13.68],
                    [J, "PRINT DURABILITY", "print", 316.67, 601.67, 1],
                    [J, "SEWING THREAD", "20/2 (per cone 3000 mtr)", 190, 123.5],
                    [J, "VELCO (YDS)", "2.5 CM", 1396.5, 349.12],
                    [J, "SIZE LABEL", "", 342, 6.84],
                    [J, "ELASTIC", "2.5 CM, 900D", 2280, 182.4],
                    [J, "TISSUE PAPER", "", 342, 136.8],
                    [J, "SEWING THREAD", "40/2 (per cone 4000 mtr)", 171, 94.05],
                    [J, "PLASTIC BUTTON", "24L", 11.88, 89.1],
                    [J, "POLY BAG", "8 MM, PE", 342, 338.58],
                    [J, "CARTON", "", 332.37, 398.84, 1],
                    [J, "CARE LABEL", "", 342, 17.1],
                    [T, "PRINT DURABILITY", "Print", 639, 894.6, 1],
                    [T, "PLASTIC BUTTON", "24L", 8.88, 66.6],
                    [T, "CARTON", "", 710, 603.5, 1],
                    [T, "POLY STICKER", "", 639, 25.56],
                    [T, "TISSUE PAPER", "", 639, 255.6],
                    [T, "VELCO (YDS)", "2.5 CM", 1714.65, 428.66],
                ];
                var K = [
                    "buyer",
                    "job",
                    "style",
                    "file",
                    "item",
                    "desc",
                    "season",
                    "dept",
                    "merchant",
                    "gmt",
                    "qty",
                    "unit",
                    "value",
                    "st",
                ];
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
                    "GMT Item",
                    "Req Qty",
                    "Unit",
                    "Value",
                    "Approve Status",
                ];
                var data = raw.map(function(r) {
                    var g = r[0];
                    return {
                        buyer: "DE NITTIS MICHELE & C.SAS",
                        job: g[0],
                        style: g[1],
                        file: g[2],
                        gmt: g[3],
                        item: r[1],
                        desc: r[2],
                        season: "SUM",
                        dept: "",
                        merchant: "osman",
                        qty: r[3],
                        unit: "PCS",
                        value: r[4],
                        st: r[5] ? "Create Estimation" : "Approved by Management",
                        co: "Shangu Apparels",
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
                        has(o.item + " " + o.desc + " " + o.style, f.q)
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
                                            k === "desc" ||
                                            k === "style" ||
                                            k === "buyer" ||
                                            k === "item" ?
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
                        '<tr><td class="none" colspan="14">No accessory line matches these filters. Clear a filter and press Show.</td></tr>';
                    var base = data.filter(function(o) {
                        return match(o, 1);
                    });
                    $("feChips").innerHTML = [
                            ["", "All"],
                            ["Approved by Management", "Approved"],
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
                                esc(o.item) +
                                "</b><p>" +
                                esc(o.desc || "No description") +
                                "</p><p>Required " +
                                num(o.qty) +
                                " " +
                                o.unit +
                                " · Value " +
                                num(o.value) +
                                "<br>File " +
                                o.file +
                                " · " +
                                o.gmt +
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
                            a.download = "Accessories-Estimation.csv";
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
