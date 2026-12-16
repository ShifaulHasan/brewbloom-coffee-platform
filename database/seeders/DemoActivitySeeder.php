<?php

namespace Database\Seeders;

use App\Enums\OptionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\CustomizationOption;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        $this->seedOrders();
        $this->seedReservations();
    }

    private function seedOrders(): void
    {
        $demo = User::where('email', 'customer@brewbloom.test')->firstOrFail();
        $customers = User::where('role', UserRole::Customer->value)->get();
        $products = Product::all();
        $sizes = CustomizationOption::where('type', OptionType::Size->value)->get();
        $milks = CustomizationOption::where('type', OptionType::Milk->value)->get();
        $sugars = CustomizationOption::where('type', OptionType::Sugar->value)->get();

        for ($i = 1; $i <= 36; $i++) {
            $customer = $i <= 6 ? $demo : $customers->random();
            $placedAt = now()->subDays(random_int(0, 29))->subMinutes(random_int(5, 600));

            if ($i >= 7 && $i <= 12) {
                $placedAt = now()->subMinutes(random_int(3, 90));
            }

            $status = $placedAt->isToday()
                ? Arr::random([OrderStatus::Pending, OrderStatus::Brewing, OrderStatus::Ready])
                : (random_int(1, 10) === 1 ? OrderStatus::Cancelled : OrderStatus::Completed);

            $items = [];
            foreach ($products->random(random_int(1, 3)) as $product) {
                $quantity = random_int(1, 2);
                $size = $milk = $sugar = null;
                $unitPrice = $product->current_price;

                if ($product->is_customizable) {
                    $size = $sizes->random();
                    $milk = $milks->random();
                    $sugar = $sugars->random();
                    $unitPrice += (float) $size->price_modifier + (float) $milk->price_modifier;
                }

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $size?->name,
                    'milk' => $milk?->name,
                    'sugar_level' => $sugar?->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $unitPrice * $quantity,
                ];
            }

            $subtotal = collect($items)->sum('line_total');

            $paymentStatus = match ($status) {
                OrderStatus::Pending => PaymentStatus::Unpaid,
                OrderStatus::Cancelled => PaymentStatus::Failed,
                default => PaymentStatus::Paid,
            };

            $points = $status === OrderStatus::Completed ? intdiv((int) $subtotal, 10) : 0;

            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'BB' . $placedAt->format('ymd') . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'status' => $status,
                'payment_status' => $paymentStatus,
                'payment_method' => $paymentStatus === PaymentStatus::Paid ? Arr::random(['sslcommerz', 'cash']) : null,
                'subtotal' => $subtotal,
                'discount' => 0,
                'total' => $subtotal,
                'points_earned' => $points,
                'created_at' => $placedAt,
                'updated_at' => $placedAt,
            ]);

            $order->items()->createMany($items);

            if ($points > 0) {
                LoyaltyTransaction::create([
                    'user_id' => $customer->id,
                    'order_id' => $order->id,
                    'points' => $points,
                    'type' => 'earned',
                    'description' => "Earned from order {$order->order_number}",
                ]);
                $customer->increment('loyalty_points', $points);
            }
        }
    }

    private function seedReservations(): void
    {
        $customers = User::where('role', UserRole::Customer->value)->get();
        $tables = RestaurantTable::all();

        $slots = [
            '10:00:00' => '12:00:00',
            '12:00:00' => '14:00:00',
            '14:00:00' => '16:00:00',
            '16:00:00' => '18:00:00',
            '18:00:00' => '20:00:00',
            '20:00:00' => '22:00:00',
        ];

        $taken = [];

        for ($i = 0; $i < 14; $i++) {
            $table = $tables->random();
            $date = now()->addDays(random_int(0, 4))->toDateString();
            $start = array_rand($slots);
            $key = "{$table->id}-{$date}-{$start}";

            if (isset($taken[$key])) {
                continue;
            }
            $taken[$key] = true;

            Reservation::create([
                'user_id' => $customers->random()->id,
                'restaurant_table_id' => $table->id,
                'reservation_date' => $date,
                'start_time' => $start,
                'end_time' => $slots[$start],
                'guests' => random_int(1, $table->capacity),
                'status' => Arr::random([ReservationStatus::Pending, ReservationStatus::Confirmed, ReservationStatus::Confirmed]),
            ]);
        }
    }
}
