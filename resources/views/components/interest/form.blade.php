<div class='Common-padding w-full' x-data="{ showModal: false }">
    <div class='w-full p-3 md:p-5 xl:p-10 border-[2px] border-[#E6ECF2] bg-[#FFFFFF] rounded-[16px]'>
        {{-- For real submission, remove onsubmit.prevent and actually submit, or submit via fetch --}}
        {{-- Using x-on:submit.prevent="showModal = true" for demonstration of success modal --}}
        {{-- Updated Form for Real Submission --}}
        <form action="/interest" method="POST">
             @csrf
            <div class='flex flex-col gap-8 md:gap-10 xl:gap-12'>
                <h3 class='font-bold Medium-heading text-[#10103E] text-center'>
                    REGISTER YOUR INTEREST BELOW
                </h3>
                <div class='flex flex-col gap-5'>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Company Name <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='text'
                            name="company_name"
                            required
                            placeholder='Enter company name'
                            class='Input-field'
                        />
                    </div>
                    <div class='grid grid-cols-1 sm:grid-cols-2 gap-5'>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label class='Label-text'>First Name <span class='Mandatory-icon'>*</span></label>
                            <input
                                type='text'
                                name="first_name"
                                required
                                placeholder='Enter first name'
                                class='Input-field'
                            />
                        </div>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label class='Label-text'>Last Name</label>
                            <input
                                type='text'
                                name="last_name"
                                placeholder='Enter last name'
                                class='Input-field'
                            />
                        </div>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label class='Label-text'>Email <span class='Mandatory-icon'>*</span></label>
                            <input
                                type='email'
                                name="email"
                                required
                                placeholder='Enter email'
                                class='Input-field'
                            />
                        </div>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label class='Label-text'>Phone <span class='Mandatory-icon'>*</span></label>
                            <input
                                type='number'
                                name="phone"
                                required
                                placeholder='Enter phone number'
                                class='Input-field'
                            />
                        </div>
                    </div>
                </div>
                <div class='flex justify-end'>
                    <button type="submit" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button cursor-pointer'>
                        REGISTER
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Modal --}}
    <div x-show="showModal" 
         x-init="@if(session('success')) showModal = true; @endif"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog" 
         aria-modal="true">
        
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-black/50 transition-opacity" x-show="showModal" x-transition.opacity @click="showModal = false"></div>

        {{-- Modal Panel --}}
        <div class="relative bg-white rounded-[16px] w-full max-w-xl p-5 md:p-6 xl:p-7 shadow-xl transform transition-all" x-show="showModal" x-transition>
            <div class="w-full flex justify-center mb-5">
                <h5 class="font-bold Large-text Animate-heading text-center uppercase">
                    Thank you for registering your interest
                </h5>
            </div>
            
            <div class="font-helvena flex flex-col gap-3">
                <div class="flex flex-col gap-2">
                    <p class="font-semibold Medium-text text-[#606D80]">
                        What happens next:
                    </p>
                    <div class="post-content">
                        <ul class="flex flex-col font-normal Small-text text-[#606D80] list-disc pl-5">
                            <li class="mb-1">A CSN team member will review your profile</li>
                            <li class="mb-1">If any clarification is required, we'll reach out</li>
                            <li class="mb-1">Once approved, we'll contact you personally to guide you through the next steps</li>
                        </ul>
                    </div>
                </div>
                <p class="flex flex-col gap-1 font-normal Small-text text-[#10103E]">
                    <span>This usually takes 24-48 hours.</span>
                    <span>In the meantime, no action is required from you.</span>
                    <span>Thank you for your patience — we look forward to connecting soon.</span>
                </p>
            </div>
            
            <div class="pt-5 flex justify-center w-full">
                <a href="/" class="w-full">
                    <button type="button" class="w-full py-3.5 px-7 font-semibold Small-text BD-button cursor-pointer text-center">
                        BACK TO HOME
                    </button>
                </a>
            </div>
        </div>
    </div>
</div>
