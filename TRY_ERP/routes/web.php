<?php
// ============================================================
// TRY ERP - Web Routes
// ============================================================

// Auth Routes
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/forgot-password', 'AuthController@forgotPasswordForm');
$router->post('/forgot-password', 'AuthController@forgotPassword');
$router->get('/reset-password/{token}', 'AuthController@resetPasswordForm');
$router->post('/reset-password', 'AuthController@resetPassword');

// Authenticated Routes
$router->get('/dashboard', 'DashboardController@index', ['AuthMiddleware']);

// Entity Selection
$router->get('/entities/select', 'EntityController@select', ['AuthMiddleware']);
$router->post('/entities/select', 'EntityController@setEntity', ['AuthMiddleware']);

// Entity Management
$router->get('/entities', 'EntityController@index', ['AuthMiddleware', 'PermissionMiddleware:entities.view']);
$router->get('/entities/create', 'EntityController@create', ['AuthMiddleware', 'PermissionMiddleware:entities.create']);
$router->post('/entities', 'EntityController@store', ['AuthMiddleware', 'PermissionMiddleware:entities.create']);
$router->get('/entities/edit/{id}', 'EntityController@edit', ['AuthMiddleware', 'PermissionMiddleware:entities.edit']);
$router->post('/entities/update/{id}', 'EntityController@update', ['AuthMiddleware', 'PermissionMiddleware:entities.edit']);
$router->post('/entities/delete/{id}', 'EntityController@delete', ['AuthMiddleware', 'PermissionMiddleware:entities.delete']);

// User Management
$router->get('/users', 'UserController@index', ['AuthMiddleware', 'PermissionMiddleware:users.view']);
$router->get('/users/create', 'UserController@create', ['AuthMiddleware', 'PermissionMiddleware:users.create']);
$router->post('/users', 'UserController@store', ['AuthMiddleware', 'PermissionMiddleware:users.create']);
$router->get('/users/edit/{id}', 'UserController@edit', ['AuthMiddleware', 'PermissionMiddleware:users.edit']);
$router->post('/users/update/{id}', 'UserController@update', ['AuthMiddleware', 'PermissionMiddleware:users.edit']);
$router->post('/users/delete/{id}', 'UserController@delete', ['AuthMiddleware', 'PermissionMiddleware:users.delete']);
$router->get('/users/roles/{id}', 'UserController@roles', ['AuthMiddleware', 'PermissionMiddleware:users.assign-roles']);
$router->post('/users/roles/{id}', 'UserController@updateRoles', ['AuthMiddleware', 'PermissionMiddleware:users.assign-roles']);

// Role Management
$router->get('/roles', 'RoleController@index', ['AuthMiddleware', 'PermissionMiddleware:roles.view']);
$router->get('/roles/create', 'RoleController@create', ['AuthMiddleware', 'PermissionMiddleware:roles.create']);
$router->post('/roles', 'RoleController@store', ['AuthMiddleware', 'PermissionMiddleware:roles.create']);
$router->get('/roles/edit/{id}', 'RoleController@edit', ['AuthMiddleware', 'PermissionMiddleware:roles.edit']);
$router->post('/roles/update/{id}', 'RoleController@update', ['AuthMiddleware', 'PermissionMiddleware:roles.edit']);
$router->post('/roles/delete/{id}', 'RoleController@delete', ['AuthMiddleware', 'PermissionMiddleware:roles.delete']);

// Chart of Accounts
$router->get('/accounts', 'AccountController@index', ['AuthMiddleware', 'PermissionMiddleware:accounts.view']);
$router->get('/accounts/tree', 'AccountController@tree', ['AuthMiddleware', 'PermissionMiddleware:accounts.view']);
$router->get('/accounts/create', 'AccountController@create', ['AuthMiddleware', 'PermissionMiddleware:accounts.create']);
$router->post('/accounts', 'AccountController@store', ['AuthMiddleware', 'PermissionMiddleware:accounts.create']);
$router->get('/accounts/edit/{id}', 'AccountController@edit', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);
$router->post('/accounts/update/{id}', 'AccountController@update', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);
$router->post('/accounts/delete/{id}', 'AccountController@delete', ['AuthMiddleware', 'PermissionMiddleware:accounts.delete']);

// Vouchers
$router->get('/vouchers', 'VoucherController@index', ['AuthMiddleware', 'PermissionMiddleware:vouchers.view']);
$router->get('/vouchers/create/{type}', 'VoucherController@create', ['AuthMiddleware', 'PermissionMiddleware:vouchers.create']);
$router->post('/vouchers', 'VoucherController@store', ['AuthMiddleware', 'PermissionMiddleware:vouchers.create']);
$router->get('/vouchers/view/{id}', 'VoucherController@view', ['AuthMiddleware', 'PermissionMiddleware:vouchers.view']);
$router->post('/vouchers/approve/{id}', 'VoucherController@approve', ['AuthMiddleware', 'PermissionMiddleware:vouchers.approve']);
$router->post('/vouchers/post/{id}', 'VoucherController@post', ['AuthMiddleware', 'PermissionMiddleware:vouchers.post']);
$router->post('/vouchers/reverse/{id}', 'VoucherController@reverse', ['AuthMiddleware', 'PermissionMiddleware:vouchers.reverse']);

// Customers
$router->get('/customers', 'CustomerController@index', ['AuthMiddleware', 'PermissionMiddleware:customers.view']);
$router->get('/customers/create', 'CustomerController@create', ['AuthMiddleware', 'PermissionMiddleware:customers.create']);
$router->post('/customers', 'CustomerController@store', ['AuthMiddleware', 'PermissionMiddleware:customers.create']);
$router->get('/customers/edit/{id}', 'CustomerController@edit', ['AuthMiddleware', 'PermissionMiddleware:customers.edit']);
$router->post('/customers/update/{id}', 'CustomerController@update', ['AuthMiddleware', 'PermissionMiddleware:customers.edit']);
$router->post('/customers/delete/{id}', 'CustomerController@delete', ['AuthMiddleware', 'PermissionMiddleware:customers.delete']);

// Vendors
$router->get('/vendors', 'VendorController@index', ['AuthMiddleware', 'PermissionMiddleware:vendors.view']);
$router->get('/vendors/create', 'VendorController@create', ['AuthMiddleware', 'PermissionMiddleware:vendors.create']);
$router->post('/vendors', 'VendorController@store', ['AuthMiddleware', 'PermissionMiddleware:vendors.create']);
$router->get('/vendors/edit/{id}', 'VendorController@edit', ['AuthMiddleware', 'PermissionMiddleware:vendors.edit']);
$router->post('/vendors/update/{id}', 'VendorController@update', ['AuthMiddleware', 'PermissionMiddleware:vendors.edit']);
$router->post('/vendors/delete/{id}', 'VendorController@delete', ['AuthMiddleware', 'PermissionMiddleware:vendors.delete']);

// Dimensions
$router->get('/dimensions', 'DimensionController@index', ['AuthMiddleware', 'PermissionMiddleware:dimensions.view']);
$router->post('/dimensions', 'DimensionController@store', ['AuthMiddleware', 'PermissionMiddleware:dimensions.create']);

// Reports
$router->get('/reports', 'ReportController@index', ['AuthMiddleware', 'PermissionMiddleware:reports.view']);
$router->get('/reports/trial-balance', 'ReportController@trialBalance', ['AuthMiddleware', 'PermissionMiddleware:reports.view']);
$router->get('/reports/profit-loss', 'ReportController@profitLoss', ['AuthMiddleware', 'PermissionMiddleware:reports.view']);
$router->get('/reports/balance-sheet', 'ReportController@balanceSheet', ['AuthMiddleware', 'PermissionMiddleware:reports.view']);
$router->get('/reports/export/{report}', 'ReportController@export', ['AuthMiddleware', 'PermissionMiddleware:reports.view']);

// Banks
$router->get('/banks', 'BankController@index', ['AuthMiddleware', 'PermissionMiddleware:accounts.view']);
$router->get('/banks/create', 'BankController@create', ['AuthMiddleware', 'PermissionMiddleware:accounts.create']);
$router->post('/banks', 'BankController@store', ['AuthMiddleware', 'PermissionMiddleware:accounts.create']);
$router->get('/banks/edit/{id}', 'BankController@edit', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);
$router->post('/banks/update/{id}', 'BankController@update', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);
$router->post('/banks/delete/{id}', 'BankController@delete', ['AuthMiddleware', 'PermissionMiddleware:accounts.delete']);
$router->get('/banks/reconciliation', 'BankController@reconciliation', ['AuthMiddleware', 'PermissionMiddleware:accounts.view']);
$router->post('/banks/reconcile/{id}', 'BankController@reconcile', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);
$router->post('/banks/unreconcile/{id}', 'BankController@unreconcile', ['AuthMiddleware', 'PermissionMiddleware:accounts.edit']);

// Approvals
$router->get('/approvals', 'ApprovalController@index', ['AuthMiddleware', 'PermissionMiddleware:approvals.view']);
$router->post('/approvals/approve/{id}', 'ApprovalController@approve', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->post('/approvals/reject/{id}', 'ApprovalController@reject', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->get('/approvals/workflows', 'ApprovalController@workflows', ['AuthMiddleware', 'PermissionMiddleware:approvals.view']);
$router->get('/approvals/workflows/create', 'ApprovalController@createWorkflow', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->post('/approvals/workflows', 'ApprovalController@storeWorkflow', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->get('/approvals/workflows/edit/{id}', 'ApprovalController@editWorkflow', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->post('/approvals/workflows/update/{id}', 'ApprovalController@updateWorkflow', ['AuthMiddleware', 'PermissionMiddleware:approvals.approve']);
$router->post('/approvals/workflows/delete/{id}', 'ApprovalController@deleteWorkflow', ['AuthMiddleware', 'PermissionMiddleware:accounts.delete']);

// Budgets
$router->get('/budgets', 'BudgetController@index', ['AuthMiddleware', 'PermissionMiddleware:budgets.view']);
$router->get('/budgets/create', 'BudgetController@create', ['AuthMiddleware', 'PermissionMiddleware:budgets.create']);
$router->post('/budgets', 'BudgetController@store', ['AuthMiddleware', 'PermissionMiddleware:budgets.create']);
$router->get('/budgets/view/{id}', 'BudgetController@view', ['AuthMiddleware', 'PermissionMiddleware:budgets.view']);
$router->post('/budgets/delete/{id}', 'BudgetController@delete', ['AuthMiddleware', 'PermissionMiddleware:budgets.edit']);

// Fiscal Years
$router->get('/entities/fiscal-years/{id}', 'FiscalYearController@index', ['AuthMiddleware', 'PermissionMiddleware:entities.view']);
$router->get('/fiscal-years/create/{id}', 'FiscalYearController@create', ['AuthMiddleware', 'PermissionMiddleware:entities.create']);
$router->post('/fiscal-years', 'FiscalYearController@store', ['AuthMiddleware', 'PermissionMiddleware:entities.create']);
$router->post('/fiscal-years/close/{id}', 'FiscalYearController@close', ['AuthMiddleware', 'PermissionMiddleware:entities.edit']);
$router->post('/fiscal-years/delete/{id}', 'FiscalYearController@delete', ['AuthMiddleware', 'PermissionMiddleware:entities.delete']);
$router->get('/fiscal-years/periods/{id}', 'FiscalYearController@periods', ['AuthMiddleware', 'PermissionMiddleware:entities.view']);
$router->post('/fiscal-years/periods/toggle/{id}', 'FiscalYearController@togglePeriod', ['AuthMiddleware', 'PermissionMiddleware:entities.edit']);

// Number Sequences
$router->get('/settings/number-sequences', 'NumberSequenceController@index', ['AuthMiddleware', 'PermissionMiddleware:settings.view']);
$router->get('/settings/number-sequences/create', 'NumberSequenceController@create', ['AuthMiddleware', 'PermissionMiddleware:settings.edit']);
$router->post('/settings/number-sequences', 'NumberSequenceController@store', ['AuthMiddleware', 'PermissionMiddleware:settings.edit']);
$router->get('/settings/number-sequences/edit/{id}', 'NumberSequenceController@edit', ['AuthMiddleware', 'PermissionMiddleware:settings.edit']);
$router->post('/settings/number-sequences/update/{id}', 'NumberSequenceController@update', ['AuthMiddleware', 'PermissionMiddleware:settings.edit']);
$router->post('/settings/number-sequences/preview', 'NumberSequenceController@preview', ['AuthMiddleware']);

// Notifications
$router->get('/notifications', 'NotificationController@index', ['AuthMiddleware']);
$router->post('/notifications/mark-read/{id}', 'NotificationController@markRead', ['AuthMiddleware']);
$router->post('/notifications/mark-all-read', 'NotificationController@markAllRead', ['AuthMiddleware']);

// Settings
$router->get('/settings', 'SettingController@index', ['AuthMiddleware', 'PermissionMiddleware:settings.view']);
$router->get('/settings/users', 'SettingController@users', ['AuthMiddleware', 'PermissionMiddleware:users.view']);
$router->get('/settings/roles', 'SettingController@roles', ['AuthMiddleware', 'PermissionMiddleware:roles.view']);

// Documents
$router->get('/documents', 'DocumentController@index', ['AuthMiddleware']);
$router->get('/documents/upload', 'DocumentController@create', ['AuthMiddleware']);
$router->post('/documents/store', 'DocumentController@store', ['AuthMiddleware']);
$router->get('/documents/download/{id}', 'DocumentController@download', ['AuthMiddleware']);
$router->post('/documents/delete/{id}', 'DocumentController@delete', ['AuthMiddleware']);
