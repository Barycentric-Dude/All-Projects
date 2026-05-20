<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/constants.php';
require_once BASE_PATH . 'config/app.php';
require_once BASE_PATH . 'core/Database.php';
require_once BASE_PATH . 'core/Session.php';
require_once BASE_PATH . 'core/Auth.php';
require_once BASE_PATH . 'core/Controller.php';
require_once BASE_PATH . 'core/Model.php';
require_once BASE_PATH . 'core/Router.php';
require_once BASE_PATH . 'helpers/functions.php';

Session::init();
date_default_timezone_set('Asia/Kolkata');

spl_autoload_register(function ($class) {
    $moduleDirs = glob(BASE_PATH . 'modules/*', GLOB_ONLYDIR);
    foreach ($moduleDirs as $dir) {
        $controllerFile = $dir . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . $class . '.php';
        $modelFile = $dir . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . $class . '.php';
        if (file_exists($controllerFile)) { require_once $controllerFile; return; }
        if (file_exists($modelFile)) { require_once $modelFile; return; }
    }
});

$app = require BASE_PATH . 'config/app.php';

// Define routes
Router::get('/', 'AuthController@login');
Router::get('/auth/login', 'AuthController@login');
Router::post('/auth/login', 'AuthController@login');
Router::get('/auth/logout', 'AuthController@logout');

Router::get('/dashboard', 'DashboardController@index');

// Society
Router::get('/societies', 'SocietyController@index');
Router::get('/societies/create', 'SocietyController@create');
Router::post('/societies/store', 'SocietyController@store');
Router::get('/societies/edit/{id}', 'SocietyController@edit');
Router::post('/societies/update/{id}', 'SocietyController@update');
Router::get('/societies/delete/{id}', 'SocietyController@delete');
Router::get('/societies/view/{id}', 'SocietyController@view');

// Flats
Router::get('/flats', 'FlatController@index');
Router::get('/flats/create', 'FlatController@create');
Router::post('/flats/store', 'FlatController@store');
Router::get('/flats/edit/{id}', 'FlatController@edit');
Router::post('/flats/update/{id}', 'FlatController@update');
Router::get('/flats/delete/{id}', 'FlatController@delete');
Router::get('/flats/view/{id}', 'FlatController@view');

// Owners
Router::get('/owners', 'OwnerController@index');
Router::get('/owners/create', 'OwnerController@create');
Router::post('/owners/store', 'OwnerController@store');
Router::get('/owners/edit/{id}', 'OwnerController@edit');
Router::post('/owners/update/{id}', 'OwnerController@update');
Router::get('/owners/delete/{id}', 'OwnerController@delete');
Router::get('/owners/view/{id}', 'OwnerController@view');

// Tenants
Router::get('/tenants', 'TenantController@index');
Router::get('/tenants/create', 'TenantController@create');
Router::post('/tenants/store', 'TenantController@store');
Router::get('/tenants/edit/{id}', 'TenantController@edit');
Router::post('/tenants/update/{id}', 'TenantController@update');
Router::get('/tenants/delete/{id}', 'TenantController@delete');
Router::get('/tenants/approve/{id}', 'TenantController@approve');

// Maintenance
Router::get('/maintenance/heads', 'MaintenanceController@heads');
Router::post('/maintenance/heads/store', 'MaintenanceController@storeHead');
Router::get('/maintenance/heads/edit/{id}', 'MaintenanceController@editHead');
Router::post('/maintenance/heads/update/{id}', 'MaintenanceController@updateHead');
Router::get('/maintenance/heads/delete/{id}', 'MaintenanceController@deleteHead');

Router::get('/maintenance/bills', 'MaintenanceController@bills');
Router::get('/maintenance/bills/generate', 'MaintenanceController@generateBills');
Router::post('/maintenance/bills/generate', 'MaintenanceController@generateBills');
Router::get('/maintenance/bills/view/{id}', 'MaintenanceController@viewBill');
Router::get('/maintenance/bills/delete/{id}', 'MaintenanceController@deleteBill');
Router::get('/maintenance/bills/pdf/{id}', 'MaintenanceController@pdfBill');

Router::get('/maintenance/receipts', 'MaintenanceController@receipts');
Router::get('/maintenance/receipts/create/{bill_id}', 'MaintenanceController@createReceipt');
Router::post('/maintenance/receipts/store', 'MaintenanceController@storeReceipt');
Router::get('/maintenance/receipts/delete/{id}', 'MaintenanceController@deleteReceipt');

// Accounting
Router::get('/accounts', 'AccountingController@index');
Router::get('/accounts/create', 'AccountingController@create');
Router::post('/accounts/store', 'AccountingController@store');
Router::get('/accounts/edit/{id}', 'AccountingController@edit');
Router::post('/accounts/update/{id}', 'AccountingController@update');
Router::get('/accounts/delete/{id}', 'AccountingController@delete');
Router::get('/accounts/chart', 'AccountingController@chart');
Router::get('/accounts/ledger/{id}', 'AccountingController@ledger');
Router::get('/accounts/vouchers', 'AccountingController@vouchers');
Router::get('/accounts/vouchers/create/{type}', 'AccountingController@createVoucher');
Router::post('/accounts/vouchers/store', 'AccountingController@storeVoucher');
Router::get('/accounts/vouchers/view/{id}', 'AccountingController@viewVoucher');
Router::get('/accounts/trial-balance', 'AccountingController@trialBalance');
Router::get('/accounts/income-expense', 'AccountingController@incomeExpense');
Router::get('/accounts/balance-sheet', 'AccountingController@balanceSheet');

// Expenses
Router::get('/expenses', 'ExpenseController@index');
Router::get('/expenses/create', 'ExpenseController@create');
Router::post('/expenses/store', 'ExpenseController@store');
Router::get('/expenses/edit/{id}', 'ExpenseController@edit');
Router::post('/expenses/update/{id}', 'ExpenseController@update');
Router::get('/expenses/delete/{id}', 'ExpenseController@delete');
Router::get('/expenses/approve/{id}', 'ExpenseController@approve');
Router::get('/expenses/vendors', 'ExpenseController@vendors');
Router::post('/expenses/vendors/store', 'ExpenseController@storeVendor');
Router::get('/expenses/vendors/delete/{id}', 'ExpenseController@deleteVendor');

// Complaints
Router::get('/complaints', 'ComplaintController@index');
Router::get('/complaints/create', 'ComplaintController@create');
Router::post('/complaints/store', 'ComplaintController@store');
Router::get('/complaints/view/{id}', 'ComplaintController@view');
Router::get('/complaints/assign/{id}', 'ComplaintController@assign');
Router::post('/complaints/assign/{id}', 'ComplaintController@assign');
Router::get('/complaints/resolve/{id}', 'ComplaintController@resolve');
Router::post('/complaints/resolve/{id}', 'ComplaintController@resolve');
Router::get('/complaints/close/{id}', 'ComplaintController@close');

// Notices
Router::get('/notices', 'NoticeController@index');
Router::get('/notices/create', 'NoticeController@create');
Router::post('/notices/store', 'NoticeController@store');
Router::get('/notices/edit/{id}', 'NoticeController@edit');
Router::post('/notices/update/{id}', 'NoticeController@update');
Router::get('/notices/delete/{id}', 'NoticeController@delete');
Router::get('/notices/publish/{id}', 'NoticeController@publish');

// Staff
Router::get('/staff', 'StaffController@index');
Router::get('/staff/create', 'StaffController@create');
Router::post('/staff/store', 'StaffController@store');
Router::get('/staff/edit/{id}', 'StaffController@edit');
Router::post('/staff/update/{id}', 'StaffController@update');
Router::get('/staff/delete/{id}', 'StaffController@delete');
Router::get('/staff/payroll', 'StaffController@payroll');
Router::post('/staff/payroll/store', 'StaffController@storePayroll');
Router::get('/staff/attendance', 'StaffController@attendance');
Router::post('/staff/atendance/store', 'StaffController@storeAttendance');

// Reports
Router::get('/reports', 'ReportController@index');
Router::get('/reports/flat-ledger', 'ReportController@flatLedger');
Router::get('/reports/owner-dues', 'ReportController@ownerDues');
Router::get('/reports/monthly-collection', 'ReportController@monthlyCollection');
Router::get('/reports/expense-report', 'ReportController@expenseReport');
Router::get('/reports/audit-report', 'ReportController@auditReport');
Router::get('/reports/export/{type}', 'ReportController@export');

// Settings
Router::get('/settings', 'SettingsController@index');
Router::post('/settings/update', 'SettingsController@update');
Router::get('/settings/backup', 'SettingsController@backup');
Router::get('/settings/restore', 'SettingsController@restore');

// Users (Admin only)
Router::get('/users', 'UserController@index');
Router::get('/users/create', 'UserController@create');
Router::post('/users/store', 'UserController@store');
Router::get('/users/edit/{id}', 'UserController@edit');
Router::post('/users/update/{id}', 'UserController@update');
Router::get('/users/delete/{id}', 'UserController@delete');

// Visitors (Security)
Router::get('/visitors', 'VisitorController@index');
Router::get('/visitors/create', 'VisitorController@create');
Router::post('/visitors/store', 'VisitorController@store');
Router::get('/visitors/exit/{id}', 'VisitorController@markExit');

// Parcels
Router::get('/parcels', 'VisitorController@parcels');
Router::get('/parcels/create', 'VisitorController@createParcel');
Router::post('/parcels/store', 'VisitorController@storeParcel');
Router::get('/parcels/deliver/{id}', 'VisitorController@deliverParcel');

// API routes
Router::post('/api/get-flats', 'ApiController@getFlats');
Router::post('/api/get-owners', 'ApiController@getOwners');
Router::get('/api/dashboard-stats', 'ApiController@dashboardStats');

Router::dispatch($_SERVER['REQUEST_URI']);
