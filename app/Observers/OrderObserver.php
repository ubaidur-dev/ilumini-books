<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\UserActivity;

class OrderObserver
{
    public function created(Order $order): void
    {
        UserActivity::log(
            'checkout',
            "Order #{$order->order_number} placed (Total: {$order->total_amount})",
            $order
        );
    }

    public function updated(Order $order): void
    {
        UserActivity::log(
            'update',
            "Order #{$order->order_number} updated",
            $order,
            ['changes' => $order->getChanges()]
        );
    }

    public function deleted(Order $order): void
    {
        UserActivity::log(
            'delete',
            "Order #{$order->order_number} deleted",
            $order
        );
    }
}
