@extends('customer.layouts.app')
@section('title', 'About Us')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="About us hero image" class="w-full h-full object-cover object-right md:object-center" src="{{ asset('public/assets/about/about_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-3xl md:text-5xl">
                About Us
            </h1>
            <p class="text-sm sm:text-base text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » About Us
            </p>
        </div>
    </section>

    <!-- About Section -->
    <section class="max-w-7xl mx-auto px-4 py-20">
        <div class="flex flex-col md:flex-row w-full">
            <div class="space-y-4 md:w-1/2 mb-16 md:mb-0 relative">
                <img alt="Cleaning service team" class="rounded-lg object-cover w-50 h-50 md:w-80 md:h-80" src="{{ asset('public/assets/about/about_img_07.jpg') }}"/>
                <div class=""> 
                    <img alt="Professional cleaner at work" class="rounded-lg object-cover w-50 h-50 md:w-80 md:h-80 absolute left-[30%] top-[35%] md:left-[30%] md:top-[25%] outline outline-8 md:outline-20 outline-offset-0 outline-white" src="{{ asset('public/assets/about/about_img_04.jpg') }}"/>
                </div>
            </div>
            <div class="md:w-1/2 space-y-8 mt-8 md:mt-0 md:pl-8">
                <h6 class="text-sm uppercase text-gray-400 tracking-widest mb-0">
                    Who we are
                </h6>
                <h2 class="text-[#0D7AC6] font-extrabold text-3xl md:text-4xl leading-tight">
                    The Most Reliable Cleaning<br/>Service in the UK
                </h2>
                <p class="text-base md:text-lg text-gray-500 leading-relaxed max-w-lg">
                    At KellBell, we pride ourselves on delivering outstanding cleaning services across the UK. With years of experience in the industry, our professional team is dedicated to exceeding your expectations with every clean. We understand that a clean space isn't just about appearances—it's about creating healthy environments where families and businesses can thrive.
                </p>
                <div class="space-y-6 max-w-lg">
                    <div class="flex space-x-4">
                        <div class="flex items-center justify-center w-16 h-16 md:w-20 md:h-20 rounded-md text-[#F9D71C] flex-shrink-0">
                            <img src="{{ asset('public/assets/about/about1.svg') }}" alt="Quality home cleaning icon" class="w-full h-full">
                        </div>
                        <div>
                            <h6 class="text-base font-semibold text-gray-900 uppercase mb-2">
                                Quality Home Cleaning
                            </h6>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">
                                We bring a fresh approach to home cleaning with our attention to detail and commitment to using eco-friendly products that are safe for your family and pets.
                            </p>
                        </div>
                    </div>
                    <div class="flex space-x-4">
                        <div class="flex items-center justify-center w-16 h-16 md:w-20 md:h-20 rounded-md text-[#F9D71C] flex-shrink-0">
                            <img src="{{ asset('public/assets/about/about2.svg') }}" alt="Expert cleaner team icon" class="w-full h-full">
                        </div>
                        <div>
                            <h6 class="text-base font-semibold text-gray-900 uppercase mb-2">
                                Expert Cleaner Team
                            </h6>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">
                                Our cleaning professionals are carefully selected, thoroughly trained, and fully vetted to ensure you receive consistently high-quality service with every visit.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blue Info Section -->
    <section class="text-white mb-16 text-center bg-cover mx-auto bg-no-repeat bg-center px-4 py-16" style="background-image: url('{{ asset('public/assets/about/about_img_03.jpg') }}');">
        <div class="pb-24">
            <h3 class="font-extrabold text-3xl md:text-4xl max-w-5xl mx-auto leading-tight mb-6">
                Our Team Will Do Its Best To<br/>Accommodate Your Needs
            </h3>
            <p class="text-base md:text-lg max-w-3xl mx-auto leading-relaxed">
                At KellBell, we understand that every home and business has unique cleaning requirements. Our flexible team works with you to create a customized cleaning plan that fits your schedule and addresses your specific needs. We're committed to making the cleaning process simple and stress-free.
            </p>
        </div>
        <div class="max-w-4xl relative h-fit mx-auto">
            <div class="mt-8 w-full left-[50%] right-[50%] transform -translate-x-1/2 md:-top-12 -top-28 mx-auto absolute flex flex-col sm:flex-row justify-center gap-8 sm:gap-12 bg-yellow-400 rounded-lg py-8 px-12 text-black font-semibold text-base shadow-lg">
                <div class="flex flex-col items-center">
                    <span class="text-3xl md:text-4xl font-extrabold text-white">2000+</span>
                    <span class="text-sm">HAPPY</span>
                    <span class="text-sm">SATISFIED CLIENTS</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-3xl md:text-4xl font-extrabold text-white">10+</span>
                    <span class="text-sm">YEARS</span>
                    <span class="text-sm">IN BUSINESS</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-3xl md:text-4xl font-extrabold text-white">150+</span>
                    <span class="text-sm">BEST</span>
                    <span class="text-sm">CLEANERS</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Business Section -->
    <section class="max-w-7xl mt-40 md:mt-16 mx-auto px-4 md:px-4 py-16 flex flex-col md:flex-row md:space-x-12">
        <div class="md:w-1/2 space-y-8 h-fit">
            <h3 class="text-[#0D7AC6] font-extrabold text-3xl md:text-4xl">
                Our Business
            </h3>
            <p class="text-base md:text-lg text-gray-500 max-w-full leading-relaxed">
                KellBell was founded with a simple mission: to provide premium cleaning services that busy homeowners and businesses can rely on. What started as a small family operation has grown into one of the UK's most trusted cleaning services, while still maintaining our personal touch and attention to detail.
            </p>
            <p class="text-base md:text-lg text-gray-500 max-w-full leading-relaxed">
                We believe that exceptional cleaning service starts with exceptional people. That's why we invest in our team—providing thorough training, fair wages, and opportunities for growth. When our cleaners are happy and valued, they deliver better service to you.
            </p>
            <p class="text-base md:text-lg text-gray-500 max-w-full leading-relaxed">
                Our commitment to quality extends to our methods and materials. We use modern cleaning techniques and eco-friendly products that effectively clean your space without harsh chemicals. This approach protects not just your property, but also your health and the environment.
            </p>
        </div>
        <div class="md:w-1/2 flex flex-col mt-8 md:mt-0 h-80 md:h-125">
            <div class="pr-16 h-1/3 mb-4">
                <img alt="Professional cleaning equipment" class="rounded-lg object-cover w-full h-full shadow-md" src="{{ asset('public/assets/about/about_img_05.jpg') }}"/>
            </div>
            <div class="pl-16 h-1/3 mb-4">
                <img alt="Hand with yellow gloves cleaning surface" class="rounded-lg object-cover w-full h-full shadow-md" src="{{ asset('public/assets/about/about_img_06.jpg') }}"/>
            </div>
            <div class="pr-16 h-1/3">
                <img alt="Person vacuuming floor" class="rounded-lg object-cover w-full h-full shadow-md" src="{{ asset('public/assets/about/about_img_08.jpg') }}"/>
            </div>
        </div>
    </section>

    <!-- Locations Section -->
    <section class="bg-gray-200 mx-auto py-16">
        <div class="max-w-7xl mx-auto relative">
            <div class="md:w-1/2">
                <img src="{{ asset('public/assets/about/about_img_02.jpg') }}" alt="About our locations" class="w-full h-auto"/>
            </div>
            
            <div class="bg-white rounded-lg p-8 md:w-3/5 mx-auto shadow-xl md:absolute left-[30%] top-24">
                <h3 class="text-[#0D7AC6] font-extrabold text-3xl md:text-4xl mb-8 text-center md:absolute left-[35%] -top-16">
                    Our Locations
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-base text-gray-700">
                    <div>
                        <h6 class="font-bold uppercase mb-2 text-lg">
                            LONDON AREA
                        </h6>
                        <p class="mb-4 text-gray-400 text-base max-w-[180px]">
                            We provide comprehensive cleaning services throughout London and surrounding areas, including regular home cleaning, deep cleaning, move-in/move-out services, and commercial cleaning.
                        </p>
                        <ul class="font-semibold text-base space-y-1 max-w-[180px]">
                            <li>London</li>
                            <li>Greenwich</li>
                            <li>Lewisham</li>
                            <li>Croydon</li>
                            <li>Bromley</li>
                            <li>Bexley</li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-bold uppercase mb-2 text-lg">
                            MANCHESTER AREA
                        </h6>
                        <p class="mb-4 text-gray-400 text-base max-w-[180px]">
                            Our Manchester team delivers exceptional cleaning services across the city and neighboring areas, with flexible scheduling options to meet your needs.
                        </p>
                        <ul class="font-semibold text-base space-y-1 max-w-[180px]">
                            <li>Manchester</li>
                            <li>Salford</li>
                            <li>Stockport</li>
                            <li>Bolton</li>
                            <li>Bury</li>
                            <li>Oldham</li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-bold uppercase mb-2 text-lg">
                            BIRMINGHAM AREA
                        </h6>
                        <p class="mb-4 text-gray-400 text-base max-w-[180px]">
                            Serving Birmingham and the West Midlands with reliable, high-quality cleaning solutions for homes and businesses of all sizes.
                        </p>
                        <ul class="font-semibold text-base space-y-1 max-w-[180px]">
                            <li>Birmingham</li>
                            <li>Solihull</li>
                            <li>Wolverhampton</li>
                            <li>Walsall</li>
                            <li>Dudley</li>
                            <li>Coventry</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <!-- Using Tailwind CSS - no additional CSS needed -->
@endsection