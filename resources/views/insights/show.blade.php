<x-layouts.app>
    <div class="Common-padding flex flex-col items-center bg-gradient-to-b from-[#F1F6F8] via-[#FFFFFF] to-[#FFFFFF]">
      <div class="w-full max-w-[1700px] pt-[110px] md:pt-[120px] xl:pt-[130px] pb-[80px] md:pb-[90px] xl:pb-[100px] flex flex-col gap-8 md:gap-10 xl:gap-12">
        <div class="flex flex-col gap-8">
          <div class="flex gap-5 items-center justify-between">
            <a href="/insights" class="w-fit flex gap-2 items-center font-medium Medium-text text-[#10103E] hover:text-[#1739E5] Hover-effect">
               {{-- Arrow Left --}}
               <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
               <span>BACK</span>
            </a>
            <p class="flex items-center gap-2 font-helvena Medium-text text-[#606D80]">
               {{-- Calendar Icon --}}
               <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
               <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
            </p>
          </div>
          <div class="flex flex-col gap-8 xl:gap-10">
            <h1 class="font-bold Sub-heading Animate-heading uppercase lg:pr-[5%] xl:pr-[10%]">
                {{ $post->title }}
            </h1>
            <div class="w-full h-[500px] rounded-[24px] overflow-hidden">
                @php 
                    $featuredImage = $post->image ? asset('storage/' . $post->image) : asset('placeholder-image.svg');
                @endphp
                <img src="{{ $featuredImage }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
            </div>
          </div>
        </div>
        <div class="flex flex-col items-center">
          <div class="w-full max-w-[900px]">
             {{-- Post Content --}}
            <article class="font-helvena post-content text-[#606D80] text-lg leading-relaxed">
                 {!! $post->content !!}
            </article>
          </div>
        </div>
      </div>
    </div>
    
    <style>
        .post-content p {
            margin-bottom: 1.5rem;
        }
        .post-content h2, .post-content h3 {
            color: #10103E;
            font-weight: bold;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
    </style>
</x-layouts.app>
