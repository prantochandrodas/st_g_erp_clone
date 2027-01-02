@extends('layouts.app')

@section('title', 'merch-m-bill-accounts · ST G-ERP')
@section('heading', 'merch-m-bill-accounts — Floors')

@section('page')
    @include('partials.master-data-tabs')


        <main class="content">
          <div
            class="no-print"
            style="
              display: flex;
              gap: 12px;
              flex-wrap: wrap;
              margin-bottom: 14px;
            "
          >
            <div
              class="card"
              style="
                padding: 14px 18px;
                flex: 1;
                min-width: 170px;
                border-top: 3px solid #2f6fed;
              "
            >
              <div style="font-size: 12px; opacity: 0.65">Total records</div>
              <b style="font-size: 24px">211</b>
            </div>
            <div
              class="card"
              style="
                padding: 14px 18px;
                flex: 1;
                min-width: 170px;
                border-top: 3px solid #12a150;
              "
            >
              <div style="font-size: 12px; opacity: 0.65">Approved / Done</div>
              <b style="font-size: 24px">52</b>
            </div>
            <div
              class="card"
              style="
                padding: 14px 18px;
                flex: 1;
                min-width: 170px;
                border-top: 3px solid #f08c00;
              "
            >
              <div style="font-size: 12px; opacity: 0.65">Pending</div>
              <b style="font-size: 24px">31</b>
            </div>
            <div
              class="card"
              style="
                padding: 14px 18px;
                flex: 1;
                min-width: 170px;
                border-top: 3px solid #7044e0;
              "
            >
              <div style="font-size: 12px; opacity: 0.65">This month</div>
              <b style="font-size: 24px">65,949</b>
            </div>
          </div>
          <nav aria-label="Same subject" class="sis no-print">
            <a href="../Audit/merch-m-bill-audit.html">PI / Bill Audit</a
            ><a aria-current="page" class="on" href="merch-m-bill-accounts.html"
              >PI / Bill Accounts</a
            >
          </nav>
          <style>
            .pk-only {
              display: none;
            }
            @media print {
              html.pk .pk-only {
                display: block;
              }
              html.pk body {
                background: #fff;
                color: #111;
              }
              html.pk .sidebar,
              html.pk .topbar,
              html.pk .no-print,
              html.pk .flash,
              html.pk nav.sis,
              html.pk .pk-hide,
              html.pk button,
              html.pk .btn,
              html.pk .pager,
              html.pk .pagination,
              html.pk .flt-kept {
                display: none !important;
              }
              html.pk .main {
                margin: 0 !important;
                padding: 0 !important;
                width: auto !important;
              }
              html.pk .content {
                padding: 0 !important;
                margin: 0 !important;
                max-width: none !important;
              }
              html.pk .card,
              html.pk .card-b {
                border: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 0 4px !important;
                background: #fff !important;
              }
              html.pk .tablewrap {
                max-height: none !important;
                overflow: visible !important;
              }
              html.pk table {
                font-size: 8.2pt !important;
                border-collapse: collapse !important;
                width: 100% !important;
              }
              html.pk table th,
              html.pk table td {
                padding: 2px 4px !important;
                border: 1px solid #b9c0c8 !important;
                color: #111 !important;
                background: #fff !important;
                position: static !important;
                box-shadow: none !important;
              }
              html.pk table thead th {
                background: #eceff3 !important;
                font-weight: 700 !important;
              }
              html.pk thead {
                display: table-header-group;
              }
              html.pk tr {
                break-inside: avoid;
                page-break-inside: avoid;
              }
              html.pk a {
                color: #111 !important;
                text-decoration: none !important;
              }
              html.pk input,
              html.pk select,
              html.pk textarea {
                border: 0 !important;
                background: transparent !important;
                -webkit-appearance: none;
                appearance: none;
                box-shadow: none !important;
                color: #111 !important;
                padding: 0 !important;
              }
              html.pk .pk-head,
              html.pk-brand .pk-head {
                display: flex !important;
                align-items: flex-start;
                gap: 10px;
                border-bottom: 1.5px solid #111;
                padding-bottom: 5px;
                margin-bottom: 6px;
              }
              html.pk .pk-head img,
              html.pk-brand .pk-head img {
                width: 88px;
                height: 34px;
                object-fit: contain;
              }
              html.pk .pk-head .g,
              html.pk-brand .pk-head .g {
                font: bold 14pt Arial;
              }
              html.pk .pk-head .a,
              html.pk-brand .pk-head .a {
                font-size: 7.5pt;
                color: #333;
              }
              html.pk .pk-head .t,
              html.pk-brand .pk-head .t {
                font: bold 12pt Arial;
                margin-top: 3px;
              }
              html.pk .pk-head .s,
              html.pk-brand .pk-head .s {
                font-size: 8.5pt;
                color: #333;
              }
              html.pk .pk-head .r,
              html.pk-brand .pk-head .r {
                margin-left: auto;
                text-align: right;
                font-size: 7.5pt;
                color: #333;
              }
              html.pk .pk-flt {
                font-size: 8pt;
                color: #222;
                margin: 0 0 5px;
              }
              html.pk .pk-sign {
                display: grid !important;
                grid-template-columns: repeat(4, 1fr);
                gap: 22px;
                margin-top: 42px;
                break-inside: avoid;
                page-break-inside: avoid;
              }
              html.pk .pk-sign div {
                border-top: 1px solid #111;
                padding-top: 3px;
                text-align: center;
                font-size: 8.5pt;
                font-weight: 600;
              }
            }
          </style>
          <div class="pk-only pk-head" style="display: none">
            <img
              alt="ST G-ERP"
              src="../../assets/images/brand/shangu-report.jpg"
            />
            <div>
              <div class="g">ST G-ERP</div>
              <div class="a">
                Shangu Valley, House - 5/A, Road - 33, Sector - 7, Uttara,
                Dhaka- 1230
              </div>
              <div class="t" id="pkTitle"></div>
              <div class="s" id="pkSub"></div>
            </div>
            <div class="r">
              Printed <span id="pkWhen"></span><br />by System Administrator
            </div>
          </div>
          <div class="pk-only pk-flt" id="pkFlt"></div>
          <template id="pkSignT"
            ><div class="pk-only pk-sign">
              <div>Merchandiser</div>
              <div>Sr. Merchandiser</div>
              <div>Head of Merchandising</div>
              <div>Approved by</div>
            </div></template
          >
          <style>
            .mr,
            .mf .card {
              background: #fff;
              padding: 0;
              margin: 0 0 14px;
              overflow: hidden;
            }
            .mr .btn,
            .mf .btn,
            .mm-ask .btn,
            .mr-b {
              background: #111 !important;
              color: #fff !important;
              border: 1px solid #111 !important;
              border-radius: 8px;
              padding: 0 13px;
              height: 34px;
              font-size: 12.5px;
              font-weight: 600;
              display: inline-flex;
              align-items: center;
              text-decoration: none;
              cursor: pointer;
              box-shadow: none !important;
              white-space: nowrap;
            }
            .mf .btn[disabled],
            .mm-ask .btn[disabled] {
              opacity: 0.45;
              cursor: default;
            }
            .mr-b,
            .mf .btn.sm {
              height: 26px;
              padding: 0 9px;
              font-size: 11.5px;
              border-radius: 6px;
            }
            .mr-setup {
              display: flex;
              gap: 2px;
              overflow-x: auto;
              margin-bottom: 10px;
              border-bottom: 1px solid #e5e7eb;
            }
            .mr-setup a {
              padding: 8px 12px;
              font-size: 12.5px;
              font-weight: 600;
              color: #64748b;
              text-decoration: none;
              white-space: nowrap;
              border-bottom: 2px solid transparent;
            }
            .mr-setup a.on {
              color: #111;
              border-color: #111;
            }
            .topbar a[href^="/export.xlsx"] {
              display: none;
            }
            .mr-f {
              display: flex;
              gap: 8px;
              align-items: center;
              flex-wrap: wrap;
              padding: 12px 14px;
            }
            .mr-setup + .mr .mr-w {
              max-height: calc(100vh - 302px);
            }
            .mr-f select,
            .mr-f input {
              height: 34px;
              font-size: 12.5px;
              max-width: 160px;
              min-width: 0;
              width: auto;
            }
            .mr-f .mr-q {
              flex: 1 1 180px;
              max-width: 280px;
            }
            .mr-l {
              font-size: 12px;
              color: #64748b;
            }
            .mr-sp {
              flex: 1;
            }
            .mr-tabs {
              display: flex;
              gap: 2px;
              overflow-x: auto;
              padding: 0 10px;
              border-bottom: 1px solid #e5e7eb;
            }
            .mr-tabs a {
              padding: 8px 11px;
              font-size: 12.5px;
              font-weight: 600;
              color: #64748b;
              text-decoration: none;
              white-space: nowrap;
              border-bottom: 2px solid transparent;
            }
            .mr-tabs a.on {
              color: #111;
              border-color: #111;
            }
            .mr-tabs i {
              font-style: normal;
              font-weight: 500;
              color: #94a3b8;
              font-size: 11.5px;
            }
            .mr-w {
              max-height: calc(100vh - 258px);
              overflow: auto;
            }
            .mr-t {
              width: 100%;
              border-collapse: separate;
              border-spacing: 0;
            }
            .mr-t th {
              position: sticky;
              top: 0;
              z-index: 2;
              white-space: nowrap;
            }
            .mr-t td {
              white-space: nowrap;
              overflow: hidden;
              text-overflow: ellipsis;
              max-width: 200px;
              font-size: 12.5px;
              padding: 6px 9px;
            }
            .mr-t .num {
              text-align: right;
              font-variant-numeric: tabular-nums;
            }
            .mr-t a {
              color: #111;
              text-decoration: none;
            }
            .mr-t a:hover {
              text-decoration: underline;
            }
            .na {
              color: #b6bdc8;
            }
            .mr-none {
              text-align: center !important;
              color: #64748b;
              padding: 34px !important;
            }
            .mr-foot {
              display: flex;
              gap: 14px;
              align-items: center;
              padding: 10px 14px;
              font-size: 12px;
              color: #64748b;
              border-top: 1px solid #eef0f3;
            }
            .mr-note {
              font-size: 11.5px;
            }
            .mr-chip {
              display: inline-block;
              padding: 2px 9px;
              border-radius: 99px;
              font-size: 11.5px;
              font-weight: 600;
              background: #eef0f3;
              color: #475569;
            }
            .mr-chip.g {
              background: #dcfce7;
              color: #166534;
            }
            .mr-chip.y {
              background: #fef3c7;
              color: #92400e;
            }
            .mr-chip.r {
              background: #fee2e2;
              color: #991b1b;
            }
            .mf-bar {
              display: flex;
              gap: 8px;
              align-items: center;
              flex-wrap: wrap;
              margin-bottom: 12px;
            }
            .mf-no {
              font-size: 16px;
              font-weight: 700;
              color: #111;
            }
            .mf h3 {
              margin: 0;
              padding: 11px 14px;
              font-size: 13px;
              font-weight: 700;
              border-bottom: 1px solid #eef0f3;
              display: flex;
              align-items: center;
              gap: 10px;
            }
            .mf-g {
              display: grid;
              grid-template-columns: repeat(5, minmax(0, 1fr));
              gap: 11px 14px;
              padding: 14px;
            }
            .mf-g .w {
              grid-column: span 2;
            }
            @media (max-width: 1100px) {
              .mf-g {
                grid-template-columns: repeat(3, minmax(0, 1fr));
              }
            }
            @media (max-width: 640px) {
              .mf-g {
                grid-template-columns: 1fr;
              }
              .mf-g .w {
                grid-column: auto;
              }
            }
            .mf label {
              display: block;
              font-size: 11.5px;
              color: #475569;
              font-weight: 600;
              margin-bottom: 3px;
            }
            .mf label b,
            .mm-ask label b {
              color: #c62828;
            }
            .mf input,
            .mf select,
            .mf textarea,
            .mm-ask input,
            .mm-ask textarea {
              width: 100%;
              box-sizing: border-box;
              height: 34px;
              font-size: 13px;
              border: 1px solid #d8dde5;
              border-radius: 8px;
              padding: 0 9px;
              background: #fff;
              color: #111;
            }
            .mf textarea,
            .mm-ask textarea {
              height: 62px;
              padding: 7px 9px;
              resize: vertical;
            }
            .mf input[disabled],
            .mf select[disabled],
            .mf textarea[disabled] {
              background: #f6f7f9;
              color: #334155;
              opacity: 1;
              -webkit-text-fill-color: #334155;
            }
            .mf .err {
              border-color: #c62828 !important;
            }
            .mf-t {
              width: 100%;
              border-collapse: collapse;
            }
            .mf-t th {
              font-size: 11.5px;
              text-align: left;
              white-space: nowrap;
              padding: 7px 8px;
            }
            .mf-t td {
              padding: 4px 5px;
              border-bottom: 1px solid #eef0f3;
              font-size: 12.5px;
            }
            .mf-t td input,
            .mf-t td select {
              height: 30px;
              border-radius: 6px;
              font-size: 12.5px;
              padding: 0 7px;
            }
            .mf-t .num,
            .mf-t .num input {
              text-align: right;
            }
            .mf-t .ro {
              color: #334155;
              white-space: nowrap;
              overflow: hidden;
              text-overflow: ellipsis;
              max-width: 230px;
            }
            .mf-sum {
              display: flex;
              gap: 26px;
              flex-wrap: wrap;
              padding: 12px 14px;
            }
            .mf-sum div {
              font-size: 11.5px;
              color: #64748b;
            }
            .mf-sum b {
              display: block;
              font-size: 16px;
              color: #111;
              font-variant-numeric: tabular-nums;
            }
            .mf-steps {
              display: flex;
              margin: 0 0 12px;
              flex-wrap: wrap;
            }
            .mf-steps i {
              font-style: normal;
              font-size: 11.5px;
              font-weight: 600;
              padding: 5px 12px;
              background: #eef0f3;
              color: #64748b;
              border-right: 2px solid #fff;
            }
            .mf-steps .d {
              background: #dcfce7;
              color: #166534;
            }
            .mf-steps .n {
              background: #111;
              color: #fff;
            }
            .mf-back {
              background: #fee2e2;
              color: #991b1b;
              border-radius: 8px;
              padding: 9px 13px;
              font-size: 13px;
              margin-bottom: 12px;
            }
            .mf-lock {
              font-size: 12px;
              color: #64748b;
            }
            .mm-lov {
              position: fixed;
              z-index: 9999;
              background: #fff;
              border: 1px solid #d8dde5;
              border-radius: 8px;
              box-shadow: 0 12px 34px rgba(0, 0, 0, 0.16);
              max-height: 290px;
              overflow: auto;
              min-width: 300px;
              max-width: 640px;
            }
            .mm-lov div {
              display: flex;
              gap: 14px;
              padding: 7px 11px;
              font-size: 12.5px;
              cursor: pointer;
              border-bottom: 1px solid #f3f4f6;
            }
            .mm-lov div.on,
            .mm-lov div:hover {
              background: #f1f5f9;
            }
            .mm-lov span {
              color: #64748b;
              white-space: nowrap;
            }
            .mm-lov b {
              flex: 1;
            }
            .mm-lov p {
              margin: 0;
              padding: 12px;
              font-size: 12.5px;
              color: #64748b;
            }
            .mm-ask {
              position: fixed;
              inset: 0;
              background: rgba(15, 23, 42, 0.35);
              z-index: 9990;
              display: grid;
              place-items: center;
            }
            .mm-ask > div {
              background: #fff;
              border-radius: 12px;
              padding: 18px;
              width: min(430px, 92vw);
            }
            .mm-ask h4 {
              margin: 0 0 12px;
              font-size: 15px;
            }
            .mm-ask label {
              display: block;
              font-size: 12px;
              font-weight: 600;
              color: #475569;
              margin: 8px 0 3px;
            }
            .mm-ask .x {
              display: flex;
              gap: 8px;
              justify-content: flex-end;
              margin-top: 14px;
            }
            .mm-ask p {
              color: #c62828;
              font-size: 12.5px;
              margin: 8px 0 0;
            }
            .mm-toast {
              position: fixed;
              right: 22px;
              bottom: 22px;
              z-index: 9999;
              background: #111;
              color: #fff;
              border-radius: 9px;
              padding: 11px 16px;
              font-size: 13px;
              max-width: 480px;
              box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            }
            .mm-toast.r {
              background: #b91c1c;
            }
            @media print {
              .mr-w {
                max-height: none;
                overflow: visible;
              }
              .mr-t th {
                position: static;
              }
              .mf .btn {
                display: none !important;
              }
              .mf-g {
                grid-template-columns: repeat(4, 1fr);
              }
            }
          </style>
          <div class="card mr">
            <form class="mr-f no-print" method="get">
              <input class="mr-q" name="q" placeholder="Search" value="" />
              <button class="btn" type="submit">Show</button>
              <span class="mr-sp"></span>
              <a class="btn" href="#">Excel</a>
            </form>
            <div class="tablewrap mr-w">
              <table class="grid mr-t">
                <thead>
                  <tr></tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
            <div class="mr-foot"><span class="mr-sp"></span></div>
          </div>
          <div class="card">
            <h3 style="padding: 12px 16px; margin: 0">
              PI / Bill Accounts — list
            </h3>
            <div class="tablewrap">
              <table class="grid compact">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Ref No</th>
                    <th>Buyer</th>
                    <th>Style</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>18-Dec-2026</td>
                    <td>SG-26-1200</td>
                    <td>PEPCO</td>
                    <td>ST-4100</td>
                    <td>Rib 1x1</td>
                    <td>7,698</td>
                    <td>23,717.00</td>
                    <td>Pending</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>14-Dec-2026</td>
                    <td>SG-26-1213</td>
                    <td>Reliance</td>
                    <td>ST-4107</td>
                    <td>Poly Bag</td>
                    <td>5,348</td>
                    <td>29,316.00</td>
                    <td>Pending</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>01-Dec-2026</td>
                    <td>SG-26-1226</td>
                    <td>Fashion Linq</td>
                    <td>ST-4114</td>
                    <td>Main Label</td>
                    <td>9,425</td>
                    <td>9,841.00</td>
                    <td>Pending</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>09-Dec-2026</td>
                    <td>SG-26-1239</td>
                    <td>Pull&amp;Bear</td>
                    <td>ST-4121</td>
                    <td>Poly Bag</td>
                    <td>11,630</td>
                    <td>12,635.00</td>
                    <td>Approved</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td>01-Dec-2026</td>
                    <td>SG-26-1252</td>
                    <td>Piazza Italia</td>
                    <td>ST-4128</td>
                    <td>Sewing Thread</td>
                    <td>803</td>
                    <td>5,149.00</td>
                    <td>Completed</td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td>09-Dec-2026</td>
                    <td>SG-26-1265</td>
                    <td>UCM Sportswear</td>
                    <td>ST-4135</td>
                    <td>Rib 1x1</td>
                    <td>10,133</td>
                    <td>8,138.00</td>
                    <td>Completed</td>
                  </tr>
                  <tr>
                    <td>7</td>
                    <td>07-Dec-2026</td>
                    <td>SG-26-1278</td>
                    <td>Fashion Linq</td>
                    <td>ST-4142</td>
                    <td>Main Label</td>
                    <td>11,879</td>
                    <td>16,243.00</td>
                    <td>Approved</td>
                  </tr>
                  <tr>
                    <td>8</td>
                    <td>08-Dec-2026</td>
                    <td>SG-26-1291</td>
                    <td>UCM Sportswear</td>
                    <td>ST-4149</td>
                    <td>Single Jersey 160 GSM</td>
                    <td>7,695</td>
                    <td>39,519.00</td>
                    <td>Approved</td>
                  </tr>
                  <tr>
                    <td>9</td>
                    <td>11-Dec-2026</td>
                    <td>SG-26-1304</td>
                    <td>Reliance</td>
                    <td>ST-4156</td>
                    <td>Sewing Thread</td>
                    <td>8,285</td>
                    <td>11,838.00</td>
                    <td>Completed</td>
                  </tr>
                  <tr>
                    <td>10</td>
                    <td>16-Dec-2026</td>
                    <td>SG-26-1317</td>
                    <td>Deltex</td>
                    <td>ST-4163</td>
                    <td>Sewing Thread</td>
                    <td>6,732</td>
                    <td>30,557.00</td>
                    <td>Pending</td>
                  </tr>
                  <tr>
                    <td>11</td>
                    <td>18-Dec-2026</td>
                    <td>SG-26-1330</td>
                    <td>Fashion Linq</td>
                    <td>ST-4170</td>
                    <td>Main Label</td>
                    <td>10,775</td>
                    <td>7,539.00</td>
                    <td>Completed</td>
                  </tr>
                  <tr>
                    <td>12</td>
                    <td>18-Dec-2026</td>
                    <td>SG-26-1343</td>
                    <td>Pull&amp;Bear</td>
                    <td>ST-4177</td>
                    <td>Single Jersey 160 GSM</td>
                    <td>1,700</td>
                    <td>16,956.00</td>
                    <td>Running</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </main>


@endsection

@push('scripts')

@endpush
