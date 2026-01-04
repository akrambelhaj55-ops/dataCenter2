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
        $activeReservations = Reservation::where('status', 'approved')->count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        
        return view('admin.stats', compact('totalResources', 'activeReservations', 'pendingReservations'));
    }
    //cette méthode  permettre de basculer l'état du compte
    public function toggleStatus(User $user)
{
    // On inverse le statut actuel (si true devient false, si false devient true)
    $user->update([
        'is_active' => !$user->is_active
    ]);

    $status = $user->is_active ? 'activé' : 'désactivé';
    
    
    Log::info("L'admin " . Auth::user()->name . " a $status le compte de " . $user->email);

    return redirect()->back()->with('success', "Le compte de l'utilisateur a été $status avec succès.");
}
}
