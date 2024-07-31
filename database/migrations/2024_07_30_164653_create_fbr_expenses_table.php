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
        Schema::create('fbr_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fbr_tax_id');
            $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');
            // Additional fields can be added here
            $table->integer('expense')->nullable();
            $table->string('expenseType')->nullable();
            $table->string('expenseFor')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fbr_expenses');
    }
};
