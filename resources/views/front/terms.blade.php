@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'Terms & Conditions · Ilumini Books')

@php
    $pageCss = ['info', 'legal'];
    $defaultContent = <<<'MARKER_END_OF_TERMS'
<h2>Welcome to Ilumini Books</h2>
                    <p>These Terms &amp; Conditions apply when you visit our website, create an account or buy from
                        Ilumini Books, owned and operated by Ilumini Books LLC, a Florida limited liability company
                        (&ldquo;Ilumini Books&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo; or &ldquo;our&rdquo;). By
                        using our website or placing an order, you agree to these terms, along with our
                        <a href="http://localhost:8000/privacy">Privacy Policy</a>,
                        <a href="http://localhost:8000/shipping">Shipping &amp; Delivery</a> and
                        <a href="http://localhost:8000/returns">Returns Policy</a>. If you don&rsquo;t agree, please
                        don&rsquo;t use our website.</p>
                    <p>These terms include an arbitration agreement and class-action waiver. See
                        <a href="#disputes">Disputes and arbitration</a>.</p>
                    <h2>Who can order</h2>
                    <p>You must be at least 18 years old to place an order or create an account. Our books are made
                        for children, but orders, photos and personalization details must be provided by a parent,
                        guardian or adult with permission.</p>
                    <h2>Your account</h2>
                    <p>If you create an account, please keep your information accurate and your password private.
                        You are responsible for activity under your account. Let us know right away if you think
                        someone has used it without permission.</p>
                    <h2>Personalization</h2>
                    <p>You are responsible for checking that your child&rsquo;s name, spelling, story choice and all
                        personalization details are correct before placing your order. Books are printed exactly as
                        entered.</p>
                    <h2>How we create your child&rsquo;s character</h2>
                    <p>We use technology, including artificial intelligence (AI), to turn your child&rsquo;s photo
                        into an illustrated character. Each character is an artistic interpretation inspired by the
                        photo, so it may not look exactly like your child, and small differences in features, hair or
                        skin tone can happen.</p>
                    <p>We use the photo only to create your child&rsquo;s character, and we delete it afterwards. We
                        keep the illustrated character so we can create your books, subscriptions and future orders,
                        as explained in our <a href="http://localhost:8000/privacy">Privacy Policy</a>.</p>
                    <h2>Photos you upload</h2>
                    <p>By uploading a photo, you confirm that you are the child&rsquo;s parent or legal guardian, or
                        have their permission, and that you have the right to share it. You keep any rights you have
                        in your photo. You allow us, and the service providers who help us, to use it only as needed
                        to create your child&rsquo;s character and complete your order.</p>
                    <h2>Keeping children safe</h2>
                    <p>Photos must be appropriate and family-friendly. You may not upload photos that are explicit,
                        suggestive, violent, offensive or harmful to children in any way, or photos of a child you
                        don&rsquo;t have permission to share.</p>
                    <p>We may refuse or cancel any order that breaks these rules, close the related account, and,
                        when we believe it&rsquo;s necessary, report it to law enforcement or child protection
                        authorities.</p>
                    <h2>Prices and payment</h2>
                    <p>Prices are shown in US dollars on each book&rsquo;s page. Shipping costs and any applicable
                        taxes are calculated at checkout. Payment is taken when you place your order. Payments are
                        processed securely by our payment providers, and we don&rsquo;t store your full card number.
                    </p>
                    <p>We may change prices at any time, but changes won&rsquo;t affect orders already placed. If a
                        product is listed at the wrong price by mistake, we may cancel the order and give you a full
                        refund.</p>
                    <h2>How orders are accepted</h2>
                    <p>When you place an order, you&rsquo;ll receive an email confirming that we received it. This
                        email doesn&rsquo;t yet mean your order has been accepted. Your order is accepted when we send
                        you a separate confirmation that it&rsquo;s going into production, or when we ship it. We may
                        refuse or cancel an order, for example if a photo doesn&rsquo;t meet these terms, if
                        there&rsquo;s a pricing error, or if we suspect fraud. If we cancel an order you already paid
                        for, we&rsquo;ll give you a full refund.</p>
                    <h2>Order changes and cancellations</h2>
                    <p>You can ask us to change or cancel an order within 24 hours of purchase, before it goes into
                        production. A change is only confirmed once we reply to you. Once printing has started,
                        orders can&rsquo;t be changed or cancelled because each book is made just for your child.</p>
                    <h2>Subscriptions</h2>
                    <p>A subscription includes 4 personalized books at the subscription price shown on our website.
                        You can choose the 4 books of one collection, or mix and match any 4 books from different
                        collections.</p>
                    <p>You choose how you receive them: <b>all 4 at once</b>, paid in full at checkout, or
                        <b>one book per month</b>, charged each month as each book is made, for 4 months. By choosing
                        monthly delivery, you authorize us to charge your payment method for each of the 4 books.
                        Your price stays the same for all 4 books, and your subscription ends after the fourth book.
                    </p>
                    <p>You can contact us to cancel future deliveries at any time. Books already in production or
                        shipped can&rsquo;t be cancelled.</p>
                    <h2>Discount codes</h2>
                    <p>Discount codes and promotions are subject to their stated conditions, can&rsquo;t be exchanged
                        for cash, and may be changed or ended at any time. Unless stated otherwise, only one code can
                        be used per order.</p>
                    <h2>Shipping and delivery</h2>
                    <p>Delivery times are explained on our <a href="http://localhost:8000/shipping">Shipping &amp;
                            Delivery</a> page and are estimates, not guarantees. Please make sure your shipping
                        address is correct. We aren&rsquo;t responsible for orders that can&rsquo;t be delivered
                        because of an incorrect or incomplete address. Once your order is handed to the carrier, the
                        risk of loss passes to you, but we&rsquo;re always happy to help if a package is lost or
                        damaged.</p>
                    <h2>Returns and replacements</h2>
                    <p>Because each book is personalized and printed on demand, we don&rsquo;t accept returns. If
                        your book arrives damaged, defective or with a printing error, contact us within 7 days of
                        delivery with your order number and photos, and we&rsquo;ll send a replacement as described
                        in our <a href="http://localhost:8000/returns">Returns Policy</a>. This doesn&rsquo;t limit
                        any rights you have under consumer protection laws.</p>
                    <h2>Our stories and illustrations</h2>
                    <p>All stories, illustrations, characters, designs, logos and content on our website and in our
                        books belong to Ilumini Books or our licensors and are protected by copyright and other laws.
                        Your personalized book is for your personal, non-commercial use. You may not copy, reproduce,
                        sell or share our content or books for commercial purposes, or use them to train or build AI
                        tools, without our written permission.</p>
                    <h2>Using our website</h2>
                    <p>Please use our website respectfully and lawfully. You may not upload content you don&rsquo;t
                        have the right to share, use bots or automated tools to copy our website, try to get around
                        our security, or interfere with how our website works. We may suspend or close access for
                        anyone who breaks these terms.</p>
                    <h2>Ideas and feedback</h2>
                    <p>We love hearing from you. If you send us ideas or suggestions, we may use them to improve
                        Ilumini Books without any obligation to you.</p>
                    <h2>Other services we use</h2>
                    <p>Our website works with trusted third-party services, such as our online store and checkout
                        platform, payment processors and shipping carriers. Your use of those services may also be
                        subject to their own terms and privacy policies.</p>
                    <h2>Emails and electronic communications</h2>
                    <p>By placing an order, you agree that we can send you order updates and other important
                        messages electronically, and that electronic records count as written ones. We&rsquo;ll only
                        send newsletters and offers if you sign up, and you can unsubscribe at any time.</p>
                    <h2>Disclaimer</h2>
                    <p>We work hard to make every book perfect, but to the extent allowed by law, our website and
                        services are provided &ldquo;as is&rdquo; and &ldquo;as available&rdquo;, without warranties
                        of any kind beyond those stated in these terms and our policies.</p>
                    <h2>Limitation of liability</h2>
                    <p>To the extent allowed by law, Ilumini Books is not responsible for indirect, incidental or
                        unexpected losses, and our total responsibility for any order is limited to the amount you
                        paid for that order. Nothing in these terms limits rights you have under consumer protection
                        laws.</p>
                    <h2>Your responsibility</h2>
                    <p>To the extent allowed by law, you agree to cover any claims, losses or costs (including
                        reasonable legal fees) that arise because you uploaded a photo or content you didn&rsquo;t
                        have the right to share, or because you broke these terms or the law.</p>
                    <h2>Events beyond our control</h2>
                    <p>We aren&rsquo;t responsible for delays or problems caused by events beyond our reasonable
                        control, such as natural disasters, carrier delays, printing or supplier issues, or outages of
                        the technology services we rely on. We&rsquo;ll keep you updated and do our best to fix
                        things quickly.</p>
                    <h2>Changes to these terms</h2>
                    <p>We may update these terms from time to time. If we make important changes, we&rsquo;ll let you
                        know on our website or by email. The version on our website when you place your order is the
                        one that applies to it.</p>
                    <h2 id="disputes">Disputes and arbitration</h2>
                    <p><b>Talk to us first.</b> If you have a problem, please email us at
                        <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a> with your name, order
                        number and a description of the issue. Most concerns can be solved quickly and kindly. If we
                        can&rsquo;t resolve it within 60 days, either of us may start the process below.</p>
                    <p><b>Binding arbitration.</b> Any dispute between you and Ilumini Books LLC relating to our
                        website, products or these terms will be resolved by binding individual arbitration instead
                        of in court, except that either of us may bring an individual claim in small claims court.
                        Arbitration will be handled by the American Arbitration Association (AAA) under its Consumer
                        Arbitration Rules. It may take place by video, phone or written submissions, or in person in
                        the county where you live. An arbitrator can award the same individual relief a court could.
                    </p>
                    <p><b>No class actions.</b> You and Ilumini Books LLC agree to bring claims only on an individual
                        basis, and not as a plaintiff or class member in any class, group or representative action.
                        You and we both give up the right to a jury trial.</p>
                    <p><b>30-day opt-out.</b> You can opt out of this arbitration agreement by emailing
                        <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a> within 30 days of first
                        accepting these terms (for example, your first order). Please include your name, the email
                        you used, and a clear statement that you want to opt out of arbitration. Opting out
                        won&rsquo;t affect your orders or your use of our website.</p>
                    <p><b>Governing law and venue.</b> These terms are governed by the laws of the State of Florida,
                        United States, and the Federal Arbitration Act. Any claim that isn&rsquo;t subject to
                        arbitration will be handled in the state or federal courts located in Florida, unless the law
                        says otherwise. Nothing in this section stops you from contacting a government agency or
                        using rights that can&rsquo;t be waived by law.</p>
                    <h2>General</h2>
                    <p>If any part of these terms can&rsquo;t be enforced, the rest still applies. If we don&rsquo;t
                        enforce a part of these terms right away, we can still do so later. You may not transfer
                        these terms to someone else without our permission. These terms, together with the policies
                        linked above, are the full agreement between you and Ilumini Books.</p>
                    <h2>Contact information</h2>
                    <p>Ilumini Books is owned and operated by Ilumini Books LLC, a Florida limited liability
                        company.<br>Email: <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a></p>

                    <p class="sh-more">Questions about these terms? Email
                        <a href="mailto:hello@iluminibooks.com">hello@iluminibooks.com</a> or
                        <a href="http://localhost:8000/contact">contact us</a>.
                    </p>
MARKER_END_OF_TERMS;
@endphp

@section('content')

    <main id="top">
        <section class="section sh-body">
            <div class="wrap sh-wrap">
                <div class="sh-intro">
                    <h1 class="sh-h1">{{ $pageData['Intro']['Heading'] ?? 'Terms & Conditions' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? 'Thank you for choosing Ilumini Books. Please read these terms carefully before placing your order.' !!}</div>
                    <p class="sh-date">{{ $pageData['Intro']['Date'] ?? 'Effective date: November 18, 2026' }}</p>
                </div>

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