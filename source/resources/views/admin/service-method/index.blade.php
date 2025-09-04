@extends('admin.layouts.app')
@section('title', 'Service-Price-Method')

@php( $service = $datas['service'])
@php( $methods = $datas['methods'])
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
            </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>


        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <button id="addToTable" class="btn btn-primary" data-createhref="{{ url('admin/service-method/create') }}">Add <i class="fa fa-plus"></i></button>
                </div>
                <h2 class="panel-title">Sub Types</h2>
            </header>
            <div class="panel-body">
                <input type="hidden" value="{{ $service->id }}" id="service_id">
                @if(!empty($methods))
                    <table class="table table-bordered table-striped mb-none" id="method_datatable">
                        <thead>
                            <tr>
                                <th class="text-center" width="10%">No</th>
                                <th class="text-center" width="15%">Method Name</th>
                                <th class="text-center" width="10%">Unit</th>
                                <th class="text-center" width="10%">Rate</th>
                                <th class="text-center" width="15%">Extra Services</th>
                                <th class="text-center" width="20%">Status</th>
                                <th class="text-center" width="20%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($methods as $method)
                                <tr data-item-id="{{ $method->id }}" data-service-id="{{ $method->service_id }}" data-method-id="{{ $method->id }}">
                                    <td class="text-center method-number">{{ $loop->iteration }}</td>
                                    <td class="method-name">
                                        <span class="">{{ $method->method_title }}</span>
                                        <input type="text" class="form-control input-block hidden" value="{{ $method->method_title }}"/>
                                    </td>
                                    <td class="text-center btn-price" >
                                        @if($service->hasType == 1)
                                            <a href="{{ url('admin/service-method/unit-pricing/' . $method->id) }}" class="mb-xs mt-xs mr-xs btn-sm btn-primary" >Units</a>
                                        @endif
                                    </td>
                                    <td class="text-center btn-price" >
                                        <a href="{{ url('admin/service-method/editRate/' . $method->id) }}" class="mb-xs mt-xs mr-xs btn-sm btn-primary" >Rate</a>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ url('admin/service-addons/'.$method->id) }}" class="mb-xs mt-xs mr-xs btn-sm btn-primary">Add-ons</a>
                                    </td>
                                    <td class="text-center method-status">
                                        <div class="switch switch-sm switch-primary">
                                            <input type="checkbox" name="switch" data-plugin-ios-switch @if($method->status == Services::STATUS_ENABLE) checked @endif id="status_on"/>
                                        </div>
                                    </td>
                                    <td class="actions text-center">
                                        <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                        <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                        <a href="#" class="on-default edit-row"><i class="fa fa-edit"></i></a>
                                        <a href="#" class="on-default remove-row" data-url="{{ url('admin/service-method/delete/'.$method->id) }}"><i class="fa fa-trash-o"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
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

