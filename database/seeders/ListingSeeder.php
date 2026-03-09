<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = User::where('role', 'seller')->get();

        if ($sellers->isEmpty()) {
            $this->command->warn('No sellers found. Run UserSeeder first.');
            return;
        }

        $listings = [
            ['title' => '3BHK Modern Apartment in Kathmandu', 'price' => 8500000, 'location' => 'Lazimpat, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'apartment-for-sale', 'bedrooms' => 3, 'bathrooms' => 2, 'area_sq_ft' => 1200, 'description' => 'Beautiful 3BHK apartment in prime Lazimpat area with modern amenities, parking, and 24hr security. Close to embassies and international schools. The apartment features a spacious living room, modern kitchen, and balcony with mountain views.', 'bidding_enabled' => true, 'is_featured' => true],
            ['title' => 'Spacious House for Sale in Bhaktapur', 'price' => 12000000, 'location' => 'Suryabinayak, Bhaktapur', 'district' => 'Bhaktapur', 'category_slug' => 'house-for-sale', 'bedrooms' => 5, 'bathrooms' => 3, 'area_sq_ft' => 2800, 'description' => 'Traditional Newari style house with modern interior. Garden, garage, and rooftop. Near Suryabinayak temple. The house has been recently renovated with quality materials while preserving its cultural heritage.', 'bidding_enabled' => false, 'is_featured' => true],
            ['title' => '4 Ana Land Plot in Lalitpur', 'price' => 6000000, 'location' => 'Sanepa, Lalitpur', 'district' => 'Lalitpur', 'category_slug' => 'land-for-sale', 'area_sq_ft' => 1720, 'description' => 'Prime residential land in Sanepa. 4 Ana flat land with road access. Suitable for residential or commercial construction. The land has electricity, water, and sewage connections ready.', 'bidding_enabled' => true, 'is_featured' => true],
            ['title' => 'Commercial Building in Thamel', 'price' => 45000000, 'location' => 'Thamel, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'commercial-building-for-sale', 'area_sq_ft' => 5000, 'description' => 'Prime 5-storey commercial building in Thamel tourist hub. Currently generating rental income. Perfect investment opportunity. The building has modern electrical systems, fire safety measures, and elevator.', 'bidding_enabled' => false, 'is_featured' => false],
            ['title' => 'Restaurant Business for Sale', 'price' => 3500000, 'location' => 'Durbar Marg, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'business-shop-for-sale', 'description' => 'Running restaurant with 50 seating capacity, all equipment included. Prime location, loyal customer base. The restaurant has been operating for 5 years with steady revenue growth.', 'bidding_enabled' => true, 'is_featured' => false],
            ['title' => '2BHK Flat for Rent in Patan', 'price' => 25000, 'location' => 'Jawlakhel, Lalitpur', 'district' => 'Lalitpur', 'category_slug' => 'flat-for-rent', 'bedrooms' => 2, 'bathrooms' => 1, 'area_sq_ft' => 900, 'description' => 'Furnished 2BHK flat available for rent. Close to UN offices and international organizations. Parking available. The flat has quality furniture, modern kitchen appliances, and 24hr water supply.', 'bidding_enabled' => false, 'is_featured' => true],
            ['title' => 'Independent House for Rent in Kirtipur', 'price' => 18000, 'location' => 'Kirtipur Municipality', 'district' => 'Kathmandu', 'category_slug' => 'house-for-rent', 'bedrooms' => 4, 'bathrooms' => 2, 'area_sq_ft' => 1800, 'description' => 'Traditional house for rent near TU campus. Ground plus 2 floors, garden, terrace. Peaceful neighborhood perfect for families. Solar water heater and backup power included.', 'bidding_enabled' => false, 'is_featured' => false],
            ['title' => 'Agricultural Land for Rent in Chitwan', 'price' => 8000, 'location' => 'Bharatpur, Chitwan', 'district' => 'Chitwan', 'category_slug' => 'land-for-rent', 'area_sq_ft' => 21780, 'description' => '5 Ropani fertile agricultural land near Narayani river. Suitable for farming and cultivation. Irrigation facilities available. Currently used for paddy and wheat cultivation.', 'bidding_enabled' => false, 'is_featured' => false],
            ['title' => 'Modern Office Space in Naxal', 'price' => 45000, 'location' => 'Naxal, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'office-for-rent', 'area_sq_ft' => 1500, 'description' => 'Fully furnished office space with high-speed internet, conference room, and reception. 24hr power backup. Modern HVAC system, CCTV, and access control system installed.', 'bidding_enabled' => false, 'is_featured' => true],
            ['title' => 'Shop for Rent in New Road', 'price' => 35000, 'location' => 'New Road, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'shop-shutter-for-rent', 'area_sq_ft' => 300, 'description' => 'Prime retail space in busy New Road market. Ground floor with high foot traffic. Suitable for all retail businesses. Display windows and interior shelving already installed.', 'bidding_enabled' => true, 'is_featured' => false],
            ['title' => 'Female Flatmate Wanted in Bouddha', 'price' => 7000, 'location' => 'Bouddha, Kathmandu', 'district' => 'Kathmandu', 'category_slug' => 'flatmates-paying-guests', 'description' => 'Looking for a female flatmate for 3BHK apartment near Bouddhanath Stupa. Fully furnished room, all bills included. Safe and secure environment with CCTV. Close to cafes and restaurants.', 'bidding_enabled' => false, 'is_featured' => false],
            ['title' => '2BHK Apartment for Sale in Pokhara', 'price' => 7500000, 'location' => 'Lakeside, Pokhara', 'district' => 'Kaski', 'category_slug' => 'apartment-for-sale', 'bedrooms' => 2, 'bathrooms' => 2, 'area_sq_ft' => 1100, 'description' => 'Lake view apartment in Lakeside Pokhara. Brand new construction with modern finish. Perfect for investment or holiday home. Stunning views of Phewa Lake and Annapurna range from the balcony.', 'bidding_enabled' => true, 'is_featured' => true],
        ];

        foreach ($listings as $i => $data) {
            $seller = $sellers->random();
            $category = Category::where('slug', $data['category_slug'])->first();

            if (!$category) {
                $this->command->warn("Category not found: {$data['category_slug']}");
                continue;
            }

            $slug = Str::slug($data['title']) . '-' . ($i + 1);

            Listing::updateOrCreate(['slug' => $slug], [
                'title'           => $data['title'],
                'slug'            => $slug,
                'description'     => $data['description'],
                'price'           => $data['price'],
                'location'        => $data['location'],
                'district'        => $data['district'] ?? null,
                'category_id'     => $category->id,
                'seller_id'       => $seller->id,
                'status'          => 'approved',
                'is_featured'     => $data['is_featured'] ?? false,
                'is_negotiable'   => true,
                'bidding_enabled' => $data['bidding_enabled'] ?? false,
                'bedrooms'        => $data['bedrooms'] ?? null,
                'bathrooms'       => $data['bathrooms'] ?? null,
                'area_sq_ft'      => $data['area_sq_ft'] ?? null,
                'contact_name'    => $seller->name,
                'contact_phone'   => $seller->phone,
            ]);
        }

        $this->command->info('Listings seeded successfully.');
    }
}