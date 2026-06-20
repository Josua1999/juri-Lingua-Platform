<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceGeneratorService
{
    /**
     * Generate a Quotation (Surat Penawaran) PDF for an order.
     */
    public function generateQuotation(Order $order): Quotation
    {
        $quotationNumber = Quotation::generateQuotationNumber();

        $data = [
            'order' => $order->load('user', 'document'),
            'quotation_number' => $quotationNumber,
            'company' => config('jurilingua.company'),
            'valid_until' => now()->addDays(config('jurilingua.quotation.validity_days', 30)),
            'stamp_image' => config('jurilingua.quotation.stamp_image'),
        ];

        $pdf = Pdf::loadView('pdf.quotation', $data);
        $pdf->setPaper('a4');

        $filename = 'quotations/' . date('Y/m') . '/' . $quotationNumber . '.pdf';
        // Sanitize filename: replace / in quotation number
        $filename = str_replace(['/', '\\'], '-', $filename);
        $filename = 'quotations/' . date('Y/m') . '/' . str_replace('/', '-', $quotationNumber) . '.pdf';

        Storage::disk('local')->put($filename, $pdf->output());

        return Quotation::create([
            'order_id' => $order->id,
            'quotation_number' => $quotationNumber,
            'recipient_name' => $order->user->name,
            'recipient_university' => $order->user->university ?? '-',
            'recipient_faculty' => $order->user->faculty,
            'pdf_path' => $filename,
            'status' => 'issued',
            'valid_until' => $data['valid_until'],
        ]);
    }

    /**
     * Generate a Proforma Invoice PDF for an order.
     */
    public function generateProformaInvoice(Order $order): string
    {
        $data = [
            'order' => $order->load('user', 'document'),
            'company' => config('jurilingua.company'),
        ];

        $pdf = Pdf::loadView('pdf.proforma-invoice', $data);
        $pdf->setPaper('a4');

        $filename = 'invoices/' . date('Y/m') . '/INV-' . $order->order_number . '.pdf';
        Storage::disk('local')->put($filename, $pdf->output());

        return $filename;
    }

    /**
     * Get the PDF content for downloading.
     */
    public function getQuotationPdf(Quotation $quotation): ?string
    {
        if (Storage::disk('local')->exists($quotation->pdf_path)) {
            return Storage::disk('local')->get($quotation->pdf_path);
        }

        return null;
    }
}
