<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::insert([
            ['name' => 'J.K. Rowling', 'biography' => 'Penulis seri Harry Potter.'],
            ['name' => 'George R.R. Martin', 'biography' => 'Penulis Game of Thrones.'],
            ['name' => 'J.R.R. Tolkien', 'biography' => 'Penulis The Lord of the Rings.'],
            ['name' => 'Haruki Murakami', 'biography' => 'Penulis dari Jepang.'],
            ['name' => 'Agatha Christie', 'biography' => 'Penulis novel misteri terkenal.'],
        ]);
    }
}
