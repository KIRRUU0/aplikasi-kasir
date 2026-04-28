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
        $prefixes = ['Kopi', 'Susu', 'Biskuit', 'Sabun', 'Sampo', 'Pasta Gigi', 'Minyak Goreng', 'Beras', 'Gula', 'Garam', 'Teh', 'Roti', 'Indomie', 'Kecap', 'Saus'];
        $suffixes = ['Lokal', 'Premium', 'Sachet', 'Botol', 'Kemasan Besar', 'Spesial', 'Original', 'Varian Baru'];

        return [
            'sku' => $this->faker->unique()->bothify('SKU-####-????'),
            'name' => $this->faker->randomElement($prefixes) . ' ' . $this->faker->randomElement($suffixes) . ' ' . $this->faker->numberBetween(1, 100),
            'stock' => $this->faker->numberBetween(10, 100),
            'buy_price' => $this->faker->randomElement([5000, 10000, 15000, 25000, 50000]),
            'sell_price' => $this->faker->randomElement([7000, 12000, 20000, 30000, 60000]),
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}
