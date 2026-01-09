@php
    $steps = [
        [
            'title' => 'SINGLE-CURRENCY BILLING',
            'textOne' => 'ONE SHIPMENT. ONE CURRENCY. ZERO FX HEADACHES.',
            'textTwo' => 'Global cargo shouldn\'t leave you juggling exchange rates. CSN handles every forex step behind the scenes and invoices you in your chosen currency, giving you clean, predictable costing on every job.',
            'image' => 'Benefits-image-one.svg'
        ],
        [
            'title' => 'TRUE CROSS-TRADE FREEDOM',
            'textOne' => 'MOVE CARGO BETWEEN ANY TWO COUNTRIES, NO MATTER WHERE YOU ARE.',
            'textTwo' => 'Most platforms limit you to shipping from your own market. CSN removes that barrier entirely. Quote, book and move freight between two foreign countries with the same ease as your home lane.',
            'image' => 'Benefits-image-two.svg'
        ],
        [
            'title' => 'CSN AIR WAYBILLS',
            'textOne' => 'CSN CONTROLS THE COMMERCIAL RIGHTS FOR TWO AIRLINE PARTNERS. THIS HAS ALLOWED US TO BUILD A MARKET LEADING INTERLINE PROGRAMME',
            'textTwo' => 'Forwarders shouldn\'t be blocked by admin. With CSN you can ship using our AWBs, on our airline partners, using industry compliant conventions across the world. Your cargo flies without friction.',
            'image' => 'Benefits-image-three.svg'
        ],
        [
            'title' => '500+ FORWARDERS CONNECTED',
            'textOne' => 'A GLOBAL COMMUNITY BUILT BY THE INDUSTRY, FOR THE INDUSTRY.',
            'textTwo' => 'Join a fast-growing network of independent forwarders already using CSN to quote faster, win more, and compete with scale players.',
            'image' => 'Benefits-image-four.svg'
        ],
        [
            'title' => '150+ COUNTRIES COVERED',
            'textOne' => 'YOUR REACH BECOMES TRULY GLOBAL FROM DAY ONE.',
            'textTwo' => 'With CSN you operate like a multinational. Access partners, lanes and capacity across more than 150 countries without barriers or brokers.',
            'image' => 'Benefits-image-five.svg'
        ],
        [
            'title' => '10,000+ ROUTES ACCESSIBLE',
            'textOne' => 'EVERY MAJOR LANE. EVERY KEY CORRIDOR. ALWAYS AT YOUR FINGERTIPS.',
            'textTwo' => 'Instant access to more than 10,000 tradelanes means you can price, plan and execute shipments anywhere the market demands.',
            'image' => 'Benefits-image-six.svg'
        ]
    ];
@endphp

<div id="benefits-section" class="w-full">
    {{-- Mobile View (Stacked) --}}
    <div class="lg:hidden flex flex-col gap-10">
        @foreach($steps as $step)
        <div class="pl-4 sm:pl-8 py-2 border-l-[1.5px] border-[#1739E5] flex flex-col gap-2">
            <p class="font-bold Medium-text tracking-[1px] text-[#1739E5]">
                {{ $step['title'] }}
            </p>
            <div class="flex flex-col gap-4 md:gap-5">
                <span class="font-normal Small-text text-[#606D80]">{{ $step['textOne'] }}</span>
                <span class="font-helvena font-normal Medium-text text-[#10103E] pr-[5%] md:pr-[10%]">{{ $step['textTwo'] }}</span>
            </div>
            <div class="mt-4">
                <img src="{{ asset($step['image']) }}" alt="{{ $step['title'] }}" class="w-full max-w-[500px] h-auto rounded-[16px]" />
            </div>
        </div>
        @endforeach
    </div>

    {{-- Desktop View (Compact Interactive with Scroll Lock) --}}
    <div class="hidden lg:block w-full" id="desktop-benefits-container">
         
         <div class="w-full grid grid-cols-2 gap-10 xl:gap-14 2xl:gap-20 items-start">
            
            {{-- Left Column: Tabs --}}
            <div class="flex flex-col gap-5">
                @foreach($steps as $index => $step)
                <div class="benefits-step relative pl-10 cursor-pointer" 
                     data-index="{{ $index }}">
                    
                    {{-- Borders --}}
                    <div class="absolute left-0 top-0 h-full w-[1.5px] bg-[#E6ECF2]"></div>
                    <div class="absolute left-0 top-0 w-[1.5px] bg-[#1739E5] transition-all duration-300 step-active-bar"
                         style="height: {{ $index === 0 ? '100%' : '0%' }}; opacity: {{ $index === 0 ? '1' : '0' }};"></div>

                    <div class="relative z-10 py-2 flex flex-col gap-2">
                        <p class="font-bold Medium-text tracking-[1px] transition-colors duration-300 step-title {{ $index === 0 ? 'text-[#1739E5]' : 'text-[#E6ECF2] hover:text-[#B0BCC8]' }}">
                            {{ $step['title'] }}
                        </p>
                        
                        {{-- Description content (Accordion style) --}}
                        <div class="overflow-hidden transition-all duration-500 step-content"
                             style="max-height: {{ $index === 0 ? '500px' : '0px' }}; opacity: {{ $index === 0 ? '1' : '0' }}; transform: {{ $index === 0 ? 'translateY(0)' : 'translateY(-8px)' }};">
                            <div class="flex flex-col gap-4 xl:gap-5 pt-2">
                                <span class="font-normal Small-text text-[#606D80] pr-[10%]">{{ $step['textOne'] }}</span>
                                <span class="font-helvena font-normal Medium-text text-[#10103E] pr-[10%]">{{ $step['textTwo'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Right Column: Images --}}
            <div class="relative flex justify-end items-start h-[500px]">
                @foreach($steps as $index => $step)
                <div class="absolute inset-0 flex justify-end items-start transition-all duration-500 ease-in-out benefits-image-container"
                     data-index="{{ $index }}"
                     style="opacity: {{ $index === 0 ? '1' : '0' }}; transform: scale({{ $index === 0 ? '1' : '0.95' }}); z-index: {{ $index === 0 ? '10' : '0' }};">
                    <img src="{{ asset($step['image']) }}" 
                         class="w-[500px] h-auto rounded-[16px] shadow-lg"
                         alt="{{ $step['title'] }}" />
                </div>
                @endforeach
            </div>

         </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('benefits-section');
    const stepsCount = {{ count($steps) }};
    let activeStep = 0;
    let isScrollLocked = false;
    let hasCompletedSteps = false;
    let isThrottled = false;

    // Elements
    const stepElements = document.querySelectorAll('.benefits-step');
    const imageElements = document.querySelectorAll('.benefits-image-container');

    // Click handler for direct navigation
    stepElements.forEach(el => {
        el.addEventListener('click', () => {
            const index = parseInt(el.getAttribute('data-index'));
            activeStep = index;
            if (activeStep === stepsCount - 1) hasCompletedSteps = true;
            updateUI(activeStep);
        });
    });

    function updateUI(index) {
        // Update Images
        imageElements.forEach(el => {
            const i = parseInt(el.getAttribute('data-index'));
            if (i === index) {
                el.style.opacity = '1';
                el.style.transform = 'scale(1)';
                el.style.zIndex = '10';
            } else {
                el.style.opacity = '0';
                el.style.transform = 'scale(0.95)';
                el.style.zIndex = '0';
            }
        });

        // Update Steps
        stepElements.forEach(el => {
            const i = parseInt(el.getAttribute('data-index'));
            const activeBar = el.querySelector('.step-active-bar');
            const title = el.querySelector('.step-title');
            const content = el.querySelector('.step-content');

            if (i === index) {
                activeBar.style.height = '100%';
                activeBar.style.opacity = '1';
                
                title.classList.remove('text-[#E6ECF2]', 'hover:text-[#B0BCC8]');
                title.classList.add('text-[#1739E5]');

                content.style.maxHeight = '500px';
                content.style.opacity = '1';
                content.style.transform = 'translateY(0)';
            } else {
                activeBar.style.height = '0%';
                activeBar.style.opacity = '0';
                
                title.classList.add('text-[#E6ECF2]', 'hover:text-[#B0BCC8]');
                title.classList.remove('text-[#1739E5]');

                content.style.maxHeight = '0px';
                content.style.opacity = '0';
                content.style.transform = 'translateY(-8px)';
            }
        });
    }

    // Wheel Handler
    function handleWheel(event) {
        // Only run on desktop (lg and up)
        if (window.innerWidth < 1024) return;

        const rect = section.getBoundingClientRect();
        const viewportHeight = window.innerHeight;
        const center = viewportHeight / 2;
        const tolerance = 150; // Increased tolerance for easier catching

        const isCentered = rect.top <= center + tolerance && rect.bottom >= center - tolerance;

        const deltaY = event.deltaY;
        const atFirst = activeStep === 0;
        const atLast = activeStep === stepsCount - 1;

        // If not in "active zone", unlock and let scroll happen
        if (!isCentered) {
            if (isScrollLocked) {
                isScrollLocked = false;
                document.body.style.overflow = '';
            }
            return;
        }

        // Section is centered, lock scroll
        if (!isScrollLocked) {
           isScrollLocked = true;
           document.body.style.overflow = 'hidden';
        }

        // If at boundaries and has seen all, allow exit
        if (hasCompletedSteps) {
            if ((deltaY > 0 && atLast) || (deltaY < 0 && atFirst)) {
                isScrollLocked = false;
                document.body.style.overflow = '';
                return;
            }
        }

        event.preventDefault();

        if (isThrottled) return;

        if (deltaY > 0 && !atLast) {
            activeStep++;
            if (activeStep === stepsCount - 1) hasCompletedSteps = true;
            updateUI(activeStep);
            isThrottled = true;
            setTimeout(() => isThrottled = false, 450);
        } else if (deltaY < 0 && !atFirst) {
            activeStep--;
            updateUI(activeStep);
            isThrottled = true;
            setTimeout(() => isThrottled = false, 450);
        }
    }

    window.addEventListener('wheel', handleWheel, { passive: false });
});
</script>
