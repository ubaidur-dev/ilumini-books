<header>
    @php
        $websiteLogo = \App\Models\Setting::where('key', 'website_logo')->first();
        $logoUrl =
            $websiteLogo && $websiteLogo->getFirstMediaUrl('logos')
                ? $websiteLogo->getFirstMediaUrl('logos')
                : asset('front/images/logo.webp');
    @endphp

    <nav class="navbar navbar-expand-lg p-0">
        <div class="container">
            <a class="navbar-brand" href="{{ route('front.index') }}">
                <img src="{{ $logoUrl }}" alt="Website Logo" class="img-fluid" style="max-height:60px;">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fas fa-bars"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('front.index') }}">Home <span
                                class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.about') }}">About</a>
                    </li>
                    


                    <li class="nav-item">
                        @if (Route::has('vendor-listing'))
                        <a class="nav-link" href="{{ route('vendor-listing') }}">Vendor</a>
                        @endif
                    </li>
                    @if (Route::has('product-listing'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product-listing') }}">Products</a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.how-it-works') }}">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.pricing') }}">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.contact') }}">Contact</a>
                    </li>
                    @if (Route::has('cart.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.view') }}">Cart</a>
                    </li>
                    @endif
                </ul>
                <div class="form-inline">

                    @if (Auth::check())
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="themeBtn">Logout</button>
                        </form>
                    @else
                        @if (Route::has('vendor-sign'))
                        <a href="{{ route('vendor-sign') }}" class="themeBtn">Login as Vendor</a>
                        @endif
                        <a href="{{ route('login') }}" class="themeBtn">Login as User</a>
                    @endif

                </div>
            </div>
        </div>
    </nav>
</header>
