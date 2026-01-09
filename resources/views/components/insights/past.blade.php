@props(['paginator'])

<div class="flex flex-col gap-10 md:gap-12 xl:gap-14 items-center">
    <div class="w-full flex flex-col gap-6 md:gap-5">
        <div class="w-fit py-3.5 px-7 font-semibold Little-text text-[#10103E] tracking-[1px] bg-[#79CAF2] rounded-[8px]">
            PAST INSIGHTS
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 xl:gap-8">
            @foreach($paginator as $post)
                @php 
                    $image = $post->image ? asset('storage/' . $post->image) : asset('placeholder-image.svg');
                @endphp
                <div class="md:mt-3 xl:mt-5 flex flex-col gap-4 xl:gap-5">
                    <div class="h-[200px] w-full rounded-[20px] overflow-hidden">
                        <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex flex-col gap-4 xl:gap-6">
                        <div class="flex flex-col gap-2 xl:gap-3">
                            <div class="flex flex-col gap-1.5">
                                <p class="flex gap-2 items-center font-helvena font-normal Little-text text-[#606D80]">
                                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> 
                                    <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
                                </p>
                                <p class="font-helvena font-medium Large-text text-[#10103E] line-clamp-2">
                                    {!! $post->title !!}
                                </p>
                            </div>
                            <div class="font-helvena font-normal Medium-text text-[#606D80] line-clamp-3">
                                {!! $post->excerpt !!}
                            </div>
                        </div>
                        <a href="/insights/{{ $post->slug }}" class="w-fit py-2.5 px-5 font-semibold Little-text BD-button inline-flex items-center gap-2">
                            READ MORE 
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pagination Links --}}
    @if($paginator->hasPages())
        <div class="flex gap-2 items-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center text-[#ADBAC0] bg-[#E6ECF2] cursor-not-allowed">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="24px" width="24px" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"></path></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center text-[#1739E5] hover:text-[#10103E] bg-[#E6ECF2] hover:bg-[#79CAF2] Hover-effect cursor-pointer">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="24px" width="24px" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"></path></svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center font-normal Small-text text-[#F1F6F8] bg-[#1739E5] cursor-default">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center font-normal Small-text text-[#1739E5] hover:text-[#F1F6F8] hover:bg-[#1739E5] Hover-effect cursor-pointer">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center text-[#1739E5] hover:text-[#10103E] bg-[#E6ECF2] hover:bg-[#79CAF2] Hover-effect cursor-pointer">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="24px" width="24px" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"></path></svg>
                </a>
            @else
                <span class="h-8 xl:h-10 w-8 xl:w-10 flex items-center justify-center text-[#ADBAC0] bg-[#E6ECF2] cursor-not-allowed">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="24px" width="24px" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"></path></svg>
                </span>
            @endif
        </div>
    @endif
</div>
