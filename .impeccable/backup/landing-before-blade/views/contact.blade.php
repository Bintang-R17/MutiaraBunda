@extends('LandingPage.layout')

@section('title', 'Kontak - ' . ($siteSetting?->site_name ?? 'Klinik Bunda Sejahtera'))

@section('content')
    <div class="pt-20">
        @include('LandingPage.section.contact')
        @include('LandingPage.section.map')
    </div>
@endsection
