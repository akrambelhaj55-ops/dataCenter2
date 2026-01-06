@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Demandes de Réservation en Attente') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            @if(session('success'))
                <div class="mb-4 text-green-600 font-bold">{{ session('success') }}</div>
            @endif

            <table class="min-w-full border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Utilisateur</th>
                        <th class="border p-3 text-left">Ressource</th>
                        <th class="border p-3 text-left">Début</th>
                        <th class="border p-3 text-left">Fin</th>
                        <th class="border p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingReservations as $reservation)
                        <tr>
                            <td class="border p-3">{{ $reservation->user->name }}</td>
                            <td class="border p-3">{{ $reservation->resource->name }}</td>
                            <td class="border p-3">{{ $reservation->start_date }}</td>
                            <td class="border p-3">{{ $reservation->end_date }}</td>
                            <td class="border p-3 flex justify-center space-x-2">
                                <form action="{{ route('reservations.approve', $reservation) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-xs">
                                        Approuver
                                    </button>
                                </form>

                                <form action="{{ route('reservations.reject', $reservation) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-xs">
                                        Refuser
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">Aucune demande en attente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection