<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    // Affiche les réservations de l'utilisateur connecté
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $reservations = $user->reservations()->with('resource')->get();

        return view('reservations.index', compact('reservations'));
    }

    // Affiche le formulaire de réservation avec justification
    public function create(Request $request)
    {
        $request->validate([
            'resource_id' => 'required|exists:resources,id',
        ]);

        $resource = Resource::findOrFail($request->resource_id);

        return view('reservations.create', compact('resource'));
    }

    // Enregistre une nouvelle demande
    public function store(Request $request)
    {
        $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'justification' => 'required|string|max:1000',
        ]);

        // Check for overlapping reservations
        $overlapping = Reservation::overlapping($request->resource_id, $request->start_date, $request->end_date)->exists();
        if ($overlapping) {
            return redirect()->back()->withErrors(['error' => 'Cette ressource est déjà réservée pour cette période.']);
        }

        Reservation::create([
            'user_id' => Auth::id(),
            'resource_id' => $request->resource_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'justification' => $request->justification,
            'status' => 'pending'
        ]);

        return redirect()->route('reservations.index')->with('success', 'Demande envoyée au responsable.');
    }

    // Pour le responsable : Valider ou refuser
    public function manage()
    {
        $pendingReservations = Reservation::where('status', 'pending')->with(['user', 'resource'])->get();
        return view('manager.requests', compact('pendingReservations'));
    }

    // Approuver une réservation
    public function approve(Request $request, Reservation $reservation)
    {
        $request->validate(['admin_note' => 'nullable|string']);

        $reservation->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note')
        ]);

        // On met aussi à jour le statut de la ressource pour qu'elle ne soit plus disponible
        $reservation->resource->update(['status' => 'busy']);

        return redirect()->back()->with('success', 'Réservation approuvée avec succès.');
    }

    // Refuser une réservation
    public function reject(Request $request, Reservation $reservation)
    {
        $request->validate(['admin_note' => 'nullable|string']);

        $reservation->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note')
        ]);

        return redirect()->back()->with('error', 'La réservation a été refusée.');
    }
}