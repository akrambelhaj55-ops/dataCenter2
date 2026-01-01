<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.guest_home')->name('guest.home');

// Auth (vues front)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Espace utilisateur
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
    Route::view('/reservations', 'pages.dashboard')->name('reservations.index'); // liste intégrée au dashboard
    Route::view('/resources', 'pages.dashboard')->name('resources.index'); // filtres intégrés au dashboard

    // Responsable technique
    Route::view('/responsable', 'pages.responsable')->name('responsable.index');
    Route::view('/responsable/requests', 'pages.responsable')->name('responsable.requests');

    // Administrateur
    Route::view('/admin', 'pages.admin')->name('admin.index');
    Route::view('/admin/users', 'pages.admin')->name('admin.users');
    Route::view('/admin/stats', 'pages.admin')->name('admin.stats');
    Route::view('/admin/maintenance', 'pages.admin')->name('admin.maintenance');
});