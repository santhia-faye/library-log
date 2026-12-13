<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as Faker;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $faker = Faker::create();

        return [
            'title' => $faker->sentence(3),
            'author' => $faker->name(),
            'isbn' => $faker->unique()->numerify('#############'),
            'category' => $faker->randomElement([
                'Programming',
                'Networking',
                'Database',
                'Web Development',
                'Information Technology',
            ]),
            'copies_available' => $faker->numberBetween(1, 10),
        ];
    }
}
