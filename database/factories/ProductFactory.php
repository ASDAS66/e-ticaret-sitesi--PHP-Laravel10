<?php

namespace Database\Factories;
use App\Models\Product;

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
        $categoryIds = [1, 2, 3, 4, 5, 6, 7, 8, 9];
        $sizeList = ['XS', 'S', 'M', 'L', 'XXL'];
        $colors = ['Beyaz', 'Siyah', 'Kahverengi', 'Mor'];

        $colorText = $colors[array_rand($colors)];
        $size = $sizeList[array_rand($sizeList)];
        $categoryId = $categoryIds[array_rand($categoryIds)];

        return [
            'name' => $colorText . ' ' . $size . ' Ürün',
            'category_id' => $categoryId,
            'short_text' => $categoryId . ' idli ürün',
            'price' => $this->faker->numberBetween(10, 500),
            'size' => $size,
            'color' => $colorText,
            'qty' => $this->faker->numberBetween(1, 100), // qty için rastgele değer
            'status' => '1',
            'content' => $this->faker->sentence() // Dinamik içerik
        ];
    }
}
