<?php

namespace App\Models;

class Genre
{
    public static function all()
    {
        return [
            ['id' => 1, 'name' => 'Science Fiction'],
            ['id' => 2, 'name' => 'Fantasy'],
            ['id' => 3, 'name' => 'Romance'],
            ['id' => 4, 'name' => 'Horror'],
            ['id' => 5, 'name' => 'Mystery'],
        ];
    }
}
