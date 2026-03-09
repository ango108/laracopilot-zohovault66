<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    protected $fillable = ['listing_id', 'buyer_id', 'amount', 'message', 'status', 'seller_note'];

    protected $casts = ['amount' => 'decimal:2'];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}