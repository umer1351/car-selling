@if($paginator->hasPages())
<div class="theme-card flex justify-center items-center py-2 md:py-4">
    <nav aria-label="Page navigation">
        <ul class="flex items-center -space-x-px h-10 text-base">
            <li @class(['hidden' => $paginator->onFirstPage()])>
                <a href="{{$paginator->previousPageUrl()}}" class="theme-pagination-link rounded-s-lg border-e-0 ms-0">
                <span class="sr-only">Previous</span>
                <svg class="w-3 h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
                </a>
            </li>
            @foreach ($elements as $element)
                @if(is_string($element))
                    <li>
                        <span class="theme-pagination-link">{{$element}}</span>
                    </li>
                @else
                    @foreach ($element as $page=>$url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span aria-current="page" class="theme-pagination-active">
                                    {{$page}}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{$url}}" class="theme-pagination-link">
                                    {{$page}}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach
            <li @class(['hidden' => !$paginator->hasMorePages()])>
                <a href="{{$paginator->nextPageUrl()}}" class="theme-pagination-link rounded-e-lg">
                <span class="sr-only">Next</span>
                <svg class="w-3 h-3 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                </a>
            </li>
        </ul>
    </nav>
</div>
@endif