<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'certificate_number',
        'verification_token',
        'pdf_path',
        'qr_code_path',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the public verification URL for this certificate.
     */
    public function getVerificationUrlAttribute(): string
    {
        return url('/verify/' . $this->verification_token);
    }

    /**
     * Generate a unique certificate number: JL/CERT/YYYY/NNN
     */
    public static function generateCertificateNumber(): string
    {
        $year = now()->format('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;

        return sprintf('JL/CERT/%s/%03d', $year, $count);
    }

    /**
     * Generate a unique verification token.
     */
    public static function generateVerificationToken(): string
    {
        return bin2hex(random_bytes(16)); // 32 hex characters
    }
}
