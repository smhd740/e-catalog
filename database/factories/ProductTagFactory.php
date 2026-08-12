<?php

namespace Database\Factories;

use App\Models\Product_tag;
use App\Models\Product;
use App\Models\Tags;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product_tag>
 */
class ProductTagFactory extends Factory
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
            'product_id' => Product::inRandomOrder()->value('id'),
            'tag_id' =>Tags::inRandomOrder()->value('id'),
        ];
    }
}
