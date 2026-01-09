<div class='w-full'>
    <div class='grid grid-cols-1 md:grid-cols-2 md:items-end bg-[#F1F6F8] rounded-[16px]'>
        <div class='h-full p-3 md:p-5 xl:p-8 2xl:p-10 flex flex-col gap-8 xl:gap-10 justify-between'>
            <div class='flex flex-col gap-4 xl:gap-7'>
                <div class='flex flex-col gap-2 xl:gap-3'>
                    <h3 class='flex flex-col font-bold Main-heading Animate-heading'>
                        <span>SUBSCRIBE TO</span> <span>FAST FORWARDER</span>
                    </h3>
                    <p class='font-bold Medium-text text-[#10103E] tracking-[1px]'>
                        YOUR INDUSTRY INTELLIGENCE HUB
                    </p>
                </div>
                <p class='max-w-[400px] xl:max-w-[450px] font-helvena font-normal Medium-text text-[#606D80]'>
                    <span class='font-semibold'>Fast Forwarder</span> <span>gives you weekly market insights, rate trends and industry intelligence.</span>
                </p>
            </div>
            <div class='flex flex-col gap-3'>
                
                {{-- Newsletter Form --}}
                {{-- Newsletter Form (Demo Only) --}}
                <div x-data="{ subscribed: false }">
                    <form @submit.prevent="subscribed = true; setTimeout(() => subscribed = false, 3000)" x-show="!subscribed">
                        <div class="flex flex-col gap-1.5">
                            <div class="max-w-[500px] p-1 xl:p-1.5 flex gap-3 items-center justify-between bg-[#E6ECF2] rounded-[16px]">
                                <div class="w-full flex items-center">
                                    <div class="w-fit pl-3 text-[22px] md:text-[26px] text-[#ADBAC0] shrink-0">
                                         {{-- Icon --}}
                                         <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                    </div>
                                    <input
                                        name="EMAIL"
                                        type="email"
                                        required
                                        placeholder="Enter your email"
                                        class="w-full px-2 font-helvena font-normal Small-text text-[#606D80] placeholder:text-[#ADBAC0] outline-none bg-transparent"
                                    />
                                </div>
                                <button type="submit" class="w-fit py-3.5 px-7 font-semibold Small-text Subscribe-button cursor-pointer">
                                    SUBSCRIBE
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    {{-- Success Message --}}
                    <div x-show="subscribed" style="display: none;" class="max-w-[500px] p-4 bg-[#1739E5] text-white rounded-[16px] text-center font-bold" x-transition>
                        Thank you for subscribing!
                    </div>
                </div>

                <p class='font-normal Little-text text-[#606D80]'>
                    *UNSUBSCRIBE ANYTIME. WE DON'T SEND SPAM.
                </p>
            </div>
        </div>
        <div class='flex justify-center md:justify-end'>
            <img src="{{ asset('Subscribe-image.svg') }}" alt="Image" width="987" height="626" class="xl:max-w-[670px] rounded-[16px] max-w-full h-auto" />
        </div>
    </div>
</div>

<style>
.Subscribe-button {
    background-color: #1739E5;
    color: #F1F6F8;
    border-radius: 12px;
    letter-spacing: 1px;
    transition: all 0.3s ease-in-out;
}
.Subscribe-button:hover {
    background-color: #10103E;
    transform: scale(1.03);
}
</style>
