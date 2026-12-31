@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'Our Books · Ilumini Books')

@php
    $pageCss = ['our-books'];
    $p = fn($b) => route('front.personalize') . '?b=' . $b;

    $defaultCollections = [
        ['Title' => 'Magical Adventures', 'Slug' => 'magical'],
        ['Title' => 'Heroes of Faith', 'Slug' => 'faith'],
        ['Title' => 'The Feelings Club', 'Slug' => 'feelings'],
        ['Title' => "Nature's Wonders", 'Slug' => 'nature'],
        ['Title' => 'The Love We Share', 'Slug' => 'love'],
    ];

    $defaultBooks = [
        ['Image' => asset('front/ilumini/img/books/mag-max.webp'), 'Title' => 'Max and The Secret of The Stars', 'Subtitle' => 'A universe of endless possibilities', 'Collection Slug' => 'magical', 'Book Key' => 'mag-max'],
        ['Image' => asset('front/ilumini/img/books/mag-michelle.webp'), 'Title' => "Michelle and the Dragon's Secret", 'Subtitle' => 'How a little spark of kindness changed a kingdom', 'Collection Slug' => 'magical', 'Book Key' => 'mag-michelle'],
        ['Image' => asset('front/ilumini/img/books/mag-leo.webp'), 'Title' => 'Leo and The Lost Treasure', 'Subtitle' => 'A map, a mystery and a brave little explorer', 'Collection Slug' => 'magical', 'Book Key' => 'mag-leo'],
        ['Image' => asset('front/ilumini/img/books/mag-sophie.webp'), 'Title' => 'Sophie & The Enchanted Forest', 'Subtitle' => 'A magical night among fireflies and friends', 'Collection Slug' => 'magical', 'Book Key' => 'mag-sophie'],
        ['Image' => asset('front/ilumini/img/books/faith-adam.webp'), 'Title' => 'Adam Meets Abraham', 'Subtitle' => 'Discovering the one who made it all', 'Collection Slug' => 'faith', 'Book Key' => 'faith-adam'],
        ['Image' => asset('front/ilumini/img/books/faith-michael.webp'), 'Title' => 'Michael Meets Moses', 'Subtitle' => 'The beginning of an extraordinary journey', 'Collection Slug' => 'faith', 'Book Key' => 'faith-michael'],
        ['Image' => asset('front/ilumini/img/books/faith-nathan.webp'), 'Title' => 'Nathan Meets David', 'Subtitle' => 'A story of courage and believing in God', 'Collection Slug' => 'faith', 'Book Key' => 'faith-nathan'],
        ['Image' => asset('front/ilumini/img/books/faith-salo.webp'), 'Title' => 'Salo Meets Joseph', 'Subtitle' => 'A story of faith, forgiveness, and resilience', 'Collection Slug' => 'faith', 'Book Key' => 'faith-salo'],
        ['Image' => asset('front/ilumini/img/books/feel-alex.webp'), 'Title' => "Alex's Big Feelings", 'Subtitle' => 'Learning to understand every feeling', 'Collection Slug' => 'feelings', 'Book Key' => 'feel-alex'],
        ['Image' => asset('front/ilumini/img/books/feel-anna.webp'), 'Title' => 'Anna and the Tantrum Queen', 'Subtitle' => 'When big feelings try to take the crown', 'Collection Slug' => 'feelings', 'Book Key' => 'feel-anna'],
        ['Image' => asset('front/ilumini/img/books/feel-max.webp'), 'Title' => "Max's Emotion Doors", 'Subtitle' => 'Every feeling opens a new door', 'Collection Slug' => 'feelings', 'Book Key' => 'feel-max'],
        ['Image' => asset('front/ilumini/img/books/feel-sophie.webp'), 'Title' => 'Sophie and the Not So Perfect Day', 'Subtitle' => 'Finding joy in little imperfections', 'Collection Slug' => 'feelings', 'Book Key' => 'feel-sophie'],
        ['Image' => asset('front/ilumini/img/books/nat-wind2.webp'), 'Title' => 'Hello Wind', 'Subtitle' => 'Daniel and the magic of letting go', 'Collection Slug' => 'nature', 'Book Key' => 'nat-wind2'],
        ['Image' => asset('front/ilumini/img/books/nat-bee.webp'), 'Title' => "Hello Bee... I'm Carol", 'Subtitle' => 'Little wings, big purpose', 'Collection Slug' => 'nature', 'Book Key' => 'nat-bee'],
        ['Image' => asset('front/ilumini/img/books/nat-steve.webp'), 'Title' => 'Steve and The Magic of Becoming', 'Subtitle' => 'Every change holds something beautiful', 'Collection Slug' => 'nature', 'Book Key' => 'nat-steve'],
        ['Image' => asset('front/ilumini/img/books/nat-anna.webp'), 'Title' => "Anna's Little Seed Adventure", 'Subtitle' => 'Little seed, big dreams', 'Collection Slug' => 'nature', 'Book Key' => 'nat-anna'],
        ['Image' => asset('front/ilumini/img/books/love-elliot.webp'), 'Title' => 'Elliot and His Baby Brother', 'Subtitle' => 'The joy of becoming a big brother', 'Collection Slug' => 'love', 'Book Key' => 'love-elliot'],
        ['Image' => asset('front/ilumini/img/books/love-lily.webp'), 'Title' => "Lily and Emma's Secret Garden", 'Subtitle' => 'Sisters, secrets and a garden of wonder', 'Collection Slug' => 'love', 'Book Key' => 'love-lily'],
        ['Image' => asset('front/ilumini/img/books/love-oliver.webp'), 'Title' => "Oliver and Ethan's Big Adventure", 'Subtitle' => 'Brothers on the adventure of a lifetime', 'Collection Slug' => 'love', 'Book Key' => 'love-oliver'],
        ['Image' => asset('front/ilumini/img/books/love-val2.webp'), 'Title' => 'Val and Naomi: A Love That Grows', 'Subtitle' => 'Welcoming a new little sister with love', 'Collection Slug' => 'love', 'Book Key' => 'love-val2'],
    ];

    
    
    
    
    $collections = !empty($collections) ? $collections : $defaultCollections;
    $books = !empty($books) ? $books : $defaultBooks;
@endphp

@section('content')

    <main id="top">
        <section class="section ob-body">
            <div class="wrap">
                <div class="ob-intro">
                    <h1 class="ob-h1">{{ $pageData['Intro']['Heading'] ?? 'Our Books' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? 'Personalized stories where your child becomes the hero. Find the perfect adventure for your little one, in English or Spanish.' !!}</div>
                </div>
                <div class="ob-sub">
                    <div class="ob-sub-text"><span class="ob-sub-tag">{{ $pageData['Subscription']['Tag'] ?? 'Save $40' }}</span>
                        <h2>{{ $pageData['Subscription']['Heading'] ?? 'The 4-Book Subscription' }}</h2>
                        <div>{!! $pageData['Subscription']['Paragraph'] ?? ('Get ' . ($subPricing['bookCount'] ?? 4) . ' personalized stories for just <b>$' . number_format($subPricing['hardcover'] ?? 26.99, 2) . ' each</b> instead of $36.99, or <b>$' . number_format($subPricing['softcover'] ?? 21.99, 2) . '</b> in softcover. Choose a full collection or mix & match books from different collections, then get them all at once or one a month.') !!}</div>
                    </div>
                    <div class="ob-sub-btns"><a class="pill ink" href="#" id="sub-start">{{ $pageData['Subscription']['Start Button Text'] ?? 'Start Subscription' }}</a><a
                            class="pill ob-mixbtn" href="#" id="mix-start">{{ $pageData['Subscription']['Mix Button Text'] ?? 'Mix & Match 4 Books' }}</a></div>
                </div>
                <div class="ob-filters" role="group" aria-label="Filter by collection"><button class="ob-filter is-on"
                        type="button" data-f="all" aria-pressed="true">All</button>
                    @foreach ($collections as $collection)
                        <button class="ob-filter" type="button" data-f="{{ $collection['Slug'] ?? '' }}" aria-pressed="false">{{ $collection['Title'] ?? '' }}</button>
                    @endforeach
                </div>
                <div class="mix-hint">{!! $pageData['Mix And Match']['Hint'] ?? ('Mix & Match: tap "Add" on any ' . ($subPricing['bookCount'] ?? 4) . ' books. With monthly delivery, they ship in the order you pick them.') !!}</div>
                <ul class="ob-grid" id="ob-grid">
                    @foreach ($collections as $collection)
                        @foreach ($books as $book)
                            @continue(($book['Collection Slug'] ?? '') !== ($collection['Slug'] ?? ''))
                            <li class="ob-card" data-col="{{ $book['Collection Slug'] ?? '' }}"><a class="ob-art" href="{{ $p($book['Book Key'] ?? '') }}"
                                    aria-label="{{ $book['Title'] ?? '' }}"><img src="{{ $book['Image'] ?? '' }}"
                                        alt="Cover of {{ $book['Title'] ?? '' }}" loading="lazy"></a><span
                                    class="ob-tag">{{ $collection['Title'] ?? '' }}</span>
                                <h3>{{ $book['Title'] ?? '' }}</h3>
                                <p>{{ $book['Subtitle'] ?? '' }}</p><a class="ob-price-btn"
                                    href="{{ $p($book['Book Key'] ?? '') }}"><small>Hardcover</small> ${{ number_format($book['Hardcover Price'] ?? 36.99, 2) }}</a><a class="ob-soft"
                                    href="{{ $p($book['Book Key'] ?? '') }}&amp;cover=soft">Softcover ${{ number_format($book['Softcover Price'] ?? 31.99, 2) }}</a><button type="button"
                                    class="ob-add" aria-label="Add {{ $book['Title'] ?? '' }} to your {{ $subPricing['bookCount'] ?? 4 }} books">+
                                    Add</button>
                            </li>
                        @php
                            
                            
                            
                            $colBookCount = collect($books)->where('Collection Slug', $collection['Slug'] ?? '')->count() ?: ($subPricing['bookCount'] ?? 4);
                        @endphp
                        @endforeach
                        <li class="ob-subrow" data-col="{{ $collection['Slug'] ?? '' }}"><a class="ob-subbtn" href="#" data-sub="{{ $collection['Slug'] ?? '' }}"><span
                                    class="ob-subname">Subscribe to {{ $collection['Title'] ?? '' }}</span><span class="ob-subdeal">{{ $colBookCount }}
                                    books &middot; <b>${{ number_format($subPricing['hardcover'] ?? 26.99, 2) }}</b> each</span></a></li>
                    @endforeach
                </ul>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
    <div class="sm-back" id="sm" hidden>
        <div class="sm" role="dialog" aria-modal="true" aria-labelledby="sm-title">
            <button class="sm-x" type="button" id="sm-x" aria-label="Close">&times;</button>
            <h2 id="sm-title">Start Your Subscription</h2>
            <div id="sm-pick">
                <p class="sm-label">Choose a collection</p>
                <div class="sm-cols" id="sm-cols">
                    @foreach ($collections as $collection)
                        <button type="button" data-c="{{ $collection['Slug'] ?? '' }}">{{ $collection['Title'] ?? '' }}</button>
                    @endforeach
                    <button type="button" class="sm-mix">Mix &amp; Match</button>
                </div>
            </div>
            <div class="sm-covers" id="sm-covers"></div>
            <p class="sm-label">Choose your cover</p>
            <div class="sm-cover" role="radiogroup" aria-label="Cover">
                <label><input type="radio" name="sm-cover" value="hard" checked><span>Hardcover<small>${{ number_format($subPricing['hardcover'] ?? 26.99, 2) }}
                            each</small></span></label>
                <label><input type="radio" name="sm-cover" value="soft"><span>Softcover<small>${{ number_format($subPricing['softcover'] ?? 21.99, 2) }}
                            each</small></span></label>
            </div>
            <p class="sm-label">How would you like them delivered?</p>
            <div class="sm-opts">
                <label class="sm-opt"><input type="radio" name="sm-del" value="once" checked><span><b>All {{ $subPricing['bookCount'] ?? 4 }} at
                            once</b><small>Paid today, shipped together</small></span><em
                        id="sm-p-once">${{ number_format(($subPricing['hardcover'] ?? 26.99) * ($subPricing['bookCount'] ?? 4), 2) }}</em></label>
                <label class="sm-opt"><input type="radio" name="sm-del" value="monthly"><span><b>One book a
                            month</b><small>Charged as each book ships, for {{ $subPricing['bookCount'] ?? 4 }} months</small></span><em
                        id="sm-p-mo">${{ number_format($subPricing['hardcover'] ?? 26.99, 2) }}/mo</em></label>
            </div>
            <p class="sm-save" id="sm-save">${{ number_format($subPricing['hardcover'] ?? 26.99, 2) }} per book instead of $36.99 &middot; <b>You save ${{ $subPricing['save'] ?? 40 }}</b></p>
            <button class="sm-go" type="button" id="sm-go">Continue</button>
            <p class="sm-done" id="sm-done" hidden>Great choice! Next you&rsquo;ll add their name and photo.</p>
        </div>
    </div>
    <div class="mix-tray" id="mix-tray" hidden>
        <div class="mix-slots" id="mix-slots">@for ($i = 0; $i < ($subPricing['bookCount'] ?? 4); $i++)<span class="mix-slot"></span>@endfor</div>
        <div class="mix-info"><b id="mix-count">0 of {{ $subPricing['bookCount'] ?? 4 }} books</b><small id="mix-msg">Pick any {{ $subPricing['bookCount'] ?? 4 }}, from any
                collection.</small>
        </div>
        <button class="sm-go" type="button" id="mix-go" disabled>Continue</button>
        <button class="mix-cancel" type="button" id="mix-cancel">Cancel</button>
    </div>
@endsection
