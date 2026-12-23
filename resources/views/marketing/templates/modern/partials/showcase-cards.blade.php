{{-- The products as cards with a real screen each (home page). --}}
@php use App\Support\Showcase; use App\Support\LocalizedUrl; @endphp
<ul class="sc-cards">
    @foreach(Showcase::all() as $key => $item)
        @continue($key === 'kaarvia')
        <li style="--sc-accent: {{ $item['accent'] }}; {{ \App\Support\TopicArt::backdrop($key) }}">
            <a href="{{ LocalizedUrl::path('/products') }}#product-{{ $key }}" data-track-event="product_view" data-track-label="{{ $key }}">
                @if($item['app'])
                    <span class="sc-card-shot sc-card-app">
                        @foreach(array_slice($item['shots'], 0, 3) as $shot)
                            <img src="{{ Showcase::image($item, $shot) }}" width="365" height="778" alt="{{ $loop->first ? __("showcase.items.{$key}.name").': '.__("showcase.items.{$key}.shots.{$shot}") : '' }}" loading="lazy" decoding="async">
                        @endforeach
                    </span>
                @else
                    <span class="sc-card-shot"><img src="{{ Showcase::image($item, $item['shots'][0], true) }}" width="720" height="450" alt="{{ __("showcase.items.{$key}.name") }}: {{ __("showcase.items.{$key}.shots.{$item['shots'][0]}") }}" loading="lazy" decoding="async"></span>
                @endif
                <span class="sc-card-body">
                    <small>{{ __("showcase.items.{$key}.category") }}</small>
                    <strong>{{ __("showcase.items.{$key}.name") }}</strong>
                    <span>{{ __("showcase.items.{$key}.tagline") }}</span>
                    @if($item['site'])<em dir="ltr">{{ $item['app'] ? 'App Store' : Showcase::host($item['site']) }}</em>@endif
                </span>
            </a>
        </li>
    @endforeach
</ul>
