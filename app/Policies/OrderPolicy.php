<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Client can view their own orders. Editor can view assigned orders. Admin can view all.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->id === $order->user_id) {
            return true;
        }

        if ($user->isEditor() && $order->editor && $order->editor->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Only the client who owns the order can download the completed document.
     */
    public function download(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Client can only download completed orders
        if ($user->id === $order->user_id && $order->status === 'completed') {
            return true;
        }

        // Assigned editor can download during editing
        if ($user->isEditor() && $order->editor && $order->editor->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Editor or admin can update order status.
     */
    public function updateStatus(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEditor() && $order->editor && $order->editor->user_id === $user->id) {
            return true;
        }

        return false;
    }
}
