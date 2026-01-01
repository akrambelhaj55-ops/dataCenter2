<!-- resources/views/pages/guest_home.blade.php -->
@extends('layouts.app')
@section('title', 'Accueil')

@section('content')
<x-card title="Bienvenue">
  <p>Consultez les ressources disponibles et demandez un compte pour réserver.</p>
  <a class="btn btn-primary" href="{{ route('register') }}">Demander un compte</a>
</x-card>

<x-card title="Ressources disponibles">
  <div class="grid">
    {{-- Exemple statique; à remplacer par une boucle serveur --}}
    @for($i = 1; $i <= 8; $i++)
      <div class="resource-card" aria-label="Carte ressource">
        <h4>Ressource #{{ $i }}</h4>
        <p>Catégorie: Serveur</p>
        <p>État: Disponible</p>
      </div>
    @endfor
  </div>
</x-card>
@endsection