<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WealthStatement extends Model
{
    use HasFactory;
    protected $fillable = [
        'property_type',
        'agricultural_number',
        'agricultural_address',
        'agricultural_area',
        'commercial_number',
        'commercial_address',
        'commercial_area',
        'business_number',
        'business_name',
        'equipment_number',
        'animal_number',
        'investment_number',
        'investment_iban',
        'investment_details',
        'debt_number',
        'debt_cnic',
        'debt_details',
        'motor_vehicles_number',
        'motor_vehicles_registration',
        'motor_vehicles_details',
        'precious_possessions_number',
        'household_effect_number',
        'personal_items_number',
        'cash_non_business_number',
        'any_other_assets_number',
        'any_other_assets_details',
        'assets_in_others_name_number',
        'assets_in_others_name_details',
        'assets_outside_pakistan_number',
        'assets_outside_pakistan_details',
        'foreign_company_capital_number',
        'foreign_company_name',
        'foreign_company_country',
        'foreign_company_reg_number',
        'foreign_company_incorporation_date',
        'foreign_company_share_percentage',
        'foreign_company_income_declared',
        'foreign_company_tax_year',
        'credit_non_business_number',
        'credit_non_business_cnic',
        'credit_non_business_details',
    ];
}
