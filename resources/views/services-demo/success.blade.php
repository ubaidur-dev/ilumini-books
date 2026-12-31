

@extends('front.include.legacy-app')

@section('content')
    <x-services::success services-url="{{ route('services-demo.index') }}" />
@endsection
