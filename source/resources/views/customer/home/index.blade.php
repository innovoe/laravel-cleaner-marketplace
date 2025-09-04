@extends('customer.layouts.app')
@section('title', 'Home')

@php ( $services = $datas['services'] )
@php ( $cleaners = $datas['cleaners'] )
@php ( $setting = $datas['setting'][0] )
@php ( $isNotif = $datas['isNotif'])

@if((Auth::user() == null) || (Auth::user()->staff_id == '-1'))
    @php( $booking_url = route('customer.booking.index') )
@else
    @php( $booking_url = route('customer.booking.index') )
@endif

@section('content')
    <!-- Responsive Breakpoint Indicator (for debugging) -->
    <!-- <div class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 bg-black text-white px-3 py-1 rounded text-sm font-mono">
        <span class="block md:hidden">SM</span>
        <span class="hidden md:block lg:hidden">MD</span>
        <span class="hidden lg:block xl:hidden">LG</span>
        <span class="hidden xl:block 2xl:hidden">XL</span>
        <span class="hidden 2xl:block">2XL</span>
    </div> -->

    <main>
        <!-- Hero section -->
        <!-- mobile view -->
        <section class="lg:hidden relative bg-gray-200">
            <div class="lg:hidden">
                <img class="pt-16 w-full h-[450px] object-cover" style="object-position: calc(60% - 100px) center;" src="{{ asset('public/assets/home/home_img_01.jpg') }}" alt="">
            </div>
            <div class="w-fit absolute -left-16 top-16 scale-75 ml-10">
                <div class="flex text-start space-x-3 text-base font-semibold mb-3 select-none">
                    <span>Excellent</span>
                    <div class="flex space-x-1">
                        <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-6 h-6">
                        <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-6 h-6">
                        <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-6 h-6">
                        <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-6 h-6">
                        <img src="{{ asset('public/assets/home/halfstar.svg') }}" alt="" class="w-6 h-6">
                        <div class="h-[36px] w-[36px] relative">
                            <img src="{{ asset('public/assets/home/fullstar.svg') }}" alt="" class="absolute -right-1 scale-140 -top-1">
                        </div>
                    </div>
                    <span>Trustpilot</span>
                </div>
                <h1 class="text-4xl font-extrabold text-[#0D7AC6] leading-tight">
                    Book a Trusted<br/>Cleaner Online Today
                </h1> 
            </div> 
            <div class="flex mx-auto absolute bottom-3 left-[50%] transform -translate-x-[50%] w-full justify-center items-center space-x-4 m-2 select-none">
                <div class="flex items-center space-x-2 text-xs font-semibold text-gray-900">
                    <img alt="Icon of a house representing Home Cleaning" class="w-6 h-6" height="32" src="{{ asset('public/assets/home/Home.svg') }}" width="32"/>
                    <span>Home Cleaning</span>
                </div>
                <div class="flex items-center space-x-2 text-xs font-semibold text-gray-900">
                    <img alt="Icon of a briefcase representing Business Cleaning" class="w-5 h-5" height="28" src="{{ asset('public/assets/home/home2.svg') }}" width="28"/>
                    <span>Business Cleaning</span>
                </div>
            </div>
            <div class="bg-yellow-400 w-[98%] left-[50%] transform -translate-x-[50%] rounded-lg p-3 absolute mx-auto -bottom-12">
                <div class="flex gap-2">
                    <input type="text" class="flex-1 bg-white rounded-lg px-2 py-2 text-sm" placeholder="Enter your postcode">
                    <a href="{{ $booking_url }}" class="bg-[#0D7AC6] border border-white text-white text-xs font-semibold px-2 py-2 rounded-lg hover:bg-white hover:text-[#0D7AC6] transition text-center whitespace-nowrap">
                        Check Service
                    </a>
                </div>
            </div>
        </section>

        <!-- desktop view -->
        <section class="hidden lg:block relative">
            <!-- Full width fake background image -->
            <!-- <div class="absolute inset-0 bg-center bg-cover bg-no-repeat hidden 2xl:block" style="margin: 96px 0; background-image: url('{{ asset('public/assets/home/home_img_fake_bg.webp') }}');"></div> -->
            
            <!-- Main hero image - full width -->
            <div class="md:bg-center w-full bg-cover bg-no-repeat relative z-10 h-[600px]" style="background-image: url('{{ asset('public/assets/home/home_img_01.jpg') }}');">
                
                <!-- Inner container for content only -->
                <div class="mx-auto max-w-7xl px-4">
                    <div class="w-fit pt-40">
                        <div class="flex items-center text-start space-x-3 text-lg md:text-xl lg:text-2xl font-semibold mb-4 select-none">
                            <span>Excellent</span>
                            <div class="flex space-x-1">
                                <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-7 h-7">
                                <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-7 h-7">
                                <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-7 h-7">
                                <img src="{{ asset('public/assets/home/star.svg') }}" alt="" class="w-7 h-7">
                                <img src="{{ asset('public/assets/home/halfstar.svg') }}" alt="" class="w-7 h-7">
                                <div class="h-[36px] w-[36px] relative">
                                    <img src="{{ asset('public/assets/home/full_star.svg') }}" alt="" class="absolute -right-1 scale-140 -top-1">
                                </div>
                            </div>
                            <span>&nbsp;Trustpilot</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-[#0D7AC6] leading-tight">
                            Book a Trusted<br/>Cleaner Online Today
                        </h1> 
                    </div> 
                    
                    <div class="flex mx-auto w-fit items-center space-x-12 m-2 select-none mt-40">

                        <div class="flex items-center space-x-3 text-base font-medium text-gray-900">
                            <img alt="Icon of a house representing Home Cleaning" class="w-12 h-12" height="32" src="{{ asset('public/assets/home/Home.svg') }}" width="32"/>
                            <span>Home Cleaning</span>
                        </div>
                        <div class="flex items-center space-x-3 text-base font-medium text-gray-900">
                            <img alt="Icon of a briefcase representing Business Cleaning" class="w-12 h-12" height="28" src="{{ asset('public/assets/home/home2.svg') }}" width="28"/>
                            <span>Business Cleaning</span>
                        </div>
                    </div>
                    
                    <div class="bg-yellow-400 w-[60%] rounded-lg py-8 px-16 mx-auto mt-8">
                        <div class="flex justify-between gap-4">
                            <input type="text" class="flex-1 bg-white rounded-lg px-6 py-4 text-base" placeholder="Enter your postcode">
                            <a href="{{ $booking_url }}" class="bg-[#0D7AC6] border border-white text-white text-base font-semibold px-8 py-4 rounded-lg hover:bg-white hover:text-[#0D7AC6] transition whitespace-nowrap">
                                Check Service
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- why choose us -->
        <!-- Mobile view -->
        <section class="lg:hidden mx-auto mt-20 px-4">
            <div class="flex" style="height: 350px;">
                <div class="w-2/5">
                    <img class="w-full object-contain" style="height: 350px;" src="{{ asset('public/assets/home/home_img_03.png') }}" alt="">
                </div>
                <div class="w-3/5 pl-4 flex items-center">
                    <div class="w-full">
                        <p class="text-xs text-gray-400 font-semibold mb-1 select-none">WHY CHOOSE US</p>
                        <h2 class="text-lg font-extrabold text-[#0D7AC6] mb-4 leading-tight">
                            The Most Reliable in<br/>Home Cleaning
                        </h2>
                        <ul class="space-y-3 text-sm font-semibold text-gray-900">
                            <li class="flex items-center space-x-2">
                                <img alt="Icon of a hand holding a clock representing convenience" class="w-6 h-6 flex-shrink-0" src="{{ asset('public/assets/home/wcu1.svg') }}"/>
                                <span class="text-xs">CONVENIENCE</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <img alt="Icon of a hand holding a wrench representing flexible" class="w-6 h-6 flex-shrink-0" src="{{ asset('public/assets/home/wcu2.svg') }}"/>
                                <span class="text-xs">FLEXIBLE</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <img alt="Icon of a hand holding a shield representing reliable" class="w-6 h-6 flex-shrink-0" src="{{ asset('public/assets/home/wcu3.svg') }}"/>
                                <span class="text-xs">RELIABLE</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <img alt="Icon of a hand holding a sun representing dignified work opportunities" class="w-6 h-6 flex-shrink-0" src="{{ asset('public/assets/home/wcu4.svg') }}"/>
                                <span class="text-xs leading-tight">DIGNIFIED WORK<br/>OPPORTUNITIES</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Desktop view -->
        <section class="hidden lg:block max-w-7xl mx-auto mt-20 px-4">
            <div class="flex mt-16">
                <div class="w-1/2 relative">
                    <img class="absolute h-150 left-[24%] -top-24" style="z-index:10" src="{{ asset('public/assets/home/home_img_03.png') }}" alt="">
                </div>
                <div class="w-1/2 my-8">
                    <div class="flex-1 max-w-lg">
                        <p class="text-sm text-gray-400 font-semibold mb-2 select-none">WHY CHOOSE US</p>
                        <h2 class="text-3xl font-extrabold text-[#0D7AC6] mb-8 leading-snug">
                            The Most Reliable in<br/>Home Cleaning
                        </h2>
                        <ul class="space-y-6 text-base font-semibold text-gray-900">
                            <li class="flex items-center space-x-4">
                                <img alt="Icon of a hand holding a clock representing convenience" class="w-12 h-12" src="{{ asset('public/assets/home/wcu1.svg') }}"/>
                                <span>CONVENIENCE</span>
                            </li>
                            <li class="flex items-center space-x-4">
                                <img alt="Icon of a hand holding a wrench representing flexible" class="w-12 h-12" src="{{ asset('public/assets/home/wcu2.svg') }}"/>
                                <span>FLEXIBLE</span>
                            </li>
                            <li class="flex items-center space-x-4">
                                <img alt="Icon of a hand holding a shield representing reliable" class="w-12 h-12" src="{{ asset('public/assets/home/wcu3.svg') }}"/>
                                <span>RELIABLE</span>
                            </li>
                            <li class="flex items-center space-x-4">
                                <img alt="Icon of a hand holding a sun representing dignified work opportunities" class="w-12 h-12" src="{{ asset('public/assets/home/wcu4.svg') }}"/>
                                <span>DIGNIFIED WORK OPPORTUNITIES</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- how it works -->
        <section class="bg-[#f2f4f5] px-4 py-12">
            <div class="md:max-w-7xl mx-auto">
                <div class="text-center pt-8 md:w-1/2 mx-auto">
                    <p class="text-gray-400 text-sm font-semibold mb-2">PROCESS OF WORK</p>
                    <h1 class="text-[#0D7AC6] text-4xl font-extrabold mb-4">How it Works</h1>
                    <p class="text-gray-400 text-base leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo quis morbi gravida dictum ipsum lorem.</p>
                </div>

                <div class="md:h-80 bg-no-repeat bg-center md:w-[80%] border border-[#f2f4f5] mx-auto mt-8" style="background-image: url('{{ asset('public/assets/home/pattern.svg') }}'); background-size: 80% auto;">
                    <div class="w-[80%] md:w-[70%] flex flex-col md:flex-row justify-around mx-auto pt-16 space-y-8 md:space-y-0">
                        <div class="text-center w-fit mx-auto">
                            <img src="{{ asset('public/assets/home/hiw1.svg') }}" alt="" class="mx-auto mb-3 w-20 h-20 md:w-40 md:h-40 md:mb-4">
                            <h1 class="font-semibold text-sm md:text-base">FILL ONLINE FORM</h1>
                        </div>
                        <div class="text-center w-fit mx-auto">
                            <img src="{{ asset('public/assets/home/hiw2.svg') }}" alt="" class="mx-auto mb-3 w-20 h-20 md:w-40 md:h-40 md:mb-4">
                            <h1 class="font-semibold text-sm md:text-base">GET EXPERT CLEANER</h1>
                        </div>
                        <div class="text-center w-fit mx-auto mb-12 md:mb-16">
                            <img src="{{ asset('public/assets/home/hiw3.svg') }}" alt="" class="mx-auto mb-3 w-20 h-20 md:w-40 md:h-40 md:mb-4">
                            <h1 class="font-semibold text-sm md:text-base">RELAX & ENJOY</h1>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- safety -->
        <section class="my-16 md:max-w-7xl mx-auto px-4">
            <div class="text-center md:w-1/2 mx-auto mb-12">
                <h1 class="text-[#0D7AC6] text-4xl font-extrabold mb-4">Your Safety, Our Priority</h1>
                <p class="text-gray-400 text-base leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo quis morbi gravida dictum ipsum lorem consectetur adipiscing elit. Dictum mi commodo.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-4 md:w-2/3 px-4 md:px-8 mx-auto font-semibold text-base">
                <div class="flex bg-[#f2f4f5] rounded-lg p-4 md:px-6 items-center gap-4">
                    <img src="{{ asset('public/assets/home/safety1.svg') }}" alt="" class="w-8 h-8">
                    <h2>TOXIN FREE CLEANING</h2>
                </div>
                <div class="flex bg-[#f2f4f5] rounded-lg p-4 md:px-6 items-center gap-4">
                    <img src="{{ asset('public/assets/home/safety3.svg') }}" alt="" class="w-8 h-8">
                    <h2>HELP START TO FINISH</h2>
                </div>
                <div class="flex bg-[#f2f4f5] rounded-lg p-4 md:px-6 items-center gap-4">
                    <img src="{{ asset('public/assets/home/safety2.svg') }}" alt="" class="w-8 h-8">
                    <h2>EFFICIENT EQUIPMENT</h2>
                </div>
                <div class="flex bg-[#f2f4f5] rounded-lg p-4 md:px-6 items-center gap-4">
                    <img src="{{ asset('public/assets/home/safety4.svg') }}" alt="" class="w-8 h-8">
                    <h2>SAFETY PRIORITY</h2>
                </div>
            </div>
        </section>

        <!-- team -->
        <section class="bg-cover mx-auto bg-no-repeat bg-center relative py-16" style="background-image: url('{{ asset('public/assets/home/home_img_02.jpg') }}');">
            <div class="md:max-w-7xl mx-auto">
                <div class="flex mx-auto items-center text-white min-h-64">
                    <div class="w-full sm:w-[90%] lg:w-[60%] md:pr-20 pl-4 md:pl-28">
                        <h1 class="font-bold text-3xl mb-6">Want to Join with Our Team?</h1>
                        <p class="font-light text-base leading-relaxed mb-8">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo quis morbi gravida dictum ipsum lorem consectetur adipiscing elit. Dictum mi commodo.</p>
                        <a href="{{ url('/become_cleaner') }}" class="bg-yellow-400 text-base font-semibold px-8 py-3 rounded-lg hover:bg-yellow-300 transition">Apply Now</a>
                    </div>
                    <div class="h-64 p-0 w-[20%] sm:w-[10%] lg:w-[40%] relative">
                        <img src="{{ asset('public/assets/home/home_img_04.png') }}" alt="" class="md:h-48 hidden md:block lg:h-150 absolute -bottom-16">
                    </div>
                    <img src="{{ asset('public/assets/home/home_img_04.png') }}" alt="" class="h-38 sm:h-40 md:h-64 lg:h-150 absolute bottom-0 right-10 md:hidden">
                </div>
                
            </div>
        </section>

        <!-- our star -->
        <section class="my-12 max-w-7xl mx-auto px-4">
            <h1 class="text-[#0D7AC6] text-4xl font-extrabold text-center mb-12">Meet Some of Our Stars</h1>
            <div class="md:flex space-y-6 md:space-y-0 gap-6 py-8 justify-center">
                <div class="bg-gray-100 rounded-2xl p-6 text-center h-fit mx-8 md:mx-0">
                    <img alt="" class="w-full h-auto rounded-2xl mb-6" height="300" src="{{ asset('public/assets/home/star1.png') }}" width="300"/>
                    <h2 class="font-extrabold text-gray-800 text-lg uppercase tracking-wide mb-3">
                        SUZANA ALEKSANDRA
                    </h2>
                    <p class="text-gray-400 text-base leading-relaxed mb-4">
                        CLEANING SPECIALIST<br/>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo.
                    </p>
                    <div class="flex justify-center space-x-1 text-yellow-400 text-xl">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="bg-gray-100 rounded-2xl p-6 text-center h-fit mx-8 md:mx-0">
                    <img alt="" class="w-full h-auto rounded-2xl mb-6" height="300" src="{{ asset('public/assets/home/star2.png') }}" width="300"/>
                    <h2 class="font-extrabold text-gray-800 text-lg uppercase tracking-wide mb-3">
                        MARIA SOLODINA
                    </h2>
                    <p class="text-gray-400 text-base leading-relaxed mb-4">
                        CLEANING SPECIALIST<br/>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo.
                    </p>
                    <div class="flex justify-center space-x-1 text-yellow-400 text-xl">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="bg-gray-100 rounded-2xl p-6 text-center h-fit mx-8 md:mx-0">
                    <img alt="" class="w-full h-auto rounded-2xl mb-6" height="300" src="{{ asset('public/assets/home/star3.png') }}" width="300"/>
                    <h2 class="font-extrabold text-gray-800 text-lg uppercase tracking-wide mb-3">
                        JANET KIM
                    </h2>
                    <p class="text-gray-400 text-base leading-relaxed mb-4">
                        CLEANING SPECIALIST<br/>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo.
                    </p>
                    <div class="flex justify-center space-x-1 text-yellow-400 text-xl">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="bg-gray-100 rounded-2xl p-6 text-center h-fit mx-8 md:mx-0">
                    <img alt="" class="w-full h-auto rounded-2xl mb-6" height="300" src="{{ asset('public/assets/home/star4.png') }}" width="300"/>
                    <h2 class="font-extrabold text-gray-800 text-lg uppercase tracking-wide mb-3">
                        KLARA BELL
                    </h2>
                    <p class="text-gray-400 text-base leading-relaxed mb-4">
                        CLEANING SPECIALIST<br/>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dictum mi commodo.
                    </p>
                    <div class="flex justify-center space-x-1 text-yellow-400 text-xl">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- book a Clean -->
        <section class="mt-12 bg-[#f2f4f5] my-16 px-4">
            <div class="lg:flex text-center max-w-7xl mx-auto justify-center">
                <div class="lg:w-2/3 py-16">
                    <h1 class="text-center font-semibold text-xl mb-6 leading-relaxed">LET US MAKE YOUR LIFE EASIER<br/>TRY OUT OUR ONLINE BOOKING SYSTEM FOR ON DEMAND CLEANING</h1>
                    <div class="flex justify-center my-8">
                        <a href="{{ $booking_url }}" class="bg-[#0D7AC6] border border-white text-white text-base font-semibold px-8 py-3 rounded-lg hover:bg-white hover:text-[#0D7AC6] transition">
                            Book a Clean
                        </a>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-6 justify-between px-8">
                        <div class="bg-white rounded-lg p-6 flex flex-col items-center text-center flex-1">
                            <img alt="Icon of headset with chat bubble representing 24/7 support system" class="mb-4 w-10 h-10" height="40" src="{{ asset('public/assets/home/book1.svg') }}" width="40"/>
                            <p class="text-sm text-gray-800 leading-relaxed">
                                24/7 Support answers for all your queries
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-6 flex flex-col items-center text-center flex-1">
                            <img alt="Icon of headset with chat bubble representing 24/7 support system" class="mb-4 w-10 h-10" height="40" src="{{ asset('public/assets/home/book2.svg') }}" width="40"/>
                            <p class="text-sm text-gray-800 leading-relaxed">
                                See our FAQ page for answers to all your questions
                            </p>
                        </div>
                        <div class="bg-white rounded-lg p-6 flex flex-col items-center text-center flex-1">
                            <img alt="Icon of headset with chat bubble representing 24/7 support system" class="mb-4 w-10 h-10" height="40" src="{{ asset('public/assets/home/book3.svg') }}" width="40"/>
                            <p class="text-sm text-gray-800 leading-relaxed">
                                Online booking system with automated invoices
                            </p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/3 lg:relative">
                    <div class="bg-[#0D7AC6] py-12 lg:py-0 lg:h-[115%] w-full lg:-top-3 lg:-translate-y-2 z-50 lg:absolute rounded-lg lg:rounded-none">
                        <img src="{{ asset('public/assets/home/book4.svg') }}" alt="" height="72" class="mx-auto mt-8 lg:mt-16 w-18 h-18" width="72">
                        <h1 class="w-fit mx-auto text-white font-bold text-xl mt-4 mb-6">KELLBELL PROMISE</h1>
                        <p class="text-center px-8 pb-8 lg:pb-0 text-white text-base leading-relaxed">We want to ensure that you are 100% happy and satisfied with our service. If you are unhappy in any way, our support team is on standby ready to help.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/pnotify/pnotify.custom.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js')
    <script src="{{ asset('public/admin/vendor/pnotify/pnotify.custom.js') }}"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            var isNotif = '{{$isNotif}}';

            if (isNotif == 1){
                new PNotify({
                    title: 'Congratulations',
                    text: 'Our Support Team will be received your request. Please wait for our reply.',
                    type: 'custom',
                    addclass: 'notification-success',
                    icon: 'fa fa-check'
                });
            }
        });
    </script>
@endsection