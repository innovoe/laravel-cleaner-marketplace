@extends('admin.layouts.app')

@if($datas['is_create'])

    @php( $title = 'Create' )

    @php( $method_url = url('admin/services/create') )

@else

    @php($title='Edit')

    @php( $model = $datas['model'])

    @php( $method_url = url('admin/services/edit/'.$model->id) )

@endif



@section('title', 'Service-'.$title)



@section('content')

    <section role="main" class="content-body">

        <header class="page-header">

            <h2>{{ $title }} Service</h2>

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

                    <li><span>{{ $title }}</span></li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <div class="row">

            <div class="col-xs-12">

                <section class="panel">

                    <header class="panel-heading">

                        <h2 class="panel-title">{{ $model->title }}</h2>

                    </header>



                    <form class="form-horizontal" action="{{ $method_url }}" enctype="multipart/form-data" method="post">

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



                            <div class="col-md-3 upload-image">

                                <div class="mt-lg text-center">

                                    @if(is_file(base_path(). '/..'.Services::SERVICE_IMG_PATH.$model->image))

                                        @php($image_file = asset('/public/customer/img/services/'. $model->image))

                                    @else

                                        @php($image_file = asset('/public/customer/img/services/default_service.png'))

                                    @endif

                                    <img class="img-circle" src=" {{ $image_file }}" style="width: 170px;">

                                    <span class="remove-img hidden"><i class="fa fa-trash-o"></i></span>

                                </div>

                                <div class="mt-md btn-upload text-center hidden">

                                    <span><i class="fa fa-upload"></i> <strong>Upload Picture</strong></span>

                                </div>

                            </div>



                            <div class="col-md-9">

                                <div class="form-group">

                                    <label class="col-sm-2 control-label" for="title">Name <span class="required">*</span></label>

                                    <div class="col-md-6">

                                        <input type="text" class="form-control" id="title" name="title" value="{{ $model->title }}">

                                    </div>

                                </div>



                                <div class="form-group">

                                    <label class="col-md-2 control-label" for="color">Color Tag</label>

                                    <div class="col-md-7">

                                        <div class="input-group color" data-plugin-colorpicker>

                                            <span class="input-group-addon"><i></i></span>

                                            <input type="text" class="form-control" name="color" id="color" value="{{ $model->color }}">

                                        </div>

                                    </div>

                                </div>



                                <div class="form-group">

                                    <label class="col-md-2 control-label" for="description">Description</label>

                                    <div class="col-md-7">

                                        <textarea class="form-control" rows="3" id="description" name="description" >{{ $model->description }}</textarea>

                                    </div>

                                </div>

                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="area">Area</label>
                                    <div class="col-md-7">
                                        <select class="form-control" id="area" name="aid">
                                            <option value=""></option>
                                            @foreach($datas['area'] as $key => $area)
                                                <option value="{{$key}}" {{ ( $key == $model->aid) ? 'selected' : '' }}>
                                                    {{$area}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>



                                <div class="form-group">

                                    <label class="col-md-2 control-label" for="image">Image</label>

                                    <div class="col-md-7">

                                        <input type="file" name="image" id="image">

                                    </div>

                                </div>

                                <div class="form-group">

                                    <label class="col-md-2 control-label" for="image">Status</label>

                                    <div class="col-md-7">

                                        <div class="switch switch-sm switch-primary">

                                            <input type="checkbox" name="status" name="status" data-plugin-ios-switch {{ $model->status == Services::STATUS_ENABLE ? "checked" : "" }}/>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <footer class="panel-footer">

                            <button class="btn btn-primary" type="submit">Update</button>

                            <a class="btn btn-default" href="{{ url('admin/services') }}">Cancel</a>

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



    <link rel="stylesheet" href="{{ asset('public/admin/css/views/services.css') }}">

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



@section('page_js_page')

    <script src="{{ asset('public/admin/js/views/services-form.js') }}"></script>

@endsection