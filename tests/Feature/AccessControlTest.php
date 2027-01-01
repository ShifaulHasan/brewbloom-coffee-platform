<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Test-e Vite build lagbe na
        $this->withoutVite();
    }

    private function order(User $user): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'order_number' => 'BBTEST' . $user->id,
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'subtotal' => 100,
            'total' => 100,
        ]);
    }

    public function test_the_home_page_loads_for_guests(): void
    {
        $this->get('/')->assertOk()->assertSee(config('app.name'));
    }

    public function test_guests_are_sent_to_the_sign_in_page_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_customers_cannot_open_the_admin_area(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admins_can_open_the_dashboard(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admins_cannot_check_out(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get('/checkout')->assertForbidden();
    }

    public function test_a_customer_cannot_open_someone_elses_order(): void
    {
        $owner = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs(User::factory()->create())->get("/orders/{$order->id}")->assertForbidden();
        $this->actingAs($owner)->get("/orders/{$order->id}")->assertOk();
    }
}