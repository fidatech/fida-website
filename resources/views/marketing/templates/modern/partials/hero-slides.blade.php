{{-- The home page slideshow: our systems on a curved wall. Links and texts are in the page itself; app.js moves the cards. --}}
@php
    use App\Support\LocalizedUrl;
    use App\Support\Showcase;
    $slides = Showcase::slides();
@endphp
<div class="hs" role="region" aria-roledescription="carousel" aria-label="{{ __('showcase.slides.label') }}" data-hero-slides>
    <ul class="hs-track" data-hs-track>
        @foreach($slides as $slide)
            <li class="hs-item {{ abs($slide['offset']) > 4 ? 'is-far' : '' }}" style="--i: {{ $slide['offset'] }}; --a: {{ $slide['colors'][0] }}; --b: {{ $slide['colors'][1] }}" data-hs-item>
                <a class="hs-card {{ $slide['on_phone'] ? 'hs-card-phone' : '' }}" href="{{ LocalizedUrl::path('/products') }}#{{ $slide['key'] === 'kaarvia' ? 'kaarvia' : 'product-'.$slide['key'] }}" draggable="false" data-track-event="product_view" data-track-label="hero_{{ $slide['key'] }}">
                    <strong><bdi>{{ __("showcase.items.{$slide['key']}.name") }}</bdi></strong>
                    <span class="mx-visually-hidden" dir="{{ config('website.locales.'.app()->getLocale().'.direction', 'ltr') }}">{{ __("showcase.items.{$slide['key']}.tagline") }}</span>
                    <span class="hs-screen"><img src="{{ $slide['image'] }}" width="{{ $slide['app'] ? 365 : ($slide['on_phone'] ? 390 : 720) }}" height="{{ $slide['app'] ? 778 : ($slide['on_phone'] ? 800 : 450) }}" alt="" draggable="false" decoding="async"></span>
                </a>
            </li>
        @endforeach
    </ul>
    <div class="hs-controls" data-hs-controls hidden>
        <button type="button" data-hs-previous aria-label="{{ __('showcase.slides.previous') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
        <button type="button" data-hs-pause aria-pressed="false" aria-label="{{ __('showcase.slides.pause') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="hs-pause" d="M9 6v12M15 6v12"/><path class="hs-play" d="M8 5.5v13l10.5-6.5z"/></svg></button>
        <button type="button" data-hs-next aria-label="{{ __('showcase.slides.next') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
    </div>
</div>
