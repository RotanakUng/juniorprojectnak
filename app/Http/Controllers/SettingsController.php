<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['label' => Setting::label()]);
    }

    public function update(Request $request)
    {
        Setting::saveLabel($this->labelOptions($request));

        return redirect()->route('admin.settings')->with('success', 'Settings saved.');
    }

    /**
     * A sample label using the options in the request, without saving them.
     * With print=1 it opens the print dialog, to test a design on real paper.
     */
    public function labelPreview(Request $request)
    {
        $testPrint = $request->boolean('print');

        $html = view('orders.print', [
            'order' => $this->sampleOrder(),
            'label' => $this->labelOptions($request),
            'autoPrint' => $testPrint,
        ])->render();

        // On screen, apply the print styles so the preview looks like the printed label
        return $testPrint ? $html : str_replace('@media print', '@media all', $html);
    }

    protected function labelOptions(Request $request): array
    {
        $validated = $request->validate([
            'design' => ['required', Rule::in(array_keys(Setting::LABEL_DESIGNS))],
            'message' => ['nullable', 'string', 'max:60'],
        ]);

        return [
            'design' => $validated['design'],
            'show_logo' => $request->boolean('show_logo'),
            'show_prices' => $request->boolean('show_prices'),
            'message' => $validated['message'] ?? null,
        ];
    }

    protected function sampleOrder(): Order
    {
        $order = new Order([
            'order_number' => 'ord0000',
            'customer_name' => 'Sample Customer',
            'phone' => '012 345 678',
            'address' => 'House 12, Street 271, Boeung Keng Kang, Phnom Penh',
            'payment_type' => 'COD',
            'payment_status' => 'Unpaid',
            'delivery_type' => 'VET',
            'status' => 'Completed',
            'total_price' => 50,
        ]);
        $order->created_at = now();
        $order->setRelation('orderItems', collect([
            new OrderItem(['product_name' => 'Sample Perfume 100ml', 'quantity' => 2, 'unit_price' => 15, 'total_price' => 30]),
            new OrderItem(['product_name' => 'Sample Perfume 50ml', 'quantity' => 1, 'unit_price' => 20, 'total_price' => 20]),
        ]));

        return $order;
    }
}
