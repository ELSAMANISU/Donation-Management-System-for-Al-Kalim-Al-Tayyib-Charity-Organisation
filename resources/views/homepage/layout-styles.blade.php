<style>
  a:focus-visible, button:focus-visible { outline: 3px solid var(--primary-dark); outline-offset: 4px; }
  #heroCarousel { background: var(--navy); }
  #heroCarousel .carousel-item img { object-position: center; filter: brightness(.72); }
  #heroCarousel .carousel-item:first-child img { object-position: center 42%; }
  @media (min-width: 992px) {
    #heroCarousel .hero-content { padding-block-start: 7.5rem; }
  }
  .hero-overlay { background: linear-gradient(100deg, rgba(13,43,69,.88), rgba(13,43,69,.42) 65%, rgba(13,43,69,.2)); }
  html[dir="rtl"] .hero-overlay { background: linear-gradient(260deg, rgba(13,43,69,.88), rgba(13,43,69,.42) 65%, rgba(13,43,69,.2)); }
  .hero-content { padding: 28px 12% 48px; }
  .hero-badge { margin-bottom: 12px; padding: 5px 16px; font-size: .72rem; }
  .hero-title { font-size: clamp(1.8rem, 2.6vw, 2.65rem); line-height: 1.35; margin-bottom: 12px; max-width: 840px; }
  .hero-subtitle { font-size: 1rem; line-height: 1.75; margin-bottom: 20px; max-width: 650px; font-weight: 400; color: rgba(255,255,255,.94); }
  .btn-hero { padding: 11px 28px; font-size: .88rem; }
  .hero-playback { position: absolute; z-index: 3; bottom: 16px; inset-inline-end: 24px; padding: 7px 12px; border: 1px solid rgba(255,255,255,.65); border-radius: 8px; background: var(--navy); color: white; font: 600 .75rem var(--font-main); }
  .hero-playback[hidden] { display: none; }
  #heroCarousel .carousel-control-prev, #heroCarousel .carousel-control-next { width: 8%; }
  #platformMessage { padding: 23px 20px; text-align: center; background: white; }
  #platformMessage p { margin: 0; color: var(--navy); font-weight: 600; font-size: clamp(1rem, 1.3vw, 1.25rem); }
  #platformMessage p::before { content: ''; display: inline-block; width: 24px; height: 3px; border-radius: 3px; margin-inline-end: 14px; background: var(--accent); vertical-align: middle; }
  #donationCases { padding: 34px 0 40px; }
  .section-intro { margin-bottom: 26px; }
  .section-title { font-size: clamp(1.5rem, 2.2vw, 2rem); }
  .section-label { letter-spacing: 1.5px; }
  .section-divider { margin-bottom: 12px; }
  #donationCases .section-intro, #impactAreas .section-intro { margin: 0 auto 22px; }
  #donationCases .section-intro > .text-muted, #impactAreas .section-intro > .text-muted {
    max-width: 540px;
    margin: 0 auto;
    font-size: .9rem;
  }
  .campaigns-directory-action { margin-top: 18px; }
  .campaigns-directory-action .btn-details { padding: 12px 26px; font-size: .9rem; }
  #publishedImpact { padding: 42px 0; background: radial-gradient(ellipse at 90% 130%, rgba(99,193,231,.25), transparent 60%), linear-gradient(110deg, var(--navy), var(--navy-light)); color: white; border-block: 1px solid var(--navy-light); }
  .impact-banner-content { display: flex; align-items: center; justify-content: space-between; gap: 30px; }
  #publishedImpact .section-label { color: var(--primary); margin-bottom: 8px; }
  #publishedImpact h2 { font-size: clamp(1.5rem, 2.2vw, 2rem); margin-bottom: 12px; }
  #publishedImpact p:last-child { margin: 0; color: #dae9f3; line-height: 1.8; }
  #publishedImpact .btn-details { flex-shrink: 0; padding: 13px 24px; font-size: .9rem; }
  #impactAreas { padding: 44px 0; }
  #statistics { padding: 32px 0; background: var(--light-gray); border-block: 1px solid var(--mid-gray); }
  #statistics::before { display: none; }
  #statistics .section-label, #statistics .section-title, #statistics .section-intro p { color: var(--navy) !important; }
  #statistics .section-title { font-size: 1.5rem; }
  #statistics .section-intro { max-width: 900px; margin-inline: auto; margin-bottom: 12px; }
  #statistics .section-intro p { font-size: .8rem; line-height: 1.7; margin-bottom: 8px; }
  #statistics .stat-item { padding: 12px; }
  #statistics .stat-icon { font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 8px; }
  #statistics .stat-number { font-size: clamp(1.4rem, 2.4vw, 2rem); line-height: 1.3; color: var(--navy); text-shadow: none; }
  #statistics .stat-label { color: #40566a; font-size: .82rem; }
  #services { padding: 38px 0 44px; background: white; }
  #services .section-title { font-size: 1.6rem; }
  .service-card { padding: 24px 22px; border: 1px solid var(--mid-gray); box-shadow: none; }
  .service-icon { width: 44px; height: 44px; border-radius: 12px; font-size: 1.15rem; margin: 0 auto 14px; }
  .service-title { font-size: 1rem; line-height: 1.6; }
  .service-desc { line-height: 1.8; }
  footer { padding-top: 40px; text-align: start; }
  .footer-about { max-width: 40ch; }
  .footer-heading::after { left: auto; inset-inline-start: 0; }
  .footer-bottom { margin-top: 28px; }
  /* Compact cards share the same markup for initial and fetched batches. */
  #donationCases .compact-campaign { display: flex; flex-direction: column; align-self: stretch; min-width: 0; }
  #donationCases .compact-campaign .case-img-wrap { height: 144px; flex: 0 0 144px; background: linear-gradient(135deg, var(--primary), var(--navy)); }
  #donationCases .compact-campaign .case-img-wrap img { display: block; object-fit: cover; }
  #donationCases .compact-progress { position: relative; flex-shrink: 0; }
  #donationCases .compact-progress-track { height: 5px; background: var(--mid-gray); overflow: hidden; }
  #donationCases .compact-progress-track > span { display: block; height: 100%; background: var(--accent); }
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
  /* Content remains visible if animation or any unrelated script fails. */
  .fade-up { opacity: 1; transform: none; }
  @media (max-width: 1199px) {
    #impactAreas .homepage-carousel .carousel-next {
      position: static;
      transform: none;
      display: block;
      margin: 0 auto 16px;
    }
  }
  @media (width > 480px) {
    #impactAreas .impact-grid {
      --category-columns: 2;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    #impactAreas .impact-grid > [data-carousel-item] {
      flex: 0 0 calc((100% + 20px) / var(--category-columns) - 20px);
      min-width: 0;
    }
  }
  @media (min-width: 992px) {
    #impactAreas .impact-grid { --category-columns: 3; }
  }
  @media (min-width: 1200px) {
    #impactAreas .impact-grid { --category-columns: 4; }
    #impactAreas .impact-tile { aspect-ratio: 4 / 3; }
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
  @media (max-width: 991px) {
    .hero-content { padding-inline: 12%; }
    .hero-title { font-size: 1.9rem; }
    .hero-subtitle { font-size: .9rem; }
    .impact-banner-content { flex-wrap: wrap; }
  }
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { animation: none !important; transition: none !important; }
  }
</style>
