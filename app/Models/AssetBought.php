<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetBought extends Model
{
    use HasFactory;
    protected $table = 'assets_bought';


    protected $fillable = [
        'fbr_tax_id', 'asset_type', 'purchase_amount', 'area', 'location',
        'tax_paid_on_purchase', 'registration_number', 'make', 'model',
        'quantity', 'details'
    ];

    // Define the relationship to FbrTax
    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class);
    }
}
