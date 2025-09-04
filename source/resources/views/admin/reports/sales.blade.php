@extends('admin.layouts.app')

@section('title', 'Sales')



@php( $bookings = $datas['bookings'] )

@php( $years = $datas['years'] )

@php( $cur_year = $datas['year'])

@php( $cur_month = $datas['month'])



@section('content')



    <section role="main" class="content-body">



        <!-- header -->

        <header class="page-header">

            <h2>Sales</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>

                    <li><span>Reports</span></li>

                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- sales panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Manange Sales</h2>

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



                    <div class="tabs">

                        <ul class="nav nav-tabs">

                            <li class="active"><a href="#tab1" data-toggle="tab"> Including VAT and Commission</a></li>

                            <li><a href="#tab2" data-toggle="tab">Excluding VAT and Including Commission</a></li>

                            <li><a href="#tab3" data-toggle="tab">Including VAT and Excluding Commission</a></li>

                            <li><a href="#tab4" data-toggle="tab">Excluding VAT and Commission</a></li>

                        </ul>

                        <div class="tab-content">



                            <!-- Including VAT and Commission -->

                            <div id="tab1" class="tab-pane active">

                                <table class="table table-bordered table-responsive table-striped mb-md" id="tab1_datatable">

                                    <thead>

                                    <tr>

                                        <th width="10%">Booking ID</th>

                                        <th width="10%">Invoice ID</th>

                                        <th width="20%">Cleaner Name</th>

                                        <th width="20%">Total Amount Excluding Vat and including cleaner commission </th>

                                        <th width="20%">Total Vat Amount of booking</th>

                                        <th width="20%">Total Amount Including Vat and including cleaner commission</th>

                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($bookings as $booking)

                                        <tr>

                                            <td># {{ $booking->order_id }}</td>

                                            <td>

                                                @if($booking->invoice == null)

                                                    Not Invoiced

                                                @else

                                                    # {{$booking->invoice->id }}

                                                @endif

                                            </td>

                                            <td>

                                                @if($booking->cleaner == null)

                                                    No Cleaner

                                                @else

                                                    {{$booking->cleaner->firstname . ' ' . $booking->cleaner->surname }}

                                                @endif

                                            </td>



                                            @php( $vat_rat = sprintf('%.2f', $booking->booking_amount * $booking->vat_rate / 100))
                                            @php( $amount = sprintf('%.2f', $booking->booking_amount - $vat_rat))

                                            <td>£{{ $amount }}</td>



                                            @php( $vat_val = sprintf('%.2f', $booking->booking_amount * $booking->vat_rate / 100))

                                            <td>£{{ $vat_val }} <span style="color: red">({{ $booking->vat_rate}}%)</span></td>



                                            {{-- @php( $comm = sprintf('%.2f', $booking->booking_amount * (1 + $booking->vat_rate / 100))) --}}
                                            @php( $comm = sprintf('%.2f', $booking->booking_amount) )
                                            <td>£{{ $comm }}</td>

                                        </tr>

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>



                            <!-- Excluding VAT and Including Commission -->

                            <div id="tab2" class="tab-pane">

                                <table class="table table-bordered table-responsive table-striped mb-md" id="tab2_datatable">

                                    <thead>

                                    <tr>

                                        <th width="15%">Booking ID</th>

                                        <th width="15%">Invoice ID</th>

                                        <th width="35%">Cleaner Name</th>

                                        <th width="35%">Total Amount No Vat and Including commission</th>

                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($bookings as $booking)

                                        <tr>

                                            <td># {{ $booking->order_id }}</td>

                                            <td>

                                                @if($booking->invoice == null)

                                                    Not Invoiced

                                                @else

                                                    # {{$booking->invoice->id }}

                                                @endif

                                            </td>

                                            <td>

                                                @if($booking->cleaner == null)

                                                    No Cleaner

                                                @else

                                                    {{$booking->cleaner->firstname . ' ' . $booking->cleaner->surname }}

                                                @endif

                                            </td>

                                            @php( $amount = sprintf('%.2f', $booking->booking_amount))

                                            <td>$ {{ $amount }}</td>

                                        </tr>

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>



                            <!-- Including VAT and Excluding Commission -->

                            <div id="tab3" class="tab-pane">

                                <table class="table table-bordered table-responsive table-striped mb-md" id="tab3_datatable">

                                    <thead>

                                    <tr>

                                        <th width="10%">Booking ID</th>

                                        <th width="10%">Invoice ID</th>

                                        <th width="20%">Cleaner Name</th>

                                        <th width="20%">Total Amount Excluding Vat and Excluding Commission</th>

                                        <th width="20%">Total Vat Amount of booking</th>

                                        <th width="20%">Total Amount Including Vat and Excluding Commission</th>

                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($bookings as $booking)

                                        <tr>

                                            <td># {{ $booking->order_id }}</td>

                                            <td>

                                                @if($booking->invoice == null)

                                                    Not Invoiced

                                                @else

                                                    # {{$booking->invoice->id }}

                                                @endif

                                            </td>

                                            <td>

                                                @if($booking->cleaner == null)

                                                    No Cleaner

                                                @else

                                                    {{$booking->cleaner->firstname . ' ' . $booking->cleaner->surname }}

                                                @endif

                                            </td>



                                            @php( $amount = sprintf('%.2f', $booking->booking_amount * (1 - $booking->vat_rate / 100) - $booking->commission))

                                            <td>$ {{ $amount}} </td>



                                            @php( $vat_val = sprintf('%.2f', $booking->booking_amount * $booking->vat_rate / 100))

                                            <td>$ {{ $vat_val }} <span style="color: red">({{ $booking->vat_rate}}%)</span></td>



                                            @php( $comm = sprintf('%.2f', $booking->booking_amount  - $booking->commission))

                                            <td>$ {{ $comm }}</td>



                                        </tr>

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>



                            <!-- Excluding VAT and Commission -->

                            <div id="tab4" class="tab-pane">

                                <table class="table table-bordered table-responsive table-striped mb-md" id="tab4_datatable">

                                    <thead>

                                        <tr>

                                            <th width="15%">Booking ID</th>

                                            <th width="15%">Invoice ID</th>

                                            <th width="35%">Cleaner Name</th>

                                            <th width="35%">Total Amount No Vat and Excluding Commission</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($bookings as $booking)

                                            <tr>

                                                <td># {{ $booking->order_id }}</td>

                                                <td>

                                                    @if($booking->invoice == null)

                                                        Not Invoiced

                                                    @else

                                                        # {{$booking->invoice->id }}

                                                    @endif

                                                </td>

                                                <td>

                                                    @if($booking->cleaner == null)

                                                        No Cleaner

                                                    @else

                                                        {{$booking->cleaner->firstname . ' ' . $booking->cleaner->surname }}

                                                    @endif

                                                </td>



                                                @php( $comm = sprintf('%.2f', $booking->booking_amount * (1 - $booking->vat_rate / 100) - $booking->commission))

                                                <td>$ {{ $comm }} </td>



                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>



            </div>

        </section>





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



    <script src="{{ asset('public/admin/js/views/report_sales.js') }}"></script>



    <!-- update -->

    <script type="text/javascript">



        function updateTable() {

            var strYear =  $('#fnYear').val();

            var strMonth =  $('#fnMonth').val();

            window.location = "{{ url('admin/reports/sales')}}" +  '/'  + strYear + '-' + strMonth;

        }



    </script>



@endsection

