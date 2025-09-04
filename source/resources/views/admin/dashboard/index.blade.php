
@extends('admin.layouts.app')

@section('title', 'Dashboard')



@php( $sales = $datas['sales'] )

@php( $counts = $datas['counts'] )

@php( $date = $datas['date'] )



@php( $bookings = $datas['bookings'] )

@php( $checkin_bookings = $datas['checks'] )

@php( $cleaners = $datas['cleaners'])



@php( $emergency_cancel = $datas['emergency_cancel'] )

@php( $cleaner_cancel = $datas['cleaner_cancel'] )

@php( $todayBooking = $datas['todayBooking'] )
@php( $currentMonthBooking = $datas['currentMonthBooking'] )
@php( $previousMonthBooking = $datas['previousMonthBooking'] )

@php( $todayBookingHours = $datas['todayBookingHours'] )
@php( $currentMotnhHours = $datas['currentMotnhHours'] )
@php( $previousMonthHours = $datas['previousMonthHours'] )

@php( $todaysBookingAmount = $datas['todaysBookingAmount'] )
@php( $currentMotnhAmount = $datas['currentMotnhAmount'] )
@php( $previousMotnhAmount = $datas['previousMotnhAmount'] )

@php( $todayNetMoney = $datas['todayNetMoney'] )
@php( $currentMotnhNetMoney = $datas['currentMotnhNetMoney'] )
@php( $previousMotnhNetMoney = $datas['previousMotnhNetMoney'] )

@section('content')

    <section role="main" class="content-body">

        <header class="page-header">

            <h2>Dashboard</h2>


            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li>

                        <a href="{{ url('admin/dashboard') }}">

                            <i class="fa fa-home"></i>

                        </a>

                    </li>

                    <li><span>Dashboard</span></li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>


        {{--Booking counts counter--}}
        <div class="row">
            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 blue" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-single">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$todayBooking}}">0</span>
                        </div>
                        <div class="desc"> Today's Bookings</div>
                    </div>

                </div>
            </div>

            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 blue" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-top">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$currentMonthBooking}}">0</span>
                        </div>
                        <div class="desc"> Current Month Bookings</div>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$previousMonthBooking}}">0</span>
                        </div>
                        <div class="desc"> Previous Month Bookings</div>
                    </div>
                </div>
            </div>
        </div>

        {{--Hours counts counter--}}
        <div class="row">
            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 purple" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-single">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$todayBookingHours}}">0</span>
                        </div>
                        <div class="desc"> Today's Bookings Hours</div>
                    </div>

                </div>
            </div>

            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 purple" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-top">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$currentMotnhHours}}">0</span>
                        </div>
                        <div class="desc"> Current Month Bookings Hours</div>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span class="counterup" data-counter="data-counter" data-value="{{$previousMonthHours}}">0</span>
                        </div>
                        <div class="desc"> Previous Month Bookings Hours</div>
                    </div>
                </div>
            </div>
        </div>

        {{--Hours counts counter--}}
        <div class="row">
            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 red" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-single">
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$todaysBookingAmount}}">0</span>
                        </div>
                        <div class="desc"> Today's Bookings Amount</div>
                    </div>

                </div>
            </div>

            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 red" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-top">
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$currentMotnhAmount}}">0</span>
                        </div>
                        <div class="desc"> Current Month Amounts</div>
                    </div>
                    <div class="details">    
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$previousMotnhAmount}}">0</span>
                        </div>
                        <div class="desc"> Previous Month Amounts</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 green" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-single">
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$todayNetMoney}}">0</span>
                        </div>
                        <div class="desc"> Net Money Earned Today</div>
                    </div>

                </div>
            </div>

            <div class="col-sm-6">
                <div class="dashboard-stat dashboard-stat-v2 green" style="cursor: pointer;">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details details-top">
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$currentMotnhNetMoney}}">0</span>
                        </div>
                        <div class="desc"> Net Money Earned Current Month</div>
                    </div>
                    <div class="details">    
                        <div class="number">
                            <span>£ </span><span class="counterup" data-counter="data-counter" data-value="{{$previousMotnhNetMoney}}">0</span>
                        </div>
                        <div class="desc"> Net Money Earned Previous Month</div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">



            <!-- cleaner cancel block -->

            <div class="col-sm-6">

                <section class="panel">

                    <header class="panel-heading panel-heading-transparent">

                        <h2 class="panel-title">Cleaner Cancellation Notification</h2>

                    </header>

                    <div class="panel-body">

                        <div class="table-responsive">

                            <table class="table table-striped mb-none">

                                <thead>

                                    <tr>

                                        <th width="20%">Booking ID</th>

                                        <th width="20%">Cleaner</th>

                                        <th width="30%">Reason</th>

                                        <th width="20%">Cancel Date</th>

                                        <th width="10%">Assign to</th>

                                    </tr>

                                </thead>

                                <tbody>
                                    @if(count($cleaner_cancel))
                                    @foreach($cleaner_cancel as $booking)

                                    <tr>

                                        <td>

                                            <a href="{{ url('admin/bookings/detail/' . $booking->order_id) }}" class="btn btn-info"> #{{$booking->order_id}}</a>

                                        </td>

                                        <td>
                                            @if(!empty($booking['cleaner']))
                                            {{$booking['cleaner']->firstname . ' ' . $booking['cleaner']->surname }}
                                            @endif
                                        </td>

                                        <td>

                                            @if($booking->reject_reason == '')

                                                - - - - - - - -

                                            @else

                                                {{$booking->reject_reason}}

                                            @endif

                                        </td>

                                        <td>{{$booking->reject_time}}</td>

                                        <td><a class="btn btn-warning" onclick="showChangeDialog({{ $booking->order_id }})">Change</a></td>

                                    </tr>

                                    @endforeach
                                    @endif
                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>



            <!-- New Bookings -->

            <div class="col-sm-6">

                <section class="panel">

                    <header class="panel-heading panel-heading-transparent">

                        <h2 class="panel-title">Today Bookings</h2>

                    </header>

                    <div class="panel-body">

                        <div class="table-responsive">

                            <table class="table table-striped mb-none">

                                <thead>

                                    <tr>

                                        <th class="text-center">#</th>

                                        <th class="text-center" width="35%">Customer</th>

                                        <th class="text-center" width="35%">Cleaner</th>

                                        <th class="text-center" width="30%">Booking Detail</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @php ( $row_index = 1 )
                                    @if(count($bookings))
                                    @foreach($bookings as $booking)

                                        <tr>

                                            <td class="text-center">{{ $row_index }}</td>

                                            <td class="text-center">{{ $booking->customer_name }}</td>

                                            <td class="text-center">
                                                @if(!empty($booking->cleaner))
                                                {{-- {{ $booking->cleaner->firstname . ' ' . $booking->cleaner->surname}} --}}
                                                @endif
                                            </td>

                                            <td class="text-center"><a href="{{ url('admin/bookings/detail/' . $booking->order_id) }}" class="btn btn-success"> #{{ $booking->order_id }}</a></td>

                                        </tr>

                                        @php ( $row_index++ )

                                    @endforeach
                                        @endif


                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>



        </div>



        <div class="row">



            <!-- check In / out notification -->

            <div class="col-sm-6">

                <section class="panel">

                    <header class="panel-heading panel-heading-transparent">

                        <h2 class="panel-title">Check In / Out Notification</h2>

                    </header>

                    <div class="panel-body">

                        <div class="table-responsive">

                            <table class="table table-striped mb-none">

                                <thead>

                                    <tr>

                                        <th width="30%">Cleaner</th>

                                        <th width="20%">Booking<br>Date</th>

                                        <th width="15%">Check<br>In</th>

                                        <th width="15%">Check<br>Out</th>

                                        <th width="20%">Booking<br>Detail</th>

                                        <th width="20%">Clear</th>

                                    </tr>

                                </thead>

                                <tbody>
                                    @if(count($checkin_bookings))
                                    @foreach($checkin_bookings as $booking)

                                        <tr>
                                            <td>
                                                @if(!empty($booking->cleaner))
                                                {{-- {{ $booking->cleaner->firstname . ' ' . $booking->cleaner->surname }} --}}
                                                @endif
                                            </td>
                                            <td>{{ $booking->order_date . ' ' . date('H:i', strtotime($booking->booking_date_time))}} ~ {{date('H:i', strtotime($booking->end_time))}}</td>
                                            @if($booking->is_late_check_in == 'yes')
                                                <td class="danger">late</td>
                                            @elseif($booking->is_late_check_in == 'no')
                                                <td class="info">on time</td>
                                            @else
                                                <td></td>
                                            @endif

                                            @if($booking->is_early_check_out == 'yes')
                                                <td class="warning" style="border-left:2px solid #fff;">Early</td>
                                            @elseif($booking->is_early_check_out == 'no')
                                                <td class="info" style="border-left:2px solid #fff;">On Time</td>
                                            @else
                                                <td></td>
                                            @endif

                                            {{-- @if($booking->finished_at != null)
                                                @if($booking->end_time >= $booking->finished_at)
                                                    <td class="warning" style="border-left:2px solid #fff;">Early</td>
                                                @else
                                                    <td class="danger" style="border-left:2px solid #fff;">late</td>
                                                @endif
                                            @else
                                                <td></td>
                                            @endif --}}

                                            <td class="text-center"><a href="{{ url('admin/bookings/detail/' . $booking->order_id) }}" class="btn btn-success">#{{$booking->order_id }}</a></td>
                                            <td> <a href="javascript:(0)" class="btn btn-primary" data-id="{{$booking->id}}" onclick="clearCheckin(this)"><i class="fa fa-remove"></i></a> </td>
                                        </tr>

                                    @endforeach
                                        @endif


                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>



            <!-- emergency cancel -->

            <div class="col-sm-6">

                <section class="panel">

                    <header class="panel-heading panel-heading-transparent">

                        <h2 class="panel-title">Emergency Cancel Notification</h2>

                    </header>

                    <div class="panel-body">

                        <div class="table-responsive">

                            <table class="table table-striped mb-none">

                                <thead>

                                    <tr>
                                        <th width="5%">Booking ID</th>
                                        <th width="10%">Cleaner</th>
                                        <th width="40%">Reason</th>
                                        <th width="20%">Cancel By</th>
                                        <th width="20%">Cancel Date</th>
                                        <th width="5%">Clear</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @php ( $row_index = 1 )
                                    @if(count($emergency_cancel))
                                    @foreach($emergency_cancel as $booking)

                                        <tr>

                                            <td>

                                                <a href="{{ url('admin/bookings/detail/' . $booking->order_id) }}" class="btn btn-info"> #{{$booking->order_id}}</a>

                                            </td>

                                            <td>
                                                @if(!empty($booking['cleaner']))
                                                {{$booking['cleaner']->firstname . ' ' . $booking['cleaner']->surname }}
                                                @endif
                                            </td>

                                            <td>

                                                @if($booking->reject_reason == '')

                                                    - - - - - - - -

                                                @else

                                                    {{$booking->reject_reason}}

                                                @endif

                                            </td>

                                            @if($booking->cancellation_fee == null)
                                                <td>Cleaner</td>
                                            @else
                                                <td>Customer</td>
                                            @endif

                                            <td>{{$booking->reject_time}}</td>

                                            <td><a href="javascript:(0)" class="btn btn-primary" data-id="{{$booking->id}}" onclick="clearEmergancy(this)"><i class="fa fa-remove"></i></a></td>

                                        </tr>

                                        @php ( $row_index++ )

                                    @endforeach
                                        @endif
                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>



        </div>



        <!-- end: page -->

    </section>



    <!-- start choose cleaner dialog -->

    <div class="modal fade" id="chooseCleaner" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

                    <h4 class="modal-title" id="defaultModalLabel">Choose Cleaner</h4>

                </div>

                <div class="modal-body">
                    @if(count($cleaners))
                    @foreach($cleaners as $cleaner)
                        <div class="panel-group panel-group-lg" id="cleaner_{{ $cleaner->id }}">

                            <div class="panel panel-default">

                                <div class="panel-heading">

                                    <div class="panel-title">

                                        <div class="col-md-9 star-avatar">

                                            <div class="col-md-3">

                                                <img class="img-circle cleaner-img" src="{{ asset('public/admin/img/user/' . $cleaner->image) }}">

                                            </div>

                                            <div class="col-md-8">

                                                <span class="cleaner-name"><strong>
                                                    {{ $cleaner->firstname }} {{ $cleaner->surname }}
                                                </strong></span>

                                                <span class="text-color-primary cleaner-ranking">

                                                    @if($cleaner->review > 1) <i class="fa fa-star"></i> @else @if($cleaner->review >= 0.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif

                                                    @if($cleaner->review > 2) <i class="fa fa-star"></i> @else @if($cleaner->review >= 1.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif

                                                    @if($cleaner->review > 3) <i class="fa fa-star"></i> @else @if($cleaner->review >= 2.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif

                                                    @if($cleaner->review > 4) <i class="fa fa-star"></i> @else @if($cleaner->review >= 3.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif

                                                    @if($cleaner->review >= 5) <i class="fa fa-star"></i> @else @if($cleaner->review >= 4.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif

                                                </span>

                                                <span class="ranking-divide"><strong>{{ $cleaner->review }} / 5</strong></span>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div id="body_cleaner_{{ $cleaner->id }}" class="accordion-body collapse in">

                                    <div class="panel-body">

                                        <p class="cleaner-detail">{{ $cleaner->description }}</p>

                                        <div class="cleaner-profile">

                                            <h5 class="text-dark">Details</h5>

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if(property_exists($cleaner,'detail') && $cleaner->detail->use_whatsapp == 1) fa-check @else fa-times @endif"></i>Use WhatsApp?</span>

                                                </div>

                                                <div class="col-md-4">

                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if(property_exists($cleaner,'detail') && $cleaner->detail->cleaning_cert == 1) fa-check @else fa-times @endif"></i>Have a certificate?</span>

                                                </div>

                                                <div class="col-md-4">

                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if(property_exists($cleaner,'detail') && $cleaner->detail->finish_school == 1) fa-check @else fa-times @endif"></i>Finish school?</span>

                                                </div>

                                            </div>



                                            <!-- questions -->

                                            @if(sizeOf($cleaner['questions']) > 0)

                                                <div class="row">

                                                    @foreach($cleaner['questions'] as $question)

                                                        <div class="col-md-6">

                                                            <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($question->answer == '1') fa-check @else fa-times @endif"></i>{{ $question->question }} </span>

                                                        </div>

                                                    @endforeach

                                                </div>

                                            @endif

                                        </div>



                                        <br><br>

                                        <div class="btn-section">

                                            <a class="btn btn-borders btn-primary assign-row pick-cleaner" data-dismiss="modal" aria-hidden="true" data-cleaner="{{$cleaner}}" data-url="{{ url('admin/bookings/assign') }}">Assign</a>

                                        </div>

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

    <!-- end choose cleaner dialog -->



    <!-- start confirm dialog -->

    <div class="modal fade" id="confirm_dialog" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <button type="button" class="close confirm-cancel">&times;</button>

                    <h4 class="modal-title" id="loginDialogLabel">Confirmation</h4>

                </div>

                <form id="frmSignIn" method="post" class="form-horizontal mb-lg">

                    <div class="modal-body">

                        <span>Are you sure you wish to assign a new cleaner?</span>

                    </div>

                    <div class="modal-footer">

                        <a class="btn btn-default confirm-cancel">Cancel</a>

                        <a class="btn btn-primary confirm-ok">Confirm</a>

                    </div>

                </form>



            </div>

        </div>

    </div>

    <!-- end confirm dialog -->



@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/morris.js/morris.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/js/counterup/counterup.css') }}" />



    <!-- custom css -->

    <link rel="stylesheet" href="{{ asset('public/admin/css/views/dashboard.css') }}">

    <style type="text/css">
        .dashboard-stat{height: 200px; text-decoration: none !important;}
        .details-single span, .details-top span{font-size: 50px;}
        .details-single .desc, .details-top .desc{font-size: 20px !important;}
        .details-single{margin-top: 30px;}
    </style>
@endsection



<!-- Custom JS -->

@section('page_js_vendor')

    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqueryui-touch-punch/jqueryui-touch-punch.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-appear/jquery-appear.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.js') }}"></script>

    {{-- <script src="{{ asset('public/admin/vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/flot/jquery.flot.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/flot.tooltip/flot.tooltip.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/flot/jquery.flot.pie.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/flot/jquery.flot.categories.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/flot/jquery.flot.resize.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-sparkline/jquery-sparkline.js') }}"></script> --}}

    <script src="{{ asset('public/admin/vendor/raphael/raphael.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/morris.js/morris.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/gauge/gauge.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/snap.svg/snap.svg.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/liquid-meter/liquid.meter.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/jquery.vmap.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/data/jquery.vmap.sampledata.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/jquery.vmap.world.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.africa.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.asia.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.australia.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.europe.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.north-america.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jqvmap/maps/continents/jquery.vmap.south-america.js') }}"></script>

    <script src="{{ asset('public/admin/js/counterup/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('public/admin/js/counterup/jquery.counterup.min.js') }}"></script>

@endsection



@section('page_js_page')





    <script type="text/javascript">

        jQuery(document).ready(function($) {
            $("[data-counter='data-counter']").counterUp({
                delay: 10,
                time: 1000
            });
        }); 



       /* var arrSale = $('#flotDashSales1').data('chart');

        var arrCount = $('#flotDashSales2').data('chart');



        var flotDashSales1Data = [{data: arrSale, color: "#0088cc"}];

        var flotDashSales2Data = [{data: arrCount, color: "#2baab1"}];*/



        function showChangeDialog(order_id)

        {

            $('.assign-row').data('order-id', order_id);

            $('#chooseCleaner').modal('show');

        }

        function clearCheckin(element) {
            var bookingId = $(element).attr('data-id');

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{route('clear.checkin.notif')}}',
                type: 'post',
                dataType: 'json',
                data: {
                    booking_id: bookingId,
                },
                success: function(data) {
                    if(data.success == 1){
                        $(element).closest('tr').remove();
                    }
                },
            });

        }

        function clearEmergancy(element) {
            var bookingId = $(element).attr('data-id');

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{route('clear.emergency.cancel')}}',
                type: 'post',
                dataType: 'json',
                data: {
                    booking_id: bookingId,
                },
                success: function(data) {
                    if(data.success == 1){
                        $(element).closest('tr').remove();
                    }
                },
            });            
        }



    </script>



    <script src="{{ asset('public/admin/js/views/dashboard.js') }}"></script>



@endsection