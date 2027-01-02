@extends('layouts.app')

@section('title', 'merch-m-target · ST G-ERP')
@section('heading', 'merch-m-target — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <div id="ftg">
            <style>
              #ftg {
                --a: #5348c9;
                --ink: #141821;
                --mu: #667085;
                --ln: #e7e9ef;
                font-family: Inter, system-ui, sans-serif;
                color: var(--ink);
              }
              #ftg * {
                box-sizing: border-box;
              }
              #ftg [hidden] {
                display: none !important;
              }
              #ftg .ft-box {
                background: #fff;
                border: 1px solid var(--ln);
                border-radius: 12px;
              }
              #ftg .ft-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
                padding: 13px 14px 30px;
              }
              #ftg .ft-lb {
                font-size: 13px;
                color: var(--mu);
              }
              #ftg .ft-end {
                margin-left: auto;
                display: flex;
                gap: 8px;
              }
              #ftg input,
              #ftg button,
              #ftg select {
                font:
                  500 13px Inter,
                  system-ui,
                  sans-serif;
                height: 36px;
                width: auto;
                margin: 0;
                padding: 0 11px;
                border: 1px solid var(--ln);
                border-radius: 8px;
                background: #fff;
                color: var(--ink);
              }
              #ftg button {
                cursor: pointer;
              }
              #ftg :focus-visible {
                outline: 2px solid var(--a);
                outline-offset: 1px;
              }
              #ftg .ft-dark {
                background: #111318;
                border-color: #111318;
                color: #fff;
                font-weight: 600;
                padding: 0 15px;
              }
              #ftg .ft-soft {
                background: #eeeefd;
                border-color: #eeeefd;
                color: var(--a);
              }
              #ftg input.ft-d {
                width: 144px;
                cursor: pointer;
              }
              #ftg input#ft-q {
                width: 280px;
              }
              #ftg table {
                width: 100%;
                border-collapse: collapse;
                font-size: 13px;
                margin: 0;
              }
              #ftg th {
                background: #fff !important;
                color: #5c6370 !important;
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                text-align: left;
                padding: 10px 8px !important;
                border-top: 2px solid var(--a) !important;
                border-bottom: 1px solid var(--ln) !important;
              }
              #ftg th.ft-k {
                border-top-color: #111 !important;
              }
              #ftg th.ft-pu {
                border-top-color: #6d28d9 !important;
              }
              #ftg td {
                padding: 7px 8px;
                border-bottom: 1px solid #eef0f4;
              }
              #ftg tbody tr {
                cursor: pointer;
              }
              #ftg tbody tr:hover {
                background: #f6f6ff;
              }
              #ftg .ft-n {
                text-align: right;
                font-variant-numeric: tabular-nums;
              }
              #ftg .ft-nil {
                color: #b6bcc8;
              }
              #ftg td small {
                display: block;
                font-size: 11px;
                color: #0b7a52;
                font-weight: 600;
              }
              #ftg .ft-foot {
                padding: 10px 14px;
                font-size: 12px;
                color: var(--mu);
                line-height: 1.6;
              }
              #ftg .ft-foot b {
                margin-right: 12px;
                font-weight: 600;
              }
              #ftg .ft-cal {
                position: fixed;
                z-index: 1400;
                width: 292px;
                padding: 12px;
                box-shadow: 0 16px 40px #10182833;
              }
              #ftg .ft-head {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 6px;
              }
              #ftg .ft-days {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 2px;
                text-align: center;
                margin: 8px 0;
              }
              #ftg .ft-days button {
                border-color: transparent;
                padding: 0;
                height: 34px;
              }
              #ftg .ft-days small {
                font-size: 10px;
                font-weight: 700;
                color: #8a93a3;
                padding: 4px 0;
              }
              #ftg .ft-days .ft-fri {
                color: #d92d47;
              }
              #ftg .ft-days .ft-off {
                opacity: 0.35;
              }
              #ftg .ft-days .ft-sel {
                border-color: var(--a);
                background: #eeeefd;
                color: var(--a);
                font-weight: 700;
              }
              #ftg .ft-veil {
                position: fixed;
                inset: 0;
                z-index: 1300;
                background: #0b102088;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 14px;
              }
              #ftg .ft-dlg {
                width: 480px;
                max-width: 100%;
                max-height: 92vh;
                overflow: auto;
                padding: 18px;
              }
              #ftg .ft-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                margin: 14px 0;
              }
              #ftg label {
                display: flex;
                flex-direction: column;
                gap: 5px;
                font-size: 12px;
                color: var(--mu);
                margin: 0;
              }
              #ftg .ft-grid input {
                width: 100%;
              }
              #ftg .ft-wide {
                grid-column: 1/-1;
              }
              #ftg .ft-err {
                color: #c4232f;
                font-size: 12.5px;
                margin-bottom: 10px;
              }
              @media (max-width: 767px) {
                #ftg input,
                #ftg button,
                #ftg select {
                  height: 40px;
                }
                #ftg input,
                #ftg select {
                  font-size: 16px;
                }
                #ftg .ft-bar {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                  padding: 12px;
                }
                #ftg .ft-lb,
                #ftg #ft-q,
                #ftg #ft-show,
                #ftg .ft-end {
                  grid-column: 1/-1;
                }
                #ftg input.ft-d,
                #ftg input#ft-q {
                  width: 100%;
                  min-width: 0;
                }
                #ftg .ft-end {
                  margin: 0;
                }
                #ftg .ft-end button {
                  flex: 1;
                }
                #ftg table,
                #ftg tbody {
                  display: block;
                }
                #ftg thead {
                  display: none;
                }
                #ftg tbody tr {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                  margin: 0 10px 10px;
                  border: 1px solid var(--ln);
                  border-radius: 12px;
                  padding: 6px 0;
                }
                #ftg td {
                  display: block;
                  border: 0;
                  padding: 6px 12px;
                  text-align: left;
                }
                #ftg td::before {
                  content: attr(data-l);
                  display: block;
                  font-size: 10.5px;
                  color: var(--mu);
                }
                #ftg td.ft-n {
                  text-align: left;
                }
                #ftg .ft-cal {
                  left: 8px !important;
                  right: 8px;
                  bottom: 8px;
                  top: auto !important;
                  width: auto;
                }
              }
              @media (max-width: 479px) {
                #ftg .ft-grid {
                  grid-template-columns: 1fr;
                }
              }
              @media (min-width: 768px) and (max-width: 1199px) {
                #ftg th,
                #ftg td {
                  font-size: 11.5px;
                }
                #ftg input#ft-q {
                  width: 220px;
                }
              }
              #ftg .ft-act {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 12px;
              }
              #ftg .ft-act .ft-err {
                margin: 0 auto 0 0;
              }
              #ftg .ft-top {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr 2fr;
                gap: 14px;
                padding: 14px;
                margin-bottom: 10px;
              }
              #ftg .ft-fld {
                min-width: 0;
              }
              #ftg .ft-fld label {
                display: block;
                margin: 0 0 5px;
              }
              #ftg i {
                font-style: normal;
                color: #c4232f;
              }
              #ftg .ft-fld > input,
              #ftg .ft-fld > select {
                width: 100%;
              }
              #ftg .ft-date {
                display: flex;
                gap: 4px;
              }
              #ftg .ft-date input {
                flex: 1;
                min-width: 0;
                width: 100%;
              }
              #ftg .ft-date button {
                padding: 0 9px;
              }
              #ftg .ft-lh {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 11px 14px;
                font-size: 13px;
              }
              #ftg .ft-lh .ft-dark {
                white-space: nowrap;
                height: 28px;
                font-size: 12px;
                padding: 0 10px;
              }
              #ftg .ft-lh span {
                margin-left: auto;
                color: var(--mu);
              }
              #ftg .ft-lines th {
                border-top: 1px solid var(--ln) !important;
              }
              #ftg .ft-lines tbody tr {
                cursor: default;
              }
              #ftg .ft-lines td input,
              #ftg .ft-lines td select {
                width: 100%;
              }
              #ftg .ft-lines td:first-child {
                width: 40px;
              }
              #ftg .ft-lines td:last-child {
                width: 52px;
              }
              #ftg .ft-x {
                width: 28px;
                height: 28px;
                padding: 0;
              }
              #ftg .ft-bad {
                border-color: #d92d47;
              }
              #ftg .ft-ok {
                margin: 12px 14px 0;
                padding: 8px 12px;
                border-radius: 8px;
                background: #e8f6ef;
                color: #0b6b46;
                font-size: 13px;
                font-weight: 600;
              }
              @media (min-width: 768px) and (max-width: 1199px) {
                #ftg .ft-top {
                  grid-template-columns: 1fr 1fr;
                }
              }
              @media (max-width: 767px) {
                #ftg .ft-top {
                  grid-template-columns: 1fr;
                }
                #ftg .ft-act button {
                  flex: 1;
                }
                #ftg .ft-act .ft-err {
                  width: 100%;
                }
                #ftg .ft-lines .ft-x {
                  width: 100%;
                  height: 36px;
                }
                #ftg .ft-lines tbody tr {
                  grid-template-columns: 1fr;
                }
                #ftg .ft-lines td:first-child,
                #ftg .ft-lines td:last-child {
                  width: auto;
                }
                #ftg .ft-lines td input,
                #ftg .ft-lines td select {
                  height: 40px;
                }
              }
              @media print {
                #ftg .ft-bar,
                #ftg .ft-cal,
                #ftg .ft-veil {
                  display: none !important;
                }
              }
            </style>
            <div class="ft-box" id="ft-list">
              <div class="ft-ok" id="ft-ok" role="status" hidden></div>
              <div class="ft-bar" id="ft-f">
                <span class="ft-lb">Start Date</span>
                <input
                  class="ft-d"
                  id="ft-from"
                  readonly
                  placeholder="From"
                  aria-label="Start date from"
                />
                <input
                  class="ft-d"
                  id="ft-to"
                  readonly
                  placeholder="To"
                  aria-label="Start date to"
                />
                <input
                  type="search"
                  id="ft-q"
                  placeholder="Search"
                  aria-label="Search"
                />
                <button type="button" class="ft-dark" id="ft-show">Show</button>
                <span class="ft-end"
                  ><button type="button" class="ft-dark" id="ft-xl">
                    Excel</button
                  ><button type="button" class="ft-dark" id="ft-new">
                    + New Financial Target
                  </button></span
                >
              </div>
              <table>
                <thead>
                  <tr id="ft-hd"></tr>
                </thead>
                <tbody id="ft-tb"></tbody>
              </table>
              <div class="ft-foot" id="ft-foot" aria-live="polite"></div>
            </div>
            <div id="ft-entry" hidden>
              <div class="ft-act">
                <span class="ft-err" id="ft-err" role="alert"></span
                ><button type="button" class="ft-dark" id="ft-reg">
                  Register</button
                ><button type="button" class="ft-dark" id="ft-save">
                  Save
                </button>
              </div>
              <div class="ft-box ft-top">
                <div class="ft-fld">
                  <label for="ft-s">Start Date <i>*</i></label>
                  <div class="ft-date">
                    <button
                      type="button"
                      data-s="ft-s"
                      data-n="-1"
                      aria-label="Previous day"
                    >
                      ‹</button
                    ><input
                      class="ft-d"
                      id="ft-s"
                      readonly
                      placeholder="Select date"
                    /><button
                      type="button"
                      data-s="ft-s"
                      data-n="1"
                      aria-label="Next day"
                    >
                      ›
                    </button>
                  </div>
                </div>
                <div class="ft-fld">
                  <label for="ft-e">End Date <i>*</i></label>
                  <div class="ft-date">
                    <button
                      type="button"
                      data-s="ft-e"
                      data-n="-1"
                      aria-label="Previous day"
                    >
                      ‹</button
                    ><input
                      class="ft-d"
                      id="ft-e"
                      readonly
                      placeholder="Select date"
                    /><button
                      type="button"
                      data-s="ft-e"
                      data-n="1"
                      aria-label="Next day"
                    >
                      ›
                    </button>
                  </div>
                </div>
                <div class="ft-fld">
                  <label for="ft-cur">Currency <i>*</i></label
                  ><select id="ft-cur">
                    <option>US Dollar</option>
                  </select>
                </div>
                <div class="ft-fld">
                  <label for="ft-rem">Remarks</label
                  ><input id="ft-rem" maxlength="120" />
                </div>
              </div>
              <div class="ft-box ft-lines">
                <div class="ft-lh">
                  <b>Target</b
                  ><button type="button" class="ft-dark" id="ft-add">
                    + Add line</button
                  ><span id="ft-sum"></span>
                </div>
                <table>
                  <thead>
                    <tr>
                      <th>SL</th>
                      <th>For <i>*</i></th>
                      <th>Name <i>*</i></th>
                      <th class="ft-n">Target (USD) <i>*</i></th>
                      <th>Remarks</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody id="ft-ln"></tbody>
                </table>
              </div>
            </div>
            <div class="ft-box ft-cal" id="ft-cal" hidden></div>
          </div>
          <script>
            (function () {
              const R = document.getElementById("ftg"),
                $ = (s) => R.querySelector(s);
              const data = [
                [2026, 39309775.36],
                [2025, 28163086.58],
                [2024, 25612465.93],
                [2023, 17492200.19],
                [2022, 22038645.94],
                [2021, 14802754.49],
              ].map(([y, a]) => ({
                no: "",
                start: y + "-01-01",
                end: y + "-12-31",
                co: null,
                ac: null,
                got: a,
                rem: "",
              }));
              const H = [
                "Target No",
                "Start Date",
                "End Date",
                "Company Target (USD)",
                "A/C Holder Target (USD)",
                "Achieved (USD)",
                "Remarks",
              ];
              $("#ft-hd").innerHTML = H.map(
                (h, i) =>
                  `<th class="${i == 1 || i == 2 || i == 6 ? "ft-k" : i == 5 ? "ft-pu" : ""} ${i > 2 && i < 6 ? "ft-n" : ""}">${h}</th>`,
              ).join("");
              let list = [],
                f = { from: "", to: "", q: "" },
                editing = null,
                target = null,
                view,
                seq = 0;
              const money = (n) =>
                n.toLocaleString("en-US", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
              const esc = (s) =>
                String(s).replace(
                  /[&<>"]/g,
                  (c) =>
                    ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" })[
                      c
                    ],
                );
              const iso = (d) =>
                d.getFullYear() +
                "-" +
                String(d.getMonth() + 1).padStart(2, "0") +
                "-" +
                String(d.getDate()).padStart(2, "0");
              const nil = '<span class="ft-nil">—</span>';
              function render() {
                list = data.filter(
                  (r) =>
                    (!f.from || r.start >= f.from) &&
                    (!f.to || r.start <= f.to) &&
                    [r.no, r.start, r.end, r.rem, r.got]
                      .join(" ")
                      .toLowerCase()
                      .includes(f.q),
                );
                $("#ft-tb").innerHTML = list
                  .map((r, i) => {
                    const cells = [
                      esc(r.no) || nil,
                      r.start,
                      r.end,
                      r.co === null ? nil : money(r.co),
                      r.ac === null ? nil : money(r.ac),
                      money(r.got) +
                        (r.co
                          ? `<small>${((r.got / r.co) * 100).toFixed(1)}% of target</small>`
                          : ""),
                      esc(r.rem) || nil,
                    ];
                    return `<tr data-i="${i}" tabindex="0" title="Edit target">${cells.map((c, j) => `<td data-l="${H[j]}" class="${j > 2 && j < 6 ? "ft-n" : ""}">${c}</td>`).join("")}</tr>`;
                  })
                  .join("");
                $("#ft-foot").innerHTML =
                  `<b>${list.length} rows</b>${list.length ? "" : "No target matches. Change the dates or search, then press Show. "}Achieved = value of the budgets made inside the dates. The old system's target amounts were not in the data, so those years show a dash.`;
              }
              function cal() {
                const y = view.getFullYear(),
                  m = view.getMonth(),
                  lead = (new Date(y, m, 1).getDay() + 1) % 7,
                  now = iso(new Date());
                let years = "";
                for (let i = 2018; i <= 2035; i++)
                  years += `<option ${i == y ? "selected" : ""}>${i}</option>`;
                let h =
                  `<div class="ft-head"><button type="button" data-m="-1" aria-label="Previous month">‹</button><span class="ft-head"><b>${view.toLocaleString("en", { month: "long" })}</b><select id="ft-y" aria-label="Year">${years}</select></span><button type="button" data-m="1" aria-label="Next month">›</button></div><div class="ft-days">` +
                  "SAT SUN MON TUE WED THU FRI"
                    .split(" ")
                    .map((d) => `<small>${d}</small>`)
                    .join("");
                for (let i = 0; i < 42; i++) {
                  const d = new Date(y, m, i - lead + 1),
                    s = iso(d);
                  h += `<button type="button" data-d="${s}" class="${d.getDay() == 5 ? "ft-fri" : ""} ${d.getMonth() != m ? "ft-off" : ""} ${s == (target.value || now) ? "ft-sel" : ""}">${d.getDate()}</button>`;
                }
                const t = new Date(),
                  yd = new Date();
                yd.setDate(t.getDate() - 1);
                $("#ft-cal").innerHTML =
                  h +
                  `</div><div class="ft-head"><span><button type="button" class="ft-soft" data-d="${iso(t)}">Today</button> <button type="button" class="ft-soft" data-d="${iso(yd)}">Yesterday</button></span><button type="button" data-d="">Clear</button></div>`;
              }
              function openCal(el) {
                target = el;
                view = el.value ? new Date(el.value + "T00:00") : new Date();
                cal();
                const c = $("#ft-cal"),
                  b = el.getBoundingClientRect();
                c.hidden = false;
                c.style.left =
                  Math.max(8, Math.min(b.left, innerWidth - 300)) + "px";
                c.style.top =
                  Math.max(
                    8,
                    Math.min(b.bottom + 6, innerHeight - c.offsetHeight - 8),
                  ) + "px";
              }
              const closeCal = () => ($("#ft-cal").hidden = true);
              const NAMES = {
                Company: ["Shangu Apparels", "Shangu Knit"],
                "A/C Holder": ["Rakib Hasan", "Nusrat Jahan", "Tanvir Ahmed"],
              };
              let lines = [],
                dirty = false,
                armed = false;
              const blank = () => ({ f: "", n: "", t: "", r: "" });
              const opts = (a, v) =>
                ["", ...a]
                  .map(
                    (x) =>
                      `<option value="${x}" ${x === v ? "selected" : ""}>${x || "Select"}</option>`,
                  )
                  .join("");
              function sum() {
                const t = (k) =>
                  lines.reduce((a, l) => a + (l.f == k ? +l.t || 0 : 0), 0);
                $("#ft-sum").innerHTML =
                  `Company <b>${money(t("Company"))}</b> &nbsp; A/C Holder <b>${money(t("A/C Holder"))}</b>`;
              }
              function draw() {
                $("#ft-ln").innerHTML = lines
                  .map(
                    (l, i) =>
                      `<tr data-i="${i}"><td data-l="SL">${i + 1}</td><td data-l="For *"><select data-k="f" aria-label="For">${opts(Object.keys(NAMES), l.f)}</select></td><td data-l="Name *"><select data-k="n" aria-label="Name" ${l.f ? "" : "disabled"}>${opts(NAMES[l.f] || [], l.n)}</select></td><td data-l="Target (USD) *"><input class="ft-n" data-k="t" type="number" min="0" step="0.01" inputmode="decimal" value="${esc(l.t)}" aria-label="Target USD"></td><td data-l="Remarks"><input data-k="r" maxlength="120" value="${esc(l.r)}" aria-label="Line remarks"></td><td data-l=""><button type="button" class="ft-dark ft-x" data-del="${i}" aria-label="Remove line ${i + 1}">✕</button></td></tr>`,
                  )
                  .join("");
                sum();
              }
              function view_(entry) {
                $("#ft-entry").hidden = !entry;
                $("#ft-list").hidden = entry;
                closeCal();
                scrollTo(0, 0);
              }
              function edit(r) {
                editing = r;
                dirty = armed = false;
                $("#ft-err").textContent = "";
                $("#ft-ok").hidden = true;
                $("#ft-s").value = r ? r.start : "";
                $("#ft-e").value = r ? r.end : "";
                $("#ft-rem").value = r ? r.rem : "";
                lines =
                  r && r.lines ? r.lines.map((l) => ({ ...l })) : [blank()];
                draw();
                view_(true);
              }
              function save() {
                const start = $("#ft-s").value,
                  end = $("#ft-e").value,
                  keys = lines.map((l) => l.f + "|" + l.n);
                let bad = -1,
                  key = "";
                lines.some((l, i) => {
                  key = !l.f ? "f" : !l.n ? "n" : !(+l.t > 0) ? "t" : "";
                  if (key) bad = i;
                  return key;
                });
                const err =
                  !start || !end
                    ? "Choose a start date and an end date."
                    : end < start
                      ? "End date must be on or after the start date."
                      : !lines.length
                        ? "Add at least one target line."
                        : bad >= 0
                          ? `Line ${bad + 1}: ${{ f: "choose what the target is for", n: "choose a name", t: "enter a target above 0" }[key]}.`
                          : new Set(keys).size < keys.length
                            ? "The same name is on two lines. Keep one."
                            : data.some(
                                  (r) =>
                                    r !== editing &&
                                    start <= r.end &&
                                    end >= r.start,
                                )
                              ? "These dates overlap another target."
                              : "";
                $("#ft-err").textContent = err;
                R.querySelectorAll(".ft-bad").forEach((x) =>
                  x.classList.remove("ft-bad"),
                );
                if (err) {
                  if (bad >= 0) {
                    const el = $(
                      `#ft-ln tr[data-i="${bad}"] [data-k="${key}"]`,
                    );
                    el.classList.add("ft-bad");
                    el.focus();
                  }
                  return;
                }
                const total = (k) =>
                    lines.some((l) => l.f == k)
                      ? lines.reduce((a, l) => a + (l.f == k ? +l.t : 0), 0)
                      : null,
                  r = editing || { no: "", got: 0 };
                r.no = r.no || "FT-" + String(++seq).padStart(3, "0");
                Object.assign(r, {
                  start,
                  end,
                  co: total("Company"),
                  ac: total("A/C Holder"),
                  rem: $("#ft-rem").value.trim(),
                  lines: lines.map((l) => ({ ...l })),
                });
                if (!editing) data.unshift(r);
                data.sort((a, b) => b.start.localeCompare(a.start));
                f = { from: "", to: "", q: "" };
                ["#ft-from", "#ft-to", "#ft-q"].forEach(
                  (x) => ($(x).value = ""),
                );
                render();
                view_(false);
                $("#ft-ok").textContent = r.no + " saved.";
                $("#ft-ok").hidden = false;
              }
              const touch = () => {
                dirty = true;
                armed = false;
                $("#ft-err").textContent = "";
              };
              function register() {
                if (dirty && !armed) {
                  armed = true;
                  $("#ft-err").textContent =
                    "Changes are not saved. Press Register again to leave.";
                  return;
                }
                view_(false);
              }
              $("#ft-reg").addEventListener("click", register);
              $("#ft-add").addEventListener("click", () => {
                lines.push(blank());
                touch();
                draw();
                $("#ft-ln tr:last-child select").focus();
              });
              $("#ft-entry").addEventListener("input", (e) => {
                const k = e.target.dataset.k;
                touch();
                e.target.classList.remove("ft-bad");
                if (!k) return;
                const l = lines[e.target.closest("tr").dataset.i];
                l[k] = e.target.value;
                if (k == "f") {
                  l.n = "";
                  draw();
                } else sum();
              });
              document.addEventListener("keydown", (e) => {
                if (
                  (e.ctrlKey || e.metaKey) &&
                  e.key.toLowerCase() == "s" &&
                  !$("#ft-entry").hidden
                ) {
                  e.preventDefault();
                  save();
                }
              });
              const show = () => {
                f = {
                  from: $("#ft-from").value,
                  to: $("#ft-to").value,
                  q: $("#ft-q").value.trim().toLowerCase(),
                };
                render();
              };
              $("#ft-show").addEventListener("click", show);
              $("#ft-save").addEventListener("click", save);
              R.addEventListener("keydown", (e) => {
                if (
                  e.key == "Enter" &&
                  e.target.matches("input:not([readonly])")
                )
                  e.target.id == "ft-q" && show();
              });
              $("#ft-q").addEventListener("input", (e) => {
                f.q = e.target.value.trim().toLowerCase();
                render();
              });
              $("#ft-xl").addEventListener("click", () => {
                const q = (x) =>
                  '"' +
                  String(x ?? "")
                    .replace(/^[=+\-@]/, "'$&")
                    .replace(/"/g, '""') +
                  '"';
                const csv = [
                  H,
                  ...list.map((r) => [
                    r.no,
                    r.start,
                    r.end,
                    r.co,
                    r.ac,
                    r.got,
                    r.rem,
                  ]),
                ]
                  .map((a) => a.map(q).join(","))
                  .join("\r\n");
                const a = document.createElement("a");
                a.href = URL.createObjectURL(
                  new Blob(["\ufeff" + csv], { type: "text/csv" }),
                );
                a.download = "financial-target.csv";
                a.click();
                setTimeout(() => URL.revokeObjectURL(a.href), 1000);
              });
              $("#ft-new").addEventListener("click", () => edit(null));
              const row = (e) => {
                const t = e.target.closest("tr");
                if (t) edit(list[t.dataset.i]);
              };
              $("#ft-tb").addEventListener("click", row);
              $("#ft-tb").addEventListener("keydown", (e) => {
                if (e.key == "Enter") {
                  e.preventDefault();
                  row(e);
                }
              });
              R.addEventListener("click", (e) => {
                const t = e.target,
                  d = t.dataset;
                if (t.classList.contains("ft-d")) openCal(t);
                else if (d.m) {
                  view = new Date(
                    view.getFullYear(),
                    view.getMonth() + +d.m,
                    1,
                  );
                  cal();
                } else if (d.d !== undefined) {
                  target.value = d.d;
                  if (target.closest("#ft-entry")) touch();
                  closeCal();
                } else if (d.s) {
                  const el = $("#" + d.s),
                    x = el.value ? new Date(el.value + "T00:00") : new Date();
                  x.setDate(x.getDate() + +d.n);
                  el.value = iso(x);
                  touch();
                } else if (d.del !== undefined) {
                  lines.splice(+d.del, 1);
                  if (!lines.length) lines.push(blank());
                  touch();
                  draw();
                }
              });
              R.addEventListener("change", (e) => {
                if (e.target.id == "ft-y") {
                  view = new Date(+e.target.value, view.getMonth(), 1);
                  cal();
                }
              });
              document.addEventListener("pointerdown", (e) => {
                if (!e.target.closest("#ft-cal,.ft-d")) closeCal();
              });
              document.addEventListener("keydown", (e) => {
                if (e.key == "Escape") closeCal();
              });
              render();
            })();
          </script>
        </main>

@endsection

@push('scripts')

@endpush
