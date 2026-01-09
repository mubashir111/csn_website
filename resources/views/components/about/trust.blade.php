<div class='pt-[50px] md:pt-[60px] xl:pt-[70px] pb-10 md:pb-[50px] xl:pb-[60px] flex flex-col gap-10 md:gap-14 xl:gap-16 items-center'>
    <div>
        <div class='flex flex-col gap-4 items-center'>
            <h3 class='font-bold Main-heading Animate-heading text-center'>
                WHY THOUSANDS TRUST CSN
            </h3>
            <p class='px-3 max-w-[570px] md:max-w-[600px] lg:max-w-[710px] xl:max-w-[780px] flex flex-col items-center font-helvena font-normal Hero-sub-text text-[#606D80] text-center'>
                Forwarders choose CSN because it strips out cost, delays and noise. Real-time tariffs, instant rates, live schedules and transparent pricing. All inside one workflow.
            </p>
        </div>
    </div>
    <div class='flex flex-col gap-6 md:gap-8 lg:gap-4 items-start lg:items-center w-full'>
        <div class='grid grid-cols-1 sm:grid-cols-2 gap-6 md:gap-8 lg:gap-[120px] xl:gap-[260px]'>
            {{-- Card 1 --}}
            <div>
                <div class='flex lg:flex-row flex-row-reverse gap-4 lg:gap-5 xl:gap-7 items-center'>
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold tracking-[1px] Medium-text text-[#1739E5] text-left lg:text-right'>
                            MODERN FREIGHT TECH
                        </p>
                        <p class='max-w-[290px] font-helvena font-normal Medium-text text-[#606D80] text-left lg:text-right'>
                            Live tariffs, instant A2A and D2D pricing and a single console for every route.
                        </p>
                    </div>
                    <div class='w-fit p-3 bg-[#F1F6F8] rounded-[16px]'>
                        <img src="{{ asset('About-trust-icon-one.svg') }}" alt="Icon" width="64" height="64" class='w-[50px] shrink-0' />
                    </div>
                </div>
            </div>
            {{-- Card 2 --}}
            <div>
                <div class='flex gap-4 lg:gap-5 xl:gap-7 items-center'>
                    <div class='w-fit p-3 bg-[#F1F6F8] rounded-[16px]'>
                         <img src="{{ asset('About-trust-icon-two.svg') }}" alt="Icon" width="64" height="64" class='w-[50px] shrink-0' />
                    </div>
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold tracking-[1px] Medium-text text-[#1739E5] text-left'>
                            EXPERT-BUILT WORKFLOWS
                        </p>
                        <p class='max-w-[300px] font-helvena font-normal Medium-text text-[#606D80] text-left'>
                            Designed by freight operators. Zero fluff. Only the steps that move cargo.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Central Image --}}
        <div class='hidden lg:block'>
            <img src="{{ asset('About-trust-image.svg') }}" alt="Image" width="514" height="200" class='w-[200px] xl:w-[350px]' />
        </div>

        <div class='lg:-mt-[25px] xl:-mt-[50px] grid grid-cols-1 sm:grid-cols-2 gap-6 md:gap-8 lg:gap-[120px] xl:gap-[260px]'>
            {{-- Card 3 --}}
            <div>
                <div class='flex lg:flex-row flex-row-reverse gap-4 lg:gap-5 xl:gap-7 items-center'>
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold tracking-[1px] Medium-text text-[#1739E5] text-left lg:text-right'>
                            TRANSPARENT AND FREE
                        </p>
                        <p class='max-w-[290px] font-helvena font-normal Medium-text text-[#606D80] text-left lg:text-right'>
                            No licence fees, no gate fees, no platform tax. Keep the margin you earn.
                        </p>
                    </div>
                    <div class='w-fit p-3 bg-[#F1F6F8] rounded-[16px]'>
                        <img src="{{ asset('About-trust-icon-three.svg') }}" alt="Icon" width="64" height="64" class='w-[50px] shrink-0' />
                    </div>
                </div>
            </div>
            {{-- Card 4 --}}
            <div>
                <div class='flex gap-4 lg:gap-5 xl:gap-7 items-center'>
                    <div class='w-fit p-3 bg-[#F1F6F8] rounded-[16px]'>
                        <img src="{{ asset('About-trust-icon-four.svg') }}" alt="Icon" width="64" height="64" class='w-[50px] shrink-0' />
                    </div>
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold tracking-[1px] Medium-text text-[#1739E5] text-left'>
                            GLOBAL PARTNER ACCESS
                        </p>
                        <p class='max-w-[300px] font-helvena font-normal Medium-text text-[#606D80] text-left'>
                            Verified partners and wholesale capacity across key trade lanes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
