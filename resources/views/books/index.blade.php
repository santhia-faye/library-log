
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Books Management</h2>
        <p class="text-muted mb-0">
            Manage and monitor the library's book collection.
        </p>
    </div>

    <a href="{{ route('books.create') }}"
       class="btn btn-success shadow-sm px-3">
        + Add New Book
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        @if ($books->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="py-3">Book Title</th>
                            <th class="py-3">Author</th>
                            <th class="py-3">Category</th>
                            <th class="py-3 text-center">Available Copies</th>
                            <th class="py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $book->title }}
                                </td>

                                <td>{{ $book->author }}</td>

                                <td>
                                    <span class="badge rounded-pill"
                                          style="background-color: #DCFCE7; color: #14532D;">
                                        {{ $book->category ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill bg-success">
                                        {{ $book->copies_available }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        <a href="{{ route('books.show', $book->id) }}"
                                           class="btn btn-outline-success btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('books.edit', $book->id) }}"
                                           class="btn btn-success btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this book?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="text-center py-5">
                <h5 class="text-muted">No Books Available</h5>
                <p class="text-muted mb-0">
                    Add your first book to the library collection.
                </p>
            </div>
        @endif

    </div>
</div>

@endsection
