<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            ['name' => 'Fiction', 'description' => 'Narrative works of imaginative literature'],
            ['name' => 'Science Fiction', 'description' => 'Speculative fiction based on science and technology'],
            ['name' => 'Fantasy', 'description' => 'Fiction involving magical and supernatural elements'],
            ['name' => 'Mystery', 'description' => 'Fiction dealing with the solution of a crime or puzzle'],
            ['name' => 'Biography', 'description' => 'Account of a person\'s life written by another'],
            ['name' => 'History', 'description' => 'Non-fiction about past events and civilizations'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}
