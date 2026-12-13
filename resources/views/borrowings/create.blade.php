
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Borrow a Book</h2>
    <p class="text-muted mb-0">
        Record a new book borrowing transaction.
    </p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold">Select Book</label>

                <select name="book_id" class="form-select" required>
                    <option value="">Choose a book</option>

                    @foreach ($books as $book)
                        <option value="{{ $book->id }}"
                            {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }}
                            ({{ $book->copies_available }} available)
                        </option>
                    @endforeach
                </select>

                @if ($books->isEmpty())
                    <small class="text-danger">
                        No books are currently available for borrowing.
                    </small>
                @endif

                @error('book_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Borrower's Name</label>

                <input
                    type="text"
                    name="borrower_name"
                    class="form-control"
                    placeholder="Enter borrower's full name"
                    value="{{ old('borrower_name') }}"
                    required
                >

                @error('borrower_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Borrower's ID Number</label>

                <input
                    type="text"
                    name="borrower_id_number"
                    class="form-control"
                    placeholder="Enter borrower's ID number"
                    value="{{ old('borrower_id_number') }}"
                >

                @error('borrower_id_number')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Borrowed Date</label>

                <input
                    type="date"
                    name="borrowed_at"
                    class="form-control"
                    value="{{ old('borrowed_at', now()->toDateString()) }}"
                    required
                >

                @error('borrowed_at')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Due Date</label>

                <input
                    type="date"
                    name="due_date"
                    class="form-control"
                    value="{{ old('due_date') }}"
                    min="{{ now()->addDay()->toDateString() }}"
                    required
                >

                @error('due_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <small class="text-muted">
                    The due date must be at least one day after today.
                </small>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-success px-4"
                    {{ $books->isEmpty() ? 'disabled' : '' }}>
                    Save Borrowing
                </button>

                <a href="{{ route('books.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

