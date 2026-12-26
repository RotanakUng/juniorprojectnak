<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderActivity extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = [
        'created' => 'Created',
        'updated' => 'Edited',
        'status' => 'Status changed',
        'printed' => 'Completed by printing',
        'deleted' => 'Deleted',
    ];

    protected $fillable = [
        'order_id',
        'order_number',
        'user_id',
        'user_name',
        'action',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    /**
     * Log what the signed-in user did to an order. $before and $after map a
     * label to its value; only the labels that differ are stored.
     */
    public static function record(Order $order, string $action, array $before, array $after): void
    {
        $changes = [];
        foreach (array_keys($before + $after) as $label) {
            $from = $before[$label] ?? null;
            $to = $after[$label] ?? null;
            if ($from !== $to) {
                $changes[] = ['label' => $label, 'from' => $from, 'to' => $to];
            }
        }

        if ($changes === []) {
            return;
        }

        // A logging problem is reported, but must never stop staff from saving an order.
        rescue(fn () => static::create([
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'user_id' => auth()->id(),
            'user_name' => auth()->user()?->name ?? 'System',
            'action' => $action,
            'changes' => $changes,
        ]));
    }
}
