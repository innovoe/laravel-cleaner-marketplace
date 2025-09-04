@extends('admin.layouts.app')
@section('title', 'Service-Extra-Addons')

@php( $service = $datas['service'])
@php( $method = $datas['method'])
@php( $addons = $datas['addons'])
@php( $addons_rates = $datas['addons_rates'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Manage Extra Service</h2>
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
            <header class="panel-heading">
                <div class="panel-actions">
                    <a href="{{ url('admin/service-addons/create/' . $method->id)}}" class="btn-action btn btn-primary" id="addNew">Add <i class="fa fa-plus"></i>&nbsp;</a>
                </div>
                <h2 class="panel-title">{{ $method->method_title }}</h2>
            </header>
            <div class="panel-body">

                <div class="form-horizontal panel-group" id="addon-panels">
                    @if(!empty($addons))
                        @foreach($addons as $item)
                            <div class="panel panel-accordion panel-accordion-primary">
                                <div class="panel-heading">
                                    <header class="panel-heading">
                                        <h4 class="panel-title">
                                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#addon-panels" href="#addon_{{ $item->id }}">
                                                {{$item->addon_service_name}}
                                            </a>
                                        </h4>

                                        <div class="panel-close-action">
                                            <a href="#" class="remove-row" data-url="{{ url('admin/service-addons/delete/'.$item->id)}}"><i class="fa fa-remove"></i></a>
                                        </div>
                                    </header>
                                </div>

                                <div id="addon_{{ $item->id }}" class="accordion-body collapse">
                                    <div class="panel-body">
                                        <div class="row">
                                            <input type="hidden" value="{{ $method->id }}" id="method_id">
                                            <input type="hidden" value="{{ $item->id }}" id="addon_service_id">

                                            <!-- service image -->
                                            <div class="col-md-2">
                                                <div class="form-group text-center service-image">
                                                    @if(!empty($item->image))
                                                        <img data-imagename="{{$item->image}}" id="pcaol{{$item->id}}addonimage" src="{{asset('public/admin/img/services/' . $item->image)}}" class="ct-clean-service-addons-image">
                                                    @else
                                                        <img data-imagename="" id="pcaol{{$item->id}}addonimage" src="{{asset('public/admin/img/services/default_service.png')}}" class="ct-clean-service-addons-image">
                                                    @endif

                                                    <input type="hidden" name="image" id="image" value="{{$item->image}}">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload" style=" margin-top: 10px;">
                                                        <div class="input-append">
                                                            <span class="btn btn-default btn-file" style="width: 100px; height: 34px;">
                                                                <span class="fileupload-new">Upload <i class="fa fa-upload"></i></span>
                                                                <input type="file" data-us="pcaol{{$item->id}}" data-id="{{$item->id}}" class="ct-upload-images" id="ct-upload-imagepcaol{{$item->id}}" style="margin-top: 5px;">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- common property -->
                                            <div class="col-md-4">
                                                <h4>Properties</h4>

                                                <!-- addon title -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Addon Title</label>
                                                    <div class="col-md-7">
                                                        <input type="text" class="form-control" placeholder="Addon Title" value = "{{ $item->addon_service_name }}" id="addon_title">
                                                    </div>
                                                </div>

                                                <!-- addon basic price -->
                                                <div class="form-group hidden">
                                                    <label class="col-md-4 control-label">Basic Price</label>
                                                    <div class="col-md-7">
                                                        <div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>
                                                            <div class="input-group">
                                                                <input type="text" class="spinner-input form-control" placeholder="US Dollar" id="basic_price" value = "{{ $item->base_price }}">
                                                                <span class="input-group-addon">£</span>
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
                                                                <option value="0.5" @if($item->times == 0.5) selected @endif>0.5</option>
                                                                <option value="1" @if($item->times == 1) selected @endif>1.0</option>
                                                                <option value="1.5" @if($item->times == 1.5) selected @endif>1.5</option>
                                                                <option value="2" @if($item->times == 2) selected @endif>2.0</option>
                                                                <option value="2.5" @if($item->times == 2.5) selected @endif>2.5</option>
                                                                <option value="3" @if($item->times == 3) selected @endif>3.0</option>
                                                            </select>
                                                            <span class="input-group-addon">hrs</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- max qty -->
                                                <div class="form-group hidden">
                                                    <label class="col-md-4 control-label">Max Qty</label>
                                                    <div class="col-md-7">
                                                        <div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>
                                                            <input type="text" class="spinner-input form-control" placeholder="Max Qty" id="maxqty"  value = "{{ $item->maxqty }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- multiple qty -->
                                                <div class="form-group hidden">
                                                    <label class="col-md-4 control-label">Multiple Qty</label>
                                                    <div class="col-md-7">
                                                        <div class="switch switch-success">
                                                            <input type="checkbox" name="switch" data-plugin-ios-switch @if ($item->multipleqty == "Y") checked @endif id="multiple_qty"/>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- status -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Enable</label>
                                                    <div class="col-md-6">
                                                        <div class="switch switch-success">
                                                            <input type="checkbox" name="switch" data-plugin-ios-switch @if ($item->status == "E") checked @endif id="status"/>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- price rules -->
                                            {{--<div class="col-md-6">--}}
                                                {{--<h4>Price Rules</h4>--}}

                                                {{--<!-- basic price -->--}}
                                                {{--<div class="row form-group">--}}
                                                    {{--<label class="col-md-2 control-label">Base</label>--}}
                                                    {{--<div class="col-md-2">--}}
                                                        {{--<input class="form-control" type="text" disabled value = "1">--}}
                                                    {{--</div>--}}
                                                    {{--<div class="col-md-2">--}}
                                                        {{--<select class="form-control" disabled><option>=</option></select>--}}
                                                    {{--</div>--}}
                                                    {{--<div class="col-md-3">--}}
                                                        {{--<input class="form-control" type="text" disabled value = "{{ $item->base_price }}">--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}

                                                {{--<!-- old prices -->--}}
                                                {{--@if(!empty($addons_rates))--}}
                                                    {{--@foreach($addons_rates as $rate)--}}
                                                        {{--@if($rate->addon_service_id == $item->id)--}}
                                                            {{--<div class="row form-group">--}}
                                                                {{--<label class="col-md-2 control-label">Quantity</label>--}}
                                                                {{--<div class="col-md-2">--}}
                                                                    {{--<div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>--}}
                                                                        {{--<input class="spinner-input form-control" data-msg-required="Please enter the unit." type="text" placeholder="1" value="{{$rate->unit}}" id="unit" required>--}}
                                                                    {{--</div>--}}
                                                                {{--</div>--}}
                                                                {{--<div class="col-md-2">--}}
                                                                    {{--<select class="form-control" id="rules">--}}
                                                                        {{--<option @if($rate->rules == "E") selected @endif>=</option>--}}
                                                                        {{--<option @if($rate->rules == "G") selected @endif>></option>--}}
                                                                    {{--</select>--}}
                                                                {{--</div>--}}
                                                                {{--<div class="col-md-3">--}}
                                                                    {{--<div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>--}}
                                                                        {{--<input class="spinner-input form-control" data-msg-required="Please enter the rate." type="text" placeholder = "Price" value="{{$rate->rate}}" id="rate" required>--}}
                                                                    {{--</div>--}}
                                                                {{--</div>--}}
                                                                {{--<div class="col-md-3">--}}
                                                                    {{--<a href="#" class="btn btn-success update-price" data-rate-id="{{$rate->id}}"><i class="fa fa-refresh"></i></a>--}}
                                                                    {{--<a href="#" class="btn btn-danger remove-price" data-rate-id="{{$rate->id}}"><i class="fa fa-remove"></i></a>--}}
                                                                {{--</div>--}}
                                                            {{--</div>--}}
                                                        {{--@endif--}}
                                                    {{--@endforeach--}}
                                                {{--@endif--}}

                                                {{--<!-- new price -->--}}
                                                {{--<div class="row form-group">--}}
                                                    {{--<label class="col-md-2 control-label">Quantity</label>--}}
                                                    {{--<div class="col-md-2">--}}
                                                        {{--<div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 10000000 }'>--}}
                                                            {{--<input class="spinner-input form-control" type="text" data-msg-required="Please enter the unit." placeholder="1" id="unit" required>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                    {{--<div class="col-md-2">--}}
                                                        {{--<select class="form-control" id="rules">--}}
                                                            {{--<option>=</option>--}}
                                                            {{--<option>></option>--}}
                                                        {{--</select>--}}
                                                    {{--</div>--}}
                                                    {{--<div class="col-md-3">--}}
                                                        {{--<div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 10000000 }'>--}}
                                                            {{--<input class="spinner-input form-control" type="text" data-msg-required="Please enter the rate." placeholder = "Price" id="rate" required>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                    {{--<div class="col-md-3">--}}
                                                        {{--<a href="#" class="btn btn-success new-price" data-addons-id="{{$item->id}}"><i class="fa fa-save"></i></a>--}}
                                                        {{--<a href="#" class="btn btn-success update-price hidden" data-rate-id=""><i class="fa fa-refresh"></i></a>--}}
                                                        {{--<a href="#" class="btn btn-danger remove-price hidden" data-rate-id=""><i class="fa fa-remove"></i></a>--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}

                                            {{--</div>--}}

                                        </div>

                                        <!-- update button -->
                                        <div class="pull-right" style="margin-top: 10px;">
                                            <a href="#" class="btn btn-success update-row" data-url="{{ url('admin/service-addons/edit') }}">Update</a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </section>
        <!-- end: page -->
    </section>

    <!-- dialog for delete service -->
    <div id="dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Are you sure?</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <p>Are you sure that you want to delete this service?</p>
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

    <!-- dialog for crop image -->
    @if(!empty($addons))
        @foreach($addons as $item)
            <div id="ct-image-upload-popuppcaol{{$item->id}}" class="ct-image-upload-popup modal fade" tabindex="-1" role="dialog">
                <div class="vertical-alignment-helper">
                    <div class="modal-dialog modal-md vertical-align-center">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="col-md-12 col-xs-12">
                                    <a data-us="pcaol{{$item->id}}" class="btn btn-success ct_upload_img" data-imageinputid="ct-upload-imagepcaol{{$item->id}}" data-id="{{$item->id}}" >Crop & Save</a>
                                    <button type="button" class="btn btn-default hidemodal" data-dismiss="modal" aria-hidden="true">Cancel</button>
                                </div>
                            </div>
                            <div class="modal-body">
                                <img id="ct-preview-imgpcaol{{$item->id}}" />
                            </div>
                            <div class="modal-footer">
                                <div class="col-md-12 np">
                                    <div class="col-md-4 col-xs-12">
                                        <label class="pull-left">File size</label> <input type="text" class="form-control" id="pcaolfilesize{{$item->id}}" name="filesize" />
                                    </div>
                                    <div class="col-md-4 col-xs-12">
                                        <label class="pull-left">H</label> <input type="text" class="form-control" id="pcaol{{$item->id}}h" name="h" />
                                    </div>
                                    <div class="col-md-4 col-xs-12">
                                        <label class="pull-left">W</label> <input type="text" class="form-control" id="pcaol{{$item->id}}w" name="w" />
                                    </div>
                                    <!-- hidden crop params -->
                                    <input type="hidden" id="upload" name="upload" value="services"/>
                                    <input type="hidden" id="pcaol{{$item->id}}x1" name="x1" />
                                    <input type="hidden" id="pcaol{{$item->id}}y1" name="y1" />
                                    <input type="hidden" id="pcaol{{$item->id}}x2" name="x2" />
                                    <input type="hidden" id="pcaol{{$item->id}}y2" name="y2" />
                                    <input type="hidden" id="pcaol{{$item->id}}id" name="id" value="{{$item->id}}" />
                                    <input id="pcaolctimage{{$item->id}}" type="hidden" name="ctimage" />
                                    <input type="hidden" id="pcaol{{$item->id}}ctimagename" class="pcaolimg" name="ctimagename" value="{{$item->image}}" />
                                    <input type="hidden" id="pcaol{{$item->id}}newname" value="addon_" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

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

<script type="text/javascript">
    var update_price_url = "{{ url('admin/service-addons/update-price') }}";
    var delete_price_url = "{{ url('admin/service-addons/delete-price') }}";
    var insert_price_url = "{{ url('admin/service-addons/insert-price') }}";
</script>