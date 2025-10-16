<?php

use Illuminate\Support\Facades\Route;

use App\Models\Author;
use App\Models\Category;
use App\Models\Book;

Route::get('/authors', function () {
    $authors = Author::with('books')->get();
    return view('authors', compact('authors'));
});

Route::get('/categories', function () {
    $categories = Category::with('books')->get();
    return view('categories', compact('categories'));
});

Route::get('/books', function () {
    $books = Book::with(['author', 'category'])->get();
    return view('books', compact('books'));
});
