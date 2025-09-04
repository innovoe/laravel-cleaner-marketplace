@extends('admin.layouts.app')
@section('title', 'Cleaner Payslip')

@php( $payslips = $datas['payslips'])
@php( $cleanerId = $datas['cleanerId'])
@php( $cleaner = $datas['cleaner'])
@php( $years = $datas['years'])

@section('content')

    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>{{ $cleaner->firstname }} {{ $cleaner->surname }}</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/staffs') }}">
                            <span>Employee list</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Payslips</h2>
                <div class="panel-actions">

                    <!-- filtering -->
                    <div class="form-group form-horizontal">
                        <label class="col-sm-1 control-label">Year</label>
                        <div class="col-sm-3">
                            <select class="form-control" id="fnYear" style="padding: 5px !important;">
                                @foreach($years as $year)
                                    <option>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <label class="col-sm-2 control-label">Month</label>
                        <div class="col-sm-3">
                            <select class="form-control" id="fnMonth" style="padding: 5px !important;">
                                <option>All</option>
                                <option value="01">Jan</option>
                                <option value="02">Feb</option>
                                <option value="03">Mar</option>
                                <option value="04">Apr</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Jul</option>
                                <option value="08">Aug</option>
                                <option value="09">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <a class="btn btn-warning btn-generate" data-url="{{ url('admin/staffs/payslips/generate/') }}">Generate</a>
                        </div>
                    </div>
                </div>

            </header>

            <div class="panel-body">

                <!-- payslip table -->
                <table class="table table-bordered table-striped text-center" id="payslip_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">Order ID</th>
                            <th class="text-center" width="10%">Invoice ID</th>
                            <th class="text-center" width="20%">Total Hours</th>
                            <th class="text-center" width="15%">Rate</th>
                            <th class="text-center" width="15%">Total Commission</th>
                            <th class="text-center" width="20%">Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>

                    @foreach($payslips as $payslip)
                        <tr>
                            <td>#{{ $payslip->order_id }}</td>
                            <td>#{{ $payslip->invoice_id }}</td>
                            <td>{{ $payslip->total_hours }} Hrs</td>
                            @php ( $rate = sprintf("%.2f", $payslip->rate))
                            <td>{{ $rate }}%</td>
                            @php ( $commission = sprintf("%.2f", $payslip->total_commission))
                            <td>${{ $commission }}</td>
                            <td>{{ $payslip->payment_date }}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </section>
        <!-- end page -->
    </section>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/summernote/summernote.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">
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
    <script src="{{ asset('public/admin/js/views/staff-payslip.js') }}"></script>
@endsection
