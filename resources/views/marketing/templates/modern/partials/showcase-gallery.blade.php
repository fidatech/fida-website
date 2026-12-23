{{-- A product's screens on a desktop monitor, with the topic's artwork behind it. All screens are in the page, one on top
     of the other, so choosing another one is instant. Without JavaScript the strip links open each screen. --}}
@php
    use App\Support\Showcase;
    use App\Support\TopicArt;
    $key = $item['key'];
    $shots = $item['shots'];
    $label = fn (string $shot) => __("showcase.items.{$key}.shots.{$shot}");
    $name = __("showcase.items.{$key}.name");
    $eager = $eager ?? false;
@endphp
<figure class="sc-gallery" style="--sc-accent: {{ $item['accent'] }}; {{ TopicArt::backdrop($key) }}" @unless($item['app']) data-showcase-gallery @endunless>
@if($item['app'])
    <div class="sc-backdrop">
        <ul class="sc-app-screens" aria-label="{{ __('showcase.screens') }}">
            @foreach($shots as $shot)
                <li>
                    <img src="{{ Showcase::image($item, $shot) }}" width="365" height="778" alt="{{ $name }}: {{ $label($shot) }}" loading="lazy" decoding="async">
                    <span aria-hidden="true">{{ $label($shot) }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    <figcaption>{{ __('showcase.store_note') }}</figcaption>
@else
    <div class="sc-backdrop {{ $item['phone'] ? 'sc-has-phone' : '' }}">
        <div class="sc-monitor">
            <div class="sc-display">
                @foreach($shots as $shot)
                    <img src="{{ Showcase::image($item, $shot) }}" srcset="{{ Showcase::image($item, $shot, true) }} 720w, {{ Showcase::image($item, $shot) }} 1440w" sizes="(max-width: 900px) 92vw, 640px"
                         width="1440" height="900" alt="{{ $name }}: {{ $label($shot) }}" @class(['is-shown' => $loop->first]) @if($loop->first && $eager) fetchpriority="high" @elseif($loop->first) loading="lazy" @else loading="lazy" aria-hidden="true" @endif decoding="async" data-showcase-screen>
                @endforeach
            </div>
            <span class="sc-stand" aria-hidden="true"></span>
        </div>
        @if($item['phone'])
            <div class="sc-phone">
                <img src="{{ Showcase::image($item, 'phone') }}" width="390" height="800" alt="{{ $name }}: {{ __('showcase.phone_view') }}" loading="lazy" decoding="async">
            </div>
        @endif
    </div>
    @if(count($shots) > 1)
        <ul class="sc-tabs" aria-label="{{ __('showcase.screens') }}">
            @foreach($shots as $shot)
                <li><a href="{{ Showcase::image($item, $shot) }}" data-showcase-thumb @if($loop->first) aria-current="true" @endif aria-label="{{ __('showcase.show_screen', ['name' => $label($shot)]) }}">{{ $label($shot) }}</a></li>
            @endforeach
        </ul>
    @endif
    <figcaption>{{ __('showcase.demo_note') }}</figcaption>
@endif
</figure>
