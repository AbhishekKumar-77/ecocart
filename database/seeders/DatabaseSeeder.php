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
        User::firstOrCreate(
            ['email' => 'admin@ecocart.com'],
            [
                'name' => 'EcoCart Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Create Seller
        $seller = User::firstOrCreate(
            ['email' => 'seller@ecocart.com'],
            [
                'name' => 'GreenLife EcoStore',
                'password' => Hash::make('password'),
                'role' => 'seller',
            ]
        );

        // 3. Create Customer
        User::firstOrCreate(
            ['email' => 'customer@ecocart.com'],
            [
                'name' => 'Abhishek Kumar',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'exp' => 75, // starts close to level 2 to easily test level up!
                'eco_points' => 75,
            ]
        );

        // 4. Create Products
        $products = [
            [
                'name' => 'Premium Organic Bamboo Water Bottle',
                'price' => 19.99,
                'description' => 'A beautiful, reusable water bottle handcrafted from 100% natural, organic bamboo. Completely BPA-free, double-walled for insulation, and features a vacuum seal. Highly biodegradable and carries an extremely low carbon footprint.',
                'carbon_level' => 'low',
                'carbon_value' => 0.45,
                'stock' => 45,
                'image_path' => 'uploads/products/1779314519_6a0e2f5718e45.png'
            ],
            [
                'name' => 'Reusable Organic Cotton Tote Bag (Pack of 3)',
                'price' => 12.50,
                'description' => 'A pack of 3 heavy-duty, reusable shopping tote bags made from 100% certified organic cotton. Machine-washable, exceptionally strong, and ideal for eliminating single-use plastic grocery bags.',
                'carbon_level' => 'low',
                'carbon_value' => 0.15,
                'stock' => 120,
                'image_path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Recycled Ocean Plastic Adventure Backpack',
                'price' => 59.99,
                'description' => 'A rugged, weather-resistant outdoor backpack manufactured completely from 40 recycled ocean plastic water bottles. Includes dedicated laptop sleeve, breathable straps, and hidden safety pockets.',
                'carbon_level' => 'medium',
                'carbon_value' => 2.80,
                'stock' => 25,
                'image_path' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'EcoPulse Solar-Powered 20,000mAh Powerbank',
                'price' => 34.99,
                'description' => 'High-capacity backup battery charger fitted with high-efficiency monocrystalline solar panels. Charges under direct sunlight so you can harvest renewable solar energy on the go.',
                'carbon_level' => 'medium',
                'carbon_value' => 4.10,
                'stock' => 30,
                'image_path' => 'https://images.unsplash.com/photo-1620288627223-53302f4e8c74?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Heavy Duty Tri-Ply Stainless Steel Cookware Set',
                'price' => 129.99,
                'description' => 'Professional-grade 5-piece tri-ply clad stainless steel pots and pans. Built to last a lifetime, reducing continuous replacement needs. Note: Steel processing features high initial manufacturing emissions.',
                'carbon_level' => 'high',
                'carbon_value' => 14.50,
                'stock' => 15,
                'image_path' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Industrial Plastic Heavy Storage Containers (Pair)',
                'price' => 24.50,
                'description' => 'Extra-large heavy-duty industrial grade plastic utility totes. Durable for warehouse or garage organizing. High petroleum plastic utilization results in a larger carbon footprint level.',
                'carbon_level' => 'high',
                'carbon_value' => 11.20,
                'stock' => 10,
                'image_path' => 'https://images.unsplash.com/photo-1607344645866-009c320c5ab8?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Smart Eco-Thermostat Energy Controller',
                'price' => 89.99,
                'description' => 'Intelligent smart thermostat that learns your heating and cooling schedules, reducing household electricity carbon emissions by up to 23%. Dynamic energy tracking and eco-mode integration.',
                'carbon_level' => 'low',
                'carbon_value' => 0.85,
                'stock' => 20,
                'image_path' => 'https://images.unsplash.com/photo-1545259741-2ea3ebf61fa3?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Biodegradable Wheat-Straw Phone Case',
                'price' => 18.00,
                'description' => 'A protective phone case crafted from flexible, biodegradable wheat straw fiber. It breaks down in home compost within 6 months while providing excellent drop protection and a sleek speckled texture.',
                'carbon_level' => 'low',
                'carbon_value' => 0.12,
                'stock' => 80,
                'image_path' => 'https://images.unsplash.com/photo-1522338242992-e1a54906a8da?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'name' => 'Handcrafted Bamboo Mechanical Keyboard',
                'price' => 95.00,
                'description' => 'A premium mechanical keyboard featuring a natural, handcrafted bamboo wooden shell. Fitted with brown tactile switches, long-life rechargeable battery, and green ambient backlight keys.',
                'carbon_level' => 'low',
                'carbon_value' => 0.60,
                'stock' => 12,
                'image_path' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80'
            ]
        ];

        foreach ($products as $prod) {
            $seller->products()->firstOrCreate(
                ['name' => $prod['name']],
                $prod
            );
        }
    }
}
