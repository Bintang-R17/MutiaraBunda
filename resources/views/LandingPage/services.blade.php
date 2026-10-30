@extends('LandingPage.layout')

@section('title', 'Layanan - ' . ($siteSetting?->site_name ?? 'BPM Mutiara Bunda'))

@section('content')
    <div class="pt-20">
        @include('LandingPage.section.services')
    </div>
@endsection
