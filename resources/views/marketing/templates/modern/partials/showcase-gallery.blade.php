{{-- Screens of one product: the main screen, a strip of the others, and its phone view when it has one.
     Without JavaScript the strip links open each screen; with it they swap the main screen. --}}
@php
    use App\Support\Showcase;
    $key = $item['key'];
    $shots = $item['shots'];
    $first = $shots[0];
    $label = fn (string $shot) => __("showcase.items.{$key}.shots.{$shot}");
    $name = __("showcase.items.{$key}.name");
    $eager = $eager ?? false;
@endphp
@if($item['app'])
<figure class="sc-gallery">
    <ul class="sc-app-screens" aria-label="{{ __('showcase.screens') }}">
        @foreach($shots as $shot)
            <li>
                <img src="{{ Showcase::image($item, $shot) }}" width="365" height="778" alt="{{ $name }}: {{ $label($shot) }}" loading="lazy" decoding="async">
                <span aria-hidden="true">{{ $label($shot) }}</span>
            </li>
        @endforeach
    </ul>
    <figcaption>{{ __('showcase.store_note') }}</figcaption>
</figure>
@else
<figure class="sc-gallery {{ $item['phone'] ? 'sc-gallery-phone' : '' }}" data-showcase-gallery>
    <div class="sc-stage">
        <div class="sc-frame">
            <span class="sc-frame-bar" aria-hidden="true"><i></i><i></i><i></i></span>
            <img src="{{ Showcase::image($item, $first) }}" srcset="{{ Showcase::image($item, $first, true) }} 720w, {{ Showcase::image($item, $first) }} 1440w" sizes="(max-width: 900px) 100vw, 720px"
                 width="1440" height="900" alt="{{ $name }}: {{ $label($first) }}" @if($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" data-showcase-main>
        </div>
        @if($item['phone'])
            <div class="sc-phone">
                <img src="{{ Showcase::image($item, 'phone') }}" width="390" height="800" alt="{{ $name }}: {{ __('showcase.phone_view') }}" loading="lazy" decoding="async">
            </div>
        @endif
    </div>
    @if(count($shots) > 1)
        <ul class="sc-thumbs" aria-label="{{ __('showcase.screens') }}">
            @foreach($shots as $shot)
                <li>
                    <a href="{{ Showcase::image($item, $shot) }}" data-showcase-thumb data-src="{{ Showcase::image($item, $shot) }}" data-srcset="{{ Showcase::image($item, $shot, true) }} 720w, {{ Showcase::image($item, $shot) }} 1440w" data-alt="{{ $name }}: {{ $label($shot) }}" @if($loop->first) aria-current="true" @endif aria-label="{{ __('showcase.show_screen', ['name' => $label($shot)]) }}">
                        <img src="{{ Showcase::image($item, $shot, true) }}" width="720" height="450" alt="" loading="lazy" decoding="async">
                        <span>{{ $label($shot) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
    <figcaption>{{ __('showcase.demo_note') }}</figcaption>
</figure>
@endif
