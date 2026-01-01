<!-- resources/views/components/card.blade.php -->
@props(['title' => ''])
<div class="card">
  @if($title)
    <div class="card-header">{{ $title }}</div>
  @endif
  <div class="card-body">{{ $slot }}</div>
</div>