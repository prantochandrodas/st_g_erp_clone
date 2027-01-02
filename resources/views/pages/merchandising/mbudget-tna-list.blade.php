@extends('layouts.app')

@section('title', 'mbudget-tna-list · ST G-ERP')
@section('heading', 'mbudget-tna-list — Floors')

@section('page')
    @include('partials.master-data-tabs')

 <main class="content">
          <div id="tna">
            <style>
              #tna {
                --a: #5348c9;
                --ink: #141821;
                --mu: #667085;
                --ln: #e7e9ef;
                --r: #c0182b;
                font-family: Inter, system-ui, sans-serif;
                color: var(--ink);
              }
              #tna * {
                box-sizing: border-box;
              }
              #tna [hidden] {
                display: none !important;
              }
              #tna .tn-box {
                background: #fff;
                border: 1px solid var(--ln);
                border-radius: 12px;
              }
              #tna .tn-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
                padding: 14px 16px;
              }
              #tna input,
              #tna select,
              #tna button {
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
              #tna button {
                cursor: pointer;
              }
              #tna :focus-visible {
                outline: 2px solid var(--a);
                outline-offset: 1px;
              }
              #tna #tn-st {
                width: 206px;
              }
              #tna #tn-q {
                width: 240px;
              }
              #tna .tn-dark {
                background: #111318;
                border-color: #111318;
                color: #fff;
                font-weight: 600;
                padding: 0 15px;
              }
              #tna .tn-count {
                margin-left: auto;
                font-size: 12.5px;
                color: var(--mu);
              }
              #tna .tn-count b {
                color: var(--ink);
              }
              #tna .tn-count em {
                font-style: normal;
                color: var(--r);
                font-weight: 700;
              }
              #tna .tn-wrap {
                overflow: auto;
                max-height: calc(100vh - 215px);
                min-height: 220px;
              }
              #tna table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                font-size: 12.5px;
                white-space: nowrap;
                margin: 0;
              }
              #tna th {
                position: sticky;
                top: 0;
                z-index: 2;
                background: #fff !important;
                text-align: left;
                padding: 10px 8px !important;
                border-top: 2px solid #111 !important;
                border-bottom: 1px solid var(--ln) !important;
                box-shadow: none;
              }
              #tna th.tn-fs {
                border-top-color: var(--a) !important;
              }
              #tna th button {
                border: 0;
                background: none;
                padding: 0;
                height: auto;
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                color: #5c6370;
              }
              #tna td {
                padding: 7px 8px;
                border-bottom: 1px solid #eef0f4;
                background: #fff;
              }
              #tna tbody tr:hover td {
                background: #f7f7ff;
              }
              #tna .tn-job {
                font-weight: 700;
              }
              #tna .tn-late {
                color: var(--r);
                font-weight: 700;
              }
              #tna .tn-ap {
                font-weight: 700;
              }
              #tna .tn-act {
                text-align: right;
              }
              #tna .tn-act button {
                height: 24px;
                font-size: 11.5px;
                padding: 0 9px;
                border-radius: 6px;
                min-width: 186px;
              }
              #tna .tn-done {
                color: #0b7a52;
                font-weight: 700;
              }
              #tna .tn-empty {
                padding: 20px 16px;
                color: var(--mu);
                font-size: 13.5px;
              }
              #tna .tn-toast {
                position: fixed;
                z-index: 1300;
                left: 50%;
                bottom: 54px;
                transform: translateX(-50%);
                display: flex;
                gap: 14px;
                align-items: center;
                width: max-content;
                max-width: 92vw;
                padding: 8px 8px 8px 16px;
                border-radius: 10px;
                background: #111318;
                color: #fff;
                font-size: 13px;
              }
              #tna .tn-srt {
                display: none;
              }
              @media (min-width: 1400px) {
                #tna th:nth-child(3) {
                  min-width: 300px;
                }
                #tna th:nth-child(4) {
                  min-width: 320px;
                }
              }
              @media (max-width: 767px) {
                #tna input,
                #tna select,
                #tna button {
                  height: 40px;
                }
                #tna input,
                #tna select {
                  font-size: 16px;
                }
                #tna .tn-bar {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                }
                #tna .tn-bar > * {
                  min-width: 0;
                }
                #tna #tn-st,
                #tna #tn-q {
                  width: 100%;
                }
                #tna #tn-q,
                #tna .tn-count {
                  grid-column: 1/-1;
                }
                #tna .tn-count {
                  margin: 0;
                }
                #tna .tn-srt {
                  display: block;
                }
                #tna .tn-main {
                  background: none;
                  border: 0;
                }
                #tna .tn-bar {
                  background: #fff;
                }
                #tna .tn-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #tna table,
                #tna tbody {
                  display: block;
                  white-space: normal;
                }
                #tna thead {
                  display: none;
                }
                #tna tbody tr {
                  display: grid;
                  grid-template-columns: repeat(3, 1fr);
                  margin-top: 10px;
                  border: 1px solid var(--ln);
                  border-radius: 12px;
                  overflow: hidden;
                  background: #fff;
                }
                #tna td {
                  display: block;
                  border: 0;
                  padding: 6px 12px;
                  min-width: 0;
                  overflow-wrap: anywhere;
                }
                #tna td::before {
                  content: attr(data-l);
                  display: block;
                  font-size: 10.5px;
                  font-weight: 500;
                  color: var(--mu);
                }
                #tna td:nth-child(3),
                #tna td:nth-child(4),
                #tna .tn-act {
                  grid-column: 1/-1;
                }
                #tna .tn-act button {
                  width: 100%;
                  height: 38px;
                }
                #tna .tn-act {
                  text-align: left;
                  padding-bottom: 12px;
                }
              }
              @media print {
                #tna .tn-bar,
                #tna .tn-toast,
                #tna .tn-act {
                  display: none !important;
                }
                #tna .tn-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #tna table {
                  font-size: 7pt;
                  white-space: normal;
                }
                #tna th,
                #tna td {
                  position: static !important;
                  padding: 2px !important;
                }
              }
            </style>
            <div class="tn-box tn-main">
              <div class="tn-bar">
                <select id="tn-co" aria-label="Company">
                  <option value="">All companies</option>
                  <option>FKCL</option>
                </select>
                <select id="tn-st" aria-label="Approval step">
                  <option value="">All steps</option>
                  <option value="0">TNA Created</option>
                  <option value="1">Merch Manager approved</option>
                  <option value="2">Management approved</option>
                </select>
                <input
                  type="search"
                  id="tn-q"
                  placeholder="Job No, style or buyer"
                  aria-label="Job No, style or buyer"
                />
                <button type="button" class="tn-dark" id="tn-go">Show</button>
                <select class="tn-srt" id="tn-srt" aria-label="Sort">
                  <option value="">Newest job</option>
                  <option value="8">Most late</option>
                </select>
                <span class="tn-count" id="tn-count" aria-live="polite"></span>
              </div>
              <div class="tn-wrap">
                <table>
                  <thead>
                    <tr id="tn-hd"></tr>
                  </thead>
                  <tbody id="tn-tb"></tbody>
                </table>
                <div class="tn-empty" id="tn-empty" hidden>
                  No job matches. Change the company, step or search.
                </div>
              </div>
            </div>
            <div class="tn-toast" id="tn-toast" role="status" hidden>
              <span></span><button type="button">Undo</button>
            </div>
          </div>
          <script>
            (function () {
              const R = document.getElementById("tna"),
                $ = (s) => R.querySelector(s);
              const MF = "MARUBENI FASHION LINK, LTD (JAP)",
                PB = "PULL&BEAR (SUB)",
                MX = "MAX FASHION",
                SL = "SOL CO.",
                CH = "CHICCA BODY-FASHION GMBH & CO. KG";
              /* job, buyer, style, orderNo, tasks, done, late */
              const data = [
                [
                  26500005,
                  MF,
                  "MD7MC57302 - BOYS SHORT PANT (140-160)",
                  4611,
                  14,
                  1,
                  13,
                ],
                [
                  26500001,
                  MF,
                  "CRP27N58301-GIRLS LONG PANT (140-160)",
                  4607,
                  14,
                  1,
                  11,
                ],
                [26413022, PB, "3660/518", 4599, 11, 2, 9],
                [26413021, PB, "3463/500", 4598, 12, 3, 9],
                [
                  26426001,
                  "STYLLENT GLOBAL-BLUE INC",
                  "31-705",
                  4570,
                  18,
                  0,
                  18,
                ],
                [
                  26418001,
                  "DESIGN POD (CHINA) LIMITED",
                  "EARTH01",
                  4559,
                  18,
                  1,
                  17,
                ],
                [26339005, MX, "B27KBYFSWSH101", 4557, 17, 0, 17],
                [26339004, MX, "B27KBOFSPATH307", 4556, 20, 2, 18],
                [26339003, MX, "B27KBOFESET210 PANT", 4555, 20, 3, 17],
                [26339002, MX, "B27KBOFESET210 SHIRT", 4554, 20, 3, 17],
                [26339001, MX, "B27KBOFSTIDAL309", 4552, 20, 2, 18],
                [26416004, SL, "816-00 / 817-04", 4549, 20, 4, 16],
                [26416003, SL, "PL16-00.", 4548, 19, 3, 16],
                [26416002, SL, "916-00.", 4547, 19, 4, 15],
                [26416001, SL, "544-00", 4546, 19, 4, 15],
                [
                  26415004,
                  CH,
                  "566928 / 900122 MEN´S TROUSERS",
                  4562,
                  14,
                  3,
                  9,
                ],
                [
                  26415003,
                  CH,
                  "543149 / 900121 MEN´S CASUAL SHIRT",
                  4561,
                  14,
                  3,
                  9,
                ],
              ].map((a) => ({
                step: 0,
                by: "",
                v: [a[0], "FKCL", a[1], a[2], a[3], "", a[4], a[5], a[6]],
              }));
              const H = [
                "Job No",
                "Company",
                "Buyer",
                "Style",
                "Order No",
                "First Ship",
                "Tasks",
                "Done",
                "Late",
                "Approval",
                "Last By",
              ];
              const STEP = [
                  "TNA Created",
                  "Merch Manager Approved",
                  "Management Approved",
                ],
                NEXT = ["Approved By Merch Manager", "Approved By Management"];
              let f = { co: "", st: "", q: "" },
                sort = null,
                dir = 1,
                undo = null,
                timer;
              const val = (r, i) => (i == 9 ? r.step : i == 10 ? r.by : r.v[i]);
              function render() {
                const L = data.filter(
                  (r) =>
                    (!f.co || r.v[1] == f.co) &&
                    (f.st === "" || r.step == f.st) &&
                    [r.v[0], r.v[2], r.v[3]]
                      .join(" ")
                      .toLowerCase()
                      .includes(f.q),
                );
                if (sort !== null)
                  L.sort((a, b) => {
                    const x = val(a, sort),
                      y = val(b, sort);
                    return (
                      (typeof x == "number"
                        ? x - y
                        : String(x).localeCompare(y)) * dir
                    );
                  });
                $("#tn-hd").innerHTML =
                  H.map(
                    (h, i) =>
                      `<th class="${i == 5 ? "tn-fs" : ""}" aria-sort="${sort === i ? (dir > 0 ? "ascending" : "descending") : "none"}"><button type="button" data-s="${i}">${h}${sort === i ? (dir > 0 ? " ▲" : " ▼") : ""}</button></th>`,
                  ).join("") + "<th></th>";
                $("#tn-tb").innerHTML = L.map(
                  (r) =>
                    `<tr>${r.v.map((x, i) => `<td data-l="${H[i]}" class="${i == 0 ? "tn-job" : i == 8 && x ? "tn-late" : ""}">${x === "" ? "&nbsp;" : x}</td>`).join("")}<td data-l="Approval" class="tn-ap">${STEP[r.step]}</td><td data-l="Last By">${r.by || "&nbsp;"}</td><td class="tn-act">${r.step < 2 ? `<button type="button" class="tn-dark" data-j="${r.v[0]}">${NEXT[r.step]}</button>` : '<span class="tn-done">✓ Fully approved</span>'}</td></tr>`,
                ).join("");
                $("#tn-empty").hidden = !!L.length;
                $("#tn-count").innerHTML =
                  `<b>${L.length}</b> jobs, <em>${L.reduce((a, r) => a + r.v[8], 0)}</em> late tasks`;
              }
              function apply() {
                f = {
                  co: $("#tn-co").value,
                  st: $("#tn-st").value,
                  q: $("#tn-q").value.trim().toLowerCase(),
                };
                render();
              }
              $("#tn-go").addEventListener("click", apply);
              ["#tn-co", "#tn-st"].forEach((s) =>
                $(s).addEventListener("change", apply),
              );
              $("#tn-q").addEventListener("input", apply);
              $("#tn-srt").addEventListener("change", (e) => {
                sort = e.target.value ? +e.target.value : null;
                dir = -1;
                render();
              });
              $("#tn-hd").addEventListener("click", (e) => {
                const b = e.target.closest("button");
                if (!b) return;
                const i = +b.dataset.s;
                dir = sort === i ? -dir : 1;
                sort = i;
                render();
              });
              $("#tn-tb").addEventListener("click", (e) => {
                const b = e.target.closest("[data-j]");
                if (!b) return;
                const r = data.find((x) => x.v[0] == b.dataset.j),
                  old = { step: r.step, by: r.by };
                r.step++;
                r.by = "System Administrator";
                render();
                undo = () => {
                  Object.assign(r, old);
                  render();
                };
                $("#tn-toast span").textContent =
                  `Job ${r.v[0]}: ${STEP[r.step]}`;
                $("#tn-toast").hidden = false;
                clearTimeout(timer);
                timer = setTimeout(() => ($("#tn-toast").hidden = true), 6000);
              });
              $("#tn-toast button").addEventListener("click", () => {
                undo && undo();
                undo = null;
                $("#tn-toast").hidden = true;
              });
              render();
            })();
          </script>
        </main>
@endsection

@push('scripts')

@endpush
