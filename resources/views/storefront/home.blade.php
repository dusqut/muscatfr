@extends('storefront.layout')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow">{{ __('store.hero.eyebrow') }}</p>
            <h1 id="hero-title">{!! __('store.hero.title') !!}</h1>
            <p class="hero-description">{{ __('store.hero.description') }}</p>
            <div class="hero-actions">
                <a class="button button-dark" href="{{ route('store.shop', ['locale' => $locale]) }}">
                    {{ __('store.hero.primary_cta') }} <span aria-hidden="true">↗</span>
                </a>
                <a class="text-link" href="#story">{{ __('store.hero.secondary_cta') }}</a>
            </div>
            <div class="hero-index"><span>01</span><span class="index-line"></span><span>04</span></div>
        </div>

        <div class="hero-categories-wrap" aria-label="{{ __('store.hero.categories_label') }}">
            <div class="hero-categories-grid">
                <a class="hero-category-card" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'oud']) }}">
                    <div class="hero-category-media">
                        <img src="{{ asset('images/categories/oud-woody.jpg') }}" alt="{{ __('store.hero.cat_oud_woody') }}" loading="eager">
                    </div>
                    <span class="hero-category-title">{{ __('store.hero.cat_oud_woody') }}</span>
                </a>
                <a class="hero-category-card" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'floral']) }}">
                    <div class="hero-category-media">
                        <img src="{{ asset('images/categories/floral.jpg') }}" alt="{{ __('store.hero.cat_floral') }}" loading="eager">
                    </div>
                    <span class="hero-category-title">{{ __('store.hero.cat_floral') }}</span>
                </a>
                <a class="hero-category-card" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'amber']) }}">
                    <div class="hero-category-media">
                        <img src="{{ asset('images/categories/amber-warm.jpg') }}" alt="{{ __('store.hero.cat_amber_warm') }}" loading="eager">
                    </div>
                    <span class="hero-category-title">{{ __('store.hero.cat_amber_warm') }}</span>
                </a>
                <a class="hero-category-card" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'fresh-aquatic']) }}">
                    <div class="hero-category-media">
                        <img src="{{ asset('images/categories/fresh-aquatic.jpg') }}" alt="{{ __('store.hero.cat_fresh_aquatic') }}" loading="eager">
                    </div>
                    <span class="hero-category-title">{{ __('store.hero.cat_fresh_aquatic') }}</span>
                </a>
            </div>
        </div>
    </section>

    <section class="intro section-wrap" id="discover">
        <div class="intro-mark" aria-hidden="true">M<span>.</span></div>
        <div class="intro-copy">
            <p class="eyebrow">{{ __('store.intro.eyebrow') }}</p>
            <h2>{!! __('store.intro.title') !!}</h2>
            <p>{{ __('store.intro.body') }}</p>
        </div>
    </section>

    <section class="notes-section">
        <div class="section-wrap">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">{{ __('store.notes.eyebrow') }}</p>
                    <h2>{{ __('store.notes.title') }}</h2>
                </div>
                <span class="section-count">01 — 03</span>
            </div>
            <div class="notes-grid">
                <a class="note-card note-oud" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'oud']) }}">
                    <span class="note-index">01</span>
                    <div class="note-visual" aria-hidden="true"><span></span></div>
                    <h3>{{ __('store.notes.oud') }}</h3>
                    <p>{{ __('store.notes.oud_caption') }}</p>
                </a>
                <a class="note-card note-floral" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'floral']) }}">
                    <span class="note-index">02</span>
                    <div class="note-visual" aria-hidden="true"><span></span></div>
                    <h3>{{ __('store.notes.floral') }}</h3>
                    <p>{{ __('store.notes.floral_caption') }}</p>
                </a>
                <a class="note-card note-amber" href="{{ route('store.shop', ['locale' => $locale, 'category' => 'amber']) }}">
                    <span class="note-index">03</span>
                    <div class="note-visual" aria-hidden="true"><span></span></div>
                    <h3>{{ __('store.notes.amber') }}</h3>
                    <p>{{ __('store.notes.amber_caption') }}</p>
                </a>
            </div>
        </div>
    </section>

    <section class="story-section section-wrap" id="story">
        <div class="story-art" aria-hidden="true">
            <div class="story-sun"></div>
            <div class="story-arch"><span></span></div>
            <span class="story-location">MUSCAT · OMAN</span>
        </div>
        <div class="story-copy">
            <p class="eyebrow">{{ __('store.story.eyebrow') }}</p>
            <h2>{{ __('store.story.title') }}</h2>
            <p>{{ __('store.story.body') }}</p>
            <span class="story-signature">{{ __('store.story.signature') }}</span>
        </div>
    </section>
@endsection
