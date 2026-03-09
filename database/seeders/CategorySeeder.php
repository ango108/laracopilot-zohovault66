<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Apartment for Sale', 'slug' => 'apartment-for-sale', 'type' => 'sale', 'icon' => '🏢', 'description' => 'Buy apartments in Nepal', 'sort_order' => 1],
            ['name' => 'House for Sale', 'slug' => 'house-for-sale', 'type' => 'sale', 'icon' => '🏠', 'description' => 'Buy houses in Nepal', 'sort_order' => 2],
            ['name' => 'Land for Sale', 'slug' => 'land-for-sale', 'type' => 'sale', 'icon' => '🌱', 'description' => 'Buy land and plots in Nepal', 'sort_order' => 3],
            ['name' => 'Commercial Building for Sale', 'slug' => 'commercial-building-for-sale', 'type' => 'sale', 'icon' => '🏗️', 'description' => 'Commercial properties for sale', 'sort_order' => 4],
            ['name' => 'Business & Shop for Sale', 'slug' => 'business-shop-for-sale', 'type' => 'commercial', 'icon' => '🏪', 'description' => 'Businesses and shops for sale', 'sort_order' => 5],
            ['name' => 'Flat for Rent', 'slug' => 'flat-for-rent', 'type' => 'rent', 'icon' => '🏘️', 'description' => 'Rent flats in Nepal', 'sort_order' => 6],
            ['name' => 'House for Rent', 'slug' => 'house-for-rent', 'type' => 'rent', 'icon' => '🏡', 'description' => 'Rent houses in Nepal', 'sort_order' => 7],
            ['name' => 'Land for Rent', 'slug' => 'land-for-rent', 'type' => 'rent', 'icon' => '🌾', 'description' => 'Rent land in Nepal', 'sort_order' => 8],
            ['name' => 'Office Space for Rent', 'slug' => 'office-for-rent', 'type' => 'rent', 'icon' => '🏢', 'description' => 'Rent office spaces in Nepal', 'sort_order' => 9],
            ['name' => 'Shop / Shutter for Rent', 'slug' => 'shop-shutter-for-rent', 'type' => 'rent', 'icon' => '🏬', 'description' => 'Rent shops and shutters', 'sort_order' => 10],
            ['name' => 'Flatmates & Paying Guests', 'slug' => 'flatmates-paying-guests', 'type' => 'rent', 'icon' => '👥', 'description' => 'Find flatmates and PG accommodations', 'sort_order' => 11],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}