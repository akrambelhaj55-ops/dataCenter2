<?php


use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Resource::with('category');

    // Recherche
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('specifications', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        });
    }

    // Type de Ressource (Category)
    if ($request->filled('category') && $request->category !== 'Tous les types') {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('name', $request->category);
        });
    }

    // État Actuel (Status)
    if ($request->filled('status')) {
        $statusMapping = [
            'Disponible' => 'available',
            'Occupé' => 'occupied',
            'Maintenance' => 'maintenance',
            'Hors Ligne' => 'offline',
        ];
        if (isset($statusMapping[$request->status])) {
            $query->where('status', $statusMapping[$request->status]);
        }
    }

    // RAM Minimum (Basic text search for now as specs are JSON/Text)
    // Ideally specs would be EAV or structured JSON column with proper casting.
    // Here we do a simple rough check to demonstrate intent if needed, 
    // or we skip if too complex for simple text column. 
    // Let's implement active filtering only if we can be reasonably sure.
    // For now, let's stick to reliable filters above.

    $resources = $query->get();
    return view('cataloguePage', compact('resources'));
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
    Route::get('/reserver/nouveau', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reserver', [ReservationController::class, 'store'])->name('reservations.store');
});
// --- GESTION (MANAGER & ADMIN) ---
Route::middleware(['auth'])->group(function () {
    // Unification des droits : Admin et Manager peuvent gérer les ressources et les demandes
    // Note: Si le middleware 'role' ne supporte pas le pipe |, on peut empiler ou utiliser un check dans le controller.
    // Pour simplifier ici, on suppose qu'on autorise l'accès si l'user est admin OU manager.
    // On va utiliser un middleware closure pour être sûr.

    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/dashboard', function () {
            $stats = [
                'users_count' => \App\Models\User::count(),
                'resources_count' => \App\Models\Resource::count(),
                'reservations_count' => \App\Models\Reservation::count(),
                'resources_available' => \App\Models\Resource::where('status', 'available')->count(),
                'resources_busy' => \App\Models\Resource::where('status', 'busy')->count(),
                'resources_maintenance' => \App\Models\Resource::where('status', 'maintenance')->count(),
                'users_admins' => \App\Models\User::where('role', 'admin')->count(),
                'users_managers' => \App\Models\User::where('role', 'manager')->count(),
                'users_normal' => \App\Models\User::where('role', 'user')->count(),
            ];
            return view('dashboard', compact('stats'));
        })->name('dashboard');

        // Demandes de réservations
        Route::get('/manager/requests', [ReservationController::class, 'manage'])->name('manager.requests');
        Route::patch('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
        Route::patch('/reservations/{reservation}/reject', [ReservationController::class, 'reject'])->name('reservations.reject');

        // CRUD Ressources
        Route::get('/resources/create', [ResourceController::class, 'create'])->name('resources.create');
        Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
        Route::get('/resources/{resource}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
        Route::put('/resources/{resource}', [ResourceController::class, 'update'])->name('resources.update');
        Route::delete('/resources/{resource}', [ResourceController::class, 'destroy'])->name('resources.destroy');
    });
});

// --- ACCÈS ADMINISTRATEUR (Spécifique) ---
Route::middleware(['auth', 'role:admin', 'check_active'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::get('/admin/stats', [AdminController::class, 'stats'])->name('admin.stats');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
});
require __DIR__ . '/auth.php';