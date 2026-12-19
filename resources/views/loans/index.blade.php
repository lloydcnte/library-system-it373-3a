@extends('layouts.app')
@section('title', 'Loans')
@section('content')
    <h1>Loans</h1>
    <nav>
        <ul>
            @foreach (['all' => 'All', 'active' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
                <li>
                    <a href="{{ route('loans.index', array_filter(['filter' => $key, 'search' => request('search')])) }}"
                        @if ($filter === $key) aria-current="page" @endif>{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    <form method="GET" action="{{ route('loans.index') }}">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search borrower name">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr><th>Book</th><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Status</th><th>Fine</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                    <td>{{ $loan->borrower_name }}</td>
                    <td>{{ $loan->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $loan->due_at->format('M d, Y') }}</td>
                    <td>
                        @if ($loan->isReturned())
                            Returned {{ $loan->returned_at->format('M d') }}
                        @elseif ($loan->isOverdue())
                            <mark>Overdue {{ $loan->daysOverdue() }}d</mark>
                        @else
                            Borrowed
                        @endif
                    </td>
                    <td>{{ $loan->currentFine() > 0 ? '₱' . number_format($loan->currentFine(), 2) : '—' }}</td>
                    <td>
                        @unless ($loan->isReturned())
                            <form method="POST" action="{{ route('loans.return', $loan) }}">
                                @csrf
                                <button type="submit">Return</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No loans found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $loans->links('pagination.pill') }}
@endsection
