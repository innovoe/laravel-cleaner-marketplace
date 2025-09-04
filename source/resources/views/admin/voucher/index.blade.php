@extends('admin.layouts.app')
@section('title', 'Voucher Codes')

@php ( $codes = $datas['codes'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Voucher Codes</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Settings</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start discount panel -->
        <section class="panel">

            <div class="row" style="margin-right: 0px !important;">
                <a href="{{ url('admin/voucher/create') }}" class="btn btn-primary pull-right">Add New Code</a>
            </div>

            <div class="pricing-table">

                <div class="row">

                    @foreach($codes as $voucher)

                        <div class="col-lg-3 col-sm-6">
                            @if($voucher->voucher_mode == '0')
                                <div class="plan">
                            @else
                                <div class="plan most-popular">
                                    <div class="plan-ribbon-wrapper"><div class="plan-ribbon">Hour Rate</div></div>
                            @endif

                                    <h3>{{ $voucher->name }}<span>£{{ $voucher->price }}</span></h3>
                                    <ul>
                                        @if($voucher->voucher_mode == '0')
                                            <li><b>Discount :&nbsp;&nbsp;</b> {{ $voucher->percent }}%</li>
                                        @else
                                            <li><b>Discount :&nbsp;&nbsp;</b> £{{ $voucher->hourRate }} / Hr</li>
                                        @endif

                                        <li><b>Times :&nbsp;&nbsp; </b>{{ $voucher->times }}</li>
                                        <li>{{ $voucher->fnStart }} ~ {{ $voucher->fnEnd }}</li>
                                    </ul>

                                    <a class="btn btn-primary" href="{{ url('admin/voucher/edit/' . $voucher->id) }}"><i class="fa fa-edit"></i> Update</a>
                                    <a class="btn btn-warning" href="{{ url('admin/voucher/delete/' . $voucher->id) }}"><i class="fa fa-trash"></i> Delete</a>
                                </div>
                        </div>

                    @endforeach

                </div>

            </div>

        </section>
        <!-- end discount panel -->

    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/setting.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.css')}}" />
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-timepicker/bootstrap-timepicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/setting.js') }}"></script>

@endsection
