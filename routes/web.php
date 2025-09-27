<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Correctly reference the controller and method

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});




// problem



    Route::get('/dashboard', [DashboardController::class, 'index2'])->name('dashboard');

    // New Route for showing all books
    Route::get('/books', [DashboardController::class, 'showBooks'])->name('books.show-all');

    Route::get('/create', [BookController::class, 'create']);

 // Existing route to show the list of books (using your index2 method)
Route::get('/books', [BookController::class, 'index'])->name('books.index');

// Route to show the new book creation form
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

// Route to handle the form submission (the missing POST route!)
Route::post('/books', [BookController::class, 'store'])->name('books.store');

// Existing route to show the list of books (using your index2 method)
Route::get('/books', [App\Http\Controllers\BookController::class, 'index'])->name('books.index');

// Route to show the new book creation form
Route::get('/books/create', [App\Http\Controllers\BookController::class, 'create'])->name('books.create');

// Route to handle the form submission
Route::post('/books', [App\Http\Controllers\BookController::class, 'store'])->name('books.store');

// *** NEW ROUTES ADDED HERE ***

// Route to show the edit book form (books.edit)
Route::get('/books/{book}/edit', [App\Http\Controllers\BookController::class, 'edit'])->name('books.edit');

// Route to handle the update submission (using PUT/PATCH method)
Route::put('/books/{book}', [App\Http\Controllers\BookController::class, 'update'])->name('books.update');

// (You might also want the route for deletion: books.destroy)
Route::delete('/books/{book}', [App\Http\Controllers\BookController::class, 'destroy'])->name('books.destroy');