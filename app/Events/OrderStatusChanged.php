<?php

namespace App\Events;

use App\Models\Order;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ?string $baseUrl;

    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus,
        public ?User $actor = null,
    ) {
        $this->baseUrl = app()->runningInConsole() ? null : request()->getSchemeAndHttpHost();
    }
}
