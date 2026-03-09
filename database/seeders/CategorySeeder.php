<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // For Sale
            ['name' => 'Apartment for Sale', 'slug' => 'apartment-for-sale', 'type' => 'sale', 'icon' => '🏢', 'description' => 'Buy apartments in Nepal'],
            ['name' => 'House for Sale', 'slug' => 'house-for-sale', 'type' => 'sale', 'icon' => '🏠', 'description' => 'Buy houses in Nepal'],
            ['name' => 'Land for Sale', 'slug' => 'land-for-sale', 'type' => 'sale', 'icon' => '🌱', 'description' => 'Buy land and plots in Nepal'],
            ['name' => 'Commercial Building for Sale', 'slug' => 'commercial-building-for-sale', 'type' => 'sale', 'icon' => '🏗️', 'description' => 'Commercial properties for sale'],
            ['name' => 'Business & Shop for Sale', 'slug' => 'business-shop-for-sale', 'type' => 'commercial', 'icon' => '🏪', 'description' => 'Businesses and shops for sale'],
            // For Rent
            ['name' => 'Flat for Rent', 'slug' => 'flat-for-rent', 'type' => 'rent', 'icon' => '🏘️', 'description' => 'Rent flats in Nepal'],
            ['name' => 'House for Rent', 'slug' => 'house-for-rent', 'type' => 'rent', 'icon' => '🏡', 'description' => 'Rent houses in Nepal'],
            ['name' => 'Land for Rent', 'slug' => 'land-for-rent', 'type' => 'rent', 'icon' => '🌾', 'description' => 'Rent land in Nepal'],
            ['name' => 'Office Space for Rent', 'slug' => 'office-for-rent', 'type' => 'rent', 'icon' => '🏢', 'description' => 'Rent office spaces in Nepal'],
            ['name' => 'Shop / Shutter for Rent', 'slug' => 'shop-shutter-for-rent', 'type' => 'rent', 'icon' => '🏬', 'description' => 'Rent shops and shutters'],
            ['name' => 'Flatmates & Paying Guests', 'slug' => 'flatmates-paying-guests', 'type' => 'rent', 'icon' => '👥', 'description' => 'Find flatmates and PG accommodations'],
        ];

        foreach ($categories as $index => $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['sort_order' => $index + 1]));
        }
    }
}