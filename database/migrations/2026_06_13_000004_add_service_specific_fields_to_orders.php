<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Plagiarism specific fields
            $table->unsignedTinyInteger('initial_similarity_score')->nullable()->after('field_of_study');
            $table->unsignedTinyInteger('final_similarity_score')->nullable()->after('initial_similarity_score');
            $table->string('plagiarism_report_path')->nullable()->after('final_similarity_score');

            // Humbot specific fields
            $table->string('client_ai_screenshot_path')->nullable()->after('plagiarism_report_path');
            $table->string('ai_certificate_path')->nullable()->after('client_ai_screenshot_path');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'initial_similarity_score',
                'final_similarity_score',
                'plagiarism_report_path',
                'client_ai_screenshot_path',
                'ai_certificate_path'
            ]);
        });
    }
};
