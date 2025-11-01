<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // READ (View Book List) and SEARCH
    public function index(Request $request)
    {
        $query = Book::query();
        
        // 5. Search Function: Users can search for books by title or author.
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        $books = $query->get(); // 2. View Book List: Displays a table of all saved books.
        return view('books.index', compact('books'));
    }

    // SHOW form to add a new book
    public function create()
    {
        return view('books.create');
    }

    // CREATE (1. Add Book Record)
    public function store(Request $request)
    {
        // 6. Validation: Input forms validate user entries.
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'genre' => 'required|max:255',
            'year_published' => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        Book::create($request->all());
        // 7. Notifications: Success messages appear after create.
        return redirect()->route('books.index')->with('success', 'Book Added Successfully!');
    }

    // SHOW form to edit a book
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // UPDATE (3. Edit Book Record)
    public function update(Request $request, Book $book)
    {
        // 6. Validation for update
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'genre' => 'required|max:255',
            'year_published' => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        $book->update($request->all());
        // 7. Notifications: Success messages appear after update.
        return redirect()->route('books.index')->with('success', 'Book Updated Successfully!');
    }

    // DELETE (4. Delete Book Record)
    public function destroy(Book $book)
    {
        $book->delete();
        // 7. Notifications: Success messages appear after delete.
        return redirect()->route('books.index')->with('success', 'Book Deleted Successfully!');
    }
}