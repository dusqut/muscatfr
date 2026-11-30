@extends('storefront.layout')

@section('content')
    @php
        $hero = $homeData['hero'];
        $spotlight = $homeData['spotlight'];
        $currencyLabel = __('store.pages.currency_omr');
        $quickAddLabel = __('store.home.quick_add');
        $addedLabel = __('store.home.added');
    @endphp

    {{-- 1. Hero Banner --}}
    <section class="hm-hero" aria-labelledby="hero-title">
        @include('storefront.partials._home-media', [
            'src' => $hero['desktop_image'],
            'ratio' => $hero['desktop_ratio'],
            'mobileSrc' => $hero['mobile_image'],
            'mobileRatio' => $hero['mobile_ratio'],
            'alt' => $hero['title'],
            'loading' => 'eager',
            'class' => 'hm-hero-media',
        ])
        <div class="hm-hero-scrim" aria-hidden="true"></div>
        <div class="sf-container hm-hero-inner">
            <div class="hm-hero-copy">
                <p class="hm-eyebrow hm-hero-eyebrow">{{ $hero['eyebrow'] }}</p>
                <h1 id="hero-title">{{ $hero['title'] }}</h1>
                <p class="hm-hero-subtitle">{{ $hero['subtitle'] }}</p>
                <div class="hm-hero-actions">
                    <a class="hm-btn hm-btn-primary" href="{{ $hero['primary_cta']['url'] }}">
                        {{ $hero['primary_cta']['label'] }}
                    </a>
                    <a class="hm-btn hm-btn-outline" href="{{ $hero['secondary_cta']['url'] }}">
                        {{ $hero['secondary_cta']['label'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Core Categories Strip (6 Compact Tiles) --}}
    <section class="hm-section" aria-labelledby="hm-categories-heading">
        <div class="sf-container">
            <div class="hm-section-head">
                <div>
                    <p class="hm-eyebrow">{{ __('store.home.categories_eyebrow') }}</p>
                    <h2 id="hm-categories-heading">{{ __('store.home.categories_title') }}</h2>
                </div>
            </div>

            <div class="hm-cat-grid" role="list" aria-label="{{ __('store.home.categories_aria') }}">
                @foreach ($homeData['core_categories'] as $category)
                    <a class="hm-cat-tile" href="{{ $category['url'] }}" role="listitem">
                        @include('storefront.partials._home-media', [
                            'src' => $category['image'],
                            'alt' => $category['label'],
                            'ratio' => $category['ratio'],
                            'class' => 'hm-ratio-4-3',
                        ])
                        <span class="hm-cat-scrim" aria-hidden="true"></span>
                        <span class="hm-cat-label">{{ $category['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Bestsellers Carousel (First Product Row) --}}
    <section id="bestsellers"
             class="hm-section hm-section-alt"
             aria-labelledby="hm-bestsellers-heading"
             x-data="{
                 scrollTrack(direction) {
                     const track = this.$refs.carouselTrack;
                     if (!track) return;
                     const isRtl = document.documentElement.dir === 'rtl';
                     const step = Math.max(track.clientWidth * 0.72, 260);
                     track.scrollBy({ left: (isRtl ? -direction : direction) * step, behavior: 'smooth' });
                 }
             }">
        <div class="sf-container">
            <div class="hm-section-head">
                <div>
                    <p class="hm-eyebrow">{{ __('store.home.bestsellers_eyebrow') }}</p>
                    <h2 id="hm-bestsellers-heading">{{ __('store.home.bestsellers_title') }}</h2>
                </div>
                <div class="hm-head-controls">
                    <div class="hm-carousel-nav">
                        <button type="button"
                                class="hm-carousel-btn"
                                @click="scrollTrack(-1)"
                                aria-label="{{ __('store.home.carousel_prev') }}">
                            <span aria-hidden="true">‹</span>
                        </button>
                        <button type="button"
                                class="hm-carousel-btn"
                                @click="scrollTrack(1)"
                                aria-label="{{ __('store.home.carousel_next') }}">
                            <span aria-hidden="true">›</span>
                        </button>
                    </div>
                    <a class="hm-view-all" href="{{ route('store.best-sellers', ['locale' => $locale]) }}">
                        {{ __('store.home.view_all') }}
                    </a>
                </div>
            </div>

            <div class="hm-carousel-track"
                 x-ref="carouselTrack"
                 role="region"
                 aria-label="{{ __('store.home.bestsellers_aria') }}">
                @foreach ($homeData['bestsellers'] as $product)
                    @include('storefront.partials._home-product-card', [
                        'product' => $product,
                        'currencyLabel' => $currencyLabel,
                        'quickAddLabel' => $quickAddLabel,
                        'addedLabel' => $addedLabel,
                    ])
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Shop by Audience (3 Tall Editorial Cards) --}}
    <section class="hm-section" aria-labelledby="hm-audience-heading">
        <div class="sf-container">
            <div class="hm-section-head">
                <div>
                    <p class="hm-eyebrow">{{ __('store.home.audience_eyebrow') }}</p>
                    <h2 id="hm-audience-heading">{{ __('store.home.audience_title') }}</h2>
                </div>
            </div>

            <div class="hm-audience-grid" aria-label="{{ __('store.home.audiences_aria') }}">
                @foreach ($homeData['audiences'] as $audience)
                    <a class="hm-audience-card" href="{{ $audience['url'] }}">
                        @include('storefront.partials._home-media', [
                            'src' => $audience['image'],
                            'alt' => $audience['title'],
                            'ratio' => $audience['ratio'],
                            'class' => 'hm-ratio-3-4',
                        ])
                        <span class="hm-audience-scrim" aria-hidden="true"></span>
                        <span class="hm-audience-copy">
                            <strong>{{ $audience['title'] }}</strong>
                            <small>{{ $audience['subtitle'] }}</small>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Regional Spotlight + Curated Row --}}
    <section class="hm-section hm-section-alt" aria-labelledby="hm-spotlight-heading">
        <div class="sf-container">
            <div class="hm-spotlight-split">
                <div class="hm-spotlight-visual">
                    @include('storefront.partials._home-media', [
                        'src' => $spotlight['image'],
                        'alt' => $spotlight['title'],
                        'ratio' => $spotlight['ratio'],
                        'class' => 'hm-ratio-16-10',
                    ])
                </div>
                <div class="hm-spotlight-panel">
                    <p class="hm-eyebrow">{{ $spotlight['eyebrow'] }}</p>
                    <h2 id="hm-spotlight-heading">{{ $spotlight['title'] }}</h2>
                    <p class="hm-spotlight-body">{{ $spotlight['description'] }}</p>
                    <a class="hm-btn hm-btn-dark" href="{{ $spotlight['url'] }}">
                        {{ $spotlight['cta_label'] }}
                    </a>
                </div>
            </div>

            <div class="hm-curated-head">
                <h3>{{ __('store.home.spotlight_curated_title') }}</h3>
                <a class="hm-view-all" href="{{ $spotlight['url'] }}">{{ __('store.home.view_all') }}</a>
            </div>

            <div class="hm-product-grid-4">
                @foreach ($spotlight['products'] as $product)
                    @include('storefront.partials._home-product-card', [
                        'product' => $product,
                        'currencyLabel' => $currencyLabel,
                        'quickAddLabel' => $quickAddLabel,
                        'addedLabel' => $addedLabel,
                    ])
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Shop by Scent Family (5 Circular Swatches) --}}
    <section class="hm-section" aria-labelledby="hm-scents-heading">
        <div class="sf-container">
            <div class="hm-section-head hm-section-head-center">
                <div>
                    <p class="hm-eyebrow">{{ __('store.home.scent_eyebrow') }}</p>
                    <h2 id="hm-scents-heading">{{ __('store.home.scent_title') }}</h2>
                </div>
            </div>

            <div class="hm-scent-row" aria-label="{{ __('store.home.scents_aria') }}">
                @foreach ($homeData['scent_families'] as $scent)
                    <a class="hm-scent-card" href="{{ $scent['url'] }}">
                        @include('storefront.partials._home-media', [
                            'src' => $scent['image'],
                            'alt' => $scent['title'],
                            'ratio' => $scent['ratio'],
                            'class' => 'hm-ratio-1-1 hm-scent-circle',
                        ])
                        <strong>{{ $scent['title'] }}</strong>
                        <span>{{ $scent['notes'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Featured Brands & Trust Bar --}}
    <section class="hm-section hm-section-alt hm-brands-trust" aria-label="{{ __('store.home.brands_aria') }}">
        <div class="sf-container">
            <div class="hm-section-head hm-section-head-center">
                <div>
                    <p class="hm-eyebrow">{{ __('store.home.brands_eyebrow') }}</p>
                    <h2>{{ __('store.home.brands_title') }}</h2>
                </div>
            </div>

            <ul class="hm-brands-strip">
                @foreach ($homeData['featured_brands'] as $brand)
                    <li>
                        <a class="hm-brand-logo-slot" href="{{ $brand['url'] }}" title="{{ $brand['name'] }}">
                            @if (is_file(public_path(ltrim($brand['image'], '/'))))
                                <img src="{{ asset(ltrim($brand['image'], '/')) }}"
                                     alt="{{ $brand['name'] }}"
                                     loading="lazy"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                                <span class="hm-brand-fallback" style="display:none">{{ $brand['name'] }}</span>
                            @else
                                <span class="hm-brand-fallback">{{ $brand['name'] }}<small>{{ basename($brand['image']) }}</small></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="hm-trust-bar" aria-label="{{ __('store.home.trust_aria') }}">
                @foreach ($homeData['trust_badges'] as $trust)
                    <div class="hm-trust-item">
                        <span class="hm-trust-icon" aria-hidden="true">
                            @switch($trust['icon'])
                                @case('shield')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z"/>
                                        <path d="m9.5 12 1.8 1.8 3.4-3.6"/>
                                    </svg>
                                    @break
                                @case('truck')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                                        <path d="M15 18H9"/>
                                        <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                                        <circle cx="17" cy="18" r="2"/>
                                        <circle cx="7" cy="18" r="2"/>
                                    </svg>
                                    @break
                                @case('gift')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="8" width="18" height="4" rx="1"/>
                                        <path d="M12 8v13"/>
                                        <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                                        <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
                                    </svg>
                                    @break
                                @default
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                    </svg>
                            @endswitch
                        </span>
                        <div>
                            <strong>{{ $trust['title'] }}</strong>
                            <p>{{ $trust['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
