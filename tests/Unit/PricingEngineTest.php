<?php

use App\Services\PricingEngine;

uses(Tests\TestCase::class);

beforeEach(function () {
    $this->pricingEngine = new PricingEngine();
});

test('it calculates pricing correctly for standard proofreading', function () {
    $result = $this->pricingEngine->calculate('proofreading', 'standard', 1000);

    expect($result['price_per_word'])->toBe(200);
    expect($result['total_price'])->toBe(200000);
    expect($result['deadline'])->not->toBeNull();
    expect($result['deadline_formatted'])->toContain('WITA');
});

test('it enforces minimum pricing', function () {
    // 100 words * Rp 200 = Rp 20.000, which is below Rp 100.000 minimum
    $result = $this->pricingEngine->calculate('proofreading', 'standard', 100);

    expect($result['price_per_word'])->toBe(200);
    expect($result['total_price'])->toBe(100000); // Enforced minimum
});

test('it throws exception for invalid service types or speed tiers', function () {
    expect(fn () => $this->pricingEngine->calculate('invalid_service', 'standard', 1000))
        ->toThrow(\InvalidArgumentException::class);

    expect(fn () => $this->pricingEngine->calculate('proofreading', 'invalid_tier', 1000))
        ->toThrow(\InvalidArgumentException::class);
});
