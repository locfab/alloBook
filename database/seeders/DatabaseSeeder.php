<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Mark;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo dataset. Demo accounts (password: "password"):
 *   alice@example.com, bob@example.com, carol@example.com
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::factory()->create(['name' => 'alice', 'email' => 'alice@example.com']);
        $bob = User::factory()->create(['name' => 'bob', 'email' => 'bob@example.com']);
        $carol = User::factory()->create(['name' => 'carol', 'email' => 'carol@example.com']);
        $users = collect([$alice, $bob, $carol]);

        $categories = collect(['novel', 'science fiction', 'fantasy', 'thriller', 'history'])
            ->map(fn (string $name) => Category::create(['category' => $name]));

        $authors = Author::factory()->count(5)->create();

        $books = collect();
        foreach ($authors as $author) {
            $books = $books->merge(Book::factory()->count(2)->create([
                'author_id' => $author->id,
                'category_id' => $categories->random()->id,
            ]));
        }

        // Each user owns a few books, with a mark and (sometimes) a comment.
        foreach ($users as $user) {
            foreach ($books->random(5) as $book) {
                $user->books()->attach($book->id);
                Mark::create(['user_id' => $user->id, 'book_id' => $book->id, 'mark' => random_int(1, 5)]);
                Review::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'comment' => random_int(0, 1) ? fake()->sentence(8) : null,
                ]);
            }
        }

        // Friendships: alice <-> bob accepted, carol -> alice pending.
        $alice->befriend($bob);
        $bob->acceptFriendRequest($alice);
        $carol->befriend($alice);
    }
}
