<style>
  a:focus-visible, button:focus-visible { outline: 3px solid var(--primary-dark); outline-offset: 4px; }
  #platformMessage {
    position: relative;
    display: flex;
    direction: ltr;
    align-items: center;
    justify-content: center;
    gap: clamp(24px, 3.5vw, 60px);
    min-height: 140px;
    padding: 12px 10px;
    background: #fff;
  }
  #platformMessage p {
    margin: 0;
    font: 400 clamp(30px, 2.3vw, 36px)/2 'Amiri', 'Noto Naskh Arabic', serif;
    color: #153D28;
    letter-spacing: normal;
    text-align: center;
    text-wrap: balance;
  }
  #platformMessage .verse-leaves { width: 90px; flex: none; }
  #platformMessage .verse-pattern {
    position: absolute;
    inset: 0;
    pointer-events: none;
    color: #62a879;
    opacity: .08;
    --fade: linear-gradient(to right, black, transparent 14%, transparent 86%, black);
    -webkit-mask-image: var(--fade);
    mask-image: var(--fade);
  }
  @media (max-width: 1023px) {
    #platformMessage { min-height: 120px; }
    #platformMessage .verse-leaves { width: 72px; }
  }
  @media (max-width: 767px) {
    #platformMessage { min-height: 102px; gap: 2vw; }
    #platformMessage p { font-size: clamp(20px, 5.6vw, 30px); }
    #platformMessage .verse-leaves { width: 10vw; }
    #platformMessage .verse-pattern { --fade: linear-gradient(to right, black, transparent 10%, transparent 90%, black); }
  }
  @media (prefers-reduced-motion: no-preference) {
    #platformMessage[data-reveal] { opacity: 1; translate: none; transition: none; }
    #platformMessage[data-reveal="waiting"] > * { opacity: 0; }
    #platformMessage[data-reveal="entering"] > * {
      animation: verse-appear 1350ms cubic-bezier(.22, 1, .36, 1) both;
    }
    #platformMessage p { --verse-offset: 0 12px; }
    #platformMessage[data-reveal="entering"] .verse-leaves {
      --verse-offset: -16px 0;
      animation-duration: 1450ms;
      animation-delay: 200ms;
    }
    #platformMessage[data-reveal="entering"] .verse-leaves:last-child { --verse-offset: 16px 0; }
    #platformMessage[data-reveal="entering"] .verse-pattern { animation-duration: 1600ms; }
    @keyframes verse-appear { from { opacity: 0; translate: var(--verse-offset, none); } }
  }
  #donationCases { padding: 16px 0 40px; }
  .section-intro { margin-bottom: 26px; }
  .section-title { font-size: clamp(1.5rem, 2.2vw, 2rem); }
  .section-label { letter-spacing: 1.5px; }
  .section-divider { margin-bottom: 12px; }
  #donationCases .section-intro { margin: 0 auto 22px; }
  #donationCases .section-intro > .text-muted {
    max-width: 540px;
    margin: 0 auto;
    font-size: .9rem;
  }
  .campaigns-directory-action { margin-top: 18px; }
  .campaigns-directory-action .btn-details { padding: 12px 26px; font-size: .9rem; }
  #publishedImpact {
    --impact-photo: min(23vw, 420px);
    position: relative;
    background: #fff6e8;
    color: #374151;
    font: 700 clamp(30px, 1.8vw, 32px)/1.25 Arial, sans-serif;
    text-align: start;
  }
  #publishedImpact:lang(ar) { font-family: var(--font-main); line-height: 1.35; }
  .impact-banner-content {
    padding-block: 24px;
    padding-inline: 5.5% calc(var(--impact-photo) + 16px);
  }
  #publishedImpact h2 { font: inherit; color: #995b18; margin: 0 0 8px; letter-spacing: normal; text-transform: none; }
  #publishedImpact p { font: inherit; margin: 0 0 18px; text-wrap: balance; }
  #publishedImpact .btn-details {
    display: flex;
    align-items: center;
    width: fit-content;
    min-height: 40px;
    padding: 8px 16px;
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
    border-radius: 5px;
    border: 1px solid #198754;
    background: #198754;
    color: #fff;
    text-decoration: none;
    transition: background-color .25s, border-color .25s;
  }
  #publishedImpact .btn-details:is(:hover, :focus-visible, :active) { background: #157347; border-color: #157347; color: #fff; }
  #publishedImpact img { position: absolute; inset-inline-end: 0; bottom: 0; width: var(--impact-photo); height: 96%; object-fit: contain; object-position: right bottom; }
  [dir=rtl] #publishedImpact img { transform: scaleX(-1); }
  @media (min-width: 1500px) {
    #publishedImpact { --impact-photo: min(19vw, 420px); }
  }
  @media (min-width: 768px) and (max-width: 1199px) {
    #publishedImpact { font-size: clamp(24px, 2.55vw, 30px); --impact-photo: 29vw; }
    .impact-banner-content { padding-block: 18px; }
  }
  @media (max-width: 767px) {
    #publishedImpact { font-size: clamp(21px, 5.8vw, 27px); }
    .impact-banner-content { padding: 20px 5.5% 0; }
    #publishedImpact p { margin-bottom: 14px; }
    #publishedImpact img { position: static; display: block; width: min(80vw, 370px); height: auto; margin-top: 8px; margin-inline-start: auto; }
  }
  #donationCases .homepage-carousel-arrow { top: 50%; transform: translateY(-50%); width: 40px; height: 40px; border-radius: 50%; background: white; display: grid; place-items: center; transition: background .2s, box-shadow .2s; }
  #donationCases .homepage-carousel-arrow:enabled:hover { background: #157347; color: white; box-shadow: 0 5px 16px rgba(25, 135, 84, 0.18); }
  #donationCases .homepage-carousel-arrow:enabled:active { background: #146C43; color: white; }
  @media (prefers-reduced-motion: no-preference) {
    #donationCases .is-enhanced article[data-carousel-return]:not([hidden]) { animation: reveal-card .25s ease-out; }
    @keyframes reveal-card { from { opacity: .45; translate: 0 4px; } }
  }
  #services { padding: 38px 0 44px; background: white; }
  #services .section-title { font-size: 1.6rem; }
  .service-card { padding: 24px 22px; border: 1px solid var(--mid-gray); box-shadow: none; }
  .service-icon { width: 44px; height: 44px; border-radius: 12px; font-size: 1.15rem; margin: 0 auto 14px; }
  .service-title { font-size: 1rem; line-height: 1.6; }
  .service-desc { line-height: 1.8; }
  html, body { overflow-x: clip; }
  /* Compact cards share the same markup for initial and fetched batches. */
  #donationCases .compact-campaign { display: flex; flex-direction: column; align-self: stretch; min-width: 0; }
  #donationCases .compact-campaign .case-img-wrap { height: 144px; flex: 0 0 144px; background: linear-gradient(135deg, var(--primary), var(--navy)); }
  #donationCases .compact-campaign .case-img-wrap img { display: block; object-fit: cover; }
  #donationCases .compact-progress { position: relative; flex-shrink: 0; }
  #donationCases .compact-progress-track { height: 5px; background: var(--mid-gray); overflow: hidden; }
  #donationCases .compact-progress-track > span { display: block; height: 100%; background: var(--funding-progress); }
  #donationCases .compact-percentage { position: absolute; inset-inline-end: 10px; bottom: 11px; padding: 2px 7px; border-radius: 6px; background: var(--navy); color: white; font-size: .72rem; font-weight: 700; line-height: 1.5; }
  #donationCases .compact-campaign .case-body { display: flex; flex-direction: column; flex: 1; padding: 14px 15px 0; text-align: start; }
  #donationCases .compact-category { align-self: flex-start; max-width: 100%; padding: 3px 8px; border-radius: 6px; background: #edf6fa; color: #28536b; font-size: .68rem; line-height: 1.6; overflow-wrap: anywhere; margin-bottom: 8px; }
  #donationCases .compact-campaign .case-title { font-size: .95rem; line-height: 1.55; min-height: 3.1em; margin: 0 0 12px; overflow-wrap: anywhere; }
  #donationCases .compact-campaign .case-title a { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; color: var(--navy); }
  #donationCases .compact-finances { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 0 0 14px; }
  #donationCases .compact-finances > div { min-width: 0; }
  #donationCases .compact-finances dt { font-size: .72rem; font-weight: 400; color: #53667b; margin-bottom: 4px; }
  #donationCases .compact-finances dd { margin: 0; font-size: .86rem; line-height: 1.6; font-weight: 700; color: var(--navy); overflow-wrap: anywhere; }
  #donationCases .compact-donation { margin-top: auto; }
  #donationCases .compact-donation .btn-details { display: block; width: 100%; text-align: center; padding: 9px 10px; font-size: .82rem; }
  #donationCases .compact-donation p { margin: 0; padding: 9px 0; font-size: .78rem; line-height: 1.6; color: var(--text-muted); }
  #donationCases .compact-details { display: block; text-align: center; border-top: 1px solid var(--mid-gray); margin-top: 12px; padding: 10px 0; color: #36566f; font-size: .78rem; font-weight: 600; }
  #donationCases .compact-details:hover, #donationCases .case-title a:hover { color: var(--accent-dark); text-decoration: underline; }
  #donationCases .compact-details:focus-visible, #donationCases .case-title a:focus-visible { outline-offset: -2px; }
  @media (max-width: 1199px) {
    #donationCases .has-controls { padding-inline: 34px; }
    #donationCases .has-controls .homepage-carousel-arrow { width: 32px; height: 38px; }
    #donationCases .has-controls .cases-scroll-wrapper { container-type: inline-size; scroll-snap-type: inline mandatory; padding-inline: 0; }
    #donationCases .has-controls .case-card { scroll-snap-align: start; width: min(295px, 100cqi); flex: none; }
    #impactAreas .homepage-carousel .carousel-next {
      position: static;
      transform: none;
      display: block;
      margin: 0 auto 16px;
    }
  }
  @media (min-width: 1200px) {
    #donationCases .is-enhanced .cases-row {
      --campaign-columns: 4;
      width: 100%;
      justify-content: center;
      gap: 20px;
    }
    #donationCases .is-enhanced .case-card {
      flex: 0 0 calc((100% + 20px) / var(--campaign-columns) - 20px);
      width: auto;
      min-width: 0;
    }
    #donationCases .is-enhanced .cases-scroll-wrapper { padding-bottom: 12px; }
  }
  @media (min-width: 1800px) {
    #donationCases > .container { max-width: 1640px; }
    #donationCases .is-enhanced .cases-row { --campaign-columns: 5; }
  }
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { animation: none !important; transition: none !important; }
  }
</style>
