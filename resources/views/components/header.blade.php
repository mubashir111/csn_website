@props([])

<div x-data="{ isMobileMenuOpen: false }" class="Fixed-navbar w-full mt-5 Common-padding flex flex-col items-center z-50">
    <div class="w-full max-w-[1700px]">
        <nav class="h-[50px] md:h-[55px] xl:h-[64px] xl:pl-5 2xl:pl-[30px] xl:pr-5 2xl:pr-[30px] bg-[#E6ECF2] backdrop-blur-[20px] rounded-[10px] xl:rounded-[16px] flex items-center justify-between px-4 xl:px-0 relative">
            
            {{-- Desktop Left Side (Nav) --}}
            <div class="hidden xl:flex gap-5 lg:gap-[30px] items-center">
                @foreach([
                    ['href' => '/benefits', 'name' => 'BENEFITS'],
                    ['href' => '/insights', 'name' => 'INSIGHTS'],
                    ['href' => '/about', 'name' => 'ABOUT'],
                    ['href' => '/contact', 'name' => 'CONTACT'],
                ] as $item)
                        {{-- Active state logic: if path matches href exactly or starts with it (for nested) --}}
                        @php
                        $isActive = request()->is(trim($item['href'], '/')) || request()->is(trim($item['href'], '/') . '/*');
                        @endphp
                    <a href="{{ $item['href'] }}" 
                        class="w-fit font-semibold Small-text tracking-[1px] {{ $isActive ? 'text-[#1739E5]' : 'text-[#10103E] hover:text-[#1739E5] Hover-effect' }}">
                        {{ $item['name'] }}
                    </a>
                @endforeach
            </div>

            {{-- Brand --}}
            <div class="max-w-fit shrink-0">
                <a href="/" class="cursor-pointer">
                    <img src="{{ asset('Csn-logo.svg') }}" alt="CSN" width="103" height="37" class="w-[90px]" />
                </a>
            </div>

            {{-- Desktop Right Side --}}
            <div class="hidden xl:flex items-center gap-5 lg:gap-[30px]">
                @foreach([
                    ['href' => '/quote', 'name' => 'QUOTE'],
                    ['href' => '/track', 'name' => 'TRACK'],
                ] as $item)
                     @php
                        $isActive = request()->is(trim($item['href'], '/')) || request()->is(trim($item['href'], '/') . '/*');
                     @endphp
                    <a href="{{ $item['href'] }}" class="w-fit font-semibold Small-text tracking-[1px] {{ $isActive ? 'text-[#1739E5]' : 'text-[#10103E] hover:text-[#1739E5] Hover-effect' }}">
                        {{ $item['name'] }}
                    </a>
                @endforeach
                
                <a href="https://app.csnportal.com/" target='_blank' class='w-fit font-semibold Small-text tracking-[1px] text-[#10103E] hover:text-[#1739E5] Hover-effect'>
                    LOGIN
                </a>
                <a href="/interest" class='w-fit py-3 px-7 font-semibold Small-text BD-button whitespace-nowrap'>
                    JOIN NOW
                </a>
            </div>

            {{-- Mobile Toggle --}}
            <div class="xl:hidden flex justify-end">
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="text-[#10103E] focus:outline-none">
                     {{-- Hamburger Icon --}}
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                      </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile Menu --}}
        <div x-show="isMobileMenuOpen" 
             x-transition 
             @click.away="isMobileMenuOpen = false"
             style="display: none;"
             class="xl:hidden absolute top-[70px] left-0 right-0 bg-white rounded-lg shadow-lg mx-4 p-6 z-40 flex flex-col gap-4">
             
            <div class="flex flex-col gap-4">
                @foreach([
                    ['href' => '/benefits', 'name' => 'BENEFITS'],
                    ['href' => '/insights', 'name' => 'INSIGHTS'],
                    ['href' => '/about', 'name' => 'ABOUT'],
                    ['href' => '/contact', 'name' => 'CONTACT'],
                    ['href' => '/quote', 'name' => 'QUOTE'],
                    ['href' => '/track', 'name' => 'TRACK'],
                ] as $item)
                     @php
                        $isActive = request()->is(trim($item['href'], '/'));
                     @endphp
                    <a href="{{ $item['href'] }}" class="w-fit font-semibold Small-text tracking-[1px] {{ $isActive ? 'text-[#1739E5]' : 'text-[#10103E] hover:text-[#1739E5] Hover-effect' }}">
                        {{ $item['name'] }}
                    </a>
                @endforeach
                <a href="https://app.csnportal.com/" target='_blank' class='w-fit font-semibold Small-text tracking-[1px] text-[#10103E] hover:text-[#1739E5] Hover-effect'>
                    LOGIN
                </a>
            </div>
            <div class="mt-2">
                 <a href="/interest" class='w-fit py-3 px-7 font-semibold Small-text BD-button'>
                    JOIN NOW
                </a>
            </div>
        </div>
    </div>
</div>
