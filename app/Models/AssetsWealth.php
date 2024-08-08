<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetsWealth extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'wealth_id',
        'name',
        'start_amount',
        'end_amount',
        'increase',
        'decrease',
        'bought_this_year',
        'sold_this_year',
    ];

    // Define the relationship to the Wealth model
    public function wealth()
    {
        return $this->belongsTo(Wealth::class);
    }
}
