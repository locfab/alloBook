<?php

namespace App\Http\Controllers;

use App\Models\User;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $books = $user->books()->with(['author', 'category'])->get();

        return view('users.show', compact('user', 'books'));
    }
}
