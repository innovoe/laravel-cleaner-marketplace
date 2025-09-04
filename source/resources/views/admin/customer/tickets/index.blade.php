@extends('admin.layouts.app')
@section('title', 'Customer Tickets')

@php( $customerTicketsData = $datas['customerTicketsData']) 

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Customer Tickets</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Customer Tickets</span></li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>


        <!-- start: page -->
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <!--a class="btn btn-success btn-action" style="width: 130px !important;" href="{{ url('admin/customer/receipts-create') }}">Create Receipt</a-->
                </div>
                <h2 class="panel-title">Customer Tickets</h2>
            </header>
            <div class="panel-body">

                <!-- filtering -->
                {{-- <div class="form-group form-horizontal" style="border-bottom: 2px solid #aaa; padding-bottom: 10px !important;">
                    <label class="col-md-2 control-label">Select option to view</label>
                    <div class="col-md-2">
                        <select class="form-control" id = "optView" data-url="{{ url('admin/customer/filter') }}" data-filter="receipt">
                            <option>All</option>
                            <option>Today</option>
                            <option>Yesterday</option>
                            <option>This week</option>
                            <option>This month</option>
                            <option>This year</option>
                            <option>Custom</option>
                        </select>
                    </div>

                    <div class="col-md-4 date-range hidden">
                        <div class="form-group">
                            <div class="input-daterange input-group" data-plugin-datepicker>
                                <span class="input-group-addon">&nbsp;&nbsp;<i class="fa fa-calendar"></i>&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnStart" name="fnStart">
                                <span class="input-group-addon">&nbsp;&nbsp;to&nbsp;&nbsp;</span>
                                <input type="text" class="form-control" id="fnEnd" name="fnEnd">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a class="btn btn-primary btn-apply" data-customer="{{ $customerId }}" data-edit="{{ url('admin/customer/receipts/edit') }}" data-delete="{{ url('admin/customer/receipts/delete')}}" data-invoice="{{ url('admin/customer/invoices/edit')}}">Apply</a>
                    </div>
                </div> --}}
                <div class="table-responsive">
                <table class="table table-bordered table-striped text-center" id="receipts_datatable">
                    <thead class="text-center">
                        <tr>
                            <th class="text-center" width="10%">ID</th>
                            <th class="text-center" width="15%">Customer</th>
                            <th class="text-center" width="15%">Ticket Type</th>
                            <th class="text-center" width="15%">Subject</th>
                            <th class="text-center" width="10%">Status</th>
                            <th class="text-center" width="10%">Message Status</th>
                            <th class="text-center" width="10%">Submitted On</th>
                            <th class="text-center" width="15%">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($customerTicketsData as $ticket)
                            <tr>
                                <td>#{{ $ticket['id'] }}</td>
                                <td> {{ $ticket['customer_name'] }} </td>
                                <td> {{ $ticket['ticket_type'] }} </td>
                                <td> {{ $ticket['subject'] }} </td>
                                <td>
                                    @if($ticket['is_closed'] == 1)
                                        Closed
                                    @else
                                        Active
                                    @endif
                                </td>

                                <td>
                                    @if($ticket['msg_read'] == 1)
                                        Read
                                    @else
                                        Unread
                                    @endif
                                </td>
                                
                                <td>{{\Carbon\Carbon::parse($ticket['created_at'])->format('Y-m-d H:i')}}</td>

                                <td class="actions">

                                    <a class="btn btn-info view-cleaner-note" data-plugin-tooltip="" data-toggle="tooltip" data-placement="top" data-original-title="View Query"href="{{ route('admin.customer.tickets.detail', ['chatid' => $ticket['chat_id'], 'id' => $ticket['id'] ] ) }}">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @if($ticket['is_closed'] == 0)
                                        <a class="btn btn-danger close-query" data-plugin-tooltip="" data-toggle="tooltip" data-placement="top" data-original-title="Close Query" href="javascript:void(0);" data-id="{{$ticket['id']}}">
                                            <i class="fa fa-remove"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </section>
        <!-- end: page -->
    </section>


    <div class="modal fade in" id="modal_close_query" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="form-group"> Are you sure you want to close this query ?</div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="close_url" value="{{route('admin.customer.tickets.close')}}">
                    <button type="button" class="btn btn-success" id="close_query">Confirm</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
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
    {{-- <link rel="stylesheet" href="{{ asset('public/admin/css/views/invoices.css') }}"> --}}
    <style type="text/css">
      body .btn-info, body .btn-danger{color:#fff !important ; text-shadow:0 -1px 0 rgba(0, 0, 0, 0.25);}
    </style>
@endsection

            <!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            jQuery('.close-query').click(function(event) {
                var queryId   = $(this).attr('data-id');
                var close_url = $('#close_url').val();
                $('#modal_close_query').modal('show');

                $('#close_query').click(function(event) {
                    window.location.href = close_url+'/'+queryId;
                });
            });
        });
    </script>
@endsection