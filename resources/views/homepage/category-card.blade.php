      <div class="impact-tile fade-up delay-{{ ($loop->index % 8) + 1 }}" data-carousel-item data-carousel-key="{{ $category->slug }}">
        <a href="{{ route('cases.index', ['locale' => $locale, 'category' => $category->slug]) }}" style="text-decoration: none; display: block; height: 100%; width: 100%;">
          <img src="{{ route('categories.image', ['locale' => $locale, 'category' => $category->slug]) }}" alt="" loading="lazy" onerror="this.onerror=null; this.hidden=true;"/>
          <div class="impact-tile-overlay">
            <div class="impact-tile-title">{{ $category->{'name_'.$locale} }}</div>
            <div class="impact-tile-desc">{{ $locale === 'ar' ? 'استعرض الحملات المنشورة' : 'View published campaigns' }}</div>
          </div>
        </a>
      </div>
