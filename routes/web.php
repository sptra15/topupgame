<?php

use Illuminate\Support\Facades\Route;

Route::prefix('superadmin')->group(function () {

    Route::view('/dashboard', 'pages.superadmin.dashboard');

    Route::view('/admins', 'pages.superadmin.admins.index');

    Route::view('/licenses', 'pages.superadmin.licenses.index');

    Route::view('/themes', 'pages.superadmin.themes.index');

    Route::view('/monitoring', 'pages.superadmin.monitoring.index');

    Route::view('/logs', 'pages.superadmin.logs.index');

    Route::view('/security', 'pages.superadmin.security.index');

    Route::view('/backups', 'pages.superadmin.backups.index');

    Route::view('/analytics', 'pages.superadmin.analytics.index');

});