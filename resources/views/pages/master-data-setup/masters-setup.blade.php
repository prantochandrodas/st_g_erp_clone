@extends('layouts.app')

@section('title')
@verbatim
Master Data Setup — Guide · ST G-ERP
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
<link href="/assets/css/setup-guide.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Master Data Setup — Guide</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content">
<div class="sg">
  <section class="sg-hero">
    <small>ST G-ERP · SETUP FLOW</small>
    <h2>All master data is set up ✓</h2>
    <p>Masters are the fixed lists the daily screens pick from. Fill them once, top to bottom; after that the team only works in the Order Sheet and the daily entry screens.</p>
  </section>
  <div class="sg-grid">
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-factory">
      <div class="sg-top"><i>1</i><h3>Company / Factory</h3><span>2 records</span></div>
      <p>The company (group) and its factories. The first factory's name and short code appear in the sidebar, login screen and every report header. CPM settings are stored per factory.</p>
      <div class="sg-used"><b>Used in:</b><em>Sidebar &amp; login brand</em><em>Report headers</em><em>CPM &amp; Working Hour</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-floor">
      <div class="sg-top"><i>2</i><h3>Floors</h3><span>4 records</span></div>
      <p>Production floors of a factory (1st, 2nd, 3rd …). Lines belong to a floor; the dashboard and the Input / Sewing reports can be filtered by floor, and Line-entry users are limited to their floor.</p>
      <div class="sg-used"><b>Used in:</b><em>Dashboard floor filter</em><em>Input &amp; Sewing report floor filter</em><em>User floor scope</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-pm">
      <div class="sg-top"><i>3</i><h3>PM / Supervisor</h3><span>4 records</span></div>
      <p>Production managers / supervisors. Each line can be assigned to one PM.</p>
      <div class="sg-used"><b>Used in:</b><em>Line master</em><em>Line-wise performance</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-line">
      <div class="sg-top"><i>4</i><h3>Sewing Lines</h3><span>37 records</span></div>
      <p>Every sewing line: floor, type (Manual / Hanger), the floor sheet it prints on in the Efficiency Report, PM and sort order. Inactive lines disappear from entry screens but keep their history.</p>
      <div class="sg-used"><b>Used in:</b><em>Input entry</em><em>Sewing entry</em><em>Efficiency Report</em><em>Dashboard</em><em>All line-wise reports</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-buyer">
      <div class="sg-top"><i>5</i><h3>Buyers</h3><span>293 records</span></div>
      <p>Customers. A buyer is chosen for every style in the Order Sheet, and all entry screens filter styles by buyer.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Sheet</em><em>All entry screens</em><em>Style-wise &amp; buyer reports</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-item">
      <div class="sg-top"><i>6</i><h3>Items</h3><span>72 records</span></div>
      <p>Garment types (Ladies Pants, Mens S/S Shirt …) used when an order is created.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Sheet</em><em>Item column in every report</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-merchandiser">
      <div class="sg-top"><i>7</i><h3>Merchandisers</h3><span>75 records</span></div>
      <p>People who handle buyers' orders. Optional: an order can be saved without a merchandiser.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Sheet (who handles the order)</em><em>Order Sheet search &amp; Excel export</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-cost">
      <div class="sg-top"><i>8</i><h3>CPM &amp; Working Hour</h3><span>1 record</span></div>
      <p>Cost per minute (USD) and regular working hours, valid from a date. The newest row up to a report date is used.</p>
      <div class="sg-used"><b>Used in:</b><em>Sewing cost &amp; profit / loss</em><em>Available minutes &amp; working hour</em><em>Efficiency Report</em><em>Dashboard P/L</em></div>
    </a>
    <a class="sg-card" href="/Master-Data-Setup/masters-kind-defaults">
      <div class="sg-top"><i>9</i><h3>Production Defaults</h3><span>1 record</span></div>
      <p>Set the default approved extra percentage for new orders. Each order can still use its own percentage.</p>
      <div class="sg-used"><b>Used in:</b><em>New Order Sheet entries</em><em>Blank Extra % in imported orders</em></div>
    </a>
    <a class="sg-card sg-flow" href="/Data-Entry/orders-index">
      <div class="sg-top"><i>9</i><h3>Order Sheet</h3><span>7276 styles</span></div>
      <p>After the masters: enter each buyer's style with item, order qty, extra % (approved over-cut), SMV and CM. Color and merchandiser are optional. Cutting, input, sewing and finishing can only be entered for styles in the Order Sheet.</p>
      <div class="sg-used"><b>Used in:</b><em>Every entry screen</em><em>Balances &amp; limits</em><em>All reports</em></div>
    </a>
    <a class="sg-card sg-flow" href="/Admin-Panel/settings-index">
      <div class="sg-top"><i>10</i><h3>Users &amp; Access</h3><span>10 users</span></div>
      <p>Create one account per person and give each a role. Roles decide which screens can be viewed and edited (Admin Panel → Roles &amp; Access).</p>
      <div class="sg-used"><b>Used in:</b><em>Sign-in</em><em>Menu</em><em>Edit permissions</em></div>
    </a>
  </div>
  <h4 class="sg-head">Merchandising masters <span>— lists used by Order Entry, Budget, Booking and PI</span></h4>
  <div class="sg-grid">
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-company">
      <div class="sg-top"><i>M1</i><h3>Company (Beneficiary)</h3><span>8 records</span></div>
      <p>Group companies. Every merchandising document belongs to one: FKCL = 3, VAL = 2.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry</em><em>Budget</em><em>Booking / PI</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-pbuyer">
      <div class="sg-top"><i>M2</i><h3>Buyer List (Master)</h3><span>432 records</span></div>
      <p>All buyers with their buyer number. An ERP buyer is linked to one of these (Buyers page, Master Buyer column).</p>
      <div class="sg-used"><b>Used in:</b><em>Buyer link</em><em>Buyer Dept.</em><em>Season</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-buyerdept">
      <div class="sg-top"><i>M3</i><h3>Buyer Dept.</h3><span>1018 records</span></div>
      <p>Departments of each buyer (Mens, Ladies, Kids …) with the dept code and A/C holder.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Buyer Dept. / Dept. Code</em><em>Budget</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-season">
      <div class="sg-top"><i>M4</i><h3>Season</h3><span>670 records</span></div>
      <p>Each buyer's seasons (Summer, Winter …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Season</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-seasonyear">
      <div class="sg-top"><i>M5</i><h3>Season Year</h3><span>5 records</span></div>
      <p>Years offered with the season.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Year</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-accholder">
      <div class="sg-top"><i>M6</i><h3>A/C Holder</h3><span>11 records</span></div>
      <p>Account holders who own a buyer's orders.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry</em><em>Buyer Dept.</em><em>Merchandiser</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-gmtitem">
      <div class="sg-top"><i>M7</i><h3>GMT Item</h3><span>82 records</span></div>
      <p>Garment items with their item number. An ERP item is linked to one (Items page, GMT Item column).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: GMT Item</em><em>Budget</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-payterm">
      <div class="sg-top"><i>M8</i><h3>Pay Term</h3><span>20 records</span></div>
      <p>Payment terms (LC at Sight, TT, LC at 90 Days …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry</em><em>PI / Commercial</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-pack">
      <div class="sg-top"><i>M9</i><h3>Pack Type</h3><span>21 records</span></div>
      <p>Garment pack types (Flat, Hanging, Stand Up …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Pack Type</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-uom">
      <div class="sg-top"><i>M10</i><h3>Unit (UOM)</h3><span>70 records</span></div>
      <p>Units of measure (PCS, SET, DZ, Yds, Kg …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Unit</em><em>BOM / Estimation</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-currency">
      <div class="sg-top"><i>M11</i><h3>Currency</h3><span>7 records</span></div>
      <p>Currencies with the exchange rate to Taka.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry</em><em>Budget</em><em>PI</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-localagent">
      <div class="sg-top"><i>M12</i><h3>Local Agent</h3><span>17 records</span></div>
      <p>Buying-house / local agents.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Local Agent</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-ordertype">
      <div class="sg-top"><i>M13</i><h3>Order Type</h3><span>3 records</span></div>
      <p>Regular / Commission / SMS.</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Order Type</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-orderprocess">
      <div class="sg-top"><i>M14</i><h3>Order Process</h3><span>9 records</span></div>
      <p>Processes an order passes through (Cutting, Sewing, Washing …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: process grid</em></div>
    </a>
    <a class="sg-card" href="/Merchandising-Masters/masters-kind-washprocess">
      <div class="sg-top"><i>M15</i><h3>Wash Process</h3><span>32 records</span></div>
      <p>Wash processes (Whisker, Hand Brush …).</p>
      <div class="sg-used"><b>Used in:</b><em>Order Entry: Wash Company</em></div>
    </a>
  </div>
  <h4 class="sg-head">Commercial masters <span>— banks, terms and lists used by Export LC, BBLC, export documents and bank submission</span></h4>
  <div class="sg-grid">
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C1</i><h3>Bank</h3><span>13 records</span></div>
      <p>Banks and branches. Tick 'Own bank' for our lien banks (export LC, BBLC); the short code (SIB, AIB) starts the file number.</p>
      <div class="sg-used"><b>Used in:</b><em>Export LC</em><em>File number</em><em>BBLC</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C2</i><h3>Bank Account</h3><span>19 records</span></div>
      <p>Our bank accounts (CD, ERQ, FCAD, STD) with their bank.</p>
      <div class="sg-used"><b>Used in:</b><em>Realisation</em><em>Payments</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C3</i><h3>LC Type</h3><span>4 records</span></div>
      <p>Foreign LC, Local LC, Sales Contract, TT.</p>
      <div class="sg-used"><b>Used in:</b><em>Export LC</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C4</i><h3>Tenor</h3><span>21 records</span></div>
      <p>LC at Sight, 30 / 60 / 90 / 120 / 180 days … with the days used for maturity.</p>
      <div class="sg-used"><b>Used in:</b><em>BBLC</em><em>Maturity</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C5</i><h3>Buyer's Bank</h3><span>1124 records</span></div>
      <p>Banks that open the buyers' LCs.</p>
      <div class="sg-used"><b>Used in:</b><em>Export LC</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C6</i><h3>Negotiating Bank</h3><span>64 records</span></div>
      <p>Buyers' negotiating / nominated banks.</p>
      <div class="sg-used"><b>Used in:</b><em>Export LC</em><em>Bank submission</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C7</i><h3>C&amp;F Agent</h3><span>10 records</span></div>
      <p>Clearing and forwarding agents with phone.</p>
      <div class="sg-used"><b>Used in:</b><em>Import shipment</em><em>Export documents</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C8</i><h3>Shipping Line</h3><span>10 records</span></div>
      <p>Shipping lines / forwarders.</p>
      <div class="sg-used"><b>Used in:</b><em>Import shipment</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C9</i><h3>Import Status</h3><span>18 records</span></div>
      <p>Steps of an import shipment (arrival, assessment, release …).</p>
      <div class="sg-used"><b>Used in:</b><em>Import shipment</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C10</i><h3>Export Document</h3><span>17 records</span></div>
      <p>Documents a buyer may ask for (invoice, packing list, CO, BL …) and their code.</p>
      <div class="sg-used"><b>Used in:</b><em>Document checklist</em></div>
    </a>
    <a class="sg-card" href="/Commercial/masters-setup-cm">
      <div class="sg-top"><i>C11</i><h3>BBLC Extra Heads</h3><span>10 records</span></div>
      <p>Extra lines printed on a BBLC (LCAF, HS code, ERQ / STD / FCAD A/C).</p>
      <div class="sg-used"><b>Used in:</b><em>BBLC</em></div>
    </a>
  </div>
  <div class="sg-note"><b>Removed from the menu:</b> Holiday Calendar — it was not used by any screen or calculation. Existing data stays in the database; it can be brought back if a holiday-aware plan is added later.</div>
</div>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
