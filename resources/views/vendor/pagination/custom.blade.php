@if ($paginator->hasPages())
<div class="pt-5">
	<ul class="pagination-one d-flex align-items-center justify-content-center style-none pt-60 lg-pt-20">
		{{-- Previous Page Link --}}
		@if ($paginator->onFirstPage())
        <li>&nbsp;</li>
		@else
		<li class="me-2"><a href="{{ $paginator->previousPageUrl() }}" class="d-flex align-items-center"><img src="{{ asset('main/images/icon/icon_75.svg') }}" alt="" class="me-2"> {{ __('Next') }}</a></li>
		@endif
        
        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
            <li>....</li>
            @endif
            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())
                    <li class="active"><a href="{{ $url }}">{{ $page }}</a></li>
                    @else
                    <li ><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
        <li class="ms-2"><a href="{{ $paginator->nextPageUrl() }}" class="d-flex align-items-center">{{ __('Last') }} <img src="{{ asset('main/images/icon/icon_46.svg') }}" alt="" class="ms-2"></a></li>
        @else
        <li class="ms-2">&nbsp;</li>
        @endif
    </ul>
</div>
@endif