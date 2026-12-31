@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'Privacy Policy · Ilumini Books')

@php
    $pageCss = ['info', 'legal'];
    $defaultCards = [
        ['Heading' => "We Don't Keep Photos", 'Text' => "Your child's photo is used only to create their character, then permanently deleted."],
        ['Heading' => 'Only the Character', 'Text' => 'We keep the illustrated character we create, so we can use it in every book of your subscription and future orders.'],
        ['Heading' => 'Never Sold or Shared', 'Text' => "We never sell your information or use your child's photo for advertising."],
    ];
    $cardIcons = [
        '<path d="M4 8h3l2-3h6l2 3h3v11H4Z" /><circle cx="12" cy="13" r="3.5" />',
        '<path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2Z" />',
        '<rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V8a4 4 0 0 1 8 0v3" />',
    ];
    $cards = $pageData['Cards - Data']['_items'] ?? $defaultCards;

    $defaultContent = <<<'HTML'
    <h2>Who we are</h2>
    <p>Ilumini Books is owned and operated by Ilumini Books LLC, a Florida limited liability company
        (&ldquo;Ilumini Books&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo; or &ldquo;our&rdquo;). This
        policy explains what information we collect, how we use it, and the choices you have.</p>
    <h2>Your child's photo</h2>
    <p>When you upload a photo of your child, we use it for one purpose only: to create a personalized
        illustrated character (also called an avatar) inspired by your child, which appears in their
        book.</p>
    <ul>
        <li><b>We do not store the original photo.</b> It is permanently deleted once your child's
            illustrated character has been created.</li>
        <li><b>We keep your child's illustrated character</b>, so we can use it in every book of
            your subscription, handle replacements, and create future books without asking for a new
            photo.</li>
        <li><b>We never use your child's photo or character</b> for advertising, marketing or
            social media without your written permission.</li>
        <li><b>We never sell or share</b> your child's photo or character with third parties for
            their own purposes.</li>
    </ul>
    <p>If you ever want us to delete your child's illustrated character, just contact us. Please
        note that we would then need a new photo to create future personalized books.</p>

    <h2>Information we collect</h2>
    <ul>
        <li><b>Order details:</b> your name, email address, shipping address and phone number.</li>
        <li><b>Personalization details:</b> your child's name, story choice and the details you
            enter to personalize the book.</li>
        <li><b>Payment information:</b> payments are processed securely by our payment providers. We do
            not store your full card number.</li>
        <li><b>Website information:</b> basic information such as your device, browser and pages
            visited, collected through cookies to help our website work and improve.</li>
    </ul>

    <h2>How we use your information</h2>
    <ul>
        <li>To create, print and deliver your personalized book.</li>
        <li>To send order confirmations, shipping updates and replies to your questions.</li>
        <li>To manage subscriptions, if you choose one.</li>
        <li>To send news and special offers, only if you sign up. You can unsubscribe at any time.</li>
        <li>To improve our website and keep it secure.</li>
    </ul>

    <h2>Who we share it with</h2>
    <p>We only share the information needed to complete your order with trusted service providers who
        help us run Ilumini Books, such as our online store platform, payment processors, our printing
        partner, shipping carriers, and the service that helps us create the illustrated characters.
        They may only use it to provide their services to us. We never sell your personal information.
    </p>

    <h2>Children's privacy</h2>
    <p>Ilumini Books is designed for parents and adults to use. We do not knowingly collect personal
        information directly from children. A child's name and photo are provided by a parent or
        guardian, who gives consent for us to use them to create the personalized book. If you believe
        a child has provided information without consent, please contact us and we will delete it.</p>

    <h2>How long we keep information</h2>
    <p>The original photo is deleted once the illustrated character is created. We keep your
        child's illustrated character for as long as you have an active subscription or account
        with us, so we can create your books and future orders. We keep order details as long as
        needed for your orders and to meet legal and accounting requirements.</p>

    <h2>Your choices and rights</h2>
    <p>You can ask us to access, correct or delete your personal information, or your child's
        illustrated character, at any time. You can also unsubscribe from our emails using the link in
        any message.</p>

    <h2>Keeping your information safe</h2>
    <p>We use reasonable security measures to protect your information. While no method is 100%
        secure, we work to keep your family's information safe.</p>

    <h2>Changes to this policy</h2>
    <p>We may update this policy from time to time. When we do, we'll change the date at the top
        of this page.</p>

    <p class="sh-more">Questions about your privacy? Email
        <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a> or
        <a href="__CONTACT__">contact us</a>.</p>
    HTML;
    $defaultContent = str_replace('__CONTACT__', route('front.contact'), $defaultContent);
@endphp

@section('content')

    <main id="top">
        <section class="section sh-body">
            <div class="wrap sh-wrap">
                <div class="sh-intro">
                    <h1 class="sh-h1">{{ $pageData['Intro']['Heading'] ?? 'Privacy Policy' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? "Your family's privacy matters to us. This policy explains what information we collect, how we use it, and how we protect it, especially your child's photo." !!}</div>
                    <p class="sh-date">{{ $pageData['Intro']['Date'] ?? 'Effective date: November 18, 2026' }}</p>
                </div>

                <ul class="sh-cards">
                    @foreach ($cards as $card)
                        <li><span class="sh-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $cardIcons[$loop->index] ?? '' !!}
                                </svg></span><h2>{{ $card['Heading'] ?? '' }}</h2>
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
