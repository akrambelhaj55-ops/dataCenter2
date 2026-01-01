<!-- resources/views/pages/responsable.blade.php -->
@extends('layouts.app')
@section('title', 'Responsable technique')

@section('content')
<div class="grid-2">
  <x-card title="Mes ressources">
    <table class="table">
      <thead><tr><th>Nom</th><th>Catégorie</th><th>État</th><th>Actions</th></tr></thead>
      <tbody>
        {{-- Exemple statique --}}
        <tr>
          <td>Serveur A</td>
          <td>Serveur</td>
          <td>Disponible</td>
          <td class="stack">
            <a href="#" class="link" data-confirm="Modifier cette ressource ?">Modifier</a>
            <form method="POST" action="#" class="inline-form">
              @csrf
              <button class="btn btn-secondary" type="submit">Mettre en maintenance</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </x-card>

  <x-card title="Demandes liées à mes ressources">
    <table class="table">
      <thead><tr><th>Demandeur</th><th>Ressource</th><th>Période</th><th>Action</th></tr></thead>
      <tbody>
        {{-- Exemple statique --}}
        <tr>
          <td>Ingénieur X</td>
          <td>VM B</td>
          <td>02/01/2026 → 04/01/2026</td>
          <td class="stack">
            <form method="POST" action="#" class="inline-form">
              @csrf
              <button class="btn btn-primary" type="submit">Approuver</button>
            </form>
            <form method="POST" action="#" class="inline-form">
              @csrf
              <input type="text" name="reason" placeholder="Justification" required>
              <button class="btn btn-danger" type="submit">Refuser</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </x-card>
</div>
@endsection