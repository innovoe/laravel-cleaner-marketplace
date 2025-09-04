@extends('customer.layouts.app')
@section('title', 'Become a Cleaner')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="Become a cleaner hero image" class="w-full h-full object-cover md:object-bottom" src="{{ asset('public/assets/cleaner/bcleaner_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0.0);">
            <h1 class="mt-6 md:mt-0 text-[#0a86c9] font-black text-3xl md:text-4xl lg:text-5xl">
                Become a Cleaner
            </h1>
            <p class="text-xs sm:text-sm text-black/80 mt-1 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Become a Cleaner
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="max-w-6xl mx-auto pt-24 pb-2 md:mb-16 md:px-0 bg-white">
        <div class="flex flex-col lg:flex-row items-center lg:items-start md:relative md:gap-20">
            <div class="lg:w-1/2 max-w-lg px-6">
                <h2 class="text-[#0a87c9] font-extrabold text-3xl md:text-4xl leading-tight mb-3">
                    Why Become a<br/>Cleaner?
                </h2>
                <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-5">
                    Join the KellBell team and enjoy flexible working hours that fit your schedule. We offer competitive pay, steady work opportunities, and a supportive work environment. As part of our professional team, you'll build valuable skills while helping our clients maintain beautiful, healthy homes and workspaces.
                </p>
                <ul class="text-gray-800 text-sm font-semibold space-y-2">
                    <li class="flex items-center gap-2">
                        <img src="{{ asset('public/assets/cleaner/tick.svg') }}" alt="check" class="w-4 h-4">
                        FLEXIBLE WORKING HOURS
                    </li>
                    <li class="flex items-center gap-2">
                        <img src="{{ asset('public/assets/cleaner/tick.svg') }}" alt="check" class="w-4 h-4">
                        COMPETITIVE PAYMENT RATES
                    </li>
                    <li class="flex items-center gap-2">
                        <img src="{{ asset('public/assets/cleaner/tick.svg') }}" alt="check" class="w-4 h-4">
                        PROFESSIONAL TRAINING PROVIDED
                    </li>
                    <li class="flex items-center gap-2">
                        <img src="{{ asset('public/assets/cleaner/tick.svg') }}" alt="check" class="w-4 h-4">
                        CONSISTENT WORK OPPORTUNITIES
                    </li>
                    </ul>
            </div>
            <div class="lg:w-1/2 flex justify-end">
                <img alt="Smiling woman cleaner wearing a white t-shirt and blue apron holding a mop in a modern kitchen" class="md:absolute -top-12 right-24 md:scale-125 md:max-w-md object-cover" height="300" src="{{ asset('public/assets/cleaner/bcleaner_img_02.png') }}" width="400"/>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="bg-[#f2f4f5] pb-10 py-14 md:mt-[0px]">
        <div class="max-w-6xl mx-auto px-6 sm:px-10 text-center">
            <p class="text-sm text-gray-400 uppercase mb-1 tracking-wide text-center">
                TO BE A CLEANER
            </p>
            <h3 class="text-[#0a87c9] font-extrabold text-3xl md:text-4xl mb-6 text-center">
                You Need
            </h3>
            <ul class="text-base font-bold text-gray-700 text-left space-y-2">
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    To fill in the application form on your phone (do not contact us on social media or at our head office).
                                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    To have worked as a domestic cleaner or gardener for 2 years or more.
                                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    A smartphone with WhatsApp.
                                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    A clean criminal record.
                                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    Previous clients you have worked for who we can contact.
                            </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check text-sm mt-[3px] text-gray-700"></i>
                    To speak English at a basic level.
                            </li>
                        </ul>
            <a href="{{ url('/become_cleaner/apply') }}">
                <button class="bg-[#0a87c9] text-white text-base font-semibold rounded my-2 px-6 py-2 sm:py-3 hover:bg-[#0c5a8f] transition-colors" type="button">
                    Apply Now
                </button>
            </a>
        </div>
    </section>
@endsection