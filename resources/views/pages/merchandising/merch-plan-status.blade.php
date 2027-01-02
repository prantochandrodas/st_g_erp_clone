@extends('layouts.app')

@section('title', 'merch-plan-status · ST G-ERP')
@section('heading', 'merch-plan-status — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <div id="pst">
            <style>
              #pst {
                --a: #5348c9;
                --ink: #141821;
                --mu: #667085;
                --ln: #e7e9ef;
                font-family: Inter, system-ui, sans-serif;
                color: var(--ink);
              }
              #pst * {
                box-sizing: border-box;
              }
              #pst [hidden] {
                display: none !important;
              }
              #pst .ps-box {
                background: #fff;
                border: 1px solid var(--ln);
                border-radius: 12px;
              }
              #pst .ps-bar,
              #pst .ps-date {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
              }
              #pst .ps-bar {
                padding: 14px 16px;
              }
              #pst .ps-date {
                flex-wrap: nowrap;
                gap: 4px;
              }
              #pst input,
              #pst select,
              #pst button {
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
              #pst button {
                cursor: pointer;
              }
              #pst :focus-visible {
                outline: 2px solid var(--a);
                outline-offset: 1px;
              }
              #pst #ps-job {
                width: 120px;
              }
              #pst .ps-d {
                width: 132px;
                cursor: pointer;
              }
              #pst .ps-arr {
                padding: 0 8px;
                color: var(--mu);
              }
              #pst .ps-lb {
                font-size: 13px;
                color: var(--mu);
              }
              #pst .ps-dark {
                background: #111318;
                border-color: #111318;
                color: #fff;
                font-weight: 600;
                padding: 0 15px;
              }
              #pst .ps-soft {
                background: #eeeefd;
                border-color: #eeeefd;
                color: var(--a);
              }
              #pst .ps-sum {
                padding: 4px 16px 16px;
                font-size: 12.5px;
              }
              #pst .ps-wrap {
                overflow: auto;
                max-height: calc(100vh - 280px);
                min-height: 240px;
              }
              #pst table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                font-size: 12.5px;
                white-space: nowrap;
                margin: 0;
              }
              #pst th {
                position: sticky;
                top: 0;
                z-index: 2;
                background: #fff !important;
                text-align: left;
                padding: 11px 8px !important;
                border-top: 2px solid #111 !important;
                border-bottom: 1px solid var(--ln) !important;
                box-shadow: none;
              }
              #pst th.ps-smv {
                border-top-color: #6d28d9 !important;
              }
              #pst th button {
                border: 0;
                background: none;
                padding: 0;
                height: auto;
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                color: #5c6370;
              }
              #pst td {
                padding: 7px 8px;
                border-bottom: 1px solid #eef0f4;
                background: #fff;
              }
              #pst tbody tr:hover td {
                background: #f5f5ff;
              }
              #pst .ps-job {
                font-weight: 700;
              }
              #pst .ps-nil {
                color: #aab1bf;
              }
              #pst .ps-foot {
                padding: 11px 16px;
                font-size: 12px;
                color: var(--mu);
                border-top: 1px solid var(--ln);
              }
              #pst .ps-empty {
                padding: 20px 16px;
                color: var(--mu);
                font-size: 13.5px;
              }
              #pst .ps-more,
              #pst .ps-srt {
                display: none;
              }
              #pst .ps-cal {
                position: fixed;
                z-index: 1400;
                width: 292px;
                padding: 12px;
                box-shadow: 0 16px 40px #10182833;
              }
              #pst .ps-head {
                display: flex;
                justify-content: space-between;
                align-items: center;
              }
              #pst .ps-days {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 2px;
                text-align: center;
                margin: 8px 0;
              }
              #pst .ps-days button {
                border-color: transparent;
                padding: 0;
                height: 34px;
              }
              #pst .ps-days small {
                font-size: 10px;
                font-weight: 700;
                color: #8a93a3;
                padding: 4px 0;
              }
              #pst .ps-days .ps-fri {
                color: #d92d47;
              }
              #pst .ps-days .ps-off {
                opacity: 0.35;
              }
              #pst .ps-days .ps-sel {
                border-color: var(--a);
                background: #eeeefd;
                color: var(--a);
                font-weight: 700;
              }
              @media (max-width: 767px) {
                #pst input,
                #pst select,
                #pst button {
                  height: 40px;
                }
                #pst input,
                #pst select {
                  font-size: 16px;
                }
                #pst .ps-bar {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                }
                #pst .ps-bar > * {
                  width: 100%;
                  min-width: 0;
                }
                #pst #ps-job {
                  width: 100%;
                }
                #pst .ps-date,
                #pst .ps-lb {
                  grid-column: 1/-1;
                }
                #pst .ps-d {
                  flex: 1;
                  min-width: 0;
                  width: 100%;
                }
                #pst .ps-srt {
                  display: block;
                }
                #pst .ps-main {
                  background: none;
                  border: 0;
                }
                #pst .ps-bar,
                #pst .ps-sum {
                  background: #fff;
                }
                #pst .ps-foot {
                  border: 0;
                }
                #pst .ps-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #pst table,
                #pst tbody {
                  display: block;
                  white-space: normal;
                }
                #pst thead {
                  display: none;
                }
                #pst tbody tr {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                  margin-top: 10px;
                  border: 1px solid var(--ln);
                  border-radius: 12px;
                  overflow: hidden;
                  background: #fff;
                }
                #pst td {
                  display: none;
                  border: 0;
                  padding: 6px 12px;
                  min-width: 0;
                  overflow-wrap: anywhere;
                  background: none !important;
                }
                #pst td::before {
                  content: attr(data-l);
                  display: block;
                  font-size: 10.5px;
                  font-weight: 500;
                  color: var(--mu);
                }
                #pst tr.ps-open td,
                #pst td[data-c="2"],
                #pst td[data-c="4"],
                #pst td[data-c="7"],
                #pst td[data-c="9"],
                #pst td[data-c="10"],
                #pst td[data-c="11"] {
                  display: block;
                }
                #pst td[data-c="2"] {
                  grid-column: 1/-1;
                  order: -1;
                  font-weight: 700;
                  font-size: 13.5px;
                  border-bottom: 1px solid var(--ln);
                  padding: 10px 12px;
                }
                #pst td.ps-more {
                  display: block;
                  grid-column: 1/-1;
                  order: 2;
                  padding: 4px 12px 10px;
                }
                #pst .ps-more::before {
                  display: none;
                }
                #pst .ps-more button {
                  width: 100%;
                  height: 36px;
                  color: var(--a);
                }
                #pst .ps-cal {
                  left: 8px !important;
                  right: 8px;
                  bottom: 8px;
                  top: auto !important;
                  width: auto;
                }
              }
              @media print {
                #pst .ps-bar,
                #pst .ps-more,
                #pst .ps-cal {
                  display: none !important;
                }
                #pst .ps-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #pst table {
                  font-size: 6pt;
                  white-space: normal;
                }
                #pst th,
                #pst td {
                  position: static !important;
                  padding: 1px !important;
                }
              }
            </style>
            <div class="ps-box ps-main">
              <div class="ps-bar">
                <select id="ps-co" aria-label="Company">
                  <option value="">All companies</option>
                  <option>FKCL</option>
                </select>
                <input id="ps-by" placeholder="Buyer" aria-label="Buyer" />
                <input
                  id="ps-job"
                  placeholder="Job No"
                  aria-label="Job No"
                  inputmode="numeric"
                />
                <span class="ps-lb">PCD</span
                ><span class="ps-date" data-k="from"></span
                ><span class="ps-date" data-k="to"></span>
                <select id="ps-st" aria-label="Status">
                  <option value="">Active + closed</option>
                  <option>Active</option>
                  <option>Closed</option>
                </select>
                <button type="button" class="ps-dark" id="ps-go">Filter</button>
                <select class="ps-srt" id="ps-srt" aria-label="Sort">
                  <option value="">Default order</option>
                  <option value="10">PCD</option>
                  <option value="11">Delivery date</option>
                </select>
              </div>
              <div class="ps-sum" id="ps-sum" aria-live="polite"></div>
              <div class="ps-wrap">
                <table>
                  <thead>
                    <tr id="ps-hd"></tr>
                  </thead>
                  <tbody id="ps-tb"></tbody>
                </table>
                <div class="ps-empty" id="ps-empty" hidden>
                  No batch matches. Change the buyer, Job No, PCD dates or
                  status.
                </div>
              </div>
              <div class="ps-foot">
                Material Inhouse, Accepted and Validate dates were not in the
                old system's export, so they show "—".
              </div>
            </div>
            <div class="ps-box ps-cal" id="ps-cal" hidden></div>
          </div>
          <script>
            (function () {
              const R = document.getElementById("pst"),
                $ = (s) => R.querySelector(s);
              /* merchandiser~holder, buyer, style, job, season, smv, batch, lot, qty, pcd (MM-DD), del (MM-DD), closed */
              const P = {
                e: ["Md. Emran Kibria", "Emran Kibria"],
                m: ["Mr. Md Monirul Islam", "Ratan Kanti Kar"],
                r: ["Mr. Md Rashedul Islam", "Mahbubul Alam"],
                f: ["Mr. Md Rashedul Islam", "Mohammad Fazlul Haque"],
                o: ["Mr. Md. Osman Gani", "Mahbubul Alam"],
                n: ["MR. Masud Rana Munna", "Ratan Kanti Kar"],
              };
              const PZ = "PIAZZA (TAG)",
                RB = "REEBOK- USA LEGWEAR",
                PM = "PACEMARK INVESTMENTS LIMITED",
                BL = "D_17_BALLOON__LADIES TROUSERS";
              const data = [
                [
                  "e",
                  "PEPCO (POLAND)",
                  "SS27LO70- GRANADA SKY",
                  26168001,
                  "SUMMER",
                  13,
                  "SS27LO70-GRANADA SKY",
                  1,
                  101040,
                  "11-30",
                  "11-30",
                ],
                [
                  "m",
                  PZ,
                  "CORBM048",
                  25119052,
                  "SUMMER",
                  21,
                  "96674",
                  1,
                  4218,
                  "11-15",
                  "11-30",
                ],
                [
                  "m",
                  PZ,
                  "SH031",
                  26119030,
                  "SUMMER",
                  18,
                  "97867",
                  1,
                  4390,
                  "11-15",
                  "11-30",
                ],
                [
                  "m",
                  PZ,
                  "CORCA048",
                  25119055,
                  "SUMMER",
                  21,
                  "96672",
                  1,
                  4251,
                  "11-10",
                  "11-25",
                ],
                [
                  "f",
                  "SHANGHAI TEXTILE IMPORT & EXPORT CO. LTD",
                  BL,
                  25285009,
                  "Summer",
                  21,
                  BL,
                  "",
                  1000,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  RB,
                  "JOGGER - REPEAT 2",
                  25298005,
                  "Summer",
                  18,
                  "4500041738 - HANGING PACKED",
                  "",
                  2544,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  RB,
                  "TOPS - REPEAT 2",
                  25298006,
                  "Summer",
                  18,
                  "4500041738- HANGING",
                  "",
                  2172,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  RB,
                  "TOPS - REPEAT 2",
                  25298006,
                  "Summer",
                  18,
                  "4500041738- BOX PACKED",
                  "",
                  1932,
                  "11-10",
                  "11-30",
                ],
                [
                  "m",
                  "UCM SPORTSWEAR SRL",
                  "ART.BM044",
                  25310010,
                  "Summer",
                  18,
                  "TBA",
                  1,
                  17000,
                  "11-10",
                  "11-15",
                  1,
                ],
                [
                  "n",
                  PZ,
                  "CORCM050",
                  26119033,
                  "SUMMER",
                  18,
                  "96666",
                  1,
                  13533,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  "ATLAS",
                  "S5126",
                  26302005,
                  "Summer",
                  18,
                  "4100057891",
                  "",
                  4573,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  "ATLAS",
                  "S5126",
                  26302005,
                  "Summer",
                  18,
                  "4100057892",
                  "",
                  4910,
                  "11-10",
                  "11-30",
                ],
                [
                  "o",
                  "ATLAS",
                  "S5141",
                  26302006,
                  "Summer",
                  17,
                  "4100057893",
                  "",
                  4963,
                  "11-10",
                  "11-28",
                ],
                [
                  "o",
                  "ATLAS",
                  "S5141",
                  26302006,
                  "Summer",
                  17,
                  "4100057894",
                  "",
                  4966,
                  "11-10",
                  "11-28",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "597250--KOHL'S",
                  "",
                  2995,
                  "11-10",
                  "11-20",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "597240--KOHL'S E-COM",
                  "",
                  205,
                  "11-10",
                  "11-20",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "597252--LIQUORICE",
                  "",
                  290,
                  "11-10",
                  "11-20",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "597255--KOHL'S BULK",
                  "",
                  420,
                  "11-10",
                  "11-20",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "597257--KOHL'S E-COM",
                  "",
                  400,
                  "11-10",
                  "11-20",
                ],
                [
                  "r",
                  PM,
                  "J98208",
                  26369013,
                  "Summer",
                  20,
                  "453002--FRED MEYER",
                  "",
                  0,
                  "11-10",
                  "11-20",
                  1,
                ],
              ].map((a) => ({
                co: "FKCL",
                st: a[11] ? "Closed" : "Active",
                v: [
                  ...P[a[0]],
                  ...a.slice(1, 9),
                  "2026-" + a[9],
                  "2026-" + a[10],
                  "",
                  "",
                  "",
                ],
              }));
              const H = [
                "Merchandiser",
                "Account Holder",
                "Buyer",
                "Style",
                "Job No",
                "Season",
                "SMV",
                "Batch No",
                "Lot",
                "Batch Quantity",
                "PCD",
                "Del Date",
                "Material Inhouse Date",
                "Accepted Date",
                "Validate Date",
              ];
              let f = { co: "", by: "", job: "", st: "" },
                range = { from: "", to: "" },
                sort = null,
                dir = 1,
                open = null,
                view;
              const iso = (d) =>
                d.getFullYear() +
                "-" +
                String(d.getMonth() + 1).padStart(2, "0") +
                "-" +
                String(d.getDate()).padStart(2, "0");
              const show = (x, i) =>
                i == 6
                  ? x.toFixed(1)
                  : i == 9
                    ? x.toLocaleString("en-US")
                    : i > 11 && !x
                      ? '<span class="ps-nil">—</span>'
                      : x === ""
                        ? "<wbr>"
                        : x;
              R.querySelectorAll(".ps-date").forEach((el) => {
                const k = el.dataset.k;
                el.innerHTML = `<button type="button" class="ps-arr" data-s="${k}" data-n="-1" aria-label="Previous day">‹</button><input class="ps-d" id="ps-${k}" readonly placeholder="${k == "from" ? "From" : "To"} date" aria-label="PCD ${k}"><button type="button" class="ps-arr" data-s="${k}" data-n="1" aria-label="Next day">›</button><button type="button" class="ps-soft" data-t="${k}">Today</button>`;
              });
              function render() {
                const L = data.filter(
                  (r) =>
                    (!f.co || r.co == f.co) &&
                    r.v[2].toLowerCase().includes(f.by) &&
                    String(r.v[4]).includes(f.job) &&
                    (!f.st || r.st == f.st) &&
                    (!range.from || r.v[10] >= range.from) &&
                    (!range.to || r.v[10] <= range.to),
                );
                if (sort !== null)
                  L.sort(
                    (a, b) =>
                      String(a.v[sort]).localeCompare(
                        String(b.v[sort]),
                        undefined,
                        { numeric: true },
                      ) * dir,
                  );
                $("#ps-hd").innerHTML = H.map(
                  (h, i) =>
                    `<th class="${i == 6 ? "ps-smv" : ""}" aria-sort="${sort === i ? (dir > 0 ? "ascending" : "descending") : "none"}"><button type="button" data-h="${i}">${h}${sort === i ? (dir > 0 ? " ▲" : " ▼") : ""}</button></th>`,
                ).join("");
                $("#ps-tb").innerHTML = L.map(
                  (r) =>
                    `<tr>${r.v.map((x, i) => `<td data-l="${H[i]}" data-c="${i}" class="${i == 4 ? "ps-job" : ""}">${show(x, i)}</td>`).join("")}<td class="ps-more"><button type="button" aria-expanded="false">Show all details</button></td></tr>`,
                ).join("");
                $("#ps-empty").hidden = !!L.length;
                $("#ps-sum").innerHTML =
                  `Total Record <b>${L.length}</b> · Batch Qty <b>${L.reduce((a, r) => a + r.v[9], 0).toLocaleString("en-US")}</b>`;
              }
              function apply() {
                f = {
                  co: $("#ps-co").value,
                  by: $("#ps-by").value.trim().toLowerCase(),
                  job: $("#ps-job").value.trim(),
                  st: $("#ps-st").value,
                };
                render();
              }
              function setDate(k, v) {
                range[k] = v;
                $("#ps-" + k).value = v;
                if (range.from && range.to && range.from > range.to) {
                  const o = k == "from" ? "to" : "from";
                  range[o] = v;
                  $("#ps-" + o).value = v;
                }
                render();
              }
              function cal() {
                const y = view.getFullYear(),
                  m = view.getMonth(),
                  lead = (new Date(y, m, 1).getDay() + 1) % 7;
                let h =
                  `<div class="ps-head"><button type="button" data-m="-1" aria-label="Previous month">‹</button><b>${view.toLocaleString("en", { month: "long" })} ${y}</b><button type="button" data-m="1" aria-label="Next month">›</button></div><div class="ps-days">` +
                  "SAT SUN MON TUE WED THU FRI"
                    .split(" ")
                    .map((d) => `<small>${d}</small>`)
                    .join("");
                for (let i = 0; i < 42; i++) {
                  const d = new Date(y, m, i - lead + 1),
                    s = iso(d);
                  h += `<button type="button" data-d="${s}" class="${d.getDay() == 5 ? "ps-fri" : ""} ${d.getMonth() != m ? "ps-off" : ""} ${s == (range[open] || iso(new Date())) ? "ps-sel" : ""}">${d.getDate()}</button>`;
                }
                const t = new Date(),
                  p = new Date();
                p.setDate(t.getDate() - 1);
                $("#ps-cal").innerHTML =
                  h +
                  `</div><div class="ps-head"><span><button type="button" class="ps-soft" data-d="${iso(t)}">Today</button> <button type="button" class="ps-soft" data-d="${iso(p)}">Yesterday</button></span><button type="button" data-d="">Clear</button></div>`;
              }
              const closeCal = () => ($("#ps-cal").hidden = true);
              R.addEventListener("click", (e) => {
                const t = e.target.closest("button,.ps-d");
                if (!t) return;
                const d = t.dataset;
                if (t.classList.contains("ps-d")) {
                  open = t.id.slice(3);
                  view = range[open]
                    ? new Date(range[open] + "T00:00")
                    : new Date();
                  cal();
                  const c = $("#ps-cal"),
                    b = t.getBoundingClientRect();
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
                  cal();
                } else if (d.d !== undefined) {
                  closeCal();
                  setDate(open, d.d);
                } else if (d.s) {
                  const x = range[d.s]
                    ? new Date(range[d.s] + "T00:00")
                    : new Date();
                  x.setDate(x.getDate() + +d.n);
                  setDate(d.s, iso(x));
                } else if (d.t) setDate(d.t, iso(new Date()));
                else if (t.id == "ps-go") apply();
                else if (d.h !== undefined) {
                  const i = +d.h;
                  dir = sort === i ? -dir : 1;
                  sort = i;
                  render();
                } else if (t.parentNode.classList.contains("ps-more")) {
                  const o = t.closest("tr").classList.toggle("ps-open");
                  t.textContent = o ? "Show less" : "Show all details";
                  t.setAttribute("aria-expanded", o);
                }
              });
              ["#ps-co", "#ps-st"].forEach((s) =>
                $(s).addEventListener("change", apply),
              );
              ["#ps-by", "#ps-job"].forEach((s) =>
                $(s).addEventListener("input", apply),
              );
              $("#ps-srt").addEventListener("change", (e) => {
                sort = e.target.value ? +e.target.value : null;
                dir = 1;
                render();
              });
              document.addEventListener("pointerdown", (e) => {
                if (!e.target.closest("#ps-cal,.ps-d")) closeCal();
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
