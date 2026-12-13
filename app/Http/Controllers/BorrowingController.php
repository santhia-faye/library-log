<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    // Show the borrowing form
    public function create()
    {
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    // Save a new borrowing record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'nullable|string|max:255',
            'borrowed_at' => 'required|date',
            'due_date' => 'required|date|after:today',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::where('id', $validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No available copies of this book.',
                ]);
            }

            $book->decrement('copies_available');

            Borrowing::create($validated);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    // Display all borrowing records
    public function index(Request $request)
{
    $status = $request->query('status', 'all');

    $query = Borrowing::with('book');

    if ($status === 'borrowed') {
        $query->whereNull('returned_at')
            ->whereDate('due_date', '>=', today());
    } elseif ($status === 'overdue') {
        $query->whereNull('returned_at')
            ->whereDate('due_date', '<', today());
    } elseif ($status === 'returned') {
        $query->whereNotNull('returned_at');
    } else {
        $status = 'all';
    }

    $borrowings = $query->latest()->get();

    return view('borrowings.index', compact('borrowings', 'status'));
}

    // Return a borrowed book
    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::where('id', $borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                throw ValidationException::withMessages([
                    'return' => 'This book has already been returned.',
                ]);
            }

            $book = Book::where('id', $borrowing->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing->update([
                'returned_at' => today(),
            ]);

            $book->increment('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
