@extends('admin.layouts.app')
@section('title', 'Settings')

@php ( $userDetail = $datas['userDetail'])

@section('content')

    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Password Management</h2>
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
        @if (\Session::has('success'))
            <div class="alert alert-success">
                <div class="alert alert-success alert-dismissible">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  {!! \Session::get('success') !!}
                </div>
            </div>
        @endif
        <form class="form-horizontal" method="post" id="update-password-form" action="{{ route('update.password') }}">
            {!! Form::token() !!}
            <!-- start admin panel -->
            <section class="panel">
                <header class="panel-heading">
                    <h2 class="panel-title">Password Management</h2>
                </header>

                <div class="panel-body">

                    <!-- admin email -->
                    <div class="form-group">
                        <label class="col-md-4 control-label">Administrator Password</label>
                        <div class="col-md-5">
                            <div class="input-group mb-md">
                                <input type="Password" class="form-control" name="password" id="adminpassword" value="123456789">
                                <span id="pwdError" class="pwdError" style="display: none;">Password and confirme password not matched.</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Confirm Password</label>
                        <div class="col-md-5">
                            <div class="input-group mb-md">
                                <input type="password" class="form-control" name="cpassword" id="cadminpassword" value="1234567890">
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="userId" value="{{$userDetail->id}}">
                </div>

            </section>
            <!-- end administrator panel -->
        </form>
        <footer class="panel-footer">
            <div class="row">
                <div class="col-md-12 text-center">
                    <button id="updatePassword" class="btn btn-primary">Save Settings</button>
                </div>
            </div>
        </footer>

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
        jQuery(document).ready(function($) {
            $('#updatePassword').click(function(event) {
                var password  = $('#adminpassword').val();
                var cpassword = $('#cadminpassword').val();

                if(password == cpassword){
                    $('#pwdError').css('display', 'none');
                    $('#update-password-form').submit();
                }else{
                    $('#pwdError').css({
                        display: 'block',
                        color: 'red'
                    });
                }
            });
        });
    </script>
@endsection
