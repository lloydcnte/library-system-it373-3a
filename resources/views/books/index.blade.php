@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="page-head">
        <h1>Books</h1>
        <a href="{{ route('books.create') }}" role="button">+ Add Book</a>
    </div>
    <form method="GET" action="{{ route('books.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or author" class="search-input">
        <select name="category" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()">
            <option value="">Any status</option>
            <option value="available" @selected(request('status') === 'available')>Available</option>
            <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
        </select>
        <button type="submit">Search</button>
        @if (request()->anyFilled(['search', 'category', 'status']))
            <a href="{{ route('books.index') }}" class="clear-filters">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Year</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover)
                            <img src="{{ $book->coverUrl() }}" alt="{{ $book->title }}" width="56">
                        @endif
                    </td>

                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>
                        @if ($book->category)
                            <span class="chip">{{ $book->category->name }}</span>
                        @endif
                    </td>
                    <td class="year">{{ $book->year }}</td>
                    <td>
                        @if ($book->activeLoan)
                            <mark>Borrowed</mark> (due {{ $book->activeLoan->due_at->format('M d') }})
                        @else
                            <span class="badge-ok">Available</span>
                        @endif
                    </td>
                    <td class="actions">
                        <div class="row-actions">
                            <a href="{{ route('books.edit', $book) }}" class="btn-edit">Edit</a>
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('books.destroy', $book) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
    {{ $books->links('pagination.pill') }}
@endsection
