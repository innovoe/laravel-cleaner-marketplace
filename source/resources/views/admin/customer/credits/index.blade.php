@extends('admin.layouts.app')
@section('title', 'Credit Notes')

@php( $customerId = $datas['customerId'])
@php( $credits = $datas['credits'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Credit Notes</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Credit Notes</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>


        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <!--a class="btn btn-success btn-action" style="width: 170px !important;" href="{{ url('admin/customer/credits-create') }}">Create Credit Note</a-->
                </div>
                <h2 class="panel-title">Manage Credit Notes</h2>
            </header>
            <div class="panel-body">

                <!-- filtering -->
                <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                    <label class="col-md-2 control-label">Select option to view</label>
                    <div class="col-md-2">
                        <select class="form-control" id = "optView" data-url="{{ url('admin/customer/filter') }}" data-filter="credit">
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
                        <a class="btn btn-primary btn-apply" data-customer="{{ $customerId }}" data-edit="{{ url('admin/customer/credits/edit') }}" data-delete="{{ url('admin/customer/receipts/delete')}}" data-invoice="{{ url('admin/customer/invoices/edit')}}">Apply</a>
                    </div>
                </div>

                <table class="table table-bordered table-striped text-center" id="credits_datatable">
                    <thead class="text-center">
                    <tr>
                        <th class="text-center" width="10%">ID</th>
                        <th class="text-center" width="10%">Invoice ID</th>
                        <th class="text-center" width="15%">Customer</th>
                        <th class="text-center" width="20%">Note</th>
                        <th class="text-center" width="10%">Amount</th>
                        <th class="text-center" width="10%">Date</th>
                        <th class="text-center" width="15%">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                        @php( $sum = 0)
                        @foreach($credits as $credit)
                            <tr>
                                <td>#{{ $credit->id }}</td>
                                <td>
                                    @if($credit->invoice_id != '0')
                                        #{{ $credit->invoice_id }}
                                    @else
                                        - - - - - - -
                                    @endif
                                </td>
                                <td>
                                    @if($credit->customer != null)
                                        {{ $credit->customer->email }}
                                    @else
                                        - - - - - - -
                                    @endif
                                </td>
                                <td data-html="true">{{ $credit->note }}</td>
                                <td>${{ $credit->price }}</td>
                                <td>{{ substr($credit->create_date, 0 ,10) }}</td>
                                <td class="actions text-center">
                                    <a class="edit-row" href="{{ url('admin/customer/credits/edit/' . $credit->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View"><i class="fa fa-print"></i></a>
                                    <a class="customer-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Customer Detail" data-customer = "{{ json_encode($credit->customer) }}"><i class="fa fa-user"></i></a>
                                    <a class="remove-row" data-url="{{ url('admin/customer/credits/delete/' . $credit->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Remove"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                            @php($sum += (int)$credit->price)
                        @endforeach
                    </tbody>

                    @if(sizeOf($credits) > 0)
                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>Total</td>
                                <td>${{ $sum }}</td>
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

    <div id="dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Are you sure?</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <p>Are you sure that you want to delete this note?</p>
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
            <footer class="panel-footer ">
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
    <script src="{{ asset('public/admin/js/views/credits.js') }}"></script>
@endsection