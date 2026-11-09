<?php

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'path' => $this->faker->unique()->randomElement([
                'media/product1.png',
                'media/product2.png',
                'media/product3.png',
                'media/product4.png',
                'media/product5.png',
                'media/product6.png',
                'media/product7.png',
                'media/product8.png',
                'media/product9.png',
                'media/product10.png',
                'media/product11.png',
                'media/product12.png',
                'media/product13.png',
                'media/product14.png',
                'media/product15.png',
                'media/product16.png',
                'media/product17.png',
                'media/product18.png',
                'media/product19.png',
                'media/product20.png',
                'media/product21.png',
                'media/product22.png',
                'media/product23.png',
                'media/product24.png',
                'media/product25.png',
                'media/product26.png',
                'media/product27.png',
                'media/product28.png',
                'media/product29.png',
                'media/product30.png',
                'media/product31.png',
                'media/product32.png',
                'media/product33.png',
                'media/product34.png',
                'media/product35.png',
                'media/product36.png',
                'media/product37.png',
                'media/product38.png',
                'media/product39.png',
                'media/product40.png',
            ]),
        ];
    }
}
