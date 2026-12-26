<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LabelSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;
    protected User $admin;
    protected Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        $this->staff = User::factory()->create(['role' => 'worker']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->order = Order::create([
            'order_number' => 'ord0001',
            'customer_name' => 'Sokha',
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'payment_type' => 'COD',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'VET',
            'status' => 'Completed',
            'total_price' => 30,
        ]);
        $this->order->orderItems()->create(['product_name' => 'Dior', 'quantity' => 2, 'unit_price' => 15, 'total_price' => 30]);
    }

    /** Printed labels from the single and the bulk page, as staff see them. */
    protected function printedPages(): array
    {
        return [
            $this->actingAs($this->staff)->get("/orders/{$this->order->id}/print")->assertOk(),
            $this->actingAs($this->staff)->get("/orders/print-bulk?ids={$this->order->id}")->assertOk(),
        ];
    }

    public function test_only_admins_can_open_or_change_settings(): void
    {
        $this->actingAs($this->staff);
        $this->get('/admin/settings')->assertRedirect(route('orders.index'));
        $this->put('/admin/settings', ['design' => 'simple'])->assertRedirect(route('orders.index'));
        $this->assertDatabaseCount('settings', 0);

        $this->actingAs($this->admin)->get('/admin/settings')->assertOk()->assertSee('Big address');
    }

    public function test_classic_is_used_until_changed(): void
    {
        foreach ($this->printedPages() as $page) {
            $page->assertSee('<div class="receipt-panel">', false)
                ->assertSee('$15.00')
                ->assertSee('alt="Logo"', false)
                ->assertDontSee('<div class="label-sheet', false)
                ->assertDontSee('<div class="receipt-message">', false);
        }
    }

    public function test_saved_design_is_used_for_single_and_bulk_printing(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/settings', ['design' => 'simple', 'show_logo' => '1', 'show_prices' => '1', 'message' => 'Thank you <3'])
            ->assertRedirect(route('admin.settings'));

        foreach ($this->printedPages() as $page) {
            $page->assertSee('label-sheet label-design-simple', false)
                ->assertSee('Sokha')->assertSee('012345678')->assertSee('Phnom Penh')
                ->assertSee('COLLECT $30.00')
                ->assertSee('Thank you <3')
                ->assertDontSee('Dior');
        }
    }

    public function test_every_design_prints_the_delivery_details(): void
    {
        foreach (array_keys(Setting::LABEL_DESIGNS) as $design) {
            $this->actingAs($this->admin)
                ->put('/admin/settings', ['design' => $design, 'show_logo' => '1', 'show_prices' => '1'])
                ->assertSessionHasNoErrors();

            foreach ($this->printedPages() as $page) {
                $page->assertSee('Sokha')->assertSee('012345678')->assertSee('Phnom Penh')
                    ->assertSee('ord0001')->assertSee('$30.00')->assertSee('VET');
                $design === 'simple' ? $page->assertDontSee('Dior') : $page->assertSee('Dior');
            }
        }
    }

    public function test_options_can_be_turned_off(): void
    {
        foreach (array_diff(array_keys(Setting::LABEL_DESIGNS), ['simple']) as $design) {
            $this->actingAs($this->admin)->put('/admin/settings', ['design' => $design]);

            foreach ($this->printedPages() as $page) {
                $page->assertSee('Dior')->assertDontSee('$15.00')->assertDontSee('<img', false);
            }
        }
    }

    public function test_paid_orders_do_not_ask_to_collect_money(): void
    {
        $this->order->update(['payment_status' => 'Paid']);
        Setting::saveLabel(['design' => 'simple']);

        foreach ($this->printedPages() as $page) {
            $page->assertSee('PAID')->assertDontSee('COLLECT');
        }
    }

    public function test_invalid_settings_are_rejected(): void
    {
        $this->actingAs($this->admin);
        $this->put('/admin/settings', ['design' => 'other'])->assertSessionHasErrors('design');
        $this->put('/admin/settings', ['design' => 'simple', 'message' => str_repeat('a', 61)])->assertSessionHasErrors('message');
        $this->assertDatabaseCount('settings', 0);
    }

    public function test_preview_shows_a_design_without_saving_or_printing(): void
    {
        $this->actingAs($this->admin);
        $this->get('/admin/settings/label-preview?design=address')
            ->assertOk()->assertSee('label-sheet label-design-address', false)->assertSee('Sample Customer')->assertDontSee('window.print()', false);
        $this->get('/admin/settings/label-preview?design=address&print=1')
            ->assertOk()->assertSee('window.print()', false);
        $this->assertDatabaseCount('settings', 0);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_labels_still_print_if_settings_cannot_be_read(): void
    {
        Schema::drop('settings');

        foreach ($this->printedPages() as $page) {
            $page->assertSee('<div class="receipt-panel">', false);
        }
    }
}
