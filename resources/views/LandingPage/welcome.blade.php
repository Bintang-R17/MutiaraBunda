@extends('LandingPage.layout')

{{-- Variabel bersama: dipakai section, navbar, footer, dan layout. --}}
@php
    $siteName = $siteSetting?->site_name ?: 'Klinik Bunda Sejahtera';
    $siteTagline = 'Praktik Bidan · Spa Baby & Mom';
    $logoUrl = \App\Support\Media::url($siteSetting?->logo_path);
    $faviconUrl = \App\Support\Media::url($siteSetting?->favicon_path);
    $wa = fn (string $message) => \App\Support\WhatsApp::link($whatsapp ?? null, $message) ?? '#kontak';
    $hoursRange = collect($openingHours['hours'] ?? [])->filter()->first() ?? '08.00 – 20.00';
    $openEveryDay = count($openingHours['days'] ?? []) === 7;
    $navLinks = [
        '#kehamilan' => 'Kehamilan',
        '#jadwal' => 'Jadwal Dokter',
        '#spa' => 'Spa Baby & Mom',
        '#yoga' => 'Yoga Hamil',
        '#tim' => 'Tim',
        '#galeri' => 'Galeri',
        '#faq' => 'FAQ',
        '#kontak' => 'Kontak',
    ];
@endphp

@section('content')
    @include('LandingPage.section.hero')
    @include('LandingPage.section.pregnancy')
    @include('LandingPage.section.schedule')
    @include('LandingPage.section.spa')
    @include('LandingPage.section.yoga')
    @include('LandingPage.section.team')
    @include('LandingPage.section.about')
    @include('LandingPage.section.gallery')
    @include('LandingPage.section.testimonials')
    @include('LandingPage.section.faq')
    @include('LandingPage.section.contact')
@endsection

@push('landing-data')
    <script type="application/json" id="landing-data">@json($calendar)</script>
@endpush
