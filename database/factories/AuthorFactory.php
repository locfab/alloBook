<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Author> */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => mb_strtolower(fake()->name()),
            'resume' => fake()->paragraph(),
            'birth' => fake()->date('Y-m-d', '1990-01-01'),
            'urlImage' => 'https://picsum.photos/seed/'.fake()->unique()->numberBetween(1, 10000).'/300/400',
        ];
    }
}
