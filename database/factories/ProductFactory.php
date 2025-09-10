<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'name' => $this->faker->words(3, true), // contoh: "Laptop Gaming Pro"
            'description' => $this->faker->sentence(10), // contoh deskripsi singkat
            'price' => $this->faker->randomFloat(2, 10000, 1000000), // harga antara 10rb - 1jt
            'stock' => $this->faker->numberBetween(1, 100), // stok antara 1 - 100
            'category_id' => $this->faker->numberBetween(1, 4), // hanya 1-4
        ];
    }
}
