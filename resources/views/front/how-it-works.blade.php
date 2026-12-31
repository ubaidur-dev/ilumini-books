
@extends('front.include.legacy-app')
@section('content')

    
    <div class="innerBan">
        <img src="{{ $pageData ['Banner How It Works'] ['Image'] ?? 'front/images/innerbnr1.png'}}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData ['Banner How It Works'] ['Heading'] ?? 'How It Works'}}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    























































































































































    <section class="how-it-section">
    <div class="container">

        <h2 class="mainHead">
            {!! $pageData['Solutions For Your Party Planning Needs']['Heading'] ?? '' !!}
        </h2>

        @if(isset($pageData['Solutions For Your Party Planning Needs - Data']['_items']))
            @foreach($pageData['Solutions For Your Party Planning Needs - Data']['_items'] as $index => $item)
                @php
                    $reverseClass = $index % 2 == 1 ? 'flex-row-reverse' : '';
                @endphp

                <div class="row align-items-center {{ $reverseClass }}">
                    
                    <div class="col-md-6">
                        <figure>
                            <img src="{{ $item['Image'] ?? '' }}" class="img-fluid" alt="">
                        </figure>
                    </div>

                    <div class="col-md-6">
                        <div class="how-wrap {{ $reverseClass ? 'howrap2' : '' }}">
                            <h3>{{ $item['Heading'] ?? '' }}</h3>
                            <p>{!! $item['Paragraph'] ?? '' !!}</p>
                            <a href="#" class="themeBtn">{{ $item['Button'] ?? 'BOOK NOW' }}</a>
                        </div>
                    </div>

                </div>
            @endforeach
        @endif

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