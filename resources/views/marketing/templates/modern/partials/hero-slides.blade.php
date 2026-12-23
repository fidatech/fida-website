{{-- The home page slideshow: our systems on a curved wall. Links and texts are in the page itself; app.js moves the cards. --}}
@php
    use App\Support\LocalizedUrl;
    use App\Support\Showcase;
    $slides = Showcase::slides();
@endphp
<div class="hs" role="region" aria-roledescription="carousel" aria-label="{{ __('showcase.slides.label') }}" data-hero-slides>
    <ul class="hs-track" data-hs-track>
        @foreach($slides as $slide)
            <li class="hs-item {{ abs($slide['offset']) > 3 ? 'is-far' : '' }}" style="--i: {{ $slide['offset'] }}; --a: {{ $slide['colors'][0] }}; --b: {{ $slide['colors'][1] }}" data-hs-item>
                <a class="hs-card {{ $slide['on_phone'] ? 'hs-card-phone' : '' }}" href="{{ LocalizedUrl::path('/products') }}#{{ $slide['key'] === 'kaarvia' ? 'kaarvia' : 'product-'.$slide['key'] }}" draggable="false" data-track-event="product_view" data-track-label="hero_{{ $slide['key'] }}">
                    <span class="hs-card-text" dir="{{ config('website.locales.'.app()->getLocale().'.direction', 'ltr') }}">
                        <strong><bdi>{{ __("showcase.items.{$slide['key']}.name") }}</bdi></strong>
                        <small>{{ __("showcase.items.{$slide['key']}.category") }}</small>
                    </span>
                    <img src="{{ $slide['image'] }}" width="{{ $slide['app'] ? 365 : ($slide['on_phone'] ? 390 : 720) }}" height="{{ $slide['app'] ? 778 : ($slide['on_phone'] ? 800 : 450) }}" alt="" draggable="false" decoding="async">
                </a>
            </li>
        @endforeach
    </ul>
    <div class="mx-wrap hs-foot">
        <div class="hs-captions" data-hs-captions>
            @foreach($slides as $slide)
                <p class="hs-caption {{ $loop->first ? 'is-active' : '' }}" data-hs-caption>
                    <strong><bdi dir="ltr">#{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</bdi>{{ __("showcase.items.{$slide['key']}.name") }}</strong>
                    <span>{{ __("showcase.items.{$slide['key']}.tagline") }}</span>
                </p>
            @endforeach
        </div>
        <div class="hs-controls" data-hs-controls hidden>
            <button type="button" data-hs-previous aria-label="{{ __('showcase.slides.previous') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-hs-pause aria-pressed="false" aria-label="{{ __('showcase.slides.pause') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="hs-pause" d="M9 6v12M15 6v12"/><path class="hs-play" d="M8 5.5v13l10.5-6.5z"/></svg></button>
            <button type="button" data-hs-next aria-label="{{ __('showcase.slides.next') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
</div>
