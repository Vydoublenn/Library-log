@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

<div class="btn-group mb-3">
    <a href="{{ route('borrowings.index') }}"
       class="btn btn-outline-dark {{ $status === 'all' ? 'active' : '' }}">All</a>
    <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}"
       class="btn btn-outline-dark {{ $status === 'borrowed' ? 'active' : '' }}">Borrowed</a>
    <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}"
       class="btn btn-outline-dark {{ $status === 'overdue' ? 'active' : '' }}">Overdue</a>
    <a href="{{ route('borrowings.index', ['status' => 'returned']) }}"
       class="btn btn-outline-dark {{ $status === 'returned' ? 'active' : '' }}">Returned</a>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Book</th>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed</th>
            <th>Due</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $borrowing)
            <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
                <td>{{ $borrowing->book->title }}</td>
                <td>{{ $borrowing->borrower_name }}</td>
                <td>{{ $borrowing->borrower_id_number }}</td>
                <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                <td>{{ $borrowing->status }}</td>
                <td>
                    @unless ($borrowing->returned_at)
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                              onsubmit="return confirm('Mark this book as returned?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Return</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">No borrowing records yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection