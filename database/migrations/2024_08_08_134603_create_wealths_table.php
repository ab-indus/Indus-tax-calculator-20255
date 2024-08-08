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
        Schema::create('wealths', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_inflow', 15, 2)->nullable();
            $table->decimal('expenses', 15, 2)->nullable();
            $table->decimal('funds_from_family_friends', 15, 2)->nullable();
            $table->decimal('funds_from_family_friends_abroad', 15, 2)->nullable();
            $table->decimal('tax_withheld', 15, 2)->nullable();

            $table->decimal('assets_bought_this_year', 15, 2)->nullable();
            $table->decimal('assets_sold_this_year', 15, 2)->nullable();
            $table->decimal('previous_assets_total', 15, 2)->nullable();
            $table->decimal('total_assets_now', 15, 2)->nullable();
            $table->decimal('assets_increase', 15, 2)->nullable();
            $table->decimal('assets_decrease', 15, 2)->nullable();

            $table->decimal('cash_at_hand_now', 15, 2)->nullable();
            $table->decimal('previous_cash_balance', 15, 2)->nullable();
            $table->decimal('increase_in_cash', 15, 2)->nullable();
            $table->decimal('decrease_in_cash', 15, 2)->nullable();

            $table->decimal('bank_accounts_balance_now', 15, 2)->nullable();
            $table->decimal('previous_bank_accounts_balance', 15, 2)->nullable();
            $table->decimal('increase_in_balance', 15, 2)->nullable();
            $table->decimal('decrease_in_balance', 15, 2)->nullable();

            // setp 2

            $table->decimal('income_source_salary', 15, 2)->nullable();
            $table->decimal('income_source_pension', 15, 2)->nullable();
            $table->decimal('income_source_business_net', 15, 2)->nullable();
            $table->decimal('income_source_commissions_net', 15, 2)->nullable();
            $table->decimal('income_source_freelance_net', 15, 2)->nullable();
            $table->decimal('income_source_rental_income', 15, 2)->nullable();
            $table->decimal('income_source_capital_gains', 15, 2)->nullable();
            $table->decimal('income_source_profit_on_debt', 15, 2)->nullable();
            $table->decimal('income_source_funds_from_overseas_friends_family', 15, 2)->nullable();

            $table->decimal('total_inflow2', 15, 2)->nullable();
            $table->decimal('taxes_withheld2', 15, 2)->nullable();

            // setp 4

            $table->decimal('cash_hand4', 15, 2)->nullable();
            $table->decimal('previous_cash_balance4', 15, 2)->nullable();
            $table->decimal('difference4', 15, 2)->nullable();
            $table->decimal('increase_in_cash4', 15, 2)->nullable();
            $table->decimal('decrease_in_cash4', 15, 2)->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wealths');
    }
};
