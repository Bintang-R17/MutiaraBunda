<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Facility;
use App\Models\ContactSection;
use App\Models\HeroSection;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Team;

class LandingPageController extends Controller
{
    /**
     * Display landing page
     */
    public function index()
    {
        $siteSetting = SiteSetting::first();
        $heroSection = HeroSection::getActive();
        $services = Service::getActive();
        $aboutSection = AboutSection::getActive();
        $facilities = Facility::getActive();
        $contactSection = ContactSection::getActive();
        $testimonials = Testimonial::active()->latest()->take(6)->get();
        $totalTestimonials = Testimonial::active()->count();
        $averageRating = Testimonial::active()->avg('rating') ?? 5;
        $teams = Team::getActive();
        
        return view('LandingPage.welcome', compact('siteSetting', 'heroSection', 'services', 'aboutSection', 'facilities', 'contactSection', 'testimonials', 'totalTestimonials', 'averageRating', 'teams'));
    }

    /**
     * Display about page
     */
    public function about()
    {
        return view('LandingPage.about');
    }

    /**
     * Display services page
     */
    public function services()
    {
        return view('LandingPage.services');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('LandingPage.contact');
    }
}
