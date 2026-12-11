<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'A kis herceg',
                'author' => 'Antoine de Saint-Exupéry',
                'category' => 'Mese',
                'published_year' => 1943,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'Sci-fi',
                'published_year' => 1949,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Harry Potter és a bölcsek köve',
                'author' => 'J. K. Rowling',
                'category' => 'Fantasy',
                'published_year' => 1997,
                'available' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'A Pál utcai fiúk',
                'author' => 'Molnár Ferenc',
                'category' => 'Ifjúsági',
                'published_year' => 1906,
                'available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
