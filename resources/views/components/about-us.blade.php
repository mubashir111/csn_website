<div class='relative overflow-hidden z-0'>
    <div class='absolute top-0 bottom-0 left-0 right-0 -z-10 bg-[#FFFFFF]' 
         style="background-image: url('{{ asset('AboutUs-bg-image.svg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;"></div>
    
    <div class='Common-padding flex flex-col items-center gap-[100px] md:gap-[120px] xl:gap-[150px]'>
      <div class='w-full max-w-[1700px] pt-[50px] md:pt-[60px] xl:pt-[80px] flex flex-col items-center gap-10 md:gap-14 xl:gap-16'>
        
        {{-- Intro Text --}}
        <div x-data="{ shown: false }" x-intersect.once="shown = true" 
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="transition-all duration-600 ease-out-smooth">
          <p class='max-w-[590px] md:max-w-[720px] xl:max-w-[850px] font-helvena font-normal Sub-heading text-[#10103E] text-center'>
            CSN is built by freight professionals to give forwarders the speed, clarity and global reach the industry has been waiting for.
          </p>
        </div>

        {{-- Image --}}
        <div x-data="{ shown: false }" x-intersect.once="shown = true" 
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="transition-all duration-600 delay-300 ease-out-smooth">
          <div class='md:px-10'>
            <img src="{{ asset('AboutUs-image.svg') }}" alt="Image" width="1120" height="705" class="w-[750px] max-w-full h-auto" />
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

      {{-- Bottom Heading --}}
      <div>
        <div x-data="{ shown: false }" x-intersect.once="shown = true" 
             :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="transition-all duration-600 ease-out">
          <div class='flex flex-col gap-3 md:gap-4 items-center'>
            <h3 class='flex flex-col font-bold Main-heading Animate-heading text-center'>
              <span>BUILT TO MOVE</span> <span>THE WORLD FORWARD</span>
            </h3>
            <p class='max-w-[530px] md:max-w-[560px] xl:max-w-[610px] font-helvena font-normal Hero-sub-text text-[#606D80] text-center'>
              One dashboard for complete visibility across every booking, with direct access to global capacity.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
