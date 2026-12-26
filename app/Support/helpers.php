<?php

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('formatRupiah')) {
    function formatRupiah(int|float|null $amount): string
    {
        return 'Rp '.number_format((int) ($amount ?? 0), 0, ',', '.');
    }
}
if (! function_exists('normalizeWhatsappNumber')) {
    function normalizeWhatsappNumber(?string $number): string
    {
        $number = preg_replace('/\D+/', '', (string) $number) ?? '';
        if (str_starts_with($number, '0')) {
            return '62'.substr($number, 1);
        } if (str_starts_with($number, '8')) {
            return '62'.$number;
        }

        return $number;
    }
}
if (! function_exists('sanitizeHexColor')) {
    function sanitizeHexColor(?string $color, string $fallback = '#2563eb'): string
    {
        $color = trim((string) $color);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? strtolower($color) : $fallback;
    }
}
if (! function_exists('hexToRgbChannels')) {
    function hexToRgbChannels(?string $color, string $fallbackHex = '#2563eb'): string
    {
        $hex = sanitizeHexColor($color, $fallbackHex);

        return hexdec(substr($hex, 1, 2)).' '.hexdec(substr($hex, 3, 2)).' '.hexdec(substr($hex, 5, 2));
    }
}
if (! function_exists('safeExternalUrl')) {
    function safeExternalUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) ? $url : null;
    }
}
if (! function_exists('publicMediaUrl')) {
    function publicMediaUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/') || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
if (! function_exists('buildWhatsappUrl')) {
    function buildWhatsappUrl(?string $targetNumber, string $message): string
    {
        return 'https://wa.me/'.normalizeWhatsappNumber($targetNumber).'?text='.rawurlencode($message);
    }
}
if (! function_exists('buildOrderWhatsappMessage')) {
    function buildOrderWhatsappMessage(SiteSetting $settings, Order $order): string
    {
        $template = trim((string) ($settings->wa_message_template ?: SiteSetting::defaults()['wa_message_template']));
        $addons = is_array($order->selected_addons_snapshot) ? $order->selected_addons_snapshot : [];
        $list = $addons === [] ? '-' : collect($addons)->map(fn (array $a): string => $a['name'].' ('.formatRupiah($a['price']).')')->implode(', ');

        return str_replace(['{order_code}', '{client_name}', '{business_name}', '{package_name}', '{addons_list}', '{total_price}', '{notes}'], [$order->order_code, $order->client_name, $order->business_name ?: '-', $order->package_name_snapshot, $list, formatRupiah($order->total_price), $order->notes ?: '-'], $template);
    }
}
