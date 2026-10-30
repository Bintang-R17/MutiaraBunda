@extends('LandingPage.layout')

@section('title', 'Tentang Kami - ' . ($siteSetting?->site_name ?? 'BPM Mutiara Bunda'))

@section('content')
    <div class="pt-20">
        @include('LandingPage.section.about')
    </div>
@endsection
