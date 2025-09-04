@extends('admin.layouts.app')
@section('title', 'Create a Voucher Code')

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Create a Voucher Code</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/voucher/') }}">
                            <span>Voucher Code</span>
                        </a>
                    </li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start create panel -->
        <section class="panel">

            <div class="row">

                <form class="form-horizontal" action="{{ url('admin/voucher/new/') }}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}

                    <!-- Voucher Name -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label text-right">Voucher Code Name <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <input class="form-control" id="name" name="name" required>
                        </div>
                    </div>

                    <!-- Voucher Price -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label text-right">Voucher Code Price <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 999999999999999999999999999 }'>
                                <div class="input-group">
                                    <input type="text" class="spinner-input form-control" id="price" name="price" value="1" required>
                                    <span class="input-group-addon">£</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Mode -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label text-right">Voucher Mode <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <select class="form-control" onchange="updateMode(this)">
                                <option value="0">Percent</option>
                                <option value="1">Hour Rate</option>
                            </select>
                            <input type="hidden" id="voucher_mode" name="voucher_mode" value="0" required>
                        </div>
                    </div>

                    <!-- Voucher Percent Code -->
                    <div class="form-group percent_panel">
                        <label class="col-sm-3 control-label text-right">Discount Percent <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 99 }'>
                                <div class="input-group">
                                    <input type="text" class="spinner-input form-control" id="percent" name="percent" value="10" required>
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Discount Code -->
                    <div class="form-group hourRate_panel hidden">
                        <label class="col-sm-3 control-label text-right">Discount Rate Per Hour <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 999999999999999999999999999 }'>
                                <div class="input-group">
                                    <input type="text" class="spinner-input form-control" id="hourRate" name="hourRate" value="5" required>
                                    <span class="input-group-addon">£</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Times -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label text-right">Times <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 999999999999999999999999999999999 }'>
                                <input type="text" class="spinner-input form-control" id="times" name="times" value="1" required>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Period -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label text-right">Period <span class="required">*</span></label>
                        <div class="col-sm-7">
                            <div class="input-daterange input-group" data-plugin-datepicker>
                                <span class="input-group-addon">&nbsp;&nbsp;<i class="fa fa-calendar"></i>&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnStart" name="fnStart" required>
                                <span class="input-group-addon">&nbsp;&nbsp;to&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnEnd" name="fnEnd" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center">
                        <button class="btn btn-primary submit">Create & Save</button>
                    </div>

                </form>

            </div>

        </section>
        <!-- end create panel -->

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

    <script type="text/javascript">

        function updateMode(selObj)
        {
            $('#voucher_mode').val(selObj.value);

            // switch mode
            if(selObj.value == '0'){

                $('.percent_panel').removeClass('hidden');
                $('.hourRate_panel').addClass('hidden');
                if($('#hourRate').val() == '')
                    $('#hourRate').val('1');

            } else {

                $('.percent_panel').addClass('hidden');
                $('.hourRate_panel').removeClass('hidden');
                if($('#percent').val() == '')
                    $('#percent').val('1');
            }
        }

    </script>

@endsection
