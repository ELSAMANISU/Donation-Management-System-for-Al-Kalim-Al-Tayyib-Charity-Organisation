<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer">
    <title>{{ $locale === 'ar' ? 'التبرع' : 'Donate' }} — {{ $case->{'title_'.$locale} }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <style>
        :root{--navy:#0d2b45;--accent:#198754;--funding-progress: #F27C31;--primary:#63C1E7;--muted:#6b7a90;--border:#e2e8f0;--font-main:'Montserrat',sans-serif}
        html[lang="ar"]{--font-main:'Cairo',sans-serif}
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background:#f5f7fa;color:var(--navy);font-family:var(--font-main);line-height:1.7}
        .entry-header{background:white;border-bottom:1px solid var(--border)}
        .entry-nav{max-width:1200px;margin:auto;padding:20px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
        .entry-nav a{color:var(--navy);text-decoration:none;font-weight:700}.entry-brand{font-size:1.1rem}.entry-nav-links{display:flex;gap:20px;flex-wrap:wrap}
        main{max-width:1200px;margin:auto;padding:32px 24px 64px}
        .donation-steps{display:flex;justify-content:center;gap:clamp(24px,6vw,80px);list-style:none;padding:0;margin:0 0 32px;color:var(--muted)}
        .donation-steps li{display:flex;align-items:center;gap:10px;font-weight:700}.donation-steps [aria-current]{color:var(--navy)}
        .step-number{display:grid;place-items:center;width:36px;height:36px;border-radius:50%;background:var(--border)}[aria-current] .step-number{background:var(--accent);color:white}
        .donation-grid{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:28px;align-items:start}
        .entry-card{background:white;border-radius:20px;overflow:hidden;box-shadow:0 8px 32px rgba(13,43,69,.07);min-width:0}
        .campaign-image{height:280px;background:linear-gradient(135deg,var(--navy),var(--primary));overflow:hidden}.campaign-image img{width:100%;height:100%;object-fit:cover}
        .card-content{padding:30px}.category-label,.form-eyebrow{color:var(--navy);font-size:.8rem;font-weight:700}.category-label{display:inline-block;padding:4px 14px;background:rgba(99,193,231,.16);border-radius:100px}
        h1{font-size:clamp(1.5rem,3vw,2rem);line-height:1.4;margin:16px 0}h2{font-size:1.5rem;line-height:1.4;margin:10px 0 24px}p{overflow-wrap:anywhere}.campaign-summary{font-weight:600}.campaign-story{white-space:pre-line;color:var(--muted)}
        .progress-heading{display:flex;justify-content:space-between;gap:12px;margin-top:26px;font-size:.9rem}.progress-heading strong{color:#d4611a}.campaign-progress{height:10px;border-radius:100px;overflow:hidden;background:var(--border);margin-top:10px}.campaign-progress span{display:block;height:100%;background:var(--funding-progress);border-radius:inherit}
        .campaign-totals{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:22px 0}.campaign-totals dt{font-size:.8rem;color:var(--muted)}.campaign-totals dd{margin:4px 0 0;font-weight:700;overflow-wrap:anywhere}
        .donation-activity{background:#f5f7fa;border-radius:12px;padding:14px 18px;font-size:.85rem}.donation-activity p{margin:2px 0}.donation-activity strong{color:#d4611a}
        fieldset{border:0;padding:0;margin:0 0 22px;min-width:0}legend{font-size:.85rem;color:var(--muted);margin-bottom:12px}.preset-buttons{display:flex;gap:10px}.preset-buttons button{flex:1;padding:12px 4px;background:white;border:1px solid var(--border);border-radius:10px;color:var(--navy);font:inherit;font-size:.9rem;font-weight:700;cursor:pointer}.preset-buttons button[aria-pressed="true"]{border-color:var(--accent);background:var(--accent);color:white}
        .preset-buttons button:enabled:hover{border-color:#157347;background:#D5EFE1;color:#146C43}
        .preset-buttons button[aria-pressed="true"]:enabled:hover{background:#157347;color:white}
        .preset-buttons button:enabled:active,.preset-buttons button[aria-pressed="true"]:enabled:active{background:#146C43;border-color:#146C43;color:white}
        .preset-buttons button:focus-visible,.anonymous-choice input:focus-visible{outline-color:#198754;box-shadow:0 0 0 4px rgba(25, 135, 84, 0.25)}

        label{font-weight:600;font-size:.9rem}.amount-control{display:flex;align-items:center;gap:12px;border:1px solid var(--border);border-radius:10px;margin-top:8px;padding-inline-end:16px}.amount-control input{width:100%;min-width:0;border:0;background:transparent;padding:14px;font:inherit;color:var(--navy);direction:ltr;text-align:start}.amount-control span{font-weight:700;white-space:nowrap}.amount-control:focus-within{outline:2px solid var(--primary);outline-offset:2px}
        .anonymous-choice{display:flex;align-items:flex-start;gap:10px;margin-top:22px;cursor:pointer}.anonymous-choice input{margin-top:6px;accent-color:var(--accent);width:18px;height:18px;flex-shrink:0}.anonymous-choice small{display:block;color:var(--muted);font-weight:400;font-size:.75rem}
        .continue-button{width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:28px;padding:16px 20px;border:0;border-radius:10px;font:inherit;font-weight:700;cursor:pointer}
        button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid var(--primary);outline-offset:3px}.error{color:#a01717;font-size:.85rem;margin-top:12px}.error ul{padding-inline-start:20px}
        @media (width > 800px) {
            main { padding-block-start: 18px; }
            .donation-steps { gap: clamp(24px, 4.5vw, 64px); margin-block-end: 20px; font-size: .95rem; }
            .donation-steps li { gap: 8px; }
            .step-number { width: 32px; height: 32px; }
            .campaign-image { height: clamp(250px, 20vw, 270px); }
            .campaign-image img { object-position: center; }
            .campaign-details .card-content { padding: 20px 26px 24px; }
            .campaign-details h1 { font-size: clamp(1.875rem, 2.5vw, 2rem); line-height: 1.25; margin: 10px 0 8px; }
            .campaign-summary, .campaign-story { line-height: 1.55; margin: 0; }
            .campaign-story { margin-block-start: 8px; }
            .progress-heading { margin-block-start: 16px; }
            .campaign-progress { margin-block-start: 8px; }
            .campaign-totals { margin-block: 16px; }
            .donation-form-card .card-content { padding: 28px; }
            .donation-form-card h2 { font-size: 1.375rem; line-height: 1.3; margin: 6px 0 14px; }
            .preset-amounts { margin-block-end: 14px; }
            .preset-amounts legend { margin-block-end: 8px; }
            .preset-buttons button { min-height: 52px; padding-block: 8px; }
            .amount-control { margin-block-start: 6px; }
            .amount-control input { min-height: 54px; padding-block: 10px; }
            .anonymous-choice { margin-block-start: 14px; }
            .continue-button { min-height: 56px; margin-block-start: 18px; padding-block: 12px; }
        }
        @media(max-width:800px){.donation-grid{grid-template-columns:minmax(0,1fr)}.card-content{padding:22px}main{padding:24px 16px 40px}.campaign-image{height:240px}.donation-steps{font-size:.85rem}.entry-nav{padding:16px}}
    </style>
    <script src="{{ asset('js/donation-entry.js') }}" defer></script>
  <link rel="stylesheet" href="{{ asset('css/campaign-buttons.css') }}">
</head>
<body>
@guest
@include('cases.navigation')
@else
<header class="entry-header"><nav class="entry-nav" aria-label="{{ $locale === 'ar' ? 'التنقل' : 'Navigation' }}">
    <a class="entry-brand" href="{{ route('home.localized', ['locale'=>$locale]) }}">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</a>
    <div class="entry-nav-links"><a href="{{ route('cases.index', ['locale'=>$locale]) }}">{{ $locale === 'ar' ? 'الحملات' : 'Campaigns' }}</a>@auth<a href="{{ route('donations.index', ['locale'=>$locale]) }}">{{ $locale === 'ar' ? 'تبرعاتي' : 'My donations' }}</a>@endauth<a href="{{ route('donations.create', ['locale'=>$locale === 'ar' ? 'en' : 'ar', 'campaign'=>$case->slug]) }}" lang="{{ $locale === 'ar' ? 'en' : 'ar' }}">{{ $locale === 'ar' ? 'English' : 'العربية' }}</a></div>
</nav></header>
@endguest
<main>@yield('content')</main>
</body>
</html>
