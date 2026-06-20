<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\InvoiceGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicOrderController extends Controller
{
    public function __construct(
        private InvoiceGeneratorService $invoiceGenerator
    ) {}

    /**
     * Public order tracking page — accessible without authentication.
     * Uses a unique, unpredictable token (40 chars) for security.
     */
    public function track(string $token)
    {
        // Validate token format before querying
        if (strlen($token) !== 40 || !ctype_alnum($token)) {
            return view('track', [
                'found' => false,
                'order' => null,
            ]);
        }

        $order = Order::where('public_tracking_token', $token)
            ->with(['user', 'document', 'editor.user', 'payment'])
            ->first();

        if (!$order) {
            return view('track', [
                'found' => false,
                'order' => null,
            ]);
        }

        // Compute progress step for the visual tracker
        $progressStep = match ($order->status) {
            'draft' => 1,
            'pending_payment' => 2,
            'finding_editor' => 3,
            'editing' => 4,
            'quality_review' => 4,
            'completed' => 5,
            'cancelled' => 0,
            default => 1,
        };

        return view('track', [
            'found' => true,
            'order' => $order,
            'progressStep' => $progressStep,
        ]);
    }

    /**
     * Public download of Proforma Invoice / Kwitansi PDF using tracking token.
     */
    public function downloadInvoicePublic(string $token)
    {
        if (strlen($token) !== 40 || !ctype_alnum($token)) {
            abort(404);
        }

        $order = Order::where('public_tracking_token', $token)->first();

        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $filename = 'invoices/' . $order->created_at->format('Y/m') . '/INV-' . $order->order_number . '.pdf';

        if (!Storage::disk('local')->exists($filename)) {
            $filename = $this->invoiceGenerator->generateProformaInvoice($order);
        }

        $content = Storage::disk('local')->get($filename);

        if (!$content) {
            abort(404, 'File invoice tidak ditemukan.');
        }

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, 'Invoice-' . $order->order_number . '.pdf', [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Public download of Quotation PDF using tracking token.
     */
    public function downloadQuotationPublic(string $token)
    {
        if (strlen($token) !== 40 || !ctype_alnum($token)) {
            abort(404);
        }

        $order = Order::where('public_tracking_token', $token)->with('quotation')->first();

        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $quotation = $order->quotation;

        if (!$quotation) {
            abort(404, 'Quotation belum diterbitkan.');
        }

        $content = Storage::disk('local')->get($quotation->pdf_path);

        if (!$content) {
            abort(404, 'File quotation tidak ditemukan.');
        }

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, 'Quotation-' . str_replace('/', '-', $quotation->quotation_number) . '.pdf', [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
