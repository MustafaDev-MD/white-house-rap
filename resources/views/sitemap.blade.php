<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('about') }}</loc></url>
    <url><loc>{{ route('contact') }}</loc></url>
    <url><loc>{{ route('topics.index') }}</loc></url>
    @foreach (array_keys(config('topics')) as $slug)
        <url><loc>{{ route('topics.'.$slug) }}</loc></url>
    @endforeach
    @if (config('features.accounts') && config('features.membership'))
        <url><loc>{{ route('membership') }}</loc></url>
    @endif
</urlset>

