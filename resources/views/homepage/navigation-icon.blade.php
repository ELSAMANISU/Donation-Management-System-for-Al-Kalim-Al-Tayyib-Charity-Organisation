@php
    $paths = [
        'house' => 'M3 10 12 3l9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z',
        'hand-heart' => 'M18 13c2-1.5 4-3.1 4-5.2a2.8 2.8 0 0 0-5-1.7 2.8 2.8 0 0 0-5 1.7c0 .7.2 1.3.6 2 M2 15h3l4-3h4a2 2 0 0 1 0 4h-2 M15 15l3-2a2 2 0 0 1 2 3l-5 4a3 3 0 0 1-2 .8H8l-3-2H2z',
        'list-checks' => 'm3 6 2 2 3-4 M11 7h10 M3 16l2 2 3-4 M11 17h10',
        'layout-grid' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'log-in' => 'M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5 M3 12h13m-5-5 5 5-5 5',
        'user-plus' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M19 8v6m-3-3h6',
        'globe' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z M2 12h20 M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z',
        'heart-handshake' => 'M20.8 5.8a5.5 5.5 0 0 0-7.8 0l-1 1-1-1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.4a5.5 5.5 0 0 0 0-7.8z M12 6.8l-3.7 3.7a1.8 1.8 0 0 0 2.5 2.5l1.7-1.7a1.1 1.1 0 0 1 1.6 0l4.3 4.3',
        'circle-user' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z M19 19a7 7 0 0 0-14 0 M15 9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
        'chevron-down' => 'm6 9 6 6 6-6',
        'document' => 'M6 3h8l4 4v14H6z M14 3v5h4 M9 12h6 M9 16h6',
        'log-out' => 'M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5 M8 12h13m-5-5 5 5-5 5',
        'close' => 'm6 6 12 12M18 6 6 18',
    ];
@endphp
<svg class="public-nav-icon public-nav-icon-{{ $icon }}" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="{{ $paths[$icon] }}"/>
</svg>
