@extends('admin.layouts.app')
@section('title', 'Earning Details')

@php( $earnings = $datas['earnings'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Earning Details</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/staffs') }}">
                            <span>Cleaners</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">
                    Earning Details
                </h2>
            </header>

            <div class="panel-body">

                <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                    <label class="col-md-2 control-label">Select option to view</label>
                    <div class="col-md-2">
                        <select class="form-control" id="optView" data-url="{{ url('admin/staffs/filter') }}">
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
                        <a class="btn btn-primary btn-apply">Apply</a>
                    </div>
                </div>

                <!-- table -->
                <table class="table table-bordered table-striped text-center" id="service_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">Booking ID</th>
                            <th class="text-center" width="15%">Client Name</th>
                            <th class="text-center" width="15%">Cleaner Name</th>
                            <th class="text-center" width="15%">Service Name</th>
                            <th class="text-center" width="15%">Booking Date</th>
                            <th class="text-center" width="15%">Booking Time</th>
                            <th class="text-center" width="15%">Commission Total</th>
                        </tr>
                    </thead>
                    <tbody>

                    @foreach($earnings as $earning)
                        <tr>
                            <td>#{{ $earning->order_id}}</td>
                            <td>{{ $earning->client_name}}</td>
                            <td>{{ $earning->cleaner_name}}</td>
                            <td>{{ $earning->service_name}}</td>
                            <td>{{ substr($earning->booking_date_time, 0, 10)}}</td>
                            <td>{{ substr($earning->booking_date_time, 11, 5)}}</td>
                            <td>${{ $earning->booking_nettotal}}.00</td>
                        </tr>
                    @endforeach

                    </tbody>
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
                        <p>Are you sure that you want to delete cleaner?</p>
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

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}" />
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/staffs-earning.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
@endsection
