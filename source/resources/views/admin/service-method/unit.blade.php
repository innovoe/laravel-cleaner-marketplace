@extends('admin.layouts.app')
@section('title', 'Service-Price-Method')

@php( $service = $datas['service'])
@php( $method = $datas['method'])
@php( $units = $datas['units'])
@php( $rates = $datas['rates'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>{{ $service->title }}</h2>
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


        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <a class="btn btn-primary btn-action" href="{{ url('admin/service-method/unit-pricing/create/' . $method->id) }}">Add <i class="fa fa-plus"></i></a>
                </div>
                <h2 class="panel-title">{{ $method->method_title }}</h2>
            </header>
            <div class="panel-body">
                <input type="hidden" value="{{ $service->id }}" id="service_id">

                <div class="form-horizontal panel-group" id="unit-panels">

                    @if(!empty($units))
                        @foreach($units as $unit)
                            <div class="panel panel-accordion panel-accordion-primary">

                                <!-- start heading -->
                                <div class="panel-heading">
                                    <header class="panel-heading">
                                        <h4 class="panel-title">
                                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#unit-panels" href="#unit_{{ $unit->id }}">
                                                {{$unit->units_title}}
                                            </a>
                                        </h4>

                                        <div class="panel-close-action">
                                            <a href="#" class="remove-row" data-method-id="{{$unit->id}}" data-url="{{ url('admin/service-method/unit-pricing/delete/' . $unit->id) }}"><i class="fa fa-remove"></i></a>
                                        </div>
                                    </header>
                                </div>
                                <!-- end heading -->

                                <!-- start body -->
                                <div id="unit_{{ $unit->id }}" class="accordion-body collapse">
                                    <div class="panel-body">
                                        <div class="row">
                                            <input type="hidden" value="{{ $service->id }}" id="service_id">
                                            <input type="hidden" value="{{ $unit->id }}" id="unit_id">

                                            <!-- common property -->
                                            <div class="col-md-6">
                                                <h4>Properties</h4>

                                                <!-- unit title -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Unit Title</label>
                                                    <div class="col-md-7">
                                                        <input type="text" class="form-control" placeholder="Unit Title" value = "{{ $unit->units_title }}" id="units_title">
                                                    </div>
                                                </div>

                                                <!-- unit basic price -->
                                                <div class="form-group hidden">
                                                    <label class="col-md-4 control-label">Base Price</label>
                                                    <div class="col-md-7">
                                                        <div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>
                                                            <div class="input-group">
                                                                <span class="input-group-addon">£</span>
                                                                <input type="text" class="spinner-input form-control" placeholder="US Dollar" id="basic_price" value = "{{ $unit->base_price }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- times -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Cleaning Time</label>
                                                    <div class="col-md-5">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" placeholder="1.0" name="times" id="times" value = "{{ $unit->times }}">
                                                            <span class="input-group-addon">Hrs</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- max limit -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Max Limit</label>
                                                    <div class="col-md-5">
                                                        <div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>
                                                            <input type="text" class="spinner-input form-control" placeholder="Max Limit" id="maxlimit"  value = "{{ $unit->maxlimit }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- half section -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Half Section</label>
                                                    <div class="col-md-7">
                                                        <div class="switch switch-success">
                                                            <input type="checkbox" name="switch" data-plugin-ios-switch @if ($unit->half_section == "E") checked @endif id="half_section"/>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- status -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Enable</label>
                                                    <div class="col-md-6">
                                                        <div class="switch switch-success">
                                                            <input type="checkbox" name="switch" data-plugin-ios-switch @if ($unit->status == "E") checked @endif id="status"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- common rules -->
                                            {{--<div class="col-md-6">--}}
                                                {{--<h4>Service Unit price rules</h4>--}}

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
                                                        {{--<input class="form-control" type="text" disabled value = "{{ $unit->base_price }}">--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}

                                                {{--<!-- old prices -->--}}
                                                {{--@if(!empty($rates))--}}
                                                    {{--@foreach($rates as $rate)--}}
                                                        {{--@if($rate->units_id == $unit->id)--}}
                                                            {{--<div class="row form-group">--}}
                                                                {{--<label class="col-md-2 control-label">Quantity</label>--}}
                                                                {{--<div class="col-md-2">--}}
                                                                    {{--<div data-plugin-spinner data-plugin-options='{ "value":1, "min": 1, "max": 10000000 }'>--}}
                                                                        {{--<input class="spinner-input form-control" data-msg-required="Please enter the unit." type="text" placeholder="1" value="{{$rate->units}}" id="unit" required>--}}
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
                                                                        {{--<input class="spinner-input form-control" data-msg-required="Please enter the rate." type="text" placeholder = "Price" value="{{$rate->rates}}" id="rate" required>--}}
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
                                                        {{--<a href="#" class="btn btn-success new-price" data-unit-id="{{$unit->id}}"><i class="fa fa-save"></i></a>--}}
                                                        {{--<a href="#" class="btn btn-success update-price hidden" data-rate-id=""><i class="fa fa-refresh"></i></a>--}}
                                                        {{--<a href="#" class="btn btn-danger remove-price hidden" data-rate-id=""><i class="fa fa-remove"></i></a>--}}
                                                    {{--</div>--}}
                                                {{--</div>--}}
                                            {{--</div>--}}
                                        </div>

                                        <!-- update button -->
                                        <div class="pull-right" style="margin-top: 10px;">
                                            <a href="#" class="btn btn-success update-row" data-unit-id="{{$unit->id}}" data-url="{{ url('admin/service-method/unit-pricing/edit') }}">Update</a>
                                        </div>

                                    </div>
                                </div>
                                <!-- end body -->

                            </div>

                        @endforeach
                    @endif
                </div>

            </div>
        </section>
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
                        <p>Are you sure that you want to delete this method?</p>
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
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>

@endsection

@section('page_js_page')
    <script src="{{ asset('public/admin/js/views/service-methods-unit.js') }}"></script>

    <script type="text/javascript">
        var insert_price_url = "{{ url('admin/service-method/unit-pricing/insert-price') }}";
        var update_price_url = "{{ url('admin/service-method/unit-pricing/update-price') }}";
        var delete_price_url = "{{ url('admin/service-method/unit-pricing/delete-price')}}";
    </script>
@endsection
