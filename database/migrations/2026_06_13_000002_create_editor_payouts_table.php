<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editor_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editor_id')->constrained('editors')->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->string('status')->default('paid'); // 'paid'
            $table->string('bank_receipt')->nullable(); // path to the uploaded proof of transfer
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editor_payouts');
    }
};
