@extends('customer.layouts.app')
@section('title', 'Privacy Policy')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Privacy Policy" class="w-full h-full object-cover object-center" src="{{ asset('public/assets/privacy/privacy_img_01.jpg') }}"/>
        <div class="absolute inset-0 bg-white bg-opacity-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0a86c9] font-black text-3xl md:text-4xl lg:text-5xl">
                Privacy Policy
            </h1>
            <p class="text-sm text-black/80 mt-1 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Privacy Policy
            </p>
            </div>
        </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:space-x-10">
            <!-- Sidebar Navigation -->
            <nav class="w-full md:w-64 text-gray-500 text-lg leading-relaxed">
                <ul class="space-y-1 text-sm">
                    <li class="text-sm text-black font-normal">
                        <span class="text-gray-900 font-normal text-sm">» </span><span class="font-normal">Our Policy</span>
                    </li>
                    <li class="text-sm text-black font-normal">Who we are</li>
                    <li class="text-sm text-black font-normal">Our legal status</li>
                    <li class="text-sm text-black font-normal">Information We Collect</li>
                    <li class="text-sm text-black font-normal">Personal Data</li>
                    <li class="text-sm text-black font-normal">Services</li>
                </ul>
            </nav>
            
            <!-- Divider -->
            <div class="md:border-l border-b mt-6 md:mt-0 border-gray-300"></div>
            
            <!-- Main Content Area -->
            <div class="flex min-h-screen">
                <div class="flex-1 py-8 md:py-0 md:px-8">
                    
                    <!-- Our Policy Section -->
                    <div class="mb-8">
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Our Policy</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            At KellBell, we are committed to protecting your privacy and ensuring your personal information is handled securely. This Privacy Policy explains how we collect, use, and protect your personal information when you use our website or services. By using our services, you agree to the collection and use of information in accordance with this policy.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            We take your privacy seriously and will only use your personal information to administer your account and provide the products and services you have requested from us. We will never sell, rent or share your personal information with third parties for marketing purposes without your explicit consent.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            Our website may contain links to other websites of interest. However, once you have used these links to leave our site, you should note that we do not have any control over that other website. Therefore, we cannot be responsible for the protection and privacy of any information which you provide whilst visiting such sites.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Who we are</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            KellBell is a professional cleaning service provider operating throughout the UK. We connect clients with qualified cleaning professionals to provide home and business cleaning services. Our platform allows clients to book, manage, and pay for cleaning services online.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            As a company, we are registered with the Information Commissioner's Office (ICO) and comply with all applicable data protection laws, including the UK GDPR and the Data Protection Act 2018. We process personal data in order to provide our services effectively.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            Our team is dedicated to ensuring that all personal information is handled responsibly and in accordance with legal requirements. If you have any questions about how we handle your data, please contact our data protection officer via email at privacy@kellbell.co.uk.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Our legal status</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            KellBell Limited is registered in England and Wales under company number 12345678. Our registered office is located at 123 Clean Street, London, UK.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            We are registered with the Information Commissioner's Office under registration number ZA123456. We collect and process personal data in accordance with applicable data protection laws.
                        </p>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            As a cleaning service provider, we also maintain appropriate insurance coverage, including public liability and employer's liability insurance, to protect both our clients and our staff.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Information We Collect</h2>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            To provide our services, we collect and process the following types of information:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1. Account information:</strong> When you register for our services, we collect your name, email address, phone number, and physical address.</p>
                            <p class="mb-2"><strong>2. Service information:</strong> Details about the cleaning services requested, including property size, cleaning frequency, special requirements, and access arrangements.</p>
                            <p class="mb-2"><strong>3. Payment information:</strong> We collect payment details to process transactions. Credit card information is processed securely by our payment processors and is not stored on our servers.</p>
                            <p class="mb-2"><strong>4. Communications:</strong> We keep records of customer communications, including emails, phone calls, and in-app messages to provide support and improve our services.</p>
                            <p class="mb-2"><strong>5. Website usage:</strong> We collect information about how you use our website through cookies and similar technologies to improve functionality and user experience.</p>
                        </div>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Personal Data</h2>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Your personal data is processed in accordance with the following principles:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1.</strong> We only collect personal data that is necessary for providing our services.</p>
                            <p class="mb-2"><strong>2.</strong> We keep your personal data secure using appropriate technical and organizational measures.</p>
                            <p class="mb-2"><strong>3.</strong> We retain your personal data only for as long as necessary to fulfill the purposes for which it was collected.</p>
                            <p class="mb-2"><strong>4.</strong> We respect your rights regarding your personal data, including:</p>
                            <div class="ml-6 mb-4">
                                <p class="mb-1">• The right to access your data</p>
                                <p class="mb-1">• The right to rectification</p>
                                <p class="mb-1">• The right to erasure</p>
                                <p class="mb-1">• The right to restrict processing</p>
                                <p class="mb-1">• The right to data portability</p>
                                <p class="mb-1">• The right to object to processing</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                            To exercise any of these rights, please contact us at privacy@kellbell.co.uk.
                        </p>
                        
                        <h2 class="text-[#0a86c9] font-semibold text-base mb-4">Services</h2>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            We process your personal data to provide the following services:
                        </p>
                        <div class="text-gray-600 text-sm mb-6 leading-relaxed">
                            <p class="mb-2"><strong>1. Cleaning service provision:</strong> We use your information to arrange and deliver cleaning services at your property.</p>
                            <p class="mb-2"><strong>2. Customer support:</strong> We use your contact information to communicate with you about your bookings and respond to inquiries.</p>
                            <p class="mb-2"><strong>3. Payment processing:</strong> We process your payment information to charge for services rendered.</p>
                            <p class="mb-2"><strong>4. Service improvement:</strong> We analyze usage patterns and feedback to improve our platform and services.</p>
                            <p class="mb-2"><strong>5. Marketing communications:</strong> With your consent, we may send you promotional emails about our services. You can opt out of these communications at any time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
