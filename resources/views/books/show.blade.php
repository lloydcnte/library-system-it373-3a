@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->cover)
        <img src="{{ $book->coverUrl() }}" alt="{{ $book->title }}" width="120">
    @endif

    <p>By {{ $book->author }}, {{ $book->year }}
        @if ($book->category) &middot; {{ $book->category->name }} @endif
    </p>
    <a href="{{ route('books.edit', $book) }}">Edit this book</a>

    <hr>
    <h2>Availability</h2>
    @if ($book->activeLoan)
        @php($loan = $book->activeLoan)
        <article>
            <p>
                <mark>Borrowed</mark> by <strong>{{ $loan->borrower_name }}</strong>
                since {{ $loan->borrowed_at->format('M d, Y') }}.
                Due {{ $loan->due_at->format('M d, Y') }}.
                @if ($loan->isOverdue())
                    <strong>Overdue by {{ $loan->daysOverdue() }} day(s) &mdash; fine ₱{{ number_format($loan->currentFine(), 2) }}</strong>
                @endif
            </p>
            @auth
                <form method="POST" action="{{ route('loans.return', $loan) }}">
                    @csrf
                    <button type="submit">Mark as returned</button>
                </form>
            @endauth
        </article>
    @else
        <p>This book is available.</p>
        @auth
            <form method="POST" action="{{ route('loans.store', $book) }}">
                @csrf
                <input type="text" name="borrower_name" placeholder="Borrower name" value="{{ old('borrower_name') }}" required>
                <input type="number" name="days" min="1" max="60" placeholder="Loan days (default {{ config('library.loan_days') }})">
                <button type="submit">Borrow</button>
            </form>
        @else
            <p><a href="{{ route('login') }}">Sign in</a> to lend this book.</p>
        @endauth
    @endif

    @if ($book->loans->isNotEmpty())
        <h3>Recent history</h3>
        <table>
            <thead><tr><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Fine</th></tr></thead>
            <tbody>
                @foreach ($book->loans as $l)
                    <tr>
                        <td>{{ $l->borrower_name }}</td>
                        <td>{{ $l->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $l->due_at->format('M d, Y') }}</td>
                        <td>{{ $l->returned_at?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $l->currentFine() > 0 ? '₱' . number_format($l->currentFine(), 2) : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
