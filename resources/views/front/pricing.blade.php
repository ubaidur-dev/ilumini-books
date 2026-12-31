
@extends('front.include.legacy-app')
@section('content')


    
    <div class="innerBan">
        <img src="{{ $pageData ['Banner - Pricing']['Image'] ?? 'front/images/innerbnr1.png'}}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData ['Banner - Pricing']['Heading'] ??'Pricing'}}</h2>
                    </div>
                </div>
            </div>  
        </div>
    </div>
    

    <section class="membership-sec">
        <div class="container">
            <div class="inner-content">
                <h2 class="mainHead">{{ $pageData ['Membership Plans']['Heading'] ?? 'Membership Plans' }}</h2>
            </div>
            <div class="row">
                @if(isset($pageData['Membership Plans - Data']['_items']))
    @foreach($pageData['Membership Plans - Data']['_items'] as $plan)
        <div class="col-md-4">
            <div class="bg_box">

                <div class="rounded-box">
                    <h6>{{ $plan['Heading'] ?? '' }}</h6>
                </div>

                <div class="content">
                    <div class="pricing">
                        <h2>${{ $plan['Price'] ?? '' }}</h2>
                        <small>{{ $plan['Date'] ?? '' }}</small>

                        <article>
                            {!! $plan['Paragraph'] ?? '' !!}
                        </article>
                    </div>

                    <a href="#" class="themeBtn">
                        {{ $plan['Button Text'] ?? 'Subscribe' }}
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