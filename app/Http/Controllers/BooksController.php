<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class BooksController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'category'])->get()->sortBy('title');

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->pluck('name', 'id')->map(fn ($name) => ucwords($name));
        $categories = Category::orderBy('category')->pluck('category', 'id')->map(fn ($name) => ucwords($name));

        return view('books.create', compact('authors', 'categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $book = Book::create([
            'title' => mb_strtolower($request->input('title')),
            'synopsis' => $request->input('synopsis'),
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
            'publish' => $request->input('date'),
            'urlImage' => $request->input('urlImage'),
        ]);

        $route = Auth::check() ? 'admin.books.show' : 'books.show';

        return redirect()->route($route, $book)->with('message', 'New Book!!!');
    }

    public function show(Book $book)
    {
        $book->load(['author', 'category']);

        return view('books.show', compact('book'));
    }
}
