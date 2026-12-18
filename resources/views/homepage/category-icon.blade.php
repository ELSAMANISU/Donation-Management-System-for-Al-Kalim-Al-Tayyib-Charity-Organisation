<svg aria-hidden="true" width="29" height="29" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
  @switch($icon)
    @case('utensils')
      <path d="M3 2v6a4 4 0 0 0 8 0V2M7 2v6m0 4v10M20 2c-3 1-5 6-5 12h5m0-12v20"/>
      @break
    @case('heart-pulse')
    @case('heart')
      <path d="M12 21 3.8 13A5.8 5.8 0 0 1 12 4.8 5.8 5.8 0 0 1 20.2 13Z"/>
      @if($icon === 'heart-pulse')
        <path d="M6 11h3l2-4 2 8 2-4h3"/>
      @endif
      @break
    @case('graduation-cap')
      <path d="m1 9 11-5 11 5-11 5L1 9Zm4 2v6q7 5 14 0v-6m3-1v7"/>
      @break
    @case('house')
      <path d="m2 11 10-9 10 9M4 9v12h6v-7h4v7h6V9"/>
      @break
    @case('droplet')
      <path d="M12 2C10 6 4.5 10 4.5 14.5a7.5 7.5 0 1 0 15 0C19.5 10 14 6 12 2ZM8 14a4 4 0 0 0 3 4"/>
      @break
    @case('first-aid')
    @case('briefcase')
      <rect x="2" y="6" width="20" height="15" rx="3"/>
      <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
      @if($icon === 'first-aid')
        <path d="M12 10v7m-3.5-3.5h7"/>
      @else
        <path d="M2 11q10 5 20 0m-10 2v3"/>
      @endif
      @break
    @default
      <circle cx="10" cy="8" r="4"/>
      <path d="M2 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2M17 5a4 4 0 0 1 0 7m2 2q3 1 3 6"/>
  @endswitch
</svg>
