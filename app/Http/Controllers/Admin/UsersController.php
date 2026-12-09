<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $books = $user->books()->with(['author', 'category'])->get();

        return view('admin.users.show', compact('user', 'books'));
    }
}
