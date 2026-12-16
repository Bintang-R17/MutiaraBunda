<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\ContactSection;
use App\Models\DoctorVisit;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\GalleryPost;
use App\Models\HeroSection;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Treatment;
use App\Support\Media;
use App\Support\ScheduleParser;
use App\Support\WhatsApp;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    /**
     * Display landing page
     */
    public function index()
    {
        $siteSetting = SiteSetting::getActive() ?? SiteSetting::first();
        $heroSection = HeroSection::getActive();
        $aboutSection = AboutSection::getActive();
        $contactSection = ContactSection::getActive();
        $services = Service::getActive();
        $facilities = Facility::getActive()->values();
        $teams = Team::getActive();
        $testimonials = Testimonial::active()->latest()->take(8)->get();
        $totalTestimonials = Testimonial::active()->count();
        $averageRating = (float) (Testimonial::active()->avg('rating') ?? 5);
        $treatments = Treatment::active()->ordered()->get()->groupBy('category');
        $faqs = Faq::active()->ordered()->get();
        $galleryPosts = GalleryPost::active()->latestFirst()->take(12)->get();

        $today = now()->startOfDay();
        $doctorVisits = DoctorVisit::active()
            ->betweenDates($today->copy()->startOfMonth(), $today->copy()->addMonthNoOverflow()->endOfMonth())
            ->orderBy('visit_date')
            ->orderBy('start_time')
            ->get();
        $visitsThisMonth = $doctorVisits->filter(fn ($visit) => $visit->visit_date->isSameMonth($today))->count();

        $whatsapp = WhatsApp::number($contactSection?->whatsapp, $siteSetting?->whatsapp);
        $openingHours = ScheduleParser::parse($contactSection?->operating_hours ?: 'Setiap hari, 08.00 - 20.00');

        $teamSchedules = $teams->mapWithKeys(fn (Team $team) => [
            $team->id => ScheduleParser::parse($team->schedule_entries),
        ]);

        $calendar = [
            'whatsapp' => $whatsapp,
            'openDays' => $openingHours['days'],
            'openHours' => $openingHours['hours'],
            'visits' => $doctorVisits->map(fn (DoctorVisit $visit) => [
                'date' => $visit->visit_date->toDateString(),
                'name' => $visit->doctor_name,
                'title' => $visit->doctor_title,
                'services' => $visit->services,
                'hours' => $visit->hours_label,
                'note' => $visit->note,
                'photo' => Media::url($visit->photo),
            ])->values(),
            'team' => $teams->map(fn (Team $team) => [
                'name' => $team->name,
                'role' => $team->speciality,
                'initial' => Str::upper(Str::substr(trim(preg_replace('/^(bidan|dr\.?|ns\.?)\s+/i', '', $team->name)), 0, 1)),
                'photo' => Media::url($team->photo),
                'hours' => $teamSchedules[$team->id]['hours'],
            ])->filter(fn ($member) => ! empty($member['hours']))->values(),
        ];

        return view('LandingPage.welcome', compact(
            'siteSetting',
            'heroSection',
            'aboutSection',
            'contactSection',
            'services',
            'facilities',
            'teams',
            'teamSchedules',
            'testimonials',
            'totalTestimonials',
            'averageRating',
            'treatments',
            'faqs',
            'galleryPosts',
            'visitsThisMonth',
            'whatsapp',
            'openingHours',
            'calendar',
        ));
    }

    /**
     * Halaman lama sekarang menjadi bagian dari landing page satu halaman.
     */
    public function about()
    {
        return redirect()->to(route('home') . '#tentang', 301);
    }

    public function services()
    {
        return redirect()->to(route('home') . '#kehamilan', 301);
    }

    public function contact()
    {
        return redirect()->to(route('home') . '#kontak', 301);
    }
}
