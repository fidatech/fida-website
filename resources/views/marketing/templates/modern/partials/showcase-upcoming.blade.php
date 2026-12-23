{{-- A product that is announced and not on sale yet. --}}
@php use App\Support\LocalizedUrl; $upcoming = config('website.upcoming'); $t = 'showcase.upcoming'; @endphp
@if($upcoming)
<section class="mx-section mx-section-tight" id="upcoming" aria-labelledby="upcoming-title">
    <div class="mx-wrap">
        <div class="sc-upcoming">
            <div class="sc-copy">
                <p class="sc-eyebrow"><b>{{ __("{$t}.tag") }}</b>{{ __("{$t}.status") }}</p>
                <h2 id="upcoming-title">{{ __("{$t}.name") }}</h2>
                <p class="sc-tagline">{{ __("{$t}.tagline") }}</p>
                <p>{{ __("{$t}.summary") }}</p>
                <ul class="sc-points">
                    @foreach(__("{$t}.points") as $point)<li>{{ $point }}</li>@endforeach
                </ul>
                <a class="mx-button mx-button-light" href="{{ LocalizedUrl::path('/contact') }}?request=erp&interest={{ $upcoming['key'] }}#contact" data-track-event="cta_click" data-track-label="upcoming_{{ $upcoming['key'] }}">{{ __("{$t}.cta") }}</a>
            </div>
            <figure class="sc-gallery" style="--sc-accent: #1d4ed8; {{ \App\Support\TopicArt::backdrop($upcoming['key']) }}">
                <div class="sc-backdrop">
                    <div class="sc-monitor">
                        <div class="sc-display"><img class="is-shown" src="{{ asset($upcoming['image'].'.webp') }}" srcset="{{ asset($upcoming['image'].'-720.webp') }} 720w, {{ asset($upcoming['image'].'.webp') }} 1440w" sizes="(max-width: 900px) 100vw, 640px" width="1440" height="900" alt="{{ __("{$t}.name") }}: {{ __("{$t}.note") }}" loading="lazy" decoding="async"></div>
                        <span class="sc-stand" aria-hidden="true"></span>
                    </div>
                </div>
                <figcaption>{{ __("{$t}.note") }}</figcaption>
            </figure>
        </div>
    </div>
</section>
@endif
