@extends('layouts.marketing')

@php
    use App\Support\LocalizedUrl;
    use App\Support\ModernIcons;
    use App\Support\ModernNav;

    $tracks = config('website.modern.academy_tracks', []);
    $trainingUrl = fn (string $interest) => LocalizedUrl::path('/contact').'?request=training&interest='.$interest.'#contact';
    $allSolutions = $solutionPages['software']->concat($solutionPages['infrastructure'])->keyBy('slug');
    $areas = collect(config('website.modern.home_areas', []))->map(fn (array $slugs) => collect($slugs)->map(fn (string $slug) => $allSolutions->get($slug))->filter());
@endphp

@section('content')
<section class="mx-hero">
    <div class="mx-wrap mx-headline">
        <p class="mx-headline-eyebrow">{{ __('modern.hero.eyebrow') }}</p>
        <h1>{{ __('modern.hero.title') }}</h1>
        <p class="mx-headline-lead">{{ __('modern.hero.short_lead') }}</p>
        <a class="mx-pill" href="{{ LocalizedUrl::path('/products') }}" data-track-event="cta_click" data-track-label="modern_hero_products">
            {{ __('modern.hero.secondary_count') }}
            <span aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
    </div>
    @include('marketing.templates.modern.partials.hero-slides')
    <div class="mx-wrap">
        <ol class="mx-four">
            @foreach(config('website.modern.hero_four', []) as $key => $url)
                <li><a href="{{ LocalizedUrl::path($url[0]).($url[1] ?? '') }}"><b><i>#</i>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</b><span>{{ __("modern.hero.four.{$key}") }}</span></a></li>
            @endforeach
        </ol>
    </div>
    <div class="mx-wrap">
        <dl class="mx-figures" aria-label="{{ __('modern.figures.label') }}">
            @foreach(config('website.modern.figures', []) as $figure)
                <div>
                    <dt>{{ __("modern.figures.{$figure['key']}") }}</dt>
                    <dd><bdi dir="ltr">{{ $figure['value'] ?? \App\Support\Showcase::count() }}</bdi></dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

@include('marketing.templates.modern.partials.showcase-feature')

@include('marketing.templates.modern.partials.showcase-upcoming')

<section class="mx-section" id="products" aria-labelledby="products-title">
    <div class="mx-wrap">
        <header class="mx-section-head">
            <h2 id="products-title">{{ __('showcase.title') }}</h2>
            <p>{{ __('showcase.intro') }}</p>
        </header>
        @include('marketing.templates.modern.partials.showcase-cards')
        <div class="mx-actions mx-actions-center">
            <a class="mx-button mx-button-dark" href="{{ LocalizedUrl::path('/products') }}">{{ __('showcase.all') }}</a>
            <a class="mx-button mx-button-light" href="{{ LocalizedUrl::path('/contact') }}?request=erp#contact">{{ __('modern.products.demo') }}</a>
        </div>
    </div>
</section>

<section class="mx-section mx-section-soft" id="academy" style="{{ \App\Support\TopicArt::margins('learning') }}">
    <div class="mx-wrap mx-academy">
        <div class="mx-academy-panel">
            <h2>{{ __('modern.academy.title') }}</h2>
            <p>{{ __('modern.academy.lead') }}</p>
            <div class="mx-academy-teams">
                <h3>{{ __('modern.academy.teams_title') }}</h3>
                <p>{{ __('modern.academy.teams_description') }}</p>
                <a class="mx-button mx-button-primary" href="{{ $trainingUrl('academy-organizations') }}" data-track-event="cta_click" data-track-label="modern_academy_teams">{{ __('modern.academy.cta_team') }}</a>
            </div>
        </div>
        <ul class="mx-tracks" aria-label="{{ __('modern.academy.tracks_label') }}">
            @foreach($tracks as $track)
                <li>
                    <a href="{{ $trainingUrl('academy-'.$track) }}">
                        <h3>{{ __("modern.academy.tracks.{$track}.title") }}</h3>
                        <p>{{ __("modern.academy.tracks.{$track}.description") }}</p>
                        <span>{{ __('modern.academy.cta_course') }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="mx-section" id="what-we-do" style="{{ \App\Support\TopicArt::margins('software', 'infrastructure') }}" aria-labelledby="what-we-do-title">
    <div class="mx-wrap">
        <header class="mx-section-head">
            <h2 id="what-we-do-title">{{ __('modern.bento.title') }}</h2>
            <p>{{ __('modern.bento.intro') }}</p>
        </header>
        @foreach($areas as $area => $details)
            <section class="mx-area" aria-labelledby="area-{{ $area }}">
                <div class="mx-area-intro">
                    <h3 id="area-{{ $area }}">{{ __("modern.pillars.{$area}.title") }}</h3>
                    <p>{{ __("modern.pillars.{$area}.description") }}</p>
                </div>
                <ul class="mx-area-cards">
                    @foreach($details as $navPage)
                        <li>
                            <a href="{{ LocalizedUrl::path('/'.$navPage->slug) }}">
                                <span class="mx-area-icon">{!! ModernIcons::svg(ModernIcons::forSlug($navPage->slug), 24) !!}</span>
                                <strong>{{ ModernNav::label($navPage->translation('title')) }}</strong>
                                <span>{{ __("modern.bento.notes.{$navPage->slug}") }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>

    <section class="mx-belt" aria-labelledby="industries-title" data-belt>
        <div class="mx-wrap mx-belt-head">
            <h3 id="industries-title">{{ __('modern.bento.industries_title') }}</h3>
            <a href="{{ LocalizedUrl::path('/industries') }}">{{ __('modern.bento.industries_cta') }}</a>
            <div class="hs-controls" data-belt-controls hidden>
                <button type="button" data-belt-pause aria-pressed="false" aria-label="{{ __('modern.bento.industries_pause') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="hs-pause" d="M9 6v12M15 6v12"/><path class="hs-play" d="M8 5.5v13l10.5-6.5z"/></svg></button>
            </div>
        </div>
        <div class="mx-belt-track" data-belt-track>
            <ul>
                @foreach($industryPages as $navPage)
                    <li><a href="{{ LocalizedUrl::path('/'.$navPage->slug) }}">{!! ModernIcons::svg(ModernIcons::forSlug($navPage->slug), 26) !!}<span>{{ ModernNav::industryShortName($navPage->translation('title')) }}</span></a></li>
                @endforeach
            </ul>
        </div>
    </section>
</section>

<section class="mx-section mx-section-soft" id="process" style="{{ \App\Support\TopicArt::margins('contact', 'factory') }}">
    <div class="mx-wrap">
        <header class="mx-section-head">
            <h2>{{ __('modern.process.title') }}</h2>
            <p>{{ __('website.editorial.process_intro') }}</p>
        </header>
        <ol class="mx-steps">
            @foreach(__('website.editorial.steps') as $step)
                <li>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['description'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

@include('marketing.templates.modern.partials.contact')
@endsection
