@if ($paginator->hasPages())
    <div class="common-pagination text-start">
        <nav aria-label="{{ __('Pagination') }}">
            <ul>
                @foreach ($elements as $element)
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <li>
                                @if ($page == $paginator->currentPage())
                                    <a class="current" aria-current="page">{{ $page }}</a>
                                @else
                                    <a href="{{ $url }}" wire:click.prevent="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li>
                        <a class="is-next" href="{{ $paginator->nextPageUrl() }}" wire:click.prevent="nextPage('{{ $paginator->getPageName() }}')" rel="next" aria-label="{{ __('Page suivante') }}"></a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif
