<div class='py-[50px] md:py-[60px] xl:py-[70px] flex flex-col gap-10 md:gap-14 xl:gap-16 items-center'>
    <div class='w-full p-3 md:p-5 xl:p-6 border-[2px] border-[#E6ECF2] grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10 xl:gap-12 items-center rounded-[16px]'>
        <div>
            <img src="{{ asset('About-numbers-image.png') }}" alt="Image" width="736" height="756" class='w-[550px]' />
        </div>
        <div class='flex items-center'>
            <div class='flex flex-col gap-10 md:gap-8 lg:gap-14 xl:gap-16'>
                <div class='flex flex-col gap-3 xl:gap-5'>
                    <h3 class='lg:max-w-[280px] xl:max-w-[320px] font-bold Main-heading Animate-heading'>
                        OUR IMPACT IN NUMBERS
                    </h3>
                    <p class='max-w-[470px] font-helvena Mission-text Normal-text text-[#606D80]'>
                        CSN gives independents big-league capability without big-league costs. Faster quotes, stronger margins and global access from day one.
                    </p>
                </div>
                <div class='grid grid-cols-2 gap-5 md:gap-4 lg:gap-8'>
                    
                    {{-- Item 1 --}}
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold About-number-text tracking-[1px] text-[#10103E]'>
                            <span>25</span><span>+</span>
                        </p>
                        <p class='font-helvena font-normal Medium-text text-[#606D80]'>
                            Years of Expertise
                        </p>
                    </div>

                    {{-- Item 2 --}}
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold About-number-text tracking-[1px] text-[#10103E]'>
                            <span>80</span><span>+</span>
                        </p>
                        <p class='font-helvena font-normal Medium-text text-[#606D80]'>
                            Verified Partner Networks
                        </p>
                    </div>

                    {{-- Item 3 --}}
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold About-number-text tracking-[1px] text-[#10103E]'>
                            ZERO
                        </p>
                        <p class='font-helvena font-normal Medium-text text-[#606D80]'>
                            Fees, Costs and Tax
                        </p>
                    </div>

                    {{-- Item 4 --}}
                    <div class='flex flex-col gap-2'>
                        <p class='font-bold About-number-text tracking-[1px] text-[#10103E]'>
                             <span>500</span><span>+</span>
                        </p>
                        <p class='font-helvena font-normal Medium-text text-[#606D80]'>
                            Forwarders on-board
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class='flex flex-wrap gap-4 items-center justify-center'>
        <a href="/interest" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button'>
            JOIN FREE NOW
        </a>
        <a href="/benefits" class='w-fit py-[13px] px-7 font-semibold Small-text Border-button'>
            BENEFITS OF CSN
        </a>
    </div>
</div>

<style>
.About-number-text {
  font-size: 28px;
  line-height: 33.4px;
}
@media (min-width: 768px) {
  .About-number-text {
    font-size: 32px;
    line-height: 38.4px;
  }
}
@media (min-width: 1280px) {
  .About-number-text {
     font-size: 38px;
     line-height: 45.4px;
  }
}
</style>
