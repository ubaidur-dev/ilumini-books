@extends('front.include.app')

@section('title', $pageData['Contact']['Meta Title'] ?? 'Contact Us · Ilumini Books')

@php
    $pageCss = ['contact'];
    $contactIcons = \App\Helpers\IconLibrary::icons();
    $socialIcons = \App\Helpers\SocialIconLibrary::icons();
@endphp

@section('content')

    <main id="top">
        <section class="section contact-body">
            <div class="wrap contact-wrap">
                <div class="contact-intro">
                    <h1 class="story-h1">{{ $pageData['Contact']['Heading'] ?? 'Contact Us' }}</h1>
                    <p class="contact-open">{{ $pageData['Contact']['Opening'] ?? "We'd love to hear from you!" }}</p>
                    <div class="contact-lead">{!! $pageData['Contact']['Lead'] ?? 'Have a question about your order, personalization, or our books? Send us a message and our team will get back to you.' !!}</div>
                    <ul class="contact-info">
                        <li><span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $contactIcons[$pageData['Contact']['Email Icon'] ?? ''] ?? $contactIcons['Mail'] !!}
                                </svg></span>
                            <div><b>Email us</b><a
                                    href="mailto:{{ $pageData['Contact']['Email'] ?? 'hello@iluminibooks.com' }}">{{ $pageData['Contact']['Email'] ?? 'hello@iluminibooks.com' }}</a>
                            </div>
                        </li>
                        <li><span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $contactIcons[$pageData['Contact']['Response Time Icon'] ?? ''] ?? $contactIcons['Clock'] !!}
                                </svg></span>
                            <div><b>Response time</b><span>{{ $pageData['Contact']['Response Time'] ?? 'We reply within 24–48 hours' }}</span></div>
                        </li>
                        <li><span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $socialIcons[$pageData['Contact']['Follow Us Icon'] ?? ''] ?? $socialIcons['Instagram'] !!}
                                </svg></span>
                            <div><b>Follow us</b><a href="{{ \App\Models\Setting::getValue('instagram_url', 'https://www.instagram.com/iluminibooks') }}" target="_blank"
                                    rel="noopener">{{ \App\Models\Setting::getValue('instagram_handle', '@iluminibooks') }}</a></div>
                        </li>
                    </ul>
                </div>
                <form class="contact-form" id="contact-form">
                    <h2>Send us a message</h2>
                    <div class="cf-row">
                        <label class="cf-field"><span>Name</span><input type="text" name="name" autocomplete="name"
                                required></label>
                        <label class="cf-field"><span>Email</span><input type="email" name="email" autocomplete="email"
                                required></label>
                    </div>
                    <label class="cf-field"><span>Order number <em>(optional)</em></span><input type="text"
                            name="order"></label>
                    <label class="cf-field"><span>Message</span><textarea name="message" rows="5" required></textarea></label>
                    <button class="pill ink" type="submit">Send Message</button>
                    <p class="cf-status" id="cf-status" role="status"></p>
                </form>
            </div>
        </section>
        <svg class="wave bg-butter" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z" />
        </svg>
    </main>
@endsection
