<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankWealth extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'wealth_id',
        'bank',
        'address',
        'account_no',
        'starting_balance',
        'ending_balance',
        'decrease',
        'increase',
    ];

    public function wealth()
    {
        return $this->belongsTo(Wealth::class);
    }
}
