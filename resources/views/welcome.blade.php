<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" id="htmlRoot">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</title>

  <!-- ═══════════════════════════════════════════════
       BOOTSTRAP 5.3 — loaded dynamically via JS
       (LTR default; JS swaps to RTL build when Arabic)
  ═══════════════════════════════════════════════ -->
  <link id="bootstrapCSS"
        rel="stylesheet"
        href="{{ $locale === 'ar' ? 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css' : 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' }}"/>

  <!-- FONT AWESOME 6 -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

  <!-- GOOGLE FONTS: Montserrat (EN) + Cairo + Amiri (AR) -->
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;600;700;900&family=Montserrat:wght@300;400;600;700;900&display=swap"
        rel="stylesheet"/>

  <style>
    /* ╔══════════════════════════════════════╗
       ║         CSS CUSTOM PROPERTIES        ║
       ╚══════════════════════════════════════╝ */
    :root {
      --primary:       #63C1E7;
      --primary-dark:  #3a9dc7;
      --accent:        #F27C31;
      --accent-dark:   #d4611a;
      --navy:          #0d2b45;
      --navy-light:    #163d60;
      --light-gray:    #f5f7fa;
      --mid-gray:      #e2e8f0;
      --text-dark:     #1a2533;
      --text-muted:    #6b7a90;
      --white:         #ffffff;

      /* Typography — swapped by JS */
      --font-main:    'Montserrat', sans-serif;
      --font-display: 'Montserrat', sans-serif;
    }

    /* Arabic font override — applied to <html> when lang=ar */
    html[lang="ar"] {
      --font-main:    'Cairo', sans-serif;
      --font-display: 'Amiri', serif;
    }

    /* ╔══════════════════════════════════════╗
       ║              GLOBAL RESET            ║
       ╚══════════════════════════════════════╝ */
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-main);
      color: var(--text-dark);
      background: var(--white);
      overflow-x: hidden;
      transition: font-family 0.3s;
    }
    h1,h2,h3,h4,h5,h6 { font-family: var(--font-main); font-weight: 700; }
    a { text-decoration: none; }

    /* Smooth language transition */
    body * { transition: font-family 0.2s; }

    /* ╔══════════════════════════════════════╗
       ║           LANGUAGE SWITCHER          ║
       ╚══════════════════════════════════════╝ */
    .lang-switcher {
      display: flex;
      align-items: center;
      background: rgba(255,255,255,0.12);
      border-radius: 100px;
      padding: 3px;
      border: 1px solid rgba(255,255,255,0.25);
      backdrop-filter: blur(6px);
      transition: background 0.4s;
      gap: 2px;
    }
    #mainNav.scrolled .lang-switcher {
      background: rgba(13,43,69,0.08);
      border-color: var(--mid-gray);
    }
    .lang-btn {
      background: transparent;
      border: none;
      color: rgba(255,255,255,0.75);
      font-family: var(--font-main);
      font-size: 0.78rem;
      font-weight: 700;
      padding: 5px 13px;
      border-radius: 100px;
      cursor: pointer;
      transition: all 0.25s;
      letter-spacing: 0.5px;
    }
    #mainNav.scrolled .lang-btn { color: var(--text-muted); }
    .lang-btn.active {
      background: var(--accent);
      color: var(--white) !important;
      box-shadow: 0 2px 10px rgba(242,124,49,0.4);
    }

    /* ╔══════════════════════════════════════╗
       ║              NAVBAR                  ║
       ╚══════════════════════════════════════╝ */
    #mainNav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 1050;
      transition: background 0.4s ease, box-shadow 0.4s ease, padding 0.4s ease;
      padding: 16px 0;
    }
    #mainNav.scrolled {
      background: rgba(255,255,255,0.97) !important;
      box-shadow: 0 2px 28px rgba(0,0,0,0.08);
      padding: 10px 0;
    }
    .navbar-brand { max-width: min(42vw, 250px); white-space: normal; }
    .navbar-brand .brand-main {
      font-family: var(--font-display);
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--white);
      line-height: 1.2;
      transition: color 0.4s;
      display: block;
    }
    .navbar-brand .brand-sub {
      font-size: 0.65rem;
      color: var(--primary);
      display: block;
      letter-spacing: 1.5px;
      font-weight: 600;
      text-transform: uppercase;
    }
    #mainNav.scrolled .brand-main { color: var(--navy); }
    #mainNav .nav-link {
      color: rgba(255,255,255,0.9) !important;
      font-weight: 600;
      font-size: 0.88rem;
      padding: 6px 13px !important;
      border-radius: 7px;
      transition: all 0.25s;
    }
    #mainNav.scrolled .nav-link { color: var(--navy) !important; }
    #mainNav .nav-link:hover {
      color: var(--accent) !important;
      background: rgba(242,124,49,0.08);
    }
    .btn-donate-nav {
      background: var(--accent) !important;
      color: var(--white) !important;
      border-radius: 9px;
      padding: 8px 22px !important;
      font-weight: 700;
      font-size: 0.88rem;
      box-shadow: 0 4px 18px rgba(242,124,49,0.38);
      transition: all 0.25s !important;
    }
    .btn-donate-nav:hover {
      background: var(--accent-dark) !important;
      transform: translateY(-2px);
      box-shadow: 0 7px 24px rgba(242,124,49,0.48) !important;
    }
    #mainNav .navbar-toggler { border: none; outline: none; box-shadow: none; }
    #mainNav .navbar-toggler-icon { filter: invert(1) brightness(2); }
    #mainNav.scrolled .navbar-toggler-icon { filter: none; }

    /* ╔══════════════════════════════════════╗
       ║          USER AUTH MENU              ║
       ╚══════════════════════════════════════╝ */
    .btn-user-menu {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.12);
      border: 1px solid rgba(255,255,255,0.25);
      border-radius: 100px;
      padding: 6px 14px 6px 6px;
      color: var(--white);
      font-family: var(--font-main);
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.25s;
      backdrop-filter: blur(6px);
    }
    #mainNav.scrolled .btn-user-menu {
      background: rgba(13,43,69,0.08);
      border-color: var(--mid-gray);
      color: var(--navy);
    }
    .btn-user-menu:hover {
      background: rgba(242,124,49,0.15);
      border-color: var(--accent);
      color: var(--accent);
    }
    .btn-user-menu .user-avatar {
      width: 30px;
      height: 30px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--white);
      flex-shrink: 0;
    }
    .btn-user-menu .user-name-label {
      max-width: 110px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .btn-user-menu .hamburger-lines {
      display: flex;
      flex-direction: column;
      gap: 3px;
      margin-left: 4px;
    }
    .btn-user-menu .hamburger-lines span {
      display: block;
      width: 16px;
      height: 2px;
      background: currentColor;
      border-radius: 2px;
    }

    /* ╔══════════════════════════════════════╗
       ║         SLIDE-OUT SIDEBAR            ║
       ╚══════════════════════════════════════╝ */
    #userSidebar {
      width: 290px;
      background: var(--navy);
      border-right: none;
      z-index: 1055;
    }
    html[dir="rtl"] #userSidebar {
      border-left: none;
    }
    .sidebar-header {
      background: var(--navy-light);
      padding: 28px 22px 22px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      position: relative;
    }
    .sidebar-avatar {
      width: 54px;
      height: 54px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--white);
      margin-bottom: 12px;
    }
    .sidebar-user-name {
      font-family: var(--font-main);
      font-weight: 700;
      font-size: 1rem;
      color: var(--white);
      margin-bottom: 3px;
      line-height: 1.3;
    }
    .sidebar-user-email {
      font-size: 0.76rem;
      color: rgba(255,255,255,0.45);
      font-family: var(--font-main);
      word-break: break-all;
    }
    .sidebar-close-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: rgba(255,255,255,0.7);
      font-size: 0.75rem;
      cursor: pointer;
      transition: all 0.2s;
    }
    html[dir="rtl"] .sidebar-close-btn { right: auto; left: 14px; }
    .sidebar-close-btn:hover {
      background: rgba(242,124,49,0.25);
      border-color: var(--accent);
      color: var(--white);
    }
    .sidebar-nav-list {
      list-style: none;
      padding: 10px 0;
      margin: 0;
    }
    .sidebar-nav-list li a {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 24px;
      color: rgba(255,255,255,0.78);
      font-family: var(--font-main);
      font-weight: 600;
      font-size: 0.92rem;
      transition: all 0.2s;
      border-left: 3px solid transparent;
      text-decoration: none;
    }
    html[dir="rtl"] .sidebar-nav-list li a {
      border-left: none;
      border-right: 3px solid transparent;
    }
    .sidebar-nav-list li a:hover {
      background: rgba(99,193,231,0.1);
      color: var(--primary);
      border-left-color: var(--primary);
    }
    html[dir="rtl"] .sidebar-nav-list li a:hover {
      border-left-color: transparent;
      border-right-color: var(--primary);
    }
    .sidebar-nav-list li a i {
      width: 20px;
      text-align: center;
      font-size: 0.95rem;
      opacity: 0.85;
      flex-shrink: 0;
    }
    .sidebar-divider {
      border: none;
      border-top: 1px solid rgba(255,255,255,0.1);
      margin: 6px 20px;
    }
    .sidebar-logout-item a {
      color: rgba(242,124,49,0.85) !important;
    }
    .sidebar-logout-item a:hover {
      background: rgba(242,124,49,0.1) !important;
      color: var(--accent) !important;
      border-left-color: var(--accent) !important;
    }
    html[dir="rtl"] .sidebar-logout-item a:hover {
      border-right-color: var(--accent) !important;
    }

    /* ╔══════════════════════════════════════╗
       ║            HERO SLIDER               ║
       ╚══════════════════════════════════════╝ */
    #heroCarousel { height: clamp(360px, 44vh, 480px); }
    #heroCarousel .carousel-item {
      height: clamp(360px, 44vh, 480px);
    }
    #heroCarousel .carousel-item img {
      width: 100%; height: 100%;
      object-fit: cover;
      object-position: center;
      filter: brightness(0.5);
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(140deg,
        rgba(13,43,69,0.6) 0%,
        rgba(99,193,231,0.15) 100%);
    }
    .hero-content {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px 24px;
    }
    .hero-badge {
      display: inline-block;
      background: rgba(99,193,231,0.18);
      border: 1px solid rgba(99,193,231,0.45);
      color: #a8dff5;
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      padding: 6px 22px;
      border-radius: 100px;
      margin-bottom: 18px;
      backdrop-filter: blur(6px);
    }
    html[lang="ar"] .hero-badge { letter-spacing: 0; text-transform: none; font-size: 0.85rem; }
    .hero-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 5vw, 3.7rem);
      color: var(--white);
      font-weight: 700;
      line-height: 1.42;
      text-shadow: 0 2px 22px rgba(0,0,0,0.3);
      margin-bottom: 14px;
      max-width: 820px;
    }
    .hero-subtitle {
      font-size: clamp(0.95rem, 2.2vw, 1.18rem);
      color: rgba(255,255,255,0.8);
      margin-bottom: 36px;
      max-width: 580px;
      font-weight: 300;
      line-height: 1.7;
    }
    .btn-hero {
      background: var(--accent);
      color: var(--white);
      font-family: var(--font-main);
      font-weight: 700;
      font-size: 1rem;
      padding: 14px 46px;
      border-radius: 12px;
      border: none;
      box-shadow: 0 6px 28px rgba(242,124,49,0.45);
      cursor: pointer;
      transition: all 0.3s;
    }
    .btn-hero:hover {
      background: var(--accent-dark);
      transform: translateY(-3px);
      box-shadow: 0 10px 36px rgba(242,124,49,0.55);
    }
    .carousel-indicators [data-bs-target] {
      width: 10px; height: 10px;
      border-radius: 50%;
      background: rgba(255,255,255,0.45);
      border: none;
      margin: 0 5px;
      transition: all 0.3s;
    }
    .carousel-indicators .active {
      background: var(--accent);
      width: 28px;
      border-radius: 6px;
    }
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(255,255,255,0.12);
      border-radius: 50%;
      padding: 22px;
      backdrop-filter: blur(4px);
    }

    /* ╔══════════════════════════════════════╗
       ║           SECTION COMMON             ║
       ╚══════════════════════════════════════╝ */
    .section-label {
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--primary-dark);
      text-transform: uppercase;
      margin-bottom: 6px;
    }
    html[lang="ar"] .section-label { letter-spacing: 0; font-size: 0.82rem; }
    .section-title {
      font-size: clamp(1.6rem, 3vw, 2.3rem);
      font-weight: 900;
      color: var(--navy);
      margin-bottom: 6px;
    }
    .section-divider {
      width: 52px; height: 4px;
      background: linear-gradient(90deg, var(--accent), var(--primary));
      border-radius: 4px;
      margin: 0 auto 14px;
    }

    /* ╔══════════════════════════════════════╗
       ║          DONATION CASES              ║
       ╚══════════════════════════════════════╝ */
    #donationCases {
      background: var(--light-gray);
      padding: 80px 0;
    }
    .cases-scroll-wrapper {
      overflow-x: auto;
      padding: 10px 4px 22px;
      scrollbar-width: thin;
      scrollbar-color: var(--primary) var(--mid-gray);
    }
    .cases-scroll-wrapper::-webkit-scrollbar { height: 5px; }
    .cases-scroll-wrapper::-webkit-scrollbar-thumb {
      background: var(--primary); border-radius: 4px;
    }
    .cases-row { display: flex; gap: 22px; width: max-content; }

    .case-card {
      background: var(--white);
      border-radius: 18px;
      overflow: hidden;
      width: 295px;
      flex-shrink: 0;
      box-shadow: 0 4px 24px rgba(0,0,0,0.07);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .case-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 14px 40px rgba(0,0,0,0.12);
    }
    .case-img-wrap {
      display: block;
      position: relative;
      height: 178px;
      overflow: hidden;
    }
    .case-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.5s;
    }
    .case-card:hover .case-img-wrap img { transform: scale(1.06); }
    .case-icon-badge {
      position: absolute;
      bottom: -20px;
      right: 18px;
      width: 44px; height: 44px;
      background: var(--accent);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: var(--white);
      font-size: 1.05rem;
      box-shadow: 0 4px 14px rgba(242,124,49,0.42);
      z-index: 2;
    }
    html[dir="ltr"] .case-icon-badge { right: auto; left: 18px; }
    .case-tag {
      position: absolute;
      top: 12px; right: 12px;
      background: var(--primary);
      color: var(--white);
      font-size: 0.7rem;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 100px;
      letter-spacing: 0.5px;
    }
    html[dir="ltr"] .case-tag { right: auto; left: 12px; }
    .case-body { padding: 30px 18px 18px; }
    .case-title { font-size: 0.97rem; font-weight: 700; color: var(--navy); margin-bottom: 10px; }
    .case-progress-label, #donationCases .progress-label {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.73rem;
      color: var(--text-muted);
      margin-bottom: 5px;
    }
    .case-progress-label .pct, #donationCases .progress-label > span:last-child { color: var(--accent); font-weight: 700; white-space: nowrap; }
    #donationCases .case-body > p[role="status"] { color: var(--text-muted); font-size: 0.8rem; margin-bottom: 14px; text-align: start; }
    #donationCases .case-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .progress {
      height: 7px;
      border-radius: 10px;
      background: var(--mid-gray);
      margin-bottom: 13px;
      overflow: visible;
    }
    .progress-bar {
      background: linear-gradient(90deg, var(--accent), #f5a55a);
      border-radius: 10px;
      position: relative;
      transition: width 1.2s ease;
    }
    .progress-bar::after {
      content: '';
      position: absolute;
      left: -5px; top: 50%;
      transform: translateY(-50%);
      width: 14px; height: 14px;
      background: var(--accent);
      border-radius: 50%;
      border: 2px solid var(--white);
      box-shadow: 0 0 0 3px rgba(242,124,49,0.22);
    }
    html[dir="ltr"] .progress-bar::after { left: auto; right: -5px; }
    .case-meta {
      display: flex;
      gap: 10px;
      font-size: 0.73rem;
      color: var(--text-muted);
      margin-bottom: 14px;
      flex-wrap: wrap;
    }
    .case-meta span { display: flex; align-items: center; gap: 4px; }
    .case-meta strong { color: var(--navy); font-weight: 700; }
    .btn-details, .btn-case {
      display: inline-block;
      background: var(--accent);
      color: var(--white);
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-family: var(--font-main);
      font-weight: 700;
      font-size: 0.8rem;
      cursor: pointer;
      transition: all 0.25s;
      white-space: nowrap;
    }
    .btn-case:hover { background: var(--accent-dark); transform: scale(1.04); }

    /* ╔══════════════════════════════════════╗
       ║          IMPACT AREAS GRID           ║
       ╚══════════════════════════════════════╝ */
    #impactAreas { padding: 80px 0; background: var(--white); }
    .impact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(275px, 1fr));
      gap: 20px;
    }
    .impact-tile {
      position: relative;
      border-radius: 18px;
      overflow: hidden;
      aspect-ratio: 1/1;
      background: linear-gradient(135deg, var(--primary), var(--navy));
      cursor: pointer;
      box-shadow: 0 4px 22px rgba(0,0,0,0.1);
    }
    .impact-tile img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.6s;
    }
    .impact-tile:hover img { transform: scale(1.08); }
    .impact-tile-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(160deg,
        rgba(99,193,231,0.68) 0%,
        rgba(13,43,69,0.68) 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      transition: background 0.35s;
    }
    .impact-tile:hover .impact-tile-overlay {
      background: linear-gradient(160deg,
        rgba(99,193,231,0.82) 0%,
        rgba(13,43,69,0.8) 100%);
    }
    .impact-tile-title {
      font-size: 1.15rem; font-weight: 800;
      color: var(--white); margin-bottom: 7px; text-align: center;
    }
    .impact-tile-desc {
      font-size: 0.8rem;
      color: rgba(255,255,255,0.85);
      text-align: center; line-height: 1.6;
    }

    /* ╔══════════════════════════════════════╗
       ║              SERVICES                ║
       ╚══════════════════════════════════════╝ */
    #services { background: var(--light-gray); padding: 80px 0; }
    .service-card {
      background: var(--white);
      border-radius: 16px;
      padding: 36px 22px;
      text-align: center;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      border: 1.5px solid transparent;
      transition: all 0.3s;
      height: 100%;
    }
    .service-card:hover {
      border-color: var(--primary);
      transform: translateY(-5px);
      box-shadow: 0 10px 32px rgba(99,193,231,0.18);
    }
    .service-icon {
      width: 68px; height: 68px;
      border-radius: 18px;
      background: linear-gradient(135deg, rgba(99,193,231,0.12), rgba(99,193,231,0.22));
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 18px;
      font-size: 1.75rem;
      color: var(--primary-dark);
      transition: all 0.3s;
    }
    .service-card:hover .service-icon {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: var(--white);
    }
    .service-title { font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 9px; }
    .service-desc { font-size: 0.83rem; color: var(--text-muted); line-height: 1.72; }
    .service-link {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: 0.8rem; font-weight: 700;
      color: var(--accent); margin-top: 14px;
      transition: gap 0.2s;
    }
    .service-link:hover { gap: 10px; color: var(--accent-dark); }

    /* ╔══════════════════════════════════════╗
       ║            STATISTICS                ║
       ╚══════════════════════════════════════╝ */
    #statistics {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      padding: 80px 0;
      position: relative;
      overflow: hidden;
    }
    #statistics::before {
      content: '';
      position: absolute;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: rgba(255,255,255,0.05);
      top: -200px; left: -200px;
      pointer-events: none;
    }
    .stat-item { text-align: center; padding: 18px; }
    .stat-icon { font-size: 1.8rem; color: rgba(255,255,255,0.3); margin-bottom: 10px; }
    .stat-number {
      font-size: clamp(2.4rem, 5vw, 3.8rem);
      font-weight: 900;
      color: var(--accent);
      line-height: 1;
      margin-bottom: 8px;
      text-shadow: 0 2px 10px rgba(0,0,0,0.12);
    }
    .stat-label { font-size: 0.95rem; color: rgba(255,255,255,0.88); font-weight: 600; }



    /* ╔══════════════════════════════════════╗
       ║               FOOTER                 ║
       ╚══════════════════════════════════════╝ */
    footer {
      background: var(--navy);
      color: rgba(255,255,255,0.7);
      padding: 60px 0 0;
    }
    .footer-brand-main {
      font-family: var(--font-display);
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--white);
    }
    .footer-brand-sub {
      font-size: 0.65rem;
      color: var(--primary);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 600;
    }
    .footer-about {
      font-size: 0.84rem;
      line-height: 1.82;
      color: rgba(255,255,255,0.55);
      margin-top: 12px;
      max-width: 300px;
    }
    .footer-heading {
      color: var(--white);
      font-weight: 700;
      font-size: 0.98rem;
      margin-bottom: 16px;
      position: relative;
      padding-bottom: 10px;
    }
    .footer-heading::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0;
      width: 34px; height: 3px;
      background: var(--accent);
      border-radius: 2px;
    }
    html[dir="rtl"] .footer-heading::after { left: auto; right: 0; }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 9px; }
    .footer-links a {
      color: rgba(255,255,255,0.55);
      font-size: 0.86rem;
      display: flex; align-items: center; gap: 8px;
      transition: color 0.25s, gap 0.25s;
    }
    .footer-links a:hover { color: var(--primary); gap: 12px; }
    .footer-links a i { color: var(--accent); font-size: 0.65rem; }
    .footer-contact-item {
      display: flex; align-items: flex-start; gap: 11px;
      margin-bottom: 13px;
      font-size: 0.84rem;
      color: rgba(255,255,255,0.55);
    }
    .footer-contact-item i { color: var(--primary); margin-top: 2px; flex-shrink: 0; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 18px 0;
      margin-top: 48px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .footer-bottom p { margin: 0; font-size: 0.78rem; color: rgba(255,255,255,0.4); }
    .footer-bottom a { color: var(--primary); }

    /* ╔══════════════════════════════════════╗
       ║           BACK TO TOP BTN            ║
       ╚══════════════════════════════════════╝ */
    #backToTop {
      position: fixed;
      bottom: 28px; left: 28px;
      width: 46px; height: 46px;
      background: var(--accent);
      color: var(--white);
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      cursor: pointer;
      box-shadow: 0 4px 18px rgba(242,124,49,0.42);
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s;
      z-index: 999;
    }
    #backToTop.visible { opacity: 1; pointer-events: all; }
    #backToTop:hover { background: var(--accent-dark); transform: translateY(-3px); }

    /* ╔══════════════════════════════════════╗
       ║         SCROLL ANIMATIONS            ║
       ╚══════════════════════════════════════╝ */
    .fade-up {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.65s ease, transform 0.65s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }
    .delay-1 { transition-delay: 0.1s; }
    .delay-2 { transition-delay: 0.2s; }
    .delay-3 { transition-delay: 0.3s; }
    .delay-4 { transition-delay: 0.4s; }
    .delay-5 { transition-delay: 0.5s; }
    .delay-6 { transition-delay: 0.6s; }

    /* ╔══════════════════════════════════════╗
       ║           RESPONSIVE                 ║
       ╚══════════════════════════════════════╝ */
    @media (max-width: 767px) {
      .impact-grid { grid-template-columns: 1fr 1fr; }
      .footer-bottom { flex-direction: column; text-align: center; }
      .footer-about { max-width: 100%; }
      .footer-heading::after { display: none; }
    }
    @media (max-width: 480px) {
      .impact-grid { grid-template-columns: 1fr; }
      .case-card { width: 268px; }
    }
    #impactAreas .delay-7 { transition-delay: 0.7s; }
    #impactAreas .delay-8 { transition-delay: 0.8s; }
    /* Desktop homepage carousels; unenhanced content keeps its existing layout. */
    #impactAreas .homepage-carousel, #donationCases .homepage-carousel { position: relative; min-width: 0; }
    #impactAreas [hidden], #donationCases [hidden] { display: none !important; }
    #impactAreas .homepage-carousel-arrow, #donationCases .homepage-carousel-arrow {
      position: absolute; top: 45%; width: 36px; height: 44px; z-index: 2;
      border: 0; border-radius: 12px; background: var(--primary); color: var(--navy);
      font-size: 30px; line-height: 1; box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    #impactAreas .carousel-previous, #donationCases .carousel-previous { inset-inline-start: 0; }
    #impactAreas .carousel-next, #donationCases .carousel-next { inset-inline-end: 0; }
    #impactAreas .homepage-carousel-arrow:disabled, #donationCases .homepage-carousel-arrow:disabled { opacity: 0.4; cursor: default; }
    #impactAreas .homepage-carousel-arrow:focus-visible, #donationCases .homepage-carousel-arrow:focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
    #donationCases .homepage-carousel-progress { display: block; width: 140px; height: 6px; margin: 12px auto 0; accent-color: var(--primary); }
    #impactAreas .homepage-carousel-status, #donationCases .homepage-carousel-status { text-align: center; color: var(--text-muted); font-size: 0.85rem; }
    #donationCases .homepage-carousel-position { text-align: center; font-size: 0.8rem; color: var(--text-muted); margin: 8px 0 0; }
    @media (min-width: 1200px) {
      #impactAreas .has-controls, #donationCases .has-controls { padding-inline: 48px; }
      #impactAreas .is-enhanced .impact-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
      #donationCases .is-enhanced .cases-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); width: 100%; }
      #donationCases .is-enhanced .case-card { width: 100%; max-width: 295px; min-width: 0; }
      #donationCases .is-enhanced .case-body { overflow-wrap: anywhere; }
    }
  </style>
  @include('homepage.layout-styles')
  <noscript><style>#impactAreas .fade-up, #donationCases .fade-up { opacity: 1; transform: none; }</style></noscript>
</head>

<body>

<!-- ═══════════════════════════════════════
     SECTION: NAVBAR
═══════════════════════════════════════ -->
<nav id="mainNav" class="navbar navbar-expand-lg">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="{{ route('home.localized', ['locale' => $locale]) }}">
      <span class="brand-main" data-en="Al-Kalim Al-Tayyib Donation Platform" data-ar="جمعية الكلم الطيب الخيرية">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</span>
      <span class="brand-sub" data-en="For Good &amp; Giving" data-ar="للخير والعطاء">{{ $locale === 'ar' ? 'للخير والعطاء' : 'For Good & Giving' }}</span>
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="{{ $locale === 'ar' ? 'قائمة التنقل' : 'Toggle navigation' }}">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav Links -->
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home.localized', ['locale' => $locale]) }}"
             data-en="Home" data-ar="الرئيسية">{{ $locale === 'ar' ? 'الرئيسية' : 'Home' }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#donationCases"
             data-en="Donation Cases" data-ar="حالات التبرع">{{ $locale === 'ar' ? 'حالات التبرع' : 'Donation Cases' }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#services"
             data-en="How the Platform Works" data-ar="كيف تعمل المنصة؟">{{ $locale === 'ar' ? 'كيف تعمل المنصة؟' : 'How the Platform Works' }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#impactAreas"
             data-en="Campaign categories" data-ar="فئات الحملات">{{ $locale === 'ar' ? 'فئات الحملات' : 'Campaign categories' }}</a>
        </li>
        @guest
        <li class="nav-item">
          <a class="nav-link" href="{{ route('login') }}"
             data-en="Login" data-ar="تسجيل الدخول">{{ $locale === 'ar' ? 'تسجيل الدخول' : 'Login' }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('register') }}"
             data-en="Register" data-ar="إنشاء حساب">{{ $locale === 'ar' ? 'إنشاء حساب' : 'Register' }}</a>
        </li>
        @endguest
      </ul>

      <!-- Right Controls -->
      <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
        <!-- Language Switcher -->
        <div class="lang-switcher">
          <button class="lang-btn active" id="btnEN" onclick="setLang('en')">EN</button>
          <button class="lang-btn" id="btnAR" onclick="setLang('ar')">عر</button>
        </div>
        @auth
        <!-- Authenticated User Menu Trigger -->
        <button class="btn-user-menu" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#userSidebar"
                aria-controls="userSidebar">
          <span class="user-avatar">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
          <span class="user-name-label">{{ Auth::user()->name }}</span>
          <span class="hamburger-lines">
            <span></span><span></span><span></span>
          </span>
        </button>
        @endauth
        <!-- Donate Button -->
        <a href="#donationCases"
           class="nav-link btn-donate-nav"
           data-en="Donate Now ♥" data-ar="تبرع الآن ♥">Donate Now ♥</a>
      </div>
    </div>
  </div>
</nav>

@auth
<!-- ═══════════════════════════════════════
     USER SIDEBAR (authenticated users)
═══════════════════════════════════════ -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="userSidebar" aria-labelledby="userSidebarLabel">
  <!-- Sidebar Header -->
  <div class="sidebar-header">
    <div class="sidebar-avatar">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
    <div class="sidebar-user-name" id="userSidebarLabel">{{ Auth::user()->name }}</div>
    <div class="sidebar-user-email">{{ Auth::user()->email }}</div>
    <button type="button" class="sidebar-close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <!-- Sidebar Navigation -->
  <ul class="sidebar-nav-list">
    <li>
      <a href="{{ route('donations.index', ['locale'=>$locale]) }}"><i class="fa-solid fa-heart"></i><span data-en="My Donations" data-ar="تبرعاتي">My Donations</span>
      </a>
    </li>
    @can('viewAny', \App\Models\HelpApplication::class)
    <li>
      <a href="{{ route('help-applications.index') }}">
        <i class="fas fa-paper-plane"></i>
        <span data-en="My Help Application" data-ar="طلب المساعدة الخاص بي">My Help Application</span>
      </a>
    </li>
    @endcan
    <li>
      <a href="{{ route('profile.edit') }}">
        <i class="fas fa-user-circle"></i>
        <span data-en="Profile" data-ar="الملف الشخصي">Profile</span>
      </a>
    </li>
    <li><hr class="sidebar-divider"></li>
    <li class="sidebar-logout-item">
      <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form">
        @csrf
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i>
          <span data-en="Logout" data-ar="تسجيل الخروج">Logout</span>
        </a>
      </form>
    </li>
  </ul>
</div>
@endauth

<!-- ═══════════════════════════════════════
     SECTION: HERO SLIDER
═══════════════════════════════════════ -->
<div id="heroCarousel" class="carousel slide" data-bs-interval="7000" data-bs-keyboard="true" role="region" aria-roledescription="{{ $locale === 'ar' ? 'عرض شرائح' : 'carousel' }}" aria-label="{{ $locale === 'ar' ? 'رسائل المنصة' : 'Platform highlights' }}">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" aria-label="{{ $locale === 'ar' ? 'الشريحة 1' : 'Slide 1' }}" aria-current="true" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="{{ $locale === 'ar' ? 'الشريحة 2' : 'Slide 2' }}"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="{{ $locale === 'ar' ? 'الشريحة 3' : 'Slide 3' }}"></button>
  </div>

  <div class="carousel-inner">

    <!-- Slide 1: Aid / Children -->
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1600&q=80"
           alt="{{ $locale === 'ar' ? 'أطفال — صورة توضيحية' : 'Children — illustrative photograph' }}"/>
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <span class="hero-badge">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</span>
        <h1 class="hero-title">{{ $locale === 'ar' ? 'استعرض الحملات بثقة' : 'Explore campaigns with confidence' }}</h1>
        <p class="hero-subtitle">{{ $locale === 'ar' ? 'اطّلع على حملات المساعدة المنشورة عبر منصة تحفظ خصوصية المستفيدين وكرامتهم.' : 'View published assistance campaigns through a platform that protects beneficiaries’ privacy and dignity.' }}</p>
        <a class="btn-hero" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
      </div>
    </div>

    <!-- Slide 2: Mosque Construction -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?w=1600&q=80"
           alt="{{ $locale === 'ar' ? 'مسجد — صورة توضيحية' : 'Mosque — illustrative photograph' }}"/>
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <span class="hero-badge">{{ $locale === 'ar' ? 'حملات المساعدة' : 'Assistance campaigns' }}</span>
        <h1 class="hero-title">{{ $locale === 'ar' ? 'اختر حملة متاحة' : 'Choose an available campaign' }}</h1>
        <p class="hero-subtitle">{{ $locale === 'ar' ? 'استعرض معلومات الحملة وتقدمها قبل استخدام مسار التبرع التجريبي.' : 'Explore campaign information and progress before using the simulated donation flow.' }}</p>
        <a class="btn-hero" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
      </div>
    </div>

    <!-- Slide 3: Clean Water -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=1600&q=80"
           alt="{{ $locale === 'ar' ? 'مياه — صورة توضيحية' : 'Water — illustrative photograph' }}"/>
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <span class="hero-badge">{{ $locale === 'ar' ? 'التقدم والأثر المنشور' : 'Progress and published impact' }}</span>
        <h1 class="hero-title">{{ $locale === 'ar' ? 'تابع تقدم كل حملة' : 'Follow each campaign’s progress' }}</h1>
        <p class="hero-subtitle">{{ $locale === 'ar' ? 'تابع تقدم الحملات واطّلع على تحديثات الأثر المراجعة عندما ينشرها المسؤولون.' : 'View campaign progress and reviewed impact updates when administrators publish them.' }}</p>
        <a class="btn-hero" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
      </div>
    </div>

  </div><!-- /.carousel-inner -->

  <button class="carousel-control-prev" type="button"
          data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="{{ $locale === 'ar' ? 'الشريحة السابقة' : 'Previous slide' }}">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button"
          data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="{{ $locale === 'ar' ? 'الشريحة التالية' : 'Next slide' }}">
    <span class="carousel-control-next-icon"></span>
  </button>
  <button class="hero-playback" type="button" data-hero-playback hidden aria-pressed="false" data-play="{{ $locale === 'ar' ? 'تشغيل الشرائح' : 'Play slides' }}" data-pause="{{ $locale === 'ar' ? 'إيقاف الشرائح مؤقتًا' : 'Pause slides' }}" aria-controls="heroCarousel">{{ $locale === 'ar' ? 'تشغيل الشرائح' : 'Play slides' }}</button>
</div><!-- /#heroCarousel -->
<section id="platformMessage" aria-label="{{ $locale === 'ar' ? 'رسالتنا' : 'Our message' }}"><div class="container"><p>{{ $locale === 'ar' ? 'معًا نحوّل العطاء إلى أثر واضح' : 'Together, we turn giving into visible impact.' }}</p></div></section>


<!-- ═══════════════════════════════════════
     SECTION: DONATION CASES
═══════════════════════════════════════ -->
<section id="donationCases">
  <div class="container">

    <div class="text-center section-intro">
      <p class="section-label"
         data-en="Explore assistance campaigns"
         data-ar="استعرض حملات المساعدة">{{ $locale === 'ar' ? 'استعرض حملات المساعدة' : 'Explore assistance campaigns' }}</p>
      <h2 class="section-title"
          data-en="Donation Cases"
          data-ar="حالات التبرع">{{ $locale === 'ar' ? 'حالات التبرع' : 'Donation Cases' }}</h2>
      <div class="section-divider"></div>
      <p class="text-muted"
         style="max-width:540px;margin:0 auto;font-size:0.9rem;"
         data-en="View published campaign information and progress before making a simulated donation."
         data-ar="استعرض معلومات الحملات المنشورة وتقدمها قبل تقديم تبرع تجريبي.">
        {{ $locale === 'ar' ? 'استعرض معلومات الحملات المنشورة وتقدمها قبل تقديم تبرع تجريبي.' : 'View published campaign information and progress before making a simulated donation.' }}
      </p>
    </div>

    <div class="homepage-carousel" data-home-carousel data-page-size="4" data-wide-page-size="5" data-step="1" data-batch-size="20" data-batch-url="{{ route('home.campaigns.batch', ['locale' => $locale]) }}" data-next-cursor="{{ $campaignCursor ?? '' }}" role="region" aria-roledescription="{{ $locale === 'ar' ? 'عرض شرائح' : 'carousel' }}" aria-label="{{ $locale === 'ar' ? 'الحملات' : 'Campaigns' }}">
      @include('homepage-carousel-controls', ['track' => 'homepage-campaign-track'])
      <p class="homepage-carousel-status" data-carousel-status hidden role="status" aria-live="polite" aria-atomic="true" data-loading-text="{{ $locale === 'ar' ? 'جارٍ التحميل…' : 'Loading…' }}" data-error-text="{{ $locale === 'ar' ? 'تعذر التحميل. اضغط التالي للمحاولة مجدداً.' : 'Could not load more. Select Next to retry.' }}"></p>
    <div class="cases-scroll-wrapper">
      <div class="cases-row" id="homepage-campaign-track" data-carousel-track>

        @forelse($cases as $case)
        @include('homepage.campaign-card')
        @empty
        <p role="status">{{ $locale === 'ar' ? 'لا توجد حملات منشورة حالياً.' : 'No published Campaigns at the moment.' }}</p>
        @endforelse
      </div><!-- /.cases-row -->
    </div><!-- /.cases-scroll-wrapper -->
      <progress class="homepage-carousel-progress" data-carousel-progress hidden max="1" value="1" aria-label="{{ $locale === 'ar' ? 'موضع الحملات' : 'Campaign position' }}"></progress>
      <p class="homepage-carousel-position" data-carousel-position hidden role="status" aria-live="polite" aria-atomic="true"></p>
    </div>
    <div class="text-center campaigns-directory-action"><a class="btn-details" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'عرض جميع الحملات' : 'View all campaigns' }}</a></div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: PUBLISHED IMPACT
═══════════════════════════════════════ -->
<section id="publishedImpact" aria-labelledby="published-impact-title">
  <div class="container impact-banner-content">
    <div><p class="section-label">{{ $locale === 'ar' ? 'الحملات المكتملة والأثر المنشور' : 'Completed campaigns & published impact' }}</p>
    <h2 id="published-impact-title">{{ $locale === 'ar' ? 'اكتشف أثر عطائك' : 'Discover the impact of giving' }}</h2>
    <p>{{ $locale === 'ar' ? 'استعرض الحملات المكتملة وتقارير الأثر المنشورة.' : 'Explore completed campaigns and their published impact reports.' }}</p></div>
    <a class="btn-details" href="{{ route('cases.index', ['locale' => $locale, 'status' => 'completed']) }}">{{ $locale === 'ar' ? 'عرض الأثر المنشور' : 'View published impact' }}</a>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: IMPACT AREAS GRID
═══════════════════════════════════════ -->
<section id="impactAreas">
  <div class="container">
    <div class="text-center section-intro">
      <p class="section-label">{{ $locale === 'ar' ? 'استعرض المساعدة' : 'Explore assistance' }}</p>
      <h2 class="section-title">{{ $locale === 'ar' ? 'فئات الحملات' : 'Campaign categories' }}</h2>
      <div class="section-divider"></div>
      <p class="text-muted">{{ $locale === 'ar' ? 'اختر فئة لاستعراض حملات المساعدة المنشورة.' : 'Choose a category to explore published assistance campaigns.' }}</p>
    </div>
    <div class="homepage-carousel" data-home-carousel data-page-size="8" data-step="8" data-batch-size="8" data-batch-url="{{ route('home.categories.batch', ['locale' => $locale]) }}" data-next-cursor="{{ $categoryCursor ?? '' }}" role="region" aria-roledescription="{{ $locale === 'ar' ? 'عرض شرائح' : 'carousel' }}" aria-label="{{ $locale === 'ar' ? 'فئات الحملات' : 'Campaign categories' }}">
      @include('homepage-carousel-controls', ['track' => 'homepage-category-track'])
      <p class="homepage-carousel-status" data-carousel-status hidden role="status" aria-live="polite" aria-atomic="true" data-loading-text="{{ $locale === 'ar' ? 'جارٍ التحميل…' : 'Loading…' }}" data-error-text="{{ $locale === 'ar' ? 'تعذر التحميل. اضغط التالي للمحاولة مجدداً.' : 'Could not load more. Select Next to retry.' }}"></p>
    <div class="impact-grid" id="homepage-category-track" data-carousel-track>
      @forelse($categories ?? [] as $category)
      @include('homepage.category-card')
      @empty
      <a class="btn-details" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
      @endforelse
    </div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: SERVICES
═══════════════════════════════════════ -->



<!-- ═══════════════════════════════════════
     SECTION: STATISTICS
═══════════════════════════════════════ -->
<section id="statistics">
  <div class="container" style="position:relative;z-index:1;">
    <div class="text-center section-intro">
      <p class="section-label" style="color:rgba(255,255,255,0.55);">{{ $locale === 'ar' ? 'إحصاءات المنصة' : 'Platform statistics' }}</p>
      <h2 class="section-title" style="color:var(--white);">{{ $locale === 'ar' ? 'الحملات والتبرعات التجريبية' : 'Campaigns and simulated donations' }}</h2>
      <div class="section-divider" style="background:var(--accent)"></div>
      <p style="color:var(--white);">{{ $locale === 'ar' ? 'بيئة أكاديمية تجريبية — لم يحدث أي تحويل مالي حقيقي.' : 'Academic sandbox — no real money transfer occurred.' }}</p>
      <p style="color:var(--white);">{{ $locale === 'ar' ? 'تشمل إجماليات التبرعات كامل تاريخ المنصة، بما فيه الحملات التي لم تعد منشورة. ويعكس عدد الحملات المكتملة ظهورها العام الحالي.' : 'Donation totals cover the platform’s lifetime, including campaigns no longer public. Completed campaigns reflect current public visibility.' }}</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-4 fade-up delay-1">
        <div class="stat-item">
          <div class="stat-icon"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i></div>
          <div class="stat-number" dir="ltr" style="overflow-wrap:anywhere;">{{ ($statistics->donationAmount ?? null) === null ? ($locale === 'ar' ? 'غير متاح' : 'Unavailable') : $statistics->donationAmount.' '.($locale === 'ar' ? 'ج.س' : 'SDG') }}</div>
          <div class="stat-label">{{ $locale === 'ar' ? 'إجمالي قيمة التبرعات التجريبية الناجحة' : 'Successful simulated donation amount' }}</div>
        </div>
      </div>
      <div class="col-6 col-md-4 fade-up delay-2">
        <div class="stat-item">
          <div class="stat-icon"><i class="fa-solid fa-heart" aria-hidden="true"></i></div>
          <div class="stat-number" dir="ltr" style="overflow-wrap:anywhere;">{{ $statistics->donationCount ?? ($locale === 'ar' ? 'غير متاح' : 'Unavailable') }}</div>
          <div class="stat-label">{{ $locale === 'ar' ? 'عدد التبرعات التجريبية الناجحة' : 'Successful simulated donation count' }}</div>
        </div>
      </div>
      <div class="col-6 col-md-4 fade-up delay-3">
        <div class="stat-item">
          <div class="stat-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></div>
          <div class="stat-number" dir="ltr" style="overflow-wrap:anywhere;">{{ $statistics->completedCampaignCount ?? ($locale === 'ar' ? 'غير متاح' : 'Unavailable') }}</div>
          <div class="stat-label">{{ $locale === 'ar' ? 'عدد الحملات المكتملة المنشورة' : 'Publicly completed campaign count' }}</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="services">
  <div class="container">
    <div class="text-center section-intro">
      <p class="section-label">{{ $locale === 'ar' ? 'خطوة بخطوة' : 'Step by step' }}</p>
      <h2 class="section-title">{{ $locale === 'ar' ? 'كيف تعمل المنصة؟' : 'How the Platform Works' }}</h2>
      <div class="section-divider"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4 col-sm-6 fade-up delay-1">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'استعرض حملات المساعدة' : 'Explore assistance campaigns' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'استعرض حملات المساعدة المنشورة وتابع تقدمها.' : 'View published assistance campaigns and follow their progress.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 fade-up delay-2">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'قدّم تبرعًا' : 'Make a donation' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'اختر حملة متاحة وقدّم تبرعًا عبر مسار الدفع التجريبي.' : 'Choose an available campaign and enter a donation through the simulated payment flow.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'اختر حملة' : 'Choose a campaign' }}</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 fade-up delay-3">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'تابع التقدم والأثر المنشور' : 'Follow progress and published impact' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'تابع تقدم الحملات واطّلع على تحديثات الأثر المراجعة عندما ينشرها المسؤولون.' : 'Follow campaign progress and view reviewed impact updates when administrators publish them.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'تابع الحملات' : 'Follow campaigns' }}</a>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: FOOTER
═══════════════════════════════════════ -->
<footer>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="footer-brand-main">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</div>
        <p class="footer-about">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية منصة إنسانية تهدف إلى تنظيم حملات التبرع، ودعم الأسر المحتاجة، ومتابعة وصول المساعدات بطريقة واضحة وموثوقة تحفظ خصوصية المستفيدين وكرامتهم.' : 'Al-Kalim Al-Tayyib Donation Platform is a humanitarian platform dedicated to organizing donation campaigns, supporting families in need, and following the delivery of assistance through a clear and reliable process that protects beneficiaries’ privacy and dignity.' }}</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="footer-heading">{{ $locale === 'ar' ? 'روابط سريعة' : 'Quick Links' }}</h6>
        <ul class="footer-links">
          <li><a href="{{ route('home.localized', ['locale' => $locale]) }}"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'الرئيسية' : 'Home' }}</a></li>
          <li><a href="{{ route('cases.index', ['locale' => $locale]) }}"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'الحملات' : 'Campaigns' }}</a></li>
          <li><a href="#services"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'كيف تعمل المنصة؟' : 'How the Platform Works' }}</a></li>
          <li><a href="#impactAreas"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'فئات الحملات' : 'Campaign categories' }}</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        @guest
        <h6 class="footer-heading">{{ $locale === 'ar' ? 'الحساب' : 'Account' }}</h6>
        <ul class="footer-links">
          <li><a href="{{ route('login') }}"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'تسجيل الدخول' : 'Login' }}</a></li>
          <li><a href="{{ route('register') }}"><i class="fa-solid fa-chevron-{{ $locale === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i> {{ $locale === 'ar' ? 'إنشاء حساب' : 'Register' }}</a></li>
        </ul>
        @endguest
      </div>
      <div class="col-lg-4">
        <h6 class="footer-heading">{{ $locale === 'ar' ? 'الموقع' : 'Location' }}</h6>
        <div class="footer-contact-item"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ $locale === 'ar' ? 'الرياض، المملكة العربية السعودية' : 'Riyadh, Saudi Arabia' }}</span></div>
      </div>
    </div>
    <div class="footer-bottom"><p>© {{ now()->year }} {{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}. {{ $locale === 'ar' ? 'جميع الحقوق محفوظة.' : 'All Rights Reserved.' }}</p></div>
  </div>
</footer>

<!-- Back to Top -->
<button id="backToTop" onclick="window.scrollTo({top:0,behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'})" title="{{ $locale === 'ar' ? 'العودة إلى الأعلى' : 'Back to top' }}">
  <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ════════════════════════════════════════════════════════════
   LANGUAGE SWITCHER ENGINE
   - Swaps Bootstrap CSS (LTR <-> RTL)
   - Toggles html[lang] and html[dir]
   - Updates all [data-en] / [data-ar] text nodes
   - Swaps input placeholders
   - Persists choice to localStorage
════════════════════════════════════════════════════════════ */

const BOOTSTRAP_LTR = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
const BOOTSTRAP_RTL = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css';

let currentLang = @json($locale);

function setLang(lang) {
  if (lang !== @json($locale)) { window.location.assign('/' + lang); return; }
  currentLang = lang;
  try { localStorage.setItem('alkLang', lang); } catch { /* Storage is optional. */ }

  const html = document.getElementById('htmlRoot');
  const bsCSS = document.getElementById('bootstrapCSS');

  // 1. Update <html> attributes
  html.setAttribute('lang', lang);
  html.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');

  // 2. Swap Bootstrap CSS for RTL/LTR
  bsCSS.href = lang === 'ar' ? BOOTSTRAP_RTL : BOOTSTRAP_LTR;

  // 3. Update all translatable text elements
  document.querySelectorAll('[data-en], [data-ar]').forEach(el => {
    const val = el.getAttribute('data-' + lang);
    if (val !== null) {
      // Use innerHTML for elements that may contain HTML tags
      el.innerHTML = val;
    }
  });

  // 4. Swap input placeholders
  document.querySelectorAll('[data-en-placeholder]').forEach(el => {
    el.placeholder = el.getAttribute('data-' + lang + '-placeholder') || '';
  });

  // 5. Update lang switcher button states
  document.getElementById('btnEN').classList.toggle('active', lang === 'en');
  document.getElementById('btnAR').classList.toggle('active', lang === 'ar');

  // 6. Update footer chevron direction for links
  document.querySelectorAll('.footer-links a i').forEach(icon => {
    icon.className = lang === 'ar'
      ? 'fa-solid fa-chevron-left'
      : 'fa-solid fa-chevron-right';
  });
}

// ════════════════════════════════════════════════════════════
// NAVBAR: Scroll behaviour
// ════════════════════════════════════════════════════════════
window.addEventListener('scroll', () => {
  document.getElementById('backToTop').classList.toggle('visible', window.scrollY > 420);
}, { passive: true });

// ════════════════════════════════════════════════════════════
// SCROLL ANIMATIONS: IntersectionObserver for .fade-up
// ════════════════════════════════════════════════════════════
const fadeObserver = typeof IntersectionObserver === 'function' ? new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.10 }) : null;

document.querySelectorAll('.fade-up').forEach(el => fadeObserver?.observe(el));

// ════════════════════════════════════════════════════════════
// DONATION BUTTON: feedback on click
// ════════════════════════════════════════════════════════════


// ════════════════════════════════════════════════════════════
// INIT: Apply persisted language on page load
// ════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  // Small delay so Bootstrap CSS can parse first
  setTimeout(() => setLang(currentLang), 60);
});
</script>

<script src="{{ asset('js/homepage-carousels.js') }}" defer></script>
<script src="{{ asset('js/homepage-hero.js') }}" defer></script>
</body>
</html>
