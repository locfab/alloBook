@extends('layouts.app')
@section('title')
    {{ "Create new book"." - " }}
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <h1>Add book</h1>
                <div class="row">
                    <div class="col-lg-12">
                        <form method="POST" action="{{ route('books.store') }}">
                            @csrf
                            @include('errors')
                              <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}"> 
                                <label for="title">Title</label> 
                                <input type="text" class="form-control" id='title' name="title" value="{{ old('title') }}" placeholder="Title">
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="author_id">Author</label>
                                <select class="form-control" id="author_id" name="author_id" data-live-search="true">
                                    @foreach($authors as $id => $name)
                                        <option value="{{ $id }}" @selected(old('author_id') == $id)>{{ $name }}</option>
                                    @endforeach
                                </select>
                                <a href="{{route('authors.create')}}"> <button type="button" class="btn btn-primary btn-xs">Add author</button> </a>
                            </div>

                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select class="form-control" id="category_id" name="category_id" data-live-search="true">
                                    @foreach($categories as $id => $name)
                                        <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                              <div class="form-group{{ $errors->has('synopsis') ? ' has-error' : '' }}"> 
                                <label for="synopsis">Synopsis</label> 
                                <textarea class="form-control" id='synopsis' name='synopsis' placeholder="synopsis">{{ old('synopsis') }}</textarea>
                                @if ($errors->has('synopsis'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('synopsis') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group{{ $errors->has('date') ? ' has-error' : '' }}"> <!-- Date input -->
                                <label class="control-label" for="date">Date</label>
                                <input class="form-control" id="date" name="date" value="{{ old('date') }}" placeholder="YYYY/MM/DD" type="text"/>
                                @if ($errors->has('date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('date') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group{{ $errors->has('urlImage') ? ' has-error' : '' }}"> 
                                <label for="urlImage">Url Picture</label> 
                                <input class="form-control" id='urlImage' name='urlImage' value="{{ old('urlImage') }}" placeholder="http://...">
                                @if ($errors->has('urlImage'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('urlImage') }}</strong>
                                    </span>
                                @endif
                            </div>

                                <div class="form-group"> 
                                <div class="col-md-6"> 
                                    <button type="submit" class="btn btn-primary">Add Book</button>
                                </div> 
                            </div>  
                        </form>
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  
  @endsection