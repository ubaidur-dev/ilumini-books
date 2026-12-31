@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'Shipping & Delivery · Ilumini Books')

@php
    $pageCss = ['info'];
    $defaultCards = [
        ['Heading' => 'Printing', 'Stat' => '8–10', 'Text' => 'business days to print your personalized book'],
        ['Heading' => 'US Shipping', 'Stat' => '3–5', 'Text' => 'business days to arrive at your door after printing'],
        ['Heading' => 'Worldwide Shipping', 'Stat' => '', 'Text' => 'We ship internationally. Costs and delivery times are calculated at checkout.'],
    ];
    $cardIcons = [
        '<path d="M7 9V3h10v6" /><rect x="3" y="9" width="18" height="8" rx="2" /><path d="M7 14h10v7H7z" />',
        '<path d="M2 6h12v10H2z" /><path d="M14 10h4l4 4v2h-8" /><circle cx="6.5" cy="17.5" r="1.8" /><circle cx="17.5" cy="17.5" r="1.8" />',
        '<circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" />',
    ];
    $cards = $pageData['Cards - Data']['_items'] ?? $defaultCards;
@endphp

@section('content')

    <main id="top">
        <section class="section sh-body">
            <div class="wrap sh-wrap">
                <div class="sh-intro">
                    <h1 class="sh-h1">{{ $pageData['Intro']['Heading'] ?? 'Shipping & Delivery' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? "Every Ilumini book is personalized and printed especially for your child. Here's what to expect after you place your order." !!}</div>
                </div>

                <ul class="sh-cards">
                    @foreach ($cards as $card)
                        <li><span class="sh-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $cardIcons[$loop->index] ?? '' !!}
                                </svg></span>
                            <h2>{{ $card['Heading'] ?? '' }}</h2>
                            @if (!empty($card['Stat']))
                                <p class="sh-big">{{ $card['Stat'] }}</p>
                            @endif
                            <p>{!! $card['Text'] ?? '' !!}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="sh-text">
                    {!! $pageData['Content']['Body'] ?? '
                    <h2>Made just for you</h2>
                    <p>Because each book is created especially for your child, it goes into production shortly after
                        you place your order. Our books are printed with care in the USA, then carefully packed and
                        shipped to your door.</p>

                    <h2>Delivery times</h2>
                    <p>Total delivery time includes printing plus shipping. Printing takes approximately 8–10
                        business days, and shipping within the US takes about 3–5 business days, so most orders
                        arrive in about 11–15 business days. Business days are Monday to Friday, excluding
                        holidays. Delivery times are estimates and may be longer during busy seasons.</p>

                    <h2>International shipping</h2>
                    <p>We ship worldwide. International shipping costs and estimated delivery times are shown at
                        checkout before you pay. Any customs duties, taxes or import fees charged by your country are
                        the responsibility of the recipient.</p>

                    <h2>Shipping costs</h2>
                    <p>Shipping is a flat rate per shipment, added at checkout: $5.99 within the United States and
                        $9.99 to Europe.</p>
                    <p>Subscriptions are charged per shipment: if you choose all 4 books at once, you pay shipping
                        once. If you choose one book a month, shipping is charged with each monthly book.</p>
                    <p>Any applicable taxes are calculated at checkout, so you\'ll always see the full price
                        before completing your order.</p>

                    <h2>Order tracking</h2>
                    <p>Once your book ships, we\'ll email you a tracking number so you can follow its journey to
                        your door.
                    </p>

                    <h2>Please check your address</h2>
                    <p>Make sure your shipping address is complete and correct before placing your order. Since every
                        book is personalized, we can\'t always change the address once your order is in
                        production.</p>

                    <h2>Damaged or lost packages</h2>
                    <p>If your book arrives damaged or your package doesn\'t arrive, please
                        <a href="' . route('front.contact') . '">contact us</a> within 7 days of the expected delivery
                        date and we\'ll make it right.</p>

                    <p class="sh-more">Have another question? Visit our
                        <a href="' . route('front.index') . '#faq">FAQs</a> or
                        <a href="' . route('front.contact') . '">contact us</a>, and we\'ll reply within
                        24–48 hours.</p>
                    ' !!}
                </div>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
@endsection
