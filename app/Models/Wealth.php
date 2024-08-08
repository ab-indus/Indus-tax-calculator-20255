<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wealth extends Model
{
    use HasFactory;
    protected $fillable = [
        'total_inflow',
        'expenses',
        'funds_from_family_friends',
        'funds_from_family_friends_abroad',
        'tax_withheld',
        'assets_bought_this_year',
        'assets_sold_this_year',
        'previous_assets_total',
        'total_assets_now',
        'assets_increase',
        'assets_decrease',
        'cash_at_hand_now',
        'previous_cash_balance',
        'increase_in_cash',
        'decrease_in_cash',
        'bank_accounts_balance_now',
        'previous_bank_accounts_balance',
        'increase_in_balance',
        'decrease_in_balance',
        // setp 2
        'income_source_salary',
        'income_source_pension',
        'income_source_business_net',
        'income_source_commissions_net',
        'income_source_freelance_net',
        'income_source_rental_income',
        'income_source_capital_gains',
        'income_source_profit_on_debt',
        'income_source_funds_from_overseas_friends_family',
        'total_inflow2',
        'taxes_withheld2',
        // step 4
        'cash_hand4',
        'previous_cash_balance4',
        'difference4',
        'increase_in_cash4',
        'decrease_in_cash4',

    ];

    public function assets()
    {
        return $this->hasMany(AssetsWealth::class);
    }

    public function bank()
{
    return $this->hasMany(BankWealth::class);
}
}
