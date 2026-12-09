@extends('layouts.app')
@section('title')
    {{ "Authors"." - " }}
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Authors</h1>
                <div class="col-md-12">
                    @forelse($authors as $author)
                        <h2>
                            <a href="{{ route('authors.show', $author->id) }}" class="text-capitalize">{{ $author->name }}</a>
                        </h2>
                    @empty
                        <p>No Author</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
