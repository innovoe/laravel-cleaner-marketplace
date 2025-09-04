@extends('customer.layouts.app')
@section('title', 'Booking')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Booking hero image" class="w-full h-full object-cover object-center" src="{{ asset('public/assets/booking/booking_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0.0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-2xl md:text-4xl">
                Booking Now
            </h1>
            <p class="text-xs sm:text-sm text-black/80 mt-1 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Booking Now
            </p>
        </div>
    </section>

    <!-- Main Booking Section -->
    <section class="max-w-7xl mx-auto mt-6 mb-16 px-4 bg-white">
        <div class="flex flex-col gap-4 md:flex-row bg-white w-full">
            <!-- Map Section -->
            <div class="md:w-1/2 h-[400px] overflow-hidden">
                <img alt="Map view showing cleaning service area" class="w-full h-full object-cover scale-110" src="{{ asset('public/assets/booking/booking_img_02.png') }}"/>
                        </div>

            <!-- Form Section -->
            <div class="md:w-1/2 bg-gray-50">
                <h2 class="text-center bg-[#f2f2f2] py-4 text-gray-400 text-xs font-semibold mb-6 tracking-wide">
                    TELL US ABOUT YOUR PLACE
                </h2>
                
                <div class="px-8 pb-6 md:pb-0 flex flex-col">
                    <form class="space-y-5" method="POST" action="#" id="booking-form">                        
                        
                        <!-- Service Selection -->
                        <div>
                            <label class="block text-gray-700 text-sm mb-1 font-medium" for="service">
                                Service
                            </label>
                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    id="service" name="service" required>
                                <option value="home_cleaning">Home Cleaning</option>
                                <option value="office_cleaning">Office Cleaning</option>
                                <option value="deep_cleaning">Deep Cleaning</option>
                                <option value="move_in_out">Move In/Out Cleaning</option>
                                            </select>
                                    </div>

                        <!-- Unit & Apt Name -->
                        <div>
                            <label class="block text-gray-700 text-sm mb-1 font-medium" for="unit_name">
                                Unit & Apt.Name
                                                </label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   id="unit_name" name="unit_name" placeholder="e.g. 502 Oceans Place" type="text"/>
                                            </div>
                        
                        <!-- Street Address -->
                        <div>
                            <label class="block text-gray-700 text-sm mb-1 font-medium" for="street_address">
                                Street Address
                                <span class="text-red-600">*</span>
                                                </label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   id="street_address" name="street_address" placeholder="e.g. 37 Oxford Street, London" type="text" required/>
                                    </div>

                        <!-- Email Address (if user not logged in) -->
                        @if(!Auth::check())
                        <div>
                            <label class="block text-gray-700 text-sm mb-1 font-medium" for="email">
                                Email Address
                                <span class="text-red-600">*</span>
                            </label>
                            <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   id="email" name="email" placeholder="your@email.com" type="email" required/>
                                        </div>
                                                @endif
                </form>
                    
                    <!-- Submit Button -->
                    <div class="flex justify-center mt-6">
                        <button type="submit" form="booking-form" class="bg-[#0a86c9] hover:bg-blue-700 px-10 text-white text-xs py-2 rounded-md transition-colors">
                            Book a Clean
                        </button>
                        </div>
                                    </div>
                                    </div>
                                    </div>
    </section>
@endsection

@section('page_css')
<style>
    /* Focus styles for form elements */
    input:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(13, 122, 198, 0.1);
    }
</style>
@endsection

@section('page_js')
    <script>
    // Simple form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const streetAddress = document.getElementById('street_address').value.trim();
        const email = document.getElementById('email');
        
        if (!streetAddress) {
            e.preventDefault();
            alert('Please enter your street address.');
                return;
            }
        
        if (email && !email.value.trim()) {
            e.preventDefault();
            alert('Please enter your email address.');
                return;
            }

        // For demo purposes, show a success message instead of actual submission
        e.preventDefault();
        alert('Booking request submitted successfully! This is a demo form.');
    });
    </script>
@endsection


