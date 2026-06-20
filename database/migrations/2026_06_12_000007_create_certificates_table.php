<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('certificate_number', 30)->unique(); // JL/CERT/2026/001
            $table->string('verification_token', 64)->unique(); // For public URL /verify/{token}
            $table->string('pdf_path');
            $table->string('qr_code_path');
            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
