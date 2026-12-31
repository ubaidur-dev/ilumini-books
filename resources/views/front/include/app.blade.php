<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ilumini Books')</title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Alegreya:wght@700&family=Pacifico&family=Playball&family=Grand+Hotel&family=Norican&family=Kaushan+Script&family=Sour+Gummy:ital,wght@1,800&family=Fraunces:opsz,wght@9..144,700&family=Jost:wght@500&family=Karla:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap">

    
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/base.css') }}">
    
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/components/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/components/account.css') }}">
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/components/search.css') }}">
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/components/language.css') }}">
    
    <link rel="stylesheet" href="{{ asset('front/ilumini/css/style.css') }}">
    
    @foreach (($pageCss ?? []) as $css)
        <link rel="stylesheet" href="{{ asset('front/ilumini/css/pages/' . $css . '.css') }}">
    @endforeach
    @stack('styles')

    
    @php $faviconUrl = optional(\App\Models\Setting::where('key', 'favicon')->first())->getFirstMediaUrl('logos'); @endphp
    <link rel="icon" type="image/svg+xml" href="{{ asset('front/ilumini/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $faviconUrl ?: asset('front/ilumini/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('front/ilumini/apple-touch-icon.png') }}">
</head>

<body>

@include('front.include.header')

@yield('content')

@include('front.include.footer')


@if ($cmsBooksJson ?? null)
    <script>window.ILUMINI_BOOKS = {!! $cmsBooksJson !!};</script>
@endif
@if ($cmsColsJson ?? null)
    <script>window.ILUMINI_COLS = {!! $cmsColsJson !!};</script>
@endif

@if ($cmsPricingJson ?? null)
    <script>window.ILUMINI_PRICING = {!! $cmsPricingJson !!};</script>
@endif



<script>window.ILUMINI_USER = @json(auth()->check() ? \App\Http\Controllers\Auth\AuthController::userPayload(auth()->user()) : null);</script>


<script src="{{ asset('front/ilumini/js/custom.js') }}"></script>
<script src="{{ asset('front/ilumini/js/account.js') }}"></script>

@stack('scripts')


@includeIf('chatbot::widget')

</body>

</html>
