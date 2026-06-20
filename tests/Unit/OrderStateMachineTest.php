<?php

use App\Models\Order;
use App\Models\User;
use App\Models\Document;
use App\Services\OrderStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->stateMachine = new OrderStateMachine();
    
    $this->user = User::factory()->create(['role' => 'client']);
    $this->document = Document::create([
        'user_id' => $this->user->id,
        'original_filename' => 'test.docx',
        'stored_path' => 'vault/test.docx',
        'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'file_size' => 1000,
        'word_count' => 1000,
        'encryption_key' => 'secret',
        'checksum_sha256' => 'checksum',
    ]);
    
    $this->order = Order::create([
        'order_number' => 'JL-TEST-001',
        'user_id' => $this->user->id,
        'document_id' => $this->document->id,
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'language_style' => 'american',
        'scope' => 'full',
        'word_count' => 1000,
        'price_per_word' => 200,
        'total_price' => 200000,
        'status' => 'draft',
        'deadline_at' => now()->addDays(14),
    ]);
});

test('it transitions order status correctly', function () {
    expect($this->order->status)->toBe('draft');

    $this->stateMachine->transition($this->order, 'pending_payment', $this->user, 'Initiated payment');
    
    expect($this->order->status)->toBe('pending_payment');
    $this->assertDatabaseHas('order_status_logs', [
        'order_id' => $this->order->id,
        'from_status' => 'draft',
        'to_status' => 'pending_payment',
        'changed_by' => $this->user->id,
        'note' => 'Initiated payment',
    ]);
});

test('it throws exception on invalid transition', function () {
    // Draft to editing directly is invalid
    expect(fn () => $this->stateMachine->transition($this->order, 'editing', $this->user))
        ->toThrow(\InvalidArgumentException::class);
});
