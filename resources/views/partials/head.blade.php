<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' | White House Rap' : 'White House Rap' }}
</title>

<link rel="icon" href="{{ asset('media/white-house-rap-favicon.png') }}" type="image/png" sizes="64x64">

@if (filled($description ?? null))
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ filled($title ?? null) ? $title.' | White House Rap' : 'White House Rap' }}">
    <meta property="og:description" content="{{ $description }}">
@endif

@if (filled($canonical ?? null))
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:url" content="{{ $canonical }}">
@else
    <meta name="robots" content="noindex, follow">
@endif

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
