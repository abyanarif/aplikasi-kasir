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
        Schema::create('cash_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();
            $table->integer('opening_cash'); // starting change drawer money
            $table->integer('system_expected_cash')->default(0); // opening_cash + total sales revenue generated during the shift
            $table->integer('actual_physical_cash')->nullable(); // input by cashier ONLY at shift closure
            $table->integer('discrepancy')->nullable(); // actual_physical_cash - system_expected_cash
            $table->enum('status', ['open', 'close'])->default('open');
            $table->text('notes')->nullable(); // discrepancy explanations
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_shifts');
    }
};
