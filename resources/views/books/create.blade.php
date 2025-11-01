@extends('books.layout')

@section('content')
<h3 class="mb-3">Add New Book</h3>
<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Genre</label>
        <input type="text" name="genre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Year Published</label>
        <input type="number" name="year_published" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection