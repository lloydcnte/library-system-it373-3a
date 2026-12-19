<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header class="topbar">
    <nav>
        <ul>
            <li>
                <details class="brand-menu">
                    <summary class="brand" aria-label="Open account menu">
                        <span class="logo">L</span>Library System
                        <svg class="caret" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </summary>
                    <div class="brand-panel">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="panel-user" title="View and edit profile">
                                <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="who">
                                    <span class="username">{{ auth()->user()->name }}</span>
                                    <small>{{ auth()->user()->email }}</small>
                                </span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="signout">Sign out</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}">Sign in</a>
                            <a href="{{ route('register') }}">Register</a>
                        @endauth
                    </div>
                </details>
            </li>
        </ul>
        <ul class="menu">
            <li><a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Books</a></li>
            @auth
                <li><a href="{{ route('loans.index') }}" @class(['active' => request()->routeIs('loans.*')])>Loans</a></li>
                @if (auth()->user()->isAdmin())
                    <li><a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a></li>
                @endif
            @endauth
        </ul>
    </nav>
    </header>
    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @if ($errors->any())
            <article role="alert" class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </article>
        @endif
        @yield('content')
    </main>

    <script>
        // Close the logo menu when clicking outside it or pressing Escape.
        (function () {
            var menu = document.querySelector('.brand-menu');
            if (!menu) return;
            document.addEventListener('click', function (e) {
                if (!menu.contains(e.target)) menu.removeAttribute('open');
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') menu.removeAttribute('open');
            });
        })();
    </script>
</body>

</html>
