
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Book Details</h2>
        <p class="text-muted mb-0">
            View complete information about this book.
        </p>
    </div>

    <a href="{{ route('books.index') }}"
       class="btn btn-outline-success px-3">
        Back to Books
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header py-3"
         style="background-color: #14532D; color: white;">
        <h5 class="mb-0 fw-semibold">Book Information</h5>
    </div>

    <div class="card-body p-4">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-4">

                <tr>
                    <th style="width: 30%;">Title</th>
                    <td class="fw-semibold">{{ $book->title }}</td>
                </tr>

                <tr>
                    <th>Author</th>
                    <td>{{ $book->author }}</td>
                </tr>

                <tr>
                    <th>ISBN</th>
                    <td>{{ $book->isbn }}</td>
                </tr>

                <tr>
                    <th>Category</th>
                    <td>
                        <span class="badge rounded-pill"
                              style="background-color: #DCFCE7; color: #14532D;">
                            {{ $book->category ?? 'N/A' }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Available Copies</th>
                    <td>
                        <span class="badge rounded-pill bg-success">
                            {{ $book->copies_available }}
                        </span>
                    </td>
                </tr>

            </table>
        </div>

        <a href="{{ route('books.edit', $book->id) }}"
           class="btn btn-success px-4">
            Edit Book
        </a>

    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header py-3"
         style="background-color: #14532D; color: white;">
        <h5 class="mb-0 fw-semibold">Borrowing History</h5>
    </div>

    <div class="card-body p-4">

        @if ($book->borrowings->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="py-3">Borrower</th>
                            <th class="py-3">Borrowed Date</th>
                            <th class="py-3">Due Date</th>
                            <th class="py-3">Returned Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($book->borrowings as $borrowing)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $borrowing->borrower_name }}
                                </td>

                                <td>
                                    {{ $borrowing->borrowed_at->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $borrowing->due_date->format('M d, Y') }}
                                </td>

                                <td>
                                    @if ($borrowing->returned_at)
                                        <span class="badge rounded-pill bg-success">
                                            {{ $borrowing->returned_at->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark">
                                            Not yet returned
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="text-center py-4">
                <h6 class="text-muted mb-1">No Borrowing History</h6>
                <p class="text-muted mb-0">
                    No borrowing records are available for this book.
                </p>
            </div>
        @endif

    </div>
</div>

@endsection
