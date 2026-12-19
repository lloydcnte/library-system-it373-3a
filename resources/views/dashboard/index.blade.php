@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>

    <div class="grid">
        <article><header>Total books</header><h2>{{ $stats['books'] }}</h2></article>
        <article><header>Available</header><h2>{{ $stats['available'] }}</h2></article>
        <article><header>Borrowed</header><h2>{{ $stats['borrowed'] }}</h2></article>
        <article><header>Overdue</header><h2>{{ $stats['overdue'] }}</h2></article>
    </div>
    <div class="grid">
        <article><header>Fines pending</header><h2>₱{{ number_format($stats['fines_pending'], 2) }}</h2></article>
        <article><header>Fines assessed on returns</header><h2>₱{{ number_format($stats['fines_collected'], 2) }}</h2></article>
    </div>

    <h2>Overdue books</h2>
    <table>
        <thead><tr><th>Book</th><th>Borrower</th><th>Due</th><th>Days late</th><th>Fine</th></tr></thead>
        <tbody>
            @forelse ($overdueLoans as $loan)
                <tr>
                    <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                    <td>{{ $loan->borrower_name }}</td>
                    <td>{{ $loan->due_at->format('M d, Y') }}</td>
                    <td>{{ $loan->daysOverdue() }}</td>
                    <td>₱{{ number_format($loan->currentFine(), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Nothing overdue.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="grid">
        <section>
            <h2>Books per category</h2>
            <table>
                <tbody>
                    @foreach ($byCategory as $c)
                        <tr>
                            <td><a href="{{ route('books.index', ['category' => $c->id]) }}">{{ $c->name }}</a></td>
                            <td>{{ $c->books_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        <section>
            <h2>Most borrowed</h2>
            <table>
                <tbody>
                    @forelse ($popular as $b)
                        <tr>
                            <td><a href="{{ route('books.show', $b) }}">{{ $b->title }}</a></td>
                            <td>{{ $b->loans_count }}&times;</td>
                        </tr>
                    @empty
                        <tr><td>No loans yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
