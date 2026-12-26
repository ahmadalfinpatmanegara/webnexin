<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Addon;
use App\Models\Order;
use App\Models\Package;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $order = DB::transaction(function () use ($validated): Order {
            $package = ! empty($validated['package_id']) ? Package::query()->whereKey($validated['package_id'])->where('is_active', true)->firstOrFail() : null;
            $packageId = $package?->id;
            $packageName = $package?->name ?? 'Custom / Tanpa Paket Dasar';
            $packagePrice = $package ? (int) $package->effective_price : 0;
            $addons = ! empty($validated['addon_ids']) ? Addon::query()->whereIn('id', $validated['addon_ids'])->where('is_active', true)->orderBy('sort_order')->get() : collect();
            $addonsSnapshot = $addons->map(fn (Addon $addon): array => ['id' => (int) $addon->id, 'name' => $addon->name, 'price' => (int) $addon->price])->values()->all();
            $totalPrice = $packagePrice + (int) $addons->sum(fn (Addon $addon): int => (int) $addon->price);

            return Order::query()->create(['order_code' => Order::generateOrderCode(), 'client_name' => $validated['client_name'], 'client_whatsapp' => normalizeWhatsappNumber($validated['client_whatsapp']), 'client_email' => $validated['client_email'] ?? null, 'business_name' => $validated['business_name'] ?? null, 'package_id' => $packageId, 'package_name_snapshot' => $packageName, 'package_price_snapshot' => $packagePrice, 'selected_addons_snapshot' => $addonsSnapshot, 'total_price' => $totalPrice, 'notes' => $validated['notes'] ?? null, 'status' => 'baru']);
        });

        return redirect(URL::temporarySignedRoute('orders.success', now()->addHours(24), ['order' => $order->order_code]));
    }

    public function success(Order $order): View
    {
        $settings = SiteSetting::current();
        $whatsappUrl = buildWhatsappUrl($settings->whatsapp_number, buildOrderWhatsappMessage($settings, $order));

        return view('orders.success', compact('settings', 'order', 'whatsappUrl'));
    }
}
