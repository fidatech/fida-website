{{-- Kaarvia, shown first on the home and products pages. --}}
@php $item = \App\Support\Showcase::find('kaarvia'); $t = 'showcase.items.kaarvia'; @endphp
@if($item)
<section class="mx-section sc-feature" id="kaarvia" style="{{ \App\Support\TopicArt::margins('ai') }}" aria-labelledby="kaarvia-title">
    <div class="mx-wrap sc-feature-grid">
        <div class="sc-copy">
            <p class="sc-eyebrow"><b>{{ __('showcase.featured_tag') }}</b>{{ __('showcase.featured_eyebrow') }}</p>
            <h2 id="kaarvia-title">{{ __("{$t}.name") }} <small>{{ __("{$t}.category") }}</small></h2>
            <p class="sc-tagline">{{ __("{$t}.tagline") }}</p>
            <p>{{ __("{$t}.summary") }}</p>
            <ul class="sc-points">
                @foreach(__("{$t}.points") as $point)<li>{{ $point }}</li>@endforeach
            </ul>
            @include('marketing.templates.modern.partials.showcase-links', ['item' => $item])
            <p class="sc-aside">{{ __('showcase.featured_chat') }}</p>
        </div>
        @include('marketing.templates.modern.partials.showcase-gallery', ['item' => $item, 'eager' => $eager ?? false])
    </div>
</section>
@endif
