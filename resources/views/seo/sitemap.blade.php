@php echo '<'.'?xml version="1.0" encoding="UTF-8"?'.'>'; @endphp
{{-- Every language version is an entry of its own, and each one lists all versions, as Google asks for translated pages. --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    @foreach($entries as $entry)
        @foreach(array_keys(config('website.locales')) as $entryLocale)
        <url>
            <loc>{{ App\Support\LocalizedUrl::path($entry['path'], $entryLocale) }}</loc>
            @if($entry['last_modified'])<lastmod>{{ $entry['last_modified']->toAtomString() }}</lastmod>@endif
            @if($entry['change_frequency'])<changefreq>{{ $entry['change_frequency'] }}</changefreq>@endif
            <priority>{{ $entry['priority'] }}</priority>
            @foreach(config('website.locales') as $locale => $language)
                <xhtml:link rel="alternate" hreflang="{{ $language['hreflang'] ?? $locale }}" href="{{ App\Support\LocalizedUrl::path($entry['path'], $locale) }}" />
            @endforeach
            <xhtml:link rel="alternate" hreflang="x-default" href="{{ App\Support\LocalizedUrl::path($entry['path'], config('website.default_locale')) }}" />
            @foreach($entry['images'] ?? [] as $image)
                <image:image><image:loc>{{ $image }}</image:loc></image:image>
            @endforeach
        </url>
        @endforeach
    @endforeach
</urlset>
