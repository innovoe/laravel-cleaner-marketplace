@extends('customer.layouts.app')
@section('title', 'Become a Cleaner - Apply')

@php( $cleaners = $datas['cleaners'])

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Become a cleaner application" class="w-full h-full object-cover md:object-bottom" src="{{ asset('public/assets/cleaner/bcleaner_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0.0);">
            <h1 class="mt-6 md:mt-0 text-[#0a86c9] font-black text-3xl md:text-4xl lg:text-5xl">
                Become a Cleaner
            </h1>
            <p class="text-sm text-black/80 mt-1 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Become a Cleaner
            </p>
        </div>
    </section>

    <!-- Application Form -->
    <div class="max-w-6xl w-full mx-auto mb-10">
        <!-- Step indicators -->
        <div class="flex items-center justify-around w-full md:w-1/2 mx-auto relative py-6">
            <div class="w-[70%] top-10 border-t border-gray-300 absolute"></div>
            <div class="flex flex-col items-center space-y-1">
                <div class="w-8 h-8 rounded-full border-2 border-[#0a86c9] text-[#0a86c9] z-10 bg-white flex items-center justify-center font-semibold">
                    1
                </div>
                <div class="text-sm text-gray-400">Personal Info</div>
            </div>
            <div class="flex flex-col items-center space-y-1">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-white z-10 flex items-center justify-center font-semibold">
                    2
                </div>
                <div class="text-sm text-gray-400">Extra Info</div>
            </div>
            <div class="flex flex-col items-center space-y-1">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-white z-10 flex items-center justify-center font-semibold">
                    3
                </div>
                <div class="text-sm text-gray-400">Experience</div>
            </div>
            <div class="flex flex-col items-center space-y-1">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-white z-10 flex items-center justify-center font-semibold">
                    4
                </div>
                <div class="text-sm text-gray-400">Documents</div>
            </div>
        </div>

        <!-- Form Container -->
        <section class="panel form-wizard" id="step">
            <div class="panel-body">
                <form class="form-horizontal" novalidate="novalidate" method="post" action="{{ url('/become_cleaner/create')}}" id="become_cleaner_form" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="tab-content">

                        <!-- Step 1: Personal Info -->
                        <div id="step-personal" class="tab-pane active">
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    PERSONAL INFORMATION
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto space-y-5">
                                    <div class="flex items-center space-x-4">
                                        <label for="firstname" class="w-28 text-sm text-gray-600 text-end">First Name <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="firstname" id="firstname" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="surname" class="w-28 text-sm text-gray-600 text-end">Surname <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="surname" id="surname" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="dob" class="w-28 text-sm text-gray-600 text-end">Date of Birth <span class="text-red-500">*</span></label>
                                        <input type="text" data-plugin-datepicker class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="dob" id="dob" required placeholder="YYYY-MM-DD">
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label class="w-28 text-sm text-gray-600 text-end">Gender <span class="text-red-500">*</span></label>
                                        <div class="flex-1 flex items-center space-x-6">
                                            <label class="flex items-center space-x-2">
                                                <input type="radio" name="gender" value="male" checked class="text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                                <span class="text-sm text-gray-600">Male</span>
                                            </label>
                                            <label class="flex items-center space-x-2">
                                                <input type="radio" name="gender" value="female" class="text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                                <span class="text-sm text-gray-600">Female</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="email" class="w-28 text-sm text-gray-600 text-end">Email <span class="text-red-500">*</span></label>
                                        <input type="email" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="email" id="email" required data-cleaners="{{ $cleaners }}">
                                    </div>
                                    <div id='error_email' class="hidden ml-32 text-red-500 text-sm">Please enter another email address.</div>
                                    
                                    <div class="flex items-center space-x-4 relative">
                                        <label for="password" class="w-28 text-sm text-gray-600 text-end">Password <span class="text-red-500">*</span></label>
                                        <input type="password" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 pr-9 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="password" id="password" required>
                                        <i class="fas fa-eye absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer" onclick="togglePassword('password')"></i>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="phone" class="w-28 text-sm text-gray-600 text-end">Phone Number <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="phone" id="phone" placeholder="1234 567890" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="apartment" class="w-28 text-sm text-gray-600 text-end">Unit & Apt <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="apartment" id="apartment" placeholder="E.g. 502 Oceans Place" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="address" class="w-28 text-sm text-gray-600 text-end">Home Address <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="address" id="address" placeholder="E.g. Block H, 674 steve Biko St" required>
                                    </div>
                                    <div id='error_address' class="hidden ml-32 text-red-500 text-sm">Please enter valid address.</div>
                                    
                                    <input type="hidden" id="lat" name="lat"/>
                                    <input type="hidden" id="lng" name="lng"/>
                                    <input type="hidden" id="addr" name="addr" value="" />
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="suburb" class="w-28 text-sm text-gray-600 text-end">Suburb <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="suburb" id="suburb" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="identification" class="w-28 text-sm text-gray-600 text-end">ID/Passport <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="identification" id="identification" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="zip" class="w-28 text-sm text-gray-600 text-end">Postal Code <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="zip" id="zip" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    EMERGENCY CONTACT INFORMATION
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto space-y-5">
                                    <div class="flex items-center space-x-4">
                                        <label for="emergency_name" class="w-28 text-sm text-gray-600 text-end">Name <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="emergency_name" id="emergency_name" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="emergency_phone" class="w-28 text-sm text-gray-600 text-end">Phone <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="emergency_phone" id="emergency_phone" required>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="emergency_rel" class="w-28 text-sm text-gray-600 text-end">Relationship <span class="text-red-500">*</span></label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="emergency_rel" id="emergency_rel" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Extra Info -->
                        <div id="step-extra" class="tab-pane">
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    ADDITIONAL INFORMATION
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto space-y-4">
                                    <div class="space-y-3">
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="use_whatsapp" name="use_whatsapp" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Use WhatsApp?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="cleaning_cert" name="cleaning_cert" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Have a cleaning certificate?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="finish_school" name="finish_school" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Did you finish school?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="around_dogs" name="around_dogs" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Can you work around dogs?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="around_cats" name="around_cats" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Can you work around cats?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="laundry_ironing" name="laundry_ironing" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Can you do laundry and ironing?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="can_cleanOffice" name="can_cleanOffice" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Do you have experience cleaning offices?</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-3">
                                            <input type="checkbox" id="can_cleanHouse" name="can_cleanHouse" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Do you have experience cleaning a guesthouse/hotel/BnB?</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Available Days -->
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    AVAILABLE DAYS
                                    <span class="text-red-500 hidden ml-2" id="work_comment">* At least one must be selected</span>
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto" id="work_days">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="monday" name="monday" value="Monday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Monday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="tuesday" name="tuesday" value="Tuesday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Tuesday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="wednesday" name="wednesday" value="Wednesday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Wednesday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="thursday" name="thursday" value="Thursday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Thursday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="friday" name="friday" value="Friday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Friday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="saturday" name="saturday" value="Saturday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Saturday</span>
                                        </label>
                                        
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" id="sunday" name="sunday" value="Sunday" class="rounded border-gray-300 text-[#1d6dbf] focus:ring-[#1d6dbf]">
                                            <span class="text-sm text-gray-600">Sunday</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Experience -->
                        <div id="step-days" class="tab-pane">
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    YOUR EXPERIENCE
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto space-y-5">
                                    <div class="flex items-center space-x-4">
                                        <label for="work_years" class="w-40 text-sm text-gray-600 text-end">Years of cleaning experience</label>
                                        <select class="w-20 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" id="work_years" name="work_years">
                                            <option value="1" selected>1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                        <span class="text-sm text-gray-600">Years</span>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="miles" class="w-40 text-sm text-gray-600 text-end">Willing to travel</label>
                                        <select class="w-20 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" id="miles" name="miles">
                                            <option value="1" selected>1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                        <span class="text-sm text-gray-600">Miles</span>
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="other_cert" class="w-40 text-sm text-gray-600 text-end">Other certificates</label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" id="other_cert" name="other_cert">
                                    </div>
                                    
                                    <div class="flex items-center space-x-4">
                                        <label for="other_lang" class="w-40 text-sm text-gray-600 text-end">Other languages</label>
                                        <input type="text" class="flex-1 border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" id="other_lang" name="other_lang">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Documents -->
                        <div id="step-bankdetails" class="tab-pane">
                            <div class="bg-[#fafafa] rounded-sm mb-6">
                                <div class="bg-[#f2f2f2] text-gray-500 text-sm font-semibold uppercase px-10 py-4 select-none">
                                    IDENTITY DOCUMENTS
                                </div>
                                <div class="p-6 md:pr-36 md:pl-16 mx-auto space-y-5">
                                    <div class="flex items-start space-x-4">
                                        <label for="document_front" class="w-40 text-sm text-gray-600 text-end pt-2">ID Document Front <span class="text-red-500">*</span></label>
                                        <div class="flex-1">
                                            <input type="file" class="w-full border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="document_front" id="document_front" accept="image/gif, image/jpeg, image/png" required>
                                            <p class="text-sm text-gray-500 mt-1">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-4">
                                        <label for="document_back" class="w-40 text-sm text-gray-600 text-end pt-2">ID Document Back <span class="text-red-500">*</span></label>
                                        <div class="flex-1">
                                            <input type="file" class="w-full border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="document_back" id="document_back" accept="image/gif, image/jpeg, image/png" required>
                                            <p class="text-sm text-gray-500 mt-1">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-4">
                                        <label for="additional_document_front" class="w-40 text-sm text-gray-600 text-end pt-2">Proof of Residence <span class="text-red-500">*</span></label>
                                        <div class="flex-1">
                                            <input type="file" class="w-full border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="additional_document_front" id="additional_document_front" accept="image/gif, image/jpeg, image/png" required>
                                            <p class="text-sm text-gray-500 mt-1">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-4">
                                        <label for="additional_document_back" class="w-40 text-sm text-gray-600 text-end pt-2">DBS Certificate (Optional)</label>
                                        <div class="flex-1">
                                            <input type="file" class="w-full border border-gray-300 rounded text-sm px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#1d6dbf]" name="additional_document_back" id="additional_document_back" accept="image/gif, image/jpeg, image/png">
                                            <p class="text-sm text-gray-500 mt-1">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour. Please note a valid DBS certificate will need to be supplied prior to application approval.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Navigation Footer -->
            <div class="panel-footer">
                <ul class="pager flex justify-between items-center px-10 py-4">
                    <li class="previous disabled">
                        <a class="bg-gray-300 text-gray-500 text-sm border rounded px-8 py-2 cursor-not-allowed">Previous</a>
                    </li>
                    <li class="finish hidden">
                        <a class="bg-[#0a87c9] text-white text-sm border border-[#0a87c9] rounded px-10 py-2 hover:bg-[#1d6dbf] transition cursor-pointer" data-url="{{ url('/become_cleaner/create')}}" data-return-url="{{ url('/')}}">Finish</a>
                    </li>
                    <li class="next">
                        <a class="bg-[#0a87c9] text-white text-sm border border-[#0a87c9] rounded px-10 py-2 hover:bg-[#1d6dbf] transition cursor-pointer">Next</a>
                    </li>
                </ul>
            </div>
        </section>
    </div>
@endsection

@section('page_css')
    <!-- Form validation CSS only -->
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/pnotify/pnotify.custom.css') }}">
    <!-- Date picker CSS -->
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}">
    <!-- Phone input CSS -->
    <link rel="stylesheet" href="{{ asset('public/customer/css/intlTelInput.min.css') }}">
    <style type="text/css">
        .iti--separate-dial-code{width:100%;}
    </style>
@endsection

@section('page_js')
    <script>
        var edge_lat_lng_arr = [];
        var lat = 0; var lng = 0;
        var currentStep = 1;
        var totalSteps = 4;
        
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function updateStepIndicators() {
            // Update step indicators
            for (let i = 1; i <= totalSteps; i++) {
                const indicator = document.querySelector(`.step-indicator[data-step="${i}"]`);
                const label = document.querySelector(`.step-label[data-step="${i}"]`);
                
                if (i < currentStep) {
                    // Completed step
                    indicator.className = 'step-indicator w-8 h-8 rounded-full bg-[#0a86c9] text-white z-10 flex items-center justify-center font-semibold';
                    label.className = 'step-label text-sm text-[#0a86c9]';
                } else if (i === currentStep) {
                    // Current step
                    indicator.className = 'step-indicator w-8 h-8 rounded-full border-2 border-[#0a86c9] text-[#0a86c9] z-10 bg-white flex items-center justify-center font-semibold';
                    label.className = 'step-label text-sm text-[#0a86c9]';
                } else {
                    // Future step
                    indicator.className = 'step-indicator w-8 h-8 rounded-full bg-gray-300 text-white z-10 flex items-center justify-center font-semibold';
                    label.className = 'step-label text-sm text-gray-400';
                }
            }
        }

        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
                pane.style.display = 'none';
            });
            
            // Show current step
            const stepNames = ['step-personal', 'step-extra', 'step-days', 'step-bankdetails'];
            document.getElementById(stepNames[step - 1]).classList.add('active');
            document.getElementById(stepNames[step - 1]).style.display = 'block';
            
            // Update navigation buttons
            const prevBtn = document.querySelector('.previous a');
            const nextBtn = document.querySelector('.next a');
            const finishBtn = document.querySelector('.finish a');
            
            // Previous button
            if (step === 1) {
                prevBtn.className = 'bg-gray-300 text-gray-500 text-sm border rounded px-8 py-2 cursor-not-allowed';
                prevBtn.onclick = null;
            } else {
                prevBtn.className = 'bg-[#0a87c9] text-white text-sm border border-[#0a87c9] rounded px-8 py-2 hover:bg-[#1d6dbf] transition cursor-pointer';
                prevBtn.onclick = () => previousStep();
            }
            
            // Next/Finish buttons
            if (step === totalSteps) {
                nextBtn.parentElement.style.display = 'none';
                finishBtn.parentElement.style.display = 'block';
            } else {
                nextBtn.parentElement.style.display = 'block';
                finishBtn.parentElement.style.display = 'none';
            }
            
            updateStepIndicators();
        }

        function nextStep() {
            // Validate current step
            if (!validateCurrentStep()) {
                return false;
            }
            
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function previousStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function validateCurrentStep() {
            if (currentStep === 1) {
                // Validate personal info
                const required = ['firstname', 'surname', 'dob', 'email', 'password', 'phone', 'apartment', 'address', 'suburb', 'identification', 'zip', 'emergency_name', 'emergency_phone', 'emergency_rel'];
                for (let field of required) {
                    const input = document.getElementById(field);
                    if (!input.value.trim()) {
                        input.focus();
                        return false;
                    }
                }
                
                // Check email validation
                if (!document.getElementById('error_email').classList.contains('hidden')) {
                    return false;
                }
                
                // Check address validation  
                if (!document.getElementById('error_address').classList.contains('hidden')) {
                    return false;
                }
            } else if (currentStep === 2) {
                // Check at least one work day is selected
                const checkedDays = document.querySelectorAll('#work_days input:checked');
                if (checkedDays.length === 0) {
                    document.getElementById('work_comment').classList.remove('hidden');
                    return false;
                } else {
                    document.getElementById('work_comment').classList.add('hidden');
                }
            } else if (currentStep === 4) {
                // Validate required documents
                const requiredFiles = ['document_front', 'document_back', 'additional_document_front'];
                for (let field of requiredFiles) {
                    const input = document.getElementById(field);
                    if (!input.files || input.files.length === 0) {
                        input.focus();
                        return false;
                    }
                }
            }
            
            return true;
        }

        function finishForm() {
            if (validateCurrentStep()) {
                document.getElementById('become_cleaner_form').submit();
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Update step indicators HTML to include data attributes
            const stepIndicators = document.querySelectorAll('.flex.flex-col.items-center.space-y-1');
            stepIndicators.forEach((indicator, index) => {
                const circle = indicator.querySelector('div:first-child');
                const label = indicator.querySelector('div:last-child');
                circle.classList.add('step-indicator');
                circle.setAttribute('data-step', index + 1);
                label.classList.add('step-label');
                label.setAttribute('data-step', index + 1);
            });
            
            // Set up navigation
            showStep(1);
            
            // Add click handlers
            document.querySelector('.next a').onclick = () => nextStep();
            document.querySelector('.finish a').onclick = () => finishForm();
        });
    </script>

    <!-- Keep only essential validation scripts -->
    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/pnotify/pnotify.custom.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-maskedinput/jquery.maskedinput.js') }} "></script>

    <!-- Remove Bootstrap wizard - we're using custom Tailwind solution -->
    <!-- <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script> -->
    <!-- <script src="{{ asset('public/admin/js/theme.admin.extension.js') }}"></script> -->
    
    <!-- Email validation and other existing functionality -->
    <script>
        $(document).ready(function() {
            // Email validation
            $('#email').on('blur', function() {
                var email = $(this).val();
                var cleaners = $(this).data('cleaners');
                var exists = false;
                
                if (cleaners && email) {
                    cleaners.forEach(function(cleaner) {
                        if (cleaner.email === email) {
                            exists = true;
                        }
                    });
                    
                    if (exists) {
                        $('#error_email').removeClass('hidden');
                    } else {
                        $('#error_email').addClass('hidden');
                    }
                }
            });
            
            // Phone number formatting
            $("#phone").intlTelInput({
                onlyCountries: ['GB'],
                separateDialCode: true,
                preferredCountries: [],
            });
            $('#country-listbox').css('display', 'none');
            $('.iti__arrow').css('display', 'none');
        });
    </script>

    <!-- Google Maps and other external scripts -->
    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true&key=AIzaSyD8OJWvqCanCoFm8ZQM8YFOaxIlAHwUIcQ&libraries=places,drawing" type="text/javascript"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('public/customer/js/intlTelInput-jquery.min.js') }}"></script>
    <script src="{{ asset('public/customer/js/intlTelInput.min.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        var lat_longs = new Array();
        var events = new Array();
        var drawingManager;
        var blkstr = [], points = [];
        var polygon = [];
        
        var zipcode = 'EH6 6LB';
        var my_position = {lat: 51.5074, lng: 0.1278};
        
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('address'));
        autocomplete.setComponentRestrictions({'country': ['uk']});
        google.maps.event.addListener(autocomplete, 'place_changed', function () {
            var place = autocomplete.getPlace();
            var address = place.formatted_address;
            lat = place.geometry.location.lat();
            lng = place.geometry.location.lng();
            
            $("#lat").val(lat);
            $("#lng").val(lng);
            $("#addr").val(address);
        });

        $("#dob").datepicker({
            changeYear: true,
            changeMonth: true,
        });

        <?php foreach($datas['area'] as $row) { ?>
            var area = "<?= $row['vertices']; ?>".split(",");

            var points = [];
            for (var i = 0; i < area.length; i++) {
                if (i%2==1)
                    points.push({
                        lat: Number(area[i-1]),
                        lng: Number(area[i])
                    });
            }
            // Construct the polygon.
            areaOfOperation = new google.maps.Polygon({
                paths: points,
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillOpacity: 0.35,
                editable: true
            });
            polygon.push(areaOfOperation);
        <?php } ?>
    </script>
@endsection 