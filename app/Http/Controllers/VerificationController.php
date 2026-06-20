<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Public certificate verification page.
     * Accessible without authentication — scanned via QR Code by journal reviewers.
     */
    public function verify(string $token)
    {
        $certificate = Certificate::where('verification_token', $token)
            ->with(['order.user', 'order.document'])
            ->first();

        if (!$certificate) {
            return view('verify', [
                'valid' => false,
                'certificate' => null,
            ]);
        }

        return view('verify', [
            'valid' => true,
            'certificate' => $certificate,
            'order' => $certificate->order,
            'company' => config('jurilingua.company'),
        ]);
    }
}
