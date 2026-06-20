<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('track_changes_path')->nullable()->after('edited_document_path');
            $table->string('clean_version_path')->nullable()->after('track_changes_path');
            $table->text('editor_notes')->nullable()->after('clean_version_path');
        });

        Schema::table('editors', function (Blueprint $table) {
            $table->json('fields_of_study')->nullable()->after('specializations');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['track_changes_path', 'clean_version_path', 'editor_notes']);
        });

        Schema::table('editors', function (Blueprint $table) {
            $table->dropColumn('fields_of_study');
        });
    }
};
