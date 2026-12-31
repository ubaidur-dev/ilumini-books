<!DOCTYPE html>
<html lang="en">

<head>

    
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    
    @php $faviconUrl = optional(\App\Models\Setting::where('key','favicon')->first())->getFirstMediaUrl('logos'); @endphp
    @if($faviconUrl)
        <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @endif

    
    <link rel="stylesheet" href="{{ asset('front/css/all.min.css') }}" />

    
    <link rel="stylesheet" href="{{ asset('front/css/custom.min.css') }}" />

    
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}" />
</head>


<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

@include('front.include.legacy-header')

@yield('content')

@include('front.include.legacy-footer')




<script src="{{ asset('front/js/all.min.js') }}"></script>


<script src="{{ asset('front/js/custom.min.js') }}"></script>

@stack('scripts')


@includeIf('chatbot::widget')

</body>

</html>
