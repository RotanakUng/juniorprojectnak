<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderActivityTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->staff = User::factory()->create(['name' => 'Dara', 'role' => 'worker']);
        $this->admin = User::factory()->create(['name' => 'Boss', 'role' => 'admin']);
    }

    protected function payload(array $changes = []): array
    {
        return $changes + [
            'customer_name' => 'Sokha',
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'payment_type' => 'ABA',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'VET',
            'items' => [['product_name' => 'Dior', 'quantity' => 2, 'unit_price' => 15]],
        ];
    }

    protected function createOrder(): Order
    {
        $this->actingAs($this->staff)->post('/orders', $this->payload())->assertRedirect();

        return Order::latest('id')->first();
    }

    protected function lastChanges(): array
    {
        return collect(OrderActivity::latest('id')->first()->changes)
            ->mapWithKeys(fn ($c) => [$c['label'] => [$c['from'], $c['to']]])->all();
    }

    public function test_creating_an_order_records_who_and_what(): void
    {
        $order = $this->createOrder();

        $this->assertDatabaseCount('order_activities', 1);
        $this->assertDatabaseHas('order_activities', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'user_id' => $this->staff->id,
            'user_name' => 'Dara',
            'action' => 'created',
        ]);
        $this->assertSame([null, '2 x Dior ($15.00)'], $this->lastChanges()['Items']);
        $this->assertSame([null, '$30.00'], $this->lastChanges()['Total']);
    }

    public function test_editing_records_only_what_changed(): void
    {
        $order = $this->createOrder();

        $this->actingAs($this->admin)->put("/orders/{$order->id}", $this->payload([
            'phone' => '099999999',
            'items' => [['product_name' => 'Dior', 'quantity' => 3, 'unit_price' => 15]],
        ]));

        $this->assertDatabaseHas('order_activities', ['action' => 'updated', 'user_name' => 'Boss']);
        $this->assertSame([
            'Phone' => ['012345678', '099999999'],
            'Items' => ['2 x Dior ($15.00)', '3 x Dior ($15.00)'],
            'Total' => ['$30.00', '$45.00'],
        ], $this->lastChanges());
    }

    public function test_saving_without_changes_records_nothing(): void
    {
        $order = $this->createOrder();

        $this->put("/orders/{$order->id}", $this->payload());
        $this->patchJson("/orders/{$order->id}/status", ['status' => 'In Progress'])->assertOk();

        $this->assertDatabaseCount('order_activities', 1);
    }

    public function test_status_change_and_printing_are_recorded(): void
    {
        $order = $this->createOrder();

        $this->patchJson("/orders/{$order->id}/status", ['status' => 'Completed'])->assertOk();
        $this->assertDatabaseHas('order_activities', ['action' => 'status']);
        $this->assertSame(['Status' => ['In Progress', 'Completed']], $this->lastChanges());

        $this->patchJson("/orders/{$order->id}/status", ['status' => 'In Progress']);
        $this->get("/orders/{$order->id}/print")->assertOk();
        $this->get("/orders/{$order->id}/print")->assertOk();
        $this->assertSame(1, OrderActivity::where('action', 'printed')->count());

        $this->patchJson("/orders/{$order->id}/status", ['status' => 'In Progress']);
        $this->get("/orders/print-bulk?ids={$order->id}")->assertOk();
        $this->assertSame(2, OrderActivity::where('action', 'printed')->count());
    }

    public function test_deleted_order_and_deleted_user_stay_in_the_log(): void
    {
        $order = $this->createOrder();
        $this->delete("/orders/{$order->id}")->assertRedirect();
        $this->staff->delete();

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertSame(['Sokha', null], $this->lastChanges()['Customer']);
        $this->actingAs($this->admin)->get('/admin/activity?action=deleted')
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Dara')
            ->assertSee('2 x Dior ($15.00)');
    }

    public function test_only_admins_can_see_the_log(): void
    {
        $this->get('/admin/activity')->assertRedirect('/login');
        $this->actingAs($this->staff)->get('/admin/activity')->assertRedirect(route('orders.index'));
        $this->actingAs($this->staff)->get('/orders')->assertDontSee('Activity Log');
        $this->actingAs($this->admin)->get('/orders')->assertSee('Activity Log');
    }

    public function test_log_filters(): void
    {
        $order = $this->createOrder();
        $total = fn (string $query) => $this->actingAs($this->admin)
            ->get("/admin/activity?{$query}")->assertOk()->viewData('activities')->total();

        $this->assertSame(1, $total(''));
        $this->assertSame(1, $total('search=' . $order->order_number));
        $this->assertSame(1, $total('search=Dara'));
        $this->assertSame(0, $total('search=nobody'));
        $this->assertSame(0, $total('action=deleted'));
        $this->assertSame(1, $total('date=' . now()->toDateString()));
        $this->assertSame(0, $total('date=2020-01-01'));
    }

    public function test_orders_still_save_if_logging_fails(): void
    {
        Schema::drop('order_activities');

        $this->createOrder();

        $this->assertDatabaseHas('orders', ['customer_name' => 'Sokha', 'total_price' => 30]);
        $this->assertDatabaseHas('order_items', ['product_name' => 'Dior']);
    }
}
