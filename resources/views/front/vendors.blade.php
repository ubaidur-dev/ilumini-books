@extends('front.include.legacy-app')
@section('content')


    
    <div class="innerBan">
        <img src="{{ $pageData['Banner Vendor']['Image'] ?? 'front/images/innerbnr1.png' }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h3>{{ $pageData['Banner Vendor']['Heading'] ?? 'find out' }}</h3>
                        <h2>{{ $pageData['Banner Vendor']['Sub Heading'] ?? 'Vendors' }} </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-6">
                    <div class="about-content">
                        <h2 class="mainHead">
                            {{ $pageData['How it Works for Vendors']['Heading'] ?? 'How it Works for Vendors' }}</h2>
                        <p>{!! $pageData['How it Works for Vendors']['Paragraph'] ?? ('How it Works for Vendors' ?? '') !!} </p>
                        <h6>{{ $pageData['How it Works for Vendors']['Sub Heading'] ?? 'Key details you can share about your business' }}
                        </h6>

                        <ul class="custom-list mt-2">
                            @if (is_array($pageData['How it Works for Vendors']['Points'] ?? null))
                                @foreach ($pageData['How it Works for Vendors']['Points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['How it Works for Vendors']['Points'] ?? '' }}</li>
                            @endif
                        </ul>


                        <a href="{{ route('front.about') }}" class="themeBtn">Get Started</a>
                    </div>
                </div>
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

    















































    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">{{ $pageData['Our Platform']['Heading'] ?? 'Our Platform' }}</h3>
            <h2 class="mainHead">{{ $pageData['Our Platform']['Sub Heading'] ?? 'The Vendor Process' }}</h2>

            <div class="row justify-content-center pt-5">

                

                @if (isset($pageData['Our Platform - Data']['_items']))
                    @foreach ($pageData['Our Platform - Data']['_items'] as $platformItem)
                        <div class="col-md-4 mb-5">
                            <div class="services-wrapp">
                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>

                                <figure class="services-imag">
                                    <img src="{{ $platformItem['Image'] ?? '' }}" class="img-fluid" alt="">
                                </figure>

                                <div class="services-content">
                                    <h4>{{ $platformItem['Heading'] ?? '' }}</h4>
                                    <p>{!! $platformItem['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    

















    
    

















    
    


















    <section class="faq-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <figure>
                        <img src="{{ $pageData['FAQ']['Image'] ?? 'front/images/faqs-img.webp' }}" class="w-100"
                            alt="">
                    </figure>
                    <h2 class="mainHead">{{ $pageData['FAQ']['Heading'] ?? 'FAQ' }}</h2>
                    <p>{!! $pageData['FAQ']['Paragraph'] ??
                        'This is what you need to know as a vendor, provides a quick overview of how to get started on the platform, including signing up for free, creating a detailed listing, and showcasing your services to attract clients.' !!}
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="faq-container">

                        <div class="faq-list">
                            
                            @if (isset($pageData['FAQ - Data']['_items']))
                                @foreach ($pageData['FAQ - Data']['_items'] as $faq)
                                    <article class="faq-item">
                                        <button class="faq-header" aria-expanded="false"
                                            aria-controls="faq-panel-{{ $loop->iteration }}"
                                            id="faq-trigger-{{ $loop->iteration }}">

                                            <span class="faq-question">
                                                {!! $faq['Main Paragraph'] ?? '' !!}
                                            </span>

                                            <span class="faq-icon" aria-hidden="true"></span>
                                        </button>

                                        <div class="faq-body" id="faq-panel-{{ $loop->iteration }}" role="region"
                                            aria-labelledby="faq-trigger-{{ $loop->iteration }}">

                                            <p>{!! $faq['Paragraph'] ?? '' !!}</p>
                                        </div>
                                    </article>
                                @endforeach
                            @endif

                            

















                            
                            
















                            
                            

















                            
                            

















                            
                            

















                            
                            
















                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="connecting">
        <div class="connecting_text">
            <h3 class="subHead">{{ $pageData['Sign Up as a Vendor']['Heading'] ?? 'Sign Up as a Vendor' }}</h3>
            <h2 class="mainHead">
                {{ $pageData['Sign Up as a Vendor']['Sub Heading'] ?? 'Create a Listing & Start Connecting with Clients' }}
            </h2>
            <p>{!! $pageData['Sign Up as a Vendor']['Paragraph'] ??
                'Signing up as a vendor at House of Gigs is simple and free! By joining our platform, you can showcase your services to potential clients looking for reliable event vendors. Create a detailed profile with your contact info, portfolio, and service offerings to stand out and start attracting bookings right away.' !!}</p>
            <a href="javascript:;" class="themeBtn">Get Started</a>
        </div>
    </section>

    <section class="brand-sec">
        <div class="container">
            <h2 class="mainHead">or select a category to find the best party planning services</h2>
            <div class="swiper partySlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand18.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                
                                <h5>Bartenders</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand19.png') }}"
                                        class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Catering</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand20.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>DJs</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand21.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Kids</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand22.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Live Music</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand23.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                
                                <h5>Party Planners</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand24.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                
                                <h5>Photography</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand25.png') }}"
                                        class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                
                                <h5>Speakers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    


































































































                </div>
            </div>

            <div class="swiper-button-prevs party-prev">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="swiper-button-nexts party-next">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </section>



   <section class="products-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $homePage['Featured Products']['Heading'] ?? 'Featured Products' }}</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">
                @if(isset($homePage['Featured Products Data']['_items']))
                    @foreach($homePage['Featured Products Data']['_items'] as $product)
                        <div class="col-md-3">
                            <div class="products-wrapp">

                                <figure class="products-img">
                                    <img src="{{ $product['Image'] ?? '' }}" 
                                        class="img-fluid" 
                                        alt="{{ $product['Heading'] ?? 'Product' }}">
                                </figure>

                                <div class="products-content">
                                    <a href="{{ $product['Link'] ?? route('front.vendors') }}">
                                        {{ $product['Heading'] ?? 'Product Name' }}
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                







































            </div>
        </div>
    </section>


    <section class="contact-sec">
        <div class="container">
            <div class="contact-top" data-aos="fade-up" data-duration="3000">
                <h2 class="mainHead">Create Your Event</h2>
                <p>Fill out the form below to publish your event</p>
            </div>
            <form class="contact-form" data-aos="fade-up" data-duration="3000">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Event Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" class="form-control" placeholder="Event Date & Time">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Location">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="file" class="form-control" placeholder="Upload Image">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Ticket Info">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h5>Organizer Info:</h5>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="email">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Phone Number">
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <button class="themeBtn">Publish Event</button>
                    </div>
                </div>
            </form>
        </div>
    </section>


@endsection
