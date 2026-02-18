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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedBigInteger('amount_cents');
            $table->string('currency_code', 3)->default('USD');
            $table->string('method')->default('manual');
            $table->string('reference')->nullable();
            $table->date('paid_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['invoice_id', 'paid_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
