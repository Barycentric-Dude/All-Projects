<?php
// ============================================================
// TRY ERP - API Routes
// ============================================================

// Auth (public)
$router->post('/api/auth/login', 'Api\AuthController@login');

// Protected API routes
$router->get('/api/auth/me', 'Api\AuthController@me', ['ApiAuthMiddleware']);

// Accounts
$router->get('/api/accounts', 'Api\AccountController@index', ['ApiAuthMiddleware']);
$router->get('/api/accounts/{id}', 'Api\AccountController@show', ['ApiAuthMiddleware']);

// Vouchers
$router->get('/api/vouchers', 'Api\VoucherController@index', ['ApiAuthMiddleware']);
$router->get('/api/vouchers/{id}', 'Api\VoucherController@show', ['ApiAuthMiddleware']);
$router->post('/api/vouchers', 'Api\VoucherController@store', ['ApiAuthMiddleware']);
$router->post('/api/vouchers/{id}/post', 'Api\VoucherController@postVoucher', ['ApiAuthMiddleware']);
