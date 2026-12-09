<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMarkRequest;
use App\Models\Mark;

class MarksController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit(Mark $mark)
    {
        abort_unless($mark->user_id === auth()->id(), 403);

        $book = $mark->book()->with('author')->firstOrFail();
        $options = [0 => 'default', 1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'];

        return view('admin.marks.edit', compact('mark', 'options', 'book'));
    }

    public function update(UpdateMarkRequest $request, Mark $mark)
    {
        abort_unless($mark->user_id === auth()->id(), 403);

        $mark->update(['mark' => (int) $request->input('mark')]);

        return redirect()->route('admin.books.show', $mark->book_id)->with('message', 'Note Modifiée');
    }
}
