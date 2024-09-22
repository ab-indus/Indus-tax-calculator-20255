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
        Schema::create('assets_sold', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('fbr_tax_id');  // Foreign key from fbr_taxes table
            $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');  // Foreign relationship

            $table->enum('sold_asset_type', [
                'Real Estate', 
                'Motorcycle /Car', 
                'Gold', 
                'Precious Possessions', 
                'Non-Business Investment', 
                'Non-Business Equipment', 
                'Non-Business Animal', 
                'House Hold Effect', 
                'Personal Items', 
                'Other Assets', 
                'Assets in Others Name', 
                'Assets outside Pakistan'
            ]);

            $table->decimal('purchase_amount_sold', 15, 2)->nullable(); // Purchase amount
            $table->decimal('sale_price_sold', 15, 2)->nullable(); // Sale price
            $table->decimal('tax_paid_on_sold', 15, 2)->nullable(); // Tax paid on sale
            $table->decimal('tax_paid_on_sale_sold', 15, 2)->nullable(); // Tax paid on sale

            $table->string('location_sold')->nullable(); // Location or address for real estate
            $table->string('registration_number_sold')->nullable(); // Registration for vehicles
            $table->string('make_sold')->nullable(); // Make for vehicles
            $table->string('model_sold')->nullable(); // Model for vehicles
            $table->string('quantity_sold')->nullable(); // Quantity for assets like gold
            $table->string('details_sold')->nullable(); // Additional details for assets
            $table->string('area_sold')->nullable(); // Area for real estate
            $table->timestamps(); // Timestamps for created_at and updated_at

            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets_sold');
    }
};
