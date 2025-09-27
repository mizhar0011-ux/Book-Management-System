<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
   
      /**
     * Display a listing of the books. (Show all books)
     */
 
        public function index(Request $request)
    {
        // 1. Get the current user's ID
        $userId = Auth::id();

        // 2. CORRECT FILTERING: Filter books by the standard 'user_id' foreign key.
        // This allows a user to have MULTIPLE books.
        $query = Book::where('user_id', $userId);
        
        // Check if a search term is present for the search bar
        $search = $request->input('search');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        // Fetch the filtered books
        $books = $query->get();

        // Pass the books and the search term back to the view
        return view('books.index', [
            'books' => $books,
            'search' => $search 
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the form data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publish_date' => 'nullable|date',
        ]);

        // 2. CRITICAL STEP: Assign the currently authenticated user's ID 
        // to the correct 'user_id' column before creation.
        $validatedData['user_id'] = Auth::id(); 
        
        // 3. Create the book in the database
        Book::create($validatedData);

        return redirect()->route('books.index')
                         ->with('success', 'Book added successfully!');
    }

    /**
     * Show the form for editing the specified book. (Update Book)
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'publish_date' => 'nullable|date',
        ]);

        $book->update($validatedData);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified book from storage. (Delete Book)
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }

}
