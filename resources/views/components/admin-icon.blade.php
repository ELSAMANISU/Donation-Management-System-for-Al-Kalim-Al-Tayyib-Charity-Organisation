@props(['name'])

<svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('overview')
            <path d="M3 13h8V3H3zm10 8h8V11h-8zM3 21h8v-6H3zM13 3h8v6h-8z"/>
            @break
        @case('applications')
            <path d="M8 4H5v17h14V4h-3M9 3h6v4H9zM8 12h8m-8 4h6"/>
            @break
        @case('campaigns')
            <path d="M3 13v-3l15-5v13L3 13zm3 1 2 6h3l-2-5m12-5v3"/>
            @break
        @case('users')
            <circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m2-15a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 5v1"/>
            @break
        @case('active')
            <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
            @break
        @case('disabled')
            <circle cx="12" cy="12" r="9"/><path d="M6 6l12 12"/>
            @break
        @case('shield')
            <path d="m12 3 8 3v5c0 5-3 8-8 10-5-2-8-5-8-10V6zm-3 9 2 2 4-4"/>
            @break
        @case('reviews')
            <path d="m12 2 3 6.5 7 1-5 5 1.2 7L12 18l-6.2 3.5 1.2-7-5-5 7-1Z"/>
            @break
        @case('reports')
            <path d="M4 3v17h17M9 16v-4m5 4V8m5 8V5"/>
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break
        @case('external')
            <path d="M13 4h7v7m0-7-9 9m-1-8H4v15h15v-6"/>
            @break
        @case('chevron')
            <path d="m6 9 6 6 6-6"/>
            @break
        @case('arrow')
            <path d="M4 12h15m-6-6 6 6-6 6"/>
            @break
    @endswitch
</svg>
