<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('quotation_number', 30)->unique(); // JL/QUO/2026/06/001
            $table->string('recipient_name');
            $table->string('recipient_university');
            $table->string('recipient_faculty')->nullable();
            $table->string('pdf_path'); // Stored outside web root
            $table->string('status', 15)->default('issued'); // issued, accepted, expired
            $table->dateTime('valid_until');
            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
