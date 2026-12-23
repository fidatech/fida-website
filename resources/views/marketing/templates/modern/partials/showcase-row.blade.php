{{-- One product on the products page: its screens beside what it does. --}}
@php $t = 'showcase.items.'.$item['key']; @endphp
<article class="sc-row" id="product-{{ $item['key'] }}" aria-labelledby="product-{{ $item['key'] }}-title" style="--sc-accent: {{ $item['accent'] }}">
    <div class="sc-copy">
        <p class="sc-category">{{ __("{$t}.category") }}</p>
        <h2 id="product-{{ $item['key'] }}-title">{{ __("{$t}.name") }}</h2>
        <p class="sc-tagline">{{ __("{$t}.tagline") }}</p>
        <p>{{ __("{$t}.summary") }}</p>
        <ul class="sc-points">
            @foreach(__("{$t}.points") as $point)<li>{{ $point }}</li>@endforeach
        </ul>
        @include('marketing.templates.modern.partials.showcase-links', ['item' => $item, 'primary' => false])
    </div>
    @include('marketing.templates.modern.partials.showcase-gallery', ['item' => $item])
</article>
