@extends('customer.layouts.app')
@section('title', 'FAQ')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="FAQ hero image" class="w-full h-full object-cover object-center" src="{{ asset('public/assets/faq/faq_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-3xl md:text-5xl">
                FAQ
            </h1>
            <p class="text-sm sm:text-base text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » FAQ
            </p>
            </div>
        </section>

    <!-- FAQ Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative">
        <!-- Mobile background image with very low opacity -->
        <div class="absolute inset-0 md:hidden" style="background-image: url('{{ asset('public/assets/faq/faq_img_02.png') }}'); background-size: contain; background-repeat: no-repeat; background-position: center; opacity: 0.1;"></div>
        
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:space-x-12 relative z-10">
            <div class="flex-shrink-0 mb-10 md:mb-0 md:w-1/3 justify-center md:justify-start md:relative hidden md:flex">
                <img alt="Woman standing on white background wearing apron and holding a cleaning machine" class="md:absolute -top-36 md:w-100 md:h-auto" height="600" loading="lazy" src="{{ asset('public/assets/faq/faq_img_02.png') }}" width="300"/>
            </div>

            <div class="md:w-2/3 md:border-t-0 md:border-l border-gray-300 md:px-8 h-fit">
                <h2 class="text-[#0D7AC6] font-semibold text-lg md:text-xl mb-4">
                    Frequently Asked Questions
                </h2>
                <p class="text-gray-500 text-base md:text-lg leading-relaxed mb-8">
                    Find answers to the most common questions about our cleaning services. If you don't see your question answered here, please don't hesitate to contact our friendly customer service team.
                </p>
                
                <div class="space-y-4 text-base text-gray-700">
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            What cleaning services do you offer?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            We offer a comprehensive range of cleaning services including regular home cleaning, deep cleaning, move-in/move-out cleaning, office and commercial cleaning, carpet cleaning, and window cleaning. All our services can be customized to meet your specific needs.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            How do I book a cleaning service?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            Booking is simple! You can book online through our website by clicking the "Book a Clean" button, call our customer service team, or fill out the contact form on our Contact page. We'll respond quickly to confirm your booking details.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            Are your cleaners background-checked and insured?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            Yes, all of our cleaning professionals undergo thorough background checks and are fully insured. Your safety and security are our top priorities.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            What cleaning products do you use?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            We use high-quality, eco-friendly cleaning products that effectively clean without harsh chemicals. If you have specific product preferences or sensitivities, please let us know, and we'll accommodate your needs.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            How much does your cleaning service cost?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            Our pricing depends on the size of your space, type of cleaning required, and frequency of service. We offer competitive rates and transparent pricing. Contact us for a free, no-obligation quote tailored to your specific requirements.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            Do I need to be home during the cleaning?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            It's not necessary to be present during the cleaning. Many of our clients provide a key or arrange for access. However, if you prefer to be home during the first visit to show our team around, that's perfectly fine too.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            What if I'm not satisfied with the cleaning?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            Your satisfaction is guaranteed. If you're not completely happy with any aspect of our service, please contact us within 24 hours, and we'll return to address any areas of concern at no additional cost.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            How often should I schedule a cleaning service?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            This depends on your specific needs. Many clients prefer weekly or bi-weekly service for regular maintenance. Monthly deep cleans are popular for homes that don't need frequent attention. We can help you determine the best schedule based on your lifestyle and preferences.
                        </p>
                    </details>
                    
                    <details class="border-b border-gray-300 pb-4">
                        <summary class="font-semibold cursor-pointer flex justify-between items-center list-none text-base md:text-lg">
                            Can I request the same cleaner for every visit?
                            <i class="fas fa-chevron-down arrow transition-transform duration-200"></i>
                        </summary>
                        <p class="mt-4 text-gray-500 leading-relaxed text-base md:text-lg">
                            Yes! We understand the importance of consistency and trust. Whenever possible, we'll send the same cleaner or team to your property. If your regular cleaner is unavailable, we'll notify you in advance.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Custom JavaScript for FAQ interactions -->
@section('page_js')
<script>
    // Toggle arrow rotation on details open/close
    document.querySelectorAll("details").forEach((detail) => {
        detail.addEventListener("toggle", (e) => {
            const arrow = detail.querySelector(".arrow");
            if (detail.open) {
                arrow.style.transform = "rotate(180deg)";
            } else {
                arrow.style.transform = "rotate(0deg)";
            }
        });
    });
</script>
@endsection