<!-- resources/views/components/alert.blade.php -->
@props(['type' => 'info', 'message' => ''])
<div class="alert alert-{{ $type }}" role="status">
  <span>{{ $message }}</span>
</div>