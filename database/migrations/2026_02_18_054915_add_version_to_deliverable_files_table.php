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
        Schema::table('deliverable_files', function (Blueprint $table) {
            $table->unsignedInteger('version')->default(1)->after('deliverable_id');

            $table->index(['deliverable_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliverable_files', function (Blueprint $table) {
            $table->dropIndex(['deliverable_id', 'version']);
            $table->dropColumn('version');
        });
    }
};
