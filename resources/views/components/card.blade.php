@props([
    'title' => null,
    'subtitle' => null,
    'footer' => null,
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
])

<div {{ $attributes->merge(['class' => 'card shadow-sm quickerfaster-card']) }}>
    @if($title || $subtitle)
        <div class="card-header {{ $headerClass }}">
            @if($title)
                <h5 class="card-title mb-0">{{ $title }}</h5>
            @endif
            @if($subtitle)
                <p class="card-subtitle text-muted mb-0 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    
    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer {{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>