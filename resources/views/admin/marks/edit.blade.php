@extends('layouts.app')
@section('title')
    {{ "Edit Mark - ".ucwords($book->title)." - " }}
@endsection
@section('content')
    <div class="col-lg-4">
        <h1>Change my rate</h1>
        <h2 class="text-capitalize">{{ $book->title }}</h2>
        @if($book->author)
            <p class="text-capitalize"> {{$book->author->name}}</p>
        @endif

        <form method="POST" action="{{ route('admin.marks.update', $mark) }}">
        @csrf
        @method('PUT')

        @include('errors')

        <div class="form-group">
            <label for="mark">Mark</label>
            <select class="form-control" id="mark" name="mark">
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(old('mark', $mark->mark) == $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

            <div class="form-group"> 
            <div class="col-md-6 col-md-offset-4"> 
                <button type="submit" class="btn btn-default">Save</button>
            </div> 
        </div>
    </form>  
    </div>  



      @endsection