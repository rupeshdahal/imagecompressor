<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Files are now processed in the browser and file names are never collected.
 * Overwrite any file names stored by the old server-side tools.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('compression_reports')
            ->where('original_name', '!=', 'not-stored')
            ->update(['original_name' => 'not-stored']);
    }

    public function down(): void
    {
        // Irreversible by design: the original file names are gone.
    }
};
