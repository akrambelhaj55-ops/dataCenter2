<!-- resources/views/components/btn.blade.php -->
@props(['variant' => 'primary', 'type' => 'button'])
<button type="{{ $type }}" class="btn btn-{{ $variant }}">
  {{ $slot }}
</button>