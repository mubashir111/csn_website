<div class='flex flex-col items-center bg-gradient-to-b from-[#0e142f] via-[#1739E5] to-[#4B86EB] z-0'>
    <div class='w-full max-w-[1700px] pt-[140px] md:pt-[150px] xl:pt-[170px] flex flex-col items-center'>
      <div class='Common-padding flex flex-col gap-3 md:gap-4 items-center'>
        
        {{-- Heading --}}
        {{-- Heading --}}
        <div x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)" 
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="opacity-0 translate-y-12 transition-all duration-1000 ease-out-smooth">
          <h1 class='max-w-[490px] md:max-w-[550px] xl:max-w-[690px] font-bold Main-heading text-[#FFFFFF] text-center'>
            WORLD'S FIRST FREE DIGITAL FREIGHT PLATFORM
          </h1>
        </div>

        {{-- Sub-section --}}
        {{-- Sub-section --}}
        <div class='z-10 opacity-0 translate-y-12 transition-all duration-1000 delay-300 ease-out-smooth' 
             x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)"
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
            <div class='flex flex-col gap-10 items-center'>
              <p class='px-3 max-w-[570px] md:max-w-[600px] xl:max-w-[660px] font-helvena font-normal Hero-sub-text text-[#CDE2F7] text-center'>
                One platform. One global network. Zero fees. Instant quotes. The new era of freight forwarding starts here.
              </p>
              <div class='flex flex-wrap gap-3 xl:gap-4 items-center justify-center z-10'>
                <a href="/interest" class='w-fit py-3.5 px-7 font-semibold Small-text LD-button'>
                  JOIN CSN
                </a>
                <a href="/benefits" class='w-fit py-[13px] px-7 font-semibold Small-text Border-button'>
                  BENEFITS OF CSN
                </a>
              </div>
            </div>
        </div>

      </div>

      {{-- World Map (Generated SVG) --}}
      <!-- Added mask-image to fade it out at the bottom like the original -->
      <div class='-mt-[70px] sm:-mt-[30px] xl:-mt-[70px] z-0 w-full flex justify-center pointer-events-none select-none relative'>
        <img src="{{ asset('map.svg') }}" alt="World Map" class="w-full max-w-[1100px] h-auto [mask-image:linear-gradient(to_bottom,transparent,white_10%,white_90%,transparent)]" />
        <div class="absolute inset-0 w-full h-full flex justify-center">
            <svg viewBox="0 0 800 400" class="w-full max-w-[1100px] h-auto pointer-events-none select-none">
                <defs><linearGradient id="path-gradient" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="white" stop-opacity="0"></stop><stop offset="5%" stop-color="#CDE2F7" stop-opacity="1"></stop><stop offset="95%" stop-color="#CDE2F7" stop-opacity="1"></stop><stop offset="100%" stop-color="white" stop-opacity="0"></stop></linearGradient></defs>
                <g><path class="animate-draw-lines" d="M 67.79177777777781 57.33155555555555 Q 102.51400000000001 7.331555555555553 137.2362222222222 124.32844444444446" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                <g><path class="animate-draw-lines" style="animation-delay: 0.5s" d="M 67.79177777777781 57.33155555555555 Q 180.6826666666667 7.331555555555553 293.5735555555556 235.10555555555555" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                <g><path class="animate-draw-lines" style="animation-delay: 1.0s" d="M 293.5735555555556 235.10555555555555 Q 336.63200000000006 63.95044444444446 379.6904444444445 113.95044444444446" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                <g><path class="animate-draw-lines" style="animation-delay: 1.5s" d="M 399.716 85.53911111111113 Q 485.6457777777778 35.539111111111126 571.5755555555556 136.41355555555555" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                <g><path class="animate-draw-lines" style="animation-delay: 2.0s" d="M 571.5755555555556 136.41355555555555 Q 632.3558888888889 54.14844444444445 693.1362222222222 104.14844444444445" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                <g><path class="animate-draw-lines" style="animation-delay: 2.5s" d="M 571.5755555555556 136.41355555555555 Q 526.701 86.41355555555555 481.82644444444446 202.87133333333335" fill="none" stroke="url(#path-gradient)" stroke-width="1" stroke-linecap="round" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"></path></g>
                
                <g><g><circle cx="67.79177777777781" cy="57.33155555555555" r="2" fill="#CDE2F7"></circle><circle cx="67.79177777777781" cy="57.33155555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="137.2362222222222" cy="124.32844444444446" r="2" fill="#CDE2F7"></circle><circle cx="137.2362222222222" cy="124.32844444444446" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g><g><g><circle cx="67.79177777777781" cy="57.33155555555555" r="2" fill="#CDE2F7"></circle><circle cx="67.79177777777781" cy="57.33155555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="293.5735555555556" cy="235.10555555555555" r="2" fill="#CDE2F7"></circle><circle cx="293.5735555555556" cy="235.10555555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g><g><g><circle cx="293.5735555555556" cy="235.10555555555555" r="2" fill="#CDE2F7"></circle><circle cx="293.5735555555556" cy="235.10555555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="379.6904444444445" cy="113.95044444444446" r="2" fill="#CDE2F7"></circle><circle cx="379.6904444444445" cy="113.95044444444446" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g><g><g><circle cx="399.716" cy="85.53911111111113" r="2" fill="#CDE2F7"></circle><circle cx="399.716" cy="85.53911111111113" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7"></circle><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g><g><g><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7"></circle><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="693.1362222222222" cy="104.14844444444445" r="2" fill="#CDE2F7"></circle><circle cx="693.1362222222222" cy="104.14844444444445" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g><g><g><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7"></circle><circle cx="571.5755555555556" cy="136.41355555555555" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g><g><circle cx="481.82644444444446" cy="202.87133333333335" r="2" fill="#CDE2F7"></circle><circle cx="481.82644444444446" cy="202.87133333333335" r="2" fill="#CDE2F7" opacity="0.5"><animate attributeName="r" from="2" to="8" dur="1.5s" begin="0s" repeatCount="indefinite"></animate><animate attributeName="opacity" from="0.5" to="0" dur="1.5s" begin="0s" repeatCount="indefinite"></animate></circle></g></g>
            </svg>
        </div>
      </div>
    </div>
</div>
