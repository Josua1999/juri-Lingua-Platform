<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DocumentVaultService;
use App\Services\InvoiceGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function __construct(
        private DocumentVaultService $vault,
        private InvoiceGeneratorService $invoiceGenerator,
    ) {}

    /**
     * Client dashboard: list all orders.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Load all orders eagerly for grouping
        $allOrders = $user
            ->orders()
            ->with(['document', 'editor.user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group orders by category for tab filters
        $ongoingOrders = $allOrders->whereIn('status', ['finding_editor', 'editing', 'quality_review']);
        $pendingOrders = $allOrders->whereIn('status', ['draft', 'pending_payment']);
        $completedOrders = $allOrders->where('status', 'completed');

        // Calculate unpaid total for payment banner
        $unpaidTotal = $allOrders
            ->whereIn('status', ['draft', 'pending_payment'])
            ->sum('total_price');

        // Paginated list for the main table
        $orders = $user
            ->orders()
            ->with(['document', 'editor.user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Fetch recent activities
        $recentActivities = \App\Models\OrderStatusLog::whereIn('order_id', $allOrders->pluck('id'))
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'orders',
            'allOrders',
            'ongoingOrders',
            'pendingOrders',
            'completedOrders',
            'unpaidTotal',
            'recentActivities',
        ));
    }

    /**
     * Show order detail with progress tracker.
     */
    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['document', 'editor.user', 'payment', 'quotation', 'certificate', 'statusLogs']);

        return view('dashboard.show', compact('order'));
    }

    /**
     * Download the edited document from the vault.
     */
    public function downloadDocument(Request $request, Order $order)
    {
        $this->authorize('download', $order);

        // Download clean version or edited document path
        $path = $order->clean_version_path ?: $order->edited_document_path;

        if (!$path) {
            abort(404, 'Dokumen yang telah disunting belum tersedia.');
        }

        $content = Storage::disk('local')->get($path);

        if (!$content) {
            abort(404, 'File tidak ditemukan.');
        }

        $filename = 'EDITED-' . $order->document->original_filename;

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download track changes version.
     */
    public function downloadTrackChanges(Request $request, Order $order)
    {
        $this->authorize('download', $order);

        if (!$order->track_changes_path) {
            abort(404, 'Dokumen revisi track changes belum tersedia.');
        }

        $content = Storage::disk('local')->get($order->track_changes_path);

        if (!$content) {
            abort(404, 'File track changes tidak ditemukan.');
        }

        $filename = 'TRACKCHANGES-' . $order->document->original_filename;

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download the certificate PDF.
     */
    public function downloadCertificate(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $certificate = $order->certificate;

        if (!$certificate) {
            abort(404, 'Sertifikat belum diterbitkan.');
        }

        $content = Storage::disk('local')->get($certificate->pdf_path);

        if (!$content) {
            abort(404, 'File sertifikat tidak ditemukan.');
        }

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, 'Certificate-' . $order->order_number . '.pdf', [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download Quotation PDF.
     */
    public function downloadQuotation(Request $request, Order $order)
    {
        $this->authorize('view', $order);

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

    /**
     * Download Proforma Invoice PDF.
     */
    public function downloadInvoice(Request $request, Order $order)
    {
        $this->authorize('view', $order);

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
     * Download plagiarism report.
     */
    public function downloadPlagiarismReport(Request $request, Order $order)
    {
        $this->authorize('download', $order);

        if (!$order->plagiarism_report_path) {
            abort(404, 'Laporan plagiarisme belum tersedia.');
        }

        $content = Storage::disk('local')->get($order->plagiarism_report_path);

        if (!$content) {
            abort(404, 'File laporan plagiarisme tidak ditemukan.');
        }

        $filename = 'PLAGIARISM_REPORT-' . $order->order_number . '.pdf';

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download AI certificate.
     */
    public function downloadAiCertificate(Request $request, Order $order)
    {
        $this->authorize('download', $order);

        if (!$order->ai_certificate_path) {
            abort(404, 'Sertifikat bebas AI belum tersedia.');
        }

        $content = Storage::disk('local')->get($order->ai_certificate_path);

        if (!$content) {
            abort(404, 'File sertifikat bebas AI tidak ditemukan.');
        }

        $filename = 'AI_CERTIFICATE-' . $order->order_number . '.pdf';

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
