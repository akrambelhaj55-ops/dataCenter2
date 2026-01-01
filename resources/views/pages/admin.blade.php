<!-- resources/views/pages/admin.blade.php -->
@extends('layouts.app')
@section('title', 'Administration')

@section('content')
<div class="grid-2">
  <x-card title="Taux d’occupation global">
    <canvas id="occupancyChart" width="400" height="220" role="img" aria-label="Graphique taux d’occupation"></canvas>
    <p class="muted">Exemple de graphique simple en Canvas.</p>
  </x-card>

  <x-card title="Maintenance planifiée">
    <form method="POST" action="#" aria-label="Planification maintenance">
      @csrf
      <div class="form-row">
        <label for="resource_admin">Ressource</label>
        <select id="resource_admin" name="resource_id" required>
          <option value="1">Serveur A</option>
          <option value="2">VM B</option>
        </select>
      </div>
      <div class="form-row">
        <label for="start_admin">Du</label>
        <input id="start_admin" type="datetime-local" name="start_at" required>
      </div>
      <div class="form-row">
        <label for="end_admin">Au</label>
        <input id="end_admin" type="datetime-local" name="end_at" required>
      </div>
      <button class="btn btn-primary" type="submit">Planifier</button>
    </form>
  </x-card>
</div>
@endsection

@push('scripts')
<script>
  const canvas = document.getElementById('occupancyChart');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    // Données factices
    const data = [60, 80, 40, 70, 50]; // pourcentages
    const maxH = 180, width = 40, gap = 20, x0 = 30, y0 = 200;
    ctx.fillStyle = '#3498db';
    data.forEach((val, i) => {
      const x = x0 + i * (width + gap);
      const h = Math.round((val / 100) * maxH);
      ctx.fillRect(x, y0 - h, width, h);
    });
    ctx.strokeStyle = '#2c3e50';
    ctx.beginPath();
    ctx.moveTo(20, 10);
    ctx.lineTo(20, 200);
    ctx.lineTo(380, 200);
    ctx.stroke();
  }
</script>
@endpush