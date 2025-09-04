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

@php( $cancelFee = $datas['cancelFee'])


<!-- Plugins CSS -->
<link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap/css/bootstrap.css') }}">

<link rel="stylesheet" href="{{ asset('public/admin/vendor/font-awesome/css/font-awesome.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/vendor/simple-line-icons/css/simple-line-icons.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/vendor/owl.carousel/assets/owl.carousel.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/vendor/owl.carousel/assets/owl.theme.default.css') }}">

<link rel="stylesheet" href="{{ asset('public/admin/vendor/magnific-popup/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/vendor/pnotify/pnotify.custom.css') }}">
<!-- Theme CSS -->
<link rel="stylesheet" href="{{ asset('public/admin/css/theme.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/css/theme-custom.css') }}" />
<!-- Skin CSS -->
<link rel="stylesheet" href="{{ asset('public/admin/css/skins/default.css') }}" />
<!-- Custom CSS -->

<link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
<link rel="stylesheet" href="{{ asset('public/admin/css/views/bookings.css') }}">
<link rel="stylesheet" href="{{ asset('public/customer/css/views/booking.css') }}">
<style type="text/css">
    body{background: #fff !important}
    .content-body{background: #fff !important;}
</style>

<div role="main" class="content-body">
    <div class="panel">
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
                            {{-- <img src="{{ asset('public/admin/img/user/' . $cleaner->image) }}" class="img-user"> --}}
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
                        <table class="table table-bordered table-striped text-center" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" width="25%">Week Day</th>
                                    <th class="text-center" width="25%">Dates</th>
                                    <th class="text-center" width="20%">Quantity</th>
                                    <th class="text-center" width="30%">Status</th>
                                    {{-- <th class="text-center" width="30%">Status</th> --}}
                                </tr>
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
                                            <td width="30%" class="text-center"> Cancelled by customer </td>
                                        @else
                                            <td width="30%" class="text-center"> {{ $date["status"] }} </td>
                                        @endif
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

                            @if(!empty($cancelFee))
                                <tr>
                                    <td width="50%" class="text-left"><h6 class=" text-dark">Cancellation Fee</h6></td>
                                    <td width="50%" class="text-left">&nbsp;&nbsp;£&nbsp;{{ $cancelFee }} </td>
                                </tr>
                            @else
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
                            @endif
                        </tbody>
                    </table>
                </div>
                <!-- end total information -->

            </div>
        </div>
    </div>

</div>
    