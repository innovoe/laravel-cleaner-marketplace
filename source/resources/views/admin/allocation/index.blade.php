@extends('admin.layouts.app')
@section('title', 'Allocation List')

@php( $allocationData = $datas['allocation'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>
                Allocation List
            </h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <span>Allocation List</span>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">           
            <header class="panel-heading">
                <div class="panel-actions">
                    <a href="{{route('admin.allocation.create')}}" class="btn-action btn btn-primary">Add &nbsp;<i class="fa fa-plus"></i></a>
                </div>
                <h2 class="panel-title">Manage Allocation</h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped text-center" id="staff_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center">Id</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($allocationData as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td>{{ $data->allocation_name }}</td>
                                <td>{{ $data->description }}</td>
                                <td class="actions text-center">
                                    <a href="{{route('admin.allocation.edit', ['id' => $data->id])}}" class="edit-row btn btn-success" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Edit">
                                        <i class="fa fa-edit" style="color:#fff"></i>
                                    </a>
                                    <a class="remove-row btn btn-danger" href="{{route('admin.allocation.delete', ['id' => $data->id])}}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Remove">
                                        <i class="fa fa-trash" style="color:#fff"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </section>
        <!-- end: page -->
    </section>
@endsection
 
<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/bookings.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
@endsection
