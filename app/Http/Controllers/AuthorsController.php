<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Models\Author;

class AuthorsController extends Controller
{
    public function index()
    {
        $authors = Author::orderBy('name')->get();

        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(StoreAuthorRequest $request)
    {
        Author::create([
            'name' => mb_strtolower($request->input('name')),
            'resume' => $request->input('resume'),
            'birth' => $request->input('date'),
            'urlImage' => $request->input('urlImage'),
        ]);

        return redirect()->route('books.create')->with('message', 'New Author!!!');
    }

    public function show(Author $author)
    {
        $books = $author->books()->with(['author', 'category'])->get()->sortBy('title');

        return view('authors.show', compact('author', 'books'));
    }
}
