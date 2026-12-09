<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Review;

class ReviewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $book = $review->book()->with('author')->firstOrFail();

        return view('admin.reviews.edit', compact('review', 'book'));
    }

    public function update(UpdateReviewRequest $request, Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $review->update(['comment' => $request->input('comment')]);

        return redirect()->route('admin.books.show', $review->book_id)->with('message', 'Avis Modifié');
    }
}
