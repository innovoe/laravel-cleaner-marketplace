@extends('admin.layouts.app')
@section('title', 'Booking Detail')

@php( $methods = $datas['methods'])
@php( $addons = $datas['addons'])
@php( $order_id = $datas['order_id'])
@php( $service = $datas['service'])
@php( $order_date = $datas['order_date'])

@php( $cleaner = $datas['cleaner'])
@php( $cleaners = $datas['cleaners'])
@php( $customer = $datas['customer'])

@php( $setting = $datas['setting'])
@php( $invoice = $datas['invoice'])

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

@php( $cancelFee = $datas['cancelFee'])

@php( $notes = $datas['notes'])
@php( $note_by_cleaner = $datas['note_by_cleaner'])

@section('content')
    
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Booking Detail</h2>

            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/bookings') }}">
                            <span>Booking List</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>
        @if (\Session::has('success'))
            <div class="alert alert-success">
                <p><strong>{!! \Session::get('success') !!}</strong></p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <section class="panel">
            <div class="panel-body">
                <div class="booking" >
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">Booking #{{ $order_id }}</h2>
                                <h4 class="h4 m-none text-dark text-weight-bold">{{ $booking_status }}</h4><br>
                                <h5 class="m-none text-dark text-weight-bold">@if($booking_often == 0) One Time Booking @else Repeat Booking @endif</h5>
                            </div>
                        </div>
                        <br><br>
                        <div class="row">
                            <div class="col-sm-5" style="width: 40% !important; float: left;">
                                <h4 class="h4 m-none text-dark text-weight-bold">Customer:</h4>
                                <address class="ib mr-xlg">
                                    {{ $customer->first_name }} {{ $customer->last_name }}
                                    <br/>
                                    {{ $customer->phone }}
                                    <br/>
                                    {{ $customer->address }}
                                    <br/>
                                    {{ $customer->email }}
                                    <br/>
                                    @if($service->id == '2')
                                        @if($customer->billing_address != '')
                                        <br/>
                                        Billing Address: {{ $customer->billing_address }}
                                        @endif
                                        <br/>
                                        Company Phone: {{ $customer->company_phone }}
                                        <br/>
                                        Vat number: {{ $customer->vat_number }}
                                        <br/>
                                        Register number: {{ $customer->register_number }}
                                        <br/>
                                        Purchase order: {{ $customer->purchase_order }}
                                    @endif

                                </address>
                            </div>
                            <div class="col-sm-4" style="width: 30% !important; float: left;">
                                <h4 class="h4 m-none text-dark text-weight-bold">Cleaner:</h4>
                                <address class="ib mr-xlg">
                                    {{ $cleaner->firstname }} {{ $cleaner->surname }}
                                </address>
                            </div>
                            <div class="col-sm-3" style="width: 30% !important; float: left;">
                                <img src="{{ asset('public/admin/img/user/' . $cleaner->image) }}" class="img-user" style="display: none;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-5" style="width: 40% !important; float: left;">
                                <h4 class="h4 m-none text-dark text-weight-bold">Note for Cleaner</h4>
                                <p>{{$notes}}
                            </div>
                        </div>
                    </header>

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
                                    <th class="text-center" width="25%">Week Day</th>
                                    <th class="text-center" width="25%">Dates</th>
                                    <th class="text-center" width="20%">Quantity</th>
                                    <th class="text-center" width="30%">Status</th>
                                    {{-- <th class="text-center" width="30%">Status</th> --}}
                                </thead>

                                <tbody>
                                    @foreach($booking_dates as $date)
                                        <tr>
                                            <td width="25%" class="text-center"><h6 class=" text-dark">{{ $date["day"] }}</h6></td>
                                            <td width="25%" class="text-center"><h6 class=" text-dark">{{ $date["date"] }}</h6></td>
                                            <td width="20%" class="text-center">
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

                                            {{-- @if($booking_often == 0)
                                                @if(($booking_status == 'Active'))
                                                    <td width="30%" class="text-center" style="color: #48cc39;">
                                                        <a class="btn btn-danger btn-cancel" href="{{ url('admin/bookings/cancel/') .'/' . $order_id }}">Cancel</a>
                                                        <a class="btn btn-success btn-complete" href="{{ url('admin/bookings/complete/') .'/' . $order_id }}">Complete</a>
                                                    </td>
                                                @elseif(( $booking_status == 'Completed'))
                                                    <td width="30%" class="text-center" style="color: #3f923f;">{{ $booking_status }}</td>
                                                @else
                                                    <td width="30%" class="text-center" style="color: red;">{{ $booking_status }}</td>
                                                @endif

                                            @else
                                                @if(($date['status'] == 'Active'))
                                                    <td width="30%" class="text-center" style="color: #48cc39;">
                                                        @php( $oneTime = url('admin/bookings/cancel-booking/') .'/' . $order_id . '/' . $date["day"] .'/1')
                                                        @php( $forever = url('admin/bookings/cancel-booking/') .'/' . $order_id . '/' . $date["day"] .'/2' )

                                                        <a class="btn btn-danger btn-cancel confirmation-callback" data-onetime="{{ $oneTime }}" data-forever="{{ $forever }}">Cancel</a>
                                                        <a class="btn btn-success btn-complete" href="{{ url('admin/bookings/complete-booking/') .'/' . $order_id . '/' . $date["day"] }}">Complete</a>
                                                    </td>
                                                @elseif(($date['status'] == 'Completed'))
                                                    <td width="30%" class="text-center" style="color: #3f923f;">{{$date["status"] }}</td>
                                                @else
                                                    <td width="30%" class="text-center" style="color: red;">{{$date["status"] }}</td>
                                                @endif
                                            @endif --}}

                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td width="80%" colspan="2" class="text-center"><h6 class=" text-dark">TOTAL</h6></td>
                                    <td width="20%" colspan="1" class="text-center">{{ $openCount }}</td>
                                    <td colspan="1" class="text-center">&nbsp;</td>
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
                                        <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£&nbsp; {{ $total }} x {{ $openCount }} = <span style="color: red !important;">£ {{ $multiply_sum }}</span></td>
                                    </tr>

                                    @if(!empty($cancelFee))
                                        <tr>
                                            <td width="50%" class="text-left"><h6 class=" text-dark">Cancellation Fee</h6></td>
                                            <td width="50%" class="text-left">&nbsp;&nbsp;&nbsp;£&nbsp; {{ $cancelFee }} </td>
                                        </tr>
                                    @endif

                            </tbody>
                        </table>
                    </div>
                    <!-- end total information -->

                </div>

                <br><br>
                <div class="text-right mr-lg">
                    @if($invoice == 'Not')
                        @if($booking_status != 'Cancel_by_client')
                            <a class="btn btn-danger" data-toggle="modal" data-target="#cancel_dialog"><i class="fa fa fa-times"></i> Cancel Booking</a>
                            <a class="btn btn-success" data-toggle="modal" data-target="#chooseCleaner"><i class="fa fa fa-exchange"></i> Change Cleaner</a>
                        @endif
                    @endif

                    @if(!empty($note_by_cleaner))
                        <a class='btn btn-info view-cleaner-note' href='javascript:void(0);' data-id='{{$order_id}}' onclick='viewCleanerNote(this)'>
                            <i class='fa fa-eye'> View Cleaner Note</i>
                        </a>
                    @endif

                    <!--a class="btn btn-warning" onclick="sendEmail()" ><i class="fa fa-envelope"></i> Send Email</a-->
                    @if(!empty($download_url))
                        <a class="btn btn-warning send_booking_email_btn"><i class="fa fa-envelope"></i> Send Email</a>
                        <a class="btn btn-success" href="{{$download_url}}" download><i class="fa fa-download"></i> Download</a>
                    @endif 
                    <a class="btn btn-primary" onclick="bookingPrint()" ><i class="fa fa-print"></i> Print</a>
                </div>
            </div>
        </section>

    </section>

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

    <!-- start cancel dialog -->
    <div class="modal fade" id="cancel_dialog" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close confirm-cancel">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Confirmation</h4>
                </div>
                <form id="frmSignIn" method="post" class="form-horizontal mb-lg">
                    <div class="modal-body">
                        <span>Are you sure you wish to cancel this booking?</span>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-default confirm-cancel">No</a>
                        <a class="btn btn-primary booking-cancel" data-url="{{ url('admin/bookings/cancel/' . $order_id) }}">Yes</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- end confirm dialog -->

    <!-- start choose cleaner dialog -->
    <div class="modal fade" id="chooseCleaner" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="defaultModalLabel">Choose Cleaner</h4>
                </div>
                <div class="modal-body">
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
                                                @if($setting->showReview == 0)
                                                    <span class="cleaner-name" style="line-height: 66px !important;"><strong>{{ $cleaner->firstname }} {{ $cleaner->surname }}</strong></span>
                                                @else
                                                    <span class="cleaner-name"><strong>{{ $cleaner->firstname }} {{ $cleaner->surname }}</strong></span>
                                                    <span class="text-color-primary cleaner-ranking">
                                                        @if($cleaner->review > 1) <i class="fa fa-star"></i> @else @if($cleaner->review >= 0.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                                        @if($cleaner->review > 2) <i class="fa fa-star"></i> @else @if($cleaner->review >= 1.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                                        @if($cleaner->review > 3) <i class="fa fa-star"></i> @else @if($cleaner->review >= 2.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                                        @if($cleaner->review > 4) <i class="fa fa-star"></i> @else @if($cleaner->review >= 3.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                                        @if($cleaner->review >= 5) <i class="fa fa-star"></i> @else @if($cleaner->review >= 4.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                                    </span>
                                                    <span class="ranking-divide"><strong>{{ $cleaner->review }} / 5</strong></span>
                                                @endif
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
                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->use_whatsapp == 1) fa-check @else fa-times @endif"></i>Use WhatsApp?</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->cleaning_cert == 1) fa-check @else fa-times @endif"></i>Have a certificate?</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->finish_school == 1) fa-check @else fa-times @endif"></i>Finish school?</span>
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
                                            <a class="btn btn-borders btn-primary assign-row pick-cleaner" data-dismiss="modal" aria-hidden="true" data-cleaner="{{$cleaner}}" data-order-id="{{ $order_id }}" data-url="{{ url('admin/bookings/assign') }}">Assign</a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    <!-- end choose cleaner dialog -->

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
                            <input type="hidden" name="view" value="booking_detail">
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
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/bookings.css') }}">
    <link rel="stylesheet" href="{{ asset('public/customer/css/views/booking.css') }}">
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
    <script src="{{ asset('public/admin/js/views/bookings-detail.js') }}"></script>

    <script type="text/javascript">

        function bookingPrint() {

            //Get the HTML of div
            var invoiceHTML = $('.booking').html();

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
            var to = "{{ $customer->email }}";
            var subject = "Send Booking";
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
                        alert('Email sent now.');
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
