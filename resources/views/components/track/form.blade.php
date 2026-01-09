<div class='w-full Common-padding'>
    <div class='w-full p-3 md:p-5 xl:p-10 border-[2px] border-[#E6ECF2] flex flex-col gap-8 md:gap-10 lg:gap-12 bg-[#FFFFFF] rounded-[16px]'>
        <form action="/api/track" method="POST">
             @csrf
            <div class='flex flex-col gap-4'>
                <p class='font-helvena font-medium Large-text text-[#10103E]'>
                    Enter your Airway Bill Number (AWB)
                </p>
                <div class='w-full p-1.5 flex gap-5 items-center justify-between bg-[#F1F6F8] rounded-[16px]'>
                    <input
                        type='text'
                        name="awb"
                        required
                        placeholder='XXX-YYYYYYY'
                        class='w-full px-4 font-helvena font-normal Medium-text text-[#606D80] placeholder:text-[#ADBAC0] outline-none bg-transparent'
                    />
                    <button type="submit" class='w-fit py-3 px-5 font-semibold Little-text Subscribe-button cursor-pointer'>
                        TRACK
                    </button>
                </div>
            </div>
        </form>
        <div class='w-full border-t-[2px] border-[#E6ECF2]'></div>
        <div class='flex flex-col gap-3'>
            <p class='font-helvena font-medium Normal-text text-[#10103E]'>
                Can't Find Your Order Details?
            </p>
            <p class='font-helvena font-normal Normal-text text-[#606D80]'>
                We sent your AWB tracking number to you via Email & SMS upon order confirmation.
            </p>
        </div>
    </div>
</div>
