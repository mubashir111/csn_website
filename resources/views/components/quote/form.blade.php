<div class='Common-padding w-full' x-data="{ selectedMode: 1 }">
    {{-- Success Message --}}
    @if(session('success'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-[#1739E5] text-white px-8 py-4 rounded-lg shadow-xl flex items-center gap-3 animate-fade-in-down"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <div>
                <h4 class="font-bold">Quote Requested!</h4>
                <p class="text-sm">We've received your details and will contact you shortly.</p>
            </div>
        </div>
    @endif

    <div class='w-full p-3 md:p-5 xl:p-10 border-[2px] border-[#E6ECF2] flex flex-col gap-6 xl:gap-8 bg-[#FFFFFF] rounded-[16px]'>
        {{-- Updated Form for Real Submission --}}
        <form action="/quote" method="POST">
             @csrf
            <div class='flex flex-col gap-5'>
                <div class='grid grid-cols-1 sm:grid-cols-2 gap-5'>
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
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Your Name <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='text'
                            name="name"
                            required
                            placeholder='Enter your name'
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
                </div>
                <div class='font-helvena flex flex-col gap-1.5'>
                    <label class='Label-text'>Mode</label>
                    <input type="hidden" name="mode" :value="[
                        'airport_to_airport', 
                        'airport_to_door', 
                        'door_to_airport', 
                        'door_to_door'
                    ][selectedMode - 1]">

                    <div class='grid grid-cols-1 sm:grid-cols-2 gap-2 md:gap-3'>
                        @foreach([
                            ['id' => 1, 'label' => 'Airport to Airport (A2A)', 'icon' => 'InstantQuoteForm-icon-one.svg', 'selectedIcon' => 'InstantQuoteForm-selected-icon-one.svg'],
                            ['id' => 2, 'label' => 'Airport to Door (A2D)', 'icon' => 'InstantQuoteForm-icon-two.svg', 'selectedIcon' => 'InstantQuoteForm-selected-icon-two.svg'],
                            ['id' => 3, 'label' => 'Door to Airport (D2A)', 'icon' => 'InstantQuoteForm-icon-three.svg', 'selectedIcon' => 'InstantQuoteForm-selected-icon-three.svg'],
                            ['id' => 4, 'label' => 'Door to Door (D2D)', 'icon' => 'InstantQuoteForm-icon-four.svg', 'selectedIcon' => 'InstantQuoteForm-selected-icon-four.svg'],
                        ] as $mode)
                        <div @click="selectedMode = {{ $mode['id'] }}" 
                             class="w-full py-2 px-2.5 border-[2px] flex gap-5 items-center justify-between rounded-[8px] transition-all duration-300 cursor-pointer"
                             :class="selectedMode === {{ $mode['id'] }} ? 'border-[#CDE2F7] bg-[#F1F6F8]' : 'border-[#E6ECF2] hover:border-[#CDE2F7] hover:bg-[#F1F6F8]'">
                            <div class='flex gap-2 items-center'>
                                <div class='shrink-0'>
                                    <img :src="selectedMode === {{ $mode['id'] }} ? '{{ asset($mode['selectedIcon']) }}' : '{{ asset($mode['icon']) }}'" alt="Icon" width="24" height="24" class='w-[16px] md:w-[18px]' />
                                </div>
                                <p class="font-normal text-[13px] md:text-[15px] leading-[16.4px] md:leading-[18.4px]"
                                   :class="selectedMode === {{ $mode['id'] }} ? 'text-[#10103E]' : 'text-[#606D80]'">
                                    {{ $mode['label'] }}
                                </p>
                            </div>
                            <div class="h-[16px] w-[16px] border-[2px] flex items-center justify-center rounded-full"
                                 :class="selectedMode === {{ $mode['id'] }} ? 'border-[#1739E5]' : 'border-[#ADBAC0]'">
                                <template x-if="selectedMode === {{ $mode['id'] }}">
                                    <div class='h-[8px] w-[8px] bg-[#1739E5] rounded-full'></div>
                                </template>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class='grid grid-cols-1 sm:grid-cols-2 gap-5'>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Origin <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='text'
                            name="origin"
                            required
                            placeholder='Select airport'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Destination <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='text'
                            name="destination"
                            required
                            placeholder='Select airport'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Cargo Type <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='text'
                            name="cargo_type"
                            required
                            placeholder='Select cargo type'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Cargo Ready by <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='date'
                             name="cargo_ready_by"
                            required
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>No. of Pieces <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='number'
                            name="pieces"
                            required
                            placeholder='Enter No. of pieces'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label class='Label-text'>Total Weight <span class='font-normal text-[#606D80]'>(kg)</span> <span class='Mandatory-icon'>*</span></label>
                        <input
                            type='number'
                            name="weight"
                            required
                            placeholder='Enter total weight'
                            class='Input-field'
                        />
                    </div>
                </div>
                
                {{-- Checkboxes --}}
                <div class="flex flex-col gap-3">
                    <label class="flex gap-2 items-center cursor-pointer">
                        <input type="checkbox" name="dangerous_goods" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="font-helvena font-normal text-[13px] md:text-[15px] leading-[16.4px] md:leading-[18.4px] text-[#606D80]">Is the cargo dangerous goods?</span>
                    </label>
                    <label class="flex gap-2 items-center cursor-pointer">
                        <input type="checkbox" name="cargo_aircraft_only" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="font-helvena font-normal text-[13px] md:text-[15px] leading-[16.4px] md:leading-[18.4px] text-[#606D80]">Is shipment Cargo Aircraft only?</span>
                    </label>
                    <label class="flex gap-2 items-center cursor-pointer">
                        <input type="checkbox" name="screened_cargo" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="font-helvena font-normal text-[13px] md:text-[15px] leading-[16.4px] md:leading-[18.4px] text-[#606D80]">Screened Cargo (SPX)?</span>
                    </label>
                </div>
            </div>
            <div class='flex justify-end mt-8'>
                <button type="submit" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button cursor-pointer'>
                    REQUEST QUOTE
                </button>
            </div>
        </form>
    </div>
</div>
