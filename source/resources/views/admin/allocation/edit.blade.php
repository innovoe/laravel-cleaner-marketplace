@extends('admin.layouts.app')
@section('title', 'Edit allocation')

@php( $allocate_data = $datas['allocate_data'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Edit allocation</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.allocation.index') }}">
                            <span>Allocation</span>
                        </a>
                    </li>
                    <li><span>Edit allocation</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <div class="row">
            <div class="col-xs-12">
                <section class="panel">
                    <header class="panel-heading">
                        <h2 class="panel-title">Edit Allocation</h2>
                    </header>

                    <form class="form-horizontal" action="{{route('admin.allocation.update')}}" enctype="multipart/form-data" method="post">
                        {{ csrf_field() }}

                        <div class="panel-body">
                            @if (count($errors) > 0)
                                <div class="alert alert-danger">
                                    <strong>Whoops!</strong> There were some problems with your input.
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="title">Name <span class="required">*</span></label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $allocate_data->allocation_name }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label" for="description">Description</label>
                                <div class="col-md-6">
                                    <textarea class="form-control" rows="3" id="description" name="description" >{{ $allocate_data->description }}</textarea>
                                </div>
                            </div>
                            <input type="hidden" name="id" value="{{$allocate_data->id}}">
                        </div>

                        <footer class="panel-footer">
                            <button class="btn btn-primary" type="submit">Update</button>
                            <a class="btn btn-default" href="{{ route('admin.allocation.index') }}">Cancel</a>
                        </footer>
                    </form>

                </section>
            </div>
        </div>
    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-colorpicker/css/bootstrap-colorpicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/dropzone/basic.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/dropzone/dropzone.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-jcrop/css/jquery.Jcrop.min.css') }}" />

    {{--<link rel="stylesheet" href="{{ asset('public/admin/css/views/services.css') }}">--}}
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-colorpicker/js/bootstrap-colorpicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-jcrop/js/jquery.Jcrop.min.js') }}"></script>
@endsection
