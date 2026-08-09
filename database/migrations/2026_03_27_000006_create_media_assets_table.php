<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('original_name');
            $table->string('file_path');
            $table->string('url');
            $table->string('mime_type')->default('image/jpeg');
            $table->string('extension')->default('jpg');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('dimensions')->nullable(); // e.g. "1200x630"
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->string('category')->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
