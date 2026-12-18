<svg aria-hidden="true" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round">
  @switch($icon)
    @case('transparency')
      <path d="M24 3Q17 8 7 10v10q0 14 17 24 17-10 17-24V10Q31 8 24 3Z"/>
      <path d="m16 23 5 5 11-11"/>
      @break
    @case('dignity')
      <path d="M26 21 18 13C12 6 21 0 26 7c5-7 14-1 8 6Z"/>
      <path d="M3 28v14l10-3 9 2q5 1 8-1l14-9c4-2 1-7-3-5l-10 5M3 28c6 0 9-5 16-3l10 3c4 1 3 6-1 6h-7"/>
      @break
    @case('community')
      <circle cx="24" cy="13" r="8"/>
      <path d="M11 41v-5a13 13 0 0 1 26 0v5ZM15 14a6 6 0 1 0 0 7m18-7a6 6 0 1 1 0 7M11 38H2v-4a10 10 0 0 1 14-9m21 13h9v-4a10 10 0 0 0-14-9"/>
      @break
    @case('impact')
      <path d="M24 40V25Q25 6 46 6q-2 20-18 16M24 31Q24 11 2 11q3 17 18 15M24 27q2-6 9-10m-10 11-8-8M10 44l14-4 14 4"/>
      @break
  @endswitch
</svg>
