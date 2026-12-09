@extends('layouts.app')
@section('title')
    {{ "Edit comment - ".ucwords($book->title)." - " }}
@endsection
@section('content')
    <div class="col-lg-4">
        <h1>Change my rate</h1>
        <h2 class="text-capitalize">{{ $book->title }}</h2>
        @if($book->author)
            <p class="text-capitalize"> {{$book->author->name}} </p>
        @endif

    <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
    @csrf
    @method('PUT')

    @include('errors')
          <div class="form-group"> 
            <label for="comment">Comment</label> 
            <textarea class="form-control" id='comment' name='comment' placeholder="comment">{{ old('comment', $review->comment) }}</textarea>
        </div>

            <div class="form-group"> 
            <div> 
                <button type="submit" class="btn btn-primary">Save</button>
            </div> 
        </div>
</form>  
    </div>  


  @endsection