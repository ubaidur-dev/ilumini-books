

@extends('front.include.legacy-app')

@section('content')
    <div class="container my-5">
        <x-services::checkout :service="$service" :package="$package" success-url="{{ route('services-demo.success') }}" />
    </div>
@endsection
