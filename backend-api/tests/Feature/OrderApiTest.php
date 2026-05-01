<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_order_and_stock_is_reduced(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Starter Kit',
            'price' => 49,
            'stock' => 10,
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 2,
                    ],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('order.total_price', 98);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_price' => 98,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 98,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
    }

    public function test_order_fails_when_product_does_not_exist(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/orders', [
                'items' => [
                    [
                        'product_id' => 9999,
                        'quantity' => 1,
                    ],
                ],
            ]);

        $response
            ->assertNotFound()
            ->assertJson([
                'message' => 'Product 9999 not found.',
            ]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }
}
