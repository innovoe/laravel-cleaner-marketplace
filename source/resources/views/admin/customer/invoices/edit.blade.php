@extends('admin.layouts.app')

@section('title', 'Invoice Detail')



@php( $customerId = $datas['customerId'])



@php( $methods = $datas['methods'])

@php( $addons = $datas['addons'])

@php( $order_id = $datas['order_id'])

@php( $service = $datas['service'])

@php( $order_date = $datas['order_date'])



@php( $cleaner = $datas['cleaner'])

@php( $cleaners = $datas['cleaners'])

@php( $customer = $datas['customer'])



@php( $invoice = $datas['invoice'])

@php( $setting = $datas['setting'])



@php( $booking_dates = $datas['dates'])

@php( $booking_status = $datas['booking_status'])

@php( $booking_times = $datas['booking_times'])

@php( $booking_often = $datas['booking_often'])



@php( $booking_amount = $datas['booking_amount'])

@php( $service_amount = $datas['service_amount'])

@php( $booking_total = $datas['booking_total'])

@php( $booking_discount = $datas['booking_discount'])

@php( $booking_discount_percent = $datas['booking_discount_percent'])

@php( $booking_fee = $datas['booking_fee'])

@php( $booking_vat = $datas['booking_vat'])

@php( $booking_vat_val = $datas['booking_vat_val'])

@php( $sunday_premium = $datas['sunday_premium'])

@php( $sunday_premium_percent = $datas['sunday_premium_percent'])



@php( $voucher_id = $datas['voucher_id'])

@php( $voucher_rate = $datas['voucher_rate'])

@php( $download_url = $datas['downloadUrl'])

@php( $notes = $datas['notes'])

@php( $cancelFee = $datas['cancelFee'])

@php( $note_by_cleaner = $datas['note_by_cleaner'])

@section('content')

    @if (\Session::has('success'))
        <div class="alert alert-success">
            <ul>
                <li>{!! \Session::get('success') !!}</li>
            </ul>
        </div>
    @endif

    <section role="main" class="content-body">

        <!-- header -->

        <header class="page-header">

            <h2>View</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li>

                        <a href="{{ url('admin/dashboard') }}">

                            <i class="fa fa-home"></i>

                        </a>

                    </li>

                    <li>

                        <a href="{{ url('admin/customer/invoices/'. $customerId) }}">

                            <span>Invoices</span>

                        </a>

                    </li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start page -->

        <section class="panel">

            <div class="panel-body">

                <div class="invoice" >

                    <header class="clearfix">

                        <div class="row">

                            <div class="col-sm-6 mt-md">

                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">INVOICE&nbsp;&nbsp; #{{ $invoice->id }}</h2>

                                @if($invoice->booking_id != '0')

                                    <h4 class="h4 m-none text-dark text-weight-bold">Booking #{{ $invoice->booking_id }}</h4>

                                    <br>

                                @endif

                            </div>

                        </div>

                    </header>

                    <br>

                    <div class="bill-info">

                        <div class="row">

                            <div class="col-md-5" style="width: 40% !important; float: left;">

                                <p class="h5 mb-xs text-dark text-weight-semibold">Customer</p>

                                <address>

                                    {{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}

                                    <br/>

                                    {{ $invoice->customer->address}}

                                    <br/>

                                    Phone: {{ $invoice->customer->phone }}

                                    <br/>

                                    {{ $invoice->customer->email }}

                                </address>

                            </div>

                            <div class="col-md-4" style="width: 30% !important; float: left;">

                                <p class="h5 mb-xs text-dark text-weight-semibold">Cleaner</p>

                                <address class="ib mr-xlg">

                                    {{ $invoice->cleaner->firstname }} {{ $invoice->cleaner->surname }}

                                    <br/>

                                </address>

                            </div>

                            <div class="col-md-3" style="width: 30% !important; float: left;">

                                <img src="{{ asset('public/admin/img/user/' . $invoice->cleaner->image) }}" class="img-user" style="display: none;">

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-5" style="width: 40% !important; float: left;">
                                <h4 class="h4 m-none text-dark text-weight-bold">Note for Cleaner</h4>
                                <p>{{$notes}}
                            </div>
                        </div>

                    </div>



                    <!-- start cleaning style -->

                    <div class="table-responsive">

                        <h4 class="text-dark text-weight-bold">Cleaning Service</h4>

                        <table class="table table-bordered table-striped text-center" id="methods_datatable">



                            <thead class="text-center">

                                <tr>

                                    <th class="text-center" width="10%">#</th>

                                    <th class="text-center" width="25%">Service Type</th>

                                    <th class="text-center" width="25%">Title</th>

                                    <th class="text-center" width="10%">Quantity</th>

                                    {{-- <th class="text-center" width="10%">Hours</th>

                                    <th class="text-center" width="10%">Rate</th>

                                    <th class="text-center" width="10%">Total</th> --}}



                                </tr>

                            </thead>

                            <tbody>



                            @php($total_price = 0)

                            @php($total_times = 0)

                            @foreach($methods as $method)

                                <tr>

                                    <td>1</td>

                                    <td>{{ $service->title }}</td>

                                    <td>{{ $method->units_title }}</td>

                                    <td>{{ $method->method_unit_qty }}</td>

                                    {{-- <td> {{ $method->method_unit_qty * $method->units[0]->times }} Hrs</td>

                                    <td>£{{ $method->method_unit_qty_rate }}</td>

                                    <td>£{{ $method->method_unit_qty_rate * $method->method_unit_qty }}</td> --}}

                                </tr>



                                @php($total_price += $method->method_unit_qty_rate * $method->method_unit_qty)

                                @php ( $total_times += $method->method_unit_qty * $method->units[0]->times )

                            @endforeach



                            @if($service->id == '1')

                                <tr>

                                    <td>2</td>

                                    <td>{{ $service->title }}</td>

                                    <td>{{ $methods[0]->units[1]->units_title }}</td>

                                    <td>{{ $methods[0]->method_unit_qty1 }}</td>

                                    {{-- <td>{{ $methods[0]->method_unit_qty1 * $methods[0]->units[1]->times }} Hrs</td>

                                    <td>£{{ $methods[0]->method_unit_qty_rate }}</td>

                                    <td>£{{ $methods[0]->method_unit_qty_rate * $methods[0]->method_unit_qty1}}</td> --}}

                                </tr>



                                @php( $total_price += $methods[0]->method_unit_qty_rate * $methods[0]->method_unit_qty1 )

                                @php ( $total_times += $methods[0]->method_unit_qty1 * $methods[0]->units[1]->times )

                            @endif



                            </tbody>

                        </table>

                    </div>

                    <!-- end cleaning style -->



                    <!-- start extra service -->

                    @if(sizeof($addons) > 0)

                        <div class="table-responsive">

                            <h4 class="text-dark text-weight-bold">Extra Service</h4>

                            <table class="table table-bordered table-striped text-center" id="addons_datatable">

                                <thead class="text-center">

                                <tr>

                                    <th class="text-center" width="10%">#</th>

                                    <th class="text-center" width="40%">Title</th>

                                    <th class="text-center" width="10%">Quantity</th>

                                    {{-- <th class="text-center" width="10%">Hours</th>

                                    <th class="text-center" width="15%">Rate</th>

                                    <th class="text-center" width="15%">Total</th> --}}

                                </tr>

                                </thead>

                                <tbody>

                                @php( $rowIndex = 1)

                                @foreach($addons as $addon)

                                    <tr>

                                        @php($price = $methods[0]->method_unit_qty_rate * $addon->addons_service_qty * $addon->times)

                                        @php($total_price += $price)

                                        <td>{{ $rowIndex }}</td>

                                        <td>{{ $addon->addon_service_name }}</td>

                                        <td>{{ $addon->addons_service_qty }}</td>

                                        {{-- <td>{{ $addon->times }} Hrs</td>

                                        <td>£{{ $methods[0]->method_unit_qty_rate }}</td>

                                        <td>£{{ $price }}</td> --}}

                                    </tr>

                                    @php( $rowIndex++ )

                                    @php ( $total_times += $addon->times )

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                    <!-- end extra service -->



                    <!-- start booking dates -->

                    @php( $openCount = 0 )

                    @if(sizeof($booking_dates) > 0)

                        <br>

                        <div class="table-responsive">

                            <h4 class="text-dark text-weight-bold">Booking Dates</h4>

                            <table class="table table-bordered table-striped text-center">

                                <thead>

                                    <th class="text-center" width="30%">Week Day</th>

                                    <th class="text-center" width="30%">Dates</th>

                                    <th class="text-center" width="20%" colspan="2">Quantity</th>

                                    <th class="text-center" width="30%">Status</th>

                                    {{-- <th class="text-center" width="20%">Status</th> --}}

                                </thead>

                                <tbody>

                                @foreach($booking_dates as $date)

                                    <tr>

                                        <td width="30%" class="text-center"><h6 class=" text-dark">{{ $date["day"] }}</h6></td>

                                        <td width="30%" class="text-center"><h6 class=" text-dark">{{ $date["date"] }}</h6></td>

                                        <td width="20%" class="text-center" colspan="2">

                                            @if($booking_often == 0)

                                                @if(($booking_status != 'Cancel_by_client') && ($booking_status != 'Cancel_by_service'))

                                                    1

                                                    @php($openCount++)

                                                @else

                                                    0

                                                @endif

                                            @else

                                                @if(($date['status'] == 'Active') || ($date['status'] == 'Completed'))

                                                    1

                                                    @php($openCount++)

                                                @else

                                                    0

                                                @endif

                                            @endif

                                        </td>
                                        @if($booking_often == 0)
                                            <td width="30%" class="text-center"> {{$booking_status}} </td>
                                        @else
                                            <td width="30%" class="text-center"> {{ $date["status"] }} </td>
                                        @endif

                                        {{-- <td width="20%" class="text-center"> {{ $date["status"] }} </td> --}}

                                    </tr>

                                @endforeach

                                </tbody>

                                <tfoot>

                                    <tr>

                                        <td width="80%" colspan="2" class="text-center"><h6 class=" text-dark">TOTAL</h6></td>

                                        <td width="20%" colspan="2" class="text-center">{{ $openCount }}</td>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                        @endif

                        <!-- end booking dates -->



                        <!-- start total information -->

                        <br>

                        <div class="table-responsive">

                            <h4 class="text-dark text-weight-bold">Summary</h4>

                            <table class="table table-bordered table-striped text-center">

                                <tbody>



                                    @if($booking_often > 0)

                                        @php ( $fee = sprintf("%.2f", 0))

                                    @else

                                        @php ( $fee = sprintf("%.2f", $booking_fee))

                                    @endif



                                    @php ( $total = sprintf("%.2f", $booking_amount))

                                    @php ( $booking_amount = sprintf("%.2f", $booking_total))

                                    @php ( $service_amount = sprintf("%.2f", $service_amount))

                                    @php ( $booking_discount = sprintf("%.2f", $booking_discount))

                                    @php ( $sunday_premium = sprintf("%.2f", $sunday_premium))



                                    @php ( $booking_vat = sprintf("%.2f", $booking_vat) )

                                    @php ( $booking_vat_val = sprintf("%.2f", $booking_vat_val) )

                                    @php ( $multiply_sum = sprintf("%.2f", $total * $openCount ))

                                    @php ( $voucher_rate = sprintf("%.2f", $voucher_rate ))

                                        <tr>

                                            @if($total_times < 3)

                                                <td width="50%" class="text-left"><h6 class=" text-dark">TOTAL HOURS (ADJUSTED TO 3 HOURS)</h6></td>

                                            @else

                                                <td width="50%" class="text-left"><h6 class=" text-dark">TOTAL HOURS</h6></td>

                                            @endif

                                            <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;{{ $booking_times }} Hrs</td>

                                        </tr>



                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">SERVICE TOTAL COST</h6></td>

                                            <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£&nbsp;{{ $service_amount }}</td>

                                        </tr>



                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">ONCE OFF SERVICE FEE</h6></td>

                                            <td width="50%" class="text-left">&nbsp;+&nbsp;£&nbsp;{{ $fee }}</td>

                                        </tr>



                                        @if($booking_discount != 0)

                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">WEEKLY DISCOUNT ({{ $booking_discount_percent }}%)</h6></td>

                                            <td width="50%" class="text-left">&nbsp;-&nbsp;£&nbsp;{{ $booking_discount }}</td>

                                        </tr>

                                        @endif



                                        @if($sunday_premium != 0)

                                            <tr>

                                                <td width="50%" class="text-left"><h6 class=" text-dark">SUNDAY PREMIUM ({{ $sunday_premium_percent }}%)</h6></td>

                                                <td width="50%" class="text-left">&nbsp;+&nbsp;£&nbsp;{{ $sunday_premium }}</td>

                                            </tr>

                                        @endif



                                        @if($voucher_id != '-1')

                                            <tr>

                                                <td width="50%" class="text-left"><h6 class=" text-dark">VOUCHER DISCOUNT</h6></td>

                                                <td width="50%" class="text-left">&nbsp;-&nbsp;£&nbsp;{{ $voucher_rate }}</td>

                                            </tr>

                                        @endif



                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">BOOKING AMOUNT</h6></td>

                                            <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£&nbsp;{{ $booking_amount }}</td>

                                        </tr>



                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">VAT({{ $booking_vat }}%)</h6></td>

                                            <td width="50%" class="text-left">&nbsp;+&nbsp;£&nbsp;{{ $booking_vat_val }}</td>

                                        </tr>



                                        <tr>

                                            <td width="50%" class="text-left"><h6 class=" text-dark">TOTAL COST</h6></td>

                                            <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£&nbsp; {{ $total }} x {{ $openCount }} = <span style="color: red !important;">£ </span><span style="color: red !important;" id="total_sum">{{ $multiply_sum }}</span></td>

                                        </tr>

                                        @if(!empty($cancelFee))
                                        <tr>
                                            <td width="50%" class="text-left"><h6 class=" text-dark">Cancellation Fee</h6></td>
                                            <td width="50%" class="text-left">&nbsp;&nbsp;£&nbsp;{{ $cancelFee }} </td>
                                        </tr>
                                        @endif

                                </tbody>

                            </table>

                        </div>

                        <!-- end total information -->



                </div>



                <br><br>

                <div class="text-right mr-lg">

                    {{-- @if(($invoice->status == '0') && ($booking_status == 'Active'))

                        <a class="btn btn-success" onclick="showPayment()"><i class="fa fa-money"></i> Pay Now</a>

                    @endif --}}

                    @if(!empty($note_by_cleaner))
                        <a class='btn btn-info view-cleaner-note' href='javascript:void(0);' data-id='{{$order_id}}' onclick='viewCleanerNote(this)'>
                            <i class='fa fa-eye'> View Cleaner Note</i>
                        </a>
                    @endif

                    @if(!empty($download_url))
                        <a class="btn btn-warning send_booking_email_btn"><i class="fa fa-envelope"></i> Send Email</a>
                        <a class="btn btn-success" href="{{$download_url}}" download><i class="fa fa-download"></i> Download</a>
                    @endif
                    <a class="btn btn-primary" onclick="invoicePrint()" ><i class="fa fa-print"></i> Print</a>

                </div>

            </div>

        </section>

        <!-- end: page -->



    </section>



    <!-- payment dialog -->

    <div class="modal fade" id="payDialog" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                    <h4 class="modal-title" id="loginDialogLabel">Pay with your card</h4>

                </div>

                <form id="frmPay" method="post" action="{{ url('admin/customer/invoices-pay') }}" class="form-horizontal mb-lg">

                    {{ csrf_field() }}



                    <div class="modal-body">



                        <input type="text" id="invoice_id" name="invoice_id" class="hidden" value="{{ $invoice->id }}" required/>

                        <input type="text" id="client_id" name="client_id" class="hidden" value="{{ $invoice->client_id }}" required/>

                        <input type="text" id="order_id" name="order_id" class="hidden" value="{{ $invoice->booking_id }}" required/>



                        <div class="form-group mt-lg">

                            <label class="col-sm-5 control-label">Amount</label>

                            <div class="col-sm-3">

                                <input type="text" id="amount" name="amount" class="form-control" required/>

                            </div>

                        </div>



                        <div class="form-group mt-lg">

                            <label></label>

                        </div>



                    </div>

                    <div class="modal-footer">

                        <button class="login btn btn-primary pull-left" type="submit">Pay Now</button>

                    </div>

                </form>



            </div>

        </div>

    </div>


    {{-- Start : Preview Modal. --}}
    <div class="modal fade" id="previewMailModal" role="basic" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Preview</h4>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.bookings.send.email')}}" method="post" class="form-horizontal" id="send_booking_email" style="margin-left: 35px;">
                        {!! Form::token() !!}
                            <div class="form-group mail_to_parent" id="mail_to_parent">
                                {{ Form::label('vat', 'to', ['class' => 'control-label col-md-1 text-left']) }}
                                <div class="col-md-10 mail_to_parent">
                                    {{ Form::text('to', null, ['class'=>'form-control', 'data-role' => 'tagsinput', 'id' => 'mail_to'] ) }}
                                    <span id="email_error" class="help-block" style="display: none; color: red;">Email adress can't be empty.</span>
                                </div>
                            </div>

                            <div class="form-group">
                                {{ Form::label('vat', 'cc', ['class' => 'control-label col-md-1 text-left']) }}
                                <div class="col-sm-10">
                                    {{ Form::text('cc', null, ['class'=>'form-control', 'data-role' => 'tagsinput'] ) }}
                                </div>
                            </div>

                            <div class="form-group">
                                {{ Form::label('subject', 'subject', ['class' => 'control-label col-md-1 text-left']) }}
                                <div class="col-sm-10">
                                    {{ Form::text('subject', null, ['class'=>'form-control', 'id' => 'mail_subject'] ) }}
                                    <span id="subject_error" class="help-block" style="display: none; color: red;">Subject can't be empty.</span>
                                </div>
                            </div>
                            <div class="form-group">
                                {{ Form::label('email_text', 'message', ['class' => 'control-label col-md-1 text-left']) }}
                                
                                <div class="col-sm-10">
                                    {{ Form::textarea('email_text', null, ['class'=>'form-control ckeditor', 'id' => 'ckeditor'] ) }}
                                </div>
                            </div>
                            <input type="hidden" name="order_id" value="{{$order_id}}">
                            <input type="hidden" name="view" value="invoice_detail">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="send_booking_btn">Send</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End : Preview Modal. --}}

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



@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-tagsinput/bootstrap-tagsinput.css')}}"/>

    <link rel="stylesheet" href="{{ asset('public/admin/css/views/invoices.css') }}">

    @endsection



<!-- Custom JS -->

@section('page_js_vendor')

    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
    
    <script src="{{ asset('public/admin/vendor/ckeditor/ckeditor.js ')}}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>

    <script type="text/javascript">

        jQuery(document).ready(function($) {
            $('.send_booking_email_btn').click(function(event) {
                $('#previewMailModal').modal('show');
                $('#email_error').css('display', 'none');
                $('#subject_error').css('display', 'none');
            });

            $('#send_booking_btn').click(function(event) {
                if ($('#mail_to').val() == "") {
                    $('#email_error').css('display', 'block');
                    return false;
                }else{
                    $('#email_error').css('display', 'none');
                }

                if ($('#mail_subject').val() == "") {
                    $('#subject_error').css('display', 'block');
                    return false;
                }else{
                    $('#subject_error').css('display', 'none');
                }

                $('#send_booking_email').submit();
            });
        });

        function showPayment()

        {

            //$('#invoice_id').val("{{ $invoice->id }}");

            //$('#amount').val($('#total_sum').val());

            //$('#payDialog').modal('show');



            var sum = $('#total_sum').html();

            $('#amount').val(sum);

            $('#frmPay').submit();

        }



        function invoicePrint() {



            //Get the HTML of div

            var invoiceHTML = $('.invoice').html();



            //Get the HTML of whole page

            var oldPage = document.body.innerHTML;



            //Reset the page's HTML with div's HTML only

            $('.body').html(invoiceHTML);



            //Print Page

            window.print();



            //Restore orignal HTML

            document.body.innerHTML = oldPage;

        }



        // send email

        function sendEmail()

        {

            var url = "{{ url('admin/email/send') }}";

            var to = "{{ $invoice->customer->email }}";

            var subject = "Send Invoice";

            var cc = '';

            var bcc = '';

            var attach = '';



            $.ajax({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                },

                url: url,

                type: 'post',

                dataType: 'json',

                data: {

                    to: to,

                    subject: subject,

                    cc: cc,

                    bcc: bcc,

                    attach: attach

                },

                success: function(data) {

                    if(data.success){

                        alert('Sent');

                    }

                },

                error : function(data){}

            });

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



    </script>



@endsection