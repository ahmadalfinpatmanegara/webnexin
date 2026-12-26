<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class DemoController extends Controller
{
    public const AVAILABLE_DEMOS = [
        'toko-kita' => 'demos.toko-online',
        'sistem-custom' => 'demos.web-app',
        'bisnis-pro' => 'demos.company-profile',
        'promo-digital' => 'demos.landing-page',
    ];

    public static function hasDemo(?string $slug): bool
    {
        return is_string($slug) && isset(self::AVAILABLE_DEMOS[$slug]);
    }

    public static function previewType(?string $slug): string
    {
        return match ($slug) {
            'toko-kita' => 'store',
            'sistem-custom' => 'app',
            'bisnis-pro' => 'company',
            'promo-digital' => 'landing',
            default => 'default',
        };
    }

    public function show(string $slug): Response
    {
        abort_unless(self::hasDemo($slug), 404);

        return response()->view(self::AVAILABLE_DEMOS[$slug], [
            'portfolio' => Portfolio::query()->where('slug', $slug)->first(),
            'settings' => SiteSetting::current(),
        ])->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Content-Security-Policy', "frame-ancestors 'self'");
    }
}
