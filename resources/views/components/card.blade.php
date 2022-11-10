
@if ($element==='anchor')
    <a {{ $attributes }} class="component-card component-card--{{ $type }}">
        {{ $slot }}
    </a>
@else
    <div {{ $attributes }} class="component-card component-card--{{ $type }}">
        {{ $slot }}
    </div>
@endif

