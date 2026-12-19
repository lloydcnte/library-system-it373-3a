<?php

namespace Tests\Feature;

use App\Models\Book;
use Database\Seeders\BookSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoverTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_seeded_book_has_an_existing_generated_cover(): void
    {
        $this->seed(BookSeeder::class);

        foreach (Book::all() as $book) {
            $this->assertStringStartsWith('auto-covers/', $book->cover);
            $this->assertFileExists(public_path($book->cover), "Missing cover for {$book->title}");
            $this->assertSame(asset($book->cover), $book->coverUrl());
        }
    }

    public function test_uploaded_covers_still_use_storage_url(): void
    {
        $book = new Book(['title' => 'X', 'author' => 'Y', 'cover' => 'covers/abc.jpg']);
        $this->assertSame(asset('storage/covers/abc.jpg'), $book->coverUrl());
    }
}
