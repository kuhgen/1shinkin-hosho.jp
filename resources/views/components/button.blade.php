@if ($element==='anchor')
    <a {{ $attributes->merge(['class' => 'component-button component-button--'.$buttonType]) }} >
        <div class="component-button-inner">
            <span class="component-button-text">{{ $text }}</span>
            {{ $after}}
        </div>
    </a>
@elseif($element==='button')
    <button {{ $attributes->merge(['class' => 'component-button component-button--'.$buttonType]) }} >
        <div class="component-button-inner">
            <span class="component-button-text">{{ $text }}</span>
            {{ $after}}
        </div>
    </button> 
@endif




