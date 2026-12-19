<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    protected $fillable = [
        'book_id', 'issued_by', 'borrower_name',
        'borrowed_at', 'due_at', 'returned_at', 'fine_amount',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
            'fine_amount' => 'decimal:2',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNull('returned_at')->whereDate('due_at', '<', Carbon::today());
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isReturned() && $this->due_at->lt(Carbon::today());
    }

    /** Days late: against today if still out, against the return date if returned. */
    public function daysOverdue(): int
    {
        $end = $this->returned_at ?? Carbon::today();

        return $end->gt($this->due_at) ? (int) $this->due_at->diffInDays($end) : 0;
    }

    /** Fine owed: stored value once returned, live calculation while still out. */
    public function currentFine(): float
    {
        if ($this->isReturned()) {
            return (float) $this->fine_amount;
        }

        return $this->daysOverdue() * (float) config('library.fine_per_day');
    }
}
