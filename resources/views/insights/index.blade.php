<x-layouts.app>
    <div class='flex flex-col'>
        <div class='relative overflow-hidden z-0'>
            <div class='absolute rounded-[16px] -z-10 w-full h-full bg-[#10103E]' style="background-image: url('{{ asset('Insights-bg-image.png') }}'); background-size: cover; background-position: center;"></div>
             <div class="absolute inset-0 bg-gradient-to-b from-[#10103E] via-[#1739E5] to-[#4B86EB] -z-20 opacity-90"></div>

            <div class='Common-padding flex flex-col items-center relative z-10'>
                <div class='w-full max-w-[1700px] pt-[170px] md:pt-[200px] xl:pt-[240px] pb-[140px] md:pb-[160px] xl:pb-[180px] flex flex-col gap-5 xl:gap-6 items-center'>
                    <div>
                        <h3 class='flex flex-col font-bold Main-heading text-[#FFFFFF] text-center'>
                            <span>STAY AHEAD IN THE</span> <span>WORLD OF DIGITAL FREIGHT</span>
                        </h3>
                    </div>
                    <div>
                        <p class='max-w-[490px] md:max-w-[520px] xl:max-w-[570px] font-helvena font-normal Hero-sub-text text-[#FFFFFF] text-center'>
                            Discover updates, expert insights, and deep dive articles on global forwarding and supply chain innovation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class='Common-padding flex flex-col items-center bg-[#FFFFFF]'>
            <div class='w-full max-w-[1700px] pt-[60px] md:pt-[70px] xl:pt-[80px] pb-[70px] md:pb-[80px] xl:pb-[100px]'>
                <div>
                     <x-news-letter />
                </div>
                <div>
                    <x-insights.weeks :posts="$weeksInsights" />
                </div>
                <div>
                    <x-insights.past :paginator="$paginator" />
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
