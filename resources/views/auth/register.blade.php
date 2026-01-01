<!-- resources/views/auth/register.blade.php -->
@extends('layouts.app')
@section('title', 'Créer un compte')

@section('content')
<x-card title="Créer un compte">
  <form method="POST" action="{{ route('register') }}" aria-label="Formulaire d'inscription">
    @csrf
    <div class="form-row">
      <label for="name">Nom</label>
      <input id="name" type="text" name="name" required autocomplete="name">
    </div>
    <div class="form-row">
      <label for="email_reg">Email</label>
      <input id="email_reg" type="email" name="email" required autocomplete="email">
    </div>
    <div class="form-row">
      <label for="password_reg">Mot de passe</label>
      <input id="password_reg" type="password" name="password" required autocomplete="new-password">
    </div>
    <div class="form-row">
      <label for="password_confirmation">Confirmer le mot de passe</label>
      <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
    </div>
    <button class="btn btn-primary" type="submit">Créer un compte</button>
  </form>
</x-card>
@endsection