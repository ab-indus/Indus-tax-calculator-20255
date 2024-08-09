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
        Schema::create('cash_fbrs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fbr_tax_id');
            $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');
            
            // Add the fields
            $table->decimal('cash_hand_now', 15, 2)->nullable();
            $table->decimal('previous_cash_balance', 15, 2)->nullable();
            $table->decimal('difference', 15, 2)->nullable();
            $table->decimal('increase_in_cash', 15, 2)->nullable();
            $table->decimal('decrease_in_cash', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_fbrs');
    }
};
