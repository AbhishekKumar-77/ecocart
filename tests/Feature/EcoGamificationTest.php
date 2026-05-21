<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcoGamificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that buying products with carbon footprint awards correct EXP.
     */
    public function test_checkout_awards_correct_exp_based_on_product_carbon_levels(): void
    {
        // 1. Create a customer and seller
        $seller = User::create([
            'name' => 'Seller Active',
            'email' => 'seller@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);

        $customer = User::create([
            'name' => 'Customer Green',
            'email' => 'customer@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'exp' => 0,
        ]);

        // 2. Create products with different carbon levels
        $lowProduct = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Low Carbon Straws',
            'price' => 5.00,
            'description' => 'Bamboo straws',
            'carbon_level' => 'low', // awards +30 EXP
            'carbon_value' => 0.10,
            'stock' => 10,
        ]);

        $mediumProduct = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Medium Carbon Bag',
            'price' => 15.00,
            'description' => 'Recycled polyester bag',
            'carbon_level' => 'medium', // awards +15 EXP
            'carbon_value' => 3.50,
            'stock' => 10,
        ]);

        // 3. Add both to session cart and act as logged in customer
        $this->actingAs($customer);

        $cart = [
            $lowProduct->id => [
                'name' => $lowProduct->name,
                'price' => $lowProduct->price,
                'quantity' => 1,
                'carbon_level' => $lowProduct->carbon_level,
                'carbon_value' => $lowProduct->carbon_value,
                'image_path' => null,
            ],
            $mediumProduct->id => [
                'name' => $mediumProduct->name,
                'price' => $mediumProduct->price,
                'quantity' => 1,
                'carbon_level' => $mediumProduct->carbon_level,
                'carbon_value' => $mediumProduct->carbon_value,
                'image_path' => null,
            ]
        ];

        session(['cart' => $cart]);

        // 4. Place order
        $response = $this->post(route('checkout.store'));

        // 5. Assertions
        $response->assertRedirect();
        
        // Refresh customer model from database
        $customer->refresh();

        // 1 * 30 EXP + 1 * 15 EXP = 45 EXP total
        $this->assertEquals(45, $customer->exp);
        $this->assertEquals(45, $customer->eco_points);
        $this->assertEquals(1, $customer->level); // still level 1 (needs 100 EXP to level 2)
    }

    /**
     * Test that customer levels up and generates a reward coupon when EXP milestones are reached.
     */
    public function test_customer_levels_up_and_gets_coupon_when_milestone_exp_is_reached(): void
    {
        $seller = User::create([
            'name' => 'Seller Test',
            'email' => 'seller@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);

        // Customer starts at 90 EXP, close to leveling up!
        $customer = User::create([
            'name' => 'Customer Elite',
            'email' => 'customer@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'exp' => 90,
            'eco_points' => 90,
        ]);

        $lowProduct = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Zero-Emission Cup',
            'price' => 10.00,
            'description' => 'Ceramic cup',
            'carbon_level' => 'low', // awards +30 EXP
            'carbon_value' => 0.20,
            'stock' => 5,
        ]);

        $this->actingAs($customer);

        // Add 1 low product to cart
        $cart = [
            $lowProduct->id => [
                'name' => $lowProduct->name,
                'price' => $lowProduct->price,
                'quantity' => 1,
                'carbon_level' => $lowProduct->carbon_level,
                'carbon_value' => $lowProduct->carbon_value,
                'image_path' => null,
            ]
        ];

        session(['cart' => $cart]);

        // Place order
        $response = $this->post(route('checkout.store'));

        $response->assertRedirect();
        
        $customer->refresh();

        // 90 + 30 = 120 EXP. Level = floor(120/100) + 1 = 2
        $this->assertEquals(120, $customer->exp);
        $this->assertEquals(2, $customer->level);
        $this->assertEquals('Green Beginner 🌿', $customer->badge);

        // Assert coupon was automatically created in the database for the customer
        $coupon = Coupon::where('user_id', $customer->id)->first();
        $this->assertNotNull($coupon);
        $this->assertEquals(10, $coupon->discount_percent); // Level 2 coupon is 10%
        $this->assertFalse($coupon->is_used);
        
        // Assert the level up modal info is stored in session
        $this->assertTrue(session()->has('level_up'));
    }
}
