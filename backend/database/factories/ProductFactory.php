<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'description' => fake()->sentence(5),
            'price' => fake()->randomFloat(2, 10, 1000),
            'category_id' => Category::factory(),
            'in_stock' => fake()->boolean(80), // 80% товаров в наличии
            'rating' => fake()->randomFloat(1, 0, 5),
        ];
    }
}
