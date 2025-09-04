@extends('admin.layouts.app')
@section('title', 'Invoices')

@php( $invoices = $datas['invoices'])
@php( $customerId = $datas['customerId'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Invoices</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Invoices</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <!--a class="btn btn-success btn-action" style="width: 130px !important;" href="{{ url('admin/customer/invoices-create') }}">Create Invoice</a-->
                </div>
                <h2 class="panel-title">Manage Invoices</h2>
            </header>
            <div class="panel-body">

                <!-- filtering -->
                <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                    <label class="col-md-2 control-label">Select option to view</label>
                    <div class="col-md-2">
                        <select class="form-control" id = "optView" data-url="{{ url('admin/customer/filter') }}" data-filter="invoice">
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
                    <div class="col-md-2">
                        <a class="btn btn-primary btn-apply" data-edit="{{ url('admin/customer/invoices/edit') }}" data-delete="{{ url('admin/customer/invoices/delete')}}" data-receipt="{{ url('admin/customer/receipts/edit') }}" data-credit="{{ url('admin/customer/credits/edit')}}" data-customer="{{ $customerId }}">Apply</a>
                    </div>
                </div>

                <!-- invoice table -->
                <table class="table table-bordered table-striped text-center" id="invoices_datatable">

                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">Order ID</th>
                            <th class="text-center" width="10%">Invoice ID</th>
                            <th class="text-center" width="15%">Cleaner</th>
                            <th class="text-center" width="15%">Customer</th>
                            <th class="text-center" width="10%">Amount</th>
                            <th class="text-center" width="10%">Invoice Date</th>
                            <th class="text-center" width="10%">Status</th>
                            <th class="text-center" width="20%">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php ( $sum = 0)
                        @foreach($invoices as $invoice)
                            <tr>
                                <td>
                                    @if($invoice->booking_id == '0')
                                        - - - - - -
                                    @else
                                        #{{ $invoice->booking_id }}
                                    @endif

                                <td>#{{ $invoice->id }}</td>
                                <td>
                                    @if($invoice->cleaner != null)
                                        {{ $invoice->cleaner->email }}
                                    @else
                                        - - - - - -
                                    @endif
                                </td>
                                <td>
                                    @if($invoice->customer != null)
                                        {{ $invoice->customer->email }}
                                    @else
                                        - - - - - -
                                    @endif
                                </td>

                                @php ( $amount = sprintf("%.2f", $invoice->amount ))
                                <td>£&nbsp;{{ $amount }}</td>

                                <td>{{ substr($invoice->create_date, 0, 10) }}</td>
                                <td>
                                    @if($invoice->status == '0')
                                        Unpaid
                                    @elseif($invoice->status == '1')
                                        Paid
                                    @elseif($invoice->status == '2')
                                        Canceled
                                    @endif
                                </td>
                                <td class="actions text-center">
                                    <a class="edit-row" href="{{ url('admin/customer/invoices/edit/' . $invoice->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View"><i class="fa fa-print"></i></a>
                                    @if($invoice->receipt_id != '0')
                                        <a href="{{ url('admin/customer/receipts/edit/' . $invoice->receipt_id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Receipt"><i class="fa fa-book"></i></a>
                                    @endif
                                    @if($invoice->credit_id != '0')
                                        <a href="{{ url('admin/customer/credits/edit/' . $invoice->credit_id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Credit Note"><i class="fa fa-credit-card"></i></a>
                                    @endif
                                    <a class="customer-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Customer Details" data-customer = "{{ json_encode($invoice->customer) }}"><i class="fa fa-user"></i></a>
                                    <a class="remove-row" data-url="{{ url('admin/customer/invoices/delete/' . $invoice->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Remove"><i class="fa fa-trash"></i></a>
                                </td>
                                @php ( $sum += (int)$invoice->amount)
                            </tr>
                        @endforeach
                    </tbody>

                    <!-- total amount -->
                    @if(sizeOf($invoices) > 0)
                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>Total</td>
                                @php ( $total = sprintf("%.2f", $sum ))
                                <td>£&nbsp;{{ $total }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
        </section>
        <!-- end: page -->
    </section>

    <!-- delete dialog -->
    <div id="dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Are you sure?</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <p>Are you sure that you want to delete this invoice?</p>
                    </div>
                </div>
            </div>
            <footer class="panel-footer">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button id="dialogConfirm" class="btn btn-primary">Confirm</button>
                        <button id="dialogCancel" class="btn btn-default">Cancel</button>
                    </div>
                </div>
            </footer>
        </section>
    </div>
    <!-- end delete dialog -->

    <!-- customer details dialog -->
    <div id="customer_modal" class="modal-header-color modal-block-primary modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Customer Details</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <address>
                            <p>Name:  <span class="client_name"></span></p>
                            <p>Address:  <span class="client_address"></span></p>
                            <p>Phone:  <span class="client_phone"></span></p>
                            <p>Email:  <span class="client_email"></span></p>
                        </address>
                    </div>
                </div>
            </div>
            <footer class="panel-footer">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button id="dialogClose" class="btn btn-primary">Close</button>
                    </div>
                </div>
            </footer>
        </section>
    </div>
    <!-- end customer details dialog -->

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/invoices.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/invoices.js') }}"></script>
@endsection