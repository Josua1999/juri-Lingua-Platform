<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DocumentVaultService;
use App\Services\InvoiceGeneratorService;
use App\Services\OrderStateMachine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private InvoiceGeneratorService $invoiceGenerator,
    ) {}

    /**
     * Initiate direct payment via Midtrans.
     */
    public function payDirect(Request $request, Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        if ($order->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Order is not in draft status.'], 422);
        }

        // Transition to pending_payment
        $this->stateMachine->transition($order, 'pending_payment', $request->user(), 'Direct payment initiated.');

        // TODO(security): Integrate with Midtrans Snap API
        // For now, return mock payment data
        $paymentData = [
            'order_id' => $order->order_number,
            'gross_amount' => $order->total_price,
            'snap_token' => null, // Will be replaced with real Midtrans snap token
        ];

        return response()->json([
            'success' => true,
            'payment_data' => $paymentData,
            'message' => 'Silakan lanjutkan pembayaran.',
        ]);
    }

    /**
     * Request a formal quotation (Surat Penawaran) for university billing.
     */
    public function requestQuotation(Request $request, Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        if ($order->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Order is not in draft status.'], 422);
        }

        // Generate quotation PDF
        $quotation = $this->invoiceGenerator->generateQuotation($order);

        // Generate proforma invoice
        $invoicePath = $this->invoiceGenerator->generateProformaInvoice($order);

        // Transition to pending_payment
        $this->stateMachine->transition($order, 'pending_payment', $request->user(), 'Quotation requested for university billing.');

        return response()->json([
            'success' => true,
            'quotation_number' => $quotation->quotation_number,
            'message' => 'Surat Penawaran dan Faktur Proforma telah dikirim ke email Anda.',
        ]);
    }

    /**
     * Handle payment gateway callback/webhook.
     * This endpoint is NOT protected by CSRF because it receives
     * server-to-server callbacks from the payment gateway.
     */
    public function handleCallback(Request $request): JsonResponse
    {
        // TODO(security): Validate Midtrans signature key
        // $serverKey = config('jurilingua.payment.server_key');
        // Verify: hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey) === $signatureKey

        $orderNumber = $request->input('order_id');
        $transactionStatus = $request->input('transaction_status');

        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        if ($transactionStatus === 'settlement' || $transactionStatus === 'capture') {
            // Payment successful
            $order->payment()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $request->input('payment_type', 'unknown'),
                    'gateway_transaction_id' => $request->input('transaction_id'),
                    'amount' => $order->total_price,
                    'status' => 'success',
                    'gateway_response' => $request->all(),
                    'paid_at' => now(),
                ]
            );

            // Transition to finding_editor
            if ($order->status === 'pending_payment') {
                $this->stateMachine->transition($order, 'finding_editor', null, 'Payment confirmed via gateway.');
            }
        }

        return response()->json(['message' => 'Callback processed.']);
    }

    /**
     * Admin: manually verify a payment.
     */
    public function verifyPayment(Request $request, Order $order): JsonResponse
    {
        $this->authorize('updateStatus', $order);

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'manual_verification',
                'amount' => $order->total_price,
                'status' => 'success',
                'paid_at' => now(),
            ]
        );

        if ($order->status === 'pending_payment') {
            $this->stateMachine->transition($order, 'finding_editor', $request->user(), 'Payment verified manually by admin.');
        }

        return response()->json(['success' => true, 'message' => 'Pembayaran telah diverifikasi.']);
    }

    /**
     * Display the payment page for an order.
     */
    public function showPayment(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        if (!in_array($order->status, ['draft', 'pending_payment'])) {
            return redirect()->route('dashboard.order', $order);
        }

        $order->load(['document', 'payment', 'quotation']);

        return view('dashboard.payment', compact('order'));
    }

    /**
     * Upload payment proof receipt.
     */
    public function uploadProof(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        if (!in_array($order->status, ['draft', 'pending_payment'])) {
            return redirect()->route('dashboard.order', $order)
                ->with('error', 'Status pesanan tidak mendukung upload bukti pembayaran.');
        }

        $request->validate([
            'payment_proof' => [
                'required',
                'file',
                'mimes:jpeg,png,jpg,pdf',
                'max:10240', // 10MB
            ],
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'local');

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'bank_transfer',
                'amount' => $order->total_price,
                'status' => 'pending',
                'payment_proof_path' => $path,
            ]
        );

        if ($order->status === 'draft') {
            $this->stateMachine->transition($order, 'pending_payment', $request->user(), 'Bukti pembayaran diunggah. Menunggu verifikasi.');
        } else {
            \App\Models\OrderStatusLog::create([
                'order_id' => $order->id,
                'from_status' => $order->status,
                'to_status' => $order->status,
                'changed_by' => $request->user()->id,
                'note' => 'Bukti pembayaran diperbarui.',
            ]);
        }

        return redirect()->route('dashboard.order', $order)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan memverifikasi pembayaran Anda segera.');
    }
}
