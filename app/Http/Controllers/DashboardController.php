<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $overdueLoans = Loan::with('book')->overdue()->orderBy('due_at')->get();

        $stats = [
            'books' => Book::count(),
            'borrowed' => Loan::active()->count(),
            'overdue' => $overdueLoans->count(),
            'categories' => Category::count(),
            'fines_pending' => $overdueLoans->sum(fn ($l) => $l->currentFine()),
            'fines_collected' => (float) Loan::whereNotNull('returned_at')->sum('fine_amount'),
        ];
        $stats['available'] = $stats['books'] - $stats['borrowed'];

        $byCategory = Category::withCount('books')->orderByDesc('books_count')->get();

        $popular = Book::withCount('loans')
            ->whereHas('loans')
            ->orderByDesc('loans_count')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'overdueLoans', 'byCategory', 'popular'));
    }
}
