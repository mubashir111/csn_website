<x-layouts.app>
    <div class='Common-padding flex flex-col items-center bg-gradient-to-b from-[#F1F6F8] via-[#FFFFFF] to-[#FFFFFF]'>
        <div class='w-full max-w-[1700px] pt-[90px] md:pt-[100px] xl:pt-[110px] pb-[80px] md:pb-[90px] xl:pb-[100px] flex flex-col gap-[80px] md:gap-[90px] xl:gap-[100px]'>
            <div class='grid grid-cols-1 lg:grid-cols-2 gap-6'>
                <div class='p-3 md:p-5 xl:p-10 h-full flex flex-col gap-8 xl:gap-10 justify-between bg-gradient-to-b from-[#10103E] via-[#1739E5] to-[#4B86EB] rounded-[16px]'>
                    <div class='flex flex-col gap-3 md:gap-4'>
                        <h3 class='font-bold Main-heading text-[#FFFFFF]'>
                            TALK TO US
                        </h3>
                        <p class='max-w-[370px] md:max-w-[390px] xl:max-w-[430px] font-helvena font-normal Hero-sub-text text-[#CDE2F7]'>
                            Whether you need support guidance or a clearer path to growth, the CSN team is here to help.
                        </p>
                    </div>
                    <div class='flex flex-col gap-5 xl:gap-6'>
                        <div class='flex flex-col gap-2'>
                            <p class='font-helvena font-semibold Small-text text-[#FFFFFF]'>Phone:</p>
                            <a href="tel:+441332813618" class='w-fit font-helvena font-normal Normal-text text-[#CDE2F7] hover:text-[#FFFFFF] Hover-effect cursor-pointer'>
                                +44 1332813618
                            </a>
                        </div>
                        <div class='flex flex-col gap-2'>
                            <p class='font-helvena font-semibold Small-text text-[#FFFFFF]'>Email:</p>
                            <a href="mailto:info@cargosolutionsnetwork.com" class='w-fit font-helvena font-normal Normal-text text-[#CDE2F7] hover:text-[#FFFFFF] Hover-effect cursor-pointer'>
                                info@cargosolutionsnetwork.com
                            </a>
                        </div>
                        <a href="https://www.linkedin.com/company/cargo-solutions-network-csn/" target='_blank' class='w-fit p-3 flex gap-1.5 items-center font-semibold Small-text text-[#F1F6F8] hover:text-[#10103E] bg-[#F1F6F840] hover:bg-[#79CAF2] rounded-[8px] Normal-scale cursor-pointer z-10'>
                             <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="text-[18px]"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"></path></svg> <span class='tracking-[1px]'>LINKEDIN</span>
                        </a>
                    </div>
                </div>
                <div>
                     <x-contact.form />
                </div>
            </div>
            <div>
                 <x-news-letter />
            </div>
        </div>
    </div>
</x-layouts.app>
