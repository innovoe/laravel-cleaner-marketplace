@extends('admin.layouts.app')
@section('title', 'Customers')

@php( $emails = $datas['emails'])
@php( $smses = $datas['smses'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2><i class="fa fa-comments"></i> Messages</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/customer') }}">
                            <span>Customers</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- body -->
        <div class="row">
            <div class="col-md-12">
                <div class="tabs">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#email-tab" data-toggle="tab">Email</a></li>
                        <li><a href="#sms-tab" data-toggle="tab">SMS</a></li>
                    </ul>

                    <div class="tab-content">

                        <!-- emails -->
                        <div id="email-tab" class="tab-pane active">

                            <table class="table table-bordered table-striped text-center" id="email_datatable">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center" width="25%">Customers</th>
                                        <th class="text-center" width="15%">Subject</th>
                                        <th class="text-center" width="30%">Message</th>
                                        <th class="text-center" width="15%">Date</th>
                                        <th class="text-center" width="15%">Attachment</th>
                                    </tr>
                                </thead>
                                <tbody>

                                @foreach($emails as $email)
                                    <tr>
                                        <td>{{ $email->customers }}</td>
                                        <td>{{ $email->cus_sub }}</td>
                                        <td>{{ $email->cus_msg }}</td>
                                        <td>{{ $email->cus_dt }}</td>
                                        <td>
                                            @if(!empty($email->cus_img))
                                                <a target="_blank" class="btn btn-primary" href="{{ asset('public/admin/img/emails/' . $email->cus_img) }}">See Attachment</a>
                                            @else
                                                <a target="_blank" class="btn btn-primary">No Attachment</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                        <!-- end emails -->

                        <!-- smses -->
                        <div id="sms-tab" class="tab-pane">
                            <table class="table table-bordered table-striped text-center" id="sms_datatable">
                                <thead class="text-center">
                                <tr>
                                    <th class="text-center" width="30%">Customers</th>
                                    <th class="text-center" width="40%">Message</th>
                                    <th class="text-center" width="30%">Date</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($smses as $sms)
                                    <tr>
                                        <td>{{ $sms->customers }}</td>
                                        <td>{{ $sms->cus_msg }}</td>
                                        <td>{{ $sms->cus_dt }}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                        <!-- end guest customers -->

                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/customer.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/customer-messages.js') }}"></script>
@endsection
