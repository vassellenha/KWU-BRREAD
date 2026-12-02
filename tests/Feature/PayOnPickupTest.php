<?php

namespace Tests\Feature;

use App\Models\Component;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\ComponentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayOnPickupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(ComponentSeeder::class);
        SiteSetting::put(['contact_whatsapp' => 'Atmint Amba: 0821 3601 9367']);
    }

    private function payload(array $extra = []): array
    {
        $bread = Component::where('category', 'bread')->firstOrFail();
        $flavor = Component::where('category', 'ice_cream')->firstOrFail();

        return array_merge([
            'customer_name' => 'Pembeli Tempat',
            'customer_phone' => '081200000009',
            'items' => [['component_ids' => [$bread->id, $flavor->id], 'quantity' => 1]],
        ], $extra);
    }

    public function test_a_pay_on_pickup_order_gets_its_tracking_link_straight_away(): void
    {
        $response = $this->postJson('/api/orders', $this->payload(['pay_on_pickup' => true, 'admin_name' => 'Atmint Amba']))
            ->assertCreated();

        $order = Order::where('order_number', $response->json('order_number'))->firstOrFail();

        $this->assertTrue($order->pay_on_pickup);
        $this->assertNull($order->chat_admin);
        $this->assertNotEmpty($order->confirmation_token);
        $response->assertJsonPath('status_url', route('order.status', ['token' => $order->confirmation_token]));

        $this->get($response->json('status_url'))->assertOk()->assertSee('Bayar langsung di tempat', false);
    }

    public function test_a_normal_order_has_no_link_until_staff_confirm(): void
    {
        $response = $this->postJson('/api/orders', $this->payload(['admin_name' => 'Atmint Amba']))->assertCreated();

        $order = Order::where('order_number', $response->json('order_number'))->firstOrFail();

        $this->assertFalse($order->pay_on_pickup);
        $this->assertNull($order->confirmation_token);
        $this->assertNull($response->json('status_url'));
    }

    public function test_staff_confirm_keeps_the_link_the_customer_already_has(): void
    {
        $response = $this->postJson('/api/orders', $this->payload(['pay_on_pickup' => true]))->assertCreated();
        $order = Order::where('order_number', $response->json('order_number'))->firstOrFail();
        $token = $order->confirmation_token;

        $staff = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($staff)->post(route('staff.orders.confirm', $order));

        $this->assertSame($token, $order->fresh()->confirmation_token);
        $this->get(route('order.status', ['token' => $token]))->assertOk();
    }
}
