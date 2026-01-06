@extends('layouts.app')

@section('content')
    

    <div style="padding: 20px;">
        <h2>📊 Tableau de bord des statistiques</h2>
        
        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div style="background: #f4f4f4; padding: 20px; border-radius: 8px; flex: 1; text-align: center;">
                <h3>Utilisateurs</h3>
                <p style="font-size: 24px; font-weight: bold;">{{ $totalUsers }}</p>
            </div>

            <div style="background: #e3f2fd; padding: 20px; border-radius: 8px; flex: 1; text-align: center;">
                <h3>Matériels</h3>
                <p style="font-size: 24px; font-weight: bold;">{{ $totalResources }}</p>
                <small>{{ $availableResources }} Libres / {{ $busyResources }} Occupés</small>
            </div>

            <div style="background: #fff3e0; padding: 20px; border-radius: 8px; flex: 1; text-align: center;">
                <h3>Demandes en attente</h3>
                <p style="font-size: 24px; font-weight: bold; color: orange;">{{ $pendingRequests }}</p>
            </div>
        </div>
    </div>
@endsection