<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Mark> */
class MarkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'user_id' => User::factory(),
            'mark' => fake()->numberBetween(1, 5),
        ];
    }
}
