<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSold extends Model
{
    use HasFactory;
    protected $table = 'assets_sold';

    protected $fillable = [
        'fbr_tax_id',
        'sold_asset_type',
        'purchase_amount_sold',
        'sale_price_sold',
        'tax_paid_on_sold',
        'tax_paid_on_sale_sold',
        'location_sold',
        'registration_number_sold',
        'make_sold',
        'model_sold',
        'quantity_sold',
        'details_sold',
        'area_sold',
    ];


    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class, 'fbr_tax_id');
    }
}
