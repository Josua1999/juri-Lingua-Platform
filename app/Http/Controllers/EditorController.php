<?php

namespace App\Http\Controllers;

use App\Models\Editor;
use App\Models\Order;
use App\Models\EditorPayout;
use App\Services\DocumentVaultService;
use App\Services\OrderStateMachine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EditorController extends Controller
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private DocumentVaultService $vault,
    ) {}

    /**
     * Editor dashboard: list assigned orders, open job board, and wallet.
     */
    public function dashboard(Request $request)
    {
        $editor = $request->user()->editor;

        if (!$editor) {
            abort(403, 'Anda tidak terdaftar sebagai editor.');
        }

        // 1. Meja Kerja Aktif & Riwayat Pekerjaan Editor
        $orders = Order::where('editor_id', $editor->id)
            ->with(['user', 'document'])
            ->orderBy('deadline_at', 'asc')
            ->paginate(15);

        // 2. Kolam Pekerjaan Terbuka (Job Pool / Bid Board)
        // Order status 'finding_editor' AND editor_id is null AND matches editor specializations
        $openJobs = Order::where('orders.status', 'finding_editor')
            ->whereNull('editor_id')
            ->get()
            ->filter(function ($order) use ($editor) {
                return is_array($editor->specializations) && in_array($order->service_type, $editor->specializations, true);
            });

        return view('editor.dashboard', compact('orders', 'editor', 'openJobs'));
    }

    /**
     * Accept/Claim an open job from the pool.
     */
    public function acceptOrder(Request $request, Order $order)
    {
        $editor = $request->user()->editor;

        if (!$editor) {
            abort(403, 'Anda tidak terdaftar sebagai editor.');
        }

        if (!$editor->hasCapacity()) {
            return back()->with('error', 'Kapasitas pekerjaan Anda sedang penuh. Selesaikan pekerjaan aktif terlebih dahulu.');
        }

        if ($order->status !== 'finding_editor') {
            return back()->with('error', 'Pekerjaan ini sudah diambil oleh orang lain.');
        }

        if ($order->editor_id !== null) {
            return back()->with('error', 'Pekerjaan ini sudah dialokasikan.');
        }

        // Claim the job
        $order->update(['editor_id' => $editor->id]);
        $editor->increment('current_order_count');

        $this->stateMachine->transition($order, 'editing', $request->user(), 'Editor claimed the order from the open job pool.');

        return back()->with('success', 'Berhasil mengambil pekerjaan! Naskah telah dipindahkan ke Meja Kerja Aktif Anda.');
    }

    /**
     * Submit results for the order based on service type.
     */
    public function submitResult(Request $request, Order $order)
    {
        $this->authorize('updateStatus', $order);

        $hasPlagiarism = $order->service_type === 'plagiarism' || (is_array($order->additional_services) && in_array('plagiarism', $order->additional_services));
        $hasHumbot = $order->service_type === 'humbot' || (is_array($order->additional_services) && in_array('humbot', $order->additional_services));
        $hasEditing = in_array($order->service_type, ['proofreading', 'english_editing']) || (is_array($order->additional_services) && (in_array('proofreading', $order->additional_services) || in_array('english_editing', $order->additional_services)));

        $validationRules = [
            'editor_notes' => 'required|string|max:3000',
        ];

        if ($hasEditing) {
            $validationRules['track_changes_document'] = 'required|file|mimes:docx|max:20480';
        }

        if ($hasEditing || $hasHumbot) {
            $validationRules['clean_version_document'] = 'required|file|mimes:docx|max:20480';
        }

        if ($hasPlagiarism) {
            $validationRules['plagiarism_report_document'] = 'required|file|mimes:pdf|max:20480';
            $validationRules['final_similarity_score'] = 'required|integer|min:0|max:100';
        }

        if ($hasHumbot) {
            $validationRules['ai_certificate_document'] = 'required|file|mimes:pdf|max:20480';
        }

        $request->validate($validationRules);

        $updates = [
            'editor_notes' => $request->input('editor_notes'),
        ];

        if ($hasPlagiarism) {
            $reportFile = $request->file('plagiarism_report_document');
            $reportPath = 'vault/edited/' . date('Y/m') . '/' . $order->order_number . '-plagiarism-report.pdf';
            Storage::disk('local')->put($reportPath, file_get_contents($reportFile->getRealPath()));

            $updates['plagiarism_report_path'] = $reportPath;
            $updates['final_similarity_score'] = $request->input('final_similarity_score');
        }

        if ($hasHumbot) {
            $certFile = $request->file('ai_certificate_document');
            $certPath = 'vault/edited/' . date('Y/m') . '/' . $order->order_number . '-ai-certificate.pdf';
            Storage::disk('local')->put($certPath, file_get_contents($certFile->getRealPath()));

            $updates['ai_certificate_path'] = $certPath;
        }

        if ($hasEditing || $hasHumbot) {
            $cleanFile = $request->file('clean_version_document');
            $cleanPath = 'vault/edited/' . date('Y/m') . '/' . $order->order_number . '-clean.docx';
            Storage::disk('local')->put($cleanPath, file_get_contents($cleanFile->getRealPath()));

            $updates['clean_version_path'] = $cleanPath;
            $updates['edited_document_path'] = $cleanPath;
        }

        if ($hasEditing) {
            $trackFile = $request->file('track_changes_document');
            $trackPath = 'vault/edited/' . date('Y/m') . '/' . $order->order_number . '-track-changes.docx';
            Storage::disk('local')->put($trackPath, file_get_contents($trackFile->getRealPath()));

            $updates['track_changes_path'] = $trackPath;
        }

        $order->update($updates);

        // Transition to quality review
        $this->stateMachine->transition($order, 'quality_review', $request->user(), 'Hasil pekerjaan diserahkan oleh editor. Menunggu ulasan kualitas.');

        return back()->with('success', 'Hasil pengerjaan dan Catatan Editor berhasil diunggah.');
    }

    /**
     * Download original document from vault.
     */
    public function downloadOriginal(Request $request, Order $order)
    {
        $this->authorize('download', $order);

        $document = $order->document;

        return $this->vault->retrieve($document, $request->user());
    }
}
