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
                'media/product1.svg',
                'media/product2.svg',
                'media/product3.svg',
                'media/product4.svg',
                'media/product5.svg',
                'media/product6.svg',
                'media/product7.svg',
                'media/product8.svg',
                'media/product9.svg',
                'media/product10.svg',
                'media/product11.svg',
                'media/product12.svg',
                'media/product13.svg',
                'media/product14.svg',
                'media/product15.svg',
                'media/product16.svg',
                'media/product17.svg',
                'media/product18.svg',
                'media/product19.svg',
                'media/product20.svg',
                'media/product21.svg',
                'media/product22.svg',
                'media/product23.svg',
                'media/product24.svg',
                'media/product25.svg',
                'media/product26.svg',
                'media/product27.svg',
                'media/product28.svg',
                'media/product29.svg',
                'media/product30.svg',
                'media/product31.svg',
                'media/product32.svg',
                'media/product33.svg',
                'media/product34.svg',
                'media/product35.svg',
                'media/product36.svg',
                'media/product37.svg',
                'media/product38.svg',
                'media/product39.svg',
                'media/product40.svg',
            ]),
        ];
    }
}
