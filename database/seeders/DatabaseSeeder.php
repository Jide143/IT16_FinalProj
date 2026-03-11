<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@kostal.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '09123456789',
            'address' => 'Kostal Beach Resort',
        ]);

        // Create Staff User
        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@kostal.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'status' => 'active',
            'phone' => '09987654321',
            'address' => 'Kostal Beach Resort',
        ]);

        // Create Room Types
        $roomTypes = [
            [
                'name' => 'Single',
                'description' => 'Single bedroom room with one bed',
                'capacity' => 1,
                'price_per_night' => 1500,
                'extra_person_rate' => 500,
                'status' => 'active',
            ],
            [
                'name' => 'Double',
                'description' => 'Double bedroom room with queen size bed',
                'capacity' => 2,
                'price_per_night' => 2500,
                'extra_person_rate' => 500,
                'status' => 'active',
            ],
            [
                'name' => 'Family',
                'description' => 'Family room with multiple beds',
                'capacity' => 4,
                'price_per_night' => 4500,
                'extra_person_rate' => 500,
                'status' => 'active',
            ],
            [
                'name' => 'Kubo',
                'description' => 'Traditional beach kubo (beachfront)',
                'capacity' => 3,
                'price_per_night' => 3500,
                'extra_person_rate' => 500,
                'status' => 'active',
            ],
        ];

        foreach ($roomTypes as $type) {
            RoomType::create($type);
        }

        // Create Rooms
        $rooms = [
            ['room_number' => '101', 'room_type_id' => 1, 'floor' => 1, 'status' => 'available'],
            ['room_number' => '102', 'room_type_id' => 1, 'floor' => 1, 'status' => 'available'],
            ['room_number' => '103', 'room_type_id' => 2, 'floor' => 1, 'status' => 'available'],
            ['room_number' => '104', 'room_type_id' => 2, 'floor' => 1, 'status' => 'available'],
            ['room_number' => '201', 'room_type_id' => 3, 'floor' => 2, 'status' => 'available'],
            ['room_number' => '202', 'room_type_id' => 3, 'floor' => 2, 'status' => 'available'],
            ['room_number' => '301', 'room_type_id' => 4, 'floor' => 1, 'status' => 'available'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }

        // Create Menu Items
        $menuItems = [
            // Filipino Meals
            ['name' => 'Adobo', 'category' => 'Filipino meals', 'price' => 250, 'status' => 'available'],
            ['name' => 'Sinigang', 'category' => 'Filipino meals', 'price' => 280, 'status' => 'available'],
            ['name' => 'Fried Chicken', 'category' => 'Filipino meals', 'price' => 200, 'status' => 'available'],
            
            // Seafood
            ['name' => 'Grilled Fish', 'category' => 'Seafood', 'price' => 350, 'status' => 'available'],
            ['name' => 'Garlic Shrimp', 'category' => 'Seafood', 'price' => 400, 'status' => 'available'],
            ['name' => 'Sinigang na Hipon', 'category' => 'Seafood', 'price' => 380, 'status' => 'available'],
            
            // Grilled
            ['name' => 'Grilled Liempo', 'category' => 'Grilled meals', 'price' => 320, 'status' => 'available'],
            ['name' => 'Barbecue Chicken', 'category' => 'Grilled meals', 'price' => 280, 'status' => 'available'],
            
            // Snacks
            ['name' => 'Lumpia', 'category' => 'Snacks', 'price' => 80, 'status' => 'available'],
            ['name' => 'Tatsuta', 'category' => 'Snacks', 'price' => 100, 'status' => 'available'],
            
            // Drinks
            ['name' => 'Iced Tea', 'category' => 'Drinks', 'price' => 50, 'status' => 'available'],
            ['name' => 'Fresh Juice', 'category' => 'Drinks', 'price' => 80, 'status' => 'available'],
            ['name' => 'Beer', 'category' => 'Drinks', 'price' => 120, 'status' => 'available'],
            
            // Group Meals
            ['name' => '5-Person Bundle', 'category' => 'Group meals', 'price' => 1500, 'status' => 'available'],
            ['name' => '10-Person Bundle', 'category' => 'Group meals', 'price' => 2800, 'status' => 'available'],
            
            // Buffet
            ['name' => 'Seafood Buffet', 'category' => 'Buffet', 'price' => 600, 'status' => 'available'],
            ['name' => 'Mixed Grill Buffet', 'category' => 'Buffet', 'price' => 550, 'status' => 'available'],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}
