<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Services\CertificateService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class TriggerCertificateGeneration implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        protected CertificateService $certificateService
    ) {}

    public function handle(OrderStatusChanged $event): void
    {
        if ($event->newStatus === 'completed') {
            try {
                $this->certificateService->generate($event->order);
                Log::info("Certificate generated successfully for completed order: {$event->order->order_number}");
            } catch (\Exception $e) {
                Log::error("Failed to generate certificate for order {$event->order->order_number}: " . $e->getMessage());
            }
        }
    }
}
