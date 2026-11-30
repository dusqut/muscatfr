@props([
    'src',
    'alt' => '',
    'ratio' => '4:5',
    'mobileSrc' => null,
    'mobileRatio' => null,
    'loading' => 'lazy',
    'class' => '',
])

@php
    $filename = basename($src);
    $mobileFilename = $mobileSrc ? basename($mobileSrc) : null;
    $hasDesktop = is_file(public_path(ltrim($src, '/')));
    $hasMobile = $mobileSrc ? is_file(public_path(ltrim($mobileSrc, '/'))) : false;
    $missingInitial = $mobileSrc ? (! $hasDesktop && ! $hasMobile) : ! $hasDesktop;
@endphp

<div class="hm-media-slot {{ $class }} {{ $missingInitial ? 'is-missing' : '' }}" data-media-slot>
    @if ($mobileSrc)
        @if ($hasDesktop || $hasMobile)
            <picture class="hm-picture">
                @if ($hasMobile)
                    <source media="(max-width: 767px)" srcset="{{ asset(ltrim($mobileSrc, '/')) }}">
                @endif
                <img src="{{ asset(ltrim($src, '/')) }}"
                     alt="{{ $alt }}"
                     loading="{{ $loading }}"
                     onerror="this.style.display='none'; this.closest('[data-media-slot]')?.classList.add('is-missing');">
            </picture>
        @endif
        <div class="hm-placeholder" aria-hidden="{{ ($hasDesktop || $hasMobile) ? 'true' : 'false' }}">
            <span class="hm-placeholder-desktop">{{ $filename }} · {{ $ratio }}</span>
            @if ($mobileFilename)
                <span class="hm-placeholder-mobile">{{ $mobileFilename }} · {{ $mobileRatio }}</span>
            @endif
        </div>
    @else
        @if ($hasDesktop)
            <img src="{{ asset(ltrim($src, '/')) }}"
                 alt="{{ $alt }}"
                 loading="{{ $loading }}"
                 onerror="this.style.display='none'; this.closest('[data-media-slot]')?.classList.add('is-missing');">
        @endif
        <div class="hm-placeholder" aria-hidden="{{ $hasDesktop ? 'true' : 'false' }}">
            <span>{{ $filename }}</span>
            <small>{{ $ratio }}</small>
        </div>
    @endif
</div>
