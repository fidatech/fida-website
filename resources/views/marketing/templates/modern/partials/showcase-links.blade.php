@php use App\Support\Showcase; use App\Support\LocalizedUrl; $primary = $primary ?? true; $own = $own ?? false; @endphp
<div class="mx-actions sc-actions">
    @if($item['site'])
        <a class="mx-button {{ $primary ? 'mx-button-primary' : 'mx-button-dark' }}" href="{{ $item['site'] }}" target="_blank" rel="noopener" data-track-event="product_site" data-track-label="{{ $item['key'] }}">{{ $item['app'] ? __('showcase.visit_store') : __('showcase.visit', ['host' => Showcase::host($item['site'])]) }} <span aria-hidden="true">↗</span></a>
    @else
        <a class="mx-button {{ $primary ? 'mx-button-primary' : 'mx-button-dark' }}" href="{{ LocalizedUrl::path('/contact') }}?request=erp&interest={{ $item['key'] }}#contact" data-track-event="cta_click" data-track-label="demo_{{ $item['key'] }}">{{ __('showcase.ask_demo') }}</a>
    @endif
    @if($item['page'] && ! $own)
        <a class="mx-button mx-button-light" href="{{ LocalizedUrl::path('/'.$item['page']) }}">{{ __('showcase.details') }}</a>
    @elseif($item['site'])
        <a class="mx-button mx-button-light" href="{{ LocalizedUrl::path('/contact') }}?request=erp&interest={{ $item['key'] }}#contact">{{ __('showcase.ask_demo') }}</a>
    @endif
</div>
