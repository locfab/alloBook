<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_lists_top_rated_and_recent_books(): void
    {
        $book = Book::factory()->create(['title' => 'the great test']);
        Mark::factory()->create(['book_id' => $book->id, 'mark' => 5]);

        $this->get('/')->assertOk()->assertSee('the great test');
    }

    public function test_books_index_lists_books(): void
    {
        Book::factory()->create(['title' => 'dune']);
        Book::factory()->create(['title' => 'emma']);

        $this->get('/books')->assertOk()->assertSee('dune')->assertSee('emma');
    }

    public function test_book_and_author_pages_are_displayed(): void
    {
        $book = Book::factory()->create(['title' => 'dune']);

        $this->get('/books/'.$book->id)->assertOk()->assertSee('dune');
        $this->get('/authors')->assertOk();
        $this->get('/authors/'.$book->author_id)->assertOk();
        $this->get('/users')->assertOk();
        $this->get('/books/9999')->assertNotFound();
    }

    public function test_book_can_be_created(): void
    {
        $author = Author::factory()->create();
        $category = Category::factory()->create();

        $response = $this->post('/books', [
            'title' => 'My New Book',
            'author_id' => $author->id,
            'category_id' => $category->id,
            'synopsis' => 'A long enough synopsis.',
            'date' => '2020-05-17',
            'urlImage' => 'https://example.com/cover.png',
        ]);

        $book = Book::firstOrFail();
        $response->assertRedirect(route('books.show', $book));
        $this->assertSame('my new book', $book->title);
    }

    public function test_book_creation_is_validated(): void
    {
        $this->from('/books/create')->post('/books', ['title' => ''])
            ->assertRedirect('/books/create')
            ->assertSessionHasErrors(['title', 'author_id', 'category_id', 'synopsis', 'date', 'urlImage']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_create_form_is_displayed_with_authors_and_categories(): void
    {
        Author::factory()->create(['name' => 'jane doe']);
        Category::factory()->create(['category' => 'poetry']);

        $this->get('/books/create')->assertOk()->assertSee('Jane Doe')->assertSee('Poetry');
    }

    public function test_authenticated_user_manages_personal_list_mark_and_review(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($user)->get('/bookuser/add/'.$book->id)->assertRedirect(route('admin.books.show', $book));
        $this->assertTrue($user->books()->whereKey($book->id)->exists());
        $mark = Mark::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(0, $mark->mark);

        $this->actingAs($user)->get('/admin/books')->assertOk();
        $this->actingAs($user)->get('/admin/books/'.$book->id)->assertOk();
        $this->actingAs($user)->get('/admin/marks/'.$mark->id.'/edit')->assertOk();
        $this->actingAs($user)->put('/admin/marks/'.$mark->id, ['mark' => 4])->assertRedirect();
        $this->assertSame(4, $mark->fresh()->mark);

        $review = $user->reviews()->firstOrFail();
        $this->actingAs($user)->get('/admin/reviews/'.$review->id.'/edit')->assertOk();
        $this->actingAs($user)->put('/admin/reviews/'.$review->id, ['comment' => 'Really good one'])->assertRedirect();
        $this->assertSame('Really good one', $review->fresh()->comment);

        $this->actingAs($user)->get('/bookuser/remove/'.$book->id)->assertRedirect();
        $this->assertFalse($user->books()->whereKey($book->id)->exists());
        $this->assertDatabaseCount('marks', 0);
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_user_cannot_edit_someone_elses_mark(): void
    {
        $mark = Mark::factory()->create();

        $this->actingAs(User::factory()->create())->get('/admin/marks/'.$mark->id.'/edit')->assertForbidden();
    }
}
