<?php

namespace App\Http\Controllers;
use App\Models\Book; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    //

    /**
     * Display the dashboard view.
     */
    public function index2()
    {
        // Get the authenticated user
        $user = Auth::user();

        // Pass the user object to the dashboard view
        return view('dashboard', compact('user'));
    }

      /**
     * Display the dashboard view with user details.
     */
    public function index1()
    {
        // Get the authenticated user
        $user = Auth::user();

        // Pass the user object to the dashboard view
        return view('dashboard', compact('user'));
    }

        public function showBooks()
    {
        // Fetch all books from the database
        $books = Book::all(); 

        // Pass the books to the view
        return view('books.show-all', compact('books'));
    }
}
