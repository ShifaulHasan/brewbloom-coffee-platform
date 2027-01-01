<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $overrides = []): Product
    {
        $category = Category::create(['name' => 'Pastries', 'slug' => 'pastries', 'sort_order' => 1]);

        return Product::create($overrides + [
            'category_id' => $category->id,
            'name' => 'Butter Croissant',
            'slug' => 'butter-croissant',
            'base_price' => 135,
            'is_available' => true,
            'is_customizable' => false,
        ]);
    }

    public function test_an_item_can_be_added_to_the_cart(): void
    {
        $product = $this->product();

        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2])
            ->assertCreated()
            ->assertJsonPath('count', 2)
            ->assertJsonPath('subtotal', 270);
    }

    public function test_a_sold_out_item_is_refused(): void
    {
        $product = $this->product(['is_sold_out' => true, 'stock_note' => 'Fresh batch tomorrow.']);

        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('product_id');
    }

    public function test_the_quantity_is_limited(): void
    {
        $product = $this->product();

        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 11])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');
    }

    public function test_admins_cannot_place_orders(): void
    {
        $product = $this->product();
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1])
            ->assertForbidden();
    }
}