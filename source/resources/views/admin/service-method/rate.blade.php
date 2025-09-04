@extends('admin.layouts.app')
@section('title', 'Service-Price-Method')

@php( $service = $datas['service'])
@php( $method = $datas['method'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>{{ $method['method_title'] }}</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/services') }}">
                            <span>Services</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/service-method/' . $service->id) }}">
                            <span>{{ $service->title }}</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <div class="row">
            <div class="col-xs-12">
                <section class="panel">

                    <form class="form-horizontal" action="{{ url('admin/service-method/saveRate') }}" enctype="multipart/form-data" method="post">
                        {{ csrf_field() }}

                        <header class="panel-heading">
                            <h2 class="panel-title">Edit Rate</h2>
                        </header>

                        <div class="panel-body">

                            <input type="hidden" name="id" value="{{ $method['id'] }}">
                            <input type="hidden" name="service_id" value="{{ $service->id }}">

                            <!-- rate per hour -->
                            <div class="form-group">
                                <label class="col-md-5 control-label" for="rate">Rate Per 1 Hour</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="rate" id="rate" value="{{ $method['rate'] }}" required>
                                        <span class="input-group-addon">£</span>
                                    </div>
                                </div>
                            </div>

                            <!-- default times for service -->
                            <div class="form-group">
                                <label class="col-md-5 control-label" for="defaultTimes">Default Hours for Cleaning</label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="defaultTimes" id="defaultTimes" value="{{ $method['defaultTimes'] }}" required>
                                        <span class="input-group-addon">Hrs</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <footer class="panel-footer">
                            <button class="btn btn-primary" type="submit">Save</button>
                            <a class="btn btn-default" href="{{ url('admin/service-method/' . $service->id) }}">Cancel</a>
                        </footer>

                    </form>
                </section>
            </div>
        </div>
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
                        <p>Are you sure that you want to delete this row?</p>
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
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/service-methods.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>

@endsection

@section('page_js_page')
    <script src="{{ asset('public/admin/js/views/service-methods.js') }}"></script>
    <script type="text/javascript">
        var create_url = "{{ url('admin/service-method/create') }}";
        var edit_url = "{{ url('admin/service-method/edit') }}";
    </script>
@endsection

