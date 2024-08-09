<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashFbr extends Model
{
    use HasFactory;

    protected $fillable = [
        'fbr_tax_id',
        'cash_hand_now',
        'previous_cash_balance',
        'difference',
        'increase_in_cash',
        'decrease_in_cash',
    ];

    // Define the relationship with the FbrTax model
    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class, 'fbr_tax_id');
    }
}
