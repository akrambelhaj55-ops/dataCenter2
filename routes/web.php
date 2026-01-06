<?php


use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- ACCÈS PUBLIC / INVITÉ ---
// Permet de voir le matériel sans être forcément connecté 
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');


// --- ACCÈS UTILISATEURS CONNECTÉS ---
Route::middleware(['auth'])->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
    // Voir ses propres réservations
    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    
    // Faire une nouvelle demande de réservation
    Route::post('/reserver', [ReservationController::class, 'store'])->name('reservations.store');
});
Route::middleware(['auth', 'role:manager'])->group(function () {
    // Page pour voir les demandes en attente
    Route::get('/manager/requests', [ReservationController::class, 'manage'])->name('manager.requests');
    
    // Actions de validation
    Route::patch('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
    Route::patch('/reservations/{reservation}/reject', [ReservationController::class, 'reject'])->name('reservations.reject');
});

// --- ACCÈS ADMINISTRATEUR ---

Route::middleware(['auth', 'role:admin','check_active'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::get('/admin/stats', [AdminController::class, 'stats'])->name('admin.stats');
    // Nouvelle route pour le bannissement
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
});
require __DIR__.'/auth.php';