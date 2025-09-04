@extends('admin.layouts.app')
@section('title', 'Service-Price-Method')

@php( $service = $datas['service'])
@php( $method = $datas['method'])
@php( $lastrecord = $datas['lastrecord'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>{{ $service->title }} - {{ $method->method_title }}</h2>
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

        <!-- panels for addon services -->
        <section class="panel">
            <div class="panel-body">

                <form id="create_addon" class="form-horizontal" action="{{ url('admin/service-method/unit-pricing/create') }}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}

                    <div class="panel-group" id="unit-panels">
                        <div class="panel panel-accordion panel-accordion-primary">
                            <div class="panel-heading">
                                <header class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#unit-panels">
                                            Create a Unit Method
                                        </a>
                                    </h4>
                                </header>
                            </div>

                            <div class="accordion-body collapse in">
                                <div class="panel-body">
                                    <div class="row">
                                        <input type="hidden" value="{{ $service->id }}" id="services_id" name="services_id">
                                        <input type="hidden" value="{{ $method->id }}" id="methods_id" name="methods_id">


                                        <!-- common property -->
                                        <div class="col-md-12">

                                            <!-- unit title -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Unit Name</label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" id="units_title" name="units_title" required>
                                                </div>
                                            </div>

                                            <!-- times for cleaning -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Cleaning Time</label>
                                                <div class="col-md-4">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder="1.0" name="times" required>
                                                        <span class="input-group-addon">Hrs</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- max limit -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Max Limit</label>
                                                <div class="col-md-4">
                                                    <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 10000000 }'>
                                                        <input type="text" class="spinner-input form-control" id="maxlimit" name="maxlimit" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- save button -->
                                            <div class="form-group">
                                                <div class="col-md-5"></div>
                                                <div class="col-md-3">
                                                    <input type="submit" class="btn btn-success save-row" value="Add & Save">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </section>
    </section>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/service-method.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
@endsection
