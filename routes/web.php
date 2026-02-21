<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/patients', function () {
    return view('patients');
});

Route::get('/tests', function () {
    return view('tests');
});

Route::get('/reports', function () {
    return view('reports');
});

Route::get('/billing', function () {
    return view('billing');
});

Route::get('/accounts', function () {
    return view('accounts');
});

Route::get('/inventory', function () {
    return view('inventory');
});

Route::get('/settings', function () {
    return view('settings');
});
