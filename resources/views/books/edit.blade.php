
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Edit Book</h2>
    <p class="text-muted mb-0">
        Update the information of this book in the library collection.
    </p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-semibold">Book Title</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter book title"
                    value="{{ old('title', $book->title) }}"
                    required
                >
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Author</label>
                <input
                    type="text"
                    name="author"
                    class="form-control"
                    placeholder="Enter author's name"
                    value="{{ old('author', $book->author) }}"
                    required
                >
                @error('author')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">ISBN</label>
                <input
                    type="text"
                    name="isbn"
                    class="form-control"
                    placeholder="Enter ISBN number"
                    value="{{ old('isbn', $book->isbn) }}"
                    required
                >
                @error('isbn')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Category</label>
                <input
                    type="text"
                    name="category"
                    class="form-control"
                    placeholder="e.g. Information Technology"
                    value="{{ old('category', $book->category) }}"
                >
                @error('category')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Available Copies</label>
                <input
                    type="number"
                    name="copies_available"
                    class="form-control"
                    placeholder="Enter number of copies"
                    value="{{ old('copies_available', $book->copies_available) }}"
                    min="0"
                    required
                >
                @error('copies_available')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    Update Book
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
