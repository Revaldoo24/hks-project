@props([
    'meta' => [],
    'locale' => app()->getLocale(),
])

<title>{{ data_get($meta, 'title', config('app.name')) }}</title>
@if (data_get($meta, 'description'))
    <meta name="description" content="{{ data_get($meta, 'description') }}">
@endif
<link rel="canonical" href="{{ url()->current() }}">

@foreach (\App\Support\LocaleSwitcher::alternateUrls() as $lang => $href)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach
