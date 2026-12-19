@if ($paginator->hasPages())
    <div class="pager" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pager-arrow prev disabled" aria-disabled="true" aria-label="Previous">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </span>
        @else
            <a class="pager-arrow prev" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        @endif

        <ul class="pager-pill">
            <li class="pager-bubble" aria-hidden="true"></li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="dots"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="current" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </ul>

        @if ($paginator->hasMorePages())
            <a class="pager-arrow next" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        @else
            <span class="pager-arrow next disabled" aria-disabled="true" aria-label="Next">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </span>
        @endif
    </div>

    <script>
        (function () {
            // Keep the scroll position when moving between pages.
            var KEY = 'pager-scroll';
            try {
                var saved = sessionStorage.getItem(KEY);
                if (saved !== null) {
                    sessionStorage.removeItem(KEY);
                    window.scrollTo(0, parseInt(saved, 10) || 0);
                }
            } catch (e) {}
            function remember() {
                try { sessionStorage.setItem(KEY, String(window.scrollY)); } catch (e) {}
            }

            var pager = document.currentScript.previousElementSibling;
            if (!pager) return;
            var pill = pager.querySelector('.pager-pill');
            var bubble = pill.querySelector('.pager-bubble');
            var current = pill.querySelector('li.current');
            if (!current) return;
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var busy = false;

            function place(li) {
                var x = li.offsetLeft + (li.offsetWidth - bubble.offsetWidth) / 2;
                bubble.style.transform = 'translateX(' + x + 'px)';
            }

            // Start at the current page without animating, then turn animation on.
            bubble.style.transition = 'none';
            pill.classList.add('ready');
            place(current);
            bubble.getBoundingClientRect();
            bubble.style.transition = '';
            window.addEventListener('resize', function () {
                bubble.style.transition = 'none';
                place(pill.querySelector('li.current'));
                bubble.getBoundingClientRect();
                bubble.style.transition = '';
            });

            function go(link, targetLi) {
                remember();
                if (reduce || !targetLi || busy) { window.location = link.href; return; }
                busy = true;
                pill.querySelector('li.current').classList.remove('current');
                targetLi.classList.add('current');
                place(targetLi);
                setTimeout(function () { window.location = link.href; }, 460);
            }

            function plain(e) { return e.button === 0 && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey; }

            pill.querySelectorAll('li a').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    if (!plain(e)) return;
                    e.preventDefault();
                    go(a, a.parentElement);
                });
            });

            pager.querySelectorAll('a.pager-arrow').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    if (!plain(e)) return;
                    e.preventDefault();
                    var items = Array.prototype.slice.call(pill.querySelectorAll('li:not(.dots):not(.pager-bubble)'));
                    var i = items.indexOf(pill.querySelector('li.current'));
                    var target = items[i + (a.classList.contains('next') ? 1 : -1)];
                    go(a, target);
                });
            });
        })();
    </script>
    <p class="pager-info">
        Showing <strong>{{ $paginator->firstItem() }}</strong>&ndash;<strong>{{ $paginator->lastItem() }}</strong>
        of <strong>{{ $paginator->total() }}</strong>
        &middot; Page <strong>{{ $paginator->currentPage() }}</strong> of <strong>{{ $paginator->lastPage() }}</strong>
    </p>
@endif
