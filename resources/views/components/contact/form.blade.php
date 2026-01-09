<div>
    <div class='p-3 md:p-5 xl:p-10 border-[2px] border-[#E6ECF2] bg-[#FFFFFF] rounded-[16px]'>
        <form action="/contact" method="POST">
            @csrf
            <div class='flex flex-col gap-8 xl:gap-10'>
                <h5 class='font-bold Medium-heading text-[#10103E]'>
                    SUBMIT YOUR ENQUIRIES
                </h5>
                <div class='grid grid-cols-1 gap-5'>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label for="companyName" class='Label-text'>Company Name <span class='Mandatory-icon'>*</span></label>
                        <input
                            name='companyName'
                            type='text'
                            required
                            placeholder='Enter company name'
                            class='Input-field'
                        />
                    </div>
                    <div class='grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-5'>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label for="firstName" class='Label-text'>First Name <span class='Mandatory-icon'>*</span></label>
                            <input
                                name='firstName'
                                type='text'
                                required
                                placeholder='Enter first name'
                                class='Input-field'
                            />
                        </div>
                        <div class='font-helvena flex flex-col gap-1.5'>
                            <label for="lastName" class='Label-text'>Last Name</label>
                            <input
                                name='lastName'
                                type='text'
                                placeholder='Enter last name'
                                class='Input-field'
                            />
                        </div>
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label for="phone" class='Label-text'>Phone <span class='Mandatory-icon'>*</span></label>
                        <input
                            name='phone'
                            type='number'
                            required
                            placeholder='Enter phone number'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label for="email" class='Label-text'>Email <span class='Mandatory-icon'>*</span></label>
                        <input
                            name='email'
                            type='email'
                            required
                            placeholder='Enter email'
                            class='Input-field'
                        />
                    </div>
                    <div class='font-helvena flex flex-col gap-1.5'>
                        <label for="comments" class='Label-text'>Comments <span class='Mandatory-icon'>*</span></label>
                        <textarea
                            name='comments'
                            required
                            placeholder='Is there anything else you would like us to know...'
                            class='h-[120px] md:h-[80px] Input-field'
                        ></textarea>
                    </div>
                </div>
                <div class='flex justify-end'>
                    <button type="submit" class='w-fit py-3.5 px-7 font-semibold Small-text BD-button cursor-pointer'>
                        SUBMIT
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
