<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $fiction = Genre::where('name', 'Fiction')->first()->id;
        $scifi = Genre::where('name', 'Science Fiction')->first()->id;
        $fantasy = Genre::where('name', 'Fantasy')->first()->id;
        $mystery = Genre::where('name', 'Mystery')->first()->id;
        $biography = Genre::where('name', 'Biography')->first()->id;
        $history = Genre::where('name', 'History')->first()->id;

        $books = [
            ['genre_id' => $fiction, 'title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'pages' => 180, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => $fiction, 'title' => '1984', 'author' => 'George Orwell', 'pages' => 328, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => $fiction, 'title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'pages' => 281, 'status' => 'reading', 'rating' => null],
            ['genre_id' => $scifi, 'title' => 'Dune', 'author' => 'Frank Herbert', 'pages' => 412, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => $scifi, 'title' => 'The Hitchhiker\'s Guide to the Galaxy', 'author' => 'Douglas Adams', 'pages' => 224, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => $scifi, 'title' => 'Ender\'s Game', 'author' => 'Orson Scott Card', 'pages' => 352, 'status' => 'to_read', 'rating' => null],
            ['genre_id' => $fantasy, 'title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'pages' => 310, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => $fantasy, 'title' => 'Harry Potter and the Sorcerer\'s Stone', 'author' => 'J.K. Rowling', 'pages' => 309, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => $mystery, 'title' => 'The Girl with the Dragon Tattoo', 'author' => 'Stieg Larsson', 'pages' => 465, 'status' => 'reading', 'rating' => null],
            ['genre_id' => $mystery, 'title' => 'And Then There Were None', 'author' => 'Agatha Christie', 'pages' => 264, 'status' => 'to_read', 'rating' => null],
            ['genre_id' => $biography, 'title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'pages' => 656, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => $history, 'title' => 'Sapiens: A Brief History of Humankind', 'author' => 'Yuval Noah Harari', 'pages' => 443, 'status' => 'finished', 'rating' => 5],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
