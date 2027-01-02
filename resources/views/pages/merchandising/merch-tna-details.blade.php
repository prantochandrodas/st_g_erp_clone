@extends('layouts.app')

@section('title', 'merch-tna-details · ST G-ERP')
@section('heading', 'merch-tna-details — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <div id="tnd">
            <style>
              #tnd {
                --a: #5348c9;
                --ink: #141821;
                --mu: #667085;
                --ln: #e7e9ef;
                --r: #b91c1c;
                --g: #0b7a52;
                font-family: Inter, system-ui, sans-serif;
                color: var(--ink);
              }
              #tnd * {
                box-sizing: border-box;
              }
              #tnd [hidden] {
                display: none !important;
              }
              #tnd .td-box {
                background: #fff;
                border: 1px solid var(--ln);
                border-radius: 12px;
              }
              #tnd .td-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
                padding: 14px 16px;
              }
              #tnd input,
              #tnd select,
              #tnd button {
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
              #tnd button {
                cursor: pointer;
              }
              #tnd :focus-visible {
                outline: 2px solid var(--a);
                outline-offset: 1px;
              }
              #tnd #td-job {
                width: 120px;
              }
              #tnd .td-dark {
                background: #111318;
                border-color: #111318;
                color: #fff;
                font-weight: 600;
                padding: 0 15px;
              }
              #tnd .td-sum {
                padding: 4px 16px 16px;
                font-size: 12.5px;
              }
              #tnd .td-sum b {
                font-weight: 700;
              }
              #tnd .td-sum .td-late {
                margin: 0;
              }
              #tnd .td-wrap {
                overflow: auto;
                max-height: calc(100vh - 248px);
                min-height: 240px;
              }
              #tnd table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                font-size: 12.5px;
                white-space: nowrap;
                margin: 0;
              }
              #tnd th {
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
              #tnd th button {
                border: 0;
                background: none;
                padding: 0;
                height: auto;
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                color: #5c6370;
              }
              #tnd td {
                padding: 7px 8px;
                border-bottom: 1px solid #eef0f4;
                background: #fff;
              }
              #tnd tbody tr:hover td {
                background: #f5f5ff;
              }
              #tnd th:first-child,
              #tnd td:first-child {
                position: sticky;
                left: 0;
                z-index: 1;
                border-right: 1px solid var(--ln) !important;
              }
              #tnd th:first-child {
                z-index: 3;
              }
              #tnd .td-job {
                font-weight: 700;
              }
              #tnd .td-late {
                color: var(--r);
                font-weight: 700;
              }
              #tnd .td-done {
                color: var(--g);
              }
              #tnd .td-pend {
                color: #935a00;
              }
              #tnd .td-empty {
                padding: 20px 16px;
                color: var(--mu);
                font-size: 13.5px;
              }
              #tnd .td-more,
              #tnd .td-srt {
                display: none;
              }
              @media (max-width: 767px) {
                #tnd input,
                #tnd select,
                #tnd button {
                  height: 40px;
                }
                #tnd input,
                #tnd select {
                  font-size: 16px;
                }
                #tnd .td-bar {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                }
                #tnd .td-bar > * {
                  width: 100%;
                  min-width: 0;
                }
                #tnd #td-job {
                  width: 100%;
                }
                #tnd .td-srt {
                  display: block;
                }
                #tnd .td-main {
                  background: none;
                  border: 0;
                }
                #tnd .td-bar,
                #tnd .td-sum {
                  background: #fff;
                }
                #tnd .td-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #tnd table,
                #tnd tbody {
                  display: block;
                  white-space: normal;
                }
                #tnd thead {
                  display: none;
                }
                #tnd tbody tr {
                  display: grid;
                  grid-template-columns: 1fr 1fr;
                  margin-top: 10px;
                  border: 1px solid var(--ln);
                  border-radius: 12px;
                  overflow: hidden;
                  background: #fff;
                }
                #tnd td {
                  display: none;
                  border: 0;
                  padding: 6px 12px;
                  min-width: 0;
                  overflow-wrap: anywhere;
                  position: static !important;
                  background: none !important;
                }
                #tnd td::before {
                  content: attr(data-l);
                  display: block;
                  font-size: 10.5px;
                  font-weight: 500;
                  color: var(--mu);
                }
                #tnd tr.td-open td,
                #tnd td[data-c="3"],
                #tnd td[data-c="13"],
                #tnd td[data-c="14"],
                #tnd td[data-c="15"],
                #tnd td[data-c="16"],
                #tnd td[data-c="19"] {
                  display: block;
                }
                #tnd td[data-c="13"] {
                  grid-column: 1/-1;
                  order: -1;
                  font-weight: 700;
                  font-size: 13.5px;
                  border-bottom: 1px solid var(--ln);
                  padding: 10px 12px;
                }
                #tnd td.td-more {
                  display: block;
                  grid-column: 1/-1;
                  order: 2;
                  padding: 4px 12px 10px;
                }
                #tnd .td-more::before {
                  display: none;
                }
                #tnd .td-more button {
                  width: 100%;
                  height: 36px;
                  color: var(--a);
                }
              }
              @media print {
                #tnd .td-bar,
                #tnd .td-more {
                  display: none !important;
                }
                #tnd .td-wrap {
                  max-height: none;
                  overflow: visible;
                }
                #tnd table {
                  font-size: 5.5pt;
                  white-space: normal;
                }
                #tnd th,
                #tnd td {
                  position: static !important;
                  padding: 1px !important;
                }
              }
            </style>
            <div class="td-box td-main">
              <div class="td-bar">
                <select id="td-co" aria-label="Company">
                  <option value="">All companies</option>
                  <option>FKCL</option>
                </select>
                <input id="td-by" placeholder="Buyer" aria-label="Buyer" />
                <input
                  id="td-job"
                  placeholder="Job No"
                  aria-label="Job No"
                  inputmode="numeric"
                />
                <select id="td-st" aria-label="Status">
                  <option value="">Every status</option>
                  <option>Late</option>
                  <option>Pending</option>
                  <option>Done</option>
                </select>
                <button type="button" class="td-dark" id="td-go">Filter</button>
                <select class="td-srt" id="td-srt" aria-label="Sort">
                  <option value="">Default order</option>
                  <option value="15">Plan start date</option>
                  <option value="19">Status</option>
                </select>
              </div>
              <div class="td-sum" id="td-sum" aria-live="polite"></div>
              <div class="td-wrap">
                <table>
                  <thead>
                    <tr id="td-hd"></tr>
                  </thead>
                  <tbody id="td-tb"></tbody>
                </table>
                <div class="td-empty" id="td-empty" hidden>
                  No activity matches. Change the buyer, Job No or status.
                </div>
              </div>
            </div>
          </div>
          <script>
            (function () {
              const R = document.getElementById("tnd"),
                $ = (s) => R.querySelector(s);
              const AS_OF = "2026-12-28";
              /* activity group, activity */
              const ACT = `ORDER INFORMATION|MASTER PO RECEIVE
FABRIC|FABRIC BOOKING
FABRIC|FABRIC ETD (Estimation Date Of Dispatch)
FABRIC|FABRIC ETA (Estimation Date Of Arrival)
FABRIC|FABRIC INHOUSE IN STORE
FABRIC|FABRIC INSPECTION & INVENTORY
FABRIC|SAMPLE/PP FABRIC RCV
ACCESSORIES|TRIMS BOOKING
ACCESSORIES|TRIMS INHOUSE (STORE)
PRODUCTION|PP MEETING
PRODUCTION|SEWING START
PRODUCTION|FINISHING START
PRODUCTION|FINAL INSPECTION
PRODUCTION|EX FACTORY`
                .split("\n")
                .map((x) => x.split("|"));
              /* job, style, PO, plan dates (MM-DD, a year is added when it is not 2026), actual date of fabric booking */
              const JOBS = [
                [
                  26500005,
                  "MD7MC57302 - BOYS SHORT PANT (140-160)",
                  "MD7MC57302",
                  "10-10 09-16 10-21 11-10 10-28 10-30 10-28 10-21 10-21 11-10 11-11 11-12 12-09 12-09",
                  "2026-11-17",
                ],
                [
                  26500001,
                  "CRP27N58301-GIRLS LONG PANT (140-160)",
                  "CRP27N58301",
                  "10-14 10-18 11-15 12-01 12-08 12-09 12-08 11-15 11-15 12-15 12-16 12-17 2027-01-12 2027-01-12",
                  "2026-10-26",
                ],
              ];
              const data = JOBS.flatMap(([job, style, po, dates, booked]) =>
                dates.split(" ").map((d, i) => {
                  const plan = d.length > 5 ? d : "2026-" + d,
                    act = i == 1 ? booked : "",
                    st = act ? "Done" : plan < AS_OF ? "Late" : "Pending";
                  return {
                    co: "FKCL",
                    v: [
                      job,
                      style,
                      "Arif Moinuddin",
                      job,
                      style,
                      po,
                      "MARUBENI FASHION LINK, LTD (JAP)",
                      "",
                      "MANNAN",
                      "Sum",
                      "",
                      "",
                      ACT[i][0],
                      ACT[i][1],
                      "MD TAKBIR ALAM EMON",
                      plan,
                      plan,
                      act,
                      act,
                      st,
                    ],
                  };
                }),
              );
              const H = [
                "TNA No",
                "TNA Name",
                "Account Holder",
                "Job No",
                "Style",
                "PO No.",
                "Buyer",
                "Buyer Department",
                "Merchant",
                "Season",
                "Shipment Date",
                "Lead Day",
                "Activity Group",
                "Activity",
                "Responsible",
                "Plan Start",
                "Plan End",
                "Actual Start",
                "Actual End",
                "Status",
              ];
              const CLS = {
                Late: "td-late",
                Done: "td-done",
                Pending: "td-pend",
              };
              let f = { co: "", by: "", job: "", st: "" },
                sort = null,
                dir = 1;
              function render() {
                const L = data.filter(
                  (r) =>
                    (!f.co || r.co == f.co) &&
                    r.v[6].toLowerCase().includes(f.by) &&
                    String(r.v[3]).includes(f.job) &&
                    (!f.st || r.v[19] == f.st),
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
                $("#td-hd").innerHTML = H.map(
                  (h, i) =>
                    `<th aria-sort="${sort === i ? (dir > 0 ? "ascending" : "descending") : "none"}"><button type="button" data-s="${i}">${h}${sort === i ? (dir > 0 ? " ▲" : " ▼") : ""}</button></th>`,
                ).join("");
                $("#td-tb").innerHTML = L.map(
                  (r) =>
                    `<tr>${r.v.map((x, i) => `<td data-l="${H[i]}" data-c="${i}" class="${i == 3 ? "td-job" : i == 19 ? CLS[x] : ""}">${x === "" ? "<wbr>" : x}</td>`).join("")}<td class="td-more"><button type="button" aria-expanded="false">Show all details</button></td></tr>`,
                ).join("");
                $("#td-empty").hidden = !!L.length;
                $("#td-sum").innerHTML =
                  `Total Record <b>${L.length}</b> · Late <b class="td-late">${L.filter((r) => r.v[19] == "Late").length}</b>`;
              }
              function apply() {
                f = {
                  co: $("#td-co").value,
                  by: $("#td-by").value.trim().toLowerCase(),
                  job: $("#td-job").value.trim(),
                  st: $("#td-st").value,
                };
                render();
              }
              $("#td-go").addEventListener("click", apply);
              ["#td-co", "#td-st"].forEach((s) =>
                $(s).addEventListener("change", apply),
              );
              ["#td-by", "#td-job"].forEach((s) =>
                $(s).addEventListener("input", apply),
              );
              $("#td-srt").addEventListener("change", (e) => {
                sort = e.target.value ? +e.target.value : null;
                dir = 1;
                render();
              });
              $("#td-hd").addEventListener("click", (e) => {
                const b = e.target.closest("button");
                if (!b) return;
                const i = +b.dataset.s;
                dir = sort === i ? -dir : 1;
                sort = i;
                render();
              });
              $("#td-tb").addEventListener("click", (e) => {
                const b = e.target.closest(".td-more button");
                if (!b) return;
                const o = b.closest("tr").classList.toggle("td-open");
                b.textContent = o ? "Show less" : "Show all details";
                b.setAttribute("aria-expanded", o);
              });
              render();
            })();
          </script>
        </main>

@endsection

@push('scripts')

@endpush
