<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('total_price', 8, 2);
            $table->decimal('discount_applied', 8, 2)->default(0.00);
            $table->decimal('net_price', 8, 2);
            $table->string('status')->default('pending'); // pending, processing, shipped, delivered, cancelled
            $table->integer('exp_gained')->default(0);
            $table->decimal('carbon_saved', 8, 2)->default(0.00); // total kg CO2e saved vs standard high baseline
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
