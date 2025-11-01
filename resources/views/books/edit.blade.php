@extends('books.layout')

@section('content')
<h3 class="mb-3">Edit Book</h3>
<form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf 
    @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Genre</label>
        <input type="text" name="genre" value="{{ $book->genre }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Year Published</label>
        <input type="number" name="year_published" value="{{ $book->year_published }}" class="form-control" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection