@extends('customer.layouts.app')
@section('title', 'My Account')

@php ( $active = $datas['active'] )
@php ( $setting = $datas['setting'] )
@php ( $repeatUpcoming = $datas['repeatUpcoming'] )
@php ( $repeatPrevious = $datas['repeatPrevious'] )
@php ( $locations = $datas['locations'] )
@php ( $cardData = $datas['card'] )
@php ( $years = $datas['years'])
@php ( $vouchers = $datas['vouchers'] )
@php ($repeatBookingComplete = $datas['repeatBookingComplete'])
@php ($repeatBookingCancel = $datas['repeatBookingCancel'])
@php ($redeemed_vouchers = $datas['used_vouchers'])
@php ( $onceUpcoming = $datas['onceUpcoming'] )
@php ( $oncePrevious = $datas['oncePrevious'] )
@php ( $onceBookingComplete = $datas['onceBookingComplete'] )
@php ( $onceBookingCancel = $datas['onceBookingCancel'] )
@php ( $stripe_detail = $datas['stripe_detail'] )
@php ( $current_year = $datas['current_year'] )
@php ( $ticketData = $datas['ticketData'] );
@php ( $i = 1 );

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0D7AC6] to-blue-600"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-full text-white">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">My Account</h1>
            <p class="text-sm opacity-90">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » My Account
            </p>
            </div>
        </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-8 px-4">
            @if(Session::has('flash_message'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md" role="alert">
                    {{ Session::get('flash_message') }}
                </div>
            @endif

        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md mb-6 hidden" role="alert">
            <button type="button" class="float-right text-green-700 hover:text-green-900">
                <span aria-hidden="true">&times;</span>
            </button>
                <strong>Success!</strong><span class="msg"></span>
            </div>

        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-6 hidden" role="alert">
            <button type="button" class="float-right text-red-700 hover:text-red-900">
                <span aria-hidden="true">&times;</span>
            </button>
                <strong>Warning!</strong><span class="msg"></span><br>
                <span class="msg1"></span>
            </div>
            
            <input type="hidden" id="profileRoute" value="{{route('customer.profile.index',['id' => 2])}}">
            <input type="hidden" id="cardRoute" value="{{route('customer.profile.index',['id' => 4])}}">
            
        <div class="flex flex-col lg:flex-row gap-6" id="customer_profile_parent">
            <!-- Sidebar Navigation -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <nav class="flex flex-col">
                        <a href="#tabsNavigation1" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '1') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-pencil mr-3"></i> Profile
                        </a>
                        <a href="#tabsNavigation2" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '2') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-tags mr-3"></i> Bookings
                        </a>
                        <a href="#tabsNavigation3" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '3') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-map-marker mr-3"></i> Locations
                        </a>
                        <a href="#tabsNavigation4" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '4') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-credit-card mr-3"></i> Card
                        </a>
                        <a href="#tabsNavigation6" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '6') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-code mr-3"></i> Vouchers
                        </a>
                        <a href="#tabsNavigation7" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b hidden @if($active == '7') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-user mr-3"></i> Invite & Earn
                        </a>
                        <a href="#tabsNavigation8" class="profile-menu flex items-center px-6 py-4 text-gray-700 hover:bg-gray-50 border-b @if($active == '8') bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6] @endif" data-toggle="tab">
                            <i class="fa fa-ticket mr-3"></i> Submitted Ticket
                                        </a>
                        <a href="{{ url('/logout') }}" class="flex items-center px-6 py-4 text-red-600 hover:bg-red-50">
                            <i class="fa fa-sign-out mr-3"></i> Log Out
                        </a>
                    </nav>
                            </div>
                        </div>

            <!-- Main Content Area -->
            <div class="lg:w-3/4">
                <!-- Profile Tab -->
                <div class="tab-pane @if($active == '1') block @else hidden @endif" id="tabsNavigation1">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Profile</h3>
                                        </div>
                        
                        <!-- Account Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Account</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <div class="mb-4">
                                            <span class="block text-sm font-medium text-gray-600">Email Address</span>
                                            <span class="text-gray-800">{{ Auth::user()->email }}</span>
                                                            </div>
                                    </div>
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="newsletter_check" id="newsletter_check" value="1" 
                                                   class="mr-2 text-[#0D7AC6] focus:ring-[#0D7AC6]"
                                                   @if( Auth::user()->newsletter_check==1 ) checked @endif>
                                            <span class="text-sm text-gray-700">Receive Newsletter</span>
                                        </label>
                                                            </div>
                                                        </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2" for="first_name">First Name</label>
                                        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                               id="first_name" name="first_name" value="{{ Auth::user()->first_name }}">
                                                            </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2" for="last_name">Last Name</label>
                                        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                               id="last_name" name="last_name" value="{{ Auth::user()->last_name }}">
                                                        </div>
                                                    </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2" for="mobile">Mobile</label>
                                        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                               id="mobile" name="mobile" value="{{ Auth::user()->phone }}">
                                                </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2" for="address">Address</label>
                                        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                               id="address" name="address" value="{{ Auth::user()->address }}">
                                            </div>
                                        </div>
                                    </div>

                            <!-- Company Information -->
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="flex items-center justify-between mb-4 cursor-pointer company-detail" data-toggle="collapse" data-parent="#profile" href="#compay_info" aria-expanded="true">
                                    <h4 class="text-lg font-semibold text-gray-800">Company</h4>
                                    <i class="fa fa-caret-down text-gray-600 caret-setting"></i>
                                        </div>
                                <div id="compay_info" class="collapse in" aria-expanded="false">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="company_phone">Company Phone</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="company_phone" name="company_phone" value="{{ Auth::user()->company_phone }}">
                                                            </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="billing_address">Billing Address</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="billing_address" name="billing_address" value="{{ Auth::user()->billing_address }}">
                                                            </div>
                                                        </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="vat_number">VAT Number</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="vat_number" name="vat_number" value="{{ Auth::user()->vat_number }}">
                                                            </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="register_number">Registration Number</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="register_number" name="register_number" value="{{ Auth::user()->register_number }}">
                                                            </div>
                                                        </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="purchase_order">Purchase Order Number</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="purchase_order" name="purchase_order" value="{{ Auth::user()->purchase_order }}">
                                                            </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2" for="company_email_address">Company Email Address</label>
                                            <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                   id="company_email_address" name="company_email_address" value="{{ Auth::user()->company_email }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                            <!-- Update Password -->
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="flex items-center justify-between mb-4 cursor-pointer company-detail" data-toggle="collapse" data-parent="#updatePassword" href="#updatePassword" aria-expanded="true">
                                    <h4 class="text-lg font-semibold text-gray-800">Update Password</h4>
                                    <i class="fa fa-caret-down text-gray-600 caret-setting"></i>
                                        </div>
                                <div id="updatePassword" class="collapse in" aria-expanded="false">
                                    <div class="max-w-md">
                                                                        @foreach ($errors->all() as $error)
                                            <p class="text-red-600 text-sm mb-2">{{ $error }}</p>
                                                                        @endforeach 

                                        <div class="space-y-4">
                                            <div>
                                                <label for="password" class="block text-sm font-medium text-gray-600 mb-2">Current Password</label>
                                                <input id="password" type="password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                       name="current_password" required autocomplete="current-password">
                                                                        </div>

                                            <div>
                                                <label for="new_password" class="block text-sm font-medium text-gray-600 mb-2">New Password</label>
                                                <input id="new_password" type="password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                       name="new_password" required autocomplete="current-password">
                                                                        </div>

                                            <div>
                                                <label for="new_confirm_pass" class="block text-sm font-medium text-gray-600 mb-2">New Confirm Password</label>
                                                <input id="new_confirm_pass" type="password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                                       name="new_confirm_password" required autocomplete="current-password">
                                                                        </div>

                                            <div>
                                                <button class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors btn-profile" 
                                                        id="update_pass" data-url="{{ url('change-password') }}">
                                                    Update Password
                                                </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                            <!-- Save Button -->
                            <div class="flex justify-end pt-6 border-t border-gray-200">
                                <button class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-8 rounded-md transition-colors btn-profile" 
                                        id="save_profile" data-url="{{ url('profile-save/') }}">
                                    Save Profile
                                </button>
                                </div>
                                    </div>
                                </div>
                            </div>

                <div class="tab-pane @if($active == '2') block @else hidden @endif" id="tabsNavigation2">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Bookings</h3>
                                        </div>

                        <!-- Bookings Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Repeat</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div class="col-span-1">
                                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                            <div class="px-6 py-4 border-b border-gray-200">
                                                <h5 class="text-md font-semibold text-gray-800 mb-2">Current</h5>
                                            </div>
                                            <div class="p-6">
                                                    @if(sizeof($repeatUpcoming) == 0)
                                                        <div class="section-content no-upcoming">
                                                            <div class="col-md-12 mt-xs">
                                                                <div class="alert alert-info">
                                                                    There are currently no upcoming bookings.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="table-body">
                                                            <table class="table table-bordered table-striped text-center" id="upcoming_datatable">
                                                                <thead class="text-center">
                                                                    <tr>
                                                                        <th class="text-center" width="10%">Booking ID</th>
                                                                        <th class="text-center" width="20%">Service Type</th>
                                                                        <th class="text-center" width="25%">Address</th>
                                                                        <th class="text-center" width="20%">Date</th>
                                                                        <th class="text-center" width="5%">Status</th>
                                                                        <th class="text-center" width="20%">Actions</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                @foreach($repeatUpcoming as $booking)
                                                                    @php($weekDaysArray = explode(',', $booking->week_days))
                                                                    @php($weekKeysArray = array())
                                                                    @php($i = 0)
                                                                    @php($highlightDay = "")
                                                                    @foreach($weekDaysArray AS $key => $days)
                                                                        @php($daysArray = explode('-', $days))
                                                                        @if(count($daysArray) == 1)
                                                                            @php($weekKeysArray[$i] = $key)
                                                                        @endif
                                                                    @endforeach
                                                                    
                                                                    @if(count($weekKeysArray) > 0)
                                                                        @php($highlightDay = implode(',', $weekKeysArray))
                                                                    @endif
                                                                    <tr>
                                                                        <td>
                                                                            @if(($booking->booking_status != 'Cancel_by_client') && ( $booking->booking_status != 'Cancelled_by_service_provider'))
                                                                                <a class="btn btn-success btn-sm" href="javascript:showBookingDetail('{{$booking->order_id}}')">#{{ $booking->order_id }}</a>
                                                                            @else
                                                                                <a class="btn btn-danger btn-sm" href="javascript:showBookingDetail('{{$booking->order_id}}')">#{{ $booking->order_id }}</a>
                                                                            @endif

                                                                        </td>
                                                                        <td>{{ $booking->service_title }}</td>
                                                                        <td>{{ $booking->customer_address }}</td>
                                                                        {{-- @if(!empty($booking->day_to_cancel))
                                                                            <td> <span>From : {{ $booking->booking_date_time }}</span>  
                                                                                 <span style="display: inline-block;">To : {{$booking->day_to_cancel}}</span>  
                                                                            </td>
                                                                        @else --}}
                                                                            <td>{{ $booking->booking_date_time }}</td>
                                                                        {{-- @endif --}}
                                                                        <td>{{ $booking->booking_status }}</td>
                                                                        <td class="text-center">
                                                                            @if(!empty($booking->cleaner->image))
                                                                            <a class="btn btn-success cleaner-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View Cleaner" data-image="{{ asset('public/admin/img/user/' . $booking->cleaner->image)}}" data-cleaner="{{ $booking->cleaner }}"><i class="fa fa-user"></i></a>
                                                                            @endif
                                                                            @if(($booking->booking_status != 'Cancel_by_client') && ( $booking->booking_status != 'Cancelled_by_service_provider'))
                                                                                @if($booking->howOften != '0')
                                                                                    <a class="btn btn-primary day-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Update Booking Days" data-id="{{ $booking->order_id }}" data-latestTime="{{$setting->last_time}}" data-highlight="{{$highlightDay}}"><i class="fa fa-edit"></i></a>
                                                                                @endif

                                                                                <a class="btn btn-danger cancel-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Cancel Booking" data-mode="repeat" data-id="{{ $booking->order_id }}"><i class="fa fa-times" data-latestTime="{{$setting->last_time}}" data-highlight="{{$highlightDay}}"></i></a>
                                                                            @endif

                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                            <div class="px-6 py-4 border-b border-gray-200">
                                                <h5 class="text-md font-semibold text-gray-800 mb-2">Completed</h5>
                                            </div>
                                            <div class="p-6">
                                                    @if(sizeof($repeatBookingComplete) == 0)
                                                        <div class="section-content no-previous">
                                                            <div class="col-md-12 mt-xs">
                                                                <div class="alert alert-info">
                                                                    There are currently no  Complete bookings.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="table-body">
                                                            <table class="table table-bordered table-striped text-center" id="previous_datatable">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th class="text-center" width="10%">Booking ID</th>
                                                                    <th class="text-center" width="20%">Service Type</th>
                                                                    <th class="text-center" width="35%">Address</th>
                                                                    <th class="text-center" width="20%">Date</th>
                                                                    <th class="text-center" width="10%">Status</th>
                                                                    <th class="text-center" width="15%">Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>

                                                                @foreach($repeatBookingComplete as $complete)
                                                                    <tr>
                                                                        <td><a class="btn btn-success btn-sm" href="javascript:showBookingDetail('{{$complete->order_id}}')">#{{ $complete->order_id }}</a></td>
                                                                        <td>{{ $complete->service_title }}</td>
                                                                        <td>{{ $complete->customer_address }}</td>
                                                                        <td>{{ $complete->booking_date_time }}</td>
                                                                        <td>{{ $complete->booking_status }}</td>
                                                                        <td class="text-center">
                                                                        @if(!empty($complete->cleaner->image) )
                                                                        
                                                                            <a class="btn btn-success cleaner-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View Cleaner" data-image="{{ asset('public/admin/img/user/' . $complete->cleaner->image)}}" data-cleaner="{{ $complete->cleaner }}"><i class="fa fa-user"></i></a>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                            <div class="px-6 py-4 border-b border-gray-200">
                                                <h5 class="text-md font-semibold text-gray-800 mb-2">Cancelled</h5>
                                            </div>
                                            <div class="p-6">
                                                    @if(sizeof($repeatBookingCancel) == 0)
                                                        <div class="section-content no-previous">
                                                            <div class="col-md-12 mt-xs">
                                                                <div class="alert alert-info">
                                                                    There are currently no cancel bookings.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="table-body">
                                                            <table class="table table-bordered table-striped text-center" id="previous_datatable">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th class="text-center" width="10%">Booking ID</th>
                                                                    <th class="text-center" width="20%">Service Type</th>
                                                                    <th class="text-center" width="35%">Address</th>
                                                                    <th class="text-center" width="20%">Date</th>
                                                                    <th class="text-center" width="10%">Status</th>
                                                                    <th class="text-center" width="15%">Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>

                                                                @foreach($repeatBookingCancel as $bookingcancel)
                                                                    <tr>
                                                                        <td><a class="btn btn-success btn-sm" href="javascript:showBookingDetail('{{ $bookingcancel->order_id}}')">#{{ $bookingcancel->order_id }}</a></td>
                                                                        <td>{{ $bookingcancel->service_title }}</td>
                                                                        <td>{{ $bookingcancel->customer_address }}</td>
                                                                        <td>{{ $bookingcancel->booking_date_time }}</td>
                                                                        <td>{{ $bookingcancel->booking_status }}</td>
                                                                        <td class="text-center">
                                                                        @if(!empty($bookingcancel->cleaner->image) )
                                                                        
                                                                            <a class="btn btn-success cleaner-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View Cleaner" data-image="{{ asset('public/admin/img/user/' . $bookingcancel->cleaner->image)}}" data-cleaner="{{ $bookingcancel->cleaner }}"><i class="fa fa-user"></i></a>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                            <div class="px-6 py-4 border-b border-gray-200">
                                                <h5 class="text-md font-semibold text-gray-800 mb-2">Previous</h5>
                                            </div>
                                            <div class="p-6">
                                                    @if(sizeof($repeatPrevious) == 0)
                                                        <div class="section-content no-previous">
                                                            <div class="col-md-12 mt-xs">
                                                                <div class="alert alert-info">
                                                                    There are currently no previous bookings.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="table-body">
                                                            <table class="table table-bordered table-striped text-center" id="previous_datatable">
                                                                <thead class="text-center">
                                                                <tr>
                                                                    <th class="text-center" width="10%">Booking ID</th>
                                                                    <th class="text-center" width="20%">Service Type</th>
                                                                    <th class="text-center" width="35%">Address</th>
                                                                    <th class="text-center" width="20%">Date</th>
                                                                    <th class="text-center" width="10%">Status</th>
                                                                    <th class="text-center" width="15%">Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>

                                                                @foreach($repeatPrevious as $booking)
                                                                    <tr>
                                                                        <td><a class="btn btn-success btn-sm" href="javascript:showBookingDetail('{{$booking->order_id}}')">#{{ $booking->order_id }}</a></td>
                                                                        <td>{{ $booking->service_title }}</td>
                                                                        <td>{{ $booking->customer_address }}</td>
                                                                        <td>{{ $booking->booking_date_time }}</td>
                                                                        <td>{{ $booking->booking_status }}</td>
                                                                        <td class="text-center">
                                                                        @if(!empty($booking->cleaner->image) )
                                                                        
                                                                            <a class="btn btn-success cleaner-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View Cleaner" data-image="{{ asset('public/admin/img/user/' . $booking->cleaner->image)}}" data-cleaner="{{ $booking->cleaner }}"><i class="fa fa-user"></i></a>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                        </div>
                                                                </div>
                                                            </div>

                <div class="tab-pane @if($active == '3') block @else hidden @endif" id="tabsNavigation3">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Locations</h3>
                                                        </div>
                        
                        <!-- Locations Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Saved Locations</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    @if(sizeof($locations) == 0)
                                        <div class="col-span-1">
                                            <div class="section-content">
                                                            <div class="col-md-12 mt-xs">
                                                                <div class="alert alert-info">
                                                        There are currently no locations.
                                                                </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                        @foreach($locations as $booking)
                                            <div class="col-span-1">
                                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                                    <div class="px-6 py-4 border-b border-gray-200">
                                                        <h5 class="text-md font-semibold text-gray-800 mb-2">{{ $booking->customer_address }}</h5>
                                                        </div>
                                                    <div class="p-6">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Service Type: {{ $booking->service_title }}</span>
                                                            <span class="text-sm text-gray-600">Booking Date: {{ $booking->order_date }}</span>
                                                </div>
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Detail: </span>
                                                            <a href="javascript:showBookingDetail('{{$booking->order_id}}')" class="text-blue-600 hover:underline">View</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </div>
                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>

                <div class="tab-pane @if($active == '4') block @else hidden @endif" id="tabsNavigation4">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Card</h3>
                                        </div>
                        
                        <!-- Card Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Card Details</h4>
                                @if(sizeof($cardData) == 0)
                                    <div class="section-content no-upcoming">
                                        <div class="col-md-12 mt-xs">
                                            <div class="alert alert-info">
                                                There are currently no any card added.
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="table-body">
                                        <table class="table table-bordered table-striped text-center" id="card_datatable">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="text-center" width="30%">Card number</th>
                                                    <th class="text-center" width="15%">Card Holder Name</th>
                                                    <th class="text-center" width="15%">Card Holder Surname</th>
                                                    <th class="text-center" width="20%">Email</th>
                                                    <th class="text-center" width="5%">Postal code</th>
                                                    <th class="text-center" width="15%">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            @foreach($cardData as $card)
                                                <tr>
                                                    <td>{{ $card->card_num }}</td>
                                                    <td>{{ $card->name }}</td>
                                                    <td>{{ $card->surname }}</td>
                                                    <td>{{ $card->email }}</td>
                                                    <td>{{$card->postal_code}}</td>
                                                    <td>
                                                        <a class="btn btn-primary card-update" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Update Card Data" data-card-id="{{$card->id}}" data-id="{{ $card->stripe_card_id }}" data-cust-id="{{$stripe_detail->stripe_customer_id}}" data-card-url="{{route('customer.booking.get.card')}}"><i class="fa fa-edit"></i></a>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                                    </div>
                                    </div>          
                                </div>

                <div class="tab-pane @if($active == '6') block @else hidden @endif" id="tabsNavigation6">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Vouchers</h3>
                            </div>
                        
                        <!-- Vouchers Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Voucher Code</h4>
                                <div class="flex items-center justify-between mb-4">
                                    <input type="text" name="voucher_code" id="voucher_code" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" placeholder="Enter code..." required/>
                                    <button type="button" class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors btn-profile" id="redeemVoucher" data-check-url="{{ url('/booking/checkvoucher') }}">Redeem</button>
                                </div>
                                        </div>

                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Available Vouchers</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    @if(sizeof($vouchers) == 0)
                                        <div class="col-span-1">
                                                <div class="section-content">
                                                    <div class="col-md-12 mt-xs">
                                                            <div class="alert alert-info">
                                                                You currently have no new vouchers assigned to you.
                                                            </div>
                                                                                </div>
                                                                        </div>
                                                                </div>
                                    @else
                                        @foreach($vouchers as $voucher_user)
                                            <div class="col-span-1">
                                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                                    <div class="px-6 py-4 border-b border-gray-200">
                                                        <h5 class="text-md font-semibold text-gray-800 mb-2">{{ $voucher_user->code->name }}</h5>
                                                            </div>
                                                    <div class="p-6">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Discount: {{ $voucher_user->code->voucher_mode == '0' ? $voucher_user->code->percent . '%' : '£' . $voucher_user->code->hourRate . ' / Hr' }}</span>
                                                            <span class="text-sm text-gray-600">{{ $voucher_user->times == 0 ? 'Expired' : $voucher_user->times . ' / ' . $voucher_user->code->times }}</span>
                                                    </div>
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Validity: {{ $voucher_user->code->fnStart }} ~ {{ $voucher_user->code->fnEnd }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        @endforeach
                                    @endif
                                </div>
                                        </div>

                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Redeemed Vouchers</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    @if(count($redeemed_vouchers) == 0)
                                        <div class="col-span-1">
                                                <div class="section-content">
                                                    <div class="col-md-12 mt-xs">
                                                            <div class="alert alert-info">
                                                                You currently have no any redeemed vouchers.
                                                    </div>
                                                </div>
                                            </div>
                                                            </div>
                                                        @else
                                                                    @foreach($redeemed_vouchers as $redeemed)
                                            <div class="col-span-1">
                                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                                    <div class="px-6 py-4 border-b border-gray-200">
                                                        <h5 class="text-md font-semibold text-gray-800 mb-2">{{ $redeemed['name'] }}</h5>
                                                                                </div>
                                                    <div class="p-6">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Discount: {{ $redeemed['voucher_mode'] == '0' ? $redeemed['percent'] . '%' : '£' . $redeemed['hourRate'] . ' / Hr' }}</span>
                                                            <span class="text-sm text-gray-600">{{ $redeemed['times'] == 0 ? 'Expired' : $redeemed['used'] . ' / ' . $redeemed['times'] }}</span>
                                                                        </div>
                                                        <div class="flex items-center justify-between mb-4">
                                                            <span class="text-sm text-gray-600">Validity: {{ $redeemed['fnStart'] }} ~ {{ $redeemed['fnEnd'] }}</span>
                                                                </div>
                                                            </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                    @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                <div class="tab-pane @if($active == '7') block @else hidden @endif" id="tabsNavigation7">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Invite & Earn</h3>
                                                </div>

                        <!-- Invite & Earn Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">How it works</h4>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center">
                                        <div class="text-gray-600 mr-2">
                                            <i class="fa fa-share-alt mr-2"></i>
                                                    </div>
                                        <span class="text-sm">Spread the word with your unique code</span>
                                                    </div>
                                    <div class="flex items-center">
                                        <div class="text-gray-600 mr-2">
                                            <i class="fa fa-gift mr-2"></i>
                                                </div>
                                        <span class="text-sm">Each friend that books their first SweepSouth clean gets R150 off</span>
                                                        </div>
                                    <div class="flex items-center">
                                        <div class="text-gray-600 mr-2">
                                            <i class="fa fa-ticket mr-2"></i>
                                                    </div>
                                        <span class="text-sm">For each referral you earn R150 SweepSouth credit</span>
                                                        </div>
                                                    </div>
                                                    </div>

                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-sm text-gray-600">Earn R150 SweepSouth credits per friend referral.</span>
                                    <div class="flex items-center">
                                        <a href="{{ url('/register') }}" class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors btn-profile">Sign up</a>
                                                </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                <div class="tab-pane @if($active == '8') block @else hidden @endif" id="tabsNavigation8">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-2xl font-semibold text-gray-800">Submitted Tickets</h3>
                            </div>

                        <!-- Submitted Tickets Section -->
                        <div class="p-6">
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Add New Ticket</h4>
                                <div class="flex items-center justify-between mb-4">
                                    <a href="{{url('tickets/add')}}" class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors btn-profile">Add New</a>
                                </div>
                                                @if(sizeof($ticketData) == 0)
                                                    <div class="section-content">
                                                        <div class="col-md-12 mt-xs">
                                                            <div class="alert alert-info">
                                                                There are currently no submitted tickets.
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="table-body">
                                                        <table class="table table-bordered table-striped text-center" id="location_datatable">
                                                            <thead class="text-center">
                                                                <tr>
                                                                    <th class="text-center" width="5%">No</th>
                                                                    <th class="text-center" width="25%">Ticket Type</th>
                                                                    <th class="text-center" width="25%">Subject</th>
                                                                    <th class="text-center" width="10%">Status</th>
                                                                    <th class="text-center" width="15%">Submitted On</th>
                                                                    <th class="text-center" width="20%">Detail</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach($ticketData AS $ticket)
                                                                    <tr>
                                                                        <td>{{$i}}</td>
                                                                        <td>{{$ticket->ticket_type}}</td>
                                                                        <td>{{$ticket->subject}}</td>
                                                                        @if($ticket->is_closed == 1)
                                                                            <td class="danger"> Closed </td>
                                                                        @else
                                                                            <td class="info"> Active </td>
                                                                        @endif
                                                                        </td>
                                                                        <td>{{\Carbon\Carbon::parse($ticket->created_at)->format('Y-m-d H:i')}}</td>
                                                                        <td>
                                                                            <a class="btn btn-success btn-sm" href="{{route('customer.tickets.detail', ['id' => $ticket->chat_id])}}"  data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View Query">
                                                                                <i class="fa fa-eye"></i>
                                                                            </a>
                                                                            @if($ticket->is_closed == 0)
                                                                                <button class="btn btn-danger btn-sm close-query" data-id="{{$ticket->id}}"  data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Close Query"><i class="fa fa-remove"></i></button>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    @php($i++)
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- start cleaner dialog -->
    <div class="modal fade" id="cleanerDialog" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="panel-group panel-group-lg" id="pick-cleaner">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <div class="panel-title">
                                    <div class="col-md-12 star-avatar">
                                        <div class="col-md-2">
                                            <img class="img-circle cleaner-img" src="">
                                        </div>
                                        <div class="col-md-4">
                                            @if($setting->showReview == 0)
                                                <span><strong class="cleaner-name" style="line-height: 66px !important;"></strong></span>
                                            @else
                                                <span><strong class="cleaner-name"></strong></span>
                                                <span class="text-color-primary cleaner-ranking"></span>
                                                <span class="ranking-divide"><strong class="cleaner-review">4.8/5</strong></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="col_selected_cleaner" class="accordion-body collapse in">
                                <div class="panel-body">
                                    <p class="cleaner-detail"></p>
                                    <br>
                                    <div class="cleaner-profile">
                                        <h5 class="text-dark">Details</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <span class="cleaner-back-check whatsapp-check mb-xs"><i class="fa mr-xs"></i>Use WhatsApp?</span>
                                            </div>
                                            <div class="col-md-4">
                                                <span class="cleaner-back-check cert-check mb-xs"><i class="fa mr-xs"></i>Have a certificate?</span>
                                            </div>
                                            <div class="col-md-4">
                                                <span class="cleaner-back-check school-check mb-xs"><i class="fa mr-xs"></i>Finish school?</span>
                                            </div>
                                        </div>

                                        <!-- questions -->
                                        <div class="row cleaner-question">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end cleaner dialog -->

    <!-- start cancel dialog -->
    <div class="modal fade" id="cancelDialog" tabindex="-1" role="dialog" aria-labelledby="cancelDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Cancel Booking</h4>
                </div>
                <form method="post" action="{{ url('cancel-booking') }}" class="form-horizontal" id="cancel_single_booking">
                    {{ csrf_field() }}

                    <div class="modal-body">

                        <!-- comment -->
                        <div class="comment">
                            <span>Please enter your reason for cancelling a booking.</span>
                        </div>

                        <!-- days -->
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Reason</label>
                            <div class="col-sm-7">
                                  <textarea class="form-control rounded-0" name="reject_reason" id="reject_reason_text" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- cancel method -->
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Please confirm you are cancelling the scheduled booking for</label>
                            <div class="col-sm-7">
                                
                                <input type="text" class="form-control input-sm" readonly="true" name="date" id="cancelling_date" value="">
                                {{-- <input type="text" data-plugin-datepicker class="form-control input-sm" name="date" id="date" required placeholder="MM/DD/YYYY" data-plugin-options='{ "maxViewMode": 0, "startFromTomorrow" : true, "latestTime" : "{{ $setting->last_time }}", "daysOfWeekHighlighted" : [0,1,2,3,4,5,6]}'> --}}
                            </div>
                            <input type="hidden" name="cancelBookId" id="cancelBookId" class="cancelBookId">
                            <input type="hidden" name="mode" value="single">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary" id="confirm_cancel_booking" data-confirm="{{route('check.buffertime.booking')}}" data-url="{{route('customer.profile.reinit')}}" type="button">Confirm</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- end cancel dialog -->

    <div class="modal fade" id="cancelConfirmSingleDialog" tabindex="-1" role="dialog" aria-labelledby="cancelDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>

                <div class="modal-body">
                    <!-- comment -->
                    <div class="comment">
                        <span>Thank you. Your booking has been cancelled.</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="repeatCancelDialog" tabindex="-1" role="dialog" aria-labelledby="cancelDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Cancel Booking</h4>
                </div>
                <form method="post" action="{{ url('cancel-booking') }}" class="form-horizontal" id="cancel_repeat_booking">
                    {{ csrf_field() }}

                    <div class="modal-body">

                        <div class="alert alert-danger hide" id="display_cancel_error" role="alert">
                            Please fill the detils of <strong>Cancel today</strong> or <strong>Choose last service date</strong> 
                        </div>

                        <!-- comment -->
                        <div class="comment">
                            <span>Please enter your reason for cancelling a booking.</span>
                        </div>

                        <!-- days -->
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Reason</label>
                            <div class="col-sm-7">
                                  <textarea class="form-control rounded-0" name="reject_reason" id="reject_reason_text" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="form-group" id="cancel_today_parent">
                            <label class="col-sm-4 control-label">Cancel today</label>
                            <div class="col-sm-7">
                                <input type="checkbox" name="cancel_today" id="cancel_today" value="1">
                            </div>
                        </div>

                        <div class="form-group" id="repeat_cancle_parent">
                            <label class="col-sm-4 control-label">Choose last service date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="cancel_date_from" id="repeat_choose_booking" required placeholder="MM/DD/YYYY">
                            </div>
                        </div>

                        <!-- cancel method -->
                        {{-- <div class="form-group">
                            <label class="col-sm-4 control-label">Cancellation Date</label>
                            <div class="col-sm-7">
                                
                                <input type="text" class="form-control input-sm" readonly="true" name="date" id="date" value="{{ Carbon\Carbon::now()->format('d F H:i') }}">
                                <input type="text" data-plugin-datepicker class="form-control input-sm" name="date" id="date" required placeholder="MM/DD/YYYY" data-plugin-options='{ "maxViewMode": 0, "startFromTomorrow" : true, "latestTime" : "{{ $setting->last_time }}", "daysOfWeekHighlighted" : [0,1,2,3,4,5,6]}'>
                            </div>
                        </div> --}}
                        <input type="hidden" name="cancelBookId" id="cancelBookId" class="cancelBookId">
                        <input type="hidden" name="mode" value="repeat">

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary" id="confirm_repeat_cancel_booking" data-url="{{route('customer.profile.reinit')}}" type="button">Confirm</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- start update day dialog -->
    <div class="modal fade" id="dayDialog" tabindex="-1" role="dialog" aria-labelledby="dayDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="height: 200px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Cancel Booking on Day</h4>
                </div>
                <form method="post" action="{{ url('cancel-bookingDay') }}" class="form-horizontal" id="amend_cancel_form">
                    {{ csrf_field() }}

                    <div class="modal-body">

                        <!-- comment -->
                        {{-- <div class="comment">
                            <span>Please select one day to cancel and and mode.</span>
                        </div> --}}

                        <div class="form-group" id="amend_cancle_parent">
                            <label class="col-sm-4 control-label">Choose service date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="cancel_date_from" id="amend_choose_booking" required placeholder="MM/DD/YYYY">
                            </div>
                        </div>

                        <div class="form-group row" id="cancel_button_group">
                            <div class="col-sm-3">
                            </div>
                            <div class="col-sm-8">
                                <button class="btn btn-danger" id="cancel_that_day" data-url="{{route('customer.profile.reinit')}}" type="button" style="margin-right: 20px;">Cancel Chosen Day</button>
                                <button class="btn btn-danger" id="cancel_repeat_day" data-url="{{route('customer.profile.reinit')}}" type="button">Cancel Repeat Day</button>
                            </div>
                            <input type="hidden" name="cancelBook" id="cancelBook">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end update day dialog -->

    <div class="modal fade" id="amendConfirmSingleDialog" tabindex="-1" role="dialog" aria-labelledby="cancelDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>

                <div class="modal-body">
                    <!-- comment -->
                    <div class="comment">
                        <span>Thank you. Your booking has been cancelled for selected date.</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>
    
    <!-- update password Modal-->

    <div class="modal fade" id="updateCardDialog" tabindex="-1" role="dialog" aria-labelledby="dayDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Update Card Data</h4>
                </div>
                <form method="post" action="{{ route('customer.booking.update.card') }}" class="form-horizontal" id="update_card_form">
                    {{ csrf_field() }}

                    <div class="modal-body">
                        <!-- comment -->
                        <div class="comment">
                            <span>Update card details.</span>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Expiry Month</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control input-sm" name="expriry_month" id="expriry_month" min="1" max="12">
                                <div id="expriry_month_errors" role="alert"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Expiry Year</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control input-sm" name="expriry_year" id="expriry_year" min="{{$current_year}}">
                                <div id="expriry_year_errors" role="alert"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="card_holder_name" id="card_holder_name">
                                <div id="card_holder_name_errors" role="alert"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Surname</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="card_sur_name" id="card_sur_name">
                                <div id="card_sur_name_errors" role="alert"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Business</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="card_business" id="card_business">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Postal Code</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control input-sm" name="card_postal_code" id="card_postal_code">
                                <div id="card_postal_code_errors" role="alert"></div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <input type="hidden" name="stripe_cus_id" id="stripe_cus_id" value="">
                        <input type="hidden" name="stripe_card_id" id="stripe_card_id" value="">
                        <input type="hidden" name="card_db_id" id="card_db_id" value="">
                        <button class="btn btn-primary" id="update_card_detail_booking" data-url="{{route('customer.profile.reinit')}}" type="button">Confirm</button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <!-- end update password Modal-->
    
    <!-- start booking Detail dialog -->
    <div class="modal fade" id="detailDialog" tabindex="-1" role="dialog" aria-labelledby="detailDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body" style="padding: 20px 20px !important;">

                    <div class="row">
                        <div class="col-md-6">
                            <h4>Booking</h4>
                            <div><strong>ID : </strong><span class="booking-id"></span></div>
                            <div><strong>Date : </strong><span class="booking-date"></span></div>
                            <div><strong>Status : </strong><span class="booking-status"></span></div>
                        </div>

                        <div class="col-md-6">
                            <h4>Customer</h4>
                            <div><strong>Name  : </strong><span class="customer-name"></span></div>
                            <div><strong>Email : </strong><span class="customer-email"></span></div>
                            <div><strong>Phone : </strong><span class="customer-phone"></span></div>
                        </div>
                    </div>
                    <br><br>

                    <!-- start cleaning style -->
                    <div class="table-responsive">
                        <h4 class="text-dark text-weight-bold">Cleaning Service</h4>
                        <table class="table table-bordered table-striped text-center" id="service_datatable">
                            <thead class="text-center">
                            <tr>
                                <th class="text-center" width="5%">#</th>
                                <th class="text-center" width="30%">Service Type</th>
                                <th class="text-center" width="25%">Title</th>
                                <th class="text-center" width="10%">Quantity</th>
                                <th class="text-center" width="10%">Hours</th>
                                <th class="text-center" width="10%">Rate</th>
                                <th class="text-center" width="10%">Total</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <br>
                    <!-- end cleaning style -->

                    <!-- start extra service -->
                    <div class="table-responsive">
                        <h4 class="text-dark text-weight-bold">Extra Service</h4>
                        <table class="table table-bordered table-striped text-center" id="addons_datatable">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-center" width="10%">#</th>
                                    <th class="text-center" width="40%">Title</th>
                                    <th class="text-center" width="20%">Quantity</th>
                                    <th class="text-center" width="10%">Hour</th>
                                    <th class="text-center" width="10%">Rate</th>
                                    <th class="text-center" width="10%">Total</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <!-- end extra service -->

                    <!-- start booking dates -->
                    <div class="table-responsive">
                        <h4 class="text-dark text-weight-bold">Booking Dates</h4>
                        <table class="table table-bordered table-striped text-center" id="dates_datatable">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-center" width="30%">Week Day</th>
                                    <th class="text-center" width="30%">Dates</th>
                                    <th class="text-center" width="20%">Quantity</th>
                                    <th class="text-center" width="20%">Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td width="80%" colspan="2" class="text-center"><label class="text-dark">TOTAL</label></td>
                                    <td width="20%" colspan="2" class="text-center"><label class="text-dark openCount"></label></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- end booking dates -->

                    <!-- start total information -->
                    <br>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <tbody>
                                <tr>
                                    <td width="70%" class="text-left text-dark total_hours">TOTAL HOURS (ADJUSTED TO 3 HOURS)</td>
                                    <td width="30%" class="text-left">&nbsp;&nbsp;&nbsp;<span id="booking_times"></span> Hours</td>
                                </tr>
                                <tr>
                                    <td width="70%" class="text-left text-dark">SERVICE TOTAL COST</td>
                                    <td width="30%" class="text-left">&nbsp;&nbsp;&nbsp;£<span id="service_amount"></span></td>
                                </tr>
                                <tr>
                                    <td width="70%" class="text-left text-dark">ONCE OFF SERVICE FEE</td>
                                    <td width="30%" class="text-left">&nbsp;&nbsp;+£<span id="service_fee"></span></td>
                                </tr>
                                <tr class="discount hidden">
                                    <td width="50%" class="text-left text-dark">WEEKLY DISCOUNT (<span id="discount_percent"></span>%)</td>
                                    <td width="50%" class="text-left">&nbsp;&nbsp;-£<span id="discount"></span></td>
                                </tr>
                                <tr class="sunday hidden">
                                    <td width="50%" class="text-left text-dark">SUNDAY PREMIUM (<span id="sunday_percent"></span>%)</td>
                                    <td width="50%" class="text-left">&nbsp;&nbsp;+£<span id="sunday_premium"></span></td>
                                </tr>
                                <tr class="voucher hidden">
                                    <td width="70%" class="text-left text-dark">VOUCHER DISCOUNT</td>
                                    <td width="30%" class="text-left">&nbsp;&nbsp;-£<span id="voucher_rate"></span></td>
                                </tr>
                                <tr>
                                    <td width="50%" class="text-left text-dark">BOOKING AMOUNT</td>
                                    <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£<span id="booking_amount"></span></td>
                                </tr>
                                <tr>
                                    <td width="70%" class="text-left text-dark">VAT(<span id="vat_rate"></span>%)</td>
                                    <td width="30%" class="text-left">&nbsp;+£<span id="vat_value"></span></td>
                                </tr>
                                <tr>
                                    <td width="70%" class="text-left text-dark"><label class="text-dark">TOTAL COST</label></td>
                                    <td width="30%" class="text-left text-dark">&nbsp;&nbsp;&nbsp;£<label class="text-dark" id="booking_total"></label></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <!-- end total information -->

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end booking Detail dialog -->

    <!-- start cancel fee confirmation dialog -->
    <div class="modal fade" id="cancelFeeModal" tabindex="-1" role="dialog" aria-labelledby="dayDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="height: 200px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Cancellation Fee</h4>
                </div>
                <div class="modal-body">
                    <p>Bookings cancelled after {<strong class="buffer_time"></strong><strong>:00 PM</strong>} will incur a {<strong class="cancel_fee"></strong><strong>£</strong>} cancelation fee</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary single-cancel-btn" id="" data-url="{{route('customer.profile.reinit')}}" type="button">Confirm</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end booking Detail dialog -->

    <!-- start Close Query popup -->
    <div class="modal fade in" id="modal_close_query" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group"> Are you sure you want to close this query ?</div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="close_url" value="{{route('customer.tickets.close')}}">
                    <button type="button" class="btn btn-success" id="close_query">Confirm</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Close Query popup -->

@endsection

@section('page_css')
<style>
    /* Tab switching */
    .tab-pane {
        display: none;
    }
    .tab-pane.block {
        display: block;
    }
    
    /* Custom focus styles */
    input:focus, select:focus, textarea:focus {
        box-shadow: 0 0 0 3px rgba(13, 122, 198, 0.1);
    }
    
    /* Alert animations */
    .alert {
        transition: all 0.3s ease;
    }
    
    /* Hover effects */
    .profile-menu:hover {
        transform: translateX(5px);
        transition: transform 0.2s ease;
    }
</style>
@endsection

@section('page_js')
    <script>
        // Tab switching functionality
        $(document).ready(function() {
            $('.profile-menu').click(function(e) {
                e.preventDefault();
                
                // Get target tab
                var target = $(this).attr('href');
                
                // Hide all tabs
                $('.tab-pane').removeClass('block').addClass('hidden');
                
                // Show target tab
                $(target).removeClass('hidden').addClass('block');
                
                // Update active states
                $('.profile-menu').removeClass('bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6]');
                $(this).addClass('bg-blue-50 text-[#0D7AC6] border-r-4 border-[#0D7AC6]');
            });
        });

        // Save profile functionality
        $('#save_profile').click(function(){
            var save_url = $(this).data('url');
            var first_name = $('#first_name').val();
            var last_name = $('#last_name').val();
            var mobile = $('#mobile').val();
            var address = $('#address').val();
            var newsletter_check = $('#newsletter_check').is(':checked') ? 1 : 0;
            var company_phone = $('#company_phone').val();
            var billing_address = $('#billing_address').val();
            var vat_number = $('#vat_number').val();
            var register_number = $('#register_number').val();
            var purchase_order = $('#purchase_order').val();
            var company_email_address = $('#company_email_address').val();

            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: save_url,
                type: 'post', 
                dataType: 'json',
                data: {
                    first_name: first_name,
                    last_name: last_name,
                    mobile: mobile,
                    address: address,
                    newsletter_check: newsletter_check,
                    company_phone: company_phone,
                    billing_address: billing_address,
                    vat_number: vat_number,
                    register_number: register_number,
                    purchase_order: purchase_order,
                    company_email_address: company_email_address,
                },
                success: function(data) {
                    if(data.success){
                        showAlert('success', 'Profile updated successfully!');
                            } else {
                        showAlert('warning', data.error);
                            }
                },
                error : function(data){
                    showAlert('warning', "Can't update profile due to some issues.");
                }
            });
        });

        // Redeem voucher functionality
        $('#redeemVoucher').click(function(){
            var voucherCode = $('#voucher_code').val();
            var email = $('#user-email').val();
            var checkUrl = $(this).data('check-url');
            
            if(voucherCode.trim() == '') {
                alert('Please enter voucher code');
                return;
            }

                $.ajax({
                   headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: checkUrl,
                    type: 'post',
                dataType: 'json',
                    data: {
                    voucher_code: voucherCode,
                    email: email
                    },
                success: function(data) {
                    if(data.isAvailable) {
                        if(data.isExpired) {
                            alert('Your voucher code is available but already expired.');
                            } else {
                            alert('Voucher redeemed successfully!');
                            location.reload();
                            }
                    } else if(data.isExpired) {
                        alert('Your voucher code was already expired.');
                        } else {
                            alert('Your voucher code isn\'t available');
                        }
                    },
                    error: function (data) {
                        alert('Your voucher code isn\'t available');
                    }
                });
        });         

        // Update Password functionality
        function showAlert(type, msg) {
        if(type == 'success'){
                $('.bg-red-100').addClass('hidden');
                $('.bg-green-100').removeClass('hidden');
                $('.bg-green-100').find('.msg').html(msg);
            } else {
                $('.bg-green-100').addClass('hidden');
                $('.bg-red-100').removeClass('hidden');
                $('.bg-red-100').find('.msg').html(msg);
        }
        $('body, html').animate({ scrollTop: 60}, 600, false);
    }

    $('#update_pass').click(function(){
            var update_url = $(this).data('url');
        var password_main = $('#password').val();
            var new_password = $('#new_password').val();
        var new_confirm_pass = $('#new_confirm_pass').val();

            // Check if empty
        if((password_main == '') && (new_password == '') && (new_confirm_pass == '') ){
            return;
        } 

            // Save profile values
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: update_url,
            type: 'post', 
            dataType: 'json',
            data: {
                password_main: password_main,
                new_password: new_password,
                new_confirm_pass: new_confirm_pass,
            },
            success: function(data) {
                if(data.success){
                        showAlert('success', 'Password updated successfully!');
                    $('#password').val('');
                     $('#new_password').val('');
                    $('#new_confirm_pass').val('');
                    } else {
                    showAlert('warning', data.error);
                }
            },
            error : function(data){
                var errors = data.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            showAlert('warning', value);
                        });
                    } else {
                        showAlert('warning', "Can't update password due to some issues.");
                    }
                }
            });
        });

        // Show booking detail function
        function showBookingDetail(orderId) {
            // This function would typically open a modal or redirect to booking detail page
            // Implementation depends on existing booking detail functionality
            console.log('Show booking detail for order:', orderId);
            }

        // Close query functionality
        $('.close-query').click(function(){
            var ticketId = $(this).data('id');
            if(confirm('Are you sure you want to close this ticket?')) {
                // Implementation for closing ticket
                console.log('Close ticket:', ticketId);
            }
        });

        // Additional helper functions
        function updateSummaryOther() {
            // This function appears to be for booking calculations
            // Implementation would depend on the booking system context
            console.log('Update summary calculations');
        }
    </script>
@endsection