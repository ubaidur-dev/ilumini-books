@extends('front.include.app')

@section('title', 'Personalize Your Book · Ilumini Books')

@php
    $pageCss = ['info', 'legal', 'personalize'];

    
    
    
    
    
    
    
    
    $perkIcons = \App\Helpers\IconLibrary::icons();
    $defaultPerks = [
        ['Icon' => 'Book', 'Text' => 'Hardcover or softcover, printed in the USA'],
        ['Icon' => 'Clock', 'Text' => 'Printed in 8–10 business days'],
        ['Icon' => 'Shield', 'Text' => 'Damaged or misprinted? We replace it'],
        ['Icon' => 'Globe', 'Text' => 'Available in English or Spanish'],
    ];
    
    
    
    
    $perks = $bookPerks ?? ($pageData['Perks - Data']['_items'] ?? $defaultPerks);

    
    
    
    
    
    
    
    $ribbonHtml = $bookRibbonText ?? 'Made for <b>your little hero</b>';
    $ribbonFallback = preg_match('/<b[^>]*>(.*?)<\/b>/is', $ribbonHtml, $ribbonMatch) ? strip_tags($ribbonMatch[1]) : 'your little hero';
    $ribbonHtml = preg_replace_callback('/<b(\s[^>]*)?>/i', fn () => '<b id="pz-rname" data-fallback="' . e($ribbonFallback) . '">', $ribbonHtml, 1);

    
    
    
    $defaultExamplePairs = [
        ['Photo Image' => asset('front/ilumini/img/how/photo.webp'), 'Photo Alt' => 'Photo of a smiling boy with curly brown hair', 'Character Image' => asset('front/ilumini/img/how/character.webp'), 'Character Alt' => 'The same boy as an illustrated storybook character'],
        ['Photo Image' => asset('front/ilumini/img/how/photo3.webp'), 'Photo Alt' => 'Photo of a smiling girl with long wavy brown hair', 'Character Image' => asset('front/ilumini/img/how/character2.webp'), 'Character Alt' => 'The same girl as an illustrated storybook character'],
    ];
    $examplePairs = \App\Helpers\CmsHelper::getPageData('home-page')['Example Pairs - Data']['_items'] ?? $defaultExamplePairs;
    $examplePairsForJs = collect($examplePairs)->map(fn ($pair) => [
        'p' => $pair['Photo Image'] ?? '',
        'c' => $pair['Character Image'] ?? '',
        'pa' => $pair['Photo Alt'] ?? '',
        'ca' => $pair['Character Alt'] ?? '',
    ])->all();
@endphp

@section('content')

    <main id="top">
        <section class="section pz-body">
            <div class="wrap">
                <nav class="pz-crumb" aria-label="Breadcrumb"><a href="{{ route('front.our-books') }}">Our
                        Books</a> &nbsp;/&nbsp; <span id="pz-crumb">Personalize</span></nav>
                <div class="pz-grid">
                    <div class="pz-left">
                        <div class="pz-cover" id="pz-cover">
                            <img id="pz-img" src="{{ asset('front/ilumini/img/books/mag-max.webp') }}" alt="">
                            <div class="pz-charbadge" id="pz-charbadge" hidden><img id="pz-charsmall" src="" alt=""></div>
                            <div class="pz-ribbon">{!! $ribbonHtml !!}</div>
                        </div>
                        <div class="pz-covers4" id="pz-covers4" hidden></div>
                        <ul class="pz-perks">
                            @foreach ($perks as $perk)
                                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        {!! $perkIcons[ucfirst(strtolower($perk['Icon'] ?? ''))] ?? $perkIcons['Check'] !!}
                                    </svg>{{ $perk['Text'] ?? '' }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pz-right">
                        <span class="pz-tag" id="pz-col"></span>
                        <h1 id="pz-title"></h1>
                        <p class="pz-desc" id="pz-desc"></p>
                        <p class="pz-price" id="pz-price"></p>
                        <ul class="pz-specs" aria-label="Book details">
                            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5" />
                                    <path d="M5 20c1.2-3.6 3.8-5.5 7-5.5s5.8 1.9 7 5.5" />
                                </svg>{{ $pageData['Specs']['Spec 1'] ?? 'Ages 2–8' }}</li>
                            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M4 5.5C6.5 4.3 9.3 4.3 12 6c2.7-1.7 5.5-1.7 8-.5v13c-2.5-1.2-5.3-1.2-8 .5-2.7-1.7-5.5-1.7-8-.5Z" />
                                    <path d="M12 6v13" />
                                </svg>{{ $pageData['Specs']['Spec 2'] ?? '30 full-color pages' }}</li>
                            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16" rx="2" />
                                    <path d="M4 9h16" />
                                </svg>{!! $pageData['Specs']['Spec 3'] ?? '8″ × 8″ <span>(16″ × 8″ open)</span>' !!}</li>
                        </ul>

                        <div class="pz-lang" role="radiogroup" aria-labelledby="pz-lang-l">
                            <span class="pz-lang-l" id="pz-lang-l">Book language</span>
                            <div class="pz-lang-opts">
                                <label><input type="radio" name="pz-lang" value="English" checked><span>English</span></label>
                                <label><input type="radio" name="pz-lang" value="Spanish"><span>Espa&ntilde;ol</span></label>
                            </div>
                        </div>
                        <div class="pz-lang" role="radiogroup" aria-labelledby="pz-cover-l">
                            <span class="pz-lang-l" id="pz-cover-l">Cover</span>
                            <div class="pz-lang-opts">
                                <label><input type="radio" name="pz-cover" value="Hardcover" checked><span>Hardcover
                                        <small id="pz-hc-p">$36.99</small></span></label>
                                <label><input type="radio" name="pz-cover" value="Softcover"><span>Softcover <small
                                            id="pz-sc-p">$31.99</small></span></label>
                            </div>
                        </div>
                        <ol class="pz-steps">
                            <li class="pz-step" id="st-name">
                                <div class="pz-sh"><span class="pz-n">1</span>
                                    <h2>{{ $pageData['Step 1 - Name']['Heading'] ?? "Your child's name" }}</h2>
                                </div>
                                
                                <div class="pz-saved" id="pz-saved" hidden>
                                    <p class="pz-saved-l">Use a saved character</p>
                                    <div class="pz-saved-row" id="pz-saved-row"></div>
                                </div>
                                <input class="pz-input" id="pz-name" maxlength="14" autocomplete="off" placeholder="e.g. Sophia"
                                    aria-label="Your child's name">
                                <p class="pz-hint">{{ $pageData['Step 1 - Name']['Hint'] ?? "Exactly as you'd like it printed in the book. Up to 14 letters." }}</p>
                                <div class="pz-gender" role="radiogroup" aria-label="Boy or girl">
                                    <label><input type="radio" name="pz-g" value="boy"><span>Boy</span></label>
                                    <label><input type="radio" name="pz-g" value="girl"><span>Girl</span></label>
                                </div>
                                <p class="pz-hint">{{ $pageData['Step 1 - Name']['Gender Hint'] ?? 'So the story uses the right words for your child (he or she).' }}</p>
                            </li>
                            <li class="pz-step" id="st-photo">
                                <div class="pz-sh"><span class="pz-n">2</span>
                                    <h2>{{ $pageData['Step 2 - Photo']['Heading'] ?? 'Upload a photo' }}</h2>
                                </div>
                                <div class="pz-ex" data-pair data-pairs="{{ json_encode($examplePairsForJs) }}"><img data-pair-photo src="{{ $examplePairs[0]['Photo Image'] ?? asset('front/ilumini/img/how/photo.webp') }}"
                                        alt="{{ $examplePairs[0]['Photo Alt'] ?? 'Example photo' }}"><span aria-hidden="true">&rarr;</span><img data-pair-char class="is-char"
                                        src="{{ $examplePairs[0]['Character Image'] ?? asset('front/ilumini/img/how/character.webp') }}" alt="{{ $examplePairs[0]['Character Alt'] ?? 'Example character' }}">
                                    <div>{!! $pageData['Step 2 - Photo']['Example Caption'] ?? '<b>One clear photo</b> becomes their storybook character.' !!}</div>
                                </div>
                                <label class="pz-drop" id="pz-drop">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 8h3l2-3h6l2 3h3v11H4Z" />
                                        <circle cx="12" cy="13" r="3.5" />
                                    </svg>
                                    <b>{{ $pageData['Step 2 - Photo']['Drop Title'] ?? 'Choose a photo' }}</b><span>{{ $pageData['Step 2 - Photo']['Drop Subtitle'] ?? 'or drag it here · JPG or PNG' }}</span>
                                    <input type="file" id="pz-file" accept="image/*">
                                </label>
                                <div class="pz-photo" id="pz-photo" hidden><img id="pz-thumb" src="" alt="Your uploaded photo">
                                    <div><b id="pz-fname"></b><button class="pz-link" type="button" id="pz-change">Change
                                            photo</button>
                                    </div>
                                </div>
                                <ul class="pz-tips">
                                    <li>{{ $pageData['Step 2 - Photo']['Tip 1'] ?? 'Clear, front-facing face' }}</li>
                                    <li>{{ $pageData['Step 2 - Photo']['Tip 2'] ?? 'Good, natural light' }}</li>
                                    <li>{{ $pageData['Step 2 - Photo']['Tip 3'] ?? 'Only your child in the photo' }}</li>
                                </ul>
                                <label class="pz-agree"><input type="checkbox" id="pz-consent"><span>{{ $pageData['Step 2 - Photo']['Consent Text'] ?? "I'm this child's parent or legal guardian, or I have their permission. The photo is deleted once the character is created." }}
                                        <a href="{{ route('front.privacy') }}">Privacy Policy</a></span></label>
                            </li>
                            <li class="pz-step locked" id="st-char">
                                <div class="pz-sh"><span class="pz-n">3</span>
                                    <h2>{{ $pageData['Step 3 - Character']['Heading'] ?? 'Create their character' }}</h2>
                                </div>
                                <button class="pz-make" type="button" id="pz-make" disabled>{!! $pageData['Step 3 - Character']['Button Text'] ?? '&#10024; Create My Character' !!}</button>
                                <div class="pz-loading" id="pz-loading" hidden>
                                    <p id="pz-loadtxt">Creating the character&hellip;</p>
                                    <div class="pz-bar"><i id="pz-bar"></i></div>
                                </div>
                                <div class="pz-result" id="pz-result" hidden><img id="pz-char" src=""
                                        alt="Your child's illustrated character">
                                    <div>
                                        <h3 id="pz-meet">{{ $pageData['Step 3 - Character']['Meet Heading'] ?? 'Meet your hero!' }}</h3>
                                        <p>{{ $pageData['Step 3 - Character']['Result Caption'] ?? 'This is the character that will appear in the book.' }}</p><button class="pz-link"
                                            type="button" id="pz-again">Try again</button>
                                    </div>
                                </div>
                            </li>
                            <li class="pz-step" id="st-ded">
                                <div class="pz-sh"><span class="pz-n">4</span>
                                    <h2>{!! $pageData['Step 4 - Dedication']['Heading'] ?? 'Add a dedication or gift message <span class="opt">(optional)</span>' !!}</h2>
                                </div>
                                <textarea class="pz-text" id="pz-ded" maxlength="200"
                                    placeholder="{{ $pageData['Step 4 - Dedication']['Placeholder'] ?? 'To our brave Sophia, with all our love. Mom & Dad' }}"
                                    aria-label="Dedication"></textarea>
                                <p class="pz-count"><span id="pz-dcount">0</span>/200</p>
                            </li>
                        </ol>

                        <div class="pz-buy">
                            <button class="pz-add" type="button" id="pz-add" disabled>{{ $pageData['Buy']['Button Text'] ?? 'Add to Cart' }}</button>
                            <p class="pz-need" id="pz-need">{{ $pageData['Buy']['Need Hint'] ?? "Add your child's name to begin." }}</p>
                        </div>
                    </div>
                </div>
                <section class="pk" id="pk" hidden aria-labelledby="pk-title">
                    <div class="pk-head">
                        <h2 id="pk-title">{{ $pageData['Peek Inside']['Heading'] ?? 'Peek Inside' }}</h2>
                        <p>{{ $pageData['Peek Inside']['Subtext'] ?? "Sample pages. Your child's name and character appear on every page." }}</p>
                    </div>
                    <div class="pk-stage">
                        <button class="pk-nav prev" type="button" id="pk-prev" aria-label="Previous page"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 5-7 7 7 7" />
                            </svg></button>
                        <div class="pk-track" id="pk-track"><img src="{{ asset('front/ilumini/img/inside/sophie-1.webp') }}"
                                alt="Sample page 1 of Sophie &amp; The Enchanted Forest" loading="lazy"><img
                                src="{{ asset('front/ilumini/img/inside/sophie-2.webp') }}"
                                alt="Sample page 2 of Sophie &amp; The Enchanted Forest" loading="lazy"><img
                                src="{{ asset('front/ilumini/img/inside/sophie-3.webp') }}"
                                alt="Sample page 3 of Sophie &amp; The Enchanted Forest" loading="lazy"><img
                                src="{{ asset('front/ilumini/img/inside/sophie-4.webp') }}"
                                alt="Sample page 4 of Sophie &amp; The Enchanted Forest" loading="lazy">
                        </div>
                        <button class="pk-nav next" type="button" id="pk-next" aria-label="Next page"><svg viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 5 7 7-7 7" />
                            </svg></button>
                    </div>
                    <div class="pk-thumbs" id="pk-thumbs"><button type="button" aria-label="Show page 1"><img
                                src="{{ asset('front/ilumini/img/inside/sophie-1.webp') }}" alt=""></button><button type="button"
                            aria-label="Show page 2"><img src="{{ asset('front/ilumini/img/inside/sophie-2.webp') }}"
                                alt=""></button><button type="button" aria-label="Show page 3"><img
                                src="{{ asset('front/ilumini/img/inside/sophie-3.webp') }}" alt=""></button><button type="button"
                            aria-label="Show page 4"><img src="{{ asset('front/ilumini/img/inside/sophie-4.webp') }}"
                                alt=""></button></div>
                </section>
                <section class="rv" id="rv" aria-labelledby="rv-title">
                    <div class="rv-head">
                        <h2 id="rv-title">{{ $pageData['Reviews']['Heading'] ?? 'What Families Say' }}</h2>
                    </div>
                    <div class="rv-grid" id="rv-grid"></div>
                    <p class="rv-note">{{ $pageData['Reviews']['Note'] ?? 'Example reviews shown for preview.' }}</p>
                </section>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
@endsection
