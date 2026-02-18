@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
    $alignmentClasses = match ($align) {
        'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
        'top' => 'origin-top',
        default => 'ltr:origin-top-right rtl:origin-top-left end-0',
    };

    $width = match ($width) {
        '48' => 'w-48',
        default => $width,
    };
@endphp

<div class="dropdown">
    <div data-toggle="dropdown">
        {{ $trigger }}
    </div>

    <div class="dropdown-content">
        <div class="{{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>