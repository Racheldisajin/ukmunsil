@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        if ($last <= 5) {
            $pageNumbers = range(1, $last);
        } else {
            $pageNumbers = [1];
            if ($current > 3) {
                $pageNumbers[] = '...';
            }
            $start = max(2, $current - 1);
            $end = min($last - 1, $current + 1);
            for ($i = $start; $i <= $end; $i++) {
                $pageNumbers[] = $i;
            }
            if ($current < $last - 2) {
                $pageNumbers[] = '...';
            }
            $pageNumbers[] = $last;
        }
    @endphp

    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">
        <!-- Mobile Previous & Next -->
        <div class="flex justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl leading-5">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl leading-5 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl leading-5 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl leading-5">
                    {!! __('pagination.next') !!}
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

            <div>
                <span class="relative z-0 inline-flex items-center rounded-xl shadow-2xs -space-x-px border border-slate-200 bg-white p-0.5 overflow-hidden">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="relative inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-300 bg-white cursor-not-allowed leading-5" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 bg-white hover:bg-slate-100 hover:text-slate-900 leading-5 transition" aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                    @endif

                    {{-- Numbered Page Links & Ellipses --}}
                    @foreach ($pageNumbers as $pageItem)
                        @if ($pageItem === '...')
                            <span class="relative inline-flex items-center px-3 py-2 text-xs font-semibold text-slate-400 bg-white cursor-default leading-5 select-none">
                                ...
                            </span>
                        @elseif ($pageItem == $current)
                            <span aria-current="page">
                                <span class="relative inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-bold text-slate-900 bg-slate-100 border border-slate-300 leading-5 cursor-default shadow-2xs">
                                    {{ $pageItem }}
                                </span>
                            </span>
                        @else
                            <a href="{{ $paginator->url($pageItem) }}" class="relative inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium text-slate-600 bg-white hover:bg-slate-100 hover:text-slate-900 leading-5 transition" aria-label="{{ __('Halaman :page', ['page' => $pageItem]) }}">
                                {{ $pageItem }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 bg-white hover:bg-slate-100 hover:text-slate-900 leading-5 transition" aria-label="{{ __('pagination.next') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="relative inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-300 bg-white cursor-not-allowed leading-5" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
