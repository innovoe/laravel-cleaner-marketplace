@extends('admin.layouts.app')
@section('title', 'Booking List')

@php( $bookings = $datas['bookings'])
@php( $date = $datas['date'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>
                Booking List @if(!empty($date)) on {{ $date }} @endif
            </h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        @if(!empty($date))
                            <a href="{{ url('admin/bookings') }}">
                                <span>Booking List</span>
                            </a>
                        @else
                            <span>Booking List</span>
                        @endif
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Manage Booking</h2>
            </header>
            <div class="panel-body">

                <!-- filters -->
                <div class="form-group form-horizontal">

                    <!-- service type -->
                    <label class="col-md-2 control-label">Service Type</label>
                    <div class="col-md-2">
                        <select id="filterType" class="form-control">
                            <option>All</option>
                            <option>Home</option>
                            <option>Business</option>
                        </select>
                    </div>

                    <!-- invoiced -->
                    <label class="col-md-1 control-label">Invoiced</label>
                    <div class="col-md-2">
                        <select id="filterInvoice" class="form-control">
                            <option>All</option>
                            <option>Invoiced</option>
                            <option>Pending</option>
                        </select>
                    </div>
                </div>

                <!-- filter by date -->
                <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                    <label class="col-md-2 control-label">Select option to view</label>
                    <div class="col-md-2">
                        <select class="form-control" id = "optView" data-url="{{ url('admin/bookings/filter') }}">
                            <option>All</option>
                            <option>Today</option>
                            <option>Yesterday</option>
                            <option>This week</option>
                            <option>This month</option>
                            <option>This year</option>
                            <option>Custom</option>
                        </select>
                    </div>

                    <div class="col-md-4 date-range hidden">
                        <div class="form-group">
                            <div class="input-daterange input-group" data-plugin-datepicker>
                                <span class="input-group-addon">&nbsp;&nbsp;<i class="fa fa-calendar"></i>&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnStart" name="fnStart">
                                <span class="input-group-addon">&nbsp;&nbsp;to&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnEnd" name="fnEnd">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a class="btn btn-primary btn-apply" data-invoice="{{ url('admin/customer/invoices/edit') }}" data-detail="{{ url('admin/bookings/detail')}}">Apply</a>
                    </div>
                </div>

                <!-- booking list -->
                <table class="table table-bordered table-striped mb-none" id="bookings_datatable">
                    <thead>
                        <tr>
                            <th width="3%">Order ID</th>
                            <th width="10%">Service Type</th>
                            <th width="16%">Booking Dates</th>
                            <th width="24%">Customer</th>
                            <th width="5%">Amount</th>
                            <th width="5%">Payment Status/ Invoice date</th>
                            <th width="5%">Status</th>
                            <th width="5%">Invoiced</th>
                            <th width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </section>
        <!-- end: page -->

    </section>

    <!-- methods dialog -->
    <div id="methods_dialog" class="mfp-hide modal-table">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Service Detail</h2>
                <div class="panel-actions">
                    <button id="methodsClose" class="btn btn-danger"><i class="fa fa-times"></i></button>
                </div>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped text-center" id="methods_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">#</th>
                            <th class="text-center" width="20%">Method Title</th>
                            <th class="text-center" width="20%">Method Unit Title</th>
                            <th class="text-center" width="20%">Method Unit Quantity</th>
                            <th class="text-center" width="30%">Method Unit Quantity Rate</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

        </section>
    </div>
    <!-- end methods dialog -->

    <!-- payment dialog -->
    <div class="modal fade" id="payDialog" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Create Invoice</h4>
                </div>
                <form id="frmPay" method="post" action="{{ url('admin/customer/invoices-create') }}" class="form-horizontal mb-lg">
                    {{ csrf_field() }}

                    <div class="modal-body">

                        <input type="text" id="order_id" name="order_id" class="hidden" required/>
                        <input type="text" id="client_id" name="client_id" class="hidden" required/>
                        <input type="text" id="staff_id" name="staff_id" class="hidden" required/>

                        <!-- customer name -->
                        <div class="form-group mt-lg">
                            <label class="col-sm-4 control-label">Customer Name</label>
                            <div class="col-sm-5">
                                <input type="text" id="customer_name" name="customer_name" class="form-control" disabled required/>
                            </div>
                        </div>

                        <div class="form-group mt-lg">
                            <label class="col-sm-4 control-label">Cleaner Name</label>
                            <div class="col-sm-5">
                                <input type="text" id="cleaner_name" name="cleaner_name" class="form-control" disabled required/>
                            </div>
                        </div>

                        <div class="form-group mt-lg">
                            <label class="col-sm-4 control-label">Hours <span class="required">*</span></label>
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <input type="text" id="hours" name="hours" class="form-control" required/>
                                    <span class="input-group-addon">Hrs</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-lg">
                            <label class="col-sm-4 control-label">Amount <span class="required">*</span></label>
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <input type="text" id="amount" name="amount" class="form-control" required/>
                                    <span class="input-group-addon">£</span>
                                </div>
                            </div>
                        </div>

                        <!-- description -->
                        <div class="form-group">
                            <label class="col-md-4 control-label">Description <span class="required">*</span></label>
                            <div class="col-md-5">
                                <textarea type="text" placeholder="Type your note" name="description" rows="4" class="form-control" required></textarea>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="login btn btn-primary" type="submit">Create Now</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- View cleaner note -->
    <div class="modal fade" id="modal_view_note" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="noAnimModalLabel">View Note</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group" id="display_note_data">

                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="viewnote" value="{{url('get/cleaner/note')}}">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end modal -->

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
                        {{-- <div class="comment">
                            <span>Please enter your reason for cancelling a booking.</span>
                        </div> --}}

                        <!-- days -->
                       {{--  <div class="form-group">
                            <label class="col-sm-4 control-label">Reason</label>
                            <div class="col-sm-7">
                                  <textarea class="form-control rounded-0" name="reject_reason" id="reject_reason_text" rows="3"></textarea>
                            </div>
                        </div> --}}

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
                        <button class="btn btn-primary" id="confirm_cancel_booking" type="button">Confirm</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- end cancel dialog -->

     <!-- start repeat booking cancel dialog -->
    <div class="modal fade" id="repeatCancelDialog" tabindex="-1" role="dialog" aria-labelledby="cancelDialogLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Cancel Booking</h4>
                </div>
                <form method="post" action="{{ route('admin.cancelreport.booking') }}" class="form-horizontal" id="cancel_repeat_booking">
                    {{ csrf_field() }}

                    <div class="modal-body">

                        <div class="alert alert-danger hide" id="display_cancel_error" role="alert">
                            Please fill the detils of <strong>Cancel today</strong> or <strong>Choose last service date</strong> 
                        </div>

                        <!-- comment -->
                        {{-- <div class="comment">
                            <span>Please enter your reason for cancelling a booking.</span>
                        </div> --}}

                        <!-- days -->
                        {{-- <div class="form-group">
                            <label class="col-sm-4 control-label">Reason</label>
                            <div class="col-sm-7">
                                  <textarea class="form-control rounded-0" name="reject_reason" id="reject_reason_text" rows="3"></textarea>
                            </div>
                        </div> --}}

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
                        <button class="btn btn-primary" id="confirm_repeat_cancel_booking" type="button">Confirm</button>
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
                <form method="post" action="{{route('admin.edit.booking')}}" class="form-horizontal" id="amend_cancel_form">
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
                                <button class="btn btn-danger" id="cancel_that_day" type="button" style="margin-right: 20px;">Cancel Chosen Day</button>
                                <button class="btn btn-danger" id="cancel_repeat_day" type="button">Cancel Repeat Day</button>
                            </div>
                            <input type="hidden" name="cancelBook" id="cancelBook">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end update day dialog -->

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/bookings.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/bookings.js') }}"></script>
    <script type="text/javascript">

        jQuery(document).ready(function($) {
            // show cancel dialog
            $(document).on('click', '.cancel-row', function(event) {
                var bookingId = $(this).data('id');
                var mode      = $(this).data('mode');
                //$('#cancelBookId').val(bookingId);
                $('.cancelBookId').val(bookingId);

                if (mode == 'single'){
                    var bookingDate = $(this).data('book');
                    $('#cancelling_date').val(bookingDate);
                    $('#cancelDialog').modal('show');
                }else{
                    
                    var highlightDay = $(this).children('.fa-times').attr('data-highlight');
                    var latestTime   = $(this).children('.fa-times').attr('data-latestTime');

                    $("#repeat_choose_booking").datepicker({
                        startFromTomorrow: true,
                        maxViewMode: 0,
                        daysOfWeekHighlighted:highlightDay,
                        latestTime:latestTime
                    });
                    $('#repeatCancelDialog').modal('show');
                }
            });

            $('#confirm_cancel_booking').click(function(event) {
                var cancel_url = '{{route('admin.cancel.booking')}}';
                var bookingId = $('#cancelBookId').val();
                window.location = cancel_url+'/'+bookingId;
            });

            $('#confirm_repeat_cancel_booking').click(function(event) {
                var cancel_url = $('#cancel_repeat_booking').attr('action');
                var formData   = $('#cancel_repeat_booking').serialize();
                //var profileUrl = $(this).attr('data-url');

                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    url: cancel_url,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        formData: formData,
                    },
                    success: function(data) {
                        if(data.success == 1){
                            location.reload();
                        }
                    }
                });
            });

            // show day dialog
            $(document).on('click', '.day-row', function(event) {
                $('#cancel_button_group').css('display', 'none');
                var bookingId = $(this).data('id');
                $('#cancelBook').val(bookingId);

                var highlightDay = $(this).attr('data-highlight');
                var latestTime   = $(this).attr('data-latestTime');

                $("#amend_choose_booking").datepicker({
                    startFromTomorrow: true,
                    maxViewMode: 0,
                    daysOfWeekHighlighted:highlightDay,
                    latestTime:latestTime,
                }).on("change", function() {
                    $('#cancel_button_group').css('display', 'block');
                });

                $('#dayDialog').modal('show');
            });

            $('#cancel_that_day').click(function(event) {
                var url        = $('#amend_cancel_form').attr('action');
                var formData   = $('#amend_cancel_form').serialize();

                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    url: url,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        formData: formData,
                        mode: 1
                    },
                    success: function(data) {
                        if(data.success == 1){
                            location.reload();
                        }
                    }
                });
            });

            $('#cancel_repeat_day').click(function(event) {
                var url        = $('#amend_cancel_form').attr('action');
                var formData   = $('#amend_cancel_form').serialize();

                $.ajax({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    url: url,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        formData: formData,
                        mode: 2
                    },
                    success: function(data) {
                        if(data.success == 1){
                            location.reload();
                        }
                    }
                });
            });
        });

        function showCreateInvoice(obj)
        {
            var book = $(obj).data('book');
            var order_id = book['order_id'];
            var client_id = book['client_id'];
            var staff_id = book['staff_ids'];

            var customer_name = book['customer_name'];
            var cleaner_name = book['cleaner']['firstname'] + ' ' + book['cleaner']['surname'];
            var amount = book['booking_amount'] * book['booking_dates'].length;
            var booking_times = book['booking_times'];

            // show dialog
            $('#order_id').val(order_id);
            $('#client_id').val(client_id);
            $('#staff_id').val(staff_id);

            $('#customer_name').val(customer_name);
            $('#cleaner_name').val(cleaner_name);

            var amount_val = parseFloat(String(amount).replace(/[^\d\.]/g, "")).toFixed(2);
            $('#amount').val(amount_val);
            $('#hours').val(booking_times);

            $('#payDialog').modal('show');
        }

        function viewCleanerNote(element) {
            var bookingId = $(element).attr('data-id');
            $.ajax({
                url: '{{route('bookings.get.cleaner.note')}}',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: '{{csrf_token()}}',
                    booking_id: bookingId,
                    mode: 'view'
                },
                success: function (data) {
                    if(data.success == 1){
                        $('#display_note_data').html(data.note);
                        $('#modal_view_note').modal('show');
                    }
                },
            });
        }

        $('.btn-apply').click();

    </script>
@endsection
