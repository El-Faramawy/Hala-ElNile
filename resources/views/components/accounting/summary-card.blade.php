@props([
    'label',
    'value',
    'col' => 'col-md-4 mb-2',
    'valueClass' => 'text-dark',
    'heading' => 'h4',
    'subtitle' => null,
    'centered' => false,
])

<div class="{{ $col }}">
    <div class="p-3 rounded bg-light border h-100 {{ $centered ? 'text-center' : '' }}">
        <small class="text-muted font-weight-bold d-block">{{ $label }}</small>
        <{{ $heading }} class="font-weight-bold {{ $valueClass }} mb-0 mt-1">{{ $value }}</{{ $heading }}>
        @if($subtitle)
            <small class="d-block text-muted">{{ $subtitle }}</small>
        @endif
        {{ $slot }}
    </div>
</div>
