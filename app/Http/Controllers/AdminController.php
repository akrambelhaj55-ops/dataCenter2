<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Resource;
use App\Models\Reservation;
use Illuminate\Http\Request;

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
}