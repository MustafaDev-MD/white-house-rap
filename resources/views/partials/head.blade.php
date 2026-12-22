<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

@php($pageTitle = $metaTitle ?? (filled($title ?? null) ? $title.' | White House Rap' : 'White House Rap'))

<title>
    {{ $pageTitle }}
</title>

<link rel="icon" href="{{ asset('media/white-house-rap-favicon.png') }}" type="image/png" sizes="64x64">

@if (filled($description ?? null))
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
@endif

@if (filled($canonical ?? null))
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta name="robots" content="index, follow">
@else
    <meta name="robots" content="noindex, follow">
@endif

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@if ($useSystemAppearance ?? true)
    @fluxAppearance
@endif
