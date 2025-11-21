@if ($paginator->hasPages())
<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex justify-center mt-4">
    <ul class="inline-flex items-center space-x-1 text-sm">

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li>
                <span class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 cursor-not-allowed opacity-60">
                    ←
                </span>
            </li>
        @else
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 hover:bg-yellow-700/80 hover:text-amber-100 transition duration-150">
                    ←
                </a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li>
                    <span class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 cursor-default">
                        {{ $element }}
                    </span>
                </li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li>
                            <span class="px-3 py-2 rounded bg-yellow-700/80 text-amber-100 font-semibold">
                                {{ $page }}
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $url }}" class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 hover:bg-yellow-700/80 hover:text-amber-100 transition duration-150">
                                {{ $page }}
                            </a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 hover:bg-yellow-700/80 hover:text-amber-100 transition duration-150">
                    →
                </a>
            </li>
        @else
            <li>
                <span class="px-3 py-2 rounded bg-amber-100 text-yellow-700/80 cursor-not-allowed opacity-60">
                    →
                </span>
            </li>
        @endif

    </ul>
</nav>
@endif
