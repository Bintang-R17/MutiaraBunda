@extends('LandingPage.layout')

@section('title', $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera')

@section('content')
    @include('LandingPage.section.hero')
    @include('LandingPage.section.services')
    @include('LandingPage.section.about')
    @include('LandingPage.section.facilities')
    @include('LandingPage.section.team')
    @include('LandingPage.section.testimonials')
    @include('LandingPage.section.contact')
    @include('LandingPage.section.map')
@endsection
