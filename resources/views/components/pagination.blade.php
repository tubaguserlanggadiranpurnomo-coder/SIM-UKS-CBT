@if ($paginator->hasPages())
    <nav class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-sm text-slate-500">
            Menampilkan <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span> data
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="grid h-9 w-9 place-items-center rounded-lg text-slate-300"><i data-lucide="chevron-left" class="h-4 w-4"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="grid h-9 w-9 place-items-center rounded-lg text-slate-600 hover:bg-slate-100"><i data-lucide="chevron-left" class="h-4 w-4"></i></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-slate-400">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="grid h-9 min-w-9 place-items-center rounded-lg bg-emerald-600 px-2 text-sm font-bold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="grid h-9 min-w-9 place-items-center rounded-lg px-2 text-sm font-medium text-slate-600 hover:bg-slate-100">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="grid h-9 w-9 place-items-center rounded-lg text-slate-600 hover:bg-slate-100"><i data-lucide="chevron-right" class="h-4 w-4"></i></a>
            @else
                <span class="grid h-9 w-9 place-items-center rounded-lg text-slate-300"><i data-lucide="chevron-right" class="h-4 w-4"></i></span>
            @endif
        </div>
    </nav>
@endif
