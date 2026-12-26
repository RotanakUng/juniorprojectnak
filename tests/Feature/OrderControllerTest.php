<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_view_orders(): void
    {
        $response = $this->get('/orders');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_orders(): void
    {
        $response = $this->actingAs($this->user)->get('/orders');
        $response->assertStatus(200);
        $response->assertViewIs('orders.index');
    }

    public function test_can_create_order_with_items(): void
    {
        $payload = [
            'customer_name' => 'John Doe',
            'phone' => '012345678',
            'address' => 'Phnom Penh, Cambodia',
            'payment_type' => 'Cash',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'Express',
            'items' => [
                [
                    'product_name' => 'Item A',
                    'quantity' => 2,
                    'unit_price' => 15.00,
                ],
                [
                    'product_name' => 'Item B',
                    'quantity' => 1,
                    'unit_price' => 20.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post('/orders', $payload);

        $response->assertRedirect(route('orders.index'));
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John Doe',
            'phone' => '012345678',
            'total_price' => 50.00,
            'status' => 'In Progress',
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Item A',
            'quantity' => 2,
            'unit_price' => 15.00,
            'total_price' => 30.00,
        ]);
    }

    public function test_can_update_order_status(): void
    {
        $order = Order::create([
            'order_number' => 'ord0001',
            'customer_name' => 'Jane',
            'phone' => '098765432',
            'address' => 'Siem Reap',
            'payment_type' => 'ABA',
            'payment_status' => 'Paid',
            'delivery_type' => 'Standard',
            'status' => 'In Progress',
            'total_price' => 25.00,
        ]);

        $response = $this->actingAs($this->user)
            ->patchJson("/orders/{$order->id}/status", [
                'status' => 'Completed',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'status' => 'Completed',
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'Completed',
        ]);
    }

    public function test_can_delete_order(): void
    {
        $order = Order::create([
            'order_number' => 'ord0002',
            'customer_name' => 'Bob',
            'phone' => '098765432',
            'address' => 'Kampot',
            'payment_type' => 'Cash',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'Standard',
            'status' => 'In Progress',
            'total_price' => 10.00,
        ]);

        $order->orderItems()->create([
            'product_name' => 'Sample Item',
            'quantity' => 1,
            'unit_price' => 10.00,
            'total_price' => 10.00,
        ]);

        $response = $this->actingAs($this->user)->delete("/orders/{$order->id}");

        $response->assertRedirect(route('orders.index'));
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertDatabaseMissing('order_items', ['product_name' => 'Sample Item']);
    }

    public function test_api_latest_orders(): void
    {
        $order = Order::create([
            'order_number' => 'ord0003',
            'customer_name' => 'Alice',
            'phone' => '098765432',
            'address' => 'Battambang',
            'payment_type' => 'Cash',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'Standard',
            'status' => 'In Progress',
            'total_price' => 10.00,
        ]);

        $response = $this->actingAs($this->user)->getJson('/api/orders/latest?since_id=0');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'count',
            'max_id',
            'orders',
            'updated_statuses',
            'active_ids',
            'server_time',
        ]);
    }

    protected function makeOrder(string $name, string $status, $createdAt = null): Order
    {
        return Order::forceCreate([
            'order_number' => uniqid('', true),
            'customer_name' => $name,
            'phone' => '098765432',
            'address' => 'Battambang',
            'payment_type' => 'CASH',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'VET',
            'status' => $status,
            'total_price' => 10.00,
            'created_at' => $createdAt ?? now(),
        ]);
    }

    public function test_api_latest_only_returns_orders_matching_the_filters(): void
    {
        $this->makeOrder('Alice', 'Completed');
        $this->makeOrder('Bob', 'In Progress');
        $this->makeOrder('Carol', 'Completed', now()->subDays(3));

        $names = fn (array $query) => collect(
            $this->actingAs($this->user)
                ->getJson('/api/orders/latest?' . http_build_query(['since_id' => 0] + $query))
                ->assertOk()
                ->json('orders')
        )->pluck('customer_name')->all();

        $this->assertSame(['Alice', 'Bob', 'Carol'], $names([]));
        $this->assertSame(['Alice', 'Bob', 'Carol'], $names(['status' => 'all']));
        $this->assertSame(['Alice', 'Carol'], $names(['status' => 'Completed']));
        $this->assertSame(['Bob'], $names(['search' => 'Bob']));
        $this->assertSame(['Alice', 'Bob'], $names(['date' => now()->toDateString()]));
    }

    public function test_live_sync_starts_from_newest_order_on_every_page(): void
    {
        for ($i = 1; $i <= 51; $i++) {
            $order = $this->makeOrder("Customer {$i}", 'Completed', now()->subMinutes(60 - $i));
        }

        foreach (['/orders', '/orders?page=2', '/orders?status=In+Progress'] as $url) {
            $this->actingAs($this->user)->get($url)
                ->assertOk()
                ->assertViewHas('latestOrderId', $order->id);
        }
    }

    public function test_empty_list_still_has_a_table_for_live_orders(): void
    {
        $this->actingAs($this->user)->get('/orders')
            ->assertOk()
            ->assertSee('No orders found.')
            ->assertSee('class="table orders-table"', false)
            ->assertDontSee('class="order-total-bar" style="margin-top: 18px;"', false);
    }

    public function test_search_finds_orders_by_phone_number(): void
    {
        foreach (['Plain' => '012345678', 'Spaced' => '012 345 678', 'Dashed' => '012-345-678', 'Country' => '+855 12 345 678', 'Other' => '098765432'] as $name => $phone) {
            $this->makeOrder($name, 'Completed')->forceFill(['phone' => $phone, 'order_number' => "ord-{$name}"])->save();
        }

        $names = fn (string $search) => $this->actingAs($this->user)
            ->get('/orders?' . http_build_query(['search' => $search]))
            ->assertOk()
            ->viewData('orders')->pluck('customer_name')->sort()->values()->all();

        $sameCustomer = ['Country', 'Dashed', 'Plain', 'Spaced'];
        foreach (['012345678', '012 345 678', '012-345-678', '+855 12 345 678', '+855 012 345 678', '85512345678', '12345678', '5678'] as $search) {
            $this->assertSame($sameCustomer, $names($search), "Searching for {$search}");
        }

        $this->assertSame(['Other'], $names('098 765 432'));
        $this->assertSame([], $names('011111111'));
        // Short numbers are order numbers, not phones
        $this->assertSame([], $names('345'));
        // Other searches still work
        $this->assertSame(['Plain'], $names('Plain'));
        $this->assertCount(5, $names('Completed'));
    }

    public function test_csv_export_respects_filters(): void
    {
        $this->makeOrder('Alice', 'Completed');
        $this->makeOrder('Bob', 'In Progress');

        $csv = $this->actingAs($this->user)->get('/orders/export/csv?status=Completed')->streamedContent();

        $this->assertStringContainsString('Alice', $csv);
        $this->assertStringNotContainsString('Bob', $csv);
    }
}
