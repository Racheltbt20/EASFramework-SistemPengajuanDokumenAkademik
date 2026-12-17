@if ($paginator->hasPages())
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

        <p class="text-sm text-slate-700 font-medium">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <nav class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-xl text-sm text-slate-300 cursor-not-allowed">
                    &laquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-1.5 rounded-xl text-sm text-slate-600 hover:bg-slate-100 transition">
                    &laquo;
                </a>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $onEachSide = 1;

                $start = max($current - $onEachSide, 1);
                $end = min($current + $onEachSide, $last);

                $pages = [1];

                if ($start > 2) {
                    $pages[] = '...';
                }

                for ($i = $start; $i <= $end; $i++) {
                    if ($i != 1 && $i != $last) {
                        $pages[] = $i;
                    }
                }

                if ($end < $last - 1) {
                    $pages[] = '...';
                }

                if ($last > 1) {
                    $pages[] = $last;
                }
            @endphp

            @foreach ($pages as $page)
                @if ($page === '...')
                    <span class="px-3 py-1.5 text-sm text-slate-400">...</span>
                @elseif ($page == $current)
                    <span class="px-3 py-1.5 rounded-xl text-sm font-semibold bg-teal-600 text-white">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       class="px-3 py-1.5 rounded-xl text-sm text-slate-600 hover:bg-slate-100 transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-1.5 rounded-xl text-sm text-slate-600 hover:bg-slate-100 transition">
                    &raquo;
                </a>
            @else
                <span class="px-3 py-1.5 rounded-xl text-sm text-slate-300 cursor-not-allowed">
                    &raquo;
                </span>
            @endif
        </nav>

    </div>
@endif