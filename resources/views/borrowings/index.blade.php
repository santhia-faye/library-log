
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Borrowing Records</h2>
    <p class="text-muted mb-0">
        Monitor borrowed books, returned books, and overdue records.
    </p>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        <form action="{{ route('borrowings.index') }}" method="GET">
            <label for="status" class="form-label fw-semibold">
                Filter by Status
            </label>

            <select
                name="status"
                id="status"
                class="form-select shadow-sm"
                style="max-width: 300px;"
                onchange="this.form.submit()">

                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>
                    All Records
                </option>

                <option value="borrowed" {{ $status === 'borrowed' ? 'selected' : '' }}>
                    Borrowed
                </option>

                <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>
                    Overdue
                </option>

                <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>
                    Returned
                </option>

            </select>
        </form>

    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        @if ($borrowings->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="py-3">Book Title</th>
                            <th class="py-3">Borrower</th>
                            <th class="py-3">ID Number</th>
                            <th class="py-3">Borrowed Date</th>
                            <th class="py-3">Due Date</th>
                            <th class="py-3">Returned Date</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($borrowings as $borrowing)

                            @php
                                if ($borrowing->returned_at !== null) {
                                    $recordStatus = 'Returned';
                                    $statusClass = 'bg-success';
                                } elseif ($borrowing->due_date->lt(today())) {
                                    $recordStatus = 'Overdue';
                                    $statusClass = 'bg-danger';
                                } else {
                                    $recordStatus = 'Borrowed';
                                    $statusClass = 'bg-primary';
                                }
                            @endphp

                            <tr class="{{ $recordStatus === 'Overdue' ? 'table-danger' : '' }}">

                                <td class="fw-semibold">
                                    {{ $borrowing->book->title }}
                                </td>

                                <td>{{ $borrowing->borrower_name }}</td>

                                <td>
                                    {{ $borrowing->borrower_id_number ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $borrowing->borrowed_at->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $borrowing->due_date->format('M d, Y') }}
                                </td>

                                <td>
                                    @if ($borrowing->returned_at)
                                        {{ $borrowing->returned_at->format('M d, Y') }}
                                    @else
                                        <span class="text-muted">Not yet returned</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge rounded-pill {{ $statusClass }}">
                                        {{ $recordStatus }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($borrowing->returned_at === null)

                                        <form
                                            action="{{ route('borrowings.return', $borrowing->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to return this book?');">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-success btn-sm px-3">
                                                Return
                                            </button>
                                        </form>

                                    @else

                                        <span class="badge rounded-pill"
                                              style="background-color: #DCFCE7; color: #14532D;">
                                            Completed
                                        </span>

                                    @endif
                                </td>

                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <h5 class="text-muted mb-1">No Borrowing Records Found</h5>
                <p class="text-muted mb-0">
                    There are no records under this selected status.
                </p>
            </div>

        @endif

    </div>
</div>

@endsection

