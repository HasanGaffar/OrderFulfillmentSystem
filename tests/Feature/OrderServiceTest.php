<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace Tests\Feature;

use Illuminate\Contracts\Container\BindingResolutionException;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Product;
use App\Services\OrderService;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Support\Facades\Event;
use App\Events\OrderPlaced;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // run migrations in memory
        $this->artisan('migrate', ['--database' => 'sqlite']);
    }

    /**
     * @throws BindingResolutionException
     * @throws \Throwable
     */
    public function test_create_order_success_and_fires_event(): void
    {
        Event::fake();

        $buyer = User::factory()->create(['role' => 'buyer']);
        $seller = User::factory()->create(['role' => 'seller']);

        $product = Product::create([
            'user_id' => $seller->id,
            'name' => 'Test Product',
            'price' => 100.00,
            'stock_quantity' => 10,
        ]);

        $orderService = $this->app->make(OrderService::class);

        $order = $orderService->createOrder([
            'buyer_id' => $buyer->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2]
            ]
        ]);

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'buyer_id' => $buyer->id]);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 8]);

        Event::assertDispatched(OrderPlaced::class, function ($e) use ($order) {
            return $e->order->id === $order->id;
        });
    }

    /**
     * @throws \Throwable
     * @throws BindingResolutionException
     */
    public function test_create_order_throws_when_insufficient_stock(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $seller = User::factory()->create(['role' => 'seller']);

        $product = Product::create([
            'user_id' => $seller->id,
            'name' => 'Low Stock',
            'price' => 50,
            'stock_quantity' => 1,
        ]);

        $this->expectException(\Exception::class);

        $orderService = $this->app->make(OrderService::class);
        $orderService->createOrder([
            'buyer_id' => $buyer->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2]
            ]
        ]);
    }
}
