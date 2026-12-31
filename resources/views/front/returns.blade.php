@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'Returns Policy · Ilumini Books')

@php
    $pageCss = ['info'];
    $defaultCards = [
        ['Heading' => 'Made Just for You', 'Text' => "Personalized books can't be returned or exchanged unless there's a problem with your order."],
        ['Heading' => 'Damaged or Printing Error?', 'Text' => "We'll send a free replacement."],
        ['Heading' => 'Let Us Know in 7 Days', 'Text' => 'Contact us within 7 days of receiving your book.'],
    ];
    $cardIcons = [
        '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z" />',
        '<path d="M3 7l9-4 9 4v10l-9 4-9-4Z" /><path d="M3 7l9 4 9-4M12 11v10" />',
        '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />',
    ];
    $cards = $pageData['Cards - Data']['_items'] ?? $defaultCards;

    $defaultContent = <<<'HTML'
    <h2>Personalized books</h2>
    <p>Because each book is created especially for your child, with their name and personalized
        details, we can't accept returns or exchanges for a change of mind or for
        personalization details entered incorrectly at checkout.</p>

    <h2>Damaged, defective or incorrect books</h2>
    <p>If your book arrives damaged, has a printing defect, or doesn't match the personalization
        you entered, we'll make it right and send you a free replacement. You won't need
        to send the original book back.</p>

    <h2>How to request a replacement</h2>
    <p>Please <a href="__CONTACT__">contact us</a> or email
        <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a> within 7 days of receiving
        your book.
        Include your order number and a clear photo of the issue, and we'll reply within
        24&ndash;48 hours.
    </p>

    <h2>Please review before ordering</h2>
    <p>Before placing your order, please check your child's name, spelling, story choice and any
        personalization details carefully. Books are printed exactly as entered, so we can't
        offer replacements for typos or details entered incorrectly at checkout.</p>

    <h2>Order changes and cancellations</h2>
    <p>Need to make a change? Contact us as soon as possible. We can update or cancel your order
        within 24 hours of purchase, before it goes into production. Once printing has started,
        we're unable to make changes or cancel the order.</p>

    <h2>Subscriptions</h2>
    <p>If you have a subscription, you can contact us anytime to cancel future deliveries. Books that
        are already in production or have shipped can't be cancelled.</p>

    <h2>Lost packages</h2>
    <p>If your package doesn't arrive, please see our <a href="__SHIPPING__">Shipping
            &amp; Delivery</a> page and contact us within 7 days of the expected delivery date.</p>


    <p class="sh-more">Have a question about your order? <a href="__CONTACT__">Contact
            us</a> and we'll be happy to help.</p>
    HTML;
    $defaultContent = str_replace(['__CONTACT__', '__SHIPPING__'], [route('front.contact'), route('front.shipping')], $defaultContent);
@endphp

@section('content')

    <main id="top">
        <section class="section sh-body">
            <div class="wrap sh-wrap">
                <div class="sh-intro">
                    <h1 class="sh-h1">{{ $pageData['Intro']['Heading'] ?? 'Returns Policy' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? "Every Ilumini book is personalized and made especially for your child. We want you to love it, and if something isn't right, we're here to help." !!}</div>
                </div>

                <ul class="sh-cards">
                    @foreach ($cards as $card)
                        <li><span class="sh-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $cardIcons[$loop->index] ?? '' !!}
                                </svg></span>
                            <h2>{{ $card['Heading'] ?? '' }}</h2>
                            <p>{!! $card['Text'] ?? '' !!}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="sh-text">
                    {!! $pageData['Content']['Body'] ?? $defaultContent !!}
                </div>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
@endsection
