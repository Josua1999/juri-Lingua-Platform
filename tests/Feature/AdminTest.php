<?php

use App\Models\User;
use App\Models\Order;
use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);
    
    $this->client = User::factory()->create([
        'role' => 'client',
    ]);
    
    $this->document = Document::create([
        'user_id' => $this->client->id,
        'original_filename' => 'manuscript.docx',
        'stored_path' => 'vault/2026/06/manuscript.enc',
        'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'file_size' => 5000,
        'word_count' => 2000,
        'encryption_key' => base64_encode('01234567890123456789012345678901'), // 32 bytes key
        'checksum_sha256' => hash('sha256', 'plain content'),
    ]);
    
    $this->order = Order::create([
        'order_number' => 'JL-20260620-1111',
        'user_id' => $this->client->id,
        'document_id' => $this->document->id,
        'status' => 'finding_editor',
        'service_type' => 'proofreading',
        'speed_tier' => 'standard',
        'word_count' => 2000,
        'price_per_word' => 200,
        'total_price' => 400000,
        'deadline_at' => now()->addDays(3),
    ]);

    Storage::fake('local');
    
    // Encrypt the mock content to save in storage
    $cipher = 'aes-256-cbc';
    $key = base64_decode($this->document->encryption_key);
    $iv = random_bytes(openssl_cipher_iv_length($cipher));
    $encrypted = openssl_encrypt('plain content', $cipher, $key, OPENSSL_RAW_DATA, $iv);
    
    Storage::disk('local')->put($this->document->stored_path, base64_encode($iv . $encrypted));
});

test('guest cannot download original document', function () {
    $response = $this->get(route('admin.download-original', $this->order));
    $response->assertRedirect(route('login'));
});

test('client cannot download document via admin route', function () {
    $response = $this->actingAs($this->client)->get(route('admin.download-original', $this->order));
    $response->assertStatus(403);
});

test('admin can download original document from vault', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.download-original', $this->order));
    
    $response->assertStatus(200);
    $response->assertHeader('Content-Disposition', 'attachment; filename=manuscript.docx');
    
    // Read streamed content
    ob_start();
    $response->sendContent();
    $content = ob_get_clean();
    
    expect($content)->toBe('plain content');
});

test('guest cannot view secure screenshot', function () {
    $filename = 'test-screenshot.pdf';
    $response = $this->get(route('screenshot.view', $filename));
    $response->assertRedirect(route('login'));
});

test('unauthorized client cannot view screenshot', function () {
    $filename = 'test-screenshot.pdf';
    Storage::disk('local')->put('screenshots/' . $filename, 'mock pdf content');
    
    $otherClient = User::factory()->create(['role' => 'client']);
    
    $response = $this->actingAs($otherClient)->get(route('screenshot.view', $filename));
    $response->assertStatus(403);
});

test('authorized client, assigned editor, and admin can view screenshot', function () {
    $filename = 'test-screenshot.pdf';
    Storage::disk('local')->put('screenshots/' . $filename, 'mock pdf content');
    
    $this->order->update(['client_ai_screenshot_path' => 'screenshots/' . $filename]);
    
    // 1. Client (owner)
    $response = $this->actingAs($this->client)->get(route('screenshot.view', $filename));
    $response->assertStatus(200);
    expect($response->getContent())->toBe('mock pdf content');
    
    // 2. Admin
    $response = $this->actingAs($this->admin)->get(route('screenshot.view', $filename));
    $response->assertStatus(200);
    expect($response->getContent())->toBe('mock pdf content');
    
    // 3. Assigned Editor
    $editorUser = User::factory()->create(['role' => 'editor']);
    $editor = \App\Models\Editor::create([
        'user_id' => $editorUser->id,
        'specializations' => ['proofreading'],
        'fields_of_study' => ['Kedokteran'],
        'is_available' => true,
        'max_concurrent_orders' => 3,
        'current_order_count' => 0,
    ]);
    
    $this->order->update(['editor_id' => $editor->id]);
    
    $response = $this->actingAs($editorUser)->get(route('screenshot.view', $filename));
    $response->assertStatus(200);
    expect($response->getContent())->toBe('mock pdf content');
});
