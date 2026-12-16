@extends('LandingPage.layout')

@section('title', 'Layanan - ' . ($siteSetting?->site_name ?? 'Klinik Bunda Sejahtera'))

@section('content')
    <div class="pt-20">
        @include('LandingPage.section.services')
        @include('LandingPage.section.facilities')
        @include('LandingPage.section.testimonials')
        @include('LandingPage.section.contact')
    </div>
@endsection
