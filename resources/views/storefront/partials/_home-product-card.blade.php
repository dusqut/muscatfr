@props(['product', 'currencyLabel' => 'OMR', 'quickAddLabel' => 'Quick Add', 'addedLabel' => 'Added'])

<article class="hm-product-card" x-data="{ added: false }">
    <a class="hm-product-media-link" href="{{ $product['url'] }}" aria-label="{{ $product['brand'] }} — {{ $product['name'] }}">
        @if (! empty($product['badge']))
            <span class="hm-product-badge">{{ $product['badge'] }}</span>
        @endif
        @include('storefront.partials._home-media', [
            'src' => $product['image'],
            'alt' => $product['name'],
            'ratio' => $product['ratio'] ?? '4:5',
            'class' => 'hm-ratio-4-5',
        ])
    </a>

    <div class="hm-product-body">
        <p class="hm-product-brand">{{ $product['brand'] }}</p>
        <h3 class="hm-product-name">
            <a href="{{ $product['url'] }}">{{ $product['name'] }}</a>
        </h3>
        <p class="hm-product-volume">{{ $product['volume'] }}</p>
        <div class="hm-product-footer">
            <span class="hm-product-price" dir="ltr">{{ $currencyLabel }} {{ $product['price_omr'] }}</span>
            <button type="button"
                    class="hm-quick-add"
                    @click="$dispatch('sf-cart-add', { id: @js($product['id']) }); added = true; setTimeout(() => added = false, 1500);">
                <span x-show="!added">{{ $quickAddLabel }}</span>
                <span x-show="added" x-cloak>{{ $addedLabel }} ✓</span>
            </button>
        </div>
    </div>
</article>
