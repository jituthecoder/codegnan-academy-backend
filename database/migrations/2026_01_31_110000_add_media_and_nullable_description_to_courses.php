<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // new media columns (description made nullable in the original migration)
            $table->string('feature_image')->nullable()->after('thumbnail');
            $table->string('video')->nullable()->after('feature_image');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->text('description')->nullable(false)->change();
            $table->dropColumn(['feature_image', 'video']);
        });
    }
};