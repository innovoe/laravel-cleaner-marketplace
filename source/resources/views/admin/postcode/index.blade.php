@extends('admin.layouts.app')
@section('title', 'PostCode')

{{-- @php ( $area = $datas['area']) --}}

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Gerenal</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>PostCode</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>
        <!-- start discount panel -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Operating PostCode</h2>
            </header>
            <div class="panel-body">

                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="form-horizontal" action="{{route('admin.postcode.store')}}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroupFileAddon01">Upload</span>
                      </div>
                      <div class="custom-file">
                        <input type="file" name="import_file" class="custom-file-input" id="inputGroupFile01"
                          aria-describedby="inputGroupFileAddon01">
                        <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                      </div>
                    </div>

                    <div class="input-group">
                        <button class="btn btn-primary" type="submit">Upload</button>
                        <a class="btn btn-danger" data-toggle="modal" data-target="#empty_postcode" style="margin-left: 10px;">Empty Postcode Data</a>
                    </div>
                </form>
            </div>
        </section>
        <!-- end disocunt panel -->
    </section>

    <!-- start confirm dialog -->
    <div class="modal fade" id="empty_postcode" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close confirm-cancel">&times;</button>
                    <h4 class="modal-title" id="loginDialogLabel">Confirmation</h4>
                </div>
                <form id="frmSignIn" method="post" class="form-horizontal mb-lg">
                    <div class="modal-body">
                        <span>Are you sure you want to remove all post code data?</span>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-default confirm-cancel">Cancel</a>
                        <a class="btn btn-primary confirm-ok" href="{{route('admin.postcode.delete')}}">Confirm</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end confirm dialog -->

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
