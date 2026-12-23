@php
    use App\Support\LocalizedUrl;

    $mapUrl = 'https://www.google.com/maps/search/?api=1&query=34.5143264%2C69.1840542';
    $whatsapp = preg_replace('/\D+/', '', (string) config('website.whatsapp'));
    $newTab = __('modern.footer.new_tab');
    $footerProducts = collect(config('website.products', []))->keyBy('key')->only(config('website.footer_products', []));
    $columns = [
        'work' => ['/solutions' => 'solutions', '/services' => 'services', '/industries' => 'industries', '/contact?request=training#contact' => 'academy', '/request-for-quotation' => 'rfq'],
        'company' => ['/about' => 'about', '/projects' => 'projects', '/pricing' => 'pricing', '/articles' => 'articles', '/company-facts' => 'facts'],
    ];
    $href = function (string $path): string {
        [$base, $rest] = array_pad(explode('?', $path, 2), 2, null);

        return LocalizedUrl::path($base).($rest ? '?'.$rest : '');
    };
@endphp
<footer class="mx-footer" aria-label="{{ __('modern.footer.label') }}">
    <div class="mx-wrap">
        <div class="mx-footer-cta">
            <div>
                <h2>{{ __('modern.footer.cta_title') }}</h2>
                <p>{{ __('modern.footer.cta_text') }}</p>
            </div>
            <a class="mx-button mx-button-primary" href="{{ LocalizedUrl::path('/contact') }}#contact" data-track-event="cta_click" data-track-label="footer_proposal">{{ __('modern.footer.cta_button') }}</a>
        </div>

        <div class="mx-footer-grid">
            <div class="mx-footer-brand">
                <a class="mx-footer-name" href="{{ LocalizedUrl::path('/') }}">@include('marketing.templates.modern.partials.logo', ['uid' => 'footer', 'height' => 34, 'light' => true]) <span>{{ config('website.name') }}</span></a>
                <p>{{ __('modern.footer.description') }}</p>
            </div>

            <nav aria-labelledby="footer-products">
                <h3 id="footer-products">{{ __('modern.footer.products') }}</h3>
                <ul>
                    @foreach(config('website.footer_products', []) as $key)
                        @continue(! $footerProducts->has($key))
                        <li><a href="{{ LocalizedUrl::path($footerProducts[$key]['url']) }}">{{ __("showcase.items.{$key}.name") }}</a></li>
                    @endforeach
                    <li><a class="mx-footer-all" href="{{ LocalizedUrl::path('/products') }}">{{ __('modern.nav.all_products') }}</a></li>
                </ul>
            </nav>

            @foreach($columns as $column => $links)
                <nav aria-labelledby="footer-{{ $column }}">
                    <h3 id="footer-{{ $column }}">{{ __("modern.footer.{$column}") }}</h3>
                    <ul>
                        @foreach($links as $path => $label)
                            <li><a href="{{ $href($path) }}">{{ __("modern.nav.{$label}") }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach

            <div class="mx-footer-contact">
                <h3>{{ __('modern.footer.contact') }}</h3>
                <address>
                    <dl>
                        @if($whatsapp)
                            <div><dt>{{ __('modern.footer.whatsapp') }}</dt><dd><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer"><bdi dir="ltr">+{{ $whatsapp }}</bdi><span class="mx-visually-hidden"> ({{ $newTab }})</span></a></dd></div>
                        @endif
                        <div><dt>{{ __('modern.footer.phone') }}</dt><dd><a href="tel:{{ config('website.phone') }}"><bdi dir="ltr">{{ config('website.phone') }}</bdi></a></dd></div>
                        <div><dt>{{ __('modern.footer.email') }}</dt><dd><a href="mailto:{{ config('website.email') }}"><bdi dir="ltr">{{ config('website.email') }}</bdi></a></dd></div>
                        <div><dt>{{ __('modern.footer.office') }}</dt><dd><a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">{{ \App\Support\ModernNav::address() }}<span class="mx-visually-hidden"> ({{ $newTab }})</span></a></dd></div>
                    </dl>
                </address>
            </div>
        </div>

        <div class="mx-footer-meta">
            <nav aria-label="{{ __('modern.footer.language') }}">
                <ul>
                    @foreach(config('website.locales') as $code => $language)
                        <li><a href="{{ LocalizedUrl::current($code) }}" hreflang="{{ $language['hreflang'] ?? $code }}" lang="{{ $code }}" @if($code === app()->getLocale()) aria-current="true" @endif>{{ $language['native'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            @if(config('website.official_profiles'))
                <nav aria-label="{{ __('modern.footer.follow') }}">
                    <ul>
                        @foreach(config('website.official_profiles') as $network => $profileUrl)
                            <li><a href="{{ $profileUrl }}" target="_blank" rel="me noopener">{{ ['linkedin' => 'LinkedIn', 'github' => 'GitHub'][$network] ?? ucfirst($network) }}<span class="mx-visually-hidden"> ({{ $newTab }})</span></a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>

        <div class="mx-footer-bottom">
            <p>© {{ now()->year }} {{ config('website.name') }}. {{ __('modern.footer.rights') }}</p>
            <a href="{{ LocalizedUrl::path('/privacy-policy') }}">{{ __('modern.footer.privacy') }}</a>
        </div>
    </div>
</footer>
