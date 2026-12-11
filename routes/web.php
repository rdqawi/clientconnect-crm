<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('customers', 'customers')
    ->middleware(['auth', 'verified'])
    ->name('customers.index');

Route::view('interactions', 'interactions')
    ->middleware(['auth', 'verified'])
    ->name('interactions.index');

Route::view('tickets', 'tickets')
    ->middleware(['auth', 'verified'])
    ->name('tickets.index');

Route::view('reports', 'reports')
    ->middleware(['auth', 'verified', 'can:view-reports'])
    ->name('reports.index');

Route::view('users', 'users')
    ->middleware(['auth', 'verified', 'can:manage-users'])
    ->name('users.index');
    
require __DIR__.'/settings.php';