<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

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

        // Change this to borrowings.index on Day 5, once that page exists
        return redirect()->route('books.index')
            ->with('success', 'Book borrowed successfully.');
    }
}