<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Borrowing;

class BorrowingController extends Controller
{
    public function create()
    {
        // Only show books that still have copies
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'            => 'required|exists:books,id',
            'borrower_name'      => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:50',
            'due_date'           => 'required|date|after:today', // Business Rule #2
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Business Rule #1
        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->with('error', 'Sorry, no copies of "' . $book->title . '" are available.');
        }

        $book->borrowings()->create([
            'borrower_name'      => $validated['borrower_name'],
            'borrower_id_number' => $validated['borrower_id_number'],
            'borrowed_at'        => today(),
            'due_date'           => $validated['due_date'],
        ]);

        $book->decrement('copies_available');

        return redirect()->route('borrowings.index')
    ->with('success', 'Book borrowed successfully.');
    }
    public function index(Request $request)
{
    $status = $request->query('status', 'all');

    $query = Borrowing::with('book')
        ->latest('borrowed_at')
        ->latest('id');

    if ($status === 'borrowed') {
        // not returned and the due date has not passed
        $query->whereNull('returned_at')->where('due_date', '>=', today());
    } elseif ($status === 'overdue') {
        // not returned and the due date has passed
        $query->whereNull('returned_at')->where('due_date', '<', today());
    } elseif ($status === 'returned') {
        $query->whereNotNull('returned_at');
    }

    $borrowings = $query->get();

    return view('borrowings.index', compact('borrowings', 'status'));
}

    public function returnBook(Borrowing $borrowing)
{
    // Business Rule #5
    if ($borrowing->returned_at) {
        return redirect()->route('borrowings.index')
            ->with('error', 'This book has already been returned.');
    }

    $borrowing->update(['returned_at' => today()]);
    $borrowing->book->increment('copies_available');

    return redirect()->route('borrowings.index')
        ->with('success', 'Book returned successfully.');
}
}