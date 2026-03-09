<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'price', 'location', 'district',
        'category_id', 'seller_id', 'status', 'is_featured', 'is_negotiable',
        'bidding_enabled', 'bedrooms', 'bathrooms', 'area_sq_ft', 'floor',
        'facing', 'road_access', 'contact_name', 'contact_phone', 'latitude', 'longitude'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_negotiable' => 'boolean',
        'bidding_enabled' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function images()
    {
        return $this->hasMany(ListingImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ListingImage::class)->where('is_primary', true);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}