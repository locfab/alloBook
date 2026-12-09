<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $books = $request->user()->books()->with(['author', 'category'])->get()->sortBy('title');

        return view('admin.books.index', compact('books'));
    }

    public function show(Book $book)
    {
        $book->load(['author', 'category']);

        return view('admin.books.show', compact('book'));
    }
}
