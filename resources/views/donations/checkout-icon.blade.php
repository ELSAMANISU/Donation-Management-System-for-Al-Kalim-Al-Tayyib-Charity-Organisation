<svg class="checkout-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('card')
            <rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M6 15h4"/>
            @break
        @case('wallet')
            <path d="M21 8V6a2 2 0 0 0-2-2H5a3 3 0 0 0 0 6h15a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H5a3 3 0 0 1-3-3V7"/><path d="M17 14h1"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
        @case('back')
            <path d="m13 6-6 6 6 6m-6-6h13"/>
            @break
        @case('failed')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 3h.01"/>
            @break
        @case('cancelled')
            <circle cx="12" cy="12" r="9"/><path d="m6 18 12-12"/>
            @break
        @default
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    @endswitch
</svg>
