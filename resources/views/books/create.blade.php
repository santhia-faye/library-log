
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Add a New Book</h2>
    <p class="text-muted mb-0">
        Enter the required information to add a book to the library collection.
    </p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold">Book Title</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter book title"
                    value="{{ old('title') }}"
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
                    value="{{ old('author') }}"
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
                    value="{{ old('isbn') }}"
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
                    value="{{ old('category') }}"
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
                    value="{{ old('copies_available', 1) }}"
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
                    Save Book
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
