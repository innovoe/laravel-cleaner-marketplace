@extends('customer.layouts.app')
@section('title', 'Terms & Conditions')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Terms & Conditions" class="w-full h-full object-cover md:object-center" src="{{ asset('public/assets/terms/terms_img_01.jpg') }}"/>
        <div class="absolute inset-0 bg-white bg-opacity-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0a86c9] font-black text-3xl md:text-4xl lg:text-5xl">
                Terms & Conditions
            </h1>
            <p class="text-sm text-black/80 mt-1 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Terms & Conditions
            </p>
            </div>
        </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:space-x-6">
            <!-- Sidebar Navigation -->
            <nav class="w-full md:w-48 text-gray-500 text-lg leading-relaxed flex-shrink-0">
                <ul class="space-y-1 text-sm">
                    <li class="text-sm text-black font-normal">
                        <span class="text-gray-900 font-normal text-sm">» </span><span class="font-normal">Summary</span>
                    </li>
                    <li class="text-sm text-black font-normal">KellBell is a Platform</li>
                    <li class="text-sm text-black font-normal">Representations and Warranties</li>
                    <li class="text-sm text-black font-normal">General</li>
                    <li class="text-sm text-black font-normal">Other Parties</li>
                    <li class="text-sm text-black font-normal">Complaints</li>
                </ul>
            </nav>
            
            <!-- Divider -->
            <div class="md:border-l border-b mt-6 md:mt-0 border-gray-300 flex-shrink-0"></div>
            
            <!-- Main Content Area -->
            <div class="flex-1 min-h-screen">
                <div class="py-8 md:py-0 md:px-6 max-w-none">
                    
                    <!-- Summary Section -->
                    <div class="mb-8">
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Summary</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            These Terms and Conditions govern your use of the KellBell website and services. By accessing our website or using our services, you agree to be bound by these terms. Please read them carefully before making a booking or registering on our platform.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            KellBell provides an online platform connecting clients with independent cleaning professionals. We strive to ensure high-quality service but are not directly responsible for the cleaning services performed. Our role is to facilitate connections between clients and cleaners, handle payments, and provide customer support.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            These terms outline the rights and responsibilities of all parties involved in the KellBell service ecosystem. They cover important aspects such as booking services, payments, cancellations, refunds, and dispute resolution. If you do not agree with any part of these terms, please do not use our services.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            We reserve the right to update or modify these Terms and Conditions at any time without prior notice. Your continued use of our services following any changes constitutes your acceptance of the revised terms. It is your responsibility to review these terms periodically to stay informed about any updates.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">KellBell is a Platform</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            KellBell operates as a technology platform that connects clients with independent cleaning professionals. We are not an employer of cleaners, but rather a marketplace that facilitates transactions between clients and service providers.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            When you book a cleaning service through KellBell, you are entering into a service agreement with the assigned cleaner, while KellBell acts as a payment processor and communication facilitator. We carefully vet all cleaners on our platform, but the actual cleaning services are provided by independent professionals.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            Our platform includes features for booking, scheduling, payment processing, and communication. We charge a service fee for maintaining the platform, providing customer support, and ensuring quality control through our vetting process and review system.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            While we work hard to ensure a high-quality experience, KellBell is not liable for the actual cleaning services performed. However, we do provide a satisfaction guarantee and will work with you to resolve any issues that may arise.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Representations and Warranties</h2>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            By using our services, you represent and warrant that:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1.</strong> You are at least 18 years old and capable of entering into a legally binding agreement.</p>
                            <p class="mb-2"><strong>2.</strong> The information you provide during registration and booking is accurate, current, and complete.</p>
                            <p class="mb-2"><strong>3.</strong> You have the legal right and authority to permit cleaners to access and clean the property for which you are booking services.</p>
                            <p class="mb-2"><strong>4.</strong> You will maintain a safe and healthy environment for cleaners working on your property.</p>
                            <p class="mb-2"><strong>5.</strong> You will not use our services for any illegal or unauthorized purpose.</p>
                        </div>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            In turn, KellBell warrants that:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1.</strong> We will maintain a secure and functional platform for booking cleaning services.</p>
                            <p class="mb-2"><strong>2.</strong> We will carefully vet cleaning professionals who use our platform.</p>
                            <p class="mb-2"><strong>3.</strong> We will process payments securely and accurately.</p>
                            <p class="mb-2"><strong>4.</strong> We will respond promptly to customer inquiries and concerns.</p>
                            <p class="mb-2"><strong>5.</strong> We will honor our satisfaction guarantee and work to resolve any service issues.</p>
                        </div>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">General</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            These Terms and Conditions constitute the entire agreement between you and KellBell regarding your use of our services. They supersede any prior agreements or understandings, whether written or oral.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            If any provision of these Terms is found to be invalid or unenforceable, the remaining provisions will remain in full force and effect. Our failure to enforce any right or provision of these Terms will not be considered a waiver of those rights.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            These Terms are governed by the laws of England and Wales. Any disputes arising from these Terms or your use of our services will be subject to the exclusive jurisdiction of the courts of England and Wales.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            No joint venture, partnership, employment, or agency relationship exists between you and KellBell as a result of these Terms or your use of our platform.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Other Parties</h2>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Our platform involves multiple parties, including:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1. Clients:</strong> Individuals or businesses who book cleaning services through KellBell.</p>
                            <p class="mb-2"><strong>2. Cleaners:</strong> Independent professionals who provide cleaning services through our platform.</p>
                            <p class="mb-2"><strong>3. Payment processors:</strong> Third-party services that handle payment transactions securely.</p>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            Each party has specific rights and responsibilities within the KellBell ecosystem. Clients are responsible for providing accurate information and safe access to properties. Cleaners are responsible for delivering professional services as agreed. KellBell is responsible for maintaining the platform and facilitating transactions.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            We may share certain information with these parties as necessary to provide our services. For example, we share client contact details and property information with assigned cleaners. All such sharing of information is governed by our Privacy Policy.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Complaints</h2>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            We strive to provide excellent service, but we understand that issues may occasionally arise. If you experience any problems with our services, please follow these steps:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1.</strong> Contact our customer support team as soon as possible at help@kellbell.co.uk or call (020) 1234-5678.</p>
                            <p class="mb-2"><strong>2.</strong> Provide detailed information about the issue, including the date of service, specific concerns, and any supporting evidence (such as photos).</p>
                            <p class="mb-2"><strong>3.</strong> Allow us 24-48 hours to investigate and respond to your complaint.</p>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            For service quality issues, we offer a Satisfaction Guarantee. If you're not satisfied with the cleaning service, notify us within 24 hours, and we'll arrange for the cleaner to return and address any overlooked areas at no additional cost.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            For disputes that cannot be resolved through our customer support team, you may be eligible for resolution through alternative dispute resolution. We are committed to resolving all complaints fairly and promptly.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

