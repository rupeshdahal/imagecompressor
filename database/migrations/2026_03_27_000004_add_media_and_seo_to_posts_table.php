<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->after('author_role');
            $table->string('meta_title')->nullable()->after('meta_description');
            $table->string('meta_keywords')->nullable()->after('meta_title');
            $table->string('canonical_url')->nullable()->after('meta_keywords');
            $table->string('og_image')->nullable()->after('canonical_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['featured_image', 'meta_title', 'meta_keywords', 'canonical_url', 'og_image']);
        });
    }
};
