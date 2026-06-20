<?php

namespace App\Services;

use Carbon\Carbon;

class PricingEngine
{
    /**
     * Calculate the price for an order.
     *
     * @return array{price_per_word: int, total_price: int, deadline: Carbon, deadline_formatted: string}
     */
    public function calculate(string $serviceType, string $speedTier, int $wordCount, array $additionalServices = []): array
    {
        $serviceConfig = config("pricing.services.{$serviceType}");
        $isPrimaryFlat = isset($serviceConfig['is_flat']) && $serviceConfig['is_flat'];

        if ($isPrimaryFlat) {
            $pricePerWord = 0;
            $totalRate = 0;
            $flatFees = $this->getPricePerWord($serviceType, $speedTier);
        } else {
            $pricePerWord = $this->getPricePerWord($serviceType, $speedTier);
            $totalRate = $pricePerWord;
            $flatFees = 0;
        }

        foreach ($additionalServices as $addon) {
            if ($addon === 'plagiarism') {
                // Plagiarism is FREE when selected as an additional service
                continue;
            }

            $addonConfig = config("pricing.services.{$addon}");
            if (isset($addonConfig['is_flat']) && $addonConfig['is_flat']) {
                $flatFees += $this->getPricePerWord($addon, $speedTier);
            } elseif (isset($addonConfig['flat_price'])) {
                $flatFees += (int) $addonConfig['flat_price'];
            } else {
                $totalRate += $this->getPricePerWord($addon, $speedTier);
            }
        }

        $totalPrice = ($totalRate * $wordCount) + $flatFees;

        // Enforce minimum price
        $minPrice = config('pricing.minimum_price', 100000);
        if ($totalPrice < $minPrice) {
            $totalPrice = $minPrice;
        }

        $deadline = $this->calculateDeadline($speedTier);

        return [
            'price_per_word' => $pricePerWord,
            'total_price' => $totalPrice,
            'deadline' => $deadline,
            'deadline_formatted' => $deadline
                ->timezone(config('jurilingua.timezone', 'Asia/Makassar'))
                ->translatedFormat('l, d F Y, \\P\\u\\k\\u\\l H:i \\W\\I\\T\\A'),
        ];
    }

    /**
     * Get the price per word for a service type and speed tier.
     */
    public function getPricePerWord(string $serviceType, string $speedTier): int
    {
        $price = config("pricing.services.{$serviceType}.{$speedTier}");

        if ($price === null) {
            throw new \InvalidArgumentException(
                "Invalid service type [{$serviceType}] or speed tier [{$speedTier}]."
            );
        }

        return (int) $price;
    }

    /**
     * Calculate the deadline based on speed tier.
     * Deadline is set to 23:59 WITA on the last day of the tier range.
     */
    public function calculateDeadline(string $speedTier): Carbon
    {
        $maxDays = config("pricing.speed_tiers.{$speedTier}.max_days");

        if ($maxDays === null) {
            throw new \InvalidArgumentException("Invalid speed tier [{$speedTier}].");
        }

        return Carbon::now(config('jurilingua.timezone', 'Asia/Makassar'))
            ->addDays((int) $maxDays)
            ->setTime(23, 59, 0);
    }

    /**
     * Get the full service matrix for the checkout UI.
     *
     * @return array{services: array, speed_tiers: array, matrix: array}
     */
    public function getServiceMatrix(): array
    {
        $services = config('pricing.services');
        $speedTiers = config('pricing.speed_tiers');

        $matrix = [];
        foreach ($services as $serviceKey => $service) {
            foreach ($speedTiers as $tierKey => $tier) {
                $deadline = $this->calculateDeadline($tierKey);
                $matrix[$serviceKey][$tierKey] = [
                    'price_per_word' => $service[$tierKey],
                    'price_formatted' => 'Rp ' . number_format($service[$tierKey], 0, ',', '.'),
                    'deadline' => $deadline->toDateTimeString(),
                    'deadline_formatted' => $deadline
                        ->timezone(config('jurilingua.timezone', 'Asia/Makassar'))
                        ->translatedFormat('l, d F Y, \\P\\u\\k\\u\\l H:i \\W\\I\\T\\A'),
                ];
            }
        }

        return [
            'services' => $services,
            'speed_tiers' => $speedTiers,
            'matrix' => $matrix,
        ];
    }
}
