<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::current();
        $services = Service::query()->active()->get();
        $processSteps = ProcessStep::query()->active()->get();
        $packages = Package::query()->active()->with('features')->get();
        $addons = Addon::query()->active()->get();
        $portfolios = Portfolio::query()->active()->get();
        $portfolioCategories = $portfolios->pluck('category')->filter()->unique()->values();
        $testimonials = Testimonial::query()->active()->get();
        $faqs = Faq::query()->active()->get();

        return view('landing.index', compact('settings', 'services', 'processSteps', 'packages', 'addons', 'portfolios', 'portfolioCategories', 'testimonials', 'faqs'));
    }
}
