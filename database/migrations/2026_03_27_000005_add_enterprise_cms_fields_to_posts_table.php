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
            $table->string('subtitle')->nullable()->after('title');
            $table->string('featured_image_alt')->nullable()->after('featured_image');
            $table->string('featured_image_caption')->nullable()->after('featured_image_alt');
            $table->string('video_url')->nullable()->after('featured_image_caption');
            $table->string('author_avatar')->nullable()->after('author_role');
            $table->text('author_bio')->nullable()->after('author_avatar');
            $table->string('author_twitter')->nullable()->after('author_bio');
            $table->string('author_linkedin')->nullable()->after('author_twitter');
            $table->string('robots_meta')->default('index, follow')->after('canonical_url');
            $table->string('schema_type')->default('BlogPosting')->after('robots_meta');
            $table->string('twitter_card_type')->default('summary_large_image')->after('schema_type');
            $table->boolean('is_featured')->default(false)->after('is_published');
            $table->boolean('is_pinned')->default(false)->after('is_featured');
            $table->boolean('allow_comments')->default(true)->after('is_pinned');
            $table->boolean('table_of_contents')->default(true)->after('allow_comments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'featured_image_alt',
                'featured_image_caption',
                'video_url',
                'author_avatar',
                'author_bio',
                'author_twitter',
                'author_linkedin',
                'robots_meta',
                'schema_type',
                'twitter_card_type',
                'is_featured',
                'is_pinned',
                'allow_comments',
                'table_of_contents',
            ]);
        });
    }
};
