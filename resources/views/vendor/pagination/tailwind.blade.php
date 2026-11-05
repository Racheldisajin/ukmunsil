@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        if ($last <= 7) {
            $pageItems = range(1, $last);
        } elseif ($current <= 3) {
            $start = [1, 2, 3, 4];
            $end = ($last >= 10) ? [$last - 3, $last - 2, $last - 1, $last] : [$last - 1, $last];
            $end = array_values(array_filter($end, fn($p) => $p > 4));
            if (!empty($end)) {
                $pageItems = (min($end) > 5)
                    ? array_merge($start, ['...'], $end)
                    : array_merge($start, $end);
            } else {
                $pageItems = $start;
            }
        } elseif ($current >= $last - 2) {
            $start = ($last >= 10) ? [1, 2, 3, 4] : [1, 2];
            $end = range($last - 3, $last);
            $start = array_values(array_filter($start, fn($p) => $p < min($end)));
            if (!empty($start)) {
                $pageItems = (max($start) < min($end) - 1)
                    ? array_merge($start, ['...'], $end)
                    : array_merge($start, $end);
            } else {
                $pageItems = $end;
            }
        } else {
            $items = [1];
            if ($current - 1 > 2) {
                $items[] = '...';
            } elseif ($current - 1 == 2) {
                $items[] = 2;
            }

            $items[] = $current - 1;
            $items[] = $current;
            $items[] = $current + 1;

            if ($current + 1 < $last - 1) {
                $items[] = '...';
            } elseif ($current + 1 == $last - 1) {
                $items[] = $last - 1;
            }
            $items[] = $last;

            $pageItems = [];
            foreach ($items as $item) {
                if ($item === '...') {
                    $pageItems[] = $item;
                } elseif (!in_array($item, $pageItems, true)) {
                    $pageItems[] = $item;
                }
            }
        }
    @endphp

    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">
        <!-- Mobile Previous & Next -->
        <div class="flex justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl leading-5 select-none">
                    &larr; Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl leading-5 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    &larr; Prev
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl leading-5 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    Next &rarr;
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl leading-5 select-none">
                    Next &rarr;
                </span>
            @endif
        </div>

        <!-- Desktop Full Pagination -->
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-500 font-medium leading-5">
                    {!! __('Menampilkan') !!}
                    @if ($paginator->firstItem())
                        <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
                        {!! __('sampai') !!}
                        <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('dari') !!}
                    <span class="font-bold text-slate-800">{{ $paginator->total() }}</span>
                    {!! __('data') !!}
                </p>
            </div>

            <div class="flex items-center gap-1 sm:gap-1.5 select-none">
                {{-- Prev Link --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center px-2 py-1 text-sm font-medium text-slate-300 cursor-not-allowed select-none mr-1.5">
                        &larr; Prev
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-2 py-1 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition mr-1.5" aria-label="{{ __('pagination.previous') }}">
                        &larr; Prev
                    </a>
                @endif

                {{-- Numbered Page Links & Ellipses --}}
                @foreach ($pageItems as $pageItem)
                    @if ($pageItem === '...')
                        <span class="inline-flex items-center justify-center px-1 text-sm font-semibold text-slate-400 select-none">
                            &middot;&middot;&middot;
                        </span>
                    @elseif ($pageItem == $current)
                        <span aria-current="page">
                            <span class="inline-flex items-center justify-center min-w-[34px] h-8 px-2 text-sm font-bold text-slate-900 bg-slate-100 border border-slate-300 rounded-lg shadow-2xs cursor-default">
                                {{ $pageItem }}
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->url($pageItem) }}" class="inline-flex items-center justify-center min-w-[34px] h-8 px-2 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" aria-label="{{ __('Halaman :page', ['page' => $pageItem]) }}">
                            {{ $pageItem }}
                        </a>
                    @endif
                @endforeach

                {{-- Next Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-2 py-1 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition ml-1.5" aria-label="{{ __('pagination.next') }}">
                        Next &rarr;
                    </a>
                @else
                    <span class="inline-flex items-center px-2 py-1 text-sm font-medium text-slate-300 cursor-not-allowed select-none ml-1.5">
                        Next &rarr;
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
