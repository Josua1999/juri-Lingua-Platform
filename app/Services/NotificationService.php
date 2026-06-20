<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send notification for order status change.
     */
    public function notifyOrderStatusChange(Order $order, string $newStatus, ?string $baseUrl = null): void
    {
        $originalRootUrl = config('app.url');
        if ($baseUrl) {
            url()->forceRootUrl($baseUrl);
        }

        $user = $order->user;
        $messages = $this->getStatusMessage($order, $newStatus);

        if ($baseUrl) {
            url()->forceRootUrl($originalRootUrl);
        }

        if (empty($messages)) {
            return;
        }

        // Send Email
        $this->sendEmail($user->email, $messages['subject'], $messages['body'], $order);

        // Send WhatsApp if enabled and phone number exists
        if (config('jurilingua.whatsapp.enabled') && $user->phone) {
            $this->sendWhatsApp($user->phone, $messages['whatsapp']);
        }
    }

    /**
     * Send WhatsApp message via configured provider.
     */
    public function sendWhatsApp(string $phone, string $message): bool
    {
        if (!config('jurilingua.whatsapp.enabled')) {
            Log::info('WhatsApp disabled. Message not sent.', ['phone' => $phone]);
            return false;
        }

        // Log the message content for auditing and verification
        Log::info('Outgoing WhatsApp message:', [
            'phone' => $phone,
            'message' => $message,
        ]);

        $apiKey = config('jurilingua.whatsapp.api_key');
        if (empty($apiKey) || $apiKey === 'your_fonnte_api_key_here') {
            Log::warning('WhatsApp API key is placeholder or empty. Skipping actual send.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $apiKey,
            ])->post(config('jurilingua.whatsapp.api_url'), [
                'target' => $phone,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully.', ['phone' => $phone]);
                return true;
            }

            Log::error('WhatsApp API error.', [
                'phone' => $phone,
                'status' => $response->status(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp send failed.', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send email notification.
     */
    private function sendEmail(string $email, string $subject, string $body, Order $order): void
    {
        try {
            Mail::to($email)->send(new \App\Mail\OrderStatusMail($order, $order->status, $subject, $body));
        } catch (\Exception $e) {
            Log::error('Email send failed.', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get notification messages for a given status.
     *
     * @return array{subject: string, body: string, whatsapp: string}|null
     */
    private function getStatusMessage(Order $order, string $status): ?array
    {
        $orderNumber = $order->order_number;
        $trackUrl = $order->tracking_url;
        $serviceName = $order->service_label;
        $wordCount = number_format($order->word_count);
        $deadline = $order->deadline_formatted;
        $price = $order->formatted_price;
        $userName = $order->user->name;

        // Generate public/direct links for WhatsApp messages
        $invoiceUrl = route('order.invoice.public', $order->public_tracking_token);
        $quotationUrl = $order->quotation ? route('order.quotation.public', $order->public_tracking_token) : null;
        $paymentUrl = route('payment.show', $order);

        return match ($status) {
            'pending_payment' => [
                'subject' => "Pesanan {$orderNumber} — Menunggu Pembayaran",
                'body' => "Halo {$userName},\n\nTerima kasih telah memilih Juri Lingua Academica!\n\nPesanan Anda telah berhasil dibuat. Berikut ringkasan pesanan:\n\nKode Pesanan: {$orderNumber}\nLayanan: {$serviceName}\nJumlah Kata: {$wordCount}\nEstimasi Selesai: {$deadline}\nTotal Harga: {$price}\n\nSilakan lakukan pembayaran untuk memulai proses penyuntingan.\n\nLacak pesanan Anda: {$trackUrl}\n\nTerima kasih,\nJuri Lingua Academica",
                'whatsapp' => "💳 *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nPesanan Anda *{$orderNumber}* telah berhasil dibuat!\n\n*Layanan:* {$serviceName}\n*Jumlah Kata:* {$wordCount}\n*Estimasi Selesai:* {$deadline}\n*Total Pembayaran:* {$price}\n\nSilakan lakukan pembayaran dan unggah bukti transfer di tautan berikut untuk memulai proses penyuntingan:\n\n🔗 Link Pembayaran:\n{$paymentUrl}\n\n🔗 Unduh Proforma Invoice:\n{$invoiceUrl}" . ($quotationUrl ? "\n\n🔗 Unduh Surat Penawaran (Quotation):\n{$quotationUrl}" : "") . "\n\n🔗 Lacak Detail Pesanan:\n{$trackUrl}",
            ],
            'finding_editor' => [
                'subject' => "Pesanan {$orderNumber} — Pembayaran Diterima ✅",
                'body' => "Halo {$userName},\n\nPembayaran untuk pesanan {$orderNumber} berhasil diterima.\n\nKami sedang mengalokasikan editor spesialis untuk dokumen Anda.\n\nDetail Pesanan:\n- Layanan: {$serviceName}\n- Jumlah Kata: {$wordCount}\n- Estimasi Selesai: {$deadline}\n\nLacak pesanan Anda: {$trackUrl}\n\nTerima kasih,\nJuri Lingua Academica",
                'whatsapp' => "✅ *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nPembayaran untuk pesanan *{$orderNumber}* berhasil diterima! 🎉\n\nKami sedang mengalokasikan editor spesialis untuk dokumen Anda.\n\n*Layanan:* {$serviceName}\n*Jumlah Kata:* {$wordCount}\n*Estimasi Selesai:* {$deadline}\n\n🔗 Unduh Kwitansi Pembayaran (Lunas):\n{$invoiceUrl}\n\n🔗 Lacak pesanan Anda:\n{$trackUrl}",
            ],
            'editing' => [
                'subject' => "Pesanan {$orderNumber} — Sedang Disunting ✍️",
                'body' => "Halo {$userName},\n\nKabar baik! Dokumen Anda ({$orderNumber}) sedang dalam proses penyuntingan oleh editor spesialis kami.\n\nDetail:\n- Layanan: {$serviceName}\n- Editor telah mulai bekerja\n- Estimasi selesai: {$deadline}\n\nKami akan memberitahu Anda ketika proses selesai.\n\nLacak pesanan Anda: {$trackUrl}\n\nTerima kasih,\nJuri Lingua Academica",
                'whatsapp' => "✍️ *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nDokumen Anda (*{$orderNumber}*) sedang dalam proses penyuntingan oleh editor spesialis kami.\n\n*Layanan:* {$serviceName}\n*Estimasi Selesai:* {$deadline}\n\nKami akan memberitahu Anda ketika proses selesai.\n\n🔗 Lacak pesanan Anda:\n{$trackUrl}",
            ],
            'quality_review' => [
                'subject' => "Pesanan {$orderNumber} — Review Kualitas Akhir 🔍",
                'body' => "Halo {$userName},\n\nDokumen Anda ({$orderNumber}) telah selesai disunting oleh editor kami dan saat ini sedang masuk ke tahap review kualitas akhir oleh tim Quality Assurance kami untuk memastikan hasil penyuntingan memenuhi standar premium kami.\n\nDetail:\n- Layanan: {$serviceName}\n- Estimasi Selesai: {$deadline}\n\nLacak pesanan Anda: {$trackUrl}\n\nTerima kasih,\nJuri Lingua Academica",
                'whatsapp' => "🔍 *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nDokumen Anda (*{$orderNumber}*) telah selesai disunting dan saat ini sedang berada dalam tahap review kualitas akhir oleh tim QA kami.\n\n*Layanan:* {$serviceName}\n*Estimasi Selesai:* {$deadline}\n\n🔗 Lacak pesanan Anda:\n{$trackUrl}",
            ],
            'completed' => [
                'subject' => "Pesanan {$orderNumber} — Selesai! 🎉",
                'body' => "Halo {$userName},\n\nKabar baik! Dokumen Anda telah selesai disunting dan siap diunduh.\n\nRingkasan:\n- Kode Pesanan: {$orderNumber}\n- Layanan: {$serviceName}\n- Jumlah Kata: {$wordCount}\n- Total Harga: {$price}\n\nSilakan login ke dashboard untuk mengunduh dokumen yang telah disunting beserta sertifikat.\n\nLacak pesanan Anda: {$trackUrl}\n\nTerima kasih telah menggunakan Juri Lingua Academica!\nHubungi kami jika ada pertanyaan.",
                'whatsapp' => "🎉 *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nKabar baik! Dokumen Anda telah selesai disunting dan siap diunduh! 🎊\n\n*Kode Pesanan:* {$orderNumber}\n*Layanan:* {$serviceName}\n*Jumlah Kata:* {$wordCount}\n*Total Harga:* {$price}\n\nSilakan login ke dashboard untuk mengunduh hasil penyuntingan dan sertifikat.\n\n🔗 Detail pesanan:\n{$trackUrl}\n\nTerima kasih telah menggunakan Juri Lingua Academica! 🙏",
            ],
            'cancelled' => [
                'subject' => "Pesanan {$orderNumber} — Dibatalkan ❌",
                'body' => "Halo {$userName},\n\nPesanan Anda ({$orderNumber}) telah dibatalkan.\n\nDetail:\n- Layanan: {$serviceName}\n- Jumlah Kata: {$wordCount}\n\nSilakan hubungi Customer Support kami jika Anda membutuhkan bantuan lebih lanjut.\n\nTerima kasih,\nJuri Lingua Academica",
                'whatsapp' => "❌ *JURI LINGUA ACADEMICA*\n\nHalo {$userName},\n\nPesanan Anda (*{$orderNumber}*) telah dibatalkan.\n\n*Layanan:* {$serviceName}\n*Jumlah Kata:* {$wordCount}\n\nSilakan hubungi Customer Support jika ada pertanyaan. Terima kasih.",
            ],
            default => null,
        };
    }
}

