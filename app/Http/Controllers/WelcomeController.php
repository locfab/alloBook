<?php

namespace App\Http\Controllers;

use App\Models\Book;

class WelcomeController extends Controller
{
    public function __invoke()
    {
        $books = Book::with('author')->get();

        // Top 5 by average mark (only rated books), 5 most recently published.
        $booksMoys = $books
            ->map(fn (Book $book) => [$book, Book::moyBookMark($book->id)])
            ->filter(fn (array $pair) => $pair[1] > 0 && $pair[1] <= 5)
            ->sortByDesc(fn (array $pair) => $pair[1])
            ->map(fn (array $pair) => $pair[0])
            ->take(5);

        $booksdates = $books
            ->filter(fn (Book $book) => $book->publish)
            ->sortByDesc('publish')
            ->take(5);

        return view('welcome', compact('booksMoys', 'booksdates'));
    }
}
