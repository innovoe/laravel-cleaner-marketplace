@extends('admin.layouts.app')

@section('title', 'New Applications')



@php( $cleaners = $datas['applications'])





@section('content')

    <section role="main" class="content-body">

        <header class="page-header">

            <h2>New Applications</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li>

                        <a href="{{ url('admin/dashboard') }}">

                            <i class="fa fa-home"></i>

                        </a>

                    </li>

                    <li><span>New Applications</span></li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start: page -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Applications</h2>

            </header>

            <div class="panel-body">

                <table class="table table-bordered table-striped text-center" id="application_datatable">

                    <thead class="text-center">

                        <tr>

                            <th class="text-center" width="15%">Name</th>

                            <th class="text-center" width="20%">E-Mail</th>

                            <th class="text-center" width="20%">Phone Number</th>

                            <th class="text-center" width="25%">Address</th>

                            <th class="text-center" width="20%">Actions</th>

                        </tr>

                    </thead>

                    <tbody>



                        @foreach($cleaners as $cleaner)

                            <tr>

                                <td>{{ $cleaner->firstname }} {{ $cleaner->surname }}</td>

                                <td>{{ $cleaner->email }}</td>

                                <td>{{ $cleaner->phone }}</td>

                                <td>{{ $cleaner->address }}</td>

                                <td class="text-center actions">

                                    <a class="edit-row btn btn-success" href="{{ url('admin/staffs/view/' . $cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="View"><i class="fa fa-eye"></i></a>

                                    <a class="insert-row btn btn-warning" href="{{ url('admin/staffs/edit/' . $cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Edit"><i class="fa fa-edit"></i></a>

                                    <a class="accept-row btn btn-primary" data-url="{{ url('admin/staffs/accept/' .$cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Convert"><i class="fa fa-exchange"></i></a>

                                    <a class="remove-row btn btn-danger" data-url="{{ url('admin/staffs/delete/' .$cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Delete"><i class="fa fa-trash"></i></a>

                                </td>

                            </tr>

                        @endforeach



                    </tbody>

                </table>

            </div>

        </section>

        <!-- end: page -->

    </section>



    <!-- start delete dialog -->

    <div id="dialog" class="modal-block mfp-hide">

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Are you sure?</h2>

            </header>

            <div class="panel-body">

                <div class="modal-wrapper">

                    <div class="modal-text">

                        <p>Are you sure that you want to delete this application?</p>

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

    <!-- end delete dialog -->



    <!-- start confirm dialog -->

    <div id="confirm_dialog" class="modal-block mfp-hide">

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Confirm</h2>

            </header>

            <div class="panel-body">

                <div class="modal-wrapper">

                    <div class="modal-text">

                        <p>Are you sure you want to convert this application to an employee ?</p>

                    </div>

                </div>

            </div>

            <footer class="panel-footer">

                <div class="row">

                    <div class="col-md-12 text-right">

                        <button id="convertYes" class="btn btn-primary">Yes</button>

                        <button id="convertCancel" class="btn btn-default">Cancel</button>

                    </div>

                </div>

            </footer>

        </section>

    </div>

    <!-- end confirm dialog -->



@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">

@endsection



<!-- Custom JS -->

@section('page_js_vendor')

    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script>

    <script src="{{ asset('public/admin/js/views/applications.js') }}"></script>

@endsection

