<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbrExpense extends Model
{
    use HasFactory;
       // Define the fillable fields
       protected $fillable = [
        'fbr_tax_id',
        'expense','expenseType' , 'expenseFor'
    ];

    // Define the relationship with the FbrTax model
    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class);
    }
}
