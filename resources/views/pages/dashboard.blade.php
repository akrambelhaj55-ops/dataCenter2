<!-- resources/views/pages/dashboard.blade.php -->
<form method="POST" action="{{ route('logout') }}">
  @csrf
  <button type="submit" style="color: red; font-weight: bold;">
      [BACKEND TEST] Se déconnecter
  </button>
</form>
<hr>
@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
<div class="dashboard">
  <section class="filters">
    <form method="GET" action="{{ route('resources.index') }}" class="filter-form" aria-label="Filtres ressources">
      <div class="form-row">
        <label for="category">Type</label>
        <select id="category" name="category">
          <option value="">Tous</option>
          <option value="server">Serveurs</option>
          <option value="vm">Machines virtuelles</option>
          <option value="storage">Stockage</option>
          <option value="network">Réseau</option>
        </select>
      </div>
      <div class="form-row">
        <label for="availability">Disponibilité</label>
        <select id="availability" name="availability">
          <option value="">Toutes</option>
          <option value="available">Disponible</option>
          <option value="maintenance">Maintenance</option>
        </select>
      </div>
      <x-btn type="submit">Filtrer</x-btn>
    </form>
  </section>

  <section class="reservation-form">
    <x-card title="Nouvelle demande de réservation">
      <form method="POST" action="{{ route('reservations.store') }}" id="reservationForm" aria-label="Formulaire de réservation">
        @csrf
        <div class="form-row">
          <label for="resource_id">Ressource</label>
          <select id="resource_id" name="resource_id" required>
            {{-- Remplacer par options dynamiques --}}
            <option value="1">Serveur A</option>
            <option value="2">VM B</option>
          </select>
        </div>
        <div class="form-row">
          <label for="start_at">Date début</label>
          <input id="start_at" type="datetime-local" name="start_at" required>
        </div>
        <div class="form-row">
          <label for="end_at">Date fin</label>
          <input id="end_at" type="datetime-local" name="end_at" required>
        </div>
        <div class="form-row">
          <label for="reason">Justification</label>
          <textarea id="reason" name="reason" rows="3" placeholder="Expliquez l’usage prévu" required></textarea>
        </div>
        <x-btn type="submit">Envoyer la demande</x-btn>
      </form>
    </x-card>
  </section>

  <section class="reservations-list">
    <x-card title="Mes réservations">
      <table class="table" aria-label="Tableau des réservations">
        <thead>
          <tr>
            <th>Ressource</th>
            <th>Période</th>
            <th>État</th>
          </tr>
        </thead>
        <tbody>
          {{-- Exemple statique; remplacer par boucle --}}
          <tr>
            <td>Serveur #12</td>
            <td>01/01/2026 → 05/01/2026</td>
            <td><span class="status status-approuvée">Approuvée</span></td>
          </tr>
          <tr>
            <td>VM #7</td>
            <td>06/01/2026 → 07/01/2026</td>
            <td><span class="status status-en">En attente</span></td>
          </tr>
        </tbody>
      </table>
    </x-card>
  </section>
</div>
@endsection

@push('scripts')
<script>
  document.getElementById('reservationForm')?.addEventListener('submit', function(e) {
    const start = new Date(this.start_at.value);
    const end = new Date(this.end_at.value);
    if (end <= start) {
      e.preventDefault();
      window.showAlert('error', 'La date de fin doit être postérieure à la date de début.');
    }
  });
</script>
@endpush