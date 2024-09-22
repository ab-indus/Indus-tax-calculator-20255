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
        Schema::create('assets_bought', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('fbr_tax_id');  // Foreign key from fbr_taxes table
        $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');  // Foreign relationship
        
        // Common fields for all assets
        $table->enum('asset_type', [
            'Real Estate', 'Motor Cycle/Cars', 'Gold', 'Precious Processions', 
            'Non Business Investments', 'Non Business Equipment', 'Non Business Animals',
            'Household Effects', 'Personal Items', 'Other Assets', 'Assets in Others Name',
            'Assets Outside Pakistan'
        ]);
        $table->decimal('purchase_amount', 15, 2)->nullable();
        
        // Fields specific to Real Estate
        $table->string('area')->nullable();
        $table->string('location')->nullable();
        $table->decimal('tax_paid_on_purchase', 15, 2)->nullable();
        
        // Fields specific to Motor Cycle/Cars
        $table->string('registration_number')->nullable();
        $table->string('make')->nullable();
        $table->string('model')->nullable();
        
        // Fields specific to Gold
        $table->string('quantity')->nullable();
        
        // Fields for other asset types (details field)
        $table->text('details')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets_bought');
    }
};
