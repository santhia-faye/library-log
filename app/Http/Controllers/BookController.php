<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Display all books
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    // Show the Add Book form
    public function create()
    {
        return view('books.create');
    }

    // Save a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'category' => 'nullable|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    // Display a specific book
    public function show(Book $book)
    {
        $book->load('borrowings');

        return view('books.show', compact('book'));
    }

    // Show the Edit Book form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update an existing book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,' . $book->id,
            'category' => 'nullable|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    // Delete a book
    
public function destroy(Book $book)
{
    // Check if the book has unreturned borrowings
    $hasUnreturnedBorrowings = $book->borrowings()
        ->whereNull('returned_at')
        ->exists();

    if ($hasUnreturnedBorrowings) {
        return redirect()
            ->route('books.index')
            ->with('error', 'This book cannot be deleted because it has unreturned borrowings.');
    }

    // Check if any borrowing records still reference the book
    if ($book->borrowings()->exists()) {
        return redirect()
            ->route('books.index')
            ->with('error', 'This book has borrowing history and cannot be deleted.');
    }

    $book->delete();

    return redirect()
        ->route('books.index')
        ->with('success', 'Book deleted successfully!');
}
}