<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_books_page_renders_pill_pagination(): void
    {
        foreach (range(1, 25) as $i) {
            Book::create(['title' => "Book $i", 'author' => 'A']);
        }
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('books.index'))
            ->assertOk()->assertSee('pager-pill', false);
        $this->actingAs($user)->get(route('books.index', ['page' => 2]))->assertOk();
    }
}
