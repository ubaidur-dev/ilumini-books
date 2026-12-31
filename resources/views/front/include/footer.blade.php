
<footer class="foot" id="contact">
    <div class="wrap">
        <div class="foot-grid">
            <div class="foot-brand">
                @if ($siteLogoUrl)
                    <img class="logo foot-logo" src="{{ $siteLogoUrl }}" alt="Ilumini Books">
                @else
                    <svg class="logo foot-logo" viewBox="0 0 1464 492" role="img" aria-label="Ilumini Books">
                        <use href="#ilumini-logo" />
                    </svg>
                @endif
            </div>
            <div>
                <h3>About Ilumini</h3>
                <ul>
                    <li><a href="{{ route('front.about') }}"@if(request()->routeIs('front.about')) aria-current="page"@endif>Our Story</a></li>
                    <li><a href="{{ route('front.our-books') }}"@if(request()->routeIs('front.our-books')) aria-current="page"@endif>Our Books</a></li>
                    <li><a href="{{ route('front.index') }}#faq">FAQs</a></li>
                    <li><a href="{{ route('front.contact') }}"@if(request()->routeIs('front.contact')) aria-current="page"@endif>Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h3>Help &amp; Information</h3>
                <ul>
                    <li><a href="{{ route('front.shipping') }}"@if(request()->routeIs('front.shipping')) aria-current="page"@endif>Shipping &amp; Delivery</a></li>
                    <li><a href="{{ route('front.returns') }}"@if(request()->routeIs('front.returns')) aria-current="page"@endif>Returns Policy</a></li>
                    <li><a href="{{ route('front.privacy') }}"@if(request()->routeIs('front.privacy')) aria-current="page"@endif>Privacy Policy</a></li>
                    <li><a href="{{ route('front.terms') }}"@if(request()->routeIs('front.terms')) aria-current="page"@endif>Terms &amp; Conditions</a></li>
                </ul>
            </div>
            <div class="foot-side">
                <h3>Follow Us</h3><a class="foot-chip" href="{{ $siteInstagramUrl }}" target="_blank"
                    rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                        aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4.2" />
                        <circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none" />
                    </svg><span>{{ $siteInstagramHandle }}</span></a>
            </div>
        </div>
        <p class="copyright">{!! $footerCopyright !!}</p>
    </div>
</footer>
