<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            ['title' => 'Harry Potter and the Sorcerer\'s Stone', 'price' => 150000, 'author_id' => 1],
            ['title' => 'A Game of Thrones', 'price' => 200000, 'author_id' => 2],
            ['title' => 'The Hobbit', 'price' => 180000, 'author_id' => 3],
            ['title' => 'Kafka on the Shore', 'price' => 170000, 'author_id' => 4],
            ['title' => 'Murder on the Orient Express', 'price' => 160000, 'author_id' => 5],
        ]);
    }
}
