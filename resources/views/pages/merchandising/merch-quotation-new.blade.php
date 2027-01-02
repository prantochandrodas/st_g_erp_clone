@extends('layouts.app')

@section('title', 'merch-quotation-new · ST G-ERP')
@section('heading', 'merch-quotation-new — Floors')

@section('page')
    @include('partials.master-data-tabs')

        <main class="content">
          <style>
            #qt-root {
              color: #111827;
              font-size: 13px;
              min-width: 0;
            }
            #qt-root * {
              box-sizing: border-box;
              min-width: 0;
            }
            #qt-root .card {
              margin: 0 0 12px;
              padding: 0;
              background: #fff;
              border: 1px solid #e5e7eb;
              border-radius: 12px;
              box-shadow: none;
              overflow: hidden;
            }
            #qt-root .card-b {
              padding: 14px 16px;
              margin: 0;
            }
            #qt-root .flush {
              padding: 0;
            }
            #qt-root .card-h {
              padding: 11px 14px;
              border-bottom: 1px solid #eef0f3;
              font-weight: 600;
              font-size: 14px;
            }
            #qt-root .bar {
              display: flex;
              flex-wrap: wrap;
              align-items: center;
              gap: 8px;
            }
            #qt-root .sp {
              margin-left: auto;
            }
            #qt-root .chip {
              padding: 2px 10px;
              border-radius: 99px;
              background: #eef2ff;
              color: #4338ca;
              font-size: 12px;
              font-weight: 600;
            }
            #qt-root .btn {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              height: 34px;
              margin: 0;
              padding: 0 13px;
              border: 1px solid #111;
              border-radius: 8px;
              background: #111;
              color: #fff;
              font-weight: 600;
              font-size: 12.5px;
              text-decoration: none;
            }
            #qt-root .btn.sm {
              height: 24px;
              padding: 0 8px;
            }
            #qt-root .g5 {
              display: grid;
              grid-template-columns: repeat(5, minmax(0, 1fr));
              gap: 10px 14px;
            }
            #qt-root label {
              display: block;
              margin: 0 0 3px;
              font-size: 12px;
              font-weight: 600;
              color: #64748b;
            }
            #qt-root label b {
              color: #dc2626;
            }
            #qt-root input:not([type="file"]),
            #qt-root select {
              width: 100%;
              height: 34px;
              margin: 0;
              padding: 0 9px;
              border: 1px solid #d8dde5;
              border-radius: 8px;
              background-color: #fff;
              color: #111;
              font-size: 13px;
            }
            #qt-root input:focus,
            #qt-root select:focus {
              outline: 0;
              border-color: #4f46e5;
              box-shadow: 0 0 0 3px #4f46e522;
            }
            #qt-root .dn-wrap {
              display: flex;
              width: 100%;
            }
            #qt-root .today-btn {
              display: none;
            }
            #qt-root .two {
              display: grid;
              grid-template-columns: minmax(0, 1fr) 328px;
              gap: 14px;
              align-items: start;
            }
            #qt-root .tabs {
              display: flex;
              gap: 4px;
              overflow-x: auto;
              border-bottom: 1px solid #eef0f3;
            }
            #qt-root .tabs span {
              flex: none;
              padding: 8px 14px;
              cursor: pointer;
              font-weight: 600;
              color: #64748b;
              border-bottom: 2px solid transparent;
            }
            #qt-root .tabs span.on,
            #qt-root .tabs span.active,
            #qt-root .tabs span[aria-selected="true"] {
              color: #000;
              border-color: #111;
            }
            #qt-root .tablewrap {
              overflow-x: auto;
            }
            #qt-root table {
              width: 100%;
              margin: 0;
              border-collapse: collapse;
            }
            #qt-root th {
              border-top: 0 !important;
              box-shadow: none !important;
              padding: 9px 6px;
              font-size: 11.5px;
              text-transform: uppercase;
              color: #64748b;
              text-align: left;
              white-space: nowrap;
              border-bottom: 1px solid #e5e7eb;
            }
            #qt-root td {
              padding: 6px;
              border-bottom: 1px solid #eef0f3;
            }
            #qt-root .num {
              text-align: right;
            }
            #qt-root .qt-lk {
              border: 0;
              background: none;
              text-decoration: underline dotted;
              cursor: pointer;
            }
            #qt-root .kv {
              display: flex;
              justify-content: space-between;
              gap: 10px;
              padding: 5px 0;
              border-bottom: 1px solid #f1f3f6;
            }
            #qt-root .kv.t,
            #qt-root .kv:nth-last-child(3) {
              font-weight: 700;
              font-size: 14px;
            }
            #qt-root .ok {
              color: #15803d;
            }
            #qt-root .bad {
              color: #b91c1c;
            }
            @media (max-width: 1250px) {
              #qt-root .g5 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
              }
              #qt-root .two {
                grid-template-columns: minmax(0, 1fr);
              }
            }
            @media (max-width: 767px) {
              #qt-root .g5 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
              }
              #qt-root input,
              #qt-root select {
                font-size: 16px !important;
                height: 42px !important;
              }
              #qt-root .sp {
                flex-basis: 100%;
              }
              #qt-root .bar .btn {
                flex: 1;
                height: 40px;
              }
            }
            @media (max-width: 479px) {
              #qt-root .g5 {
                grid-template-columns: minmax(0, 1fr);
              }
            }
          </style>
          <div id="qt-root"></div>
          <script id="qt-boot" type="application/json">
            {
              "today": "2026-12-28",
              "can_edit": true,
              "limit": 5,
              "step": false,
              "can_order": false,
              "q": null,
              "companies": { "1": "FKCL", "2": "VAL" },
              "seasons": ["Spring", "Summer", "Autumn", "Winter"],
              "size_sets": ["S,M,L,XL", "S,M,L,XL,2XL", "28,30,32,34,36"],
              "lists": {
                "buyers": [
                  { "id": "1", "name": "AEON" },
                  { "id": "2", "name": "ALCOTT" },
                  { "id": "3", "name": "ATLAS" },
                  { "id": "4", "name": "EUROFILE CONFECCION" },
                  { "id": "5", "name": "K-MART" },
                  { "id": "6", "name": "LPP SA" },
                  { "id": "7", "name": "PIAZZA (TAG)" },
                  { "id": "8", "name": "PULL & BEAR" },
                  { "id": "9", "name": "SPRING FIELD" },
                  { "id": "10", "name": "TAKKO" }
                ],
                "dept": [],
                "years": ["2026", "2027", "2028"],
                "items": [
                  { "id": "1", "name": "Shirt" },
                  { "id": "2", "name": "Pant" },
                  { "id": "3", "name": "T-Shirt" },
                  { "id": "4", "name": "Polo Shirt" },
                  { "id": "5", "name": "Jacket" },
                  { "id": "6", "name": "Blouse" }
                ],
                "pack": [
                  { "id": "1", "name": "Solid" },
                  { "id": "2", "name": "Ratio" },
                  { "id": "3", "name": "Assorted" }
                ],
                "merchants": [
                  { "id": "1", "name": "Ratan Kanti Kar" },
                  { "id": "2", "name": "Mahbubul Alam" },
                  { "id": "3", "name": "Emran Kibria" },
                  { "id": "4", "name": "Rupan Kanti Kar" }
                ],
                "acc_holder": [
                  { "id": "1", "name": "Ratan Kanti Kar" },
                  { "id": "2", "name": "Mahbubul Alam" },
                  { "id": "3", "name": "Emran Kibria" },
                  { "id": "4", "name": "Rupan Kanti Kar" }
                ],
                "del_modes": [
                  { "id": "1", "name": "Sea" },
                  { "id": "2", "name": "Air" },
                  { "id": "3", "name": "Sea-Air" },
                  { "id": "4", "name": "Road" }
                ],
                "pay_modes": [
                  { "id": "1", "name": "LC" },
                  { "id": "2", "name": "TT" },
                  { "id": "3", "name": "Sales Contract" }
                ],
                "pay_term": [
                  { "id": "1", "name": "At Sight" },
                  { "id": "2", "name": "60 Days" },
                  { "id": "3", "name": "90 Days" }
                ]
              }
            }
          </script>
          <script>
            (function () {
              var real = window.fetch;
              window.fetch = function (u, o) {
                u = String(u);
                if (u.indexOf("/merch/quotation") !== 0)
                  return real.apply(this, arguments);
                var d = { ok: true, rows: [], items: [] };
                if (o && o.method === "POST") {
                  var miss = [].filter
                    .call(
                      document.querySelectorAll("#qt-root label b"),
                      function (b) {
                        var f = document.getElementById(b.parentNode.htmlFor);
                        return f && !f.disabled && !f.value;
                      },
                    )
                    .map(function (b) {
                      return b.parentNode.firstChild.textContent.trim();
                    });
                  var c = document.querySelector(
                    '#qt-root [data-h="company_no"]',
                  );
                  if (c && !c.value) miss.unshift("Company");
                  d = {
                    ok: false,
                    msg: miss.length
                      ? "Fill in: " + miss.join(", ")
                      : "All required fields are filled. Demo page: nothing is sent to a server.",
                  };
                }
                return Promise.resolve(
                  new Response(JSON.stringify(d), {
                    headers: { "Content-Type": "application/json" },
                  }),
                );
              };
              document.addEventListener("click", function (e) {
                var a = e.target.closest('a[href="/merch/quotation"]');
                if (a) {
                  e.preventDefault();
                  location.href = "merch-quotation.html";
                }
              });
            })();
          </script>
          <script src="../../assets/js/mquot.js"></script>
          <script src="../../assets/js/datepicker.js"></script>
          <script src="../../assets/js/date-nav.js"></script>
        </main>


@endsection

@push('scripts')

@endpush
