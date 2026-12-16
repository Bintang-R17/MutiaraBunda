@extends('LandingPage.layout')

@section('title', 'Tentang Kami - ' . ($siteSetting?->site_name ?? 'Klinik Bunda Sejahtera'))

@section('content')
    <div class="pt-20">
        @include('LandingPage.section.about')
        @include('LandingPage.section.team')
        @include('LandingPage.section.testimonials')
        @include('LandingPage.section.contact')
    </div>
@endsection
