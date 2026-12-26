<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Order;
use App\Models\Package;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::query()->create(SiteSetting::defaults());
        SiteSetting::flushCache();
    }

    public function test_valid_order_uses_database_prices_and_snapshots(): void
    {
        $package = Package::query()->create(['name' => 'Paket', 'slug' => 'paket', 'price' => 500000, 'discount_price' => 350000, 'is_active' => true]);
        $firstAddon = Addon::query()->create(['name' => 'Addon 1', 'price' => 100000, 'is_active' => true]);
        $secondAddon = Addon::query()->create(['name' => 'Addon 2', 'price' => 50000, 'is_active' => true]);

        $response = $this->post(route('orders.store'), ['client_name' => 'Klien', 'client_whatsapp' => '0812-3456-7890', 'package_id' => $package->id, 'addon_ids' => [$firstAddon->id, $secondAddon->id], 'total_price' => 1, 'status' => 'selesai']);
        $order = Order::query()->firstOrFail();

        $this->assertSame(500000, $order->total_price);
        $this->assertSame('6281234567890', $order->client_whatsapp);
        $this->assertSame('baru', $order->status);
        $this->assertSame('Paket', $order->package_name_snapshot);
        $response->assertRedirect();
    }

    public function test_unsigned_success_url_is_forbidden(): void
    {
        Order::query()->create([
            'order_code' => 'WNX-TEST-0001',
            'client_name' => 'Klien',
            'client_whatsapp' => '6281234567890',
            'package_name_snapshot' => 'Custom / Tanpa Paket Dasar',
            'total_price' => 0,
        ]);

        $this->get('/orders/WNX-TEST-0001/success')->assertForbidden();
    }

    public function test_custom_order_with_notes_is_allowed(): void
    {
        $this->post(route('orders.store'), ['client_name' => 'Klien', 'client_whatsapp' => '081234567890', 'notes' => 'Custom'])->assertRedirect();
        $this->assertSame(0, Order::query()->value('total_price'));
        $this->assertSame('Custom / Tanpa Paket Dasar', Order::query()->value('package_name_snapshot'));
    }
}
