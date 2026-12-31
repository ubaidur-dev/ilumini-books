

@extends('front.include.legacy-app')

@section('content')
    <div class="container my-5">
        <x-services::service-detail :service="$service" />
    </div>
@endsection
