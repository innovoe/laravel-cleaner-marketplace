@extends('admin.layouts.app')

@section('title', 'Check In / Out')



@php( $bookings = $datas['bookings'])

@php( $years = $datas['years'])

@php( $cur_year = $datas['year'])

@php( $cur_month = $datas['month'])



@section('content')



    <section role="main" class="content-body">



        <!-- header -->

        <header class="page-header">

            <h2>Check In / Out</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>

                    <li><span>Reports</span></li>

                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start table section -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Check In / Out</h2>

                <div class="panel-actions">



                    <!-- filtering -->

                    <div class="form-group form-horizontal">

                        <label class="col-sm-1 control-label">Year</label>

                        <div class="col-sm-4">

                            <select class="form-control" id="fnYear" style="padding: 5px !important;" onchange="updateTable()">

                                @foreach($years as $year)

                                    <option @if($cur_year == $year) selected @endif>{{ $year }}</option>

                                @endforeach

                            </select>

                        </div>



                        <label class="col-sm-2 control-label">Month</label>

                        <div class="col-sm-4">

                            <select class="form-control" id="fnMonth" style="padding: 5px !important;"onchange="updateTable()">

                                <option @if($cur_month == 'All') selected @endif>All</option>

                                <option value="01" @if($cur_month == '01') selected @endif>Jan</option>

                                <option value="02" @if($cur_month == '02') selected @endif>Feb</option>

                                <option value="03" @if($cur_month == '03') selected @endif>Mar</option>

                                <option value="04" @if($cur_month == '04') selected @endif>Apr</option>

                                <option value="05" @if($cur_month == '05') selected @endif>May</option>

                                <option value="06" @if($cur_month == '06') selected @endif>Jun</option>

                                <option value="07" @if($cur_month == '07') selected @endif>Jul</option>

                                <option value="08" @if($cur_month == '08') selected @endif>Aug</option>

                                <option value="09" @if($cur_month == '09') selected @endif>Sep</option>

                                <option value="10" @if($cur_month == '10') selected @endif>Oct</option>

                                <option value="11" @if($cur_month == '11') selected @endif>Nov</option>

                                <option value="12" @if($cur_month == '12') selected @endif>Dec</option>

                            </select>

                        </div>

                    </div>



                </div>

            </header>

            <div class="panel-body">

                <table class="table table-bordered table-striped" id="report_datatable">

                    <thead>

                        <tr>

                            <th width="8%">Order<br>ID</th>

                            <th width="10%">Service<br>Type</th>

                            <th width="15%">Order<br>Date</th>

                            <th width="15%">Booking Date</th>

                            <th width="10%">Customer</th>

                            <th width="7%">Amount</th>

                            <th width="14%">Cleaner<br>Check In</th>

                            <th width="15%">Cleaner<br>Check Out</th>

                            <th width="2%">Check In</th>

                            <th width="2%">Check Out</th>

                        </tr>

                    </thead>

                    <tbody>

                    @foreach($bookings as $book)

                        <tr >

                            <td>#{{ $book->order_id }}</td>

                            <td>{{ $book->service_title }}</td>

                            <td>{{ $book->order_date }}</td>

                            <td>{{date('H:i', strtotime($book->booking_date_time))}} ~ {{date('H:i', strtotime($book->end_time))}}</td>

                            <td>{{ $book->customer_name }}<br>{{ $book->customer_phone }}<br>{{ $book->customer_email }}</td>



                            @php( $amount = sprintf('%.2f', $book->booking_amount ))

                            <td>£{{ $amount }}</td>



                            <td>{{$book->started_at != null? $book->started_at : '- - - - -'}}</td>

                            <td>{{$book->finished_at != null? $book->finished_at : '- - - - -'}}</td>

                            @if($book->is_late_check_in == 'yes')
                                <td class="danger">late</td>
                            @elseif($book->is_late_check_in == 'no')
                                <td class="info">on time</td>
                            @else
                                <td></td>
                            @endif

                            @if($book->is_early_check_out == 'yes')
                                <td class="warning" style="border-left:2px solid #fff;">Early</td>
                            @elseif($book->is_early_check_out == 'no')
                                <td class="info" style="border-left:2px solid #fff;">On Time</td>
                            @else
                                <td></td>
                            @endif



                           {{-- @if($book->started_at != null)

                                @if($book->booking_date_time >= $book->started_at)

                                    <td class="info">In time</td>

                                @else

                                    <td class="danger">late</td>

                                @endif

                            @else

                                <td>Pending</td>

                            @endif



                            @if($book->finished_at != null)

                                @if($book->end_time >= $book->finished_at)

                                    <td class="warning">Early</td>

                                @else

                                    <td class="danger">late</td>

                                @endif

                            @else

                                <td>Pending</td>

                            @endif --}}

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </section>

        <!-- end table section -->



    </section>



@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />



    <link rel="stylesheet" href="{{ asset('public/admin/css/views/report.css') }}">

@endsection



        <!-- Custom JS -->

@section('page_js_vendor')

    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>



    <script src="{{ asset('public/admin/js/views/report.js') }}"></script>



    <!-- update -->

    <script type="text/javascript">



        function updateTable() {

            var strYear =  $('#fnYear').val();

            var strMonth =  $('#fnMonth').val();

            window.location = "{{ url('admin/reports/check')}}" +  '/'  + strYear + '-' + strMonth;

        }



    </script>



@endsection

