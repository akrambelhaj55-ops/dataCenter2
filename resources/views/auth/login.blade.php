<!-- resources/views/auth/login.blade.php -->
@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<x-card title="Connexion">
  <form method="POST" action="{{ route('login') }}" aria-label="Formulaire de connexion">
    @csrf
    <div class="form-row">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" required autocomplete="username">
    </div>
    <div class="form-row">
      <label for="password">Mot de passe</label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
    </div>
    <button class="btn btn-primary" type="submit">Se connecter</button>
  </form>
</x-card>
@endsection