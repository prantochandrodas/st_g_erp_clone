@extends('layouts.app')

@section('title')
@verbatim
Approval limits · ST G-ERP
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
<link href="/assets/css/approval-limits.css" rel="stylesheet"/>
@endverbatim
@endsection

@section('content')
@verbatim
<div class="main">
<header class="st-head no-print">



<button aria-label="Menu" class="st-ic" id="stMenu" type="button"><i class="fa-solid fa-bars"></i></button><div class="st-badge"><i class="fa-solid fa-table-columns"></i></div><div class="st-title"><h1>Approval limits</h1><small>Demo data · as of 22-Dec-2026</small></div><div class="st-dots"><button data-t="indigo" style="--c:#111" title="indigo" type="button"></button><button data-t="blue" style="--c:#1d4ed8" title="blue" type="button"></button><button data-t="navy" style="--c:#14284b" title="navy" type="button"></button><button data-t="emerald" style="--c:#166534" title="emerald" type="button"></button><button data-t="teal" style="--c:#0f766e" title="teal" type="button"></button><button data-t="rose" style="--c:#8b1c2c" title="rose" type="button"></button><button data-t="violet" style="--c:#5b21b6" title="violet" type="button"></button></div><button class="st-btn" id="stSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl</kbd><kbd>K</kbd></button><button aria-label="Full screen" class="st-ic box" id="stFull" type="button"><i class="fa-solid fa-expand"></i></button><div class="st-user"><i>SY</i><span><b>System Administrator</b><small>Admin</small></span></div><a class="st-btn" href="/Authentication/login"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a><button class="st-btn print" id="stPrint" type="button"><i class="fa-solid fa-print"></i><span>Print</span></button><button class="st-btn" id="stExport" type="button"><i class="fa-solid fa-file-excel"></i><span>Export Excel</span></button></header>
<main class="content" id="alPage">
  <p class="al-intro">A company’s own value is used first; if it is empty, the value for both companies; if that is empty too, the default. <a href="/Dashboard/approvals">Back to Approval Center</a></p>
  <table class="al-table">
    <thead><tr><th>Document</th><th>Limit</th><th>What it does</th><th>Default</th><th>Both companies</th><th>FKCL</th><th>VAL</th></tr></thead>
    <tbody>
      <tr>
        <td class="al-doc">PI</td>
        <td class="al-name">PI above its bookings (%)</td>
        <td class="al-help">When the supplier’s PI is higher than the ticked bookings by more than this, Management must write a note to approve it. 0 = every PI above its bookings needs a note.</td>
        <td class="al-def">2 %</td>
        <td class="al-val" data-label="Both companies"><input type="text" inputmode="decimal" name="pi_both" placeholder="—" autocomplete="off" aria-label="PI limit, Both companies"></td>
        <td class="al-val" data-label="FKCL"><input type="text" inputmode="decimal" name="pi_fkcl" placeholder="—" autocomplete="off" aria-label="PI limit, FKCL"></td>
        <td class="al-val" data-label="VAL"><input type="text" inputmode="decimal" name="pi_val" placeholder="—" autocomplete="off" aria-label="PI limit, VAL"></td>
      </tr>
      <tr>
        <td class="al-doc">Estimation</td>
        <td class="al-name">Estimation rate above the budget rate (%)</td>
        <td class="al-help">When a line’s rate is higher than the budget’s rate for the same item by more than this, Management must write a note to approve it.</td>
        <td class="al-def">5 %</td>
        <td class="al-val" data-label="Both companies"><input type="text" inputmode="decimal" name="est_both" placeholder="—" autocomplete="off" aria-label="Estimation limit, Both companies"></td>
        <td class="al-val" data-label="FKCL"><input type="text" inputmode="decimal" name="est_fkcl" placeholder="—" autocomplete="off" aria-label="Estimation limit, FKCL"></td>
        <td class="al-val" data-label="VAL"><input type="text" inputmode="decimal" name="est_val" placeholder="—" autocomplete="off" aria-label="Estimation limit, VAL"></td>
      </tr>
      <tr>
        <td class="al-doc">Booking</td>
        <td class="al-name">Booking rate above the estimation rate (%)</td>
        <td class="al-help">When a booking line’s rate is higher than its approved estimation rate by more than this, only Management can confirm the booking, with a note.</td>
        <td class="al-def">0 %</td>
        <td class="al-val" data-label="Both companies"><input type="text" inputmode="decimal" name="book_both" placeholder="—" autocomplete="off" aria-label="Booking limit, Both companies"></td>
        <td class="al-val" data-label="FKCL"><input type="text" inputmode="decimal" name="book_fkcl" placeholder="—" autocomplete="off" aria-label="Booking limit, FKCL"></td>
        <td class="al-val" data-label="VAL"><input type="text" inputmode="decimal" name="book_val" placeholder="—" autocomplete="off" aria-label="Booking limit, VAL"></td>
      </tr>
      <tr>
        <td class="al-doc">Budget</td>
        <td class="al-name">Budget margin below (%)</td>
        <td class="al-help">When the budget’s margin (garment value minus total cost, as % of the garment value) is below this, Management must write a note to approve it.</td>
        <td class="al-def">5 %</td>
        <td class="al-val" data-label="Both companies"><input type="text" inputmode="decimal" name="bud_both" placeholder="—" autocomplete="off" aria-label="Budget limit, Both companies"></td>
        <td class="al-val" data-label="FKCL"><input type="text" inputmode="decimal" name="bud_fkcl" placeholder="—" autocomplete="off" aria-label="Budget limit, FKCL"></td>
        <td class="al-val" data-label="VAL"><input type="text" inputmode="decimal" name="bud_val" placeholder="—" autocomplete="off" aria-label="Budget limit, VAL"></td>
      </tr>
      <tr>
        <td class="al-doc">Planning</td>
        <td class="al-name">Material counted as received at (%)</td>
        <td class="al-help">A booking line counts as received on the planning board when this % of its booked qty is in the store. 100 = everything must be in.</td>
        <td class="al-def">100 %</td>
        <td class="al-val" data-label="Both companies"><input type="text" inputmode="decimal" name="plan_both" placeholder="—" autocomplete="off" aria-label="Planning limit, Both companies"></td>
        <td class="al-val" data-label="FKCL"><input type="text" inputmode="decimal" name="plan_fkcl" placeholder="—" autocomplete="off" aria-label="Planning limit, FKCL"></td>
        <td class="al-val" data-label="VAL"><input type="text" inputmode="decimal" name="plan_val" placeholder="—" autocomplete="off" aria-label="Planning limit, VAL"></td>
      </tr>
    </tbody>
  </table>
  <div class="al-bar">
    <button type="button" class="al-btn" id="alSave">Save limits</button>
    <button type="button" class="al-btn ghost" id="alDiscard" hidden>Discard changes</button>
    <span class="al-status" id="alStatus" role="status"></span>
  </div>
</main>
</div>
</div>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/premium-ui.js"></script>
<script src="/assets/js/head-colors.js"></script>
<script src="/assets/js/demo.js"></script><script src="/assets/js/chrome.js"></script><script src="/assets/js/approval-limits.js"></script>
@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
@endverbatim
@endsection
