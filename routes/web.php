<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// === PUBLIK ===
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/verify/{token}', [VerificationController::class, 'verify'])->name('verify');
Route::get('/track/{token}', [PublicOrderController::class, 'track'])->name('order.track');
Route::get('/track/{token}/invoice', [PublicOrderController::class, 'downloadInvoicePublic'])->name('order.invoice.public');
Route::get('/track/{token}/quotation', [PublicOrderController::class, 'downloadQuotationPublic'])->name('order.quotation.public');
Route::get('/layanan/{slug}', [LandingController::class, 'service'])->name('layanan.detail');
Route::get('/harga', [LandingController::class, 'pricing'])->name('harga');
Route::get('/tentang', [LandingController::class, 'about'])->name('tentang');
Route::get('/kontak', [LandingController::class, 'contact'])->name('kontak');
Route::post('/kontak', [LandingController::class, 'submitContact'])->name('kontak.submit');
Route::get('/faq', [LandingController::class, 'faq'])->name('faq');
Route::get('/konsultasi', [LandingController::class, 'consultation'])->name('konsultasi');
Route::post('/konsultasi', [LandingController::class, 'submitConsultation'])->name('konsultasi.submit');
Route::get('/blog', [LandingController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [LandingController::class, 'blogDetail'])->name('blog.detail');
Route::get('/kebijakan-privasi', [LandingController::class, 'privacyPolicy'])->name('kebijakan-privasi');
Route::get('/ketentuan-layanan', [LandingController::class, 'termsOfService'])->name('ketentuan-layanan');

// === CHECKOUT (PUBLIC) ===
Route::prefix('checkout')->group(function () {
    Route::get('/', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/upload', [CheckoutController::class, 'uploadDocument'])->name('checkout.upload');
    Route::post('/calculate', [CheckoutController::class, 'calculatePrice'])->name('checkout.calculate');
    Route::post('/submit', [CheckoutController::class, 'submitOrder'])->name('checkout.submit');
    Route::post('/upload-screenshot', [CheckoutController::class, 'uploadScreenshot'])->name('checkout.upload-screenshot');
});

// === ROLE-BASED DASHBOARD REDIRECTOR ===
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.orders');
    } elseif ($user->role === 'editor') {
        return redirect()->route('editor.dashboard');
    } else {
        return redirect()->route('client.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// === AUTH USER PROFILE ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/screenshots/{filename}', [AdminController::class, 'viewScreenshot'])->name('screenshot.view');
});

// === KLIEN (CLIENT) ===
Route::middleware(['auth', 'role:client'])->group(function () {
    // Client Dashboard
    Route::prefix('client/dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('client.dashboard');
        Route::get('/order/{order}', [DashboardController::class, 'show'])->name('dashboard.order');
        Route::get('/order/{order}/download', [DashboardController::class, 'downloadDocument'])->name('dashboard.download');
        Route::get('/order/{order}/download-track-changes', [DashboardController::class, 'downloadTrackChanges'])->name('dashboard.download-track-changes');
        Route::get('/order/{order}/download-quotation', [DashboardController::class, 'downloadQuotation'])->name('dashboard.download-quotation');
        Route::get('/order/{order}/download-invoice', [DashboardController::class, 'downloadInvoice'])->name('dashboard.download-invoice');
        Route::get('/order/{order}/certificate', [DashboardController::class, 'downloadCertificate'])->name('dashboard.certificate');
        Route::get('/order/{order}/download-plagiarism', [DashboardController::class, 'downloadPlagiarismReport'])->name('dashboard.download-plagiarism');
        Route::get('/order/{order}/payment', [PaymentController::class, 'showPayment'])->name('payment.show');
        Route::post('/order/{order}/payment/upload-proof', [PaymentController::class, 'uploadProof'])->name('payment.upload-proof');
    });

    // Payment & Quotation
    Route::prefix('payment')->group(function () {
        Route::post('/{order}/pay', [PaymentController::class, 'payDirect'])->name('payment.pay');
        Route::post('/{order}/quotation', [PaymentController::class, 'requestQuotation'])->name('payment.quotation');
    });
});

// === PAYMENT WEBHOOK (Tanpa Auth, handle CSRF in middleware exclusion if needed) ===
Route::post('/payment/callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');

// === EDITOR ===
Route::middleware(['auth', 'role:editor'])->prefix('editor')->group(function () {
    Route::get('/', [EditorController::class, 'dashboard'])->name('editor.dashboard');
    Route::post('/order/{order}/accept', [EditorController::class, 'acceptOrder'])->name('editor.accept');
    Route::post('/order/{order}/submit', [EditorController::class, 'submitResult'])->name('editor.submit');
    Route::get('/order/{order}/download', [EditorController::class, 'downloadOriginal'])->name('editor.download');
});

// === ADMIN ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/order/{order}/assign', [AdminController::class, 'assignEditor'])->name('admin.assign');
    Route::post('/order/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.status');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    Route::get('/order/{order}/download-payment-proof', [AdminController::class, 'downloadPaymentProof'])->name('admin.download-payment-proof');
    Route::get('/order/{order}/download-original', [AdminController::class, 'downloadOriginal'])->name('admin.download-original');
    Route::post('/order/{order}/verify-payment', [PaymentController::class, 'verifyPayment'])->name('admin.verify-payment');
    Route::post('/order/{order}/approve-quotation-start', [AdminController::class, 'approveQuotationStart'])->name('admin.approve-quotation-start');
    Route::post('/order/{order}/override', [AdminController::class, 'overrideOrder'])->name('admin.override');
});

require __DIR__.'/auth.php';
