@extends('admin.layouts.app')
@section('title', 'Customer list')

@php( $customers = $datas['customers'])

@section('content')

    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Customer list</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Customer list</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Manage Customer</h2>
                <div class="panel-actions">
                    <a class="btn btn-warning btn-action" style="width: 40px !important;" href="{{ url('admin/bookings/calendar') }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Bookings"><i class="fa fa-calendar"></i></a>
                    <a href="{{ url('admin/customer/messages')}}" style="width: 40px !important;"class="btn-action btn btn-info" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Messages"><i class="fa fa-comments"></i></a>
                    <a href="{{ url('admin/customer/create')}}" style="width: 150px !important;" class="btn-action btn btn-primary">Add New Customer</a>
                    <a href="{{ url('admin/customer/document')}}" style="width: 150px !important;" class="btn-action btn btn-dark">Create a document</a>
                </div>
            </header>

            <div class="panel-body">

                <!-- filter box -->
                <div class="filter_box form-horizontal">
                    <div class="row">
                        <div class="form-group">
                            <label class="control-label col-sm-2" >Select a filter Item</label>
                            <div class="col-sm-2">
                                <select id="filter_item" class="form-control">
                                    <option value="0">ID</option>
                                    <option value="1">Name</option>
                                    <option value="2">Email</option>
                                    <option value="3">Phone</option>
                                    <option value="4">Service Type</option>
                                    <option value="5">Address</option>
                                    <option value="6">Date</option>
                                </select>
                            </div>

                            <div class="col-sm-2 filter_input">
                                <input class="form-control" type="text" id="filter_input">
                            </div>

                            <!-- service type -->
                            <div class="col-sm-2 filter_service hidden">
                                <select id="filterCustomer" class="form-control">
                                    <option>All</option>
                                    <option>Home Cleaning</option>
                                    <option>Business Cleaning</option>
                                </select>
                            </div>

                            <!-- date -->
                            <div class="col-sm-4 filter_date hidden">
                                <div class="form-group">
                                    <div class="col-sm-12 input-daterange input-group" data-plugin-datepicker>
                                        <span class="input-group-addon">&nbsp;<i class="fa fa-calendar"></i>&nbsp;</span>
                                        <input type="text" class="form-control" id="filter_start" name="filter_start">
                                        <span class="input-group-addon">&nbsp;to&nbsp;</span>
                                        <input type="text" class="form-control" id="filter_end" name="filter_end">
                                    </div>
                                </div>
                            </div>

                            <!-- buttons -->
                            <div class="col-sm-3">
                                <a class="btn btn-primary btn-apply" data-customer = "{{ json_encode($customers) }}">Apply</a>
                                <a class="btn btn-danger btn-clear" data-customer = "{{ json_encode($customers) }}">Clear Filter</a>
                            </div>

                        </div>
                    </div>
                </div>
                @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{session('success')}}
                  </div>
                @endif
                <!-- customer table -->
                <table class="table table-bordered table-striped text-center" id="customer_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="5%">ID</th>
                            <th class="text-center" width="10%">Name</th>
                            <th class="text-center" width="15%">Email</th>
                            <th class="text-center" width="10%">Phone</th>
                            <th class="text-center" width="10%">Service Type</th>
                            <th class="text-center" width="20%">Address</th>
                            <th class="text-center" width="15%">Date & Time</th>
                            <th class="text-center" width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    @foreach($customers as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->first_name  .' ' . $customer->last_name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->serviceType }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>{{ $customer->cus_dt }}</td>
                            <td class="actions text-center">
                                <a class="btn btn-primary" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Edit" href="{{ url('admin/customer/update/' . $customer->id) }}"><i class="fa fa-edit"></i></a>
                                <a class="btn btn-success" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Bookings" href="{{ url('admin/customer/bookings/' . $customer->id) }}"><i class="fa fa-tags"></i></a>
                                <a class="btn btn-dark" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Invoices" href="{{ url('admin/customer/invoices/' . $customer->id) }}"><i class="fa fa-send"></i></a>
                                <a class="btn btn-primary" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Receipts" href="{{ url('admin/customer/receipts/' . $customer->id) }}"><i class="fa fa-book"></i></a>
                                <a class="btn btn-warning" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Credit Notes" href="{{ url('admin/customer/credits/' . $customer->id) }}"><i class="fa fa-credit-card"></i></a>
                                <a class="btn btn-danger statement-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Statement" href="{{ url('admin/customer/statements/' .$customer->id) }}"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-info chat-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Send Message" data-id="{{ $customer->id }}" data-email="{{ $customer->email }}"><i class="fa fa-comments"></i></a>
                                <a class="btn btn-danger remove-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Delete" data-url="{{ url('admin/customer/delete/' .$customer->id) }}"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </section>
        <!-- end page -->

    </section>

    <!-- start dialog -->
    <div id="dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Are you sure?</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <p>Are you sure that you want to delete customer?</p>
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
    <!-- end dialog -->

    <!-- chat dialog -->
    <div id="chat_dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Send Message</h2>
                <div class="panel-actions">
                    <button id="chatClose" class="btn btn-danger"><i class="fa fa-times"></i></button>
                </div>
            </header>
            <div class="panel-body">
                <div class="tabs tabs-default">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#email_tab" data-toggle="tab"><i class="fa fa-envelope"></i> Email</a>
                        </li>
                        <li>
                            <a href="#sms_tab" data-toggle="tab"><i class="fa fa-comments"></i> SMS</a>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <!-- start email -->
                        <div id="email_tab" class="tab-pane active">
                            <form class="form-horizontal" id="sendEmail-form" action="{{ url('admin/customer/sendEmail') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">To</label>
                                    <div class="col-sm-9 ">
                                        <input class="form-control" type="email" name="email" id="email" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Subject<span class="required">*</span></label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" name="subject" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Message<span class="required">*</span></label>
                                    <div class="col-md-9">
                                        <textarea name="message" class="summernote" data-plugin-summernote data-plugin-options='{ "height": 150, "codemirror": { "theme": "ambiance" } }'></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Attachment</label>
                                    <div class="col-md-9">
                                        <input class="form-control" name="image" type="file">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-5"></div>
                                    <div class="col-md-5">
                                        <button type="submit" class="btn btn-success" id="btnEmail">Send Email</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- end email -->

                        <!-- start sms -->
                        <div id="sms_tab" class="tab-pane">
                            <form class="form-horizontal" action="{{ url('admin/customer/sendSMS/') }}" enctype="multipart/form-data" method="post">
                                {{ csrf_field() }}

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Message<span class="required">*</span></label>
                                    <div class="col-md-9">
                                        <div class="summernote" data-plugin-summernote data-plugin-options='{ "height": 150, "codemirror": { "theme": "ambiance" } }'></div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-5"></div>
                                    <div class="col-md-5">
                                        <button type="submit" class="btn btn-success" id="btnSMS">Send SMS</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <!-- end sms -->

                    </div>
                </div>
            </div>

        </section>
    </div>
    <!-- end chat dialog -->

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/summernote/summernote.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/customer.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/summernote/summernote.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/customer.js') }}"></script>

    <script type="text/javascript">
        var bookingUrl = "{{ url('admin/customer/bookings/') }}";
        var invoiceUrl = "{{ url('admin/customer/invoices/') }}";
        var receiptUrl = "{{ url('admin/customer/receipts/') }}";
        var creditUrl = "{{ url('admin/customer/credits/') }}";
        var payslipUrl = "{{ url('admin/customer/payslips/') }}";
        var deleteUrl = "{{ url('admin/customer/delete/') }}";
        var stateUrl = "{{ url('admin/customer/statements/') }}";
    </script>

@endsection
