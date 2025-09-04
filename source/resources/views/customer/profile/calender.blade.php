@extends('customer.layouts.app')

@section('title', 'My Account')



@php ( $setting = $datas['setting'] )

@php ( $upcoming = $datas['upcoming'] )

@php ( $previous = $datas['previous'] )

@php ( $bookings = $datas['bookings'])

@php ( $years = $datas['years'])

@php ( $payslips = $datas['payslips'])

@php ( $details = $datas['details'])

@php ( $messages = $datas['messages'])

@php ( $cleaner  = $datas['cleaner'])

@php ( $bookings_of_the_cleaner  = $datas['bookings_of_the_cleaner'])



@php( $m1 = ['', '31', '29', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])

@php( $m2 = ['', '31', '28', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])



@section('content')

    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0D7AC6] to-blue-600"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-full text-white">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Calendar View</h1>
            <p class="text-sm opacity-90">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » My Account » Calendar
            </p>
                    </div>
        </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-8 px-4">
        <!-- Alert Messages -->
                                        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md" role="alert">
                <strong>{{ session('success') }}!</strong>
                                            </div>
                                        @endif

                                        @if(session('failed'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md" role="alert">
                <strong>{{ session('failed') }}!</strong>
                                            </div>
                                        @endif

                                        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md">
                <ul class="list-disc pl-5">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md mb-6 hidden" role="alert">
            <button type="button" class="float-right text-green-700 hover:text-green-900 close">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>Success!</strong><span class="msg"></span>
                                                                </div>

        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-6 hidden" role="alert">
            <button type="button" class="float-right text-red-700 hover:text-red-900 close">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>Warning!</strong><span class="msg"></span>
                                                                </div>

        <!-- Calendar Section -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-2xl font-semibold text-gray-800">Calendar</h3>
                                                            </div>

            <div class="p-6">
                <!-- Calendar Controls -->
                <div class="calendar-view">
                    <!-- Year Selection and Legend -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 space-y-4 md:space-y-0">
                        <!-- Year Selector -->
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2">
                                <i class="fa fa-calendar text-[#0D7AC6]"></i>
                                <label class="text-sm font-medium text-gray-700">Select Year:</label>
                                                        </div>
                            <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]" 
                                    id="sel_year" onchange="changeCalendar(this)">
                                                            @foreach($years as $year)
                                                                            <option>{{ $year }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                        <!-- Legend -->
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-green-500 rounded"></div>
                                <span class="text-sm text-gray-600">Upcoming</span>
                                                                </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-red-500 rounded"></div>
                                <span class="text-sm text-gray-600">Previous</span>
                                                            </div>
                        </div>
                                                        </div>

                    <!-- Calendar Grid -->
                                                        <div id="calendar">
                                                            @php ( $yearIndex = 0 )
                                                            @foreach($years as $year)
                            <div id="{{ $year }}" @if($yearIndex > 0) class="hidden" @endif>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                                                    @php ( $month = 0 )
                                                                    @for($row = 1; $row < 5; $row++)
                                                                            @for($col = 1; $col < 4; $col++)
                                                                                        @php ( $month++ )
                                                                                        @php ( $endDates = ($year % 4 == 0) ? $m1 : $m2 )
                                                                                        @php ( $startDate =  $year . '-' . $month . '-01' )
                                                                                        @php ( $endDate = $year. '-' . $month . '-' . $endDates[$month] )

                                            <div class="bg-gray-50 rounded-lg p-4 calendar-month-card hover:shadow-md transition-shadow">
                                                <!-- Hide our custom month title, keep the built-in datepicker one -->
                                                <h4 class="text-lg font-semibold text-gray-800 mb-3 text-center hidden">
                                                    {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}
                                                </h4>
                                                <div id="month_{{ $month }}" 
                                                     data-month="{{ $month }}" 
                                                     data-year="{{ $year }}" 
                                                     data-plugin-datepicker 
                                                     data-plugin-skin="primary" 
                                                     data-plugin-options='{ "noActive" : true, "maxViewMode": 0, "hideArrows": true, "startDate" : "{{ $startDate }}", "endDate" : "{{ $endDate }}", "extraEvents" : {{ json_encode($bookings) }} }'>
                                                                                    </div>
                                                                                </div>
                                                                            @endfor
                                                                    @endfor
                                </div>
                                                                    @php ( $yearIndex++ )
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                <!-- Modern Date Bookings Modal (replacing sidebar) -->
                <div id="date-bookings-modal" class="fixed inset-0 overflow-y-auto h-full w-full hidden z-50" style="background-color: rgba(75, 85, 99, 0.5);">
                    <div class="relative top-4 mx-auto p-0 border w-11/12 max-w-6xl shadow-2xl rounded-lg bg-white min-h-[80vh]">
                        <!-- Modal Header -->
                        <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gradient-to-r from-[#0D7AC6] to-blue-600 text-white rounded-t-lg">
                            <div>
                                <h3 class="text-2xl font-bold">Bookings Overview</h3>
                                <p class="text-blue-100 mt-1" id="selected-date-display">Select a date to view bookings</p>
                                                </div>
                            <button onclick="closeDateModal()" class="text-white hover:text-gray-200 transition-colors">
                                <i class="fas fa-times text-2xl"></i>
                            </button>
                                            </div>

                        <!-- Modal Body -->
                        <div class="p-6">
                            <!-- Loading State -->
                            <div id="modal-loading" class="hidden text-center py-16">
                                <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-300 border-t-[#0D7AC6] mx-auto mb-6"></div>
                                <h4 class="text-xl font-medium text-gray-700 mb-2">Loading Bookings</h4>
                                <p class="text-gray-500">Please wait while we fetch your booking information...</p>
                                        </div>

                            <!-- No Bookings State -->
                            <div id="no-bookings-modal" class="hidden text-center py-16">
                                <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-calendar-times text-4xl text-gray-400"></i>
                                    </div>
                                <h4 class="text-2xl font-medium text-gray-800 mb-4">No Bookings Found</h4>
                                <p class="text-gray-600 text-lg">There are no bookings scheduled for this date.</p>
                                <div class="mt-8">
                                    <button onclick="closeDateModal()" 
                                            class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                                        Back to Calendar
                                    </button>
                                </div>
                            </div>

                            <!-- Bookings Grid -->
                            <div id="bookings-grid" class="hidden">
                                <!-- Date Summary Header -->
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-6 mb-8">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                        <div class="text-center">
                                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                                <i class="fas fa-calendar-day text-2xl text-[#0D7AC6] mb-2"></i>
                                                <p class="text-sm text-gray-600">Total Bookings</p>
                                                <p class="text-2xl font-bold text-gray-800" id="total-bookings">0</p>
                                                        </div>
                                                    </div>
                                        <div class="text-center">
                                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                                <i class="fas fa-clock text-2xl text-green-500 mb-2"></i>
                                                <p class="text-sm text-gray-600">Total Hours</p>
                                                <p class="text-2xl font-bold text-gray-800" id="total-hours">0</p>
                                                </div>
                                            </div>
                                        <div class="text-center">
                                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                                <i class="fas fa-pound-sign text-2xl text-yellow-500 mb-2"></i>
                                                <p class="text-sm text-gray-600">Total Earnings</p>
                                                <p class="text-2xl font-bold text-gray-800" id="total-earnings">£0.00</p>
                                        </div>
                                                        </div>
                                        <div class="text-center">
                                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                                <i class="fas fa-chart-line text-2xl text-purple-500 mb-2"></i>
                                                <p class="text-sm text-gray-600">Status Mix</p>
                                                <p class="text-2xl font-bold text-gray-800" id="status-mix">-</p>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>

                                <!-- Bookings List -->
                                <div class="space-y-6" id="bookings-list-modal">
                                    <!-- Bookings will be populated here -->
                                        </div>
                                    </div>
                                </div>

                        <!-- Modal Footer -->
                        <div class="flex items-center justify-end p-6 border-t border-gray-200 bg-gray-50 rounded-b-lg">
                            <button onclick="closeDateModal()" 
                                    class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-colors mr-3">
                                Close
                            </button>
                            <button onclick="printBookings()" 
                                    class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                                <i class="fas fa-print mr-2"></i>Print Summary
                            </button>
                            </div>
                                        </div>
                                                        </div>
                                                    </div>
                                                                                </div>
                                                                                </div>

    <!-- Booking Detail Modal -->
    <div id="detailDialog" class="fixed inset-0 overflow-y-auto h-full w-full hidden z-50" style="background-color: rgba(75, 85, 99, 0.5);">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Booking Details</h3>
                <button onclick="closeModal('detailDialog')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
                                                            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">Booking Information</h4>
                        <div class="space-y-2">
                            <div><strong class="text-gray-600">ID:</strong> <span class="booking-id text-gray-800"></span></div>
                            <div><strong class="text-gray-600">Date:</strong> <span class="booking-date text-gray-800"></span></div>
                            <div><strong class="text-gray-600">Status:</strong> <span class="booking-status text-gray-800"></span></div>
                                                        </div>
                                                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">Customer Information</h4>
                        <div class="space-y-2">
                            <div><strong class="text-gray-600">Name:</strong> <span class="customer-name text-gray-800"></span></div>
                            <div><strong class="text-gray-600">Email:</strong> <span class="customer-email text-gray-800"></span></div>
                            <div><strong class="text-gray-600">Phone:</strong> <span class="customer-phone text-gray-800"></span></div>
                                                </div>
                                            </div>
                                        </div>

                <!-- Service Details Table -->
                <div class="mb-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Cleaning Service</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg" id="service_datatable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        </tr>
                                    </thead>
                            <tbody class="bg-white divide-y divide-gray-200"></tbody>
                        </table>
                            </div>
                        </div>

                <!-- Extra Service Table -->
                <div class="mb-6" id="addons-section" style="display: none;">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Extra Service</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg" id="addons_datatable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hour</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200"></tbody>
                        </table>
                    </div>
                    </div>

                <!-- Booking Dates Table -->
                <div class="mb-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Booking Dates</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg" id="dates_datatable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Week Day</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200"></tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="2" class="px-4 py-2 text-center font-semibold text-gray-800">TOTAL</td>
                                    <td colspan="2" class="px-4 py-2 text-center font-semibold text-gray-800 openCount"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    </div>

                <!-- Total Information -->
                <div class="mb-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Cost Breakdown</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg">
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-2 text-left font-medium text-gray-800 total_hours">TOTAL HOURS (ADJUSTED TO 3 HOURS)</td>
                                    <td class="px-4 py-2 text-left text-gray-600"><span id="booking_times"></span> Hours</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">SERVICE TOTAL COST</td>
                                    <td class="px-4 py-2 text-left text-gray-600">£<span id="service_amount"></span></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">ONCE OFF SERVICE FEE</td>
                                    <td class="px-4 py-2 text-left text-gray-600">+£<span id="service_fee"></span></td>
                                </tr>
                                <tr class="discount hidden">
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">WEEKLY DISCOUNT (<span id="discount_percent"></span>%)</td>
                                    <td class="px-4 py-2 text-left text-gray-600">-£<span id="discount"></span></td>
                                </tr>
                                <tr class="sunday hidden">
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">SUNDAY PREMIUM (<span id="sunday_percent"></span>%)</td>
                                    <td class="px-4 py-2 text-left text-gray-600">+£<span id="sunday_premium"></span></td>
                                </tr>
                                <tr class="voucher hidden">
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">VOUCHER DISCOUNT</td>
                                    <td class="px-4 py-2 text-left text-gray-600">-£<span id="voucher_rate"></span></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">BOOKING AMOUNT</td>
                                    <td class="px-4 py-2 text-left text-gray-600">£<span id="booking_amount"></span></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">VAT(<span id="vat_rate"></span>%)</td>
                                    <td class="px-4 py-2 text-left text-gray-600">+£<span id="vat_value"></span></td>
                                </tr>
                                <tr class="bg-gray-50">
                                    <td class="px-4 py-2 text-left font-bold text-gray-900">TOTAL COST</td>
                                    <td class="px-4 py-2 text-left font-bold text-gray-900">£<span id="booking_total"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end p-4 border-t border-gray-200">
                <button onclick="closeModal('detailDialog')" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

@endsection

@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/pnotify/pnotify.custom.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/css/theme-admin-extension.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/css/skins/extension.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/customer/css/views/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.print.css') }}" media="print" />

    <style>
        /* Custom calendar styling with stronger specificity */
        .datepicker {
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .datepicker table tr td {
            transition: all 0.2s ease !important;
            cursor: pointer !important;
            position: relative !important;
            color: #374151 !important; /* Default dark gray text */
        }
        
        .datepicker table tr td:hover {
            background-color:rgb(139, 169, 207) !important; /* Light blue background */
            color: #1E40AF !important; /* Dark blue text */
            transform: scale(1.05) !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
        }
        
        .datepicker table tr td.active {
            background-color: #0D7AC6 !important;
            color: white !important;
            font-weight: bold !important;
            border-radius: 4px !important;
        }
        
        .datepicker table tr td.active:hover {
            background-color: #1E40AF !important;
            color: white !important;
            transform: scale(1.05) !important;
            box-shadow: 0 4px 8px rgba(13, 122, 198, 0.3) !important;
        }
        
        .datepicker table tr td.today {
            background-color: #FEF3C7 !important;
            color: #92400E !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
        }
        
        .datepicker table tr td.today:hover {
            background-color: #FDE68A !important;
            color: #78350F !important;
            transform: scale(1.05) !important;
            box-shadow: 0 2px 4px rgba(146, 64, 14, 0.2) !important;
        }
        
        /* Override Bootstrap datepicker default styles */
        .datepicker table tr td.old,
        .datepicker table tr td.new {
            color: #9CA3AF !important; /* Gray for prev/next month dates */
        }
        
        .datepicker table tr td.old:hover,
        .datepicker table tr td.new:hover {
            background-color:rgb(12, 25, 53) !important;
            color: #6B7280 !important;
            transform: scale(1.02) !important;
        }
        
        .datepicker table tr td.disabled {
            background-color: #F9FAFB !important;
            color: #D1D5DB !important;
            cursor: not-allowed !important;
        }
        
        .datepicker table tr td.disabled:hover {
            background-color: #F9FAFB !important;
            color: #D1D5DB !important;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Highlight dates with bookings */
        .datepicker table tr td.has-booking {
            background-color: #DCFCE7 !important;
            color: #166534 !important;
            font-weight: 600 !important;
            position: relative !important;
        }
        
        .datepicker table tr td.has-booking:after {
            content: '' !important;
            position: absolute !important;
            bottom: 2px !important;
            right: 2px !important;
            width: 6px !important;
            height: 6px !important;
            background-color: #16A34A !important;
            border-radius: 50% !important;
        }
        
        .datepicker table tr td.has-booking:hover {
            background-color: #BBF7D0 !important;
            color: #14532D !important;
            transform: scale(1.05) !important;
            box-shadow: 0 2px 4px rgba(22, 101, 52, 0.2) !important;
        }
        
        /* Calendar month cards */
        .calendar-month-card {
            transition: all 0.3s ease;
        }
        
        .calendar-month-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1);
        }
        
        /* Sidebar animations */
        .sidebar-slide-in {
            animation: slideInRight 0.3s ease-out;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(0);
            }
        }
        
        /* Booking card animations */
        .booking-card {
            transition: all 0.2s ease;
            transform: translateX(0);
        }
        
        .booking-card:hover {
            transform: translateX(-4px);
            box-shadow: 0 8px 25px -3px rgba(0, 0, 0, 0.1);
        }
        
        /* Loading animation enhancements */
        .loading-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }
        
        /* Custom scrollbar for sidebar */
        #date-details-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        #date-details-sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        #date-details-sidebar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        #date-details-sidebar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Status badges */
        .status-badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            text-transform: capitalize;
        }
        
        /* Custom focus styles */
        input:focus, select:focus {
            box-shadow: 0 0 0 3px rgba(13, 122, 198, 0.1);
            border-color: #0D7AC6;
        }
        
        /* Alert animations */
        .alert {
            transition: all 0.3s ease;
        }
        
        /* Backdrop blur effect */
        .backdrop-blur {
            backdrop-filter: blur(4px);
        }
        
        /* Enhanced button styles */
        .btn-primary {
            background: linear-gradient(135deg, #0D7AC6 0%, #1E40AF 100%);
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1E40AF 0%, #0D7AC6 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 122, 198, 0.4);
        }
        
        /* Mobile responsive enhancements */
        @media (max-width: 768px) {
            #date-details-sidebar {
                width: 100%;
                max-width: 100vw;
            }
            
            .calendar-month-card {
                margin-bottom: 1rem;
            }
        }
        
        /* Smooth transitions for all interactive elements */
        * {
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, 
                       border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
    </style>
@endsection

@section('page_js')
    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/pnotify/pnotify.custom.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-timepicker/bootstrap-timepicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('public/admin/js/theme.admin.extension.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/moment/moment.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.js') }}"></script>
    <script src="{{ asset('public/customer/js/views/view.profile.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true&key=AIzaSyAanhw7BegykdDCrUZxmEEm3dd1HrOhhjU&libraries=places,drawing" type="text/javascript"></script>

    <script type="text/javascript">
        // Close alert functionality
        $('.close').click(function() {
            $(this).parent().addClass('hidden');
        });

        // Modal functions for Tailwind CSS
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.style.overflow = 'auto'; // Restore background scrolling
        }

        // Modern Modal Functions (replacing sidebar functions)
        function openDateModal() {
            document.getElementById('date-bookings-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDateModal() {
            document.getElementById('date-bookings-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Enhanced date selection with large modal
        function showBooking(dateElement) {
            const selectedDate = $(dateElement).data('date');
            const formattedDate = formatDate(selectedDate);
            
            // Update modal header
            document.getElementById('selected-date-display').textContent = formattedDate;

            // Show loading state
            document.getElementById('modal-loading').classList.remove('hidden');
            document.getElementById('no-bookings-modal').classList.add('hidden');
            document.getElementById('bookings-grid').classList.add('hidden');
            
            // Open modal
            openDateModal();
            
            // Load bookings
            loadBookingsForModal(selectedDate);
        }

        function loadBookingsForModal(booking_date) {
            const bookingUrl = '{{ url('profile-bookings') }}';
            
            $.ajax({
                url: bookingUrl + '/' + booking_date,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    // Hide loading
                    document.getElementById('modal-loading').classList.add('hidden');
                    
                    if(data.success && data.bookings && data.bookings.length > 0) {
                        renderBookingsModal(data.bookings);
                    } else {
                        showNoBookingsModal();
                    }
                },
                error: function(data) {
                    document.getElementById('modal-loading').classList.add('hidden');
                    showNoBookingsModal();
                    console.error('Error loading bookings:', data);
                }
            });
        }

        function renderBookingsModal(bookings) {
            // Show bookings grid
            document.getElementById('bookings-grid').classList.remove('hidden');
            
            // Calculate summary statistics
            const totalBookings = bookings.length;
            let totalHours = 0;
            let totalEarnings = 0;
            const statusCounts = {};
            
            bookings.forEach(function(booking) {
                totalHours += parseFloat(booking.booking_times || 0);
                totalEarnings += parseFloat(booking.commission || 0);
                
                const status = booking.booking_status || 'unknown';
                statusCounts[status] = (statusCounts[status] || 0) + 1;
            });
            
            // Update summary cards
            document.getElementById('total-bookings').textContent = totalBookings;
            document.getElementById('total-hours').textContent = totalHours.toFixed(1);
            document.getElementById('total-earnings').textContent = '£' + totalEarnings.toFixed(2);
            
            // Show most common status
            const mostCommonStatus = Object.keys(statusCounts).reduce((a, b) => statusCounts[a] > statusCounts[b] ? a : b);
            document.getElementById('status-mix').textContent = mostCommonStatus;
            
            // Render booking cards
            const bookingsList = document.getElementById('bookings-list-modal');
            let cardsHTML = '';
            
            bookings.forEach(function(booking, index) {
                const statusColor = getStatusColor(booking.booking_status);
                const timeInfo = extractTimeInfo(booking.booking_date_time);
                
                cardsHTML += `
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-[#0D7AC6] text-white text-sm font-bold px-3 py-1 rounded-lg">
                                        #${booking.order_id}
                                    </div>
                                    <span class="${statusColor} text-sm font-medium px-3 py-1 rounded-full">
                                        ${booking.booking_status}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">${timeInfo}</p>
                                    <p class="text-lg font-bold text-[#0D7AC6]">£${parseFloat(booking.commission).toFixed(2)}</p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">${booking.service_title}</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <i class="fas fa-map-marker-alt w-4 text-gray-400 mr-2"></i>
                                            <span>${booking.customer_address}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-clock w-4 text-gray-400 mr-2"></i>
                                            <span>${booking.booking_times} Hours</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h5 class="font-medium text-gray-800 mb-2">Quick Stats</h5>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-500">Duration</p>
                                            <p class="font-medium">${booking.booking_times}h</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500">Earnings</p>
                                            <p class="font-medium text-green-600">£${parseFloat(booking.commission).toFixed(2)}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div class="flex items-center space-x-4">
                                    <span class="text-sm text-gray-500">
                                        <i class="fas fa-calendar mr-1"></i>
                                        ${booking.booking_date_time}
                                    </span>
                                </div>
                                <button onclick="showBookingDetail(${booking.order_id})" 
                                        class="bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                    <i class="fas fa-eye mr-2"></i>View Details
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            bookingsList.innerHTML = cardsHTML;
        }

        function showNoBookingsModal() {
            document.getElementById('no-bookings-modal').classList.remove('hidden');
            document.getElementById('bookings-grid').classList.add('hidden');
        }

        function printBookings() {
            // Simple print functionality
            window.print();
        }

        // Remove old sidebar functions and update references
        function openDateSidebar() {
            // Redirect to modal
            openDateModal();
        }

        function closeDateSidebar() {
            // Redirect to modal
            closeDateModal();
        }

        function getStatusColor(status) {
            switch(status.toLowerCase()) {
                case 'completed':
                    return 'bg-green-100 text-green-800';
                case 'pending':
                    return 'bg-yellow-100 text-yellow-800';
                case 'cancelled':
                case 'cancel_by_client':
                    return 'bg-red-100 text-red-800';
                case 'active':
                    return 'bg-blue-100 text-blue-800';
                default:
                    return 'bg-gray-100 text-gray-800';
            }
        }

        function extractTimeInfo(dateTime) {
            try {
                const date = new Date(dateTime);
                return date.toLocaleTimeString('en-US', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true 
                });
            } catch (e) {
                return dateTime;
            }
        }

        function formatDate(dateString) {
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { 
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            } catch (e) {
                return dateString;
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const detailModal = document.getElementById('detailDialog');
            const dateModal = document.getElementById('date-bookings-modal');
            
            if (event.target === detailModal) {
                closeModal('detailDialog');
            }
            if (event.target === dateModal) {
                closeDateModal();
            }
        });

        // Enhanced keyboard event handling
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                // Close modals in priority order
                if (!document.getElementById('detailDialog').classList.contains('hidden')) {
                    closeModal('detailDialog');
                } else if (!document.getElementById('date-bookings-modal').classList.contains('hidden')) {
                    closeDateModal();
                }
            }
        });

        // Legacy function for backward compatibility (now redirects to modal)
        function showBookingOld(dateElement) {
            // Redirect to new modal interface
            showBooking(dateElement);
        }

        // Show calendar view
        function showCalendar() {
            $('.calendar-view').removeClass('hidden');
            $('.booking-view').addClass('hidden');
        }

        // Show booking detail modal (enhanced with better data handling)
        function showBookingDetail(booking_ID) {
            var bookingUrl = '{{ url('profile-booking') }}';
            $.ajax({
                url: bookingUrl + '/' + booking_ID,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    if(data.success && data.info) {
                        // Populate modal with booking data
                            $('.booking-id').html('#' + booking_ID);
                            $('.booking-date').html(data.info['order_date']);
                            $('.booking-status').html(data.info['booking_status']);

                            var customer = data.info['customer'];
                            $('.customer-name').html(customer['first_name'] + ' ' + customer['last_name']);
                            $('.customer-email').html(customer['email']);
                            $('.customer-phone').html(customer['phone']);

                        // Populate service details
                            var strHTML = '';
                            var service = data.info['service'];
                            var methods = data.info['methods'];

                        if (methods && methods.length > 0) {
                            methods.forEach(function(method, index) {
                                strHTML += '<tr class="' + (index % 2 === 0 ? 'bg-white' : 'bg-gray-50') + '">';
                                strHTML += '<td class="px-4 py-2">' + (index + 1) + '</td>';
                                strHTML += '<td class="px-4 py-2">' + (service ? service['title'] : '') + '</td>';
                                strHTML += '<td class="px-4 py-2">' + (method['units_title'] || '') + '</td>';
                                strHTML += '<td class="px-4 py-2">' + (method['method_unit_qty'] || 0) + '</td>';
                                strHTML += '<td class="px-4 py-2">' + ((method['method_unit_qty'] || 0) * ((method['units'] && method['units'][0]) ? method['units'][0]['times'] : 0)) + ' Hrs</td>';
                                strHTML += '<td class="px-4 py-2">£' + (method['method_unit_qty_rate'] || 0) + '</td>';
                                strHTML += '<td class="px-4 py-2">£' + ((method['method_unit_qty_rate'] || 0) * (method['method_unit_qty'] || 0)) + '</td>';
                                strHTML += '</tr>';
                            });

                            // Add bathroom cleaning for service ID 1
                            if(service && service['id'] == '1' && methods[0]) {
                                strHTML += '<tr class="bg-gray-50">';
                                strHTML += '<td class="px-4 py-2">2</td>';
                                strHTML += '<td class="px-4 py-2">' + service['title'] + '</td>';
                                strHTML += '<td class="px-4 py-2">Bathroom Cleaning</td>';
                                strHTML += '<td class="px-4 py-2">' + (methods[0]['method_unit_qty1'] || 0) + '</td>';
                                strHTML += '<td class="px-4 py-2">' + ((methods[0]['method_unit_qty1'] || 0) * ((methods[0]['units'] && methods[0]['units'][1]) ? methods[0]['units'][1]['times'] : 0)) + ' Hrs</td>';
                                strHTML += '<td class="px-4 py-2">£' + (methods[0]['method_unit_qty_rate'] || 0) + '</td>';
                                strHTML += '<td class="px-4 py-2">£' + ((methods[0]['method_unit_qty_rate'] || 0) * (methods[0]['method_unit_qty1'] || 0)) + '</td>';
                                strHTML += '</tr>';
                            }
                            }
                        $('#service_datatable tbody').html(strHTML);

                        // Populate addons
                        var addonsHTML = '';
                        var addons = data.info['addons'] || [];
                        if (addons.length > 0) {
                            addons.forEach(function(addon, index) {
                                addonsHTML += '<tr class="' + (index % 2 === 0 ? 'bg-white' : 'bg-gray-50') + '">';
                                addonsHTML += '<td class="px-4 py-2">' + (index + 1) + '</td>';
                                addonsHTML += '<td class="px-4 py-2">' + (addon['addon_service_name'] || '') + '</td>';
                                addonsHTML += '<td class="px-4 py-2">' + (addon['addons_service_qty'] || 0) + '</td>';
                                addonsHTML += '<td class="px-4 py-2">' + (addon['times'] || 0) + '</td>';
                                addonsHTML += '<td class="px-4 py-2">£' + (methods[0] ? methods[0]['method_unit_qty_rate'] : 0) + '</td>';
                                addonsHTML += '<td class="px-4 py-2">£' + ((methods[0] ? methods[0]['method_unit_qty_rate'] : 0) * (addon['times'] || 0) * (addon['addons_service_qty'] || 0)) + '</td>';
                                addonsHTML += '</tr>';
                            });
                            $('#addons_datatable tbody').html(addonsHTML);
                            $('#addons-section').show();
                            } else {
                            $('#addons-section').hide();
                        }

                        // Populate booking dates
                        var datesHTML = '';
                            var openCount = 0;
                        var dates = data.info['dates'] || [];
                        dates.forEach(function(date, index) {
                            datesHTML += '<tr class="' + (index % 2 === 0 ? 'bg-white' : 'bg-gray-50') + '">';
                            datesHTML += '<td class="px-4 py-2">' + (date["day"] || '') + '</td>';
                            datesHTML += '<td class="px-4 py-2">' + (date["date"] || '') + '</td>';
                            datesHTML += '<td class="px-4 py-2">';

                                if (data.info['booking_often'] == '0') {
                                    if ((data.info['booking_status'] != 'Cancel_by_client') && (data.info['booking_status'] != 'Cancel_by_service')) {
                                    datesHTML += '1';
                                        openCount++;
                                    } else {
                                    datesHTML += '0';
                                    }
                                } else {
                                    if ((date['status'] == 'Active') || (date['status'] == 'Completed')) {
                                    datesHTML += '1';
                                        openCount++;
                                    } else {
                                    datesHTML += '0';
                                }
                            }

                            datesHTML += '</td>';
                            datesHTML += '<td class="px-4 py-2">' + (date["status"] || '') + '</td>';
                            datesHTML += '</tr>';
                        });
                        $('#dates_datatable tbody').html(datesHTML);
                            $('.openCount').html(openCount);

                        // Populate cost information
                        $('#booking_times').html(data.info['booking_times'] || '0');
                        var times = parseFloat(data.info['booking_times'] || 0);
                        if(times < 3) {
                                $('.total_hours').html("TOTAL HOURS (ADJUSTED TO 3 HOURS)");
                        } else {
                                $('.total_hours').html("TOTAL HOURS");
                        }

                        // Service amount
                        var service_amount = parseFloat(String(data.info['service_amount'] || '0').replace(/[^\d\.]/g, "")) || 0;
                        $('#service_amount').html(service_amount.toFixed(2));

                        // Service fee
                        if(data.info['booking_often'] == '0') {
                            $('#service_fee').html(data.info['booking_fee'] || '0');
                        } else {
                            $('#service_fee').html('0');
                        }

                        // Weekly discount
                        $('#discount_percent').html(data.info['booking_discount_percent'] || '0');
                        var discount = parseFloat(String(data.info['booking_discount'] || '0').replace(/[^\d\.]/g, "")) || 0;
                        $('#discount').html(discount.toFixed(2));
                        if(discount != 0) {
                                $('.discount').removeClass('hidden');
                        } else {
                                $('.discount').addClass('hidden');
                        }

                        // Sunday premium
                        $('#sunday_percent').html(data.info['sunday_premium_percent'] || '0');
                        var sunday_premium = parseFloat(String(data.info['sunday_premium'] || '0').replace(/[^\d\.]/g, "")) || 0;
                        $('#sunday_premium').html(sunday_premium.toFixed(2));
                        if(sunday_premium != 0) {
                                $('.sunday').removeClass('hidden');
                        } else {
                                $('.sunday').addClass('hidden');
                        }

                        // Voucher
                        if(data.info['voucher_id'] == '-1') {
                                $('.voucher').addClass('hidden');
                            } else {
                                $('.voucher').removeClass('hidden');
                            $('#voucher_rate').html(data.info['voucher_rate'] || '0');
                        }

                        // Totals
                        var booking_total = parseFloat(String(data.info['booking_total'] || '0').replace(/[^\d\.]/g, "")) || 0;
                        var booking_vat_val = parseFloat(String(data.info['booking_vat_val'] || '0').replace(/[^\d\.]/g, "")) || 0;
                        var booking_amount = parseFloat(String(data.info['booking_amount'] || '0').replace(/[^\d\.]/g, "")) || 0;

                        $('#booking_amount').html(booking_total.toFixed(2));
                        $('#vat_rate').html(data.info['booking_vat'] || '0');
                        $('#vat_value').html(booking_vat_val.toFixed(2));
                        $('#booking_total').html(booking_amount.toFixed(2));

                        // Show modal
                        openModal('detailDialog');
                    }
                },
                error: function(data) {
                    console.error('Error loading booking details:', data);
                }
            });
        }

        // Change calendar year
        function changeCalendar(selObj) {
            var current_year = $(selObj).val();
            $('#calendar').children().addClass('hidden');
            $('#' + current_year).removeClass('hidden');
        }

        // Initialize calendar
        $(document).ready(function() {
        changeCalendar($('#sel_year'));

            // Add click handlers for calendar dates
            $(document).on('click', '.datepicker td[data-date]', function() {
                const dateStr = $(this).data('date');
                if (dateStr) {
                    showBooking(this);
                }
            });
        });
    </script>
@endsection