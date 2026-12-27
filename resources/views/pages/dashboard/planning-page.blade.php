@extends('layouts.app')

@section('title')
@verbatim
Production Planning · ST G-ERP
@endverbatim
@endsection

@section('head')
@verbatim
<link href="/assets/vendor/bootstrap/bootstrap-grid.min.css" rel="stylesheet"/>
<link href="/assets/vendor/bootstrap/bootstrap-utilities.min.css" rel="stylesheet"/>
<link href="/assets/css/app.css" rel="stylesheet"/>
<link href="/assets/css/report-premium.css" rel="stylesheet"/>
<link href="/assets/css/sec-reports.css" rel="stylesheet"/>
<link href="/assets/css/dash-pro.css" rel="stylesheet"/>
<link href="/assets/css/premium-ui.css" rel="stylesheet"/>
<link href="/assets/css/apple.css" rel="stylesheet"/>
<link href="/assets/css/studio.css" rel="stylesheet"/>
<link href="/assets/css/entry-clean.css" rel="stylesheet"/>
<link href="/assets/css/entry-pop.css" rel="stylesheet"/>
<link href="/assets/css/date-nav.css" rel="stylesheet"/>
<link href="/assets/css/theme.css" rel="stylesheet"/>
<script src="/assets/js/theme.js"></script>
<script src="/assets/js/filter-keep.js"></script>
<link href="/assets/css/ref-theme.css" rel="stylesheet"/><link href="/assets/fa/css/all.min.css" rel="stylesheet"/><link href="/assets/css/chrome.css" rel="stylesheet"/><link rel="stylesheet" href="/assets/css/copyright-footer.css">
<link href="/assets/css/responsive.css" rel="stylesheet"/>
<link href="/assets/css/planning-board.css" rel="stylesheet"/>
<link href="/assets/css/pending-po.css" rel="stylesheet"/>
<link href="/assets/css/production-calendar.css" rel="stylesheet"/>
<link href="/assets/css/planning-reports.css" rel="stylesheet"/>
<link href="/assets/css/planning-wip.css" rel="stylesheet"/>
<link href="/assets/css/datepicker.css" rel="stylesheet"/>
<link href="/assets/css/planning-pro.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Production Planning</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content" id="pb"></main>
<script type="application/json" id="pb-data">
{
  "today": "2026-12-23",
  "weekend": 5,
  "hours": 8,
  "colors": {"PEPCO":"#4f46e5","PIAZZA":"#d97706","MARALD":"#0f766e","SCAN":"#0891b2","REEBOK":"#be123c","TAKKO":"#0e7490","LPP":"#ca8a04","FASHION":"#be123c","NEWYORKER":"#db2777"},
  "floors": {"1F":12,"2F":15,"3F":3},
  "plans": [
    {"line":"1F-4","style":"SS27LO089-SL","buyer":"PEPCO","s":0,"d":9,"pct":57,"run":0,"ship":-1},
    {"line":"1F-5","style":"LO647","buyer":"PEPCO","s":0,"d":1,"pct":0,"run":0,"ship":-1},
    {"line":"1F-7","style":"JOGGER REPEAT","buyer":"REEBOK","s":0,"d":25,"pct":0,"run":0,"ship":-1},
    {"line":"1F-11","style":"SS27LO089-SL","buyer":"PEPCO","s":0,"d":8,"pct":41,"run":0,"ship":-1},
    {"line":"2F-3","style":"LO591-BEIGE","buyer":"PEPCO","s":0,"d":60,"pct":0,"run":0,"ship":-1},
    {"line":"2F-5","style":"70792","buyer":"PIAZZA","s":0,"d":8,"pct":0,"run":1,"ship":90},
    {"line":"2F-10","style":"MCW012-2SL","buyer":"PEPCO","s":0,"d":25,"pct":0,"run":0,"ship":-1},
    {"line":"2F-10","style":"2080282 00","buyer":"TAKKO","s":25,"d":14,"pct":0,"run":0,"ship":-1},
    {"line":"2F-11","style":"70792","buyer":"PIAZZA","s":0,"d":8,"pct":0,"run":1,"ship":90},
    {"line":"2F-11","style":"84884","buyer":"PIAZZA","s":8,"d":12,"pct":0,"run":0,"ship":-1},
    {"line":"2F-12","style":"MCW012-2SL","buyer":"PEPCO","s":0,"d":29,"pct":0,"run":0,"ship":-1}
  ],
  "pending": [
    {"style":"SS27LO70-GRANADA SKY","buyer":"PEPCO","full":"PEPCO (POLAND)","item":"Ladies Pants","qty":78061,"order":103061,"ship":-23,"smv":13.54,"cm":0.94,"tna":"2026-10-31","card":"piece"},
    {"style":"SS27LO70-WINETESTING","buyer":"PEPCO","full":"PEPCO (POLAND)","item":"Ladies Pants","qty":60046,"order":90046,"ship":-23,"smv":13.54,"cm":0.94,"tna":"2026-11-03","card":"piece"},
    {"style":"86559","buyer":"PIAZZA","full":"PIAZZA ITALIA S.P.A","item":"Not set","qty":20555,"order":20555,"ship":7,"cm":0,"tna":"2026-12-10"},
    {"style":"84884","buyer":"PIAZZA","full":"PIAZZA ITALIA S.P.A","item":"Not set","qty":20437,"order":20437,"ship":7,"cm":0,"tna":"2026-12-10"},
    {"style":"FS 07245PA","buyer":"MARALD","full":"MARALD SPA","item":"Mens Pant","qty":12674,"order":12674,"ship":-253,"smv":23.41,"cm":2,"tna":"2026-03-30","done":[12659,12659,12639,12639,0]},
    {"style":"21477","buyer":"SCAN","item":"Boys L/S Shirt","qty":1020,"order":1020,"ship":-222,"smv":15.46,"cm":1.62,"tna":"2026-04-09"}
  ],
  "materials": [["Fabric","Main fabric","kg"],["Trims","Sewing thread","cone"],["Trims","Labels / tags","pcs"],["Trims","Poly bag / carton","pcs"]],
  "material": {},
  "status": "running",
  "stages": [["Cut","#059669"],["Input","#d97706"],["Sew","#2563eb"],["Poly","#7c3aed"],["Ship","#dc2626",1]],
  "sheet": {
    "0": {"cm":1.02}
  },
  "extraPct": 2,
  "poFrom": "2025-12-23",
  "poTo": "2027-12-23",
  "po": [
    ["PEPCO (POLAND)","LO063-BLACK PEP&CO","LADIES PANTS",12996,10.43,""],
    ["PEPCO (POLAND)","LO592 BEIGE","SSS",65092,15.26,""],
    ["PEPCO (POLAND)","LO591-WHITE PEP&CO","LSS",11800,17.21,""],
    ["PEPCO (POLAND)","LO591-BEIGE PEP&CO","LSS",10700,17.21,""],
    ["PEPCO (POLAND)","LO600 BLUE PEP&CO","SSS",16000,13.63,""],
    ["TAKKO","2074031 01","KNITED TOP",17330,4.05,""],
    ["PEPCO (POLAND)","LO022 BLUE PEP&CO","LADIES SHORTS",15996,10.71,""],
    ["PEPCO (POLAND)","LO595 YELLOW","LSS",49536,17.36,""],
    ["PEPCO (POLAND)","LO516","LADIES DRESS",33048,13.48,""],
    ["PEPCO (POLAND)","LO063-ROSE PEP&CO","LADIES SHORTS",8556,10.43,""],
    ["PEPCO (POLAND)","LO647","LADIES DRESS",90639,9.68,"2026-01-01"],
    ["PEPCO (POLAND)","LO153","PANT",61040,9.79,"2026-01-03"],
    ["PEPCO (POLAND)","LO592 ROSE PEP&CO","SSS",7900,15.26,""],
    ["LPP","866HH","PANT",17102,18.4,"2026-01-04"],
    ["FASHION LINQ","CX20090 R6&CX20090 RA","LADIES PANTS",4820,19.51,"2026-01-01"],
    ["PEPCO (POLAND)","LO592 WHITE","SSS",57996,15.26,"2026-01-03"],
    ["NEWYORKER","877429","SSS",30000,14.26,"2026-01-01"],
    ["PIAZZA ITALIA S.P.A","8652","PANT",11876,9.52,"2026-01-12"]
  ],
  "wipInfo": {
    "CX80200R3": {"line":"2F-9","cut":"2026-11-16","input":"2026-11-16","sewing":"2026-11-16","finishing":"2026-11-16","ship":"2026-10-29"},
    "SS27LO70-WINETESTING": {"line":"1F-5","cut":"2026-11-16","input":"2026-11-16","sewing":"2026-11-16","finishing":"2026-11-18","ship":"2026-11-30"},
    "69122": {"line":"1F-4","cut":"2026-11-16","input":"2026-11-16","sewing":"2026-11-16","ship":"2026-11-30"},
    "32774 DENIM PANTS": {"line":"1F-7","cut":"2026-11-16","input":"2026-11-16","sewing":"2026-11-15","finishing":"2026-11-14","ship":"2026-10-25"},
    "ART.CA044": {"line":"1F-2","cut":"2026-10-07","input":"2026-10-12","sewing":"2026-10-18","finishing":"2026-10-20","ship":"2026-11-15"},
    "3463/500": {"line":"2F-4","cut":"2026-11-16","input":"2026-11-16","sewing":"2026-11-16","ship":"2026-11-20"}
  },
  "wip": [
    ["FASHION LINQ","CX80200R3",265760,188877,158601,145140,122490,0],
    ["PEPCO (POLAND)","SS27LO70-WINETESTING",88280,86144,65744,48564,39190,0],
    ["PIAZZA ITALIA","69122",44890,31013,17680,7670,0,0],
    ["DELTEX","32774 DENIM PANTS",42000,36620,32535,31968,3000,0],
    ["UCM SPORTSWEAR","ART.CA044",14000,16190,15950,14212,1500,0],
    ["PULL&BEAR","3463/500",11506,11726,8477,6087,0,0]
  ],
  "tabs": [
    ["Master WIP",2,7,"#0f766e"],
    ["Ready to Input",3,4,"#b4343c"],
    ["Sewing WIP",4,5,"#2563eb"],
    ["Finishing Backlog",5,6,"#6d46c9"],
    ["To Ship",6,7,"#15803d"]
  ]
}
</script>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script><script src="/assets/js/pending-po.js"></script><script src="/assets/js/production-calendar.js"></script>
<script src="/assets/js/planning-reports.js"></script>
<script src="/assets/js/planning-wip.js"></script>
<script src="/assets/js/planning-board.js"></script><script src="/assets/js/datepicker.js"></script><script src="/assets/js/planning-pro.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
