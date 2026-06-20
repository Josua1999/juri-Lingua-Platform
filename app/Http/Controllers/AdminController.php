<?php

namespace App\Http\Controllers;

use App\Models\Editor;
use App\Models\Order;
use App\Models\EditorPayout;
use App\Services\CertificateService;
use App\Services\OrderStateMachine;
use App\Services\DocumentVaultService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private CertificateService $certificateService,
        private DocumentVaultService $vault,
    ) {}

    /**
     * Admin dashboard: list all orders with detailed metrics.
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'document', 'editor.user', 'payment', 'quotation']);

        // Filter by status
        if ($status = $request->input('status')) {
            if ($status === 'campus_queue') {
                $query->where('orders.status', 'pending_payment')->has('quotation');
            } else {
                $query->where('orders.status', $status);
            }
        }

        // Search by order number or client name
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Load all available editors for assignment/matchmaking
        $editors = Editor::with('user')->get();

        // Calculate Revenue statistics (45% commission is for editor, 100% total revenue tracking)
        $todayStart = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();

        $dailyRevenue = Order::completed()->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'success')
            ->where('payments.paid_at', '>=', $todayStart)
            ->sum('payments.amount');

        $weeklyRevenue = Order::completed()->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'success')
            ->where('payments.paid_at', '>=', $weekStart)
            ->sum('payments.amount');

        $monthlyRevenue = Order::completed()->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'success')
            ->where('payments.paid_at', '>=', $monthStart)
            ->sum('payments.amount');

        // Document status counts
        $findingEditorCount = Order::where('orders.status', 'finding_editor')->count();
        $editingCount = Order::where('orders.status', 'editing')->count();
        $qualityReviewCount = Order::where('orders.status', 'quality_review')->count();

        // Campus Quotation queue count
        $quotationQueueCount = Order::where('orders.status', 'pending_payment')
            ->has('quotation')
            ->count();

        return view('admin.orders', compact(
            'orders',
            'editors',
            'dailyRevenue',
            'weeklyRevenue',
            'monthlyRevenue',
            'findingEditorCount',
            'editingCount',
            'qualityReviewCount',
            'quotationQueueCount'
        ));
    }

    /**
     * Assign an editor to an order.
     */
    public function assignEditor(Request $request, Order $order)
    {
        $request->validate([
            'editor_id' => 'required|exists:editors,id',
        ]);

        $editor = Editor::findOrFail($request->input('editor_id'));

        if (!$editor->hasCapacity()) {
            return back()->with('error', 'Editor sudah mencapai kapasitas maksimum.');
        }

        $order->update(['editor_id' => $editor->id]);
        $editor->increment('current_order_count');

        // Transition to editing if not already there
        if ($order->status === 'finding_editor') {
            $this->stateMachine->transition($order, 'editing', $request->user(), "Editor assigned: {$editor->user->name}");
        }

        return back()->with('success', 'Editor telah dialokasikan ke pesanan.');
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string|max:500',
        ]);

        $newStatus = $request->input('status');

        if (!$order->canTransitionTo($newStatus)) {
            return back()->with('error', "Tidak dapat mengubah status dari {$order->status_label} ke {$newStatus}.");
        }

        // If transitioning away from editing to completed/cancelled/quality_review, handle editor capacity
        if (($order->status === 'editing' || $order->status === 'quality_review') && ($newStatus === 'completed' || $newStatus === 'cancelled')) {
            if ($order->editor) {
                $order->editor->decrement('current_order_count');
            }
        }

        $this->stateMachine->transition($order, $newStatus, $request->user(), $request->input('note'));

        // Auto-generate certificate when completed
        if ($newStatus === 'completed') {
            $this->certificateService->generate($order);
        }

        return back()->with('success', 'Status pesanan telah diperbarui.');
    }

    /**
     * Approve quotation order to start before payment.
     */
    public function approveQuotationStart(Request $request, Order $order)
    {
        if ($order->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan harus dalam status Menunggu Pembayaran.');
        }

        // Transition order status to finding_editor directly, allowing processing before payment.
        $this->stateMachine->transition($order, 'finding_editor', $request->user(), 'Quotation order approved for processing before payment (Campus Quotation).');

        return back()->with('success', 'Pesanan disetujui untuk mulai dikerjakan sebelum pembayaran.');
    }

    /**
     * Overwrite deadline, price, and editor manually.
     */
    public function overrideOrder(Request $request, Order $order)
    {
        $request->validate([
            'total_price' => 'nullable|integer|min:0',
            'deadline_at' => 'nullable|date',
            'editor_id' => 'nullable|exists:editors,id',
        ]);

        $updates = [];
        $notes = [];

        if ($request->has('total_price') && $request->input('total_price') !== null) {
            $oldPrice = $order->total_price;
            $newPrice = (int) $request->input('total_price');
            $updates['total_price'] = $newPrice;
            $notes[] = "Harga diubah dari Rp " . number_format($oldPrice, 0, ',', '.') . " menjadi Rp " . number_format($newPrice, 0, ',', '.');
        }

        if ($request->has('deadline_at') && $request->input('deadline_at') !== null) {
            $oldDeadline = $order->deadline_at->toDateTimeString();
            $newDeadline = Carbon::parse($request->input('deadline_at'));
            $updates['deadline_at'] = $newDeadline;
            $notes[] = "Deadline diubah dari {$oldDeadline} menjadi {$newDeadline->toDateTimeString()}";
        }

        if ($request->has('editor_id')) {
            $newEditorId = $request->input('editor_id');
            $oldEditorName = $order->editor ? $order->editor->user->name : 'Belum ditugaskan';
            
            if ($newEditorId != $order->editor_id) {
                if ($order->editor) {
                    $order->editor->decrement('current_order_count');
                }
                $updates['editor_id'] = $newEditorId;
                
                if ($newEditorId) {
                    $newEditor = Editor::findOrFail($newEditorId);
                    $newEditor->increment('current_order_count');
                    $notes[] = "Editor diubah dari '{$oldEditorName}' menjadi '{$newEditor->user->name}'";
                    
                    // If in finding_editor status, transition to editing
                    if ($order->status === 'finding_editor') {
                        $this->stateMachine->transition($order, 'editing', $request->user(), 'Editor assigned manually.');
                    }
                } else {
                    $notes[] = "Penugasan editor dihapus";
                }
            }
        }

        if (!empty($updates)) {
            $order->update($updates);
            
            // Log this override event
            $order->statusLogs()->create([
                'user_id' => $request->user()->id,
                'from_status' => $order->status,
                'to_status' => $order->status,
                'note' => 'Penyesuaian Manual Admin: ' . implode('; ', $notes),
            ]);
        }

        return back()->with('success', 'Pesanan telah berhasil disesuaikan secara manual.');
    }

    /**
     * Download the payment proof receipt.
     */
    public function downloadPaymentProof(Request $request, Order $order)
    {
        $order->load('payment');

        if (!$order->payment || !$order->payment->payment_proof_path) {
            abort(404, 'Bukti pembayaran belum diunggah.');
        }

        $path = $order->payment->payment_proof_path;
        $content = \Illuminate\Support\Facades\Storage::disk('local')->get($path);

        if (!$content) {
            abort(404, 'File tidak ditemukan.');
        }

        // Extract filename extension
        $ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = 'BUKTI-' . $order->order_number . '.' . $ext;

        // Guess MIME type
        $mime = match($ext) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download the original manuscript document from vault.
     */
    public function downloadOriginal(Request $request, Order $order)
    {
        $document = $order->document;

        if (!$document) {
            abort(404, 'Dokumen naskah tidak ditemukan.');
        }

        return $this->vault->retrieve($document, $request->user());
    }

    /**
     * View client upload AI screenshot securely.
     */
    public function viewScreenshot(Request $request, string $filename)
    {
        $path = 'screenshots/' . $filename;

        if (!\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        // Find the order that owns this screenshot
        $order = Order::where('client_ai_screenshot_path', $path)->first();
        
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        // Authorize: admin, editor assigned to order, or the client who owns the order
        $authorized = false;
        if ($user->isAdmin()) {
            $authorized = true;
        } elseif ($order) {
            if ($user->isEditor() && $order->editor && $order->editor->user_id === $user->id) {
                $authorized = true;
            } elseif ($order->user_id === $user->id) {
                $authorized = true;
            }
        }

        if (!$authorized) {
            abort(403, 'Anda tidak memiliki akses ke berkas ini.');
        }

        $fileContent = \Illuminate\Support\Facades\Storage::disk('local')->get($path);
        $mimeType = \Illuminate\Support\Facades\Storage::disk('local')->mimeType($path) ?: 'application/octet-stream';

        return response($fileContent, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * View statistics and reports.
     */
    public function statistics(Request $request)
    {
        $service = $request->input('service');

        $query = Order::query();
        if ($service && in_array($service, ['proofreading', 'english_editing', 'humbot', 'plagiarism'])) {
            $query->where('orders.service_type', $service);
        }

        $totalOrders = (clone $query)->count();
        $activeOrders = (clone $query)->active()->count();
        $completedOrders = (clone $query)->completed()->count();
        $pendingPayment = (clone $query)->where('orders.status', 'pending_payment')->count();
        
        $totalRevenue = (clone $query)->completed()
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'success')
            ->sum('payments.amount');

        $ordersThisMonth = (clone $query)->whereMonth('orders.created_at', now()->month)
            ->whereYear('orders.created_at', now()->year)
            ->count();

        // Calculate breakdown by service type
        $breakdownQuery = Order::completed()
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'success')
            ->selectRaw('orders.service_type, count(orders.id) as count, sum(payments.amount) as revenue')
            ->groupBy('orders.service_type')
            ->get()
            ->keyBy('service_type');

        $breakdown = [];
        $services = [
            'proofreading' => 'Proofreading',
            'english_editing' => 'English Editing',
            'humbot' => 'Humbot (AI Bypass)',
            'plagiarism' => 'Plagiarisme'
        ];

        foreach ($services as $key => $name) {
            $breakdown[$key] = [
                'name' => $name,
                'count' => $breakdownQuery->get($key)->count ?? 0,
                'revenue' => $breakdownQuery->get($key)->revenue ?? 0,
            ];
        }

        $stats = [
            'total_orders' => $totalOrders,
            'active_orders' => $activeOrders,
            'completed_orders' => $completedOrders,
            'pending_payment' => $pendingPayment,
            'total_revenue' => $totalRevenue,
            'orders_this_month' => $ordersThisMonth,
        ];

        // 7-day daily revenue trend
        $dailyRevenueTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $rev = Order::completed()
                ->join('payments', 'orders.id', '=', 'payments.order_id')
                ->where('payments.status', 'success')
                ->whereDate('payments.paid_at', $date)
                ->sum('payments.amount');
            $dailyRevenueTrend[$date->format('d M')] = (int) $rev;
        }

        // Top editors
        $topEditors = Editor::with('user')
            ->withCount(['orders' => function ($q) {
                $q->where('orders.status', 'completed');
            }])
            ->orderBy('orders_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.statistics', compact('stats', 'breakdown', 'service', 'dailyRevenueTrend', 'topEditors'));
    }
}
