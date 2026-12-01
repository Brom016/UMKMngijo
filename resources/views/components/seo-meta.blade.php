@props(['title', 'description', 'image' => null, 'canonical' => null, 'robots' => 'index, follow'])

<meta name="robots" content="{{ $robots }}">
<meta name="description" content="{{ Str::limit($description, 160) }}">
<link rel="canonical" href="{{ $canonical ?? url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $settings['site_name'] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ Str::limit($description, 200) }}">
@if ($image)
    <meta property="og:image" content="{{ str_starts_with($image, 'http') ? $image : asset('storage/'.ltrim($image, '/')) }}">
@endif
<meta property="og:url" content="{{ $canonical ?? url()->current() }}">
<meta property="og:locale" content="id_ID">
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ Str::limit($description, 200) }}">
@if ($image)
    <meta name="twitter:image" content="{{ str_starts_with($image, 'http') ? $image : asset('storage/'.ltrim($image, '/')) }}">
@endif

<title>{{ $title }}</title>
