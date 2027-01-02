<?php

use App\Http\Controllers\AdminPanel\RoleController;
use App\Http\Controllers\AdminPanel\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterDataSetup\BuyerController;
use App\Http\Controllers\MasterDataSetup\CpmRateController;
use App\Http\Controllers\MasterDataSetup\EmployeeController;
use App\Http\Controllers\MasterDataSetup\FactoryController;
use App\Http\Controllers\MasterDataSetup\FloorController;
use App\Http\Controllers\MasterDataSetup\ItemController;
use App\Http\Controllers\MasterDataSetup\LineController;
use App\Http\Controllers\MasterDataSetup\MerchandiserController;
use App\Http\Controllers\MasterDataSetup\ProductionDefaultController;
use App\Http\Controllers\MasterDataSetup\ProductionManagerController;
use App\Http\Controllers\MerchandisingMasters\AccHolderController;
use App\Http\Controllers\MerchandisingMasters\BuyerDeptController;
use App\Http\Controllers\MerchandisingMasters\CompanyController;
use App\Http\Controllers\MerchandisingMasters\CurrencyController;
use App\Http\Controllers\MerchandisingMasters\GmtItemController;
use App\Http\Controllers\MerchandisingMasters\LocalAgentController;
use App\Http\Controllers\MerchandisingMasters\OrderProcessController;
use App\Http\Controllers\MerchandisingMasters\OrderTypeController;
use App\Http\Controllers\MerchandisingMasters\PackTypeController;
use App\Http\Controllers\MerchandisingMasters\PayTermController;
use App\Http\Controllers\MerchandisingMasters\PbuyerController;
use App\Http\Controllers\MerchandisingMasters\SeasonController;
use App\Http\Controllers\MerchandisingMasters\SeasonYearController;
use App\Http\Controllers\MerchandisingMasters\UomController;
use App\Http\Controllers\MerchandisingMasters\WashProcessController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/Authentication/login');
Route::get('/Authentication/login', [AuthController::class, 'show'])->name('login');
Route::post('/Authentication/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Ekhan theke sob page-e login ar permission lagbe
Route::middleware(['auth', 'screen'])->group(function () {

    Route::prefix('Admin-Panel')->group(function () {
        Route::get('/settings-index', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/settings-roles-page', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    });

    // Accounts
    Route::prefix('Accounts')->name('accounts.')->group(function () {
        Route::view('/accounts-autopost', 'pages.accounts.accounts-autopost')->name('accounts-autopost');
        Route::view('/accounts-bs', 'pages.accounts.accounts-bs')->name('accounts-bs');
        Route::view('/accounts-cashflow', 'pages.accounts.accounts-cashflow')->name('accounts-cashflow');
        Route::view('/accounts-chart', 'pages.accounts.accounts-chart')->name('accounts-chart');
        Route::view('/accounts-gl', 'pages.accounts.accounts-gl')->name('accounts-gl');
        Route::view('/accounts-income-statement', 'pages.accounts.accounts-income-statement')->name('accounts-income-statement');
        Route::view('/accounts-is', 'pages.accounts.accounts-is')->name('accounts-is');
        Route::view('/accounts-ledger', 'pages.accounts.accounts-ledger')->name('accounts-ledger');
        Route::view('/accounts-opening', 'pages.accounts.accounts-opening')->name('accounts-opening');
        Route::view('/accounts-payment-advice', 'pages.accounts.accounts-payment-advice')->name('accounts-payment-advice');
        Route::view('/accounts-periods', 'pages.accounts.accounts-periods')->name('accounts-periods');
        Route::view('/accounts-pl', 'pages.accounts.accounts-pl')->name('accounts-pl');
        Route::view('/accounts-pride-tb', 'pages.accounts.accounts-pride-tb')->name('accounts-pride-tb');
        Route::view('/accounts-tb', 'pages.accounts.accounts-tb')->name('accounts-tb');
        Route::view('/accounts', 'pages.accounts.accounts')->name('accounts');
    });

    // Admin Panel
    Route::prefix('Admin-Panel')->name('admin-panel.')->group(function () {
        Route::view('/databank-index', 'pages.admin-panel.databank-index')->name('databank-index');
        Route::view('/settings-erpnext-sync', 'pages.admin-panel.settings-erpnext-sync')->name('settings-erpnext-sync');
        Route::view('/settings-system', 'pages.admin-panel.settings-system')->name('settings-system');
        Route::view('/settings-verification', 'pages.admin-panel.settings-verification')->name('settings-verification');
    });

    // Audit
    Route::prefix('Audit')->name('audit.')->group(function () {
        Route::view('/merch-m-bblc-match', 'pages.audit.merch-m-bblc-match')->name('merch-m-bblc-match');
        Route::view('/merch-m-bill-audit', 'pages.audit.merch-m-bill-audit')->name('merch-m-bill-audit');
        Route::view('/merch-m-budget-audit', 'pages.audit.merch-m-budget-audit')->name('merch-m-budget-audit');
        Route::view('/merch-m-pi-budget', 'pages.audit.merch-m-pi-budget')->name('merch-m-pi-budget');
        Route::view('/merch-m-quotation-audit', 'pages.audit.merch-m-quotation-audit')->name('merch-m-quotation-audit');
        Route::view('/merch-m-wo-match', 'pages.audit.merch-m-wo-match')->name('merch-m-wo-match');
    });

    // Commercial
    Route::prefix('Commercial')->name('commercial.')->group(function () {
        Route::view('/commercial-bblc-list', 'pages.commercial.commercial-bblc-list')->name('commercial-bblc-list');
        Route::view('/commercial-desk', 'pages.commercial.commercial-desk')->name('commercial-desk');
        Route::view('/commercial-file-list', 'pages.commercial.commercial-file-list')->name('commercial-file-list');
        Route::view('/commercial-file-status', 'pages.commercial.commercial-file-status')->name('commercial-file-status');
        Route::view('/commercial-inv-list', 'pages.commercial.commercial-inv-list')->name('commercial-inv-list');
        Route::view('/commercial-invoice-register', 'pages.commercial.commercial-invoice-register')->name('commercial-invoice-register');
        Route::view('/commercial-lc-list', 'pages.commercial.commercial-lc-list')->name('commercial-lc-list');
        Route::view('/commercial-maturity', 'pages.commercial.commercial-maturity')->name('commercial-maturity');
        Route::view('/commercial-outstanding', 'pages.commercial.commercial-outstanding')->name('commercial-outstanding');
        Route::view('/commercial-real-list', 'pages.commercial.commercial-real-list')->name('commercial-real-list');
        Route::view('/commercial-settings', 'pages.commercial.commercial-settings')->name('commercial-settings');
        Route::view('/commercial-shipment-register', 'pages.commercial.commercial-shipment-register')->name('commercial-shipment-register');
        Route::view('/commercial-sub-list', 'pages.commercial.commercial-sub-list')->name('commercial-sub-list');
        Route::view('/masters-setup-cm', 'pages.commercial.masters-setup-cm')->name('masters-setup-cm');
    });

    // Cutting
    Route::prefix('Cutting')->name('cutting.')->group(function () {
        Route::view('/fabric-status', 'pages.cutting.fabric-status')->name('fabric-status');
        Route::view('/production-cutting-bundles', 'pages.cutting.production-cutting-bundles')->name('production-cutting-bundles');
        Route::view('/production-cutting-closing', 'pages.cutting.production-cutting-closing')->name('production-cutting-closing');
        Route::view('/production-cutting-entry', 'pages.cutting.production-cutting-entry')->name('production-cutting-entry');
        Route::view('/production-cutting-line', 'pages.cutting.production-cutting-line')->name('production-cutting-line');
        Route::view('/production-cutting-markers', 'pages.cutting.production-cutting-markers')->name('production-cutting-markers');
        Route::view('/production-cutting-outside', 'pages.cutting.production-cutting-outside')->name('production-cutting-outside');
        Route::view('/production-cutting-plan-approval', 'pages.cutting.production-cutting-plan-approval')->name('production-cutting-plan-approval');
        Route::view('/production-cutting-plan', 'pages.cutting.production-cutting-plan')->name('production-cutting-plan');
        Route::view('/production-cutting-register-bundle', 'pages.cutting.production-cutting-register-bundle')->name('production-cutting-register-bundle');
        Route::view('/production-cutting-register', 'pages.cutting.production-cutting-register')->name('production-cutting-register');
        Route::view('/production-cutting-remnants', 'pages.cutting.production-cutting-remnants')->name('production-cutting-remnants');
        Route::view('/production-cutting-reports', 'pages.cutting.production-cutting-reports')->name('production-cutting-reports');
    });

    // Dashboard
    Route::prefix('Dashboard')->name('dashboard.')->group(function () {
        Route::view('/approvals', 'pages.dashboard.approvals')->name('approvals');
        Route::view('/dashboard', 'pages.dashboard.dashboard')->name('dashboard');
        Route::view('/hourly-page', 'pages.dashboard.hourly-page')->name('hourly-page');
        Route::view('/planning-page', 'pages.dashboard.planning-page')->name('planning-page');
        Route::view('/tvboard-launcher', 'pages.dashboard.tvboard-launcher')->name('tvboard-launcher');
    });

    // Data Entry
    Route::prefix('Data-Entry')->name('data-entry.')->group(function () {
        Route::view('/dailyplan-manpower-page', 'pages.data-entry.dailyplan-manpower-page')->name('dailyplan-manpower-page');
        Route::view('/dailyplan-target-page', 'pages.data-entry.dailyplan-target-page')->name('dailyplan-target-page');
        Route::view('/orders-index', 'pages.data-entry.orders-index')->name('orders-index');
        Route::view('/outsource-page', 'pages.data-entry.outsource-page')->name('outsource-page');
        Route::view('/production-cutting', 'pages.data-entry.production-cutting')->name('production-cutting');
        Route::view('/production-fin-size', 'pages.data-entry.production-fin-size')->name('production-fin-size');
        Route::view('/production-finishing', 'pages.data-entry.production-finishing')->name('production-finishing');
        Route::view('/production-hourly-entry', 'pages.data-entry.production-hourly-entry')->name('production-hourly-entry');
        Route::view('/production-input-entry', 'pages.data-entry.production-input-entry')->name('production-input-entry');
        Route::view('/production-line-input', 'pages.data-entry.production-line-input')->name('production-line-input');
        Route::view('/production-line-output', 'pages.data-entry.production-line-output')->name('production-line-output');
        Route::view('/production-packing-list', 'pages.data-entry.production-packing-list')->name('production-packing-list');
        Route::view('/production-packing-register', 'pages.data-entry.production-packing-register')->name('production-packing-register');
        Route::view('/production-sewing', 'pages.data-entry.production-sewing')->name('production-sewing');
    });

    // Efficiency
    Route::prefix('Efficiency')->name('efficiency.')->group(function () {
        Route::view('/ie-efficiency-floor', 'pages.efficiency.ie-efficiency-floor')->name('ie-efficiency-floor');
        Route::view('/ie-efficiency-line', 'pages.efficiency.ie-efficiency-line')->name('ie-efficiency-line');
        Route::view('/ie-efficiency-rank', 'pages.efficiency.ie-efficiency-rank')->name('ie-efficiency-rank');
    });

    // Gate Pass
    Route::prefix('Gate-Pass')->name('gate-pass.')->group(function () {
        Route::view('/gatepass-approval', 'pages.gate-pass.gatepass-approval')->name('gatepass-approval');
        Route::view('/gatepass-register', 'pages.gate-pass.gatepass-register')->name('gatepass-register');
        Route::view('/gatepass-returnable', 'pages.gate-pass.gatepass-returnable')->name('gatepass-returnable');
        Route::view('/gatepass-scan', 'pages.gate-pass.gatepass-scan')->name('gatepass-scan');
        Route::view('/gatepass-types', 'pages.gate-pass.gatepass-types')->name('gatepass-types');
        Route::view('/merch-m-gate-in', 'pages.gate-pass.merch-m-gate-in')->name('merch-m-gate-in');
        Route::view('/merch-m-gate-return', 'pages.gate-pass.merch-m-gate-return')->name('merch-m-gate-return');
    });

    // HR Payroll
    Route::prefix('HR-Payroll')->name('hr-payroll.')->group(function () {
        Route::view('/hr-mp-list', 'pages.hr-payroll.hr-mp-list')->name('hr-mp-list');
        Route::view('/hr-mp-status', 'pages.hr-payroll.hr-mp-status')->name('hr-mp-status');
        Route::view('/hr-register', 'pages.hr-payroll.hr-register')->name('hr-register');
        Route::view('/hr-salary-rules', 'pages.hr-payroll.hr-salary-rules')->name('hr-salary-rules');
        Route::view('/hr-setup', 'pages.hr-payroll.hr-setup')->name('hr-setup');
    });

    // IE SAM
    Route::prefix('IE-SAM')->name('ie-sam.')->group(function () {
        Route::view('/capacity-web-skills', 'pages.ie-sam.capacity-web-skills')->name('capacity-web-skills');
        Route::view('/ie-critical', 'pages.ie-sam.ie-critical')->name('ie-critical');
        Route::view('/ie-layout', 'pages.ie-sam.ie-layout')->name('ie-layout');
        Route::view('/ietools-home', 'pages.ie-sam.ietools-home')->name('ietools-home');
        Route::view('/ietools-machines', 'pages.ie-sam.ietools-machines')->name('ietools-machines');
        Route::view('/ietools-tools', 'pages.ie-sam.ietools-tools')->name('ietools-tools');
        Route::view('/ob-library', 'pages.ie-sam.ob-library')->name('ob-library');
        Route::view('/thread-library', 'pages.ie-sam.thread-library')->name('thread-library');
    });

    // Management MIS
    Route::prefix('Management-MIS')->name('management-mis.')->group(function () {
        Route::view('/approvals-limits', 'pages.management-mis.approvals-limits')->name('approvals-limits');
        Route::view('/mis-balance', 'pages.management-mis.mis-balance')->name('mis-balance');
        Route::view('/mis-dashboard', 'pages.management-mis.mis-dashboard')->name('mis-dashboard');
        Route::view('/mis-joblink', 'pages.management-mis.mis-joblink')->name('mis-joblink');
        Route::view('/mis-recon', 'pages.management-mis.mis-recon')->name('mis-recon');
        Route::view('/mis-report-btb', 'pages.management-mis.mis-report-btb')->name('mis-report-btb');
        Route::view('/mis-report-exceptions', 'pages.management-mis.mis-report-exceptions')->name('mis-report-exceptions');
        Route::view('/mis-report-export', 'pages.management-mis.mis-report-export')->name('mis-report-export');
        Route::view('/mis-report-merch', 'pages.management-mis.mis-report-merch')->name('mis-report-merch');
        Route::view('/mis-report-payable', 'pages.management-mis.mis-report-payable')->name('mis-report-payable');
        Route::view('/mis-report-production', 'pages.management-mis.mis-report-production')->name('mis-report-production');
    });

    // Master Data Setup
    Route::prefix('Master-Data-Setup')->name('master-data-setup.')->group(function () {
        Route::view('/lineqr-sheet', 'pages.master-data-setup.lineqr-sheet')->name('lineqr-sheet');
        Route::view('/masters-setup', 'pages.master-data-setup.masters-setup')->name('masters-setup');
        Route::view('/setup-guide-main', 'pages.master-data-setup.setup-guide-main')->name('setup-guide-main');
        Route::get('/masters-kind-factory', [FactoryController::class, 'index'])->name('masters-kind-factory.index');
        Route::get('/masters-kind-factory/getdata', [FactoryController::class, 'getdata'])->name('masters-kind-factory.getdata');
        Route::get('/masters-kind-factory/template', [FactoryController::class, 'template'])->name('masters-kind-factory.template');
        Route::post('/masters-kind-factory/import', [FactoryController::class, 'import'])->name('masters-kind-factory.import');
        Route::post('/masters-kind-factory/store', [FactoryController::class, 'store'])->name('masters-kind-factory.store');
        Route::get('/masters-kind-factory/edit/{factory}', [FactoryController::class, 'edit'])->name('masters-kind-factory.edit');
        Route::put('/masters-kind-factory/update/{factory}', [FactoryController::class, 'update'])->name('masters-kind-factory.update');
        Route::put('/masters-kind-factory/status/{factory}', [FactoryController::class, 'statusUpdate'])->name('masters-kind-factory.status');
        Route::delete('/masters-kind-factory/{factory}', [FactoryController::class, 'destroy'])->name('masters-kind-factory.destroy');
        Route::get('/masters-kind-floor', [FloorController::class, 'index'])->name('masters-kind-floor.index');
        Route::get('/masters-kind-floor/getdata', [FloorController::class, 'getdata'])->name('masters-kind-floor.getdata');
        Route::get('/masters-kind-floor/template', [FloorController::class, 'template'])->name('masters-kind-floor.template');
        Route::post('/masters-kind-floor/import', [FloorController::class, 'import'])->name('masters-kind-floor.import');
        Route::post('/masters-kind-floor/store', [FloorController::class, 'store'])->name('masters-kind-floor.store');
        Route::get('/masters-kind-floor/edit/{id}', [FloorController::class, 'edit'])->name('masters-kind-floor.edit');
        Route::put('/masters-kind-floor/update/{id}', [FloorController::class, 'update'])->name('masters-kind-floor.update');
        Route::delete('/masters-kind-floor/distroy/{id}', [FloorController::class, 'distroy'])->name('masters-kind-floor.distroy');
        Route::get('/masters-kind-pm', [ProductionManagerController::class, 'index'])->name('masters-kind-pm.index');
        Route::get('/masters-kind-pm/getdata', [ProductionManagerController::class, 'getdata'])->name('masters-kind-pm.getdata');
        Route::get('/masters-kind-pm/template', [ProductionManagerController::class, 'template'])->name('masters-kind-pm.template');
        Route::post('/masters-kind-pm/import', [ProductionManagerController::class, 'import'])->name('masters-kind-pm.import');
        Route::post('/masters-kind-pm/store', [ProductionManagerController::class, 'store'])->name('masters-kind-pm.store');
        Route::get('/masters-kind-pm/edit/{id}', [ProductionManagerController::class, 'edit'])->name('masters-kind-pm.edit');
        Route::put('/masters-kind-pm/update/{id}', [ProductionManagerController::class, 'update'])->name('masters-kind-pm.update');
        Route::delete('/masters-kind-pm/distroy/{id}', [ProductionManagerController::class, 'distroy'])->name('masters-kind-pm.distroy');
        Route::get('/masters-kind-line', [LineController::class, 'index'])->name('masters-kind-line.index');
        Route::get('/masters-kind-line/getdata', [LineController::class, 'getdata'])->name('masters-kind-line.getdata');
        Route::get('/masters-kind-line/template', [LineController::class, 'template'])->name('masters-kind-line.template');
        Route::post('/masters-kind-line/import', [LineController::class, 'import'])->name('masters-kind-line.import');
        Route::post('/masters-kind-line/store', [LineController::class, 'store'])->name('masters-kind-line.store');
        Route::get('/masters-kind-line/edit/{id}', [LineController::class, 'edit'])->name('masters-kind-line.edit');
        Route::put('/masters-kind-line/update/{id}', [LineController::class, 'update'])->name('masters-kind-line.update');
        Route::put('/masters-kind-line/status/{id}', [LineController::class, 'statusUpdate'])->name('masters-kind-line.status');
        Route::delete('/masters-kind-line/distroy/{id}', [LineController::class, 'distroy'])->name('masters-kind-line.distroy');
        Route::get('/masters-kind-buyer', [BuyerController::class, 'index'])->name('masters-kind-buyer.index');
        Route::get('/masters-kind-buyer/getdata', [BuyerController::class, 'getdata'])->name('masters-kind-buyer.getdata');
        Route::get('/masters-kind-buyer/template', [BuyerController::class, 'template'])->name('masters-kind-buyer.template');
        Route::post('/masters-kind-buyer/import', [BuyerController::class, 'import'])->name('masters-kind-buyer.import');
        Route::post('/masters-kind-buyer/store', [BuyerController::class, 'store'])->name('masters-kind-buyer.store');
        Route::get('/masters-kind-buyer/edit/{id}', [BuyerController::class, 'edit'])->name('masters-kind-buyer.edit');
        Route::put('/masters-kind-buyer/update/{id}', [BuyerController::class, 'update'])->name('masters-kind-buyer.update');
        Route::put('/masters-kind-buyer/status/{id}', [BuyerController::class, 'statusUpdate'])->name('masters-kind-buyer.status');
        Route::delete('/masters-kind-buyer/distroy/{id}', [BuyerController::class, 'distroy'])->name('masters-kind-buyer.distroy');
        Route::get('/masters-kind-item', [ItemController::class, 'index'])->name('masters-kind-item.index');
        Route::get('/masters-kind-item/getdata', [ItemController::class, 'getdata'])->name('masters-kind-item.getdata');
        Route::get('/masters-kind-item/template', [ItemController::class, 'template'])->name('masters-kind-item.template');
        Route::post('/masters-kind-item/import', [ItemController::class, 'import'])->name('masters-kind-item.import');
        Route::post('/masters-kind-item/store', [ItemController::class, 'store'])->name('masters-kind-item.store');
        Route::get('/masters-kind-item/edit/{id}', [ItemController::class, 'edit'])->name('masters-kind-item.edit');
        Route::put('/masters-kind-item/update/{id}', [ItemController::class, 'update'])->name('masters-kind-item.update');
        Route::delete('/masters-kind-item/distroy/{id}', [ItemController::class, 'distroy'])->name('masters-kind-item.distroy');
        Route::get('/masters-kind-merchandiser', [MerchandiserController::class, 'index'])->name('masters-kind-merchandiser.index');
        Route::get('/masters-kind-merchandiser/getdata', [MerchandiserController::class, 'getdata'])->name('masters-kind-merchandiser.getdata');
        Route::get('/masters-kind-merchandiser/template', [MerchandiserController::class, 'template'])->name('masters-kind-merchandiser.template');
        Route::post('/masters-kind-merchandiser/import', [MerchandiserController::class, 'import'])->name('masters-kind-merchandiser.import');
        Route::post('/masters-kind-merchandiser/store', [MerchandiserController::class, 'store'])->name('masters-kind-merchandiser.store');
        Route::get('/masters-kind-merchandiser/edit/{id}', [MerchandiserController::class, 'edit'])->name('masters-kind-merchandiser.edit');
        Route::put('/masters-kind-merchandiser/update/{id}', [MerchandiserController::class, 'update'])->name('masters-kind-merchandiser.update');
        Route::put('/masters-kind-merchandiser/status/{id}', [MerchandiserController::class, 'statusUpdate'])->name('masters-kind-merchandiser.status');
        Route::delete('/masters-kind-merchandiser/distroy/{id}', [MerchandiserController::class, 'distroy'])->name('masters-kind-merchandiser.distroy');
        Route::get('/masters-kind-cost', [CpmRateController::class, 'index'])->name('masters-kind-cost.index');
        Route::get('/masters-kind-cost/getdata', [CpmRateController::class, 'getdata'])->name('masters-kind-cost.getdata');
        Route::get('/masters-kind-cost/template', [CpmRateController::class, 'template'])->name('masters-kind-cost.template');
        Route::post('/masters-kind-cost/import', [CpmRateController::class, 'import'])->name('masters-kind-cost.import');
        Route::post('/masters-kind-cost/store', [CpmRateController::class, 'store'])->name('masters-kind-cost.store');
        Route::get('/masters-kind-cost/edit/{id}', [CpmRateController::class, 'edit'])->name('masters-kind-cost.edit');
        Route::put('/masters-kind-cost/update/{id}', [CpmRateController::class, 'update'])->name('masters-kind-cost.update');
        Route::delete('/masters-kind-cost/distroy/{id}', [CpmRateController::class, 'distroy'])->name('masters-kind-cost.distroy');
        Route::get('/masters-kind-defaults', [ProductionDefaultController::class, 'index'])->name('masters-kind-defaults.index');
        Route::get('/masters-kind-defaults/getdata', [ProductionDefaultController::class, 'getdata'])->name('masters-kind-defaults.getdata');
        Route::get('/masters-kind-defaults/template', [ProductionDefaultController::class, 'template'])->name('masters-kind-defaults.template');
        Route::post('/masters-kind-defaults/import', [ProductionDefaultController::class, 'import'])->name('masters-kind-defaults.import');
        Route::post('/masters-kind-defaults/store', [ProductionDefaultController::class, 'store'])->name('masters-kind-defaults.store');
        Route::get('/masters-kind-defaults/edit/{id}', [ProductionDefaultController::class, 'edit'])->name('masters-kind-defaults.edit');
        Route::put('/masters-kind-defaults/update/{id}', [ProductionDefaultController::class, 'update'])->name('masters-kind-defaults.update');
        Route::delete('/masters-kind-defaults/distroy/{id}', [ProductionDefaultController::class, 'distroy'])->name('masters-kind-defaults.distroy');
        Route::get('/capacity-employees', [EmployeeController::class, 'index'])->name('capacity-employees.index');
        Route::get('/capacity-employees/getdata', [EmployeeController::class, 'getdata'])->name('capacity-employees.getdata');
        Route::get('/capacity-employees/template', [EmployeeController::class, 'template'])->name('capacity-employees.template');
        Route::post('/capacity-employees/import', [EmployeeController::class, 'import'])->name('capacity-employees.import');
        Route::post('/capacity-employees/store', [EmployeeController::class, 'store'])->name('capacity-employees.store');
        Route::get('/capacity-employees/edit/{id}', [EmployeeController::class, 'edit'])->name('capacity-employees.edit');
        Route::put('/capacity-employees/update/{id}', [EmployeeController::class, 'update'])->name('capacity-employees.update');
        Route::delete('/capacity-employees/distroy/{id}', [EmployeeController::class, 'distroy'])->name('capacity-employees.distroy');
        Route::get('/factory-main', [FactoryController::class, 'factoryMain'])->defaults('page', 'Master-Data-Setup/masters-kind-factory')->name('factory-main.index');
        Route::redirect('/floor-main', '/Master-Data-Setup/masters-kind-floor')->name('floor-main.index');
        Route::redirect('/line-main', '/Master-Data-Setup/masters-kind-line')->name('line-main.index');
        Route::redirect('/pm-main', '/Master-Data-Setup/masters-kind-pm')->name('pm-main.index');
    });

    // Material Procurement
    Route::prefix('Material-Procurement')->name('material-procurement.')->group(function () {
        Route::view('/merch-m-purchase-bill', 'pages.material-procurement.merch-m-purchase-bill')->name('merch-m-purchase-bill');
        Route::view('/merch-m-purchase-req', 'pages.material-procurement.merch-m-purchase-req')->name('merch-m-purchase-req');
        Route::view('/merch-m-work-order', 'pages.material-procurement.merch-m-work-order')->name('merch-m-work-order');
        Route::view('/merch-po-status', 'pages.material-procurement.merch-po-status')->name('merch-po-status');
        Route::view('/merch-ref-status', 'pages.material-procurement.merch-ref-status')->name('merch-ref-status');
        Route::view('/procurement-board', 'pages.material-procurement.procurement-board')->name('procurement-board');
        Route::view('/procurement-material', 'pages.material-procurement.procurement-material')->name('procurement-material');
        Route::view('/procurement-status', 'pages.material-procurement.procurement-status')->name('procurement-status');
        Route::view('/procurement-supplier', 'pages.material-procurement.procurement-supplier')->name('procurement-supplier');
    });

    // Merchandising Masters
    Route::prefix('Merchandising-Masters')->name('merchandising-masters.')->group(function () {
        Route::get('/masters-kind-accholder', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'index'])->name('masters-kind-accholder.index');
        Route::get('/masters-kind-accholder/getdata', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'getdata'])->name('masters-kind-accholder.getdata');
        Route::get('/masters-kind-accholder/template', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'template'])->name('masters-kind-accholder.template');
        Route::post('/masters-kind-accholder/import', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'import'])->name('masters-kind-accholder.import');
        Route::post('/masters-kind-accholder/store', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'store'])->name('masters-kind-accholder.store');
        Route::get('/masters-kind-accholder/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'edit'])->name('masters-kind-accholder.edit');
        Route::put('/masters-kind-accholder/update/{id}', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'update'])->name('masters-kind-accholder.update');
        Route::put('/masters-kind-accholder/status/{id}', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'statusUpdate'])->name('masters-kind-accholder.status');
        Route::delete('/masters-kind-accholder/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\AccHolderController::class, 'distroy'])->name('masters-kind-accholder.distroy');
        Route::get('/masters-kind-pbuyer', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'index'])->name('masters-kind-pbuyer.index');
        Route::get('/masters-kind-pbuyer/getdata', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'getdata'])->name('masters-kind-pbuyer.getdata');
        Route::get('/masters-kind-pbuyer/template', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'template'])->name('masters-kind-pbuyer.template');
        Route::post('/masters-kind-pbuyer/import', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'import'])->name('masters-kind-pbuyer.import');
        Route::post('/masters-kind-pbuyer/store', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'store'])->name('masters-kind-pbuyer.store');
        Route::get('/masters-kind-pbuyer/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'edit'])->name('masters-kind-pbuyer.edit');
        Route::put('/masters-kind-pbuyer/update/{id}', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'update'])->name('masters-kind-pbuyer.update');
        Route::put('/masters-kind-pbuyer/status/{id}', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'statusUpdate'])->name('masters-kind-pbuyer.status');
        Route::delete('/masters-kind-pbuyer/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\PbuyerController::class, 'distroy'])->name('masters-kind-pbuyer.distroy');
        Route::get('/masters-kind-buyerdept', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'index'])->name('masters-kind-buyerdept.index');
        Route::get('/masters-kind-buyerdept/getdata', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'getdata'])->name('masters-kind-buyerdept.getdata');
        Route::get('/masters-kind-buyerdept/template', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'template'])->name('masters-kind-buyerdept.template');
        Route::post('/masters-kind-buyerdept/import', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'import'])->name('masters-kind-buyerdept.import');
        Route::post('/masters-kind-buyerdept/store', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'store'])->name('masters-kind-buyerdept.store');
        Route::get('/masters-kind-buyerdept/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'edit'])->name('masters-kind-buyerdept.edit');
        Route::put('/masters-kind-buyerdept/update/{id}', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'update'])->name('masters-kind-buyerdept.update');
        Route::put('/masters-kind-buyerdept/status/{id}', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'statusUpdate'])->name('masters-kind-buyerdept.status');
        Route::delete('/masters-kind-buyerdept/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\BuyerDeptController::class, 'distroy'])->name('masters-kind-buyerdept.distroy');



        Route::get('/masters-kind-company', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'index'])->name('masters-kind-company.index');
        Route::get('/masters-kind-company/getdata', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'getdata'])->name('masters-kind-company.getdata');
        Route::get('/masters-kind-company/template', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'template'])->name('masters-kind-company.template');
        Route::post('/masters-kind-company/import', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'import'])->name('masters-kind-company.import');
        Route::post('/masters-kind-company/store', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'store'])->name('masters-kind-company.store');
        Route::get('/masters-kind-company/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'edit'])->name('masters-kind-company.edit');
        Route::put('/masters-kind-company/update/{id}', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'update'])->name('masters-kind-company.update');
        Route::put('/masters-kind-company/status/{id}', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'statusUpdate'])->name('masters-kind-company.status');
        Route::delete('/masters-kind-company/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\CompanyController::class, 'distroy'])->name('masters-kind-company.distroy');



        Route::get('/masters-kind-currency', [CurrencyController::class, 'index'])->name('masters-kind-currency.index');
        Route::get('/masters-kind-currency/getdata', [CurrencyController::class, 'getdata'])->name('masters-kind-currency.getdata');
        Route::get('/masters-kind-currency/template', [CurrencyController::class, 'template'])->name('masters-kind-currency.template');
        Route::post('/masters-kind-currency/import', [CurrencyController::class, 'import'])->name('masters-kind-currency.import');
        Route::post('/masters-kind-currency/store', [CurrencyController::class, 'store'])->name('masters-kind-currency.store');
        Route::get('/masters-kind-currency/edit/{currency}', [CurrencyController::class, 'edit'])->name('masters-kind-currency.edit');
        Route::put('/masters-kind-currency/update/{currency}', [CurrencyController::class, 'update'])->name('masters-kind-currency.update');
        Route::put('/masters-kind-currency/status/{currency}', [CurrencyController::class, 'statusUpdate'])->name('masters-kind-currency.status');
        Route::delete('/masters-kind-currency/{currency}', [CurrencyController::class, 'destroy'])->name('masters-kind-currency.destroy');
        Route::get('/masters-kind-gmtitem', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'index'])->name('masters-kind-gmtitem.index');
        Route::get('/masters-kind-gmtitem/getdata', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'getdata'])->name('masters-kind-gmtitem.getdata');
        Route::get('/masters-kind-gmtitem/template', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'template'])->name('masters-kind-gmtitem.template');
        Route::post('/masters-kind-gmtitem/import', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'import'])->name('masters-kind-gmtitem.import');
        Route::post('/masters-kind-gmtitem/store', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'store'])->name('masters-kind-gmtitem.store');
        Route::get('/masters-kind-gmtitem/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'edit'])->name('masters-kind-gmtitem.edit');
        Route::put('/masters-kind-gmtitem/update/{id}', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'update'])->name('masters-kind-gmtitem.update');
        Route::put('/masters-kind-gmtitem/status/{id}', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'statusUpdate'])->name('masters-kind-gmtitem.status');
        Route::delete('/masters-kind-gmtitem/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\GmtItemController::class, 'distroy'])->name('masters-kind-gmtitem.distroy');
        Route::get('/masters-kind-localagent', [LocalAgentController::class, 'index'])->name('masters-kind-localagent.index');
        Route::get('/masters-kind-localagent/getdata', [LocalAgentController::class, 'getdata'])->name('masters-kind-localagent.getdata');
        Route::get('/masters-kind-localagent/template', [LocalAgentController::class, 'template'])->name('masters-kind-localagent.template');
        Route::post('/masters-kind-localagent/import', [LocalAgentController::class, 'import'])->name('masters-kind-localagent.import');
        Route::post('/masters-kind-localagent/store', [LocalAgentController::class, 'store'])->name('masters-kind-localagent.store');
        Route::get('/masters-kind-localagent/edit/{localAgent}', [LocalAgentController::class, 'edit'])->name('masters-kind-localagent.edit');
        Route::put('/masters-kind-localagent/update/{localAgent}', [LocalAgentController::class, 'update'])->name('masters-kind-localagent.update');
        Route::put('/masters-kind-localagent/status/{localAgent}', [LocalAgentController::class, 'statusUpdate'])->name('masters-kind-localagent.status');
        Route::delete('/masters-kind-localagent/{localAgent}', [LocalAgentController::class, 'destroy'])->name('masters-kind-localagent.destroy');
        Route::get('/masters-kind-orderprocess', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'index'])->name('masters-kind-orderprocess.index');
        Route::get('/masters-kind-orderprocess/getdata', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'getdata'])->name('masters-kind-orderprocess.getdata');
        Route::get('/masters-kind-orderprocess/template', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'template'])->name('masters-kind-orderprocess.template');
        Route::post('/masters-kind-orderprocess/import', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'import'])->name('masters-kind-orderprocess.import');
        Route::post('/masters-kind-orderprocess/store', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'store'])->name('masters-kind-orderprocess.store');
        Route::get('/masters-kind-orderprocess/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'edit'])->name('masters-kind-orderprocess.edit');
        Route::put('/masters-kind-orderprocess/update/{id}', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'update'])->name('masters-kind-orderprocess.update');
        Route::put('/masters-kind-orderprocess/status/{id}', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'statusUpdate'])->name('masters-kind-orderprocess.status');
        Route::delete('/masters-kind-orderprocess/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\OrderProcessController::class, 'distroy'])->name('masters-kind-orderprocess.distroy');
        Route::get('/masters-kind-ordertype', [OrderTypeController::class, 'index'])->name('masters-kind-ordertype.index');
        Route::get('/masters-kind-ordertype/getdata', [OrderTypeController::class, 'getdata'])->name('masters-kind-ordertype.getdata');
        Route::get('/masters-kind-ordertype/template', [OrderTypeController::class, 'template'])->name('masters-kind-ordertype.template');
        Route::post('/masters-kind-ordertype/import', [OrderTypeController::class, 'import'])->name('masters-kind-ordertype.import');
        Route::post('/masters-kind-ordertype/store', [OrderTypeController::class, 'store'])->name('masters-kind-ordertype.store');
        Route::get('/masters-kind-ordertype/edit/{orderType}', [OrderTypeController::class, 'edit'])->name('masters-kind-ordertype.edit');
        Route::put('/masters-kind-ordertype/update/{orderType}', [OrderTypeController::class, 'update'])->name('masters-kind-ordertype.update');
        Route::put('/masters-kind-ordertype/status/{orderType}', [OrderTypeController::class, 'statusUpdate'])->name('masters-kind-ordertype.status');
        Route::delete('/masters-kind-ordertype/{orderType}', [OrderTypeController::class, 'destroy'])->name('masters-kind-ordertype.destroy');
        Route::get('/masters-kind-pack', [PackTypeController::class, 'index'])->name('masters-kind-pack.index');
        Route::get('/masters-kind-pack/getdata', [PackTypeController::class, 'getdata'])->name('masters-kind-pack.getdata');
        Route::get('/masters-kind-pack/template', [PackTypeController::class, 'template'])->name('masters-kind-pack.template');
        Route::post('/masters-kind-pack/import', [PackTypeController::class, 'import'])->name('masters-kind-pack.import');
        Route::post('/masters-kind-pack/store', [PackTypeController::class, 'store'])->name('masters-kind-pack.store');
        Route::get('/masters-kind-pack/edit/{packType}', [PackTypeController::class, 'edit'])->name('masters-kind-pack.edit');
        Route::put('/masters-kind-pack/update/{packType}', [PackTypeController::class, 'update'])->name('masters-kind-pack.update');
        Route::put('/masters-kind-pack/status/{packType}', [PackTypeController::class, 'statusUpdate'])->name('masters-kind-pack.status');
        Route::delete('/masters-kind-pack/{packType}', [PackTypeController::class, 'destroy'])->name('masters-kind-pack.destroy');
        Route::get('/masters-kind-payterm', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'index'])->name('masters-kind-payterm.index');
        Route::get('/masters-kind-payterm/getdata', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'getdata'])->name('masters-kind-payterm.getdata');
        Route::get('/masters-kind-payterm/template', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'template'])->name('masters-kind-payterm.template');
        Route::post('/masters-kind-payterm/import', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'import'])->name('masters-kind-payterm.import');
        Route::post('/masters-kind-payterm/store', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'store'])->name('masters-kind-payterm.store');
        Route::get('/masters-kind-payterm/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'edit'])->name('masters-kind-payterm.edit');
        Route::put('/masters-kind-payterm/update/{id}', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'update'])->name('masters-kind-payterm.update');
        Route::put('/masters-kind-payterm/status/{id}', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'statusUpdate'])->name('masters-kind-payterm.status');
        Route::delete('/masters-kind-payterm/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\PayTermController::class, 'distroy'])->name('masters-kind-payterm.distroy');
        Route::get('/masters-kind-season', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'index'])->name('masters-kind-season.index');
        Route::get('/masters-kind-season/getdata', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'getdata'])->name('masters-kind-season.getdata');
        Route::get('/masters-kind-season/template', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'template'])->name('masters-kind-season.template');
        Route::post('/masters-kind-season/import', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'import'])->name('masters-kind-season.import');
        Route::post('/masters-kind-season/store', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'store'])->name('masters-kind-season.store');
        Route::get('/masters-kind-season/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'edit'])->name('masters-kind-season.edit');
        Route::put('/masters-kind-season/update/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'update'])->name('masters-kind-season.update');
        Route::put('/masters-kind-season/status/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'statusUpdate'])->name('masters-kind-season.status');
        Route::delete('/masters-kind-season/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonController::class, 'distroy'])->name('masters-kind-season.distroy');
        Route::get('/masters-kind-seasonyear', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'index'])->name('masters-kind-seasonyear.index');
        Route::get('/masters-kind-seasonyear/getdata', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'getdata'])->name('masters-kind-seasonyear.getdata');
        Route::get('/masters-kind-seasonyear/template', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'template'])->name('masters-kind-seasonyear.template');
        Route::post('/masters-kind-seasonyear/import', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'import'])->name('masters-kind-seasonyear.import');
        Route::post('/masters-kind-seasonyear/store', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'store'])->name('masters-kind-seasonyear.store');
        Route::get('/masters-kind-seasonyear/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'edit'])->name('masters-kind-seasonyear.edit');
        Route::put('/masters-kind-seasonyear/update/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'update'])->name('masters-kind-seasonyear.update');
        Route::put('/masters-kind-seasonyear/status/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'statusUpdate'])->name('masters-kind-seasonyear.status');
        Route::delete('/masters-kind-seasonyear/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\SeasonYearController::class, 'distroy'])->name('masters-kind-seasonyear.distroy');
        Route::get('/masters-kind-uom', [UomController::class, 'index'])->name('masters-kind-uom.index');
        Route::get('/masters-kind-uom/getdata', [UomController::class, 'getdata'])->name('masters-kind-uom.getdata');
        Route::get('/masters-kind-uom/template', [UomController::class, 'template'])->name('masters-kind-uom.template');
        Route::post('/masters-kind-uom/import', [UomController::class, 'import'])->name('masters-kind-uom.import');
        Route::post('/masters-kind-uom/store', [UomController::class, 'store'])->name('masters-kind-uom.store');
        Route::get('/masters-kind-uom/edit/{uom}', [UomController::class, 'edit'])->name('masters-kind-uom.edit');
        Route::put('/masters-kind-uom/update/{uom}', [UomController::class, 'update'])->name('masters-kind-uom.update');
        Route::put('/masters-kind-uom/status/{uom}', [UomController::class, 'statusUpdate'])->name('masters-kind-uom.status');
        Route::delete('/masters-kind-uom/{uom}', [UomController::class, 'destroy'])->name('masters-kind-uom.destroy');
        Route::get('/masters-kind-washprocess', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'index'])->name('masters-kind-washprocess.index');
        Route::get('/masters-kind-washprocess/getdata', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'getdata'])->name('masters-kind-washprocess.getdata');
        Route::get('/masters-kind-washprocess/template', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'template'])->name('masters-kind-washprocess.template');
        Route::post('/masters-kind-washprocess/import', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'import'])->name('masters-kind-washprocess.import');
        Route::post('/masters-kind-washprocess/store', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'store'])->name('masters-kind-washprocess.store');
        Route::get('/masters-kind-washprocess/edit/{id}', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'edit'])->name('masters-kind-washprocess.edit');
        Route::put('/masters-kind-washprocess/update/{id}', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'update'])->name('masters-kind-washprocess.update');
        Route::put('/masters-kind-washprocess/status/{id}', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'statusUpdate'])->name('masters-kind-washprocess.status');
        Route::delete('/masters-kind-washprocess/distroy/{id}', [\App\Http\Controllers\MerchandisingMasters\WashProcessController::class, 'distroy'])->name('masters-kind-washprocess.distroy');
    });

    // Merchandising
    Route::prefix('Merchandising')->name('merchandising.')->group(function () {
        Route::view('/buyer-main', 'pages.merchandising.buyer-main')->name('buyer-main');
        Route::view('/mbudget-acc-list', 'pages.merchandising.mbudget-acc-list')->name('mbudget-acc-list');
        Route::view('/mbudget-budget-list', 'pages.merchandising.mbudget-budget-list')->name('mbudget-budget-list');
        Route::view('/mbudget-est-list', 'pages.merchandising.mbudget-est-list')->name('mbudget-est-list');
        Route::view('/mbudget-orders', 'pages.merchandising.mbudget-orders')->name('mbudget-orders');
        Route::view('/mbudget-ph-register', 'pages.merchandising.mbudget-ph-register')->name('mbudget-ph-register');
        Route::view('/mbudget-pi-list', 'pages.merchandising.mbudget-pi-list')->name('mbudget-pi-list');
        Route::view('/mbudget-tna-list', 'pages.merchandising.mbudget-tna-list')->name('mbudget-tna-list');
        Route::view('/merch-booking-item-A', 'pages.merchandising.merch-booking-item-A')->name('merch-booking-item-A');
        Route::view('/merch-booking-item-F', 'pages.merchandising.merch-booking-item-F')->name('merch-booking-item-F');
        Route::view('/merch-budget-amendment', 'pages.merchandising.merch-budget-amendment')->name('merch-budget-amendment');
        Route::view('/merch-budget-approval-approval', 'pages.merchandising.merch-budget-approval-approval')->name('merch-budget-approval-approval');
        Route::view('/merch-budget-approval-final', 'pages.merchandising.merch-budget-approval-final')->name('merch-budget-approval-final');
        Route::view('/merch-budget-recon', 'pages.merchandising.merch-budget-recon')->name('merch-budget-recon');
        Route::view('/merch-estimation-approve-acc', 'pages.merchandising.merch-estimation-approve-acc')->name('merch-estimation-approve-acc');
        Route::view('/merch-estimation-approve-fabric', 'pages.merchandising.merch-estimation-approve-fabric')->name('merch-estimation-approve-fabric');
        Route::view('/merch-m-bill-accounts', 'pages.merchandising.merch-m-bill-accounts')->name('merch-m-bill-accounts');
        Route::view('/merch-m-booking-country', 'pages.merchandising.merch-m-booking-country')->name('merch-m-booking-country');
        Route::view('/merch-m-booking-schedule', 'pages.merchandising.merch-m-booking-schedule')->name('merch-m-booking-schedule');
        Route::view('/merch-m-booking', 'pages.merchandising.merch-m-booking')->name('merch-m-booking');
        Route::view('/merch-m-internal-pi', 'pages.merchandising.merch-m-internal-pi')->name('merch-m-internal-pi');
        Route::view('/merch-m-local-doc', 'pages.merchandising.merch-m-local-doc')->name('merch-m-local-doc');
        Route::view('/merch-m-po-color', 'pages.merchandising.merch-m-po-color')->name('merch-m-po-color');
        Route::view('/merch-m-quotation-items', 'pages.merchandising.merch-m-quotation-items')->name('merch-m-quotation-items');
        Route::view('/merch-m-service-bill', 'pages.merchandising.merch-m-service-bill')->name('merch-m-service-bill');
        Route::view('/merch-m-target', 'pages.merchandising.merch-m-target')->name('merch-m-target');
        Route::view('/merch-page', 'pages.merchandising.merch-page')->name('merch-page');
        Route::view('/merch-pi-approval', 'pages.merchandising.merch-pi-approval')->name('merch-pi-approval');
        Route::view('/merch-pi-desk', 'pages.merchandising.merch-pi-desk')->name('merch-pi-desk');
        Route::view('/merch-plan-status', 'pages.merchandising.merch-plan-status')->name('merch-plan-status');
        Route::view('/merch-quotation-new', 'pages.merchandising.merch-quotation-new')->name('merch-quotation-new');
        Route::view('/merch-quotation', 'pages.merchandising.merch-quotation')->name('merch-quotation');
        Route::view('/merch-tna-details', 'pages.merchandising.merch-tna-details')->name('merch-tna-details');
        Route::view('/projection-page', 'pages.merchandising.projection-page')->name('projection-page');
        Route::view('/settings-approval-ladders', 'pages.merchandising.settings-approval-ladders')->name('settings-approval-ladders');
    });

    // Planning
    Route::prefix('Planning')->name('planning.')->group(function () {
        Route::view('/planning-capacity-orders', 'pages.planning.planning-capacity-orders')->name('planning-capacity-orders');
        Route::view('/planning-capacity-report', 'pages.planning.planning-capacity-report')->name('planning-capacity-report');
        Route::view('/planning-capacity-setup', 'pages.planning.planning-capacity-setup')->name('planning-capacity-setup');
        Route::view('/planning-capacity-sheets', 'pages.planning.planning-capacity-sheets')->name('planning-capacity-sheets');
        Route::view('/planning-order-status', 'pages.planning.planning-order-status')->name('planning-order-status');
    });

    // Quality
    Route::prefix('Quality')->name('quality.')->group(function () {
        Route::view('/quality-analysis', 'pages.quality.quality-analysis')->name('quality-analysis');
        Route::view('/quality-aql', 'pages.quality.quality-aql')->name('quality-aql');
        Route::view('/quality-defects', 'pages.quality.quality-defects')->name('quality-defects');
        Route::view('/quality-page', 'pages.quality.quality-page')->name('quality-page');
        Route::view('/quality-register', 'pages.quality.quality-register')->name('quality-register');
        Route::view('/quality', 'pages.quality.quality')->name('quality');
    });

    // Registers
    Route::prefix('Registers')->name('registers.')->group(function () {
        Route::view('/production-wip', 'pages.registers.production-wip')->name('production-wip');
        Route::view('/registers-register-cutting', 'pages.registers.registers-register-cutting')->name('registers-register-cutting');
        Route::view('/registers-register-finishing', 'pages.registers.registers-register-finishing')->name('registers-register-finishing');
        Route::view('/registers-register-input', 'pages.registers.registers-register-input')->name('registers-register-input');
        Route::view('/registers-register-sewing', 'pages.registers.registers-register-sewing')->name('registers-register-sewing');
    });

    // Reports
    Route::prefix('Reports')->name('reports.')->group(function () {
        Route::view('/buyermonth-page', 'pages.reports.buyermonth-page')->name('buyermonth-page');
        Route::view('/capacity-web-list', 'pages.reports.capacity-web-list')->name('capacity-web-list');
        Route::view('/dailyplan-target-report', 'pages.reports.dailyplan-target-report')->name('dailyplan-target-report');
        Route::view('/datafix-page', 'pages.reports.datafix-page')->name('datafix-page');
        Route::view('/mechanic-report', 'pages.reports.mechanic-report')->name('mechanic-report');
        Route::view('/opassess-web-list', 'pages.reports.opassess-web-list')->name('opassess-web-list');
        Route::view('/orderdocs-quality-page', 'pages.reports.orderdocs-quality-page')->name('orderdocs-quality-page');
        Route::view('/preports-cutting', 'pages.reports.preports-cutting')->name('preports-cutting');
        Route::view('/preports-finishing-report', 'pages.reports.preports-finishing-report')->name('preports-finishing-report');
        Route::view('/preports-input-report', 'pages.reports.preports-input-report')->name('preports-input-report');
        Route::view('/preports-sewing-report', 'pages.reports.preports-sewing-report')->name('preports-sewing-report');
        Route::view('/preports-style-pl-report', 'pages.reports.preports-style-pl-report')->name('preports-style-pl-report');
        Route::view('/preports-style-report', 'pages.reports.preports-style-report')->name('preports-style-report');
        Route::view('/pstudy-web-list', 'pages.reports.pstudy-web-list')->name('pstudy-web-list');
        Route::view('/reports-floor-report', 'pages.reports.reports-floor-report')->name('reports-floor-report');
        Route::view('/reports-hourly', 'pages.reports.reports-hourly')->name('reports-hourly');
        Route::view('/reports-monthly', 'pages.reports.reports-monthly')->name('reports-monthly');
        Route::view('/reports-profit-loss', 'pages.reports.reports-profit-loss')->name('reports-profit-loss');
        Route::view('/reports-style-line', 'pages.reports.reports-style-line')->name('reports-style-line');
        Route::view('/reports-style-summary', 'pages.reports.reports-style-summary')->name('reports-style-summary');
        Route::view('/reports-yearly', 'pages.reports.reports-yearly')->name('reports-yearly');
        Route::view('/shipment-web', 'pages.reports.shipment-web')->name('shipment-web');
    });

    // Sample Setup
    Route::prefix('Sample-Setup')->name('sample-setup.')->group(function () {
        Route::view('/merch-m-buyers', 'pages.sample-setup.merch-m-buyers')->name('merch-m-buyers');
        Route::view('/merch-m-mini-marker', 'pages.sample-setup.merch-m-mini-marker')->name('merch-m-mini-marker');
        Route::view('/merch-m-sample-buyer', 'pages.sample-setup.merch-m-sample-buyer')->name('merch-m-sample-buyer');
        Route::view('/merch-m-sample-daily', 'pages.sample-setup.merch-m-sample-daily')->name('merch-m-sample-daily');
        Route::view('/merch-m-sample-history', 'pages.sample-setup.merch-m-sample-history')->name('merch-m-sample-history');
        Route::view('/merch-m-sample-monthly', 'pages.sample-setup.merch-m-sample-monthly')->name('merch-m-sample-monthly');
        Route::view('/merch-m-sample-production', 'pages.sample-setup.merch-m-sample-production')->name('merch-m-sample-production');
        Route::view('/merch-m-sample-qc', 'pages.sample-setup.merch-m-sample-qc')->name('merch-m-sample-qc');
        Route::view('/merch-m-sample-receive-new', 'pages.sample-setup.merch-m-sample-receive-new')->name('merch-m-sample-receive-new');
        Route::view('/merch-m-sample-status', 'pages.sample-setup.merch-m-sample-status')->name('merch-m-sample-status');
        Route::view('/merch-m-sample', 'pages.sample-setup.merch-m-sample')->name('merch-m-sample');
    });

    // Store
    Route::prefix('Store')->name('store.')->group(function () {
        Route::view('/fabroll-inventory', 'pages.store.fabroll-inventory')->name('fabroll-inventory');
        Route::view('/fabroll-receive', 'pages.store.fabroll-receive')->name('fabroll-receive');
        Route::view('/merch-m-delivery-challan', 'pages.store.merch-m-delivery-challan')->name('merch-m-delivery-challan');
        Route::view('/merch-m-fabric-qc', 'pages.store.merch-m-fabric-qc')->name('merch-m-fabric-qc');
        Route::view('/merch-m-fg-receive', 'pages.store.merch-m-fg-receive')->name('merch-m-fg-receive');
        Route::view('/merch-m-floor-return', 'pages.store.merch-m-floor-return')->name('merch-m-floor-return');
        Route::view('/merch-m-inter-company', 'pages.store.merch-m-inter-company')->name('merch-m-inter-company');
        Route::view('/merch-m-item-conversion', 'pages.store.merch-m-item-conversion')->name('merch-m-item-conversion');
        Route::view('/merch-m-item-location', 'pages.store.merch-m-item-location')->name('merch-m-item-location');
        Route::view('/merch-m-loan-opening', 'pages.store.merch-m-loan-opening')->name('merch-m-loan-opening');
        Route::view('/merch-m-loan-return', 'pages.store.merch-m-loan-return')->name('merch-m-loan-return');
        Route::view('/merch-m-material-loan', 'pages.store.merch-m-material-loan')->name('merch-m-material-loan');
        Route::view('/merch-m-opening-balance', 'pages.store.merch-m-opening-balance')->name('merch-m-opening-balance');
        Route::view('/merch-m-purchase-return', 'pages.store.merch-m-purchase-return')->name('merch-m-purchase-return');
        Route::view('/merch-m-qc-pending', 'pages.store.merch-m-qc-pending')->name('merch-m-qc-pending');
        Route::view('/merch-m-rate-change', 'pages.store.merch-m-rate-change')->name('merch-m-rate-change');
        Route::view('/merch-m-rate-correction', 'pages.store.merch-m-rate-correction')->name('merch-m-rate-correction');
        Route::view('/merch-m-req-pending', 'pages.store.merch-m-req-pending')->name('merch-m-req-pending');
        Route::view('/merch-m-stock-adjust', 'pages.store.merch-m-stock-adjust')->name('merch-m-stock-adjust');
        Route::view('/merch-m-stock-negative', 'pages.store.merch-m-stock-negative')->name('merch-m-stock-negative');
        Route::view('/merch-m-store-location', 'pages.store.merch-m-store-location')->name('merch-m-store-location');
        Route::view('/merch-m-store-transfer', 'pages.store.merch-m-store-transfer')->name('merch-m-store-transfer');
        Route::view('/merch-m-zero-rate', 'pages.store.merch-m-zero-rate')->name('merch-m-zero-rate');
        Route::view('/store-control', 'pages.store.store-control')->name('store-control');
        Route::view('/store-desk', 'pages.store.store-desk')->name('store-desk');
        Route::view('/store-issue-list', 'pages.store.store-issue-list')->name('store-issue-list');
        Route::view('/store-items-master', 'pages.store.store-items-master')->name('store-items-master');
        Route::view('/store-movement-report', 'pages.store.store-movement-report')->name('store-movement-report');
        Route::view('/store-receive-list', 'pages.store.store-receive-list')->name('store-receive-list');
        Route::view('/store-req-by-kind-accessories', 'pages.store.store-req-by-kind-accessories')->name('store-req-by-kind-accessories');
        Route::view('/store-req-by-kind-approval', 'pages.store.store-req-by-kind-approval')->name('store-req-by-kind-approval');
        Route::view('/store-req-by-kind-fabric', 'pages.store.store-req-by-kind-fabric')->name('store-req-by-kind-fabric');
        Route::view('/store-req-list', 'pages.store.store-req-list')->name('store-req-list');
        Route::view('/store-req-qc', 'pages.store.store-req-qc')->name('store-req-qc');
        Route::view('/store-shipment-challan', 'pages.store.store-shipment-challan')->name('store-shipment-challan');
        Route::view('/store-shipment-register', 'pages.store.store-shipment-register')->name('store-shipment-register');
        Route::view('/store-stock', 'pages.store.store-stock')->name('store-stock');
        Route::view('/store-stores', 'pages.store.store-stores')->name('store-stores');
    });

    Route::prefix('System-Settings')->name('system-settings.')->group(function () {
        Route::get('/item-category', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'index'])->name('item-category.index');
        Route::get('/item-category/getdata', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'getdata'])->name('item-category.getdata');
        Route::get('/item-category/template', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'template'])->name('item-category.template');
        Route::post('/item-category/import', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'import'])->name('item-category.import');
        Route::post('/item-category/store', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'store'])->name('item-category.store');
        Route::get('/item-category/edit/{id}', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'edit'])->name('item-category.edit');
        Route::put('/item-category/update/{id}', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'update'])->name('item-category.update');
        Route::delete('/item-category/distroy/{id}', [\App\Http\Controllers\SystemSettings\ItemCategoryController::class, 'distroy'])->name('item-category.distroy');
        Route::get('/garment-type', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'index'])->name('garment-type.index');
        Route::get('/garment-type/getdata', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'getdata'])->name('garment-type.getdata');
        Route::get('/garment-type/template', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'template'])->name('garment-type.template');
        Route::post('/garment-type/import', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'import'])->name('garment-type.import');
        Route::post('/garment-type/store', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'store'])->name('garment-type.store');
        Route::get('/garment-type/edit/{id}', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'edit'])->name('garment-type.edit');
        Route::put('/garment-type/update/{id}', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'update'])->name('garment-type.update');
        Route::delete('/garment-type/distroy/{id}', [\App\Http\Controllers\SystemSettings\GarmentTypeController::class, 'distroy'])->name('garment-type.distroy');
        Route::get('/fabric-type', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'index'])->name('fabric-type.index');
        Route::get('/fabric-type/getdata', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'getdata'])->name('fabric-type.getdata');
        Route::get('/fabric-type/template', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'template'])->name('fabric-type.template');
        Route::post('/fabric-type/import', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'import'])->name('fabric-type.import');
        Route::post('/fabric-type/store', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'store'])->name('fabric-type.store');
        Route::get('/fabric-type/edit/{id}', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'edit'])->name('fabric-type.edit');
        Route::put('/fabric-type/update/{id}', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'update'])->name('fabric-type.update');
        Route::delete('/fabric-type/distroy/{id}', [\App\Http\Controllers\SystemSettings\FabricTypeController::class, 'distroy'])->name('fabric-type.distroy');
        Route::get('/order-type', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'index'])->name('order-type.index');
        Route::get('/order-type/getdata', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'getdata'])->name('order-type.getdata');
        Route::get('/order-type/template', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'template'])->name('order-type.template');
        Route::post('/order-type/import', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'import'])->name('order-type.import');
        Route::post('/order-type/store', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'store'])->name('order-type.store');
        Route::get('/order-type/edit/{id}', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'edit'])->name('order-type.edit');
        Route::put('/order-type/update/{id}', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'update'])->name('order-type.update');
        Route::delete('/order-type/distroy/{id}', [\App\Http\Controllers\SystemSettings\OrderTypeController::class, 'distroy'])->name('order-type.distroy');
        Route::get('/incoterm-type', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'index'])->name('incoterm-type.index');
        Route::get('/incoterm-type/getdata', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'getdata'])->name('incoterm-type.getdata');
        Route::get('/incoterm-type/template', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'template'])->name('incoterm-type.template');
        Route::post('/incoterm-type/import', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'import'])->name('incoterm-type.import');
        Route::post('/incoterm-type/store', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'store'])->name('incoterm-type.store');
        Route::get('/incoterm-type/edit/{id}', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'edit'])->name('incoterm-type.edit');
        Route::put('/incoterm-type/update/{id}', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'update'])->name('incoterm-type.update');
        Route::delete('/incoterm-type/distroy/{id}', [\App\Http\Controllers\SystemSettings\IncotermTypeController::class, 'distroy'])->name('incoterm-type.distroy');
        Route::get('/unit', [\App\Http\Controllers\SystemSettings\UnitController::class, 'index'])->name('unit.index');
        Route::get('/unit/getdata', [\App\Http\Controllers\SystemSettings\UnitController::class, 'getdata'])->name('unit.getdata');
        Route::get('/unit/template', [\App\Http\Controllers\SystemSettings\UnitController::class, 'template'])->name('unit.template');
        Route::post('/unit/import', [\App\Http\Controllers\SystemSettings\UnitController::class, 'import'])->name('unit.import');
        Route::post('/unit/store', [\App\Http\Controllers\SystemSettings\UnitController::class, 'store'])->name('unit.store');
        Route::get('/unit/edit/{id}', [\App\Http\Controllers\SystemSettings\UnitController::class, 'edit'])->name('unit.edit');
        Route::put('/unit/update/{id}', [\App\Http\Controllers\SystemSettings\UnitController::class, 'update'])->name('unit.update');
        Route::delete('/unit/distroy/{id}', [\App\Http\Controllers\SystemSettings\UnitController::class, 'distroy'])->name('unit.distroy');
        Route::get('/order-process', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'index'])->name('order-process.index');
        Route::get('/order-process/getdata', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'getdata'])->name('order-process.getdata');
        Route::get('/order-process/template', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'template'])->name('order-process.template');
        Route::post('/order-process/import', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'import'])->name('order-process.import');
        Route::post('/order-process/store', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'store'])->name('order-process.store');
        Route::get('/order-process/edit/{id}', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'edit'])->name('order-process.edit');
        Route::put('/order-process/update/{id}', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'update'])->name('order-process.update');
        Route::delete('/order-process/distroy/{id}', [\App\Http\Controllers\SystemSettings\OrderProcessController::class, 'distroy'])->name('order-process.distroy');
        Route::get('/color', [\App\Http\Controllers\SystemSettings\ColorController::class, 'index'])->name('color.index');
        Route::get('/color/getdata', [\App\Http\Controllers\SystemSettings\ColorController::class, 'getdata'])->name('color.getdata');
        Route::get('/color/template', [\App\Http\Controllers\SystemSettings\ColorController::class, 'template'])->name('color.template');
        Route::post('/color/import', [\App\Http\Controllers\SystemSettings\ColorController::class, 'import'])->name('color.import');
        Route::post('/color/store', [\App\Http\Controllers\SystemSettings\ColorController::class, 'store'])->name('color.store');
        Route::get('/color/edit/{id}', [\App\Http\Controllers\SystemSettings\ColorController::class, 'edit'])->name('color.edit');
        Route::put('/color/update/{id}', [\App\Http\Controllers\SystemSettings\ColorController::class, 'update'])->name('color.update');
        Route::delete('/color/distroy/{id}', [\App\Http\Controllers\SystemSettings\ColorController::class, 'distroy'])->name('color.distroy');
        Route::get('/size', [\App\Http\Controllers\SystemSettings\SizeController::class, 'index'])->name('size.index');
        Route::get('/size/getdata', [\App\Http\Controllers\SystemSettings\SizeController::class, 'getdata'])->name('size.getdata');
        Route::get('/size/template', [\App\Http\Controllers\SystemSettings\SizeController::class, 'template'])->name('size.template');
        Route::post('/size/import', [\App\Http\Controllers\SystemSettings\SizeController::class, 'import'])->name('size.import');
        Route::post('/size/store', [\App\Http\Controllers\SystemSettings\SizeController::class, 'store'])->name('size.store');
        Route::get('/size/edit/{id}', [\App\Http\Controllers\SystemSettings\SizeController::class, 'edit'])->name('size.edit');
        Route::put('/size/update/{id}', [\App\Http\Controllers\SystemSettings\SizeController::class, 'update'])->name('size.update');
        Route::delete('/size/distroy/{id}', [\App\Http\Controllers\SystemSettings\SizeController::class, 'distroy'])->name('size.distroy');
    });
});