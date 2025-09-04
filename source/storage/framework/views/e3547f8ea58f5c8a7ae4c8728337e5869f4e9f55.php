<?php $__env->startSection('title', 'Help'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="Help hero image" class="w-full h-full object-cover object-center" src="<?php echo e(asset('public/assets/help/help_img_01.jpg')); ?>"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-3xl md:text-5xl">
                Help
            </h1>
            <p class="text-sm sm:text-base text-black/80 mt-2 select-none">
                <a href="<?php echo e(url('/')); ?>" class="hover:underline">Home</a> » Help
            </p>
        </div>
    </section>

    <!-- Main Help Content -->
    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:space-x-10">
            <!-- Sidebar Navigation -->
            <nav class="w-full md:w-1/3 text-gray-500 text-lg leading-relaxed mb-8 md:mb-0">
                <ul class="space-y-3 text-sm">
                    <li>
                        <button onclick="showSection('help-main')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Help Main</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('how-cleaner-works')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>How Cleaner Works</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('kellbell-platform')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>KellBell is a Platform</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('quisque-nulla')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Quisque ut nulla at</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('account-booking')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Account & Booking Management</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('billing-payment')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Billing & Payment</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('instructions-feedback')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Instructions & Feedback</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('emergency-situation')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Emergency Situation</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('gift-voucher')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Gift Voucher</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('referral-program')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Referel Program</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('cleaning-members')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>About Cleaning Members</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('office-workplace')" class="nav-btn text-left w-full flex items-center space-x-2 text-gray-700 hover:text-[#0D7AC6] font-medium text-base transition">
                            <span class="text-gray-400 text-base">&raquo;</span>
                            <span>Office Workplace Booking</span>
                        </button>
                    </li>
                </ul>
            </nav>

            <!-- Vertical Divider -->
            <div class="hidden md:block border-l border-gray-300"></div>
            
            <!-- Main Content Area -->
            <div class="flex-1 md:px-8">
                <!-- Help Main Page (Default) -->
                <section id="help-main" class="help-section">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Help</h1>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        Welcome to KellBell's Help Center. Here you'll find answers to common questions and guidance on using our cleaning services. Select a topic from the menu to learn more.
                    </p>
                </section>

                <!-- How Cleaner Works -->
                <section id="how-cleaner-works" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">How Cleaner Works</h1>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        At KellBell, we've designed our cleaning service to be straightforward and hassle-free. Here's how our process works:
                    </p>
                    <div class="space-y-4 text-gray-700 text-base md:text-lg leading-relaxed">
                        <p><strong>1. Book Your Cleaning:</strong> Choose your preferred date and time through our website or mobile app. Select the type of cleaning service you need and provide details about your property.</p>
                        <p><strong>2. Cleaner Assignment:</strong> We'll match you with a background-checked, experienced cleaner who is available in your area. You'll receive a notification with your cleaner's profile.</p>
                        <p><strong>3. Pre-Cleaning Preparation:</strong> Before your appointment, you'll receive a reminder notification. You can prepare by ensuring access to your property and clarifying any special requirements.</p>
                        <p><strong>4. The Cleaning Service:</strong> Your cleaner will arrive at the scheduled time and complete the cleaning according to your specifications. For regular bookings, we strive to send the same cleaner each time.</p>
                        <p><strong>5. Quality Check:</strong> After cleaning, you can review the work before the cleaner leaves, ensuring everything meets your standards.</p>
                        <p><strong>6. Payment Processing:</strong> Your payment method on file will be charged only after the service is completed satisfactorily.</p>
                        <p><strong>7. Feedback:</strong> You'll have the opportunity to rate your experience and provide feedback, helping us maintain our high standards.</p>
                    </div>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-6">
                        Our customer support team is available throughout the process to address any questions or concerns you may have.
                    </p>
                </section>

                <!-- KellBell is a Platform -->
                <section id="kellbell-platform" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">KellBell is a Platform</h1>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        KellBell operates as a technology platform that connects clients with professional, independent cleaners. We are not a traditional cleaning company that employs cleaners directly. Instead, we serve as a marketplace that:
                    </p>
                    <div class="space-y-4 text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        <p><strong>1. Vets and Verifies Cleaners:</strong> All cleaners on our platform undergo thorough background checks, reference verification, and skills assessment before they can offer services.</p>
                        <p><strong>2. Facilitates Bookings:</strong> Our platform makes it easy to find, book, and pay for cleaning services from verified professionals.</p>
                        <p><strong>3. Handles Payments:</strong> We process all payments securely through our platform, ensuring a smooth transaction between clients and cleaners.</p>
                        <p><strong>4. Provides Support:</strong> Our customer service team is available to help with any issues or questions related to bookings, cleaners, or service quality.</p>
                        <p><strong>5. Maintains Quality Standards:</strong> We monitor cleaner performance through client feedback and ratings to maintain high service standards.</p>
                    </div>
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">As a platform, we take responsibility for:</h3>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2">
                            <li>The functionality and security of our website and booking system</li>
                            <li>Verifying cleaner identities and qualifications</li>
                            <li>Processing payments securely</li>
                            <li>Customer support and dispute resolution</li>
                        </ul>
                    </div>
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">The cleaners on our platform are responsible for:</h3>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2">
                            <li>Providing high-quality cleaning services</li>
                            <li>Arriving on time for appointments</li>
                            <li>Bringing their own cleaning supplies (unless otherwise arranged)</li>
                            <li>Maintaining professional standards during service provision</li>
                        </ul>
                    </div>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        This platform model allows us to offer flexible, high-quality cleaning services while supporting independent cleaning professionals in building their businesses.
                    </p>
                </section>

                <!-- Quisque ut nulla at -->
                <section id="quisque-nulla" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Quisque ut nulla at</h1>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        KellBell's cleaning services are designed to be comprehensive and adaptable to your specific needs. Our range of cleaning options includes:
                    </p>
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Standard Home Cleaning</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-2">Our regular cleaning service covers all essential areas of your home, including:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                            <li>Dusting and wiping of all accessible surfaces</li>
                            <li>Vacuuming and mopping of all floors</li>
                            <li>Cleaning of bathrooms, including toilets, showers, and sinks</li>
                            <li>Kitchen cleaning, including countertops, stovetop, and sink</li>
                            <li>Emptying bins and general tidying</li>
                        </ul>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Deep Cleaning</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-2">For a more thorough clean that addresses areas that need special attention:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                            <li>All standard cleaning services plus:</li>
                            <li>Inside oven and refrigerator cleaning</li>
                            <li>Interior window cleaning</li>
                            <li>Skirting boards and door frame cleaning</li>
                            <li>Detailed attention to high and low areas</li>
                            <li>Cabinet and drawer exterior cleaning</li>
                        </ul>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">End of Tenancy Cleaning</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-2">A comprehensive clean when moving in or out of a property:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                            <li>All deep cleaning services plus:</li>
                            <li>Carpet cleaning</li>
                            <li>Wall spot cleaning</li>
                            <li>Full appliance cleaning</li>
                            <li>Detailed bathroom descaling</li>
                            <li>Window track and frame cleaning</li>
                        </ul>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Office and Commercial Cleaning</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-2">Specialized cleaning for workplaces:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                            <li>Desk and workstation sanitizing</li>
                            <li>Meeting room cleaning</li>
                            <li>Reception area maintenance</li>
                            <li>Kitchen and break room cleaning</li>
                            <li>Bathroom cleaning and restocking</li>
                        </ul>
                    </div>

                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        All our cleaning services can be customized based on your specific requirements. During the booking process, you can add special instructions or request additional services.
                    </p>
                </section>

                <!-- Account & Booking Management -->
                <section id="account-booking" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Account & Booking Management</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Creating Your Account</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To use KellBell's services, you'll need to create an account:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Click "Sign In" at the top of the website</li>
                            <li>Select "Create Account"</li>
                            <li>Enter your email address and create a password</li>
                            <li>Provide basic contact information</li>
                            <li>Verify your email address through the link we send you</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Managing Your Profile</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">From your account dashboard, you can:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Update your contact information</li>
                            <li>Change your password</li>
                            <li>Add or modify payment methods</li>
                            <li>View your address book for cleaning locations</li>
                            <li>Access your cleaning history and receipts</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Making a Booking</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To schedule a cleaning service:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Log in to your account</li>
                            <li>Click "Book a Clean" from any page</li>
                            <li>Select the type of cleaning service you need</li>
                            <li>Choose your preferred date and time</li>
                            <li>Provide details about your property</li>
                            <li>Add any special instructions</li>
                            <li>Review and confirm your booking</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Modifying a Booking</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To change an existing booking:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Log in to your account</li>
                            <li>Go to "Upcoming Bookings"</li>
                            <li>Select the booking you wish to modify</li>
                            <li>Click "Modify Booking"</li>
                            <li>Update the date, time, or service details</li>
                            <li>Save your changes</li>
                        </ol>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            <strong>Please note:</strong> Bookings can be modified up to 24 hours before the scheduled service without penalty. Changes made within 24 hours may incur a rescheduling fee.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Cancelling a Booking</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To cancel a booking:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Log in to your account</li>
                            <li>Go to "Upcoming Bookings"</li>
                            <li>Select the booking you wish to cancel</li>
                            <li>Click "Cancel Booking"</li>
                            <li>Provide a reason for cancellation (optional)</li>
                            <li>Confirm cancellation</li>
                        </ol>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            <strong>Please note:</strong> Cancellations made at least 24 hours before the scheduled service will not incur a fee. Late cancellations may be subject to a cancellation fee as outlined in our Terms & Conditions.
                        </p>
                    </div>
                </section>

                <!-- Billing & Payment -->
                <section id="billing-payment" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Billing & Payment</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Methods</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">KellBell accepts the following payment methods:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Credit and debit cards (Visa, Mastercard, American Express)</li>
                            <li>PayPal</li>
                            <li>Bank transfers (for corporate accounts only)</li>
                        </ul>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            All payment information is securely stored using industry-standard encryption.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">How Billing Works</h3>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>When you book a cleaning service, we pre-authorize your payment method but don't charge you until after the service is completed.</li>
                            <li>After the cleaning is finished, your payment method will be charged automatically.</li>
                            <li>You'll receive an email receipt with details of the service and payment.</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pricing Structure</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">Our pricing is based on several factors:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Type of cleaning service (standard, deep, end of tenancy, etc.)</li>
                            <li>Size of your property (number of bedrooms and bathrooms)</li>
                            <li>Frequency of service (one-time, weekly, bi-weekly, monthly)</li>
                            <li>Additional services requested</li>
                            <li>Your location</li>
                        </ul>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            You can get an exact price quote during the booking process before confirming your appointment.
                        </p>
                    </div>
                </section>

                <!-- Instructions & Feedback -->
                <section id="instructions-feedback" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Instructions & Feedback</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Providing Cleaning Instructions</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">Clear instructions help ensure your cleaning service meets your expectations:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li><strong>During Booking:</strong> Add specific instructions when scheduling your cleaning service through our platform.</li>
                            <li><strong>Saved Instructions:</strong> Store standard instructions in your profile for regular cleanings.</li>
                            <li><strong>Property Notes:</strong> Create notes about specific areas or items in your home that require special attention or care.</li>
                            <li><strong>Day-of Instructions:</strong> You can update or add instructions up to 2 hours before your scheduled cleaning through your account or by contacting customer service.</li>
                            <li><strong>In-Person Guidance:</strong> If you'll be home during the first cleaning, you can provide a brief walkthrough to your cleaner.</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Effective Instruction Tips</h3>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Be specific about areas that need special attention</li>
                            <li>Mention any areas that should not be cleaned</li>
                            <li>Provide information about pets or security systems</li>
                            <li>Note any preferences regarding cleaning products</li>
                            <li>Highlight any valuable or delicate items that need special care</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Leaving Feedback</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">Your feedback helps us maintain high-quality service and is valuable for both KellBell and your cleaner:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li><strong>Post-Service Rating:</strong> After each cleaning, you'll receive an email inviting you to rate your experience on a 5-star scale.</li>
                            <li><strong>Detailed Feedback:</strong> You can provide specific comments about what went well and areas for improvement.</li>
                            <li><strong>Direct Cleaner Feedback:</strong> Your ratings and comments (excluding private feedback) are shared with your cleaner to help them improve.</li>
                            <li><strong>Follow-up:</strong> For ratings below 4 stars, our customer service team may contact you to address any concerns.</li>
                        </ol>
                    </div>
                </section>

                <!-- Emergency Situation -->
                <section id="emergency-situation" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Emergency Situation</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Handling Urgent Issues</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">We understand that emergencies can arise before, during, or after your cleaning service. Here's how to handle different emergency situations:</p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Property Access Emergencies</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">If there's an unexpected issue with accessing your property:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Contact our emergency support line immediately: (020) 1234-5679</li>
                            <li>We'll attempt to reach your cleaner right away</li>
                            <li>We'll work with you to reschedule or find an alternative solution</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">During-Service Emergencies</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">In case of an emergency while the cleaner is at your property:</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Medical Emergency:</h4>
                            <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>If there's a medical emergency involving you or the cleaner, call 999 immediately</li>
                                <li>Once the situation is stable, notify KellBell customer service</li>
                            </ol>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Property Damage:</h4>
                            <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>Document the damage with photos if possible</li>
                                <li>Report the issue to the cleaner if they're still present</li>
                                <li>Contact our emergency support line: (020) 1234-5679</li>
                                <li>We'll guide you through our damage resolution process</li>
                            </ol>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Security Concerns:</h4>
                            <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>If you have immediate safety concerns, contact local authorities</li>
                                <li>Report the situation to our emergency line after ensuring your safety</li>
                                <li>We'll take appropriate action regarding the cleaner and your booking</li>
                            </ol>
                        </div>
                    </div>

                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        Our emergency support line is available from 7am to 9pm, 7 days a week. For emergencies outside these hours, please leave a message, and we'll respond as soon as possible.
                    </p>
                </section>

                <!-- Gift Voucher -->
                <section id="gift-voucher" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Gift Voucher</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">KellBell Gift Vouchers</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">
                            Give the gift of a clean home! KellBell gift vouchers make perfect presents for new homeowners, busy parents, elderly relatives, or anyone who could use a break from cleaning.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Purchasing a Gift Voucher</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To buy a gift voucher:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Log in to your KellBell account</li>
                            <li>Click on "Gift Vouchers" in the menu</li>
                            <li>Select the voucher value or specific cleaning service</li>
                            <li>Choose between digital or physical delivery</li>
                            <li>Add a personal message for the recipient</li>
                            <li>Complete your purchase using your preferred payment method</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Gift Voucher Options</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">We offer several gift voucher options:</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Value-Based Vouchers:</h4>
                            <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>£50 Gift Voucher</li>
                                <li>£75 Gift Voucher</li>
                                <li>£100 Gift Voucher</li>
                                <li>£150 Gift Voucher</li>
                                <li>Custom amount (minimum £30)</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Service-Based Vouchers:</h4>
                            <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>Standard Home Cleaning (3 hours)</li>
                                <li>Deep Cleaning Service</li>
                                <li>End of Tenancy Cleaning</li>
                                <li>Special Occasion Cleaning (pre/post-party)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Redeeming a Gift Voucher</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">If you've received a KellBell gift voucher:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Create a KellBell account if you don't already have one</li>
                            <li>Go to "Redeem Voucher" in the menu</li>
                            <li>Enter the unique voucher code</li>
                            <li>The voucher amount will be added to your account as credit</li>
                            <li>Book your cleaning service and the credit will be automatically applied</li>
                        </ol>
                    </div>
                </section>

                <!-- Referral Program -->
                <section id="referral-program" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Referel Program</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Earn Rewards with KellBell's Referral Program</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">
                            Share the gift of a clean home and earn rewards when your friends, family, or colleagues use KellBell's cleaning services.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">How the Referral Program Works</h3>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li><strong>Share Your Unique Code:</strong> Each KellBell customer receives a personal referral code that can be shared with others.</li>
                            <li><strong>Friends Book a Service:</strong> When someone uses your referral code to create an account and book their first cleaning service.</li>
                            <li><strong>Both Parties Earn Rewards:</strong> Once your referred friend completes their first cleaning, both you and your friend receive rewards.</li>
                        </ol>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Referral Rewards</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">For each successful referral, you'll receive:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>£15 credit toward your next KellBell cleaning service</li>
                            <li>The credit is automatically applied to your account</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">New Customer Benefits</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">People you refer will receive:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>£10 off their first cleaning service</li>
                            <li>Our standard satisfaction guarantee</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">How to Share Your Referral Code</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">You can share your referral code in several ways:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li><strong>Email:</strong> Send referral emails directly from your KellBell account</li>
                            <li><strong>Social Media:</strong> Share your code on Facebook, Twitter, or Instagram</li>
                            <li><strong>Direct Link:</strong> Copy your unique referral link to share via messaging apps</li>
                            <li><strong>Referral Cards:</strong> Request physical referral cards to give out in person</li>
                        </ol>
                    </div>

                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        Start sharing your referral code today and earn while helping your friends enjoy a cleaner home!
                    </p>
                </section>

                <!-- About Cleaning Members -->
                <section id="cleaning-members" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">About Cleaning Members</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Our Cleaning Professionals</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">
                            At KellBell, we work with independent cleaning professionals who have been carefully selected based on their experience, skills, and commitment to quality service.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Selection Process</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">All cleaning members on our platform undergo a rigorous vetting process:</p>
                        <ol class="list-decimal list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li><strong>Application Review:</strong> Detailed assessment of cleaning experience and qualifications</li>
                            <li><strong>Background Checks:</strong> Comprehensive criminal record checks for all cleaners</li>
                            <li><strong>Reference Verification:</strong> Contacting previous employers and clients</li>
                            <li><strong>Skills Assessment:</strong> Practical evaluation of cleaning knowledge and abilities</li>
                            <li><strong>In-Person Interview:</strong> Meeting to assess professionalism and communication skills</li>
                            <li><strong>Training:</strong> Orientation on KellBell standards and procedures</li>
                        </ol>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            Only 15% of applicants successfully complete our vetting process and become KellBell cleaning members.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Professional Standards</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">Our cleaning members commit to:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Arriving on time for all appointments</li>
                            <li>Bringing appropriate cleaning supplies and equipment</li>
                            <li>Following client-specific instructions</li>
                            <li>Maintaining confidentiality regarding clients' homes</li>
                            <li>Communicating professionally with clients</li>
                            <li>Addressing any concerns promptly and courteously</li>
                            <li>Continuously improving their cleaning skills</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Cleaner Profiles</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">When a cleaner is assigned to your booking, you'll have access to their profile, which includes:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>First name and profile photo</li>
                            <li>Overall rating from previous clients</li>
                            <li>Number of cleanings completed through KellBell</li>
                            <li>Specialties (e.g., deep cleaning, end of tenancy, etc.)</li>
                            <li>Languages spoken</li>
                        </ul>
                    </div>

                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        By choosing KellBell, you're supporting independent cleaning professionals building their careers while receiving excellent service for your home or office.
                    </p>
                </section>

                <!-- Office Workplace Booking -->
                <section id="office-workplace" class="help-section hidden">
                    <h1 class="text-2xl md:text-3xl font-semibold text-[#0D7AC6] mb-8">Office Workplace Booking</h1>
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Commercial Cleaning Services</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">
                            KellBell offers specialized cleaning services for offices and commercial spaces of all sizes, from small startups to large corporate environments.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Office Cleaning Options</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">We provide flexible cleaning solutions to meet your business needs:</p>
                        
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Regular Office Cleaning:</h4>
                            <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>Daily cleaning (before/after business hours)</li>
                                <li>Weekly cleaning</li>
                                <li>Bi-weekly cleaning</li>
                                <li>Custom scheduling</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Specialized Commercial Services:</h4>
                            <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                <li>Deep cleaning</li>
                                <li>Floor maintenance (carpets, hardwood, tile)</li>
                                <li>Window cleaning</li>
                                <li>Sanitization services</li>
                                <li>Post-construction cleaning</li>
                                <li>Event cleanup</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Booking Process for Business Clients</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">Setting up commercial cleaning services:</p>
                        
                        <div class="space-y-4">
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">1. Initial Consultation:</h4>
                                <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                    <li>Contact our commercial team at business@kellbell.co.uk</li>
                                    <li>Schedule a walkthrough of your premises</li>
                                    <li>Discuss specific requirements and priorities</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">2. Custom Proposal:</h4>
                                <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                    <li>Receive a detailed service proposal</li>
                                    <li>Review cleaning scope, frequency, and pricing</li>
                                    <li>Make adjustments as needed</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">3. Service Agreement:</h4>
                                <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                    <li>Sign service agreement outlining terms</li>
                                    <li>Schedule start date and cleaning times</li>
                                    <li>Establish access protocols</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">4. Ongoing Management:</h4>
                                <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-1 ml-4">
                                    <li>Access business portal to manage services</li>
                                    <li>Adjust cleaning schedule as needed</li>
                                    <li>Communicate special requests</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Getting Started</h3>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-4">To arrange commercial cleaning for your workplace:</p>
                        <ul class="list-disc list-inside text-gray-700 text-base md:text-lg leading-relaxed space-y-2 ml-4">
                            <li>Call (020) 1234-5678 and ask for the commercial team</li>
                            <li>Email business@kellbell.co.uk</li>
                            <li>Complete the business inquiry form on our website</li>
                        </ul>
                        <p class="text-gray-700 text-base md:text-lg leading-relaxed mt-4">
                            Our commercial cleaning specialists will work with you to develop a cleaning program that maintains a professional, healthy environment for your employees and visitors.
                        </p>
                    </div>
                </section>

                <!-- Submit Request Button -->
                
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<!-- Custom JavaScript -->
<?php $__env->startSection('page_js'); ?>
<script>
    function showSection(sectionId) {
        // Hide all sections
        const sections = document.querySelectorAll('.help-section');
        sections.forEach(section => {
            section.classList.add('hidden');
        });
        
        // Show selected section
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            targetSection.classList.remove('hidden');
        }
        
        // Update navigation active state
        const navButtons = document.querySelectorAll('.nav-btn');
        navButtons.forEach(btn => {
            btn.classList.remove('text-[#0D7AC6]', 'font-semibold');
            btn.classList.add('text-gray-700');
        });
        
        // Highlight active nav item
        const activeBtn = document.querySelector(`[onclick="showSection('${sectionId}')"]`);
        if (activeBtn) {
            activeBtn.classList.remove('text-gray-700');
            activeBtn.classList.add('text-[#0D7AC6]', 'font-semibold');
        }
        
        // Scroll to top of content area
        document.querySelector('.flex-1.md\\:px-8').scrollIntoView({ behavior: 'smooth' });
    }
    
    // Show help main by default
    document.addEventListener('DOMContentLoaded', function() {
        showSection('help-main');
    });
</script>
<?php $__env->stopSection(); ?>

<!-- Custom CSS -->
<?php $__env->startSection('page_css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('public/customer/css/views/help.css')); ?>">
<?php $__env->stopSection(); ?>
<?php echo $__env->make('customer.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>