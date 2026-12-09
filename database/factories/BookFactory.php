<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Book> */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => mb_strtolower(fake()->unique()->sentence(3, true)),
            'synopsis' => fake()->paragraph(4),
            'publish' => fake()->date('Y-m-d', 'now'),
            'urlImage' => 'https://picsum.photos/seed/'.fake()->unique()->numberBetween(1, 10000).'/310/440',
            'author_id' => Author::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
