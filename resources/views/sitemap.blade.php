<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('topics.index') }}</loc></url>
    @foreach (array_keys(config('topics')) as $slug)
        <url><loc>{{ route('topics.'.$slug) }}</loc></url>
    @endforeach
    <url><loc>{{ route('membership') }}</loc></url>
</urlset>

