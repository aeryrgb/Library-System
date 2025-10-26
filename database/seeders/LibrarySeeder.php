<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Library;

class LibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'isbn' => '978-0-123456-78-9',
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'publisher' => 'Scribner',
                'publicationYear' => 1925,
                'category' => 'Fiction',
                'availability' => true,
            ],
            [
                'isbn' => '978-0-987654-32-1',
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'publisher' => 'J.B. Lippincott & Co.',
                'publicationYear' => 1960,
                'category' => 'Fiction',
                'availability' => true,
            ],
            [
                'isbn' => '978-0-555555-55-5',
                'title' => '1984',
                'author' => 'George Orwell',
                'publisher' => 'Secker & Warburg',
                'publicationYear' => 1949,
                'category' => 'Fiction',
                'availability' => false,
            ],
            [
                'isbn' => '978-0-111111-11-1',
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'publisher' => 'Bantam Books',
                'publicationYear' => 1988,
                'category' => 'Science',
                'availability' => true,
            ],
            [
                'isbn' => '978-0-222222-22-2',
                'title' => 'The Art of War',
                'author' => 'Sun Tzu',
                'publisher' => 'Various',
                'publicationYear' => -500,
                'category' => 'History',
                'availability' => true,
            ],
        ];

        foreach ($books as $book) {
            Library::create($book);
        }
    }
}
