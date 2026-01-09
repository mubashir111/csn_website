<x-layouts.app>
   <div class='flex flex-col'>
        <div class='relative overflow-hidden z-0'>
            <div class='absolute rounded-[16px] -z-10 w-full h-full bg-[#10103E]' style="background-image: url('{{ asset('Benefits-bg-image.png') }}'); background-size: cover; background-position: center;"></div>
            {{-- Note: Original had 'Benefits-background' class which likely applied gradient/image. Replaced with likely image logic or class if exists. --}}
            {{-- Checking app.css earlier, Benefits-background had specific gradient. Let's use that if possible. --}}
            <div class="absolute inset-0 bg-gradient-to-b from-[#10103E] via-[#1739E5] to-[#4B86EB] -z-20 opacity-90"></div>
            
            <div class='Common-padding flex flex-col items-center relative z-10'>
                <div class='w-full max-w-[1700px] pt-[170px] md:pt-[200px] xl:pt-[240px] pb-[140px] md:pb-[160px] xl:pb-[180px] flex flex-col gap-5 xl:gap-6 items-center'>
                    <div>
                        <h3 class='flex flex-col font-bold Main-heading text-[#FFFFFF] text-center'>
                            <span>THE NETWORK</span> <span>THAT WORKS FOR YOU</span>
                        </h3>
                    </div>
                    <div>
                        <p class='flex flex-col font-helvena font-normal Hero-sub-text text-[#FFFFFF] text-center'>
                            <span>Your advantage on every lane.</span> <span>Built for forwarders who move fast.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class='Common-padding flex flex-col items-center bg-[#FFFFFF]'>
            <div class='w-full max-w-[1700px] pt-[20px] md:pt-[30px] xl:pt-[40px] pb-[70px] md:pb-[80px] xl:pb-[100px] flex flex-col gap-[100px] md:gap-[120px] xl:gap-[140px]'>
                <div class='flex flex-col gap-10 md:gap-14 xl:gap-16 items-center'>
                    <div>
                        <div class='flex flex-col gap-3 md:gap-4 items-center'>
                            <h3 class='font-bold Main-heading Animate-heading text-center'>
                                CSN FOR FORWARDERS
                            </h3>
                            <p class='max-w-[480px] md:max-w-[510px] xl:max-w-[560px] font-helvena font-normal Hero-sub-text text-[#606D80] text-center'>
                                CSN gives forwarders the tools usually reserved for the industry giants, for free.
                            </p>
                        </div>
                    </div>

                    <div class='w-full'>
                        <x-benefits.animation />
                    </div>
                    <div class='flex flex-wrap gap-4 items-center justify-center'>
                        <a href="/interest" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button'>
                            JOIN FREE NOW
                        </a>
                    </div>
                </div>
                <div>
                     <x-news-letter />
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
