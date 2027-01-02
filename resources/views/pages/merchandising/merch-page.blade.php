@extends('layouts.app')

@section('title', 'merch-page · ST G-ERP')
@section('heading', 'merch-page — Floors')

@section('page')
    @include('partials.master-data-tabs')


        <main class="content">
            <link href="../../assets/css/merch.css" rel="stylesheet" />
            <style>
                .mx .today-btn {
                    display: none !important;
                }

                .mx .mx-foot {
                    bottom: 34px;
                }

                .mx {
                    padding-bottom: 110px;
                }

                .mx-pobar {
                    flex-wrap: wrap;
                }

                @media (max-width: 767px) {
                    .mx .mx-foot {
                        position: static;
                    }

                    .mx {
                        padding-bottom: 80px;
                    }

                    .mx .mx-row {
                        grid-template-columns: minmax(0, 1fr) !important;
                    }

                    .mx:has(.mx-headpic) .mx-top {
                        padding-right: 0;
                        min-height: 0;
                    }

                    .mx .mx-headpic {
                        position: static;
                        width: 100%;
                        margin-bottom: 10px;
                    }

                    .mx .mx-steps {
                        flex: 1 1 100%;
                        overflow-x: auto;
                    }

                    .mx .mx-top>* {
                        max-width: 100%;
                    }
                }

                .mx {
                    min-width: 0;
                    max-width: 100%;
                }

                @media (max-width: 767px) {

                    .mx input:not([type="checkbox"]),
                    .mx select {
                        font-size: 16px;
                    }
                }
            </style>
            <div class="mx" id="mx"></div>
            <script id="mx-boot" type="application/json">
            {
              "today": "2026-12-28",
              "can_edit": true,
              "cpm": 0.0331,
              "default_extra": 3,
              "buyers": [
                { "id": "1", "name": "AEON" },
                { "id": "2", "name": "ALCOTT" },
                { "id": "3", "name": "ATLAS" },
                { "id": "4", "name": "EUROFILE CONFECCION" },
                { "id": "5", "name": "K-MART" },
                { "id": "6", "name": "LPP SA" },
                { "id": "7", "name": "MAX FASHION" },
                { "id": "8", "name": "PIAZZA (TAG)" },
                { "id": "9", "name": "PULL & BEAR" },
                { "id": "10", "name": "SPRING FIELD" },
                { "id": "11", "name": "TAKKO" },
                { "id": "12", "name": "WOOLWORTH" }
              ],
              "items": [
                { "id": "1", "name": "Shirt" },
                { "id": "2", "name": "Pant" },
                { "id": "3", "name": "T-Shirt" },
                { "id": "4", "name": "Polo Shirt" },
                { "id": "5", "name": "Jacket" },
                { "id": "6", "name": "Blouse" },
                { "id": "7", "name": "Shorts" }
              ],
              "categories": ["Men", "Women", "Boys", "Girls", "Unisex"],
              "garments": ["Pant", "Shirt", "T-Shirt"],
              "statuses": ["Confirmed", "Tentative", "On Hold", "Cancelled"],
              "merch": [
                { "id": "1", "name": "Ratan Kanti Kar" },
                { "id": "2", "name": "Mahbubul Alam" },
                { "id": "3", "name": "Emran Kibria" },
                { "id": "4", "name": "Rupan Kanti Kar" }
              ],
              "size_sets": {
                "S - 2XL": "S,M,L,XL,2XL",
                "XS - 3XL": "XS,S,M,L,XL,2XL,3XL",
                "Waist 28 - 38": "28,30,32,34,36,38"
              },
              "steps": [
                { "code": "cutting", "name": "Cutting", "sort": 0 },
                { "code": "input", "name": "Sewing Input", "sort": 10 },
                { "code": "sewing", "name": "Sewing", "sort": 20 },
                { "code": "finput", "name": "Finishing Input", "sort": 30 },
                { "code": "poly", "name": "Poly", "sort": 40 },
                { "code": "pack", "name": "Pack", "sort": 50 },
                { "code": "print", "name": "Print", "sort": 60 },
                { "code": "wash", "name": "Wash", "sort": 70 }
              ],
              "steps_default": [
                "cutting",
                "input",
                "sewing",
                "finput",
                "poly",
                "pack"
              ],
              "doc_kinds": [
                { "kind": "po", "label": "PO Sheet", "name": "PO Sheet" },
                { "kind": "tech", "label": "Tech Pack", "name": "Tech Pack" },
                {
                  "kind": "meas",
                  "label": "Measurement",
                  "name": "Measurement"
                }
              ],
              "factories": [
                { "id": "1", "code": "FKCL" },
                { "id": "2", "code": "VAL" }
              ],
              "tna_tpl": [],
              "oe": {
                "default_company": "1",
                "companies": [
                  { "id": "1", "name": "FKCL" },
                  { "id": "2", "name": "VAL" }
                ],
                "lc_basis": ["LC", "Sales Contract", "TT"],
                "cm_uom": ["Per Pcs", "Per Dzn"],
                "qty_unit": ["Pcs", "Set", "Dzn"],
                "lists": {
                  "ordersourcetype_no": [
                    { "id": "1", "name": "Direct" },
                    { "id": "2", "name": "Buying House" }
                  ],
                  "buyerdept_no": [
                    { "id": "1", "name": "Menswear", "code": "MW" },
                    { "id": "2", "name": "Womenswear", "code": "WW" }
                  ],
                  "acc_holder_no": [
                    { "id": "1", "name": "Ratan Kanti Kar" },
                    { "id": "2", "name": "Mahbubul Alam" },
                    { "id": "3", "name": "Emran Kibria" },
                    { "id": "4", "name": "Rupan Kanti Kar" }
                  ],
                  "paymentterm_no": [
                    { "id": "1", "name": "At Sight" },
                    { "id": "2", "name": "60 Days" },
                    { "id": "3", "name": "90 Days" }
                  ],
                  "pack_no": [
                    { "id": "1", "name": "Solid" },
                    { "id": "2", "name": "Ratio" },
                    { "id": "3", "name": "Assorted" }
                  ],
                  "local_agent_no": []
                }
              }
            }
          </script>
            <script>
                (function() {
                    var real = window.fetch,
                        DEMO =
                        "Demo page: the data is static, nothing is sent to a server.";

                    function reply(d) {
                        return Promise.resolve(
                            new Response(JSON.stringify(d), {
                                headers: {
                                    "Content-Type": "application/json"
                                },
                            }),
                        );
                    }
                    window.fetch = function(u, o) {
                        u = String(u);
                        if (!/^\/(order-sheet|order-docs)/.test(u))
                            return real.apply(this, arguments);
                        o = o || {};
                        if (/\/xlsx$/.test(u)) {
                            var b = JSON.parse(o.body),
                                csv = b.sheets
                                .map(function(s) {
                                    return [s.headers]
                                        .concat(s.rows)
                                        .map(function(r) {
                                            return r
                                                .map(function(v) {
                                                    return (
                                                        '"' +
                                                        String(v == null ? "" : v).replace(
                                                            /"/g,
                                                            '""',
                                                        ) +
                                                        '"'
                                                    );
                                                })
                                                .join(",");
                                        })
                                        .join("\r\n");
                                })
                                .join("\r\n\r\n");
                            var a = document.createElement("a");
                            a.href = URL.createObjectURL(
                                new Blob(["\ufeff" + csv], {
                                    type: "text/csv"
                                }),
                            );
                            a.download = b.filename.replace(/xlsx$/, "csv");
                            a.click();
                            return new Promise(function() {});
                        }
                        if (/\/(buyer|supplier)$/.test(u)) {
                            var v = JSON.parse(o.body);
                            return reply({
                                ok: true,
                                id: Date.now(),
                                name: v.name,
                                msg: "Added",
                            });
                        }
                        if (/\/(suppliers|list|orders)(\?|$)/.test(u))
                            return reply({
                                ok: true,
                                rows: []
                            });
                        return reply({
                            ok: false,
                            msg: DEMO
                        });
                    };
                })();
            </script>
            <script src="../../assets/js/merch.js"></script>
            <script src="../../assets/js/datepicker.js"></script>
        </main>


@endsection

@push('scripts')
@endpush
