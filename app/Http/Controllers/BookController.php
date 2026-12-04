<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('title')->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|max:50|unique:books,isbn',
            'category'         => 'nullable|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully.');
    }

    public function show(Book $book)
{
    $book->load('borrowings');
    return view('books.show', compact('book'));
}

public function edit(Book $book)
{
    return view('books.edit', compact('book'));
}

public function update(Request $request, Book $book)
{
    $validated = $request->validate([
        'title'            => 'required|string|max:255',
        'author'           => 'required|string|max:255',
        'isbn'             => ['required', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
        'category'         => 'nullable|string|max:100',
        'copies_available' => 'required|integer|min:0',
    ]);

    $book->update($validated);

    return redirect()->route('books.index')
        ->with('success', 'Book updated successfully.');
}

public function destroy(Book $book)
{
    // Business Rule #4
    if ($book->borrowings()->whereNull('returned_at')->exists()) {
        return redirect()->route('books.index')
            ->with('error', 'Cannot delete this book. It still has unreturned borrowings.');
    }

    $book->borrowings()->delete();
    $book->delete();

    return redirect()->route('books.index')
        ->with('success', 'Book deleted successfully.');
}

}
