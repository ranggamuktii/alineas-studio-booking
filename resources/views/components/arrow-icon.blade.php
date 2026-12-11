@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-left')<path d="M19 12H5M11 6l-6 6 6 6"/>@break
        @case('arrow-down')<path d="M12 5v14M6 13l6 6 6-6"/>@break
        @default<path d="M5 12h14M13 6l6 6-6 6"/>
    @endswitch
</svg>
