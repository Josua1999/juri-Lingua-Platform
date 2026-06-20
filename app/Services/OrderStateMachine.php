<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\User;
use App\Events\OrderStatusChanged;
use Illuminate\Support\Facades\DB;

class OrderStateMachine
{
    /**
     * Transition an order to a new status.
     *
     * @throws \InvalidArgumentException if the transition is not allowed
     */
    public function transition(Order $order, string $newStatus, ?User $actor = null, ?string $note = null): Order
    {
        if (!$order->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition order [{$order->order_number}] from [{$order->status}] to [{$newStatus}]."
            );
        }

        $oldStatus = $order->status;

        DB::transaction(function () use ($order, $newStatus, $oldStatus, $actor, $note) {
            // Update order status
            $order->update(['status' => $newStatus]);

            // Create audit log entry
            OrderStatusLog::create([
                'order_id' => $order->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'changed_by' => $actor?->id,
                'note' => $note,
            ]);
        });

        // Refresh the model
        $order->refresh();

        // Dispatch event for listeners (notifications, certificate generation, etc.)
        event(new OrderStatusChanged($order, $oldStatus, $newStatus, $actor));

        return $order;
    }

    /**
     * Get all valid next statuses for an order.
     *
     * @return string[]
     */
    public function getAvailableTransitions(Order $order): array
    {
        return Order::STATUS_TRANSITIONS[$order->status] ?? [];
    }
}
