<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $filter = in_array($request->filter, ['active', 'overdue', 'returned']) ? $request->filter : 'all';

        $loans = Loan::with('book', 'issuer')
            ->when($filter === 'active', fn ($q) => $q->active())
            ->when($filter === 'overdue', fn ($q) => $q->overdue())
            ->when($filter === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->when($request->search, fn ($q, $s) => $q->where('borrower_name', 'like', "%{$s}%"))
            ->orderByRaw('returned_at is not null')
            ->orderBy('due_at')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans', 'filter'));
    }

    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'days' => 'nullable|integer|min:1|max:60',
        ]);

        $days = $data['days'] ?? config('library.loan_days');

        // Lock the book row so two staff can't check out the same copy at once.
        $created = DB::transaction(function () use ($book, $data, $days, $request) {
            Book::whereKey($book->id)->lockForUpdate()->first();

            if ($book->loans()->active()->exists()) {
                return false;
            }

            $book->loans()->create([
                'issued_by' => $request->user()->id,
                'borrower_name' => $data['borrower_name'],
                'borrowed_at' => Carbon::today(),
                'due_at' => Carbon::today()->addDays((int) $days),
            ]);

            return true;
        });

        if (! $created) {
            return back()->withErrors(['borrower_name' => 'This book is already borrowed.']);
        }

        return redirect()->route('books.show', $book)
            ->with('success', "Book borrowed by {$data['borrower_name']}. Due in {$days} day(s).");
    }

    public function return(Loan $loan)
    {
        if ($loan->isReturned()) {
            return back()->withErrors(['loan' => 'This loan was already returned.']);
        }

        $loan->returned_at = Carbon::today();
        $loan->fine_amount = $loan->daysOverdue() * (float) config('library.fine_per_day');
        $loan->save();

        $msg = 'Book returned.';
        if ($loan->fine_amount > 0) {
            $msg .= ' Fine due: ₱' . number_format($loan->fine_amount, 2) . '.';
        }

        return back()->with('success', $msg);
    }
}
