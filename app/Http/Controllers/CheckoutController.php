<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Order;
use App\Models\User;
use App\Services\DocumentVaultService;
use App\Services\PricingEngine;
use App\Services\WordCounterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(
        private WordCounterService $wordCounter,
        private PricingEngine $pricingEngine,
        private DocumentVaultService $vault,
    ) {}

    /**
     * Show the single-page checkout form.
     */
    public function show()
    {
        if (auth()->check() && !auth()->user()->isClient()) {
            abort(403, 'Hanya klien yang dapat melakukan pemesanan.');
        }

        $matrix = $this->pricingEngine->getServiceMatrix();

        return view('checkout.index', [
            'matrix' => $matrix,
        ]);
    }

    /**
     * Upload a .docx file and count words (AJAX).
     */
    public function uploadDocument(Request $request): JsonResponse
    {
        $request->validate([
            'document' => [
                'required',
                'file',
                'mimes:docx',
                'max:20480', // 20 MB
            ],
            'exclude_references' => 'boolean',
        ]);

        $file = $request->file('document');
        $excludeReferences = $request->boolean('exclude_references', false);

        // Count words
        $result = $this->wordCounter->count($file, $excludeReferences);

        // If guest, save file to a temporary location and return temp details
        if (!auth()->check()) {
            $path = $file->store('tmp_uploads', 'local');
            return response()->json([
                'success' => true,
                'temp_path' => $path,
                'word_count' => $result['word_count'],
                'has_references' => $result['has_references'],
                'original_filename' => $file->getClientOriginalName(),
            ]);
        }

        // Store document securely in vault
        $document = $this->vault->store($file, $request->user());

        // Update word count on document record
        $document->update(['word_count' => $result['word_count']]);

        return response()->json([
            'success' => true,
            'document_id' => $document->id,
            'word_count' => $result['word_count'],
            'has_references' => $result['has_references'],
            'original_filename' => $document->original_filename,
        ]);
    }

    /**
     * Calculate price for selected service and speed tier (AJAX).
     */
    public function calculatePrice(Request $request): JsonResponse
    {
        $request->validate([
            'service_type' => 'required|in:proofreading,english_editing,humbot,plagiarism,publication_assistance',
            'speed_tier' => 'required|in:standard,fast,super_fast',
            'word_count' => 'required|integer|min:1',
            'additional_services' => 'nullable|array',
            'additional_services.*' => 'in:proofreading,english_editing,humbot,plagiarism,publication_assistance,re_editing,graphical_abstract,editage_plus',
            'coupon_code' => 'nullable|string',
        ]);

        try {
            $pricing = $this->pricingEngine->calculate(
                $request->input('service_type'),
                $request->input('speed_tier'),
                (int) $request->input('word_count'),
                $request->input('additional_services', [])
            );

            $totalPrice = $pricing['total_price'];
            $discountAmount = 0;

            if ($request->input('coupon_code') === 'LEGACY24') {
                $discountAmount = (int) round($totalPrice * 0.24);
                $totalPrice -= $discountAmount;
            }

            return response()->json([
                'success' => true,
                'price_per_word' => $pricing['price_per_word'],
                'total_price' => $totalPrice,
                'total_price_formatted' => 'Rp ' . number_format($totalPrice, 0, ',', '.'),
                'discount_amount' => $discountAmount,
                'discount_amount_formatted' => '-Rp ' . number_format($discountAmount, 0, ',', '.'),
                'deadline' => $pricing['deadline']->toDateTimeString(),
                'deadline_formatted' => $pricing['deadline_formatted'],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Submit the checkout form and create an order.
     */
    public function submitOrder(Request $request): JsonResponse
    {
        $rules = [
            'service_type' => 'required|in:proofreading,english_editing,humbot,plagiarism,publication_assistance',
            'speed_tier' => 'required|in:standard,fast,super_fast',
            'language_style' => 'required|in:american,british',
            'field_of_study' => 'required|in:Kedokteran,Humaniora,Teknik,Sains,Sosial,Hukum,Ekonomi',
            'subject_field_name' => 'nullable|string|max:100',
            'need_journal_formatting' => 'nullable|in:ya,tidak',
            'journal_title' => 'required_if:need_journal_formatting,ya|nullable|string|max:255',
            'journal_url' => 'nullable|string|max:255',
            'scope' => 'required|in:full,exclude_references,partial',
            'notes' => 'nullable|string|max:1000',
            'initial_similarity_score' => 'nullable|integer|min:0|max:100',
            'client_ai_screenshot_path' => 'nullable|string|max:255',
            'additional_services' => 'nullable|array',
            'additional_services.*' => 'in:proofreading,english_editing,humbot,plagiarism,publication_assistance,re_editing,graphical_abstract,editage_plus',
            'coupon_code' => 'nullable|string',
            'start_now_choice' => 'required|in:immediate,quote',
        ];

        if (auth()->check()) {
            $rules['document_id'] = 'required_without:temp_path|exists:documents,id';
            $rules['temp_path'] = 'nullable|string';
            $rules['original_filename'] = 'required_with:temp_path|string';
            $rules['word_count'] = 'required_with:temp_path|integer|min:1';
        } else {
            $rules['temp_path'] = 'required|string';
            $rules['original_filename'] = 'required|string';
            $rules['word_count'] = 'required|integer|min:1';

            // Registration fields
            $rules['title'] = 'nullable|string|max:20';
            $rules['first_name'] = 'required|string|max:100';
            $rules['last_name'] = 'required|string|max:100';
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|string|min:8';
            $rules['phone'] = 'required|string|max:20';
            $rules['referral'] = 'required|string|max:100';
        }

        $validated = $request->validate($rules);
        $user = auth()->user();

        try {
            $order = DB::transaction(function () use ($validated, &$user) {
                if (!$user) {
                    // Register new client user
                    $fullName = trim(($validated['title'] ? $validated['title'] . ' ' : '') . $validated['first_name'] . ' ' . $validated['last_name']);
                    $user = User::create([
                        'name' => $fullName,
                        'email' => $validated['email'],
                        'password' => bcrypt($validated['password']),
                        'phone' => $validated['phone'],
                        'role' => 'client',
                    ]);
                    auth()->login($user);
                }

                // Get or create document
                if (isset($validated['temp_path'])) {
                    $tempPath = $validated['temp_path'];
                    $fullPath = \Illuminate\Support\Facades\Storage::disk('local')->path($tempPath);

                    if (!file_exists($fullPath)) {
                        throw new \InvalidArgumentException('Berkas unggahan sementara tidak ditemukan.');
                    }

                    $uploadedFile = new UploadedFile(
                        $fullPath,
                        $validated['original_filename'],
                        is_file($fullPath) ? @mime_content_type($fullPath) : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        null,
                        true
                    );

                    $document = $this->vault->store($uploadedFile, $user);
                    $document->update(['word_count' => (int) $validated['word_count']]);
                    @unlink($fullPath);
                    $documentId = $document->id;
                } else {
                    $documentId = $validated['document_id'];
                    $document = Document::where('id', $documentId)
                        ->where('user_id', $user->id)
                        ->firstOrFail();
                }

                // Calculate pricing
                $pricing = $this->pricingEngine->calculate(
                    $validated['service_type'],
                    $validated['speed_tier'],
                    $document->word_count,
                    $validated['additional_services'] ?? []
                );

                $totalPrice = $pricing['total_price'];
                if (($validated['coupon_code'] ?? '') === 'LEGACY24') {
                    $totalPrice -= (int) round($totalPrice * 0.24);
                }

                // Prepend journal details & subject field to notes
                $finalNotes = $validated['notes'] ?? '';
                if (!empty($validated['subject_field_name'])) {
                    $finalNotes = "Subject Field: " . $validated['subject_field_name'] . "\n" . $finalNotes;
                }
                if (($validated['need_journal_formatting'] ?? '') === 'ya') {
                    $finalNotes = "Format Jurnal: Ya\nNama Jurnal: " . ($validated['journal_title'] ?? '-') . "\nURL Jurnal: " . ($validated['journal_url'] ?? '-') . "\n" . $finalNotes;
                }

                // Create order record
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'document_id' => $documentId,
                    'service_type' => $validated['service_type'],
                    'speed_tier' => $validated['speed_tier'],
                    'language_style' => $validated['language_style'],
                    'field_of_study' => $validated['field_of_study'],
                    'scope' => $validated['scope'],
                    'word_count' => $document->word_count,
                    'price_per_word' => $pricing['price_per_word'],
                    'total_price' => $totalPrice,
                    'status' => 'draft',
                    'deadline_at' => $pricing['deadline'],
                    'notes' => !empty(trim($finalNotes)) ? trim($finalNotes) : null,
                    'initial_similarity_score' => $validated['initial_similarity_score'] ?? null,
                    'client_ai_screenshot_path' => $validated['client_ai_screenshot_path'] ?? null,
                    'additional_services' => $validated['additional_services'] ?? [],
                ]);

                // Generate proforma invoice for all orders
                $invoiceGenerator = app(\App\Services\InvoiceGeneratorService::class);
                $invoiceGenerator->generateProformaInvoice($order);

                $stateMachine = app(\App\Services\OrderStateMachine::class);

                // Handle start work choice (Quotation requested)
                if ($validated['start_now_choice'] === 'quote') {
                    $invoiceGenerator->generateQuotation($order);
                    $stateMachine->transition($order, 'pending_payment', $user, 'Quotation requested for university billing.');
                } else {
                    $stateMachine->transition($order, 'pending_payment', $user, 'Order created, awaiting payment.');
                }

                return $order;
            });

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_price_formatted' => $order->formatted_price,
                'deadline_formatted' => $order->deadline_formatted,
                'redirect_url' => route('payment.show', $order),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Upload client AI screenshot for Humbot service.
     */
    public function uploadScreenshot(Request $request): JsonResponse
    {
        $request->validate([
            'screenshot' => 'required|file|mimes:jpeg,png,pdf|max:10240', // 10 MB
        ]);

        $path = $request->file('screenshot')->store('screenshots', 'local');

        return response()->json([
            'success' => true,
            'path' => $path,
        ]);
    }
}

