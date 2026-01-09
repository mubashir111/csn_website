@props(['posts'])

<div class='py-[80px] md:py-[90px] xl:py-[100px] flex flex-col gap-6 md:gap-8 xl:gap-10'>
    <div class='flex flex-col gap-5 sm:gap-3 xl:gap-0'>
        <div class='w-fit py-3.5 px-7 font-semibold Little-text text-[#10103E] tracking-[1px] bg-[#79CAF2] rounded-[8px]'>
            THIS WEEKS INSIGHTS
        </div>
    </div>
    <div class='grid grid-cols-1 xl:grid-cols-2 gap-6 xl:gap-0'>
        {{-- Featured Post (First one) --}}
        <div class='w-full xl:pr-6'>
            @if($posts->count() > 0)
                @php $featuredPost = $posts->first(); @endphp
                <div class='flex flex-col gap-6 xl:gap-8'>
                    <div class='h-[250px] lg:h-[300px] w-full rounded-[20px] overflow-hidden'>
                        @php 
                            $featuredImage = $featuredPost->image ? asset('storage/' . $featuredPost->image) : asset('placeholder-image.svg');
                        @endphp
                        <img src="{{ $featuredImage }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover" />
                    </div>
                    <div class='flex flex-col gap-5'>
                        <div class='flex flex-col gap-3'>
                            <p class='flex gap-2 items-center font-helvena font-normal Little-text text-[#606D80]'>
                                {{-- Calendar Icon --}}
                                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <span>{{ $featuredPost->published_at ? $featuredPost->published_at->format('M d, Y') : 'Draft' }}</span>
                            </p>
                            <h5 class='xl:max-w-[500px] font-bold Medium-heading Animate-heading uppercase line-clamp-3'>
                                {!! $featuredPost->title !!}
                            </h5>
                        </div>
                        <div class='font-helvena font-normal Normal-text text-[#606D80] line-clamp-4'>
                            {!! $featuredPost->excerpt !!}
                        </div>
                    </div>
                    <a href="/insights/{{ $featuredPost->slug }}" class='w-fit py-2.5 px-5 font-semibold Little-text BD-button inline-flex items-center gap-2'>
                        READ MORE 
                        {{-- Arrow Right --}}
                        <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            @endif
        </div>

        {{-- List Posts (Rest of array) --}}
        <div class='w-full pt-6 xl:pt-0 xl:pl-6 border-t-[2px] xl:border-t-[0px] xl:border-l-[2px] border-[#E6ECF2] flex flex-col gap-6 xl:gap-7'>
            @foreach($posts->slice(1) as $post)
                <div class='grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-5 lg:gap-10'>
                    <div class='h-full w-full rounded-[20px] overflow-hidden'>
                        @php 
                            $image = $post->image ? asset('storage/' . $post->image) : asset('placeholder-image.svg');
                        @endphp
                        <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
                    </div>
                    <div class='flex flex-col gap-4 xl:gap-6'>
                        <div class='flex flex-col gap-2 xl:gap-3'>
                            <div class='flex flex-col gap-1.5'>
                                <p class='flex gap-2 items-center font-helvena font-normal Little-text text-[#606D80]'>
                                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
                                </p>
                                <p class='font-helvena font-medium Large-text text-[#10103E] pr-[5%] line-clamp-2'>
                                    {!! $post->title !!}
                                </p>
                            </div>
                            <div class='font-helvena font-normal Medium-text text-[#606D80] pr-[5%] line-clamp-3'>
                                {!! $post->excerpt !!}
                            </div>
                        </div>
                        <a href="/insights/{{ $post->slug }}" class='w-fit py-2.5 px-5 font-semibold Little-text BD-button inline-flex items-center gap-2'>
                            READ MORE 
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
