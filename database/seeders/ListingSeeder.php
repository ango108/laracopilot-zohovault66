<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run()
    {
        $sellers = User::where('role', 'seller')->get();
        $categories = Category::all()->keyBy('slug');

        $listings = [
            ['title' => '3BHK Modern Apartment in Kathmandu', 'price' => 8500000, 'location' => 'Lazimpat, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'apartment-for-sale', 'bedrooms' => 3, 'bathrooms' => 2, 'area_sq_ft' => 1200, 'description' => 'Beautiful 3BHK apartment in prime Lazimpat area with modern amenities, parking, and 24hr security. Close to embassies and international schools.', 'bidding_enabled' => true],
            ['title' => 'Spacious House for Sale in Bhaktapur', 'price' => 12000000, 'location' => 'Suryabinayak, Bhaktapur', 'district' => 'Bhaktapur', 'category_slug' => 'house-for-sale', 'bedrooms' => 5, 'bathrooms' => 3, 'area_sq_ft' => 2800, 'description' => 'Traditional Newari style house with modern interior. Garden, garage, and rooftop. Near Suryabinayak temple.', 'bidding_enabled' => false],
            ['title' => '4 Ana Land Plot in Lalitpur', 'price' => 6000000, 'location' => 'Sanepa, Lalitpur', 'district' => 'Lalitpur', 'category_slug' => 'land-for-sale', 'area_sq_ft' => 1720, 'description' => 'Prime residential land in Sanepa. 4 Ana flat land with road access. Suitable for residential or commercial construction.', 'bidding_enabled' => true],
            ['title' => 'Commercial Building in Thamel', 'price' => 45000000, 'location' => 'Thamel, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'commercial-building-for-sale', 'area_sq_ft' => 5000, 'description' => 'Prime 5-storey commercial building in Thamel tourist hub. Currently generating rental income. Perfect investment.', 'bidding_enabled' => false],
            ['title' => 'Restaurant Business for Sale', 'price' => 3500000, 'location' => 'Durbar Marg, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'business-shop-for-sale', 'description' => 'Running restaurant with 50 seating capacity, all equipment included. Prime location, loyal customer base.', 'bidding_enabled' => true],
            ['title' => '2BHK Flat for Rent in Patan', 'price' => 25000, 'location' => 'Jawlakhel, Lalitpur', 'district' => 'Lalitpur', 'category_slug' => 'flat-for-rent', 'bedrooms' => 2, 'bathrooms' => 1, 'area_sq_ft' => 900, 'description' => 'Furnished 2BHK flat available for rent. Close to UN offices and international organizations. Parking available.', 'bidding_enabled' => false],
            ['title' => 'Independent House for Rent in Kirtipur', 'price' => 18000, 'location' => 'Kirtipur Municipality', 'district' => 'Kathmandu', 'category_slug' => 'house-for-rent', 'bedrooms' => 4, 'bathrooms' => 2, 'area_sq_ft' => 1800, 'description' => 'Traditional house for rent near TU campus. Ground + 2 floors, garden, terrace. Peaceful neighborhood.', 'bidding_enabled' => false],
            ['title' => 'Agricultural Land for Rent in Chitwan', 'price' => 8000, 'location' => 'Bharatpur, Chitwan', 'district' => 'Chitwan', 'category_slug' => 'land-for-rent', 'area_sq_ft' => 21780, 'description' => '5 Ropani fertile agricultural land near Narayani river. Suitable for farming and cultivation.', 'bidding_enabled' => false],
            ['title' => 'Modern Office Space in Naxal', 'price' => 45000, 'location' => 'Naxal, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'office-for-rent', 'area_sq_ft' => 1500, 'description' => 'Fully furnished office space with high-speed internet, conference room, and reception. 24hr power backup.', 'bidding_enabled' => false],
            ['title' => 'Shop for Rent in New Road', 'price' => 35000, 'location' => 'New Road, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'shop-shutter-for-rent', 'area_sq_ft' => 300, 'description' => 'Prime retail space in busy New Road market. Ground floor with high foot traffic. Suitable for all retail businesses.', 'bidding_enabled' => true],
            ['title' => 'Female Flatmate Wanted in Bouddha', 'price' => 7000, 'location' => 'Bouddha, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'flatmates-paying-guests', 'description' => 'Looking for a female flatmate for 3BHK apartment near Bouddhanath. Fully furnished room, all bills included. Safe and secure environment.', 'bidding_enabled' => false],
            ['title' => '2BHK Apartment for Sale in Pokhara', 'price' => 7500000, 'location' => 'Lakeside, Pokhara', 'district' => 'Kaski', 'category_slug' => 'apartment-for-sale', 'bedrooms' => 2, 'bathrooms' => 2, 'area_sq_ft' => 1100, 'description' => 'Lake view apartment in Lakeside Pokhara. Brand new construction with modern finish. Perfect for investment or holiday home.', 'bidding_enabled' => true],
        ];

        foreach ($listings as $i => $data) {
            $seller = $sellers->random();
            $category = $categories->get($data['category_slug']);
            if (!$category) continue;

            $title = $data['title'];
            $slug = Str::slug($title) . '-' . ($i + 1);

            Listing::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'slug' => $slug,
                'description' => $data['description'],
                'price' => $data['price'],
                'location' => $data['location'],
                'district' => $data['district'],
                'category_id' => $category->id,
                'seller_id' => $seller->id,
                'status' => 'approved',
                'is_negotiable' => true,
                'bidding_enabled' => $data['bidding_enabled'],
                'bedrooms' => $data['bedrooms'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'area_sq_ft' => $data['area_sq_ft'] ?? null,
                'contact_name' => $seller->name,
                'contact_phone' => $seller->phone,
            ]);
        }
    }
}