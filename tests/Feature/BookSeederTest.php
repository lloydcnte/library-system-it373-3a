<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Database\Seeders\BookSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_replaces_books_with_real_catalog_and_keeps_users(): void
    {
        $user = User::factory()->create(['email' => 'admin@gmail.com']);
        Book::create(['title' => 'Lorem ipsum', 'author' => 'Nobody']);

        $this->seed(BookSeeder::class);
        $this->seed(BookSeeder::class); // re-running must not duplicate

        $this->assertDatabaseMissing('books', ['title' => 'Lorem ipsum']);
        $this->assertDatabaseHas('books', ['title' => 'Noli Me Tangere', 'author' => 'José Rizal', 'year' => 1887]);
        $this->assertGreaterThan(50, Book::count());
        $this->assertSame(Book::count(), Book::distinct('title')->count('title'));
        $this->assertSame(0, Book::whereNull('category_id')->count());
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'admin@gmail.com']);
    }
}
