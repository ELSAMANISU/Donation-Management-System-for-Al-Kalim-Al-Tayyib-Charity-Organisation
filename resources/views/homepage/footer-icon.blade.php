@if($symbol === 'plant')
  <svg viewBox="0 0 64 58" fill="currentColor" aria-hidden="true">
    <path d="M31 37c0-9-1-12-5-15-7 1-12-4-12-11 8 0 13 3 13 10l4 4 5-10C33 5 44 0 56 0c0 14-7 21-18 19 2-5 6-9 10-12-11 6-15 15-15 30z"/>
    <path id="{{ $handId ?? 'cf-hand' }}" d="M29 57H17c-1-8-13-8-15-15L0 32q1-5 5-2l6 10 9 3q2-1 0-2l-7-3q-5-4 0-6l10 4q8 3 7 12v8z"/>
    <use href="#{{ $handId ?? 'cf-hand' }}" transform="translate(64 0) scale(-1 1)"/>
  </svg>
@else
  <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    @switch($symbol)
      @case('Facebook')
        <path fill="currentColor" stroke="none" d="M14 23V13h3.5l.6-4H14V6.8Q14 5 16 5h2V1.3Q16 1 14.5 1 9 1 9 7v2H6v4h3v10Z"/>
        @break
      @case('Instagram')
        <rect x="2" y="2" width="20" height="20" rx="6"/><circle cx="12" cy="12" r="4.6"/><circle cx="18" cy="6" r=".6" fill="currentColor"/>
        @break
      @case('LinkedIn')
        <path fill="currentColor" stroke="none" d="M2 8h4.5v14H2zM4.2 1a2.5 2.5 0 1 0 .01 5 2.5 2.5 0 0 0-.01-5M9 8h4.2v2Q15 7 18 7.7q5 0 5 6V22h-4.6v-8q0-3-2.4-3t-2.5 3.4V22H9z"/>
        @break
      @case('YouTube')
        <path fill="currentColor" fill-rule="evenodd" stroke="none" d="M1 6Q2 3.5 12 3.5T23 6q2 6 0 12-1 2.5-11 2.5T1 18Q-1 12 1 6M10 8v8l7-4Z"/>
        @break
      @case('pin')
        <path d="M12 22S4 14 4 9a8 8 0 1 1 16 0c0 5-8 13-8 13Z"/><circle cx="12" cy="9" r="3"/>
        @break
      @case('mission')
        <circle cx="12" cy="12" r="10"/><path d="M12 11v6m0-10v.3"/>
        @break
      @case('completed')
        <path d="m1 7 11-5 11 5-11 5ZM6 9.5 1 12l11 5 11-5-5-2.5M6 14.5 1 17l11 5 11-5-5-2.5"/>
        @break
      @case('dashboard')
      @case('login')
        <path d="M9 7V3h12v18H9v-4M1 12h14m-4-4 4 4-4 4"/>
        @break
      @case('profile')
      @case('register')
        <circle cx="12" cy="7" r="5"/><path d="M3 22q0-7 9-7t9 7Z"/>
        @break
      @case('heart')
        <path fill="currentColor" stroke="none" d="M12 22C-12 6 8-3 12 6 16-3 36 6 12 22Z"/>
        @break
      @case('arrow')
        <path d="M2 12h20m-7-7 7 7-7 7"/>
        @break
      @case('up')
        <path d="M12 22V3m-7 7 7-7 7 7"/>
    @endswitch
  </svg>
@endif
