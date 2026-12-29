<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'domain' => config('fortify.domain'), 'middleware' => 'auth:staff'], function () {
    Route::get('/', function () {
        return view('staff.dashboard');
    })->name('admin.dashboard');

    Route::get('/security', function () {
        return view('staff.security');
    })->name('admin.security')->middleware('password.confirm');
});

Route::get('/', function () {
    return view('welcome');
});
