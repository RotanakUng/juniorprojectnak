<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function makeOrder(string $createdAt, float $total): void
    {
        Order::forceCreate([
            'order_number' => uniqid('', true),
            'customer_name' => 'Sokha',
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'payment_type' => 'ABA',
            'payment_status' => 'Paid',
            'delivery_type' => 'VET',
            'status' => 'Completed',
            'total_price' => $total,
            'created_at' => $createdAt,
        ]);
    }

    protected function dashboard(string $query = '')
    {
        $admin = User::factory()->create(['role' => 'admin']);

        return $this->actingAs($admin)->get('/admin/dashboard' . $query)->assertOk();
    }

    public static function dates(): array
    {
        return [
            'middle of month' => ['2026-12-15', ['Jul 2026', 'Aug 2026', 'Sep 2026', 'Oct 2026', 'Nov 2026', 'Dec 2026']],
            'the 31st' => ['2026-12-31', ['Jul 2026', 'Aug 2026', 'Sep 2026', 'Oct 2026', 'Nov 2026', 'Dec 2026']],
            'end of March, after February' => ['2027-03-31', ['Oct 2026', 'Nov 2026', 'Dec 2026', 'Jan 2027', 'Feb 2027', 'Mar 2027']],
        ];
    }

    #[DataProvider('dates')]
    public function test_monthly_sales_shows_the_last_six_months(string $today, array $expected): void
    {
        $this->travelTo("{$today} 10:00:00");

        $months = $this->dashboard()->viewData('monthlyData');

        $this->assertSame($expected, array_column($months, 'label'));
    }

    public function test_monthly_sales_and_growth_are_correct_on_the_31st(): void
    {
        $this->travelTo('2026-12-31 10:00:00');
        $this->makeOrder('2026-11-10 09:00:00', 100);
        $this->makeOrder('2026-12-10 09:00:00', 150);

        $response = $this->dashboard('?date_range=this_month');

        $revenue = array_column($response->viewData('monthlyData'), 'revenue', 'label');
        $this->assertEquals(100, $revenue['Nov 2026']);
        $this->assertEquals(150, $revenue['Dec 2026']);
        $this->assertEquals(50, $response->viewData('growthRevenue'));
    }
}
