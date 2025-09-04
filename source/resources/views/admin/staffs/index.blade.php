@extends('admin.layouts.app')
@section('title', 'Employee List')

@php( $cleaners = $datas['cleaners'])


@section('content')
    <section role="main" class="content-body">

        <header class="page-header">
            <h2>Employee List</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Employee List</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade in">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>{{session('success')}}!</strong>
                </div>
            @endif
            @if(session('failed'))
                <div class="alert alert-dark alert-dismissible fade in">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>{{session('failed')}}!</strong>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <header class="panel-heading">
                <div class="panel-actions">

                    <!-- filter cleaner -->
                    <span>Employee</span>
                    <select id="filterCleaner">
                        <option>All</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>

                    <a class="btn btn-warning btn-action" style="width: 40px !important;" href="{{ url('admin/bookings/calendar') }}"><i class="fa fa-calendar"></i></a>
                </div>

                <h2 class="panel-title">Manage Employee</h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped text-center" id="staff_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="12%">Name</th>
                            <th class="text-center" width="20%">Email</th>
                            <th class="text-center" width="13%">Phone number</th>
                            <th class="text-center" width="20%">Address</th>
                            <th class="text-center" width="7%">Review</th>
                            <th class="text-center" width="8%">Status</th>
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
                                <td>{{ $cleaner->review }}</td>
                                <td>
                                    @if($cleaner->enable_booking == 'Y')
                                        Enable
                                    @else
                                        Disable
                                    @endif
                                </td>
                                <td class="actions text-center">
                                    <a href="{{ url('admin/staffs/edit/' . $cleaner->id) }}" class="edit-row btn btn-success" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Edit"><i class="fa fa-edit"></i></a>
                                    <a href="{{ url('admin/staffs/bookings/' . $cleaner->id) }}" class="booking-row btn btn-primary" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Bookings"><i class="fa fa-tags"></i></a>
                                    <a href="{{ url('admin/staffs/payslips/' . $cleaner->id) }}" class="payslip-row btn btn-warning" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Payslip">£</a>
                                    <a class="changePassword-row btn btn-info" data-url="{{ url('admin/staffs/change_password/' .$cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Change Password"><i class="fa fa-lock"></i></a>
                                    <a class="remove-row btn btn-danger" data-url="{{ url('admin/staffs/delete/' .$cleaner->id) }}" data-plugin-tooltip data-toggle="tooltip" data-placement="top" data-original-title="Remove"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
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
                        <p>Are you sure that you want to delete cleaner?</p>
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



    <div class="modal fade" id="modal1" tabindex="-1"
         role="dialog" aria-labelledby="label1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <section class="panel">
                <header class="panel-heading">
                    <h2 class="panel-title">Are you sure that you want to change cleaner's password?</h2>
                </header>
                <div class="panel-body">
                    <div class="modal-wrapper">
                        <form id="changePassword-form" action="{{url('profile-changePassword')}}" method="post">
                            {{csrf_field()}}

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="new_password">New Password <span class="required">*</span></label>
                                <div class="col-md-7">
                                    <input type="password" class="form-control" id="new_password" name="new_password" value="">
                                </div>
                            </div>

                            <div class="row">
                                    <div class="col-md-10 text-right">
                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                    </div>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>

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
    <script src="{{ asset('public/admin/js/views/staffs.js') }}"></script>

    <script>



        $('body').on( 'click', 'a.changePassword-row', function () {
            var change_password_url = $(this).data('url');
            $('#modal1 form').attr('action', change_password_url);


            $('#modal1').modal('show');



        })
        $('#changePassword-form').validate({
            rules:{
                new_password: {
                    required: true,
                    minlength:6,
                    maxlength:15,
                }
            }
        }); //valdate end
    </script>
@endsection
