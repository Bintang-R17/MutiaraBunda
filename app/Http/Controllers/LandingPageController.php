<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Facility;
use App\Models\ContactSection;
use App\Models\HeroSection;
use App\Models\Service;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /**
     * Display landing page
     */
    public function index()
    {
        $heroSection = HeroSection::getActive();
        $services = Service::getActive();
        $aboutSection = AboutSection::getActive();
        $facilities = Facility::getActive();
        $contactSection = ContactSection::getActive();
        
        return view('LandingPage.welcome', compact('heroSection', 'services', 'aboutSection', 'facilities', 'contactSection'));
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
