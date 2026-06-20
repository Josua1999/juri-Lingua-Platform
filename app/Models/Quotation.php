<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'quotation_number',
        'recipient_name',
        'recipient_university',
        'recipient_faculty',
        'pdf_path',
        'status',
        'valid_until',
    ];

    protected function casts(): array
    {
        return [
            'valid_until' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Check if this quotation has expired.
     */
    public function isExpired(): bool
    {
        return $this->valid_until->isPast();
    }

    /**
     * Generate a unique quotation number: JL/QUO/YYYY/MM/NNN
     */
    public static function generateQuotationNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $count = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return sprintf('JL/QUO/%s/%s/%03d', $year, $month, $count);
    }
}
