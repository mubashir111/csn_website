<div class='Common-padding flex flex-col items-center bg-[#FFFFFF]'>
    <div class='w-full max-w-[1700px] py-[50px] md:py-[60px] xl:py-[70px] flex flex-col items-center gap-10 md:gap-14 xl:gap-16'>
        
        {{-- Heading --}}
        <div x-data="{ shown: false }" x-intersect.once="shown = true" 
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="transition-all duration-600 ease-out-smooth">
            <div class='flex flex-col gap-3 md:gap-4 items-center'>
                <h3 class='font-bold Main-heading Animate-heading text-center'>
                    CSN FOR FORWARDERS
                </h3>
                <p class='max-w-[480px] md:max-w-[510px] xl:max-w-[560px] font-helvena font-normal Hero-sub-text text-[#606D80] text-center'>
                    CSN gives forwarders the tools usually reserved for the industry giants, for free.
                </p>
            </div>
        </div>

        {{-- Grid Content --}}
        <div class='w-full flex flex-col gap-4 xl:gap-5'>
            
            {{-- Row 1 --}}
            <div class='grid grid-cols-1 lg:grid-cols-2 gap-4 xl:gap-5'>
                <div class='w-full grid grid-cols-1 sm:grid-cols-2 gap-4 xl:gap-5'>
                    {{-- Card 1 --}}
                    <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transition-all duration-600 delay-300 ease-out-smooth">
                        <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                            <div class='absolute Forwarders-cardOne-background -z-10'></div>
                            <div class='w-full p-3 md:p-5 xl:p-6'>
                                <p class='max-w-[190px] font-bold Forwarders-card-text text-[#10103E]'>
                                    SINGLE-CURRENCY BILLING
                                </p>
                            </div>
                        </div>
                    </div>
                    {{-- Card 2 --}}
                    <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transition-all duration-600 delay-[600ms] ease-out-smooth">
                        <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                            <div class='absolute Forwarders-cardTwo-background -z-10'></div>
                            <div class='w-full p-3 md:p-5 xl:p-6'>
                                <p class='max-w-[210px] font-bold Forwarders-card-text text-[#FFFFFF]'>
                                    SINGLE AIR WAYBILL, MULTI-CARRIER SOLUTIONS
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Card 3 --}}
                <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transition-all duration-600 delay-[900ms] ease-out-smooth">
                    <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                        <div class='absolute Forwarders-cardThree-background -z-10'></div>
                        <div class='w-full p-3 md:p-5 xl:p-6'>
                            <p class='font-bold Forwarders-card-text text-[#10103E]'>
                                TRUE CROSS-TRADE FREEDOM
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Row 2 --}}
            <div class='grid grid-cols-1 lg:grid-cols-2 gap-4 xl:gap-5'>
                {{-- Card 4 --}}
                <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transition-all duration-600 delay-[1200ms] ease-out-smooth">
                    <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                        <div class='absolute Forwarders-cardFour-background -z-10'></div>
                        <div class='w-full p-3 md:p-5 xl:p-6'>
                            <p class='font-bold Forwarders-card-text text-[#10103E]'>
                                500+ FORWARDERS CONNECTED
                            </p>
                        </div>
                    </div>
                </div>
                <div class='w-full grid grid-cols-1 sm:grid-cols-2 gap-4 xl:gap-5'>
                    {{-- Card 5 --}}
                    <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transition-all duration-600 delay-[1500ms] ease-out-smooth">
                        <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                             <div class='absolute Forwarders-cardFive-background -z-10'></div>
                            <div class='w-full p-3 md:p-5 xl:p-6'>
                                <p class='max-w-[160px] font-bold Forwarders-card-text text-[#10103E]'>
                                    150+ COUNTRIES COVERED
                                </p>
                            </div>
                        </div>
                    </div>
                    {{-- Card 6 --}}
                    <div x-data="{ shown: false }" x-intersect.once="shown = true" 
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transition-all duration-600 delay-[1800ms] ease-out-smooth">
                        <div class='w-full h-[200px] md:h-[250px] xl:h-[300px] relative overflow-hidden rounded-[16px] z-0'>
                             <div class='absolute Forwarders-cardSix-background -z-10'></div>
                            <div class='w-full p-3 md:p-5 xl:p-6'>
                                <p class='max-w-[160px] font-bold Forwarders-card-text text-[#FFFFFF]'>
                                    6,000+ ROUTES ACCESSIBLE
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Buttons --}}
        <div class='flex flex-wrap gap-4 items-center justify-center'>
            <a href="/interest" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button'>
                JOIN CSN
            </a>
            <a href="/benefits" class='w-fit py-[13px] px-7 font-semibold Small-text Border-button'>
                BENEFITS OF CSN
            </a>
        </div>
    </div>
</div>
