@extends('front.include.app')

@section('title', $pageData['Hero']['Meta Title'] ?? 'Ilumini Books Pastel')

@php
    $pageCss = ['home'];

    $defaultFeaturedBooks = [
        ['Image' => 'front/ilumini/img/feat-michael2.webp', 'Title' => 'Michael Meets Moses', 'Subtitle' => 'The beginning of an extraordinary journey', 'Link' => route('front.personalize') . '?b=faith-michael'],
        ['Image' => 'front/ilumini/img/feat-sophie2.webp', 'Title' => 'Sophie and The Not So Perfect Day', 'Subtitle' => 'Finding joy in little imperfections', 'Link' => route('front.personalize') . '?b=feel-sophie'],
        ['Image' => 'front/ilumini/img/feat-max.webp', 'Title' => 'Max and The Secret of The Stars', 'Subtitle' => 'A universe of endless possibilities', 'Link' => route('front.personalize') . '?b=mag-max'],
        ['Image' => 'front/ilumini/img/feat-bee2.webp', 'Title' => "Hello Bee... I'm Carol", 'Subtitle' => 'Little wings, big purpose', 'Link' => route('front.personalize') . '?b=nat-bee'],
    ];

    $defaultCollections = [
        ['Image' => 'front/ilumini/img/col2/magical3.webp', 'Title' => 'Magical Adventures', 'Description' => 'Extraordinary journeys of wonder and imagination.', 'Link' => route('front.our-books') . '#magical'],
        ['Image' => 'front/ilumini/img/col2/faith2.webp', 'Title' => 'Heroes of Faith', 'Description' => 'Timeless stories of faith, courage, and wisdom.', 'Link' => route('front.our-books') . '#faith'],
        ['Image' => 'front/ilumini/img/col2/feelings.webp', 'Title' => 'The Feelings Club', 'Description' => 'Stories that help little hearts understand big feelings.', 'Link' => route('front.our-books') . '#feelings'],
        ['Image' => 'front/ilumini/img/col2/nature2.webp', 'Title' => "Nature's Wonders", 'Description' => 'Enchanting stories of growth and discovery.', 'Link' => route('front.our-books') . '#nature'],
        ['Image' => 'front/ilumini/img/col2/family2.webp', 'Title' => 'The Love We Share', 'Description' => 'Heartwarming stories of family and connection.', 'Link' => route('front.our-books') . '#love'],
    ];

    $defaultFaces = ['g1', 'b10', 'g3', 'b2', 'g4', 'b3', 'g7', 'b1', 'g2', 'b5', 'g9', 'b8', 'g6', 'b11', 'g11', 'b9', 'g8', 'b12', 'g5', 'b6', 'g10', 'b7', 'g12', 'b16c'];
    $defaultFacesItems = array_map(fn ($face) => ['Image' => asset('front/ilumini/img/faces/' . $face . '.webp')], $defaultFaces);

    $defaultTiles = [
        ['Image' => 'front/ilumini/img/tile-kids.webp', 'Label' => 'Nature', 'Link' => route('front.our-books') . '#nature'],
        ['Image' => 'front/ilumini/img/tile-emotions2.webp', 'Label' => 'Emotions', 'Link' => route('front.our-books') . '#feelings'],
        ['Image' => 'front/ilumini/img/tile-occasion.webp', 'Label' => 'Adventures', 'Link' => route('front.our-books') . '#magical'],
    ];

    $defaultBestsellers = [
        ['Image' => 'front/ilumini/img/best-salo2.webp', 'Title' => 'Salo Meets Joseph', 'Subtitle' => 'A story of faith, forgiveness, and resilience', 'Link' => route('front.personalize') . '?b=faith-salo'],
        ['Image' => 'front/ilumini/img/best-max2.webp', 'Title' => "Max's Emotion Doors", 'Subtitle' => 'Every feeling opens a new door', 'Link' => route('front.personalize') . '?b=feel-max'],
        ['Image' => 'front/ilumini/img/best-michelle2.webp', 'Title' => "Michelle and the Dragon's Secret", 'Subtitle' => 'How a little spark of kindness changed a kingdom', 'Link' => route('front.personalize') . '?b=mag-michelle'],
        ['Image' => 'front/ilumini/img/best-anna.webp', 'Title' => "Anna's Little Seed Adventure", 'Subtitle' => 'Little seed, big dreams', 'Link' => route('front.personalize') . '?b=nat-anna'],
    ];

    $defaultReviews = [
        ['Title' => 'A Story Just for Her', 'Quote' => 'Seeing my daughter’s face light up when she found herself in the story was priceless. Such a beautiful keepsake!', 'Name' => 'Sarah M.'],
        ['Title' => 'More Than Just a Book', 'Quote' => 'The illustrations are stunning, and I love the meaningful lessons woven into the story. My son asks to read it every night!', 'Name' => 'Jessica R.'],
        ['Title' => 'A Gift to Treasure', 'Quote' => 'Such a thoughtful and unique gift! My kids absolutely loved seeing themselves as the heroes of their own adventure.', 'Name' => 'Emely W.'],
    ];

    $defaultFaqs = [
        ['Question' => 'How do I make a personalized children’s book with my child’s photo?', 'Answer' => 'Choose your story, enter your child’s name, and upload a photo. We\'ll create a beautifully illustrated character inspired by your child.'],
        ['Question' => 'What kind of photo should I upload?', 'Answer' => 'One clear, well-lit photo of your child’s face, looking at the camera. A JPG or PNG from your phone works perfectly, and one photo is all we need to create their character.'],
        ['Question' => 'Can I see the book before ordering?', 'Answer' => 'Yes. Each book includes sample illustrations, and many include a Peek Inside with sample pages. You’ll also see your child’s character before adding the book to your cart.'],
        ['Question' => 'What ages are Ilumini books for?', 'Answer' => 'Ilumini Books are thoughtfully created for children ages 2 to 8. Little ones will love sharing these magical stories with their families, while older children can enjoy exploring each adventure on their own.'],
        ['Question' => 'What size is the book?', 'Answer' => 'Each Ilumini book is 8″ × 8″ (16″ × 8″ when open) with 30 full-color pages, and comes in hardcover or softcover.'],
        ['Question' => 'Is a personalized book a good gift for a birthday or from grandparents?', 'Answer' => 'Absolutely! Our personalized books make thoughtful gifts for birthdays, holidays, and special occasions. Add your gift message as the dedication, and it will be printed inside the book. Prices are never included in the package.'],
        ['Question' => 'Can I make a personalized book for siblings?', 'Answer' => 'Yes! Our The Love We Share collection stars two children, perfect for two brothers, two sisters, or a brother and sister. Just add each child’s name and photo, and we’ll create a character for both of them.'],
        ['Question' => 'Do you have personalized children’s books in Spanish?', 'Answer' => 'Yes! Every Ilumini book is available in English or Spanish. Simply choose your language when you personalize the book.'],
        ['Question' => 'How does the subscription work?', 'Answer' => 'Get 4 personalized books and save $40. Choose a full collection or mix and match any 4 books, in hardcover or softcover, and receive them all at once or one a month. Your subscription ends after the fourth book.'],
        ['Question' => 'Do I need an account to order?', 'Answer' => 'No, you can check out as a guest. Creating an account lets you track your orders, manage your subscription, and save your child’s character for future books.'],
        ['Question' => 'Can I use the same character in another book?', 'Answer' => 'Yes. When you have an account, your child’s illustrated character is saved, so you can use it in future books and in every book of your subscription without uploading a new photo.'],
        ['Question' => 'Is my child’s photo safe?', 'Answer' => 'Yes. Your child’s photo is used only to create their illustrated character, which we use to design their personalized books. We do not store the original photo: it is deleted once the character is created.'],
        ['Question' => 'How long does shipping take?', 'Answer' => 'Each Ilumini book is made especially for you and printed in the USA. Printing takes approximately 8–10 business days, and delivery within the US takes about 3–5 business days. We also ship worldwide, and international delivery times are shown at checkout.'],
        ['Question' => 'What if my book arrives damaged?', 'Answer' => 'If your book arrives damaged, has a printing defect, or doesn’t match the personalization you entered, we’ll send you a free replacement.'],
    ];

    $defaultBenefits = [
        ['Icon' => 'Pencil', 'Title' => 'Beautifully Illustrated', 'Text' => 'Every page brings imagination and discovery to life.'],
        ['Icon' => 'Globe', 'Title' => 'English or Spanish', 'Text' => 'Every story is available in English or Spanish.'],
        ['Icon' => 'Gift', 'Title' => 'Perfect for Gifting', 'Text' => 'Thoughtful gifts for every occasion and milestone.'],
        ['Icon' => 'Package', 'Title' => 'Fast Shipping, Printed in the USA', 'Text' => 'Made with care and delivered right to your door.'],
    ];
    
    
    
    
    
    
    
    
    
    
    $benefitIcons = \App\Helpers\IconLibrary::icons();

    $defaultHowSteps = [
        ['Icon' => 'Book', 'Title' => 'Choose Their Story', 'Text' => 'Pick an adventure they’ll love.'],
        ['Icon' => 'Pencil', 'Title' => 'Add Their Name', 'Text' => 'Their name appears right on the cover.'],
        ['Icon' => 'Camera', 'Title' => 'Upload a Photo', 'Text' => 'A clear, front-facing photo from your phone works.'],
        ['Icon' => 'Smile', 'Title' => 'Create Their Character', 'Text' => 'We draw your child as the illustrated hero of the book.'],
        ['Icon' => 'Package', 'Title' => 'Delivered to Your Door', 'Text' => 'Printed with care and shipped fast.'],
    ];
    
    
    $howIcons = \App\Helpers\IconLibrary::icons();

    
    
    
    
    
    $defaultExamplePairs = [
        ['Photo Image' => asset('front/ilumini/img/how/photo.webp'), 'Photo Alt' => 'Photo of a smiling boy with curly brown hair', 'Character Image' => asset('front/ilumini/img/how/character.webp'), 'Character Alt' => 'The same boy as an illustrated storybook character'],
        ['Photo Image' => asset('front/ilumini/img/how/photo3.webp'), 'Photo Alt' => 'Photo of a smiling girl with long wavy brown hair', 'Character Image' => asset('front/ilumini/img/how/character2.webp'), 'Character Alt' => 'The same girl as an illustrated storybook character'],
    ];
    $examplePairs = $pageData['Example Pairs - Data']['_items'] ?? $defaultExamplePairs;
    $examplePairsForJs = collect($examplePairs)->map(fn ($pair) => [
        'p' => $pair['Photo Image'] ?? '',
        'c' => $pair['Character Image'] ?? '',
        'pa' => $pair['Photo Alt'] ?? '',
        'ca' => $pair['Character Alt'] ?? '',
    ])->all();
@endphp

@section('content')

    <main id="top">
        <section class="hero">
            <span class="lava a"></span><span class="lava b"></span><span class="lava c"></span>
            <div class="wrap hero-inner">
                <h1>
                    <span class="nb">{{ $pageData['Hero']['Heading 1'] ?? 'Their Name.' }}</span>
                    <span class="nb">{{ $pageData['Hero']['Heading 2'] ?? 'Their Story.' }}</span>
                    <span class="nb">{{ $pageData['Hero']['Heading 3'] ?? 'Their Magic.' }}</span>
                </h1>
                <div class="hero-sub">{!! $pageData['Hero']['Subheading'] ?? 'Personalized storybooks that make your child the hero, inspire imagination, nurture values, and create memories that last a lifetime.' !!}</div>
                <a class="pill butter" href="{{ route('front.our-books') }}">{{ $pageData['Hero']['Button Text'] ?? 'Explore Our Collections' }}</a>
                <div class="hero-books">
                    <img src="{{ $pageData['Hero']['Image 1'] ?? asset('front/ilumini/img/hero-sophie7.webp') }}" alt="Cover of Sophie and The Enchanted Forest">
                    <img src="{{ $pageData['Hero']['Image 2'] ?? asset('front/ilumini/img/hero-adam6.webp') }}" alt="Cover of Adam Meets Abraham">
                    <img src="{{ $pageData['Hero']['Image 3'] ?? asset('front/ilumini/img/hero-talia.webp') }}" alt="Cover of Talia and the Not So Perfect Day">
                </div>
            </div>
            <svg class="wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
            </svg>
        </section>

        <section class="section featured" id="featured">
            <div class="wrap">
                <div class="intro">
                    <h2>{{ $pageData['Featured Books']['Heading'] ?? 'Little Heroes. Big Wonder.' }}</h2>
                    <div>{!! $pageData['Featured Books']['Paragraph'] ?? 'Magical adventures, meaningful moments, and stories made just for them.' !!}</div>
                </div>
                <ul class="books">
                    @foreach ($pageData['Featured Books - Data']['_items'] ?? $defaultFeaturedBooks as $book)
                        <li class="book"><a class="art" href="{{ $book['Link'] ?? '#' }}" aria-label="{{ $book['Title'] ?? '' }}"><img
                                    src="{{ $book['Image'] ?? '' }}" alt="Cover of {{ $book['Title'] ?? '' }}" loading="lazy"></a>
                            <div>
                                <h3>{{ $book['Title'] ?? '' }}</h3>
                                <p>{{ $book['Subtitle'] ?? '' }}</p>
                            </div><a class="pill" href="{{ $book['Link'] ?? '#' }}">{{ $pageData['Featured Books']['Button Text'] ?? 'Personalize' }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="crow-sec" id="collections">
            <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#F3E8F4" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap crow-inner">
                <div class="intro">
                    <h2>{{ $pageData['Collections']['Heading'] ?? 'Explore our collections' }}</h2>
                </div>
                <ul class="crow">
                    @foreach ($pageData['Collections - Data']['_items'] ?? $defaultCollections as $collection)
                        <li class="crow-item"><a class="crow-art" href="{{ $collection['Link'] ?? '#' }}"
                                aria-label="{{ $collection['Title'] ?? '' }} collection"><img src="{{ $collection['Image'] ?? '' }}"
                                    alt="{{ $collection['Title'] ?? '' }} collection" width="640" height="853" loading="lazy"></a>
                            <h3 class="crow-title">{{ $collection['Title'] ?? '' }}</h3>
                            <p>{!! $collection['Description'] ?? '' !!}</p><a class="crow-link" href="{{ $collection['Link'] ?? '#' }}"
                                aria-label="Shop the {{ $collection['Title'] ?? '' }} collection">{{ $pageData['Collections']['Button Text'] ?? 'Shop collection' }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="looks" id="looks">
            <svg class="wave bg-lilac" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#B1DEE1" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap looks-inner">
                <div class="intro">
                    <h2>
                        <span class="nb">{{ $pageData['Character Faces']['Heading 1'] ?? 'Their Look.' }}</span>
                        <span class="nb">{{ $pageData['Character Faces']['Heading 2'] ?? 'Their Magic.' }}</span>
                        <span class="nb">{{ $pageData['Character Faces']['Heading 3'] ?? 'Their Story.' }}</span>
                    </h2>
                    <div>{!! $pageData['Character Faces']['Paragraph'] ?? 'Make the hero of every page look just like your child.' !!}</div>
                </div>
                <ul class="faces" aria-label="Examples of characters children can become">
                    @foreach ($pageData['Character Faces - Data']['_items'] ?? $defaultFacesItems as $face)
                        <li><img src="{{ $face['Image'] ?? '' }}" alt="" width="240" height="240" loading="lazy"></li>
                    @endforeach
                </ul>
                <a class="pill ink" href="#personalize">{{ $pageData['Character Faces']['Button Text'] ?? 'Create their character' }}</a>
            </div>
            <svg class="wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
            </svg>
        </section>

        <section class="section personal" id="personalize">
            <div class="wrap personal-grid">
                <div class="personal-copy">
                    <h2>{{ $pageData['Personalize Demo']['Heading'] ?? 'Every Little Hero Has a Story.' }}</h2>
                    <p class="save">{{ $pageData['Personalize Demo']['Save Note'] ?? 'Save 20% when you buy two personalized books.' }}</p>
                    <div>{!! $pageData['Personalize Demo']['Paragraph'] ?? 'Personalize their name, choose their adventure, and watch their imagination come alive in illustrated books that inspire confidence, kindness, and big dreams.' !!}</div>
                    <div class="field">
                        <label for="kid-name">Type your child's name</label>
                        <input id="kid-name" type="text" maxlength="12" value="Maya" autocomplete="off">
                    </div>
                    <fieldset class="adv">
                        <legend class="adv-label">Choose their adventure</legend>
                        <div class="adv-options">
                            <input type="radio" name="adv" id="adv-forest" value="forest" checked><label
                                for="adv-forest">Enchanted forest</label>
                            <input type="radio" name="adv" id="adv-david" value="david"><label for="adv-david">Meets
                                David</label>
                            <input type="radio" name="adv" id="adv-brother" value="brother"><label
                                for="adv-brother">Baby brother</label>
                        </div>
                    </fieldset>
                    <a class="pill ink" href="#" data-mock>{{ $pageData['Personalize Demo']['Button Text'] ?? 'Personalize this book' }}</a>
                    <div class="code">{!! $pageData['Personalize Demo']['Code Note'] ?? 'Use code <b>SUMMER20</b> for 20% off your second book.' !!}</div>
                </div>
                <div class="preview-side">
                    <svg class="preview-blob" viewBox="0 0 600 560" preserveAspectRatio="none" aria-hidden="true">
                        <path fill="currentColor"
                            d="M196 26c84-40 186-30 268 20 96 58 164 148 130 244-30 86-58 110-132 178-76 70-184 112-286 74C76 500-8 396 2 288 10 196 104 70 196 26Z" />
                    </svg>
                    <div class="preview" id="preview" aria-live="polite">
                        <img id="preview-img" src="{{ asset('front/ilumini/img/col/pz-forest3.webp') }}" alt="Example of a personalized cover">
                        <div class="veil"></div>
                        <div class="spine"><span id="preview-spine"></span></div>
                        <div class="cover-title" id="preview-title"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="shopby" id="shopby">
            <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#B1DEE1" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap">
                <h2>{{ $pageData['Shop By']['Heading'] ?? 'Find their next favorite.' }}</h2>
                <div class="tiles">
                    @foreach ($pageData['Shop By - Data']['_items'] ?? $defaultTiles as $tile)
                        <a class="tile" href="{{ $tile['Link'] ?? '#' }}"><span class="tile-mask"><img class="fit"
                                    src="{{ $tile['Image'] ?? '' }}" alt="{{ $tile['Label'] ?? '' }}"
                                    loading="lazy"></span><span class="pill butter">{{ $tile['Label'] ?? '' }}</span></a>
                    @endforeach
                </div>
            </div>
            <svg class="wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
            </svg>
        </section>

        <section class="section bestsellers">
            <div class="wrap">
                <div class="intro">
                    <h2>{{ $pageData['Bestsellers']['Heading'] ?? 'Best selling books' }}</h2>
                </div>
                <ul class="books">
                    @foreach ($pageData['Bestsellers - Data']['_items'] ?? $defaultBestsellers as $book)
                        <li class="book"><a class="art" href="{{ $book['Link'] ?? '#' }}" aria-label="{{ $book['Title'] ?? '' }}"><img
                                    src="{{ $book['Image'] ?? '' }}" alt="Cover of {{ $book['Title'] ?? '' }}" loading="lazy"></a>
                            <div>
                                <h3>{{ $book['Title'] ?? '' }}</h3>
                                <p>{{ $book['Subtitle'] ?? '' }}</p>
                            </div><a class="pill" href="{{ $book['Link'] ?? '#' }}">{{ $pageData['Bestsellers']['Button Text'] ?? 'Personalize' }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="reviews" id="reviews">
            <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FFFEEC" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap reviews-inner">
                <div class="intro">
                    <h2>{{ $pageData['Reviews']['Heading'] ?? 'Loved by Families' }}</h2>
                </div>
                <div class="review-grid">
                    @foreach ($pageData['Reviews - Data']['_items'] ?? $defaultReviews as $review)
                        @php $stars = max(1, min(5, (int) ($review['Stars'] ?? 5))); @endphp
                        <figure class="review">
                            <div class="stars" role="img" aria-label="{{ $stars }} out of 5 stars">
                                @for ($i = 0; $i < $stars; $i++)
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="currentColor"
                                            d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9Z" />
                                    </svg>
                                @endfor
                            </div>
                            <h3>{{ $review['Title'] ?? '' }}</h3>
                            <blockquote>
                                <p>&ldquo;{!! $review['Quote'] ?? '' !!}&rdquo;</p>
                            </blockquote>
                            <figcaption>{{ $review['Name'] ?? '' }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="how" id="how">
            <svg class="wave bg-cream" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap how-inner">
                <div class="intro">
                    <h2>{{ $pageData['How It Works']['Heading'] ?? 'How It Works' }}</h2>
                    <div class="how-sub">{!! $pageData['How It Works']['Subheading'] ?? 'One clear photo is all it takes to make your child the hero of their own story.' !!}</div>
                </div>
                <div class="how-grid">
                    <figure class="how-vis">
                        <div class="how-pair" data-pair data-pairs="{{ json_encode($examplePairsForJs) }}">
                            <div class="how-face"><img data-pair-photo src="{{ $examplePairs[0]['Photo Image'] ?? asset('front/ilumini/img/how/photo.webp') }}"
                                    alt="{{ $examplePairs[0]['Photo Alt'] ?? 'Photo of a smiling boy with curly brown hair' }}" loading="lazy">
                                <figcaption>{{ $pageData['How It Works']['Photo Caption'] ?? 'Their photo' }}</figcaption>
                            </div>
                            <span class="how-arrow" aria-hidden="true"><svg viewBox="0 0 40 24" fill="none"
                                    stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12h32M26 4l9 8-9 8" />
                                </svg></span>
                            <div class="how-face is-char"><img data-pair-char src="{{ $examplePairs[0]['Character Image'] ?? asset('front/ilumini/img/how/character.webp') }}"
                                    alt="{{ $examplePairs[0]['Character Alt'] ?? 'The same boy as an illustrated storybook character' }}" loading="lazy">
                                <figcaption>{{ $pageData['How It Works']['Character Caption'] ?? 'Their character' }}</figcaption>
                            </div>
                        </div>
                        <a class="pill" href="{{ route('front.our-books') }}">{{ $pageData['How It Works']['Button Text'] ?? 'Start Their Story' }}</a>
                    </figure>
                    <ol class="how-steps">
                        @foreach ($pageData['How It Works - Data']['_items'] ?? $defaultHowSteps as $step)
                            <li class="how-step"><span class="how-icon"><svg viewBox="0 0 60 60" fill="none"
                                        aria-hidden="true">
                                        <g transform="scale(2.5)" fill="none" stroke="currentColor"
                                            stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                            {!! $howIcons[$step['Icon'] ?? ''] ?? $howIcons['Check'] !!}
                                        </g>
                                    </svg><span class="how-num">{{ $loop->iteration }}</span></span>
                                <h3>{{ $step['Title'] ?? '' }}</h3>
                                <p>{!! $step['Text'] ?? '' !!}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        <section class="faq" id="faq">
            <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#C6E8EA" d="M0 44C200 88 380 92 590 54s340-52 520-20 240 44 330 26v40H0Z" />
            </svg>
            <div class="wrap faq-inner">
                <div class="intro">
                    <h2>{{ $pageData['FAQ']['Heading'] ?? 'Frequently Asked Questions' }}</h2>
                </div>
                <div class="faq-list">
                    @foreach ($pageData['FAQ - Data']['_items'] ?? $defaultFaqs as $index => $faq)
                        <details @if ($index === 0) open @endif>
                            <summary>{{ $faq['Question'] ?? '' }}</summary>
                            <p>{!! $faq['Answer'] ?? '' !!}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="benefits">
            <svg class="wave bg-sky" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
            </svg>
            <div class="wrap benefit-grid benefits-inner">
                @foreach ($pageData['Benefits - Data']['_items'] ?? $defaultBenefits as $benefit)
                    <div class="benefit"><svg class="mark" viewBox="0 0 100 100" aria-hidden="true">
                            <use href="#blobmark" />
                            <g transform="translate(14,14) scale(3)" fill="none" stroke="#14303B" stroke-width="1"
                                stroke-linejoin="round" stroke-linecap="round">
                                {!! $benefitIcons[$benefit['Icon'] ?? ''] ?? $benefitIcons['Check'] !!}
                            </g>
                        </svg>
                        <h3>{{ $benefit['Title'] ?? '' }}</h3>
                        <p>{!! $benefit['Text'] ?? '' !!}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="club" id="club">
            <img class="club-bg" src="{{ asset('front/ilumini/img/feat-bee2.webp') }}" alt="" loading="lazy">
            <svg class="club-wave top" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#FEFDD7" d="M0 0H1440V44C1260 92 1080 76 890 46S530 6 340 38 120 86 0 56Z" />
            </svg>
            <svg class="club-wave bottom" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
            </svg>
            <div class="wrap">
                <div class="club-blob">
                    <svg class="logo club-logo" viewBox="0 0 1464 492" role="img" aria-label="Ilumini Books">
                        <use href="#ilumini-logo" />
                    </svg>
                    <h2>{{ $pageData['Club']['Heading'] ?? 'New stories, straight to you.' }}</h2>
                    <div>{!! $pageData['Club']['Paragraph'] ?? 'Be first to hear about new books and special offers.' !!}</div>
                    <form class="club-form" id="club-form">
                        <label class="visually-hidden-box" for="club-email">Email address</label>
                        <input id="club-email" type="email" placeholder="{{ $pageData['Club']['Email Placeholder'] ?? 'Your email' }}" required>
                        <button class="pill ink" type="submit">{{ $pageData['Club']['Button Text'] ?? 'Sign up' }}</button>
                    </form>
                    <p class="fine" id="club-status" role="status"></p>
                </div>
            </div>
        </section>
    </main>
@endsection
