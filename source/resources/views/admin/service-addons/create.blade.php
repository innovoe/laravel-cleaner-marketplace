@extends('admin.layouts.app')
@section('title', 'Service-Extra-Addons')

@php( $service = $datas['service'])
@php( $method = $datas['method'])
@php( $lastrecord = $datas['lastrecord'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Create Extra Service</h2>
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
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form id="create_addon" class="form-horizontal" action="{{ url('admin/service-addons/create') }}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}

                    <div class="panel-group" id="addon-panels">
                        <div class="panel panel-accordion panel-accordion-primary">
                            <div class="panel-heading">
                                <header class="panel-heading">
                                    <h4 class="panel-title">
                                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#addon-panels">
                                            {{ $method->method_title }}
                                        </a>
                                    </h4>
                                </header>
                            </div>

                            <div class="accordion-body collapse in">
                                <div class="panel-body">
                                    <div class="row">
                                        <input type="hidden" value="{{ $service->id }}" id="service_id" name="service_id">
                                        <input type="hidden" value="{{ $method->id }}" id="method_id" name="method_id">

                                        <!-- service image -->
                                        <div class="col-md-4 text-center">
                                            <h5>Extra Service Image</h5>
                                            <div class="form-group text-center service-image">
                                                <img data-imagename="" id="pcaol{{$lastrecord}}addonimage" src="{{asset('public/admin/img/services/default_service.png')}}" class="ct-clean-service-addons-image">
                                                <input type="text" class="hidden" name="image" id="image">
                                                <div class="fileupload fileupload-new" data-provides="fileupload" style=" margin-top: 10px;">
                                                    <div class="input-append">
                                                        <span class="btn btn-default btn-file" style="width: 100px; height: 34px;">
                                                            <span class="fileupload-new">Upload <i class="fa fa-upload"></i></span>
                                                            <input type="file"  data-us="pcaol{{$lastrecord}}" data-id="{{$lastrecord}}" class="ct-upload-images" id="ct-upload-imagepcaol{{$lastrecord}}" style="margin-top: 5px;">
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- common property -->
                                        <div class="col-md-6">

                                            <!-- addon title -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Extra Service Title<span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" placeholder="Extra Service Title" id="addon_service_name" name="addon_service_name" required>
                                                </div>
                                            </div>

                                            <!-- addon basic price -->
                                            <div class="form-group hidden">
                                                <label class="col-md-4 control-label">Basic Price<span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 10000000 }'>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">£</span>
                                                            <input type="text" class="spinner-input form-control" placeholder="US Dollar" id="base_price" name="base_price" value="1">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- addon times -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Cleaning Time</label>
                                                <div class="col-md-7">
                                                    <div class="input-group">
                                                        <select class="form-control" id="times" name="times">
                                                            <option value="0.5">0.5</option>
                                                            <option value="1">1.0</option>
                                                            <option value="1.5">1.5</option>
                                                            <option value="2">2.0</option>
                                                            <option value="2.5">2.5</option>
                                                            <option value="3">3.0</option>
                                                        </select>
                                                        <span class="input-group-addon">hrs</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- max qty -->
                                            <div class="form-group hidden">
                                                <label class="col-md-4 control-label">Max Qty<span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 10000000 }'>
                                                        <input type="text" class="spinner-input form-control" placeholder="Max Qty" id="maxqty" name="maxqty" value="1">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- multiple qty -->
                                            <div class="form-group hidden">
                                                <label class="col-md-4 control-label">Multiple Qty</label>
                                                <div class="col-md-7">
                                                    <div class="switch switch-success">
                                                        <input type="checkbox" data-plugin-ios-switch checked name="multipleqty">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- status -->
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Enable</label>
                                                <div class="col-md-6">
                                                    <div class="switch switch-success">
                                                        <input type="checkbox" data-plugin-ios-switch checked name="status">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- save button -->
                                            <div class="pull-right" style="margin-top: 10px;">
                                                <input type="submit" class="btn btn-success save-row" value="Add & Save">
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

    <!-- dialog for crop image -->
    <div id="ct-image-upload-popuppcaol{{$lastrecord}}" class="ct-image-upload-popup modal fade" tabindex="-1" role="dialog">
        <div class="vertical-alignment-helper">
            <div class="modal-dialog modal-md vertical-align-center">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 col-xs-12">
                            <a data-us="pcaol{{$lastrecord}}" class="btn btn-success ct_upload_img" data-imageinputid="ct-upload-imagepcaol{{$lastrecord}}" data-id="{{$lastrecord}}" >Crop & Save</a>
                            <button type="button" class="btn btn-default hidemodal" data-dismiss="modal" aria-hidden="true">Cancel</button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <img id="ct-preview-imgpcaol{{$lastrecord}}" />
                    </div>
                    <div class="modal-footer">
                        <div class="col-md-12 np">
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">File size</label> <input type="text" class="form-control" id="pcaolfilesize{{$lastrecord}}" name="filesize" />
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">H</label> <input type="text" class="form-control" id="pcaol{{$lastrecord}}h" name="h" />
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">W</label> <input type="text" class="form-control" id="pcaol{{$lastrecord}}w" name="w" />
                            </div>
                            <!-- hidden crop params -->
                            <input type="hidden" id="upload" name="upload" value="services"/>
                            <input type="hidden" id="pcaol{{$lastrecord}}x1" name="x1" />
                            <input type="hidden" id="pcaol{{$lastrecord}}y1" name="y1" />
                            <input type="hidden" id="pcaol{{$lastrecord}}x2" name="x2" />
                            <input type="hidden" id="pcaol{{$lastrecord}}y2" name="y2" />
                            <input type="hidden" id="pcaol{{$lastrecord}}id" name="id" value="{{$lastrecord}}" />
                            <input id="pcaolctimage{{$lastrecord}}" type="hidden" name="ctimage" />
                            <input type="hidden" id="pcaol{{$lastrecord}}ctimagename" class="pcaolimg" name="ctimagename" value="" />
                            <input type="hidden" id="pcaol{{$lastrecord}}newname" value="addon_" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end dialog -->

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/service-addons.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-jcrop/css/jquery.Jcrop.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-fileupload/bootstrap-fileupload.min.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-jcrop/js/jquery.Jcrop.min.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
@endsection

@section('page_js_page')
    <script src="{{ asset('public/admin/js/views/service-addons.js') }}"></script>
    <script src="{{ asset('public/admin/js/cropImage.js') }}"></script>
@endsection