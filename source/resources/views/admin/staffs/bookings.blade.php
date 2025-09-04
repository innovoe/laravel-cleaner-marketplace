@extends('admin.layouts.app')

@section('title', 'Booking List')



@php( $cleanerId = $datas['cleanerId'])

@php( $bookings = $datas['bookings'])



@section('content')

    <section role="main" class="content-body">

        <!-- header -->

        <header class="page-header">

            <h2>Booking List</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li>

                        <a href="{{ url('admin/dashboard') }}">

                            <i class="fa fa-home"></i>

                        </a>

                    </li>

                    <li>

                        <a href="{{ url('admin/staffs') }}">

                            <span>Employee List</span>

                        </a>

                    </li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start: page -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Details</h2>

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

                        <select class="form-control" id = "optView" data-url="{{ url('admin/staffs/bookingfilter') }}">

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

                        <a class="btn btn-primary btn-apply" data-cleaner="{{ $cleanerId }}" data-invoice="{{ url('admin/customer/invoices/edit') }}" data-detail="{{ url('admin/bookings/detail')}}">Apply</a>

                    </div>

                </div>



                <!-- booking list -->

                <table class="table table-bordered table-striped mb-none" id="bookings_datatable">

                    <thead>

                        <tr>

                            <th width="3%">Order ID</th>

                            <th width="15%">Service Type</th>

                            <th width="10%">Order Date</th>

                            <th width="10%">Payment Date</th>

                            <th width="10%">Customer Name</th>

                            <th width="10%">Customer Phone</th>

                            <th width="12%">Customer Email</th>

                            <th width="5%">Amount</th>

                            <th width="5%">Earned Commission </th>

                            <th width="5%">Invoiced</th>

                            <th width="20%">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($bookings as $book)

                            <tr >

                                <td>#{{ $book->order_id }}</td>

                                <td>{{ $book->service_title }}</td>

                                <td>{{ $book->order_date }}</td>

                                <td>{{ $book->new_payment_date }}</td>

                                <td>{{ $book->customer_name }}</td>

                                <td>{{ $book->customer_phone }}</td>

                                <td>{{ $book->customer_email }}</td>

                                <td>${{ $book->booking_amount }}</td>

                                <td>${{$book->commission}}</td>

                                @if($book->display_invoice == 'yes')
                                    <td class="info">Yes</td>
                                    <td class="text-center">
                                        <a class="btn btn-primary" href="{{ url('admin/customer/invoices/edit/' . $book->invoice->id)}}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Invoice"><i class="fa fa-send"></i></a>
                                        <a class="btn btn-success" href="{{ url('admin/bookings/detail/' . $book->order_id)}}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Booking Detail"><i class="fa fa-tag"></i></a>

                                        @if(!empty($book->note_by_cleaner))
                                            <a class="btn btn-info" data-plugin-tooltip="" data-toggle="tooltip" data-placement="top" data-original-title="View Note" href="javascript:void(0)" data-id="{{$book->order_id}}" onclick="viewCleanerNote(this)">
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </a>
                                        @endif

                                    </td>
                                @else
                                    <td class="info">No</td>
                                    <td class="text-center">
                                        <a class="btn btn-success" href="{{ url('admin/bookings/detail/' . $book->order_id)}}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Booking Detail"><i class="fa fa-tag"></i></a>
                                        @if(!empty($book->note_by_cleaner))
                                            <a class="btn btn-info" data-plugin-tooltip="" data-toggle="tooltip" data-placement="top" data-original-title="View Note" href="javascript:void(0)" data-id="{{$book->order_id}}" onclick="viewCleanerNote(this)">
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </td>
                                @endif

                            </tr>

                        @endforeach

                    </tbody>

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

    <script src="{{ asset('public/admin/js/views/staffs-bookings.js') }}"></script>

    <script type="text/javascript">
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

