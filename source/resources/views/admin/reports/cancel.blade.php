@extends('admin.layouts.app')

@section('title', 'Emergency Cancel Information')



@php( $list = $datas['list'])

@php( $years = $datas['years'])

@php( $cur_year = $datas['year'])

@php( $cur_month = $datas['month'])



@section('content')



    <section role="main" class="content-body">



        <!-- header -->

        <header class="page-header">

            <h2>Emergency Cancel Information</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>

                    <li><span>Reports</span></li>

                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start cancel list -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Cancelled Booking List</h2>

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



                <!-- start table -->

                <div class="available">

                    <table class="table table-bordered table-responsive table-striped mb-md" id="cancel_datatable">

                        <thead>

                            <tr>

                                <th width="10%">Booking ID</th>

                                <th width="25%">Customer</th>

                                <th width="25%">Cleaner</th>

                                <th width="25%">Reason</th>

                                <th width="15%">Order Date</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($list as $booking)

                                <tr>

                                    <td>#{{ $booking->order_id }}</td>

                                    <td class="text-left">{{ $booking->customer_name }} <br>  {{ $booking->customer_email }} <br> {{ $booking->customer_phone }}</td>

                                    <td>{{ $booking->cleaner->firstname . ' ' . $booking->cleaner->surname}} <br> {{ $booking->cleaner->email }} <br> {{ $booking->cleaner->phone }}</td>

                                    <td>{{ $booking->reject_reason }} </td>

                                    <td>{{ substr($booking->booking_date_time, 0, 10) }} </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- end table -->

            </div>

        </section>

        <!-- end emergency cancel -->



    </section>



    @endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables/extras/TableTools/css/dataTables.tableTools.css') }}" />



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



    <script src="{{ asset('public/admin/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js') }}"></script>



    <script src="{{ asset('public/admin/js/views/report_cancel.js') }}"></script>



    <!-- update -->

    <script type="text/javascript">



        function updateTable() {

            var strYear =  $('#fnYear').val();

            var strMonth =  $('#fnMonth').val();

            window.location = "{{ url('admin/reports/cancel')}}" +  '/'  + strYear + '-' + strMonth;

        }



    </script>



@endsection

