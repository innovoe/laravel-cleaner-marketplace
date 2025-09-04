@extends('admin.layouts.app')
@section('title', 'Potential Customers')

@php( $customers = $datas['customers'])

@section('content')

    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Potential Customers</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Potential Customers</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Manage Customer</h2>
            </header>

            <div class="panel-body">

                <!-- customer table -->
                <table class="table table-bordered table-striped text-center" id="potential_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">#</th>
                            <th class="text-center" width="20%">Email</th>
                            <th class="text-center" width="25%">Address</th>
                            <th class="text-center" width="20%">Service Type</th>
                            <th class="text-center" width="15%">Date</th>
                            <th class="text-center" width="15%">Type</th>
                            <th class="text-center" width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    @php($index = 1)
                    @foreach($customers as $customer)
                        <tr>
                            <td>{{ $index }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>{{ $customer->service_type }}</td>
                            <td>{{ $customer->create_date }}</td>
                            <td>{{ $customer->type==1?"Not Serviced Area":"Booking Lost" }}</td>
                            <td class="actions text-center">
                                <a class="btn btn-danger remove-row" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Delete" data-url="{{ url('admin/customer/potential-delete/' .$customer->id) }}"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        @php($index++)
                    @endforeach

                    </tbody>
                </table>
            </div>
        </section>
        <!-- end page -->

    </section>

    <!-- start dialog -->
    <div id="dialog" class="modal-block mfp-hide">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Are you sure?</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <div class="modal-text">
                        <p>Are you sure that you want to delete customer?</p>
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
    <!-- end dialog -->


@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/summernote/summernote.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/customer.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/summernote/summernote.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/potential.js') }}"></script>
@endsection
