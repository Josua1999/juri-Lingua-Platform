<?php

use App\Models\User;
use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'role' => 'client',
    ]);
});

test('guest can access checkout page', function () {
    $response = $this->get(route('checkout'));
    $response->assertStatus(200);
});

test('authenticated client can access checkout page', function () {
    $response = $this->actingAs($this->user)->get(route('checkout'));
    $response->assertStatus(200);
});

test('it calculates pricing via AJAX endpoint', function () {
    $response = $this->actingAs($this->user)->postJson(route('checkout.calculate'), [
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'word_count' => 1500,
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'price_per_word' => 200,
            'total_price' => 300000,
        ]);
});

test('it submits checkout order and creates draft record', function () {
    $document = Document::create([
        'user_id' => $this->user->id,
        'original_filename' => 'manuscript.docx',
        'stored_path' => 'vault/manuscript.docx',
        'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'file_size' => 5000,
        'word_count' => 2000,
        'encryption_key' => 'secret_key',
        'checksum_sha256' => 'checksum123',
    ]);

    $response = $this->actingAs($this->user)->postJson(route('checkout.submit'), [
        'document_id' => $document->id,
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'language_style' => 'american',
        'field_of_study' => 'Kedokteran',
        'scope' => 'full',
        'notes' => 'Please proofread carefully.',
        'start_now_choice' => 'immediate',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
        ]);

    $this->assertDatabaseHas('orders', [
        'user_id' => $this->user->id,
        'document_id' => $document->id,
        'status' => 'pending_payment',
        'word_count' => 2000,
        'total_price' => 400000,
    ]);
});

test('guest can submit checkout, register and create order', function () {
    Storage::fake('local');
    
    // Create temporary file simulation
    $tempFilename = 'manuscript_temp.docx';
    $tempPath = 'tmp_uploads/' . $tempFilename;
    Storage::disk('local')->put($tempPath, 'fake docx content');

    $response = $this->postJson(route('checkout.submit'), [
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'language_style' => 'american',
        'field_of_study' => 'Kedokteran',
        'scope' => 'full',
        'notes' => 'Guest order test',
        'additional_services' => ['plagiarism'],
        'coupon_code' => 'LEGACY24',
        'start_now_choice' => 'immediate',
        'temp_path' => $tempPath,
        'original_filename' => $tempFilename,
        'word_count' => 2000,
        
        // Registration
        'title' => 'Dr.',
        'first_name' => 'Sondakh',
        'last_name' => 'Kurnia',
        'email' => 'sondakh.kurnia@example.com',
        'password' => 'password123',
        'phone' => '81234567890',
        'referral' => 'Google Search',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
        ]);

    // Check user is registered
    $this->assertDatabaseHas('users', [
        'email' => 'sondakh.kurnia@example.com',
        'role' => 'client',
    ]);
    
    $user = User::where('email', 'sondakh.kurnia@example.com')->first();
    expect(auth()->user()->id)->toBe($user->id);

    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'service_type' => 'proofreading',
        'status' => 'pending_payment',
        'word_count' => 2000,
        'total_price' => 304000, // 200 * 2000 * 0.76 (plagiarism check is FREE)
    ]);
});

test('it automatically sends whatsapp notification with invoice and payment link on checkout submit', function () {
    \Illuminate\Support\Facades\Http::fake();

    // Set configuration for WhatsApp
    config(['jurilingua.whatsapp.enabled' => true]);
    config(['jurilingua.whatsapp.api_key' => 'real_key_simulated']);

    $document = Document::create([
        'user_id' => $this->user->id,
        'original_filename' => 'manuscript.docx',
        'stored_path' => 'vault/manuscript.docx',
        'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'file_size' => 5000,
        'word_count' => 2000,
        'encryption_key' => 'secret_key',
        'checksum_sha256' => 'checksum123',
    ]);

    $this->user->update(['phone' => '6281234567890']);

    $response = $this->actingAs($this->user)->postJson(route('checkout.submit'), [
        'document_id' => $document->id,
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'language_style' => 'american',
        'field_of_study' => 'Kedokteran',
        'scope' => 'full',
        'notes' => 'Please proofread carefully.',
        'start_now_choice' => 'immediate',
    ]);

    $response->assertStatus(200);

    $order = \App\Models\Order::latest()->first();

    \Illuminate\Support\Facades\Http::assertSent(function ($request) use ($order) {
        return $request->url() === 'https://api.fonnte.com/send' &&
            $request['target'] === '6281234567890' &&
            str_contains($request['message'], 'JURI LINGUA ACADEMICA') &&
            str_contains($request['message'], route('payment.show', $order)) &&
            str_contains($request['message'], route('order.invoice.public', $order->public_tracking_token));
    });
});

