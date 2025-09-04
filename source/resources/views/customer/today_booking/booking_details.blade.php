@extends('customer.layouts.app')
@section('title', 'Help')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">


@endsection

@section('content')

    <div role="main" class="main">

        <!-- header -->
        <section class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li><a href="{{ url('/') }}">Tooday's Booking</a></li>
                            {{--<li><a href="{{ url('/help') }}">Help</a></li>--}}
                            {{--<li class="active">Today's Booking</li>--}}
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h1>Today's Booking</h1>
                    </div>
                </div>
            </div>
        </section>

        <!-- content -->
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <aside class="sidebar" id="sidebar" data-plugin-sticky
                           data-plugin-options='{"minWidth": 991, "containerSelector": ".container", "padding": {"top": 110}}'>

                        @if(isset($booking_details_a_customer))
                            <h4 class="heading-primary">{{$booking_details_a_customer[0]->customer_name}}</h4>
                            <table class="table table-bordered table-striped text-center" id="today_booking_table">
                                <thead class="text-center">
                                <tr>
                                    <th class="text-center" width="12%">Booking Amount</th>
                                    <th class="text-center" width="20%">Date Time</th>
                                    <th class="text-center" width="13%">Status</th>
                                    <th class="text-center" width="20%">Times</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($booking_details_a_customer as $item)
                                    <tr>
                                        <td>{{$item->booking_amount}}</td>
                                        <td>{{$item->booking_date_time}}</td>
                                        <td>{{$item->booking_status}}</td>
                                        <td>{{$item->booking_times}}</td>
                                    </tr>

                                @endforeach
                                </tbody>
                            </table>
                        @endif
                    </aside>
                </div>

            </div>

        </div>

    </div>

@endsection


<div class="modal modal-block-lg fade" id="modal_booking_deatail" tabindex="-1"
     role="dialog" aria-labelledby="label1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title customer-name">Booking Details</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <td>No</td>
                            <td>Booking Status</td>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </div>
</div>





@section('page_js')




    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script>


    <script>

        var oTable = $('#today_booking_table').dataTable();

        {{--$('table').on('click', 'a.edit-row', function () {--}}
        {{--var url = $(this).data('url');--}}
        {{--$.ajax({--}}
        {{--url: url,--}}
        {{--type: 'post',--}}
        {{--dataType: 'json',--}}
        {{--data: {--}}
        {{--_token: '{{csrf_token()}}'--}}
        {{--},--}}
        {{--success: function (data) {--}}
        {{--var modal = $('#modal_booking_deatail');--}}


        {{--console.log(data);--}}

        {{--// modal.find('h2.customer-name').val(data[0].customer_name);--}}

        {{--modal.modal();--}}

        {{--},--}}
        {{--error: function (data) {--}}

        {{--}--}}
        {{--})--}}

        {{--});--}}


    </script>

@endsection