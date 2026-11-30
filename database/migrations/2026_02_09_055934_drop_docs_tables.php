<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('doc_revisions');
        Schema::dropIfExists('doc_pages');
        Schema::dropIfExists('doc_categories');
        Schema::dropIfExists('doc_versions');
        Schema::dropIfExists('doc_projects');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse for "cleanup" drop
    }
};
