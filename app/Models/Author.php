<?php

namespace App\Models;

class Author
{
    public static function all()
    {
        return [
            ['id' => 1, 'name' => 'J.K. Rowling', 'email' => 'jkrowling@gmail.com'],
            ['id' => 2, 'name' => 'George R.R. Martin', 'email' => 'georgemartin@gmail.com'],
            ['id' => 3, 'name' => 'Haruki Murakami', 'email' => 'murakami@gmail.com'],
            ['id' => 4, 'name' => 'Stephen King', 'email' => 'stephenking@gmail.com'],
            ['id' => 5, 'name' => 'Agatha Christie', 'email' => 'agatha@gmail.com'],
        ];
    }
}
