<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateService
{
    /**
     * Generate a Certificate of Editing with QR code.
     */
    public function generate(Order $order): Certificate
    {
        $certNumber = Certificate::generateCertificateNumber();
        $verificationToken = Certificate::generateVerificationToken();
        $verificationUrl = url('/verify/' . $verificationToken);

        // Generate QR Code
        $qrCodePath = $this->generateQrCode($verificationUrl, $verificationToken);

        // Generate Certificate PDF
        $pdfPath = $this->generatePdf($order, $certNumber, $verificationUrl, $qrCodePath);

        return Certificate::create([
            'order_id' => $order->id,
            'certificate_number' => $certNumber,
            'verification_token' => $verificationToken,
            'pdf_path' => $pdfPath,
            'qr_code_path' => $qrCodePath,
        ]);
    }

    /**
     * Generate QR Code image and store it.
     */
    private function generateQrCode(string $url, string $token): string
    {
        $qrCodeImage = QrCode::format('png')
            ->size(200)
            ->margin(2)
            ->generate($url);

        $path = 'certificates/qr/' . date('Y') . '/' . $token . '.png';
        Storage::disk('local')->put($path, $qrCodeImage);

        return $path;
    }

    /**
     * Generate Certificate PDF.
     */
    private function generatePdf(Order $order, string $certNumber, string $verificationUrl, string $qrCodePath): string
    {
        $data = [
            'order' => $order->load('user', 'document'),
            'certificate_number' => $certNumber,
            'verification_url' => $verificationUrl,
            'qr_code_base64' => base64_encode(Storage::disk('local')->get($qrCodePath)),
            'company' => config('jurilingua.company'),
            'issued_at' => now()->timezone(config('jurilingua.timezone', 'Asia/Makassar')),
        ];

        $pdf = Pdf::loadView('pdf.certificate', $data);
        $pdf->setPaper('a4', 'landscape');

        $path = 'certificates/pdf/' . date('Y') . '/CERT-' . $order->order_number . '.pdf';
        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }
}
