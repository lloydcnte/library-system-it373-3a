<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_borrow_and_return_with_fine(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $book = Book::create(['title' => 'T', 'author' => 'A']);

        $this->actingAs($staff)->post(route('loans.store', $book), ['borrower_name' => 'Juan', 'days' => 3])
            ->assertRedirect(route('books.show', $book));
        $this->assertFalse($book->fresh()->isAvailable());

        // cannot borrow twice
        $this->actingAs($staff)->post(route('loans.store', $book), ['borrower_name' => 'Maria'])
            ->assertSessionHasErrors('borrower_name');

        // 4 days late -> 4 * 5 = 20
        $loan = $book->loans()->first();
        $loan->update(['borrowed_at' => Carbon::today()->subDays(7), 'due_at' => Carbon::today()->subDays(4)]);
        $this->assertTrue($loan->fresh()->isOverdue());

        $this->actingAs($staff)->post(route('loans.return', $loan))->assertSessionHas('success');
        $this->assertEquals(20.0, (float) $loan->fresh()->fine_amount);
        $this->assertTrue($book->fresh()->isAvailable());
    }

    public function test_dashboard_is_admin_only_and_pages_render(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::create(['title' => 'T', 'author' => 'A']);
        Loan::create(['book_id' => $book->id, 'borrower_name' => 'Juan',
            'borrowed_at' => Carbon::today()->subDays(10), 'due_at' => Carbon::today()->subDays(3)]);

        $this->actingAs($staff)->get('/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('₱15.00');
        $this->actingAs($admin)->get('/loans?filter=overdue')->assertOk()->assertSee('Juan');
        $this->actingAs($admin)->get(route('books.index', ['status' => 'borrowed']))->assertOk();
        $this->actingAs($admin)->get(route('books.show', $book))->assertOk()->assertSee('Overdue');
    }

    public function test_guest_cannot_borrow(): void
    {
        $book = Book::create(['title' => 'T', 'author' => 'A']);
        $this->post(route('loans.store', $book), ['borrower_name' => 'X'])->assertRedirect();
        $this->assertDatabaseCount('loans', 0);
    }
}
