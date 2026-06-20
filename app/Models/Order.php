<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'document_id',
        'editor_id',
        'service_type',
        'speed_tier',
        'language_style',
        'field_of_study',
        'scope',
        'word_count',
        'price_per_word',
        'total_price',
        'status',
        'public_tracking_token',
        'deadline_at',
        'notes',
        'edited_document_path',
        'track_changes_path',
        'clean_version_path',
        'editor_notes',
        'initial_similarity_score',
        'final_similarity_score',
        'plagiarism_report_path',
        'client_ai_screenshot_path',
        'ai_certificate_path',
        'additional_services',
    ];

    /**
     * Boot: auto-generate tracking token on creation.
     */
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->public_tracking_token)) {
                $order->public_tracking_token = Str::random(40);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'word_count' => 'integer',
            'price_per_word' => 'integer',
            'total_price' => 'integer',
            'deadline_at' => 'datetime',
            'initial_similarity_score' => 'integer',
            'final_similarity_score' => 'integer',
            'additional_services' => 'array',
        ];
    }

    /**
     * Valid status transitions in the order state machine.
     */
    public const STATUS_TRANSITIONS = [
        'draft' => ['pending_payment', 'cancelled'],
        'pending_payment' => ['finding_editor', 'cancelled'],
        'finding_editor' => ['editing', 'cancelled'],
        'editing' => ['quality_review', 'cancelled'],
        'quality_review' => ['completed', 'editing', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'pending_payment' => 'Menunggu Pembayaran',
        'finding_editor' => 'Mencari Editor',
        'editing' => 'Sedang Disunting',
        'quality_review' => 'Review Kualitas',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    // ── Relationships ──

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(Editor::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function quotation(): HasOne
    {
        return $this->hasOne(Quotation::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class);
    }

    // ── Accessors ──

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getDeadlineFormattedAttribute(): string
    {
        return $this->deadline_at
            ->timezone('Asia/Makassar')
            ->translatedFormat('l, d F Y, \\P\\u\\k\\u\\l H:i \\W\\I\\T\\A');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getTrackingUrlAttribute(): string
    {
        return route('order.track', $this->public_tracking_token);
    }

    public function getServiceLabelAttribute(): string
    {
        $base = match ($this->service_type) {
            'proofreading' => 'Proofreading',
            'english_editing' => 'English Editing',
            'humbot' => 'AI Humanization (HumBot)',
            'plagiarism' => 'Similarity Check',
            default => ucfirst(str_replace('_', ' ', $this->service_type)),
        };

        if (!empty($this->additional_services)) {
            $addons = array_map(function ($svc) {
                return match ($svc) {
                    'proofreading' => 'Proofreading',
                    'english_editing' => 'English Editing',
                    'humbot' => 'AI Humanization (HumBot)',
                    'plagiarism' => 'Similarity Check',
                    're_editing' => '1x Pengeditan Ulang',
                    'graphical_abstract' => 'Abstrak Grafis',
                    'editage_plus' => 'Juri Lingua Plus',
                    default => ucfirst(str_replace('_', ' ', $svc)),
                };
            }, $this->additional_services);

            return $base . ' + ' . implode(' + ', $addons);
        }

        return $base;
    }

    public function getSpeedLabelAttribute(): string
    {
        return match ($this->speed_tier) {
            'standard' => 'Standar (2–3 Minggu)',
            'fast' => 'Cepat (1 Minggu)',
            'super_fast' => 'Super Cepat (3 Hari)',
            default => ucfirst(str_replace('_', ' ', $this->speed_tier)),
        };
    }

    // ── State Machine Helpers ──

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::STATUS_TRANSITIONS[$this->status] ?? [];
        return in_array($newStatus, $allowed, true);
    }

    // ── Scopes ──

    public function scopePending($query)
    {
        return $query->whereIn('orders.status', ['draft', 'pending_payment']);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('orders.status', ['finding_editor', 'editing', 'quality_review']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('orders.status', 'completed');
    }

    // ── Helpers ──

    /**
     * Generate a unique order number: JL-YYYYMMDD-XXXX
     */
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(bin2hex(random_bytes(2))); // 4 hex chars
        return "JL-{$date}-{$random}";
    }
}
