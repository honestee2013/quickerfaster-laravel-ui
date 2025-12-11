@props([
    'type' => 'info',
    'dismissible' => false,
    'icon' => null,
])

@php
    $typeClasses = [
        'info' => 'alert-info',
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger' => 'alert-danger',
        'primary' => 'alert-primary',
    ];

    $icons = [
        'info' => 'bi-info-circle',
        'success' => 'bi-check-circle',
        'warning' => 'bi-exclamation-triangle',
        'danger' => 'bi-x-circle',
        'primary' => 'bi-info-circle',
    ];

    $icon = $icon ?? $icons[$type] ?? $icons['info'];
@endphp

<div {{ $attributes->merge(['class' => "alert {$typeClasses[$type]} d-flex align-items-center"]) }} role="alert">
    @if($icon)
        <i class="bi {{ $icon }} me-2 flex-shrink-0"></i>
    @endif
    <div class="flex-grow-1">
        {{ $slot }}
    </div>
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>