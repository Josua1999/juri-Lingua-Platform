<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique(); // JL-20260612-XXXX
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('editors')->nullOnDelete();
            $table->string('service_type', 30); // proofreading, english_editing, humbot, plagiarism
            $table->string('speed_tier', 20); // standard, fast, super_fast
            $table->string('language_style', 10)->default('american'); // american, british
            $table->string('scope', 25)->default('full'); // full, exclude_references
            $table->unsignedInteger('word_count');
            $table->unsignedInteger('price_per_word'); // in Rupiah
            $table->unsignedBigInteger('total_price'); // in Rupiah
            $table->string('status', 25)->default('draft');
            // draft, pending_payment, finding_editor, editing, quality_review, completed, cancelled
            $table->dateTime('deadline_at');
            $table->text('notes')->nullable();
            $table->string('edited_document_path')->nullable(); // Path to edited result in vault
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('editor_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
