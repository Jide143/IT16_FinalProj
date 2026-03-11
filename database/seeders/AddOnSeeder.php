<?php

namespace Database\Seeders;

use App\Models\AddOn;
use Illuminate\Database\Seeder;

class AddOnSeeder extends Seeder
{
    public function run(): void
    {
        $addOns = [
            [
                'name' => 'Extra Pillow',
                'description' => 'Comfortable extra pillow for additional comfort',
                'price' => 150.00,
                'icon' => 'fas fa-pillow',
                'category' => 'bedding',
                'is_active' => true,
            ],
            [
                'name' => 'Extra Blanket',
                'description' => 'Warm and cozy extra blanket',
                'price' => 200.00,
                'icon' => 'fas fa-blanket',
                'category' => 'bedding',
                'is_active' => true,
            ],
            [
                'name' => 'Beach Towel Set',
                'description' => 'Premium beach towel set for beach activities',
                'price' => 250.00,
                'icon' => 'fas fa-water',
                'category' => 'bedding',
                'is_active' => true,
            ],
            [
                'name' => 'Crib/Baby Bed',
                'description' => 'Portable crib for infants and toddlers',
                'price' => 500.00,
                'icon' => 'fas fa-baby',
                'category' => 'furnishing',
                'is_active' => true,
            ],
            [
                'name' => 'Rollaway Bed',
                'description' => 'Extra bed for additional guests',
                'price' => 800.00,
                'icon' => 'fas fa-bed',
                'category' => 'furnishing',
                'is_active' => true,
            ],
            [
                'name' => 'WiFi Booster',
                'description' => 'WiFi signal booster for better connectivity',
                'price' => 300.00,
                'icon' => 'fas fa-wifi',
                'category' => 'amenities',
                'is_active' => true,
            ],
            [
                'name' => 'Late Checkout (2 Hours)',
                'description' => 'Extend checkout time by 2 hours',
                'price' => 400.00,
                'icon' => 'fas fa-clock',
                'category' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Room Upgrade',
                'description' => 'Upgrade to a premium room type',
                'price' => 1500.00,
                'icon' => 'fas fa-crown',
                'category' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Breakfast Buffet',
                'description' => 'Complimentary breakfast for the entire stay',
                'price' => 600.00,
                'icon' => 'fas fa-utensils',
                'category' => 'food',
                'is_active' => true,
            ],
            [
                'name' => 'Airport Transfer',
                'description' => 'Round-trip airport transportation',
                'price' => 1200.00,
                'icon' => 'fas fa-car',
                'category' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($addOns as $addOn) {
            AddOn::create($addOn);
        }
    }
}
