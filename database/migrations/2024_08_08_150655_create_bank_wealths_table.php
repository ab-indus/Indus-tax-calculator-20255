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
        Schema::create('bank_wealths', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('wealth_id')->constrained()->onDelete('cascade');
            $table->foreignId('wealth_id')->constrained('wealths')->onDelete('cascade'); // Foreign key to wealths table
            $table->string('bank');
            $table->string('address')->nullable();
            $table->string('account_no')->nullable();
            $table->decimal('starting_balance', 15, 2)->nullable();
            $table->decimal('ending_balance', 15, 2)->nullable();
            $table->decimal('decrease', 15, 2)->nullable();
            $table->decimal('increase', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_wealths');
    }
};
