<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Resource;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Affiche la liste de tous les utilisateurs
    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // Affiche les statistiques du Data Center
    public function stats()
{
    $totalResources = Resource::count();
    $availableResources = Resource::where('status', 'available')->count();
    $busyResources = Resource::where('status', 'busy')->count();
    $totalUsers = User::count();
    $pendingRequests = Reservation::where('status', 'pending')->count();
    $activeReservations = Reservation::where('status', 'approved')->count();
    $pendingReservations = Reservation::where('status', 'pending')->count();

    return view('admin.stats', compact(
        'totalResources', 'availableResources', 'busyResources', 
        'totalUsers', 'activeReservations', 'pendingRequests'
    ));
}
    
    public function toggleStatus(User $user)
{
    //  inverse le statut actuel (si true devient false, si false devient true)
    $user->update([
        'is_active' => !$user->is_active
    ]);

    $status = $user->is_active ? 'activé' : 'désactivé';
    
    
    Log::info("L'admin " . Auth::user()->name . " a $status le compte de " . $user->email);

    return redirect()->back()->with('success', "Le compte de l'utilisateur a été $status avec succès.");
}
}
