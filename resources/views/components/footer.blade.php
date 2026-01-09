<div class='bg-gradient-to-b from-[#10103E] via-[#1739E5] to-[#4B86EB]'>
    <div class='Common-padding flex flex-col items-center'>
      <div class='w-full max-w-[1700px] pt-[50px] md:pt-[60px] grid grid-cols-1 md:grid-cols-3 gap-10 items-start'>
        
        {{-- Contact Section --}}
        <div class='flex flex-col gap-5 md:gap-12'>
          <div class='flex flex-col gap-4 md:gap-5 xl:gap-6'>
            <p class='font-bold Normal-text text-[#FFFFFF] tracking-[1px]'>CONTACT</p>
            <div class='flex flex-col gap-2'>
              <a href="tel:+441332813618" class='w-fit font-helvena font-normal Medium-text text-[#CDE2F7] hover:text-[#FFFFFF] Hover-effect cursor-pointer'>
                +44 1332813618
              </a>
              <a href="mailto:info@cargosolutionsnetwork.com" class='w-fit font-helvena font-normal Medium-text text-[#CDE2F7] hover:text-[#FFFFFF] Hover-effect cursor-pointer'>
                info@cargosolutionsnetwork.com
              </a>
            </div>
          </div>
          <a href="https://www.linkedin.com/company/cargo-solutions-network-csn/" target='_blank' class='w-fit p-3 flex gap-1.5 items-center font-semibold Small-text text-[#F1F6F8] hover:text-[#10103E] bg-[#F1F6F840] hover:bg-[#79CAF2] rounded-[8px] Normal-scale cursor-pointer z-10'>
             {{-- LinkedIn SVG --}}
            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" class="text-[18px]" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"></path>
            </svg>
            <span class='tracking-[1px]'>LINKEDIN</span>
          </a>
        </div>

        {{-- Quick Links --}}
        <div class='flex justify-start md:justify-end lg:justify-start'>
          <div class='flex flex-col gap-4 md:gap-5 xl:gap-6'>
            <p class='font-bold Normal-text text-[#FFFFFF] tracking-[1px]'>QUICK LINKS</p>
            <div class='flex flex-col gap-3'>
                @foreach([
                    ['href' => '/track', 'name' => 'TRACK SHIPMENT'],
                    ['href' => '/about', 'name' => 'ABOUT US'],
                    ['href' => '/benefits', 'name' => 'BENEFITS'],
                    ['href' => 'https://app.csnportal.com/', 'name' => 'CSN PORTAL'],
                    ['href' => '/privacy-policy', 'name' => 'PRIVACY POLICY'],
                    ['href' => '/terms-and-conditions', 'name' => 'TERMS & CONDITIONS'],
                ] as $item)
                  <a href="{{ $item['href'] }}" class="w-fit font-normal Small-text tracking-[1px] z-10 {{ request()->is(trim($item['href'], '/')) ? 'text-[#FFFFFF]' : 'text-[#CDE2F7] hover:text-[#FFFFFF] Hover-effect' }}">
                    {{ $item['name'] }}
                  </a>
                @endforeach
            </div>
          </div>
        </div>

        {{-- Logo --}}
        <div class='md:flex md:justify-end'>
          <a href="/" class='w-fit cursor-pointer'>
            <img src="{{ asset('Footer-logo.svg') }}" alt="Logo" width="248" height="196" class="w-[150px]" />
          </a>
        </div>

      </div>
    </div>
    <div class='flex flex-col items-center'>
      <div class='w-full max-w-[1700px] md:-mt-[40px] lg:-mt-[60px] xl:-mt-[80px]'>
         {{-- Using regular img tag for globe --}}
        <img src="{{ asset('HeroSection-globe-image.png') }}" alt="Image" width="1760" height="1760" />
      </div>
    </div>
  </div>
