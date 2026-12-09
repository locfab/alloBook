<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Mark;
use App\Models\Review;
use Illuminate\Http\Request;

/** Add / remove a book to / from the authenticated user's list (with its empty review and mark). */
class BookUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function add(Request $request, Book $book)
    {
        $user = $request->user();

        $user->books()->syncWithoutDetaching([$book->id]);
        Review::firstOrCreate(['user_id' => $user->id, 'book_id' => $book->id]);
        Mark::firstOrCreate(['user_id' => $user->id, 'book_id' => $book->id]);

        return redirect()->route('admin.books.show', $book);
    }

    public function remove(Request $request, Book $book)
    {
        $user = $request->user();

        $user->books()->detach([$book->id]);
        $user->reviews()->where('book_id', $book->id)->delete();
        $user->marks()->where('book_id', $book->id)->delete();

        return redirect()->route('admin.books.show', $book);
    }
}
