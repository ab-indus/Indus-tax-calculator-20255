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
        Schema::create('assets_wealths', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wealth_id')->constrained('wealths')->onDelete('cascade'); // Foreign key to wealths table
            $table->string('name');
            $table->decimal('start_amount', 15, 2)->nullable();
            $table->decimal('end_amount', 15, 2)->nullable();
            $table->decimal('increase', 15, 2)->nullable();
            $table->decimal('decrease', 15, 2)->nullable();
            $table->decimal('bought_this_year', 15, 2)->nullable();
            $table->decimal('sold_this_year', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets_wealths');
    }
};
