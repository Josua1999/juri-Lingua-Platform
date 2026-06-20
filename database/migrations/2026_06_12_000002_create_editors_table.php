<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('specializations')->nullable(); // ["proofreading","english_editing"]
            $table->boolean('is_available')->default(true);
            $table->unsignedSmallInteger('max_concurrent_orders')->default(3);
            $table->unsignedSmallInteger('current_order_count')->default(0);
            $table->timestamps();

            $table->unique('user_id');
            $table->index('is_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editors');
    }
};
