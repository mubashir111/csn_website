<div class='Common-padding flex flex-col items-center bg-[#FFFFFF]'>
    <div class='w-full max-w-[1700px] pt-[50px] pb-[60px] md:pb-[70px] xl:pb-[80px]'
         x-data="{ shown: false }" x-intersect.once="shown = true"
         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
         class="transition-all duration-600 ease-out-smooth">
        <x-news-letter />
    </div>
</div>
