@extends('layouts.app')

@section('title', 'merch-budget-recon · ST G-ERP')
@section('heading', 'merch-budget-recon — Floors')

@section('page')
    @include('partials.master-data-tabs')


        <main class="content">
            <div id="bfr">
                <style>
                    #bfr {
                        --a: #4f46c8;
                        --ink: #141821;
                        --mu: #667085;
                        --ln: #e7e9ef;
                        --g: #0b7a52;
                        --r: #d01f45;
                        font-family: Inter, system-ui, sans-serif;
                        color: var(--ink);
                    }

                    #bfr * {
                        box-sizing: border-box;
                    }

                    #bfr .x-box {
                        background: #fff;
                        border: 1px solid var(--ln);
                        border-radius: 12px;
                    }

                    #bfr .x-bar {
                        display: flex;
                        gap: 10px;
                        flex-wrap: wrap;
                        align-items: center;
                        padding: 14px 16px;
                    }

                    #bfr select,
                    #bfr input,
                    #bfr button {
                        font:
                            500 13px Inter,
                            system-ui,
                            sans-serif;
                        height: 36px;
                        margin: 0;
                        padding: 0 11px;
                        border: 1px solid var(--ln);
                        border-radius: 8px;
                        background: #fff;
                        color: var(--ink);
                        width: auto;
                    }

                    #bfr button {
                        cursor: pointer;
                    }

                    #bfr .x-dark {
                        background: #111318;
                        border-color: #111318;
                        color: #fff;
                        font-weight: 600;
                        padding: 0 16px;
                    }

                    #bfr :focus-visible {
                        outline: 2px solid var(--a);
                        outline-offset: -2px;
                    }

                    #bfr .x-note {
                        padding: 2px 16px 14px;
                        font-size: 12px;
                        color: var(--mu);
                        line-height: 1.6;
                    }

                    #bfr .x-note b {
                        color: var(--ink);
                    }

                    #bfr .x-wrap {
                        overflow: auto;
                        max-height: calc(100vh - 250px);
                        min-height: 220px;
                    }

                    #bfr table {
                        width: 100%;
                        min-width: 1450px;
                        border-collapse: separate;
                        border-spacing: 0;
                        font-size: 12.5px;
                        white-space: nowrap;
                        margin: 0;
                    }

                    #bfr th {
                        position: sticky;
                        top: 0;
                        z-index: 2;
                        background: #fff !important;
                        padding: 12px 9px !important;
                        text-align: left;
                        border-top: 2px solid #111 !important;
                        border-bottom: 1px solid var(--ln) !important;
                        box-shadow: none;
                    }

                    #bfr th button {
                        border: 0;
                        background: none;
                        padding: 0;
                        height: auto;
                        font-size: 11px;
                        font-weight: 700;
                        text-transform: uppercase;
                        color: #5c6370;
                    }

                    #bfr td {
                        padding: 8px 9px;
                        border-bottom: 1px solid #eef0f4;
                        background: #fff;
                    }

                    #bfr tbody tr {
                        cursor: pointer;
                    }

                    #bfr tbody tr:hover td,
                    #bfr tr.x-on td {
                        background: #eff0ff;
                    }

                    #bfr tfoot td {
                        position: sticky;
                        bottom: 0;
                        z-index: 2;
                        background: #f6f7fb;
                        font-weight: 700;
                        border-top: 1px solid #c9cdd8;
                    }

                    #bfr th:first-child,
                    #bfr td:first-child {
                        position: sticky;
                        left: 0;
                        z-index: 1;
                        border-right: 1px solid var(--ln) !important;
                    }

                    #bfr th:first-child,
                    #bfr tfoot td:first-child {
                        z-index: 3;
                    }

                    #bfr .x-n {
                        text-align: left;
                        font-variant-numeric: tabular-nums;
                    }

                    #bfr .x-p {
                        color: var(--g);
                        font-weight: 700;
                    }

                    #bfr .x-m {
                        color: var(--r);
                        font-weight: 700;
                    }

                    #bfr th.x-q {
                        border-top-color: var(--a) !important;
                    }

                    #bfr th.x-v {
                        border-top-color: #0f7a62 !important;
                    }

                    #bfr th.x-b {
                        border-top-color: #b45309 !important;
                    }

                    #bfr .x-empty {
                        padding: 20px 16px;
                        color: var(--mu);
                        font-size: 13.5px;
                    }

                    @media (max-width: 767px) {
                        #bfr .x-bar>* {
                            width: 100%;
                        }

                        #bfr .x-bar>*,
                        #bfr .x-srt>* {
                            height: 40px;
                            font-size: 16px;
                        }

                        #bfr .x-main {
                            background: none;
                            border: 0;
                        }

                        #bfr .x-bar,
                        #bfr .x-note {
                            background: #fff;
                        }

                        #bfr .x-wrap {
                            max-height: none;
                            overflow: visible;
                        }

                        #bfr table,
                        #bfr tbody,
                        #bfr tfoot {
                            display: block;
                            min-width: 0;
                            white-space: normal;
                        }

                        #bfr thead {
                            display: none;
                        }

                        #bfr tr {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                            border: 1px solid var(--ln);
                            border-radius: 12px;
                            overflow: hidden;
                            background: #fff;
                            margin-top: 10px;
                        }

                        #bfr td {
                            display: flex;
                            flex-direction: column;
                            gap: 2px;
                            text-align: left;
                            border: 0;
                            padding: 6px 12px;
                            position: static !important;
                            background: transparent !important;
                        }

                        #bfr td::before {
                            content: attr(data-l);
                            font-size: 10.5px;
                            font-weight: 500;
                            color: var(--mu);
                        }

                        #bfr td:first-child {
                            grid-column: 1/-1;
                            font-weight: 700;
                            font-size: 13.5px;
                            border-right: 0 !important;
                            border-bottom: 1px solid var(--ln);
                            padding: 10px 12px;
                        }

                        #bfr td:empty {
                            display: none;
                        }
                    }

                    @media (min-width: 768px) {
                        #bfr .x-srt {
                            display: none;
                        }
                    }

                    @media print {
                        #bfr .x-bar {
                            display: none;
                        }

                        #bfr .x-wrap {
                            max-height: none;
                            overflow: visible;
                        }

                        #bfr table {
                            min-width: 0;
                            font-size: 6.5pt;
                            white-space: normal;
                        }

                        #bfr th,
                        #bfr td {
                            position: static !important;
                            padding: 2px !important;
                        }
                    }

                    @media (min-width: 1200px) {
                        #bfr th:nth-child(1) {
                            min-width: 300px;
                        }

                        #bfr th:nth-child(2) {
                            min-width: 320px;
                        }
                    }

                    @media (max-width: 767px) {
                        #bfr .x-bar {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                        }

                        #bfr .x-bar>* {
                            min-width: 0;
                        }

                        #bfr .x-bar>#co,
                        #bfr .x-bar>#ty {
                            grid-column: 1/-1;
                        }

                        #bfr #clr[hidden] {
                            display: none;
                        }
                    }

                    #bfr [hidden] {
                        display: none !important;
                    }
                </style>
                <div class="x-box x-main">
                    <div class="x-bar" id="ff">
                        <select id="co" aria-label="Company">
                            <option value="">All companies</option>
                            <option>Shangu Apparels</option>
                            <option>Shangu Knit</option>
                        </select>
                        <input id="by" placeholder="Buyer" aria-label="Buyer" list="buyers" /><datalist
                            id="buyers"></datalist>
                        <input id="job" placeholder="Job No" aria-label="Job No" inputmode="numeric" />
                        <select id="ty" aria-label="Result">
                            <option value="">All</option>
                            <option value="over">Over used (Bud Used Bal below 0)</option>
                            <option value="within">Within budget</option>
                            <option value="loss">Used more than order value</option>
                            <option value="qty">Quantity mismatch</option>
                        </select>
                        <button type="button" class="x-dark" id="go">Filter</button><button type="button"
                            id="clr" hidden>Clear</button>
                        <select class="x-srt" id="srt" aria-label="Sort by">
                            <option value="">Sort: default</option>
                            <option value="10">Biggest over use first</option>
                            <option value="4">Order value, low to high</option>
                        </select>
                    </div>
                    <div class="x-note" id="note" aria-live="polite"></div>
                    <div class="x-wrap">
                        <table>
                            <thead>
                                <tr id="hd"></tr>
                            </thead>
                            <tbody id="tb"></tbody>
                        </table>
                        <div class="x-empty" id="empty" hidden>
                            No job matches these filters. Change them or press Clear.
                        </div>
                    </div>
                </div>
            </div>
            <script>
                (function() {
                    const R = document.getElementById("bfr"),
                        $ = (s) => R.querySelector(s);
                    const M = "MOSAIC BRAND (RIVERS)",
                        E = "EUROFILE CONFECCION S.A",
                        W = "WAREHOUSE LIMITED";
                    /* buyer, style, job, orderQty, orderValue, budgetQty, gmtValue, materialValue, usedValue, source(1=ERP) */
                    const raw = [
                        [
                            M,
                            "S20-108MSSHIRT",
                            20132010,
                            18614,
                            75016.45,
                            18614,
                            75200.56,
                            48184.99,
                            52053.63,
                        ],
                        [
                            M,
                            "S20-120MSSHIRT",
                            20132011,
                            3100,
                            12927,
                            3100,
                            12927,
                            8610.32,
                            9349.42,
                        ],
                        [
                            M,
                            "S20-122MSSHIRT",
                            20132013,
                            3149,
                            12973.88,
                            3149,
                            12973.88,
                            8235.22,
                            8924.05,
                        ],
                        [
                            M,
                            "S20-123MSSHIRT",
                            20132012,
                            1815,
                            8113.05,
                            1815,
                            8113.05,
                            5158.85,
                            5580.82,
                        ],
                        [
                            M,
                            "S20-132MSSHIRT",
                            20132015,
                            3250,
                            13552.5,
                            3250,
                            13552.5,
                            9041.19,
                            9751.32,
                        ],
                        [
                            M,
                            "S20-277MSSHIRT",
                            20132016,
                            3024,
                            12761.28,
                            3024,
                            12761.28,
                            8479.37,
                            9098.84,
                        ],
                        [
                            M,
                            "S20-295MSSHIRT",
                            20132017,
                            7201,
                            26787.72,
                            7201,
                            26787.72,
                            17844.5,
                            18284.02,
                        ],
                        [
                            "MOSAIC BRAND (MILLERS)",
                            "2004014",
                            20130002,
                            29136,
                            74385.6,
                            29204,
                            75930.4,
                            32113.54,
                            39675.81,
                        ],
                        [
                            M,
                            "S18-047WWSHT",
                            20132002,
                            20636,
                            63558.88,
                            20600,
                            63448,
                            25621.15,
                            32171.37,
                        ],
                        [
                            M,
                            "S20-100WWSKT",
                            20132003,
                            4200,
                            12936,
                            4200,
                            12936,
                            5260.93,
                            6787.73,
                        ],
                        [
                            W,
                            "ITM2004-000340",
                            2017025,
                            59772,
                            283095.6,
                            59772,
                            285112.44,
                            222840.69,
                            270686.61,
                        ],
                        [
                            W,
                            "ITM2004-000337",
                            2017023,
                            31378,
                            155321.1,
                            31378,
                            158145.12,
                            131995.02,
                            152247.12,
                        ],
                        [
                            "TAKKO HOLDING GMBH",
                            "2059457 00",
                            2013044,
                            42816,
                            162700.8,
                            42816,
                            162700.8,
                            113106.45,
                            113433.33,
                        ],
                        [
                            E,
                            "2LS101_0272784",
                            2528005,
                            48158,
                            172405.64,
                            48158,
                            182046.87,
                            127163.72,
                            463007.76,
                        ],
                        [
                            "DELTEX HANDELSGESELLSCHAFT MBH",
                            "32774 _AV_L-DENIM PANTS (TENCIL)",
                            25318048,
                            20580,
                            96726,
                            20580,
                            96726,
                            79492.61,
                            76097.85,
                        ],
                        [
                            "PULL & BEAR",
                            "3668/500",
                            26390002,
                            457980,
                            526677,
                            457980,
                            526677,
                            125800.72,
                            62212.95,
                            1,
                        ],
                        [
                            M,
                            "S20-100MLSHIRT",
                            20132004,
                            6651,
                            26803.53,
                            6651,
                            28732.32,
                            18103,
                            19918.12,
                        ],
                        [
                            E,
                            "8LS046",
                            1828026,
                            1409,
                            7228.17,
                            1409,
                            7171.81,
                            5539.63,
                            8360.48,
                        ],
                        [
                            E,
                            "9LS054",
                            1828028,
                            14000,
                            66810.54,
                            14000,
                            72489.2,
                            55762.08,
                            73743.23,
                        ],
                        [
                            E,
                            "9BL082",
                            1828029,
                            51488,
                            220036.02,
                            51488,
                            223741.1,
                            167611.75,
                            173797.16,
                        ],
                        [
                            "NEW YORKER FASHION LOGISTICS",
                            "840019",
                            1912027,
                            21000,
                            103950,
                            21000,
                            104601,
                            73756.29,
                            72968.62,
                        ],
                    ];
                    const C = [
                        "Buyer",
                        "Style",
                        "Job No",
                        "Order Qty",
                        "Order Value",
                        "Budget Qty",
                        "GMT Value",
                        "Material Value",
                        "Used Value",
                        "Balance Qty",
                        "Bud Used Bal",
                        "Order Used Bal",
                        "Source",
                    ];
                    const TOP = [
                        "",
                        "",
                        "",
                        "x-q",
                        "x-v",
                        "x-q",
                        "x-v",
                        "x-v",
                        "x-v",
                        "x-b",
                        "x-b",
                        "x-b",
                        "",
                    ];
                    const data = raw.map((r, i) => ({
                        co: i % 3 == 2 ? "Shangu Knit" : "Shangu Apparels",
                        v: [
                            ...r.slice(0, 9),
                            r[3] - r[5],
                            Math.round((r[7] - r[8]) * 100) / 100,
                            Math.round((r[4] - r[8]) * 100) / 100,
                            r[9] ? "ERP" : "old system",
                        ],
                    }));
                    const dec = [4, 6, 7, 8, 10, 11],
                        isNum = (i) => i > 2 && i < 12;
                    const fmt = (x, i) =>
                        isNum(i) ?
                        x.toLocaleString("en-US", {
                            minimumFractionDigits: dec.includes(i) ? 2 : 0,
                            maximumFractionDigits: dec.includes(i) ? 2 : 0,
                        }) :
                        x;
                    const cls = (x, i) =>
                        (isNum(i) ? "x-n " : "") +
                        (i > 8 && i < 12 && x ? (x < 0 ? "x-m" : "x-p") : "");
                    let sort = null,
                        dir = 1,
                        sel = null;
                    $("#buyers").innerHTML = [...new Set(raw.map((r) => r[0]))]
                        .map((b) => `<option value="${b}">`)
                        .join("");

                    function head() {
                        $("#hd").innerHTML = C.map(
                            (c, i) =>
                            `<th class="${TOP[i]} ${isNum(i) ? "x-n" : ""}" aria-sort="${sort === i ? (dir > 0 ? "ascending" : "descending") : "none"}"><button type="button" data-s="${i}">${c}${sort === i ? (dir > 0 ? " ▲" : " ▼") : ""}</button></th>`,
                        ).join("");
                    }

                    function render() {
                        const by = $("#by").value.trim().toLowerCase(),
                            job = $("#job").value.trim(),
                            co = $("#co").value,
                            ty = $("#ty").value;
                        const L = data.filter(
                            ({
                                v,
                                co: c
                            }) =>
                            (!co || c == co) &&
                            v[0].toLowerCase().includes(by) &&
                            String(v[2]).includes(job) &&
                            (ty != "over" || v[10] < 0) &&
                            (ty != "within" || v[10] >= 0) &&
                            (ty != "loss" || v[11] < 0) &&
                            (ty != "qty" || v[9] != 0),
                        );
                        if (sort !== null)
                            L.sort(
                                (a, b) =>
                                (typeof a.v[sort] == "number" ?
                                    a.v[sort] - b.v[sort] :
                                    String(a.v[sort]).localeCompare(b.v[sort])) * dir,
                            );
                        head();
                        $("#tb").innerHTML = L.map(
                            (r) =>
                            `<tr data-j="${r.v[2]}" class="${sel === r.v[2] ? "x-on" : ""}">${r.v.map((x, i) => `<td data-l="${C[i]}" class="${cls(x, i)}">${fmt(x, i)}</td>`).join("")}</tr>`,
                        ).join("");
                        $("#clr").hidden = !(co || by || job || ty || sort !== null);
                        $("#empty").hidden = !!L.length;
                        $("#note").innerHTML =
                            `<b>${L.length} Job(s)</b>, <span class="x-m">${L.filter((r) => r.v[10] < 0).length} over used</span>. Bud Used Bal = Material Value − Used Value. Order Used Bal = Order Value − Used Value. Used = booked in US Dollar.`;
                    }
                    $("#go").addEventListener("click", render);
                    $("#clr").addEventListener("click", () => {
                        ["co", "by", "job", "ty", "srt"].forEach(
                            (id) => ($("#" + id).value = ""),
                        );
                        sort = sel = null;
                        render();
                    });
                    ["co", "ty"].forEach((id) =>
                        $("#" + id).addEventListener("change", render),
                    );
                    ["by", "job"].forEach((id) =>
                        $("#" + id).addEventListener("input", render),
                    );
                    $("#srt").addEventListener("change", (e) => {
                        sort = e.target.value ? +e.target.value : null;
                        dir = 1;
                        render();
                    });
                    $("#hd").addEventListener("click", (e) => {
                        const b = e.target.closest("button");
                        if (!b) return;
                        const i = +b.dataset.s;
                        dir = sort === i ? -dir : 1;
                        sort = i;
                        render();
                    });
                    $("#tb").addEventListener("click", (e) => {
                        const t = e.target.closest("tr");
                        if (!t) return;
                        sel = sel === +t.dataset.j ? null : +t.dataset.j;
                        R.querySelectorAll("#tb tr").forEach((x) =>
                            x.classList.toggle("x-on", +x.dataset.j === sel),
                        );
                    });
                    render();
                })();
            </script>
        </main>

    @endsection

    @push('scripts')
    @endpush
