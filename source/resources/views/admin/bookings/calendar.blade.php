@extends('admin.layouts.app')
@section('title', 'Calendar')

@php( $bookings = $datas['bookings'])
@php( $years = $datas['years'])

@php( $m1 = ['', '31', '29', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])
@php( $m2 = ['', '31', '28', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2><i class="fa fa-calendar"></i>&nbsp;&nbsp;Calendar</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Calendar</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <div class="calendar-view panel">
            <div class="panel-body">

                <!-- start years -->
                <div class="form-horizontal" style="margin-bottom: 20px !important;">
                    <div class="form-group">
                        <label class="col-sm-2 control-label" style="color: #000000 !important;"><i class="fa fa-calendar"></i> Select a Year</label>
                        <div class="col-sm-2 text-left">
                            <select class="form-control" id="sel_year" onchange="changeCalendar(this)">
                                @foreach($years as $year)
                                    <option>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3"></div>
                        <div class="col-sm-5">
                            <ul class="simple-card-list">
                                <li><strong style="color: black;">Marked :</strong></li>
                                <li class="success">
                                    <p>Upcoming Booking</p>
                                </li>
                                <li class="danger">
                                    <p>Previous Booking</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- end years -->

                <!-- start calendars -->
                <div id="calendar">

                    @php ( $yearIndex = 0 )
                    @foreach($years as $year)

                        <div id="{{ $year }}" class="@if($yearIndex > 0) hidden @endif">
                            @php ( $month = 0 )
                            @for($row = 1; $row < 5; $row++)
                                <div class="row">
                                    @for($col = 1; $col < 4; $col++)
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                @php ( $month++ )
                                                @php ( $endDates = ($year % 4 == 0) ? $m1 : $m2 )
                                                @php ( $startDate =  $year . '-' . $month . '-01' )
                                                @php ( $endDate = $year. '-' . $month . '-' . $endDates[$month] )
                                                <div id="month_{{ $month }}" data-month="{{ $month }}" data-year = "{{ $year }}" data-plugin-datepicker data-plugin-skin="primary" data-plugin-options='{ "noActive" : true, "maxViewMode": 0, "hideArrows": true, "startDate" : "{{ $startDate }}", "endDate" : "{{ $endDate }}", "extraEvents" : {{ json_encode($bookings) }} }'></div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            @endfor

                            @php ( $yearIndex++ )
                        </div>
                    @endforeach
                </div>
                <!-- end calendars -->

            </div>
        </div>
        <!-- end page -->

    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.print.css') }}"  media="print" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/bookings.css') }}" />
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jqueryui-touch-punch/jqueryui-touch-punch.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/moment/moment.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fullcalendar/fullcalendar.js') }}"></script>
@endsection

@section('page_js_page')
    <script type="text/javascript">

        function showBooking(dateElement)
        {
            var order_date = $(dateElement).data('date');
            window.location = "{{ url('admin/bookings/list') }}" + '/' + order_date;
        }

        // update calendar depend on selected year
        function changeCalendar(selObj)
        {
            var current_year = $(selObj).val();
            $('#calendar').children().addClass('hidden');
            $('#' + current_year).removeClass('hidden');
        }

        changeCalendar($('#sel_year'));

    </script>
@endsection
