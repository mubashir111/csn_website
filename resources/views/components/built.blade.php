<div id="built-section" class="Common-padding flex flex-col items-center relative">
    <div class="w-full max-w-[1700px] pt-10 md:pt-14 xl:pt-16 pb-[50px] md:pb-[60px] xl:pb-[70px]"
         x-data="{ shown: false }" x-intersect.once="shown = true"
         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
         class="transition-all duration-600 ease-out-smooth">

        {{-- Mobile View (Stacked) --}}
        <div class="lg:hidden flex flex-col gap-10">
            @foreach([
                [
                    'number' => '1.',
                    'title' => 'SEARCH YOUR ROUTE',
                    'items' => ['Enter origin, destination, and cargo details', 'Instant access to live tariffs across global providers'],
                    'image' => 'Built-image-one.svg'
                ],
                [
                    'number' => '2.',
                    'title' => 'COMPARE AND QUOTE',
                    'items' => ['View real-time rates from multiple carriers side by side', 'Build accurate quotes in seconds, not hours'],
                    'image' => 'Built-image-two.svg'
                ],
                [
                    'number' => '3.',
                    'title' => 'BOOK AND CONFIRM',
                    'items' => ['Select preferred rate and book instantly', 'Immediate confirmation with complete booking details'],
                    'image' => 'Built-image-three.svg'
                ],
                [
                    'number' => '4.',
                    'title' => 'TRACK END TO END',
                    'items' => ['Monitor shipments with live status updates', 'One dashboard for complete visibility'],
                    'image' => 'Built-image-four.svg'
                ]
            ] as $step)
            <div class="flex flex-col gap-6">
                <div class="pl-4 border-l-2 border-[#1739E5] flex flex-col gap-2">
                    <p class="font-bold Medium-heading text-[#10103E]">{{ $step['number'] }}</p>
                    <p class="font-bold Medium-text text-[#1739E5]">{{ $step['title'] }}</p>
                    <div class="flex flex-col gap-1 font-helvena font-normal Medium-text">
                        @foreach($step['items'] as $item)
                        <div class="flex gap-2 items-center">
                            <div class="h-[5px] w-[5px] bg-[#CDE2F7] rounded-full shrink-0"></div>
                            <p class="text-[#606D80]">{{ $item }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-center bg-[#F1F6F8] rounded-[16px] p-6">
                    <img src="{{ asset($step['image']) }}" alt="{{ $step['title'] }}" class="w-full max-w-[300px] h-auto" />
                </div>
            </div>
            @endforeach
        </div>

        {{-- Desktop View (Scroll Jacked) --}}
        <div class="hidden lg:grid grid-cols-2 gap-10 xl:gap-14 2xl:gap-20" id="desktop-built-container">
            
            {{-- Left Column: Steps --}}
            <div class="w-full flex flex-col gap-5">
                @foreach([
                    ['num' => '1.', 'title' => 'SEARCH YOUR ROUTE', 'items' => ['Enter origin, destination, and cargo details', 'Instant access to live tariffs across global providers']],
                    ['num' => '2.', 'title' => 'COMPARE AND QUOTE', 'items' => ['View real-time rates from multiple carriers side by side', 'Build accurate quotes in seconds, not hours']],
                    ['num' => '3.', 'title' => 'BOOK AND CONFIRM', 'items' => ['Select preferred rate and book instantly', 'Immediate confirmation with complete booking details']],
                    ['num' => '4.', 'title' => 'TRACK END TO END', 'items' => ['Monitor shipments with live status updates', 'One dashboard for complete visibility']]
                ] as $index => $step)
                <div class="built-step relative" data-index="{{ $index }}">
                    <div class="absolute left-0 top-0 h-full w-[1.5px] bg-[#E6ECF2]"></div>
                    <div class="absolute left-0 top-0 w-[1.5px] bg-[#1739E5] transition-all duration-300 step-active-bar" style="height: {{ $index === 0 ? '100%' : '0%' }}"></div>
                    
                    <div class="ml-4 sm:ml-8 lg:ml-5 xl:ml-10 relative z-10 py-2 flex gap-4 sm:gap-8 lg:gap-5 xl:gap-10 items-center">
                        <p class="font-bold Medium-heading tracking-[1px] transition-colors duration-500 step-number {{ $index === 0 ? 'text-[#10103E]' : 'text-[#E6ECF2]' }}">
                            {{ $step['num'] }}
                        </p>
                        <div class="flex flex-col gap-2">
                            <p class="font-bold Medium-text tracking-[1px] transition-colors duration-500 step-title {{ $index === 0 ? 'text-[#1739E5]' : 'text-[#E6ECF2]' }}">
                                {{ $step['title'] }}
                            </p>
                            <div class="flex flex-col gap-1 font-helvena font-normal Medium-text">
                                @foreach($step['items'] as $item)
                                <div class="flex gap-2 items-center">
                                    <div class="shrink-0 transition-opacity duration-500">
                                        <div class="h-[5px] w-[5px] rounded-full transition-colors duration-500 step-bullet {{ $index === 0 ? 'bg-[#CDE2F7]' : 'bg-[#E6ECF2]' }}"></div>
                                    </div>
                                    <p class="transition-colors duration-500 step-text {{ $index === 0 ? 'text-[#606D80]' : 'text-[#E6ECF2]' }}">
                                        {{ $item }}
                                    </p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Right Column: Images --}}
            <div class="flex justify-center items-center bg-[#F1F6F8] rounded-[16px] relative overflow-hidden h-[500px]">
                 @foreach(['Built-image-one.svg', 'Built-image-two.svg', 'Built-image-three.svg', 'Built-image-four.svg'] as $index => $img)
                 <div class="absolute inset-0 flex justify-center items-center transition-all duration-300 built-image-container"
                      data-index="{{ $index }}"
                      style="opacity: {{ $index === 0 ? '1' : '0' }}; transform: scale({{ $index === 0 ? '1' : '0.95' }});">
                     <img src="{{ asset($img) }}" alt="Step Image" class="w-[420px] max-w-full h-auto">
                 </div>
                 @endforeach
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('built-section');
    const stepsCount = 4;
    let activeStep = 0;
    let isScrollLocked = false;
    let hasCompletedSteps = false;
    let throttleTimeout = null;
    let isThrottled = false;

    // Elements
    const stepElements = document.querySelectorAll('.built-step');
    const imageElements = document.querySelectorAll('.built-image-container');

    function updateUI(index) {
        // Update Images
        imageElements.forEach(el => {
            const i = parseInt(el.getAttribute('data-index'));
            if (i === index) {
                el.style.opacity = '1';
                el.style.transform = 'scale(1)';
            } else {
                el.style.opacity = '0';
                el.style.transform = 'scale(0.95)';
            }
        });

        // Update Steps
        stepElements.forEach(el => {
            const i = parseInt(el.getAttribute('data-index'));
            const activeBar = el.querySelector('.step-active-bar');
            const number = el.querySelector('.step-number');
            const title = el.querySelector('.step-title');
            const bullets = el.querySelectorAll('.step-bullet');
            const texts = el.querySelectorAll('.step-text');

            if (i === index) {
                activeBar.style.height = '100%';
                number.classList.replace('text-[#E6ECF2]', 'text-[#10103E]');
                title.classList.replace('text-[#E6ECF2]', 'text-[#1739E5]');
                bullets.forEach(b => b.classList.replace('bg-[#E6ECF2]', 'bg-[#CDE2F7]'));
                texts.forEach(t => t.classList.replace('text-[#E6ECF2]', 'text-[#606D80]'));
            } else {
                activeBar.style.height = '0%';
                number.classList.replace('text-[#10103E]', 'text-[#E6ECF2]');
                title.classList.replace('text-[#1739E5]', 'text-[#E6ECF2]');
                bullets.forEach(b => b.classList.replace('bg-[#CDE2F7]', 'bg-[#E6ECF2]'));
                texts.forEach(t => t.classList.replace('text-[#606D80]', 'text-[#E6ECF2]'));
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
        const tolerance = 100;

        const isCentered = rect.top <= center + tolerance && rect.bottom >= center - tolerance;

        const deltaY = event.deltaY;
        const atFirst = activeStep === 0;
        const atLast = activeStep === stepsCount - 1;

        if (!isCentered) {
            if (isScrollLocked) {
                isScrollLocked = false;
                document.body.style.overflow = '';
            }
            return;
        }

        if (!isScrollLocked) {
           isScrollLocked = true;
           document.body.style.overflow = 'hidden';
        }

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
