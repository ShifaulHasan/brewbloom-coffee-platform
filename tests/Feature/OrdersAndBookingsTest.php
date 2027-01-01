<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\LoyaltyService;
use App\Services\OrderStatusService;
use App\Services\ReservationService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrdersAndBookingsTest extends TestCase
{
    use RefreshDatabase;

    private function order(User $user, array $overrides = []): Order
    {
        return Order::create($overrides + [
            'user_id' => $user->id,
            'order_number' => 'BBTEST' . random_int(1000, 9999),
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'subtotal' => 250,
            'total' => 250,
        ]);
    }

    public function test_an_order_moves_through_the_kitchen_and_awards_points(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $order = $this->order($user);
        $status = app(OrderStatusService::class);

        $status->advance($order, OrderStatus::Pending);
        $status->advance($order, OrderStatus::Brewing);
        $done = $status->advance($order, OrderStatus::Ready);

        $this->assertSame(OrderStatus::Completed, $done->status);
        $this->assertSame(PaymentStatus::Paid, $done->payment_status);
        $this->assertSame(25, $user->fresh()->loyalty_points); // 1 point per 10 taka
    }

    public function test_a_stale_click_is_rejected(): void
    {
        $order = $this->order(User::factory()->create());
        $status = app(OrderStatusService::class);

        $status->advance($order, OrderStatus::Pending);

        $this->expectException(DomainException::class);
        $status->advance($order, OrderStatus::Pending); // the order is already brewing
    }

    public function test_cancelling_an_order_refunds_the_points_only_once(): void
    {
        $user = User::factory()->create(['loyalty_points' => 300]);
        $order = $this->order($user, ['points_redeemed' => 200, 'discount' => 100, 'total' => 150]);

        app(OrderStatusService::class)->cancel($order, OrderStatus::Pending);
        app(LoyaltyService::class)->refund($order); // a second call must change nothing

        $this->assertSame(500, $user->fresh()->loyalty_points);
    }

    public function test_the_same_table_cannot_be_booked_twice_for_one_slot(): void
    {
        $table = RestaurantTable::create(['name' => 'Window 1', 'capacity' => 4]);
        $date = today()->addDay()->toDateString();
        $booking = ['date' => $date, 'start' => '10:00', 'guests' => 2, 'table_id' => $table->id];
        $service = app(ReservationService::class);

        $service->book(User::factory()->create(), $booking);

        $this->expectException(ValidationException::class);
        $service->book(User::factory()->create(), $booking);
    }

    public function test_a_table_must_be_big_enough(): void
    {
        $table = RestaurantTable::create(['name' => 'Window 2', 'capacity' => 2]);

        $this->expectException(ValidationException::class);

        app(ReservationService::class)->book(User::factory()->create(), [
            'date' => today()->addDay()->toDateString(),
            'start' => '10:00',
            'guests' => 5,
            'table_id' => $table->id,
        ]);
    }
}