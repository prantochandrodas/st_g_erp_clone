@extends('layouts.app')

@section('title', 'merch-budget-approval-final · ST G-ERP')
@section('heading', 'merch-budget-approval-final — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
            <div id="bfa">
                <style>
                    #bfa {
                        --a: #5754d8;
                        --ink: #141821;
                        --mu: #667085;
                        --ln: #e7e9ef;
                        font-family: Inter, system-ui, sans-serif;
                        color: var(--ink);
                    }

                    #bfa * {
                        box-sizing: border-box;
                    }

                    #bfa .box {
                        background: #fff;
                        border: 1px solid var(--ln);
                        border-radius: 12px;
                        box-shadow: 0 1px 3px #10182808;
                    }

                    #bfa .bar,
                    #bfa .grp,
                    #bfa .date {
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        flex-wrap: wrap;
                    }

                    #bfa .bar {
                        padding: 14px 16px;
                        gap: 12px;
                    }

                    #bfa .date {
                        flex-wrap: nowrap;
                        gap: 5px;
                    }

                    #bfa .end {
                        margin-left: auto;
                    }

                    #bfa button,
                    #bfa select,
                    #bfa input,
                    #bfa a.b {
                        font:
                            500 13px Inter,
                            system-ui,
                            sans-serif;
                        height: 36px;
                        margin: 0;
                        border: 1px solid var(--ln);
                        border-radius: 8px;
                        background: #fff;
                        color: var(--ink);
                        padding: 0 10px;
                    }

                    #bfa button,
                    #bfa a.b {
                        cursor: pointer;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 6px;
                        text-decoration: none;
                    }

                    #bfa .dark {
                        background: #111318;
                        border-color: #111318;
                        color: #fff;
                        font-weight: 600;
                        padding: 0 14px;
                    }

                    #bfa .soft {
                        background: #eeeefd;
                        border-color: #eeeefd;
                        color: var(--a);
                    }

                    #bfa button:disabled {
                        opacity: 0.45;
                        cursor: not-allowed;
                    }

                    #bfa :focus-visible {
                        outline: 2px solid var(--a);
                        outline-offset: 2px;
                    }

                    #bfa .date input {
                        width: 136px;
                        cursor: pointer;
                    }

                    #bfa .arr {
                        width: 26px;
                        padding: 0;
                        color: var(--mu);
                    }

                    #bfa .sum {
                        display: flex;
                        gap: 18px;
                        flex-wrap: wrap;
                        align-items: center;
                        padding: 0 16px 12px;
                        font-size: 13px;
                        color: var(--mu);
                    }

                    #bfa .sum b {
                        color: var(--ink);
                    }

                    #bfa .sum input {
                        margin-left: auto;
                        width: 240px;
                        max-width: 100%;
                    }

                    #bfa .wrap {
                        overflow: auto;
                        max-height: calc(100vh - 290px);
                        min-height: 160px;
                    }

                    #bfa table {
                        width: 100%;
                        border-collapse: separate;
                        border-spacing: 0;
                        font-size: 12.5px;
                        white-space: nowrap;
                        margin: 0;
                    }

                    #bfa th {
                        position: sticky;
                        top: 0;
                        z-index: 2;
                        background: #fff !important;
                        color: #5c6370 !important;
                        font-size: 11px;
                        font-weight: 700;
                        text-transform: uppercase;
                        text-align: left;
                        padding: 20px 11px !important;
                        border-top: 2px solid #111 !important;
                        border-bottom: 1px solid var(--ln) !important;
                        box-shadow: none;
                    }

                    #bfa th.q {
                        border-top-color: var(--a) !important;
                    }

                    #bfa th.v {
                        border-top-color: #0f7a62 !important;
                    }

                    #bfa td {
                        padding: 12px 11px;
                        border-bottom: 1px solid var(--ln);
                        background: #fff;
                    }

                    #bfa tbody tr:hover td {
                        background: #f8f8ff;
                    }

                    #bfa tr.on td {
                        background: #efeffd;
                    }

                    #bfa .n {
                        text-align: right;
                        font-variant-numeric: tabular-nums;
                    }

                    #bfa .neg {
                        color: #c4232f;
                        font-weight: 600;
                    }

                    #bfa input[type="checkbox"] {
                        width: 16px;
                        height: 16px;
                        padding: 0;
                        accent-color: var(--a);
                        cursor: pointer;
                    }

                    #bfa .st {
                        padding: 3px 9px;
                        border-radius: 20px;
                        background: #fff4df;
                        color: #935a00;
                        font-weight: 600;
                        font-size: 11.5px;
                    }

                    #bfa .lnk {
                        border: 0;
                        background: none;
                        color: var(--a);
                        height: auto;
                        padding: 0;
                    }

                    #bfa .empty {
                        padding: 18px 16px;
                        color: #8a93a3;
                        font-size: 13.5px;
                    }

                    #bfa .cal {
                        position: fixed;
                        z-index: 1200;
                        width: 292px;
                        padding: 12px;
                        box-shadow: 0 16px 40px #10182830;
                    }

                    #bfa .days {
                        display: grid;
                        grid-template-columns: repeat(7, 1fr);
                        text-align: center;
                        gap: 2px;
                        margin: 8px 0;
                    }

                    #bfa .days button {
                        border: 1px solid transparent;
                        padding: 0;
                        height: 34px;
                    }

                    #bfa .days small {
                        color: #8a93a3;
                        font-weight: 700;
                        font-size: 10px;
                        padding: 4px 0;
                    }

                    #bfa .days .f {
                        color: #d92d47;
                    }

                    #bfa .days .o {
                        opacity: 0.35;
                    }

                    #bfa .days .sel {
                        border-color: var(--a);
                        background: #eeeefd;
                        color: var(--a);
                        font-weight: 700;
                    }

                    #bfa .head {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }

                    #bfa .veil {
                        position: fixed;
                        inset: 0;
                        z-index: 1300;
                        background: #0b102080;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        padding: 16px;
                    }

                    #bfa [hidden] {
                        display: none !important;
                    }

                    #bfa .dlg {
                        width: 420px;
                        max-width: 100%;
                        max-height: 90vh;
                        overflow: auto;
                        padding: 18px;
                    }

                    #bfa dl {
                        display: grid;
                        grid-template-columns: auto 1fr;
                        gap: 8px 16px;
                        font-size: 13px;
                        margin: 14px 0;
                    }

                    #bfa dt {
                        color: var(--mu);
                        font-weight: 500;
                    }

                    #bfa dd {
                        margin: 0;
                        text-align: right;
                        font-weight: 600;
                    }

                    #bfa .toast {
                        position: fixed;
                        z-index: 1400;
                        left: 50%;
                        bottom: 52px;
                        transform: translateX(-50%);
                        background: #111318;
                        color: #fff;
                        border-radius: 10px;
                        padding: 8px 8px 8px 16px;
                        display: flex;
                        gap: 14px;
                        align-items: center;
                        font-size: 13px;
                        width: max-content;
                        max-width: 92vw;
                    }

                    @media (max-width: 767px) {
                        #bfa .bar>* {
                            width: 100%;
                        }

                        #bfa .bar select,
                        #bfa .bar>.dark {
                            width: 100%;
                        }

                        #bfa .date input {
                            flex: 1;
                            min-width: 0;
                            width: auto;
                        }

                        #bfa .end {
                            margin: 0;
                        }

                        #bfa .end>* {
                            flex: 1;
                        }

                        #bfa button,
                        #bfa select,
                        #bfa input,
                        #bfa a.b {
                            height: 40px;
                        }

                        #bfa input[type="text"],
                        #bfa input[type="search"],
                        #bfa select {
                            font-size: 16px;
                        }

                        #bfa .sum input {
                            width: 100%;
                        }

                        #bfa .box.main {
                            background: none;
                            border: 0;
                            box-shadow: none;
                        }

                        #bfa .bar,
                        #bfa .sum {
                            background: #fff;
                        }

                        #bfa .wrap {
                            max-height: none;
                        }

                        #bfa table,
                        #bfa tbody {
                            display: block;
                            white-space: normal;
                        }

                        #bfa thead {
                            display: block;
                        }

                        #bfa thead tr {
                            display: flex;
                        }

                        #bfa thead th {
                            display: none;
                        }

                        #bfa thead th:first-child {
                            display: block;
                            position: static;
                            border: 0 !important;
                            padding: 10px 14px !important;
                            background: none !important;
                        }

                        #bfa thead th:first-child::after {
                            content: " Select all";
                        }

                        #bfa tbody tr {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                            border: 1px solid var(--ln);
                            border-radius: 12px;
                            overflow: hidden;
                            background: #fff;
                            margin-bottom: 10px;
                        }

                        #bfa td {
                            display: flex;
                            flex-direction: column;
                            gap: 2px;
                            border: 0;
                            padding: 7px 14px;
                            text-align: left;
                        }

                        #bfa td::before {
                            content: attr(data-l);
                            font-size: 10.5px;
                            color: var(--mu);
                            font-weight: 500;
                        }

                        #bfa td:first-child {
                            grid-column: 1/-1;
                            flex-direction: row;
                            border-bottom: 1px solid var(--ln);
                            padding: 11px 14px;
                        }

                        #bfa .st {
                            align-self: flex-start;
                        }

                        #bfa .cal {
                            left: 8px !important;
                            right: 8px;
                            bottom: 8px;
                            top: auto !important;
                            width: auto;
                        }
                    }

                    @media (max-width: 767px) {

                        #bfa #dates,
                        #bfa .date {
                            width: 100%;
                        }

                        #bfa .date input {
                            width: 0 !important;
                        }
                    }

                    @media (min-width: 768px) and (max-width: 1199px) {
                        #bfa .end {
                            margin-left: 0;
                            width: 100%;
                            justify-content: flex-end;
                        }
                    }

                    @media print {

                        #bfa .bar,
                        #bfa .sum input,
                        #bfa .cal,
                        #bfa .toast,
                        #bfa .veil {
                            display: none !important;
                        }

                        #bfa .wrap {
                            max-height: none;
                            overflow: visible;
                        }

                        #bfa table {
                            font-size: 7pt;
                            white-space: normal;
                        }

                        #bfa th,
                        #bfa td {
                            padding: 3px !important;
                        }
                    }
                </style>
                <div class="box main">
                    <div class="bar box" style="border: 0; box-shadow: none">
                        <select id="co" aria-label="Company">
                            <option value="">All companies</option>
                            <option>Shangu Apparels</option>
                            <option>Shangu Knit</option>
                        </select>
                        <span id="dates" class="grp"></span>
                        <button type="button" class="dark" id="go">Filter</button>
                        <span class="grp end"><button type="button" class="dark" id="multi" disabled>
                                Multi Approve (ticked)</button><a class="b dark"
                                href="merch-budget-approval-approval.html">Approval Register</a></span>
                    </div>
                    <div class="sum">
                        <span id="sum"></span><input type="search" id="q"
                            placeholder="Search job, buyer or style" aria-label="Search" />
                    </div>
                    <div class="wrap">
                        <table>
                            <thead>
                                <tr id="hd"></tr>
                            </thead>
                            <tbody id="tb"></tbody>
                        </table>
                        <div class="empty" id="empty" hidden></div>
                    </div>
                </div>
                <div class="box cal" id="cal" hidden></div>
                <div class="veil" id="veil" hidden>
                    <div class="box dlg" role="dialog" aria-modal="true" id="dlg"></div>
                </div>
                <div class="toast" id="toast" role="status" hidden></div>
            </div>
            <script>
                (function() {
                    const R = document.getElementById("bfa"),
                        $ = (s) => R.querySelector(s);
                    const COLS = [
                        "Budget ID",
                        "Date",
                        "Order Type",
                        "Buyer",
                        "Buyer Dept",
                        "Job No",
                        "Style",
                        "GMT Item",
                        "A/C Holder",
                        "GMT Qty",
                        "Fabric",
                        "Accessories",
                        "Budget Value",
                        "Surplus",
                        "Status",
                        "Report",
                    ];
                    /* id,date,type,buyer,dept,job,style,item,holder,qty,fabric,acc,value,surplus,company */
                    const data =
                        `BG-1207|2026-12-28|Confirmed|Pull&Bear|Men|SG-26-1239|ST-4121|T-Shirt|Rakib Hasan|12400|21850|4320|41290|2140|0
BG-1206|2026-12-27|Confirmed|Piazza Italia|Ladies|SG-26-1213|ST-4107|Polo Shirt|Nusrat Jahan|8600|18420|3960|33875|1285|1
BG-1205|2026-12-24|Projection|Reliance|Kids|SG-26-1200|ST-4100|Romper|Tanvir Ahmed|15200|19760|5140|38640|-920|0
BG-1204|2026-12-22|Confirmed|Deltex|Men|SG-26-1226|ST-4114|Hoodie|Rakib Hasan|6200|32480|6110|57920|3475|1
BG-1203|2026-12-19|Repeat|Fashion Linq|Ladies|SG-26-1191|ST-4093|Tank Top|Nusrat Jahan|18000|16230|2875|31410|860|0
BG-1202|2026-12-15|Confirmed|Pearltex|Boys|SG-26-1184|ST-4086|Joggers|Tanvir Ahmed|9400|24615|4480|44180|-415|1`
                        .split("\n")
                        .map((l) => {
                            const a = l.split("|");
                            return {
                                v: a.slice(0, 14).map((x, i) => (i > 8 ? +x : x)),
                                co: ["Shangu Apparels", "Shangu Knit"][a[14]],
                            };
                        });
                    const num = (n) => n.toLocaleString("en-US"),
                        iso = (d) =>
                        d.getFullYear() +
                        "-" +
                        String(d.getMonth() + 1).padStart(2, "0") +
                        "-" +
                        String(d.getDate()).padStart(2, "0");
                    const nice = (s) =>
                        s
                        .split("-")
                        .reverse()
                        .join("-")
                        .replace(
                            /-(\d\d)-/,
                            (m, x) =>
                            "-" +
                            "Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec".split(
                                " ",
                            )[x - 1] +
                            "-",
                        );
                    const day = (n) => {
                        const d = new Date();
                        d.setDate(d.getDate() + n);
                        return d;
                    };
                    const show = (i, x) => (i == 1 ? nice(x) : i > 8 ? num(x) : x);
                    let f = {
                            co: "",
                            from: "",
                            to: ""
                        },
                        pick = new Set(),
                        list = [],
                        open = null,
                        view,
                        timer;
                    $("#hd").innerHTML =
                        '<th><input type="checkbox" id="all" aria-label="Select all"></th>' +
                        COLS.map(
                            (c, i) =>
                            `<th class="${i == 9 ? "q n" : i == 12 ? "v n" : i > 8 && i < 14 ? "n" : ""}">${c}</th>`,
                        ).join("");
                    $("#dates").className = "grp";
                    $("#dates").innerHTML = ["from", "to"]
                        .map(
                            (k) =>
                            `<span class="date"><button type="button" class="arr" data-s="${k}" data-n="-1" aria-label="Previous day">‹</button><input type="text" readonly id="${k}" placeholder="${k == "from" ? "From" : "To"} date" aria-label="${k} date"><button type="button" class="arr" data-s="${k}" data-n="1" aria-label="Next day">›</button><button type="button" class="soft" data-t="${k}">Today</button></span>`,
                        )
                        .join("");

                    function render() {
                        const q = $("#q").value.trim().toLowerCase();
                        list = data.filter(
                            (r) =>
                            !r.done &&
                            (!f.co || r.co == f.co) &&
                            (!f.from || r.v[1] >= f.from) &&
                            (!f.to || r.v[1] <= f.to) &&
                            r.v.join(" ").toLowerCase().includes(q),
                        );
                        pick.forEach((r) => {
                            if (!list.includes(r)) pick.delete(r);
                        });
                        $("#tb").innerHTML = list
                            .map(
                                (r, n) =>
                                `<tr class="${pick.has(r) ? "on" : ""}"><td data-l=""><input type="checkbox" data-r="${n}" ${pick.has(r) ? "checked" : ""} aria-label="Select ${r.v[0]}"></td>${r.v.map((x, i) => `<td data-l="${COLS[i]}" class="${i > 8 ? "n" : ""} ${i == 13 && x < 0 ? "neg" : ""}">${show(i, x)}</td>`).join("")}<td data-l="Status"><span class="st">Pending</span></td><td data-l="Report"><button type="button" class="lnk" data-v="${n}">View report</button></td></tr>`,
                            )
                            .join("");
                        $("#empty").hidden = !!list.length;
                        $("#empty").textContent = data.some((r) => !r.done) ?
                            "No budget matches these filters. Change the company, dates or search." :
                            "Nothing is waiting here.";
                        totals();
                    }

                    function totals() {
                        const s = pick.size ? [...pick] : list,
                            t = (i) => num(s.reduce((a, r) => a + r.v[i], 0));
                        $("#sum").innerHTML =
                            `<b>${s.length}</b> ${pick.size ? "selected" : "waiting"} &nbsp; GMT qty <b>${t(9)}</b> &nbsp; Budget value <b>${t(12)}</b> &nbsp; Surplus <b>${t(13)}</b>`;
                        $("#multi").disabled = !pick.size;
                        $("#all").checked = list.length > 0 && pick.size == list.length;
                        $("#all").indeterminate =
                            pick.size > 0 && pick.size < list.length;
                    }

                    function setDate(k, v) {
                        f[k] = v;
                        $("#" + k).value = v ? nice(v) : "";
                        if (f.from && f.to && f.from > f.to) {
                            const o = k == "from" ? "to" : "from";
                            f[o] = v;
                            $("#" + o).value = nice(v);
                        }
                        render();
                    }

                    function calendar() {
                        const y = view.getFullYear(),
                            m = view.getMonth(),
                            lead = (new Date(y, m, 1).getDay() + 1) % 7;
                        let h =
                            `<div class="head"><button type="button" data-m="-1" aria-label="Previous month">‹</button><b>${view.toLocaleString("en", { month: "long" })} ${y}</b><button type="button" data-m="1" aria-label="Next month">›</button></div><div class="days">` +
                            "Sat Sun Mon Tue Wed Thu Fri"
                            .split(" ")
                            .map((d) => `<small>${d}</small>`)
                            .join("");
                        for (let i = 0; i < 42; i++) {
                            const d = new Date(y, m, i - lead + 1),
                                s = iso(d);
                            h +=
                            `<button type="button" data-d="${s}" class="${d.getDay() == 5 ? "f" : ""} ${d.getMonth() != m ? "o" : ""} ${s == (f[open] || iso(new Date())) ? "sel" : ""}">${d.getDate()}</button>`;
                        }
                        $("#cal").innerHTML =
                            h +
                            `</div><div class="head"><span><button type="button" class="soft" data-d="${iso(day(0))}">Today</button> <button type="button" class="soft" data-d="${iso(day(-1))}">Yesterday</button></span><button type="button" data-d="">Clear</button></div>`;
                    }
                    const closeCal = () => {
                        $("#cal").hidden = true;
                        open = null;
                    };

                    function toast(msg, undo) {
                        const t = $("#toast");
                        t.innerHTML =
                            msg + ' <button type="button" class="soft">Undo</button>';
                        t.hidden = false;
                        t.querySelector("button").onclick = () => {
                            undo();
                            t.hidden = true;
                            render();
                        };
                        clearTimeout(timer);
                        timer = setTimeout(() => (t.hidden = true), 6000);
                    }

                    function dialog(h) {
                        $("#dlg").innerHTML = h;
                        $("#veil").hidden = false;
                        $("#dlg button").focus();
                    }
                    R.addEventListener("click", (e) => {
                        const el = e.target.closest("button,input"),
                            d = el ? el.dataset : {};
                        if (e.target.id == "veil" || d.x != null) {
                            $("#veil").hidden = true;
                            return;
                        }
                        if (!el) return;
                        if (el.id == "from" || el.id == "to") {
                            open = el.id;
                            view = f[open] ? new Date(f[open] + "T00:00") : new Date();
                            calendar();
                            const c = $("#cal"),
                                b = el.getBoundingClientRect();
                            c.hidden = false;
                            c.style.left =
                                Math.max(8, Math.min(b.left, innerWidth - 300)) + "px";
                            c.style.top =
                                Math.max(
                                    8,
                                    Math.min(b.bottom + 6, innerHeight - c.offsetHeight - 8),
                                ) + "px";
                        } else if (d.m) {
                            view = new Date(
                                view.getFullYear(),
                                view.getMonth() + +d.m,
                                1,
                            );
                            calendar();
                        } else if (d.d != null) {
                            const k = open;
                            closeCal();
                            setDate(k, d.d);
                        } else if (d.s) {
                            const x = f[d.s] ? new Date(f[d.s] + "T00:00") : new Date();
                            x.setDate(x.getDate() + +d.n);
                            setDate(d.s, iso(x));
                        } else if (d.t) setDate(d.t, iso(new Date()));
                        else if (el.id == "go") {
                            f.co = $("#co").value;
                            render();
                        } else if (d.v != null) {
                            const r = list[d.v];
                            dialog(
                                `<div class="head"><b>Budget ${r.v[0]}</b><button type="button" data-x aria-label="Close">✕</button></div><dl>${r.v.map((x, i) => (i ? `<dt>${COLS[i]}</dt><dd>${show(i, x)}</dd>` : "")).join("")}<dt>Company</dt><dd>${r.co}</dd></dl>`,
                            );
                        } else if (el.id == "multi")
                            dialog(
                                `<b>Approve ${pick.size} budget(s)?</b><p style="font-size:13px;margin:10px 0 16px">${[...pick].map((r) => r.v[0]).join(", ")}</p><div class="grp" style="justify-content:flex-end"><button type="button" data-x>Cancel</button><button type="button" class="dark" id="yes">Approve</button></div>`,
                            );
                        else if (el.id == "yes") {
                            const done = [...pick];
                            done.forEach((r) => (r.done = true));
                            pick.clear();
                            $("#veil").hidden = true;
                            render();
                            toast(done.length + " budget(s) approved", () =>
                                done.forEach((r) => (r.done = false)),
                            );
                        }
                    });
                    R.addEventListener("change", (e) => {
                        const t = e.target;
                        if (t.id == "all") {
                            pick = new Set(t.checked ? list : []);
                            render();
                        } else if (t.dataset.r != null) {
                            const r = list[t.dataset.r];
                            t.checked ? pick.add(r) : pick.delete(r);
                            t.closest("tr").classList.toggle("on", t.checked);
                            totals();
                        }
                    });
                    $("#q").addEventListener("input", render);
                    document.addEventListener("pointerdown", (e) => {
                        if (!e.target.closest("#cal,#from,#to")) closeCal();
                    });
                    document.addEventListener("keydown", (e) => {
                        if (e.key == "Escape") {
                            closeCal();
                            $("#veil").hidden = true;
                        }
                    });
                    render();
                })();
            </script>
        </main>


@endsection

@push('scripts')
@endpush
