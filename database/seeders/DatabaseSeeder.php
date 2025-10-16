<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create 5 authors
        $authors = Author::factory(5)->create();

        // Create 3 categories
        $categories = Category::factory(3)->create();

        // Create 10 books randomly assigned to authors and categories
        Book::factory(10)->make()->each(function ($book) use ($authors, $categories) {
            $book->author_id = $authors->random()->id;
            $book->category_id = $categories->random()->id;
            $book->save();
        });
    }
}

