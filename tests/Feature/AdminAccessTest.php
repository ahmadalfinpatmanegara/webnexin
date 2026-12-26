<?php

namespace Tests\Feature;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_and_login_page_is_available(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_registered_resources_and_orders_cannot_be_created(): void
    {
        SiteSetting::query()->create(SiteSetting::defaults());
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        foreach (['/admin', '/admin/manage-site-settings', '/admin/packages', '/admin/addons', '/admin/services', '/admin/process-steps', '/admin/portfolios', '/admin/testimonials', '/admin/faqs', '/admin/orders'] as $uri) {
            $this->get($uri)->assertOk();
        }

        $order = Order::query()->create(['order_code' => 'WNX-TEST-0001', 'client_name' => 'Klien', 'client_whatsapp' => '6281234567890', 'package_name_snapshot' => 'Custom / Tanpa Paket Dasar', 'total_price' => 0]);
        $this->get('/admin/orders/'.$order->order_code)->assertOk();
        $this->get('/admin/orders/create')->assertNotFound();
        $this->assertFalse(OrderResource::canCreate());
    }
}
