@extends('front.include.app')

@section('title', $pageData['Our Story']['Meta Title'] ?? 'Our Story · Ilumini Books')

@php
    $pageCss = ['our-story'];
@endphp

@section('content')

    <main id="top">
        <section class="section story-body">
            <div class="wrap story-wrap">
                <h1 class="story-h1">Our <span class="magic">Story</span></h1>
                <p class="story-open">{{ $pageData['Our Story']['Opening'] ?? 'Every child has a story worth telling.' }}</p>
                <p class="story-lead">{{ $pageData['Our Story']['Lead'] ?? 'At Ilumini Books, we believe every child deserves to see themselves as the hero of an extraordinary story.' }}</p>
                {!! $pageData['Our Story']['Paragraphs'] ?? '<p>Born from a love of storytelling and the joy of watching children discover the world, Ilumini began with a simple dream: to create books that would make every child feel special.</p><p>As a writer and grandmother, I have always believed that stories have the power to shape how children see themselves and the world around them. I wanted to bring that belief to life through books filled with imagination, discovery, and meaningful lessons.</p><p>Today, we create beautifully illustrated, personalized books where children become part of the adventure. Each story is thoughtfully crafted to celebrate what makes every child unique, encouraging them to dream, explore, and believe in themselves.</p><p>More than just books, we hope to create lasting memories, meaningful connections, and stories children will treasure for years to come.</p>' !!}
            </div>
            <div class="wrap story-books" aria-hidden="true">
                <img src="{{ $pageData['Our Story']['Image 1'] ?? asset('front/ilumini/img/story-max.webp') }}" alt="">
                <img src="{{ $pageData['Our Story']['Image 2'] ?? asset('front/ilumini/img/story-steve.webp') }}" alt="">
                <img src="{{ $pageData['Our Story']['Image 3'] ?? asset('front/ilumini/img/story-anna.webp') }}" alt="">
            </div>
            <div class="wrap story-close">
                <div class="story-quote">{!! $pageData['Our Story']['Quote'] ?? 'Because some stories are more than stories. <span class="nb">They become <span class="magic">part of us.</span></span>' !!}</div>
                <a class="pill ink" href="{{ route('front.our-books') }}">{{ $pageData['Our Story']['Button Text'] ?? 'Explore Our Books' }}</a>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
@endsection
