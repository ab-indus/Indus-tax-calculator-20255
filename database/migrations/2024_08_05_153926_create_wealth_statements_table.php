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
        Schema::create('wealth_statements', function (Blueprint $table) {
            $table->id();
            $table->string('property_type')->nullable();
            $table->integer('agricultural_number')->nullable();
            $table->string('agricultural_address')->nullable();
            $table->string('agricultural_area')->nullable();
            $table->integer('commercial_number')->nullable();
            $table->string('commercial_address')->nullable();
            $table->string('commercial_area')->nullable();
            $table->integer('business_number')->nullable();
            $table->string('business_name')->nullable();
            $table->integer('equipment_number')->nullable();
            $table->integer('animal_number')->nullable();
            $table->integer('investment_number')->nullable();
            $table->string('investment_iban')->nullable();
            $table->text('investment_details')->nullable();
            $table->integer('debt_number')->nullable();
            $table->string('debt_cnic')->nullable();
            $table->text('debt_details')->nullable();
            $table->integer('motor_vehicles_number')->nullable();
            $table->string('motor_vehicles_registration')->nullable();
            $table->string('motor_vehicles_details')->nullable();
            $table->integer('precious_possessions_number')->nullable();
            $table->integer('household_effect_number')->nullable();
            $table->integer('personal_items_number')->nullable();
            $table->integer('cash_non_business_number')->nullable();
            $table->integer('any_other_assets_number')->nullable();
            $table->text('any_other_assets_details')->nullable();
            $table->integer('assets_in_others_name_number')->nullable();
            $table->text('assets_in_others_name_details')->nullable();
            $table->integer('assets_outside_pakistan_number')->nullable();
            $table->text('assets_outside_pakistan_details')->nullable();
            $table->integer('foreign_company_capital_number')->nullable();
            $table->string('foreign_company_name')->nullable();
            $table->string('foreign_company_country')->nullable();
            $table->string('foreign_company_reg_number')->nullable();
            $table->date('foreign_company_incorporation_date')->nullable();
            $table->integer('foreign_company_share_percentage')->nullable();
            $table->integer('foreign_company_income_declared')->nullable();
            $table->string('foreign_company_tax_year')->nullable();
            $table->integer('credit_non_business_number')->nullable();
            $table->string('credit_non_business_cnic')->nullable();
            $table->text('credit_non_business_details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wealth_statements');
    }
};
