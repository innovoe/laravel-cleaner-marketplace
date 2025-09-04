@extends('admin.layouts.app')
@section('title', 'Statement')

@php( $statements = $datas['statements'])
@php( $customer = $datas['customer'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Statements</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/customer/') }}">
                            <span>Customer list</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Manage Statement</h2>
                <div class="panel-actions">
                    @if(sizeof($statements) > 0)
                        <a class="btn btn-action btn-primary" href="{{ url('admin/customer/statements/edit/' . $customer->id) }}"><i class="fa fa-print"> View</i></a>
                    @endif
                </div>
            </header>

            <div class="panel-body">
                <div class="statements" >

                    <!-- filtering -->
                    <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                        <label class="col-md-2 control-label">Select option to view</label>
                        <div class="col-md-2">
                            <select class="form-control" id = "optView" data-url="{{ url('admin/customer/statements/filter') }}">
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
                            <a class="btn btn-primary btn-apply" data-customer="{{ $customer->id }}">Apply</a>
                        </div>
                    </div>

                    <!-- statement table -->
                    <table class="table table-bordered table-striped text-center" id="statement_datatable">
                        <thead class="text-center">
                            <tr>
                                <th class="text-center" width="10%">#</th>
                                <th class="text-center" width="15%">Invoice ID</th>
                                <th class="text-center" width="20%">Payment Method</th>
                                <th class="text-center" width="15%">Total</th>
                                <th class="text-center" width="25%">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php( $rowIndex = 1)
                            @foreach($statements as $statement)
                                <tr>
                                    <td class="text-center">{{ $rowIndex }}</td>

                                    @if($statement['invoice'] != null)
                                        <td class="text-center">#{{ $statement['invoice']->id }}</td>
                                    @else
                                        <td class="text-center">- - - - - - -</td>
                                    @endif

                                    @if($statement['payslip'] != null)
                                        <td class="text-center">{{ $statement['payslip']->payment_method }}</td>
                                        <td class="text-center">${{ $statement['payslip']->net_amount}}</td>
                                        <td class="text-center">{{ $statement['payslip']->payment_date }}</td>
                                    @else
                                        <td class="text-center">- - - - - - -</td>
                                        <td class="text-center">- - - - - - -</td>
                                        <td class="text-center">- - - - - - -</td>
                                    @endif
                                </tr>
                                @php( $rowIndex++)
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </section>
        <!-- end: page -->

    </section>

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
    <script src="{{ asset('public/admin/js/views/customer-statement.js') }}"></script>
@endsection