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
        Schema::create('recurring_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');

            $table->string('status')->default('active');
            $table->string('interval_unit')->default('month');
            $table->unsignedInteger('interval_count')->default(1);
            $table->date('next_run_date');
            $table->date('last_run_date')->nullable();
            $table->unsignedInteger('due_days')->default(14);

            $table->string('currency_code', 3)->default('USD');
            $table->unsignedBigInteger('tax_cents')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'next_run_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_invoices');
    }
};
