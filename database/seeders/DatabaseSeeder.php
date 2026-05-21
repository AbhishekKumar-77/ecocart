<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'EcoCart Administrator',
            'email' => 'admin@ecocart.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Seller
        $seller = User::create([
            'name' => 'GreenLife EcoStore',
            'email' => 'seller@ecocart.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        // 3. Create Customer
        User::create([
            'name' => 'Abhishek Kumar',
            'email' => 'customer@ecocart.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'exp' => 75, // starts close to level 2 to easily test level up!
            'eco_points' => 75,
        ]);

        // 4. Create Products
        $products = [
            [
                'name' => 'Premium Organic Bamboo Water Bottle',
                'price' => 19.99,
                'description' => 'A beautiful, reusable water bottle handcrafted from 100% natural, organic bamboo. Completely BPA-free, double-walled for insulation, and features a vacuum seal. Highly biodegradable and carries an extremely low carbon footprint.',
                'carbon_level' => 'low',
                'carbon_value' => 0.45,
                'stock' => 45,
                'image_path' => null
            ],
            [
                'name' => 'Reusable Organic Cotton Tote Bag (Pack of 3)',
                'price' => 12.50,
                'description' => 'A pack of 3 heavy-duty, reusable shopping tote bags made from 100% certified organic cotton. Machine-washable, exceptionally strong, and ideal for eliminating single-use plastic grocery bags.',
                'carbon_level' => 'low',
                'carbon_value' => 0.15,
                'stock' => 120,
                'image_path' => null
            ],
            [
                'name' => 'Recycled Ocean Plastic Adventure Backpack',
                'price' => 59.99,
                'description' => 'A rugged, weather-resistant outdoor backpack manufactured completely from 40 recycled ocean plastic water bottles. Includes dedicated laptop sleeve, breathable straps, and hidden safety pockets.',
                'carbon_level' => 'medium',
                'carbon_value' => 2.80,
                'stock' => 25,
                'image_path' => null
            ],
            [
                'name' => 'EcoPulse Solar-Powered 20,000mAh Powerbank',
                'price' => 34.99,
                'description' => 'High-capacity backup battery charger fitted with high-efficiency monocrystalline solar panels. Charges under direct sunlight so you can harvest renewable solar energy on the go.',
                'carbon_level' => 'medium',
                'carbon_value' => 4.10,
                'stock' => 30,
                'image_path' => null
            ],
            [
                'name' => 'Heavy Duty Tri-Ply Stainless Steel Cookware Set',
                'price' => 129.99,
                'description' => 'Professional-grade 5-piece tri-ply clad stainless steel pots and pans. Built to last a lifetime, reducing continuous replacement needs. Note: Steel processing features high initial manufacturing emissions.',
                'carbon_level' => 'high',
                'carbon_value' => 14.50,
                'stock' => 15,
                'image_path' => null
            ],
            [
                'name' => 'Industrial Plastic Heavy Storage Containers (Pair)',
                'price' => 24.50,
                'description' => 'Extra-large heavy-duty industrial grade plastic utility totes. Durable for warehouse or garage organizing. High petroleum plastic utilization results in a larger carbon footprint level.',
                'carbon_level' => 'high',
                'carbon_value' => 11.20,
                'stock' => 10,
                'image_path' => null
            ]
        ];

        foreach ($products as $prod) {
            $seller->products()->create($prod);
        }
    }
}
