@extends('customer.layouts.app')
@section('title', 'Contact Us')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="Contact us hero image" class="w-full h-full object-cover object-center" src="{{ asset('public/assets/contact/contact_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0.7);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-3xl md:text-5xl">
                Contact Us
            </h1>
            <p class="text-sm sm:text-base text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Contact Us
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <p class="text-sm text-gray-400 uppercase tracking-widest mb-2 select-none font-semibold">
                    CONTACT US
                </p>
                <h2 class="text-[#0D7AC6] font-extrabold text-2xl md:text-4xl mb-6">
                    Get in Touch
                </h2>
                <p class="text-base md:text-lg text-gray-500 mb-8 leading-relaxed max-w-2xl">
                    Have questions or want to book a cleaning service? We're here to help! Fill out the form below, and our team will get back to you as soon as possible. Whether you need a quote, have feedback, or want to learn more about our services, we're happy to assist.
                </p>
            </div>
        </div>

        <div class="md:flex md:max-w-7xl mx-auto gap-8">
            <div class="md:w-2/3">
                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <strong>Error!</strong> Please fix the following issues:
                        <ul class="mt-2 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url('contact_us/sendMessage') }}" method="POST" class="space-y-6">
                    {{ csrf_field() }}
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input 
                            autocomplete="name" 
                            class="border border-gray-300 rounded-md px-4 py-3 text-base text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-transparent" 
                            name="name" 
                            placeholder="Your name" 
                            type="text" 
                            value="{{ old('name') }}"
                            required
                        />
                        <input 
                            autocomplete="email" 
                            class="border border-gray-300 rounded-md px-4 py-3 text-base text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-transparent" 
                            name="email" 
                            placeholder="Your email address" 
                            type="email" 
                            value="{{ old('email') }}"
                            required
                        />
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <select 
                            class="border border-gray-300 rounded-md px-4 py-3 text-base text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-transparent" 
                            name="service" 
                            required
                        >
                            <option value="">Select a service</option>
                            <option value="regular_cleaning" {{ old('service') == 'regular_cleaning' ? 'selected' : '' }}>Regular Cleaning</option>
                            <option value="deep_cleaning" {{ old('service') == 'deep_cleaning' ? 'selected' : '' }}>Deep Cleaning</option>
                            <option value="move_in_out" {{ old('service') == 'move_in_out' ? 'selected' : '' }}>Move In/Out Cleaning</option>
                            <option value="commercial" {{ old('service') == 'commercial' ? 'selected' : '' }}>Commercial Cleaning</option>
                            <option value="other" {{ old('service') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <input 
                            autocomplete="tel" 
                            class="border border-gray-300 rounded-md px-4 py-3 text-base text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-transparent" 
                            name="phone" 
                            placeholder="Phone number" 
                            type="tel" 
                            value="{{ old('phone') }}"
                            required
                        />
                    </div>
                    
                    <textarea 
                        class="border border-gray-300 rounded-md px-4 py-3 text-base text-gray-700 placeholder-gray-400 resize-none focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-transparent w-full" 
                        name="message" 
                        placeholder="Message" 
                        rows="8"
                        required
                    >{{ old('message') }}</textarea>
                    
                    <button 
                        class="bg-[#0D7AC6] text-white font-semibold text-base rounded-md px-8 py-3 hover:bg-[#0b6bb0] transition" 
                        type="submit"
                    >
                        Send Message
                    </button>
                </form>
            </div>

            <aside class="space-y-6 md:w-1/3 mt-12 md:mt-0">
                <div class="bg-gray-100 rounded-lg p-6 flex items-start space-x-4">
                    <div class="text-[#0D7AC6] text-xl mt-1">
                        <img src="{{ asset('public/assets/contact/cu1.svg') }}" alt="Address icon" height="40" width="40">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-700 uppercase mb-2 select-none">
                            ADDRESS
                        </p>
                        <p class="text-sm text-gray-600 leading-relaxed max-w-[220px]">
                            123 Clean Street, London, UK
                        </p>
                    </div>
                </div>

                <div class="bg-gray-100 rounded-lg p-6 flex items-start space-x-4">
                    <div class="text-[#0D7AC6] text-xl mt-1">
                        <img src="{{ asset('public/assets/contact/cu2.svg') }}" alt="Phone icon" height="40" width="40">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-700 uppercase mb-2 select-none">
                            PHONE
                        </p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            (020) 1234-5678
                        </p>
                    </div>
                </div>

                <div class="bg-gray-100 rounded-lg p-6 flex items-start space-x-4">
                    <div class="text-[#0D7AC6] text-xl mt-1">
                        <img src="{{ asset('public/assets/contact/cu3.svg') }}" alt="Email icon" height="40" width="40">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-700 uppercase mb-2 select-none">
                            EMAIL
                        </p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            info@kellbell.co.uk
                        </p>
                    </div>
                </div>

                <div class="bg-gray-100 rounded-lg p-6 flex items-start space-x-4">
                    <div class="text-[#0D7AC6] text-xl mt-1">
                        <img src="{{ asset('public/assets/contact/cu4.svg') }}" alt="Business hours icon" height="40" width="40">
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-700 uppercase mb-2 select-none">
                            BUSINESS HOURS
                        </p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Monday - Friday: 8am to 5pm<br/>
                            Saturday: 9am to 2pm<br/>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- Interactive Map Section -->
    <section class="w-full">
        <div class="w-full h-96 md:h-[500px]">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2478.5!2d-0.0237!3d51.6089!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47d8a7c8c1234567%3A0x1234567890abcdef!2s91%20Wyemead%20Cres%2C%20London%20E4%206HN%2C%20UK!5e0!3m2!1sen!2sus!4v1640995200000!5m2!1sen!2sus" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="KELLBELL Office, UK"
            ></iframe>
        </div>
    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <!-- Using Tailwind CSS - no additional CSS needed -->
@endsection