<x-layouts.app>
    <div class='flex flex-col'>
        <div class='Common-padding flex flex-col items-center bg-gradient-to-b from-[#F1F6F8] via-[#FFFFFF] to-[#FFFFFF]'>
            <div class='w-full max-w-[1700px] pt-[90px] md:pt-[100px] xl:pt-[110px]'>
                <div class='relative overflow-hidden border-[2px] border-[#E6ECF2] rounded-[16px] z-0'>
                    <div class='absolute rounded-[16px] -z-10 w-full h-full bg-[#FFFFFF]' style="background-image: url('{{ asset('AboutUs-bg-image.svg') }}'); background-size: cover;"></div>
                    <div class='px-3 md:px-7 xl:px-10 py-[60px] md:py-[80px] xl:py-[90px] flex flex-col gap-3 md:gap-4 items-center'>
                        <div>
                            <h3 class='max-w-[440px] md:max-w-[490px] xl:max-w-[560px] font-bold Main-heading Animate-heading text-center uppercase'>
                                Built by freight people for freight people
                            </h3>
                        </div>
                        <div>
                            <div class='flex flex-col gap-10 items-center'>
                                <p class='max-w-[720px] xl:max-w-[840px] font-helvena font-normal Hero-sub-text text-[#606D80] text-center'>
                                    Independent forwarders have been held back by closed systems, licence fees and tools built for multinationals. We built CSN to break that model. A free, open freight platform built by freight people, for freight people.
                                </p>
                                <div class='flex flex-wrap gap-4 items-center justify-center z-10 '>
                                    <a href="/interest" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button'>
                                        JOIN FREE NOW
                                    </a>
                                    <a href="/benefits" class='w-fit py-[13px] px-7 font-semibold Small-text Border-button'>
                                        BENEFITS OF CSN
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class='Common-padding flex flex-col items-center bg-[#FFFFFF]'>
            <div class='w-full max-w-[1700px]'>
                <div>
                    <x-about.mission />
                </div>
                <div>
                     <x-about.trust />
                </div>
                <div>
                     <x-about.numbers />
                </div>
                <div class='pt-[50px] md:pt-[60px] xl:pt-[70px] pb-[80px] md:pb-[90px] xl:pb-[100px]'>
                    <x-news-letter />
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
