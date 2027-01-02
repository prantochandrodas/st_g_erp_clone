@extends('layouts.app')

@section('title', 'merch-quotation · ST G-ERP')
@section('heading', 'merch-quotation — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <style>
            #qr {
              background: #fff;
              border: 1px solid #e5e7eb;
              border-radius: 12px;
              overflow: hidden;
              color: #111827;
              font-size: 13px;
              min-width: 0;
            }
            #qr * {
              box-sizing: border-box;
            }
            #qr .tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              padding: 0 6px;
              border-bottom: 1px solid #eef0f3;
            }
            #qr .tabs button {
              flex: none;
              height: 42px;
              margin: 0;
              padding: 0 14px;
              border: 0;
              border-bottom: 2px solid transparent;
              border-radius: 0;
              background: none;
              box-shadow: none;
              color: #64748b;
              font-weight: 600;
              font-size: 13px;
            }
            #qr .tabs button[aria-selected="true"] {
              color: #000;
              border-color: #111;
            }
            #qr .tabs i {
              font-style: normal;
              font-weight: 500;
              margin-left: 5px;
              color: #94a3b8;
            }
            #qr form {
              display: flex;
              flex-wrap: wrap;
              gap: 8px;
              align-items: center;
              margin: 0;
              padding: 14px 16px;
            }
            #qr form input,
            #qr form select {
              width: 150px;
              height: 34px;
              margin: 0;
              padding: 0 10px;
              border: 1px solid #d8dde5;
              border-radius: 8px;
              background-color: #fff;
              color: #111;
              font-size: 13px;
            }
            #qr .b {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              height: 34px;
              margin: 0;
              padding: 0 14px;
              border: 1px solid #111 !important;
              border-radius: 8px;
              background: #111 !important;
              color: #fff !important;
              font-weight: 600;
              font-size: 12.5px;
              text-decoration: none;
            }
            #qr .new {
              margin-left: auto;
            }
            #qr .today-btn {
              display: none;
            }
            #qr .wrap {
              overflow: auto;
              max-height: calc(100vh - 300px);
            }
            #qr table {
              width: 100%;
              margin: 0;
              border-collapse: collapse;
            }
            #qr th {
              position: sticky;
              top: 0;
              background: #fff;
              border: 0 !important;
              border-bottom: 1px solid #e5e7eb !important;
              padding: 10px 8px;
              text-align: left;
              font-size: 11.5px;
              text-transform: uppercase;
              color: #64748b;
              white-space: nowrap;
              cursor: pointer;
            }
            #qr td {
              padding: 9px 8px;
              border-bottom: 1px solid #eef0f3;
              white-space: nowrap;
            }
            #qr .n {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            #qr .chip {
              padding: 2px 9px;
              border-radius: 99px;
              background: #eef2ff;
              color: #4338ca;
              font-weight: 600;
              font-size: 11.5px;
            }
            #qr .none {
              padding: 10px 14px 16px;
              color: #94a3b8;
            }
            @media (max-width: 767px) {
              #qr form > * {
                flex: 1 1 100%;
              }
              #qr form input,
              #qr form select {
                width: 100%;
                height: 42px;
                font-size: 16px;
              }
              #qr .dn-wrap {
                display: flex;
              }
              #qr .dn-wrap input {
                flex: 1;
                min-width: 0;
              }
              #qr .b {
                height: 42px;
              }
              #qr .new {
                margin: 0;
              }
              #qr .wrap {
                max-height: none;
                padding: 0 10px;
              }
              #qr table,
              #qr tbody {
                display: block;
              }
              #qr thead {
                display: none;
              }
              #qr tr {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                padding: 12px;
                margin-bottom: 10px;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
              }
              #qr td {
                padding: 0;
                border: 0;
                text-align: left !important;
                white-space: normal;
                overflow-wrap: anywhere;
              }
              #qr td:before {
                content: attr(data-l);
                display: block;
                font-size: 10.5px;
                color: #94a3b8;
              }
            }
          </style>
          <section id="qr">
            <div class="tabs no-print" role="tablist"></div>
            <form class="no-print" novalidate>
              <select name="company" aria-label="Company">
                <option value="">All companies</option>
                <option>FKCL</option>
                <option>VAL</option>
              </select>
              <input
                name="buyer"
                placeholder="Buyer"
                aria-label="Buyer"
              /><input name="style" placeholder="Style" aria-label="Style" />
              <input
                type="date"
                name="from"
                data-today-btn="1"
                aria-label="Date from"
              /><input
                type="date"
                name="to"
                data-today-btn="1"
                aria-label="Date to"
              />
              <button class="b">Show</button
              ><a class="b new" href="merch-quotation-new.html"
                >New quotation</a
              >
            </form>
            <div class="wrap">
              <table>
                <thead>
                  <tr></tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
            <div class="none">No quotation found.</div>
          </section>
          <script>
            (function () {
              /* static data: one line per quotation
   {company:'FKCL',no:'QTN-001',date:'2026-12-28',buyer:'TAKKO',style:'MW18201',qty:1200,material:2.4,cm:1.1,quoted:4.2,target:4.3,margin:8.5,offer:1,status:'Draft'} */
              var ROWS = [];
              var TABS = [
                "All",
                "Draft",
                "Waiting Merch Manager",
                "Waiting Management",
                "Approved",
                "Confirmed by buyer",
                "Lost",
              ];
              var COLS = [
                ["no", "Qtn No"],
                ["date", "Date"],
                ["buyer", "Buyer"],
                ["style", "Style"],
                ["qty", "Qty", 0],
                ["material", "Material", 3],
                ["cm", "CM", 3],
                ["quoted", "Quoted FOB", 3],
                ["target", "Target FOB", 3],
                ["margin", "Margin", 2],
                ["offer", "Offer"],
                ["status", "Status"],
                ["act", "Action"],
              ];
              var root = document.getElementById("qr"),
                tabs = root.querySelector(".tabs"),
                f = root.querySelector("form"),
                head = root.querySelector("thead tr"),
                body = root.querySelector("tbody"),
                tab = "All",
                sort = "date",
                dir = -1;
              function el(t, x) {
                var n = document.createElement(t);
                if (x != null) n.textContent = x;
                return n;
              }
              function match(r) {
                var v = function (k) {
                  return f.elements[k].value.trim().toLowerCase();
                };
                return (
                  (!v("company") || r.company.toLowerCase() == v("company")) &&
                  r.buyer.toLowerCase().indexOf(v("buyer")) > -1 &&
                  r.style.toLowerCase().indexOf(v("style")) > -1 &&
                  (!v("from") || r.date >= v("from")) &&
                  (!v("to") || r.date <= v("to"))
                );
              }
              function draw() {
                var found = ROWS.filter(match),
                  list = found.filter(function (r) {
                    return tab == "All" || r.status == tab;
                  });
                list.sort(function (a, b) {
                  return (
                    String(a[sort]).localeCompare(String(b[sort]), undefined, {
                      numeric: true,
                    }) * dir
                  );
                });
                [].forEach.call(tabs.children, function (b, i) {
                  var t = TABS[i],
                    c = found.filter(function (r) {
                      return t == "All" || r.status == t;
                    }).length;
                  b.setAttribute("aria-selected", t == tab);
                  b.textContent = t;
                  if (c) b.appendChild(el("i", c));
                });
                body.textContent = "";
                list.forEach(function (r) {
                  var tr = body.insertRow();
                  COLS.forEach(function (c) {
                    var td = tr.insertCell(),
                      v = r[c[0]];
                    td.setAttribute("data-l", c[1]);
                    if (c[2] != null) {
                      td.className = "n";
                      td.textContent =
                        Number(v || 0).toLocaleString("en-US", {
                          minimumFractionDigits: c[2],
                          maximumFractionDigits: c[2],
                        }) + (c[0] == "margin" ? "%" : "");
                    } else if (c[0] == "act") {
                      var a = el("a", "Open");
                      a.className = "b";
                      a.href = "merch-quotation-new.html";
                      td.appendChild(a);
                    } else if (c[0] == "status") {
                      var s = el("span", v);
                      s.className = "chip";
                      td.appendChild(s);
                    } else td.textContent = v;
                  });
                });
                root.querySelector(".none").hidden = !!list.length;
              }
              TABS.forEach(function (t) {
                var b = el("button", t);
                b.type = "button";
                b.setAttribute("role", "tab");
                b.onclick = function () {
                  tab = t;
                  draw();
                };
                tabs.appendChild(b);
              });
              COLS.forEach(function (c) {
                var th = el("th", c[1]);
                if (c[2] != null) th.className = "n";
                if (c[0] != "act")
                  th.onclick = function () {
                    dir = sort == c[0] ? -dir : 1;
                    sort = c[0];
                    draw();
                  };
                head.appendChild(th);
              });
              f.onsubmit = function (e) {
                e.preventDefault();
                draw();
              };
              f.oninput = f.onchange = draw;
              f.querySelector(".new").previousElementSibling.onclick = draw;
              draw();
            })();
          </script>
          <script src="../../assets/js/datepicker.js"></script>
          <script src="../../assets/js/date-nav.js"></script>
        </main>

@endsection

@push('scripts')

@endpush
