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
            $table->string('category')->default('General')->after('slug');
            $table->text('topics')->nullable()->after('category');
            $table->string('author_name')->default('Admin Team')->after('topics');
            $table->string('author_role')->default('SEO Specialist')->after('author_name');
            $table->integer('reading_time')->default(3)->after('author_role');
            $table->string('status')->default('published')->after('is_published');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['category', 'topics', 'author_name', 'author_role', 'reading_time', 'status']);
        });
    }
};
