@extends('customer.layouts.app')
@section('title', 'Tickets')
@section('content')

@php($ticketData = $datas['ticketData']);
@php($i = 1);

<div role="main" class="main" xmlns="http://www.w3.org/1999/html">
	<section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Tickets</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        @if(Session::has('flash_message'))
            <div class="alert alert-success">
                {{ Session::get('flash_message') }}
            </div>
        @endif

        <div class="row" id="customer_tickets_parent">
            <div class="col-md-12">
                <div class="row">
                	<div style="margin-bottom:10px;">
                		<a class="btn btn-primary" href="{{url('tickets/add')}}">Add New</a>
                	</div>
            		<div class="panel-group panel-group-lg account-section" id="locations">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a>Submitted Tickets</a>
                                </h4>
                            </div>
                            <div class="accordion-body">
                                <div class="panel-body">

                                    @if(sizeof($ticketData) == 0)
                                        <div class="section-content">
                                            <div class="col-md-12 mt-xs">
                                                <div class="alert alert-info">
                                                    There are currently no submitted tickets.
                                                </div>
                                            </div>
                                        </div>

                                    @else

                                        <div class="table-body">
                                            <table class="table table-bordered table-striped text-center" id="location_datatable">
                                                <thead class="text-center">
                                                    <tr>
                                                        <th class="text-center" width="5%">No</th>
                                                        <th class="text-center" width="25%">Ticket Type</th>
                                                        <th class="text-center" width="25%">Subject</th>
                                                        <th class="text-center" width="10%">Status</th>
                                                        <th class="text-center" width="15%">Submitted On</th>
                                                        <th class="text-center" width="20%">Detail</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach($ticketData AS $ticket)
                                                        <tr>
                                                            <td>{{$i}}</td>
                                                            <td>{{$ticket->ticket_type}}</td>
                                                            <td>{{$ticket->subject}}</td>
                                                            @if($ticket->is_closed == 1)
                                                                <td class="danger"> Closed </td>
                                                            @else
                                                                <td class="info"> Active </td>
                                                            @endif
                                                            </td>
                                                            <td>{{\Carbon\Carbon::parse($ticket->created_at)->format('Y-m-d H:i')}}</td>
                                                            <td>
                                                                <a class="btn btn-success btn-sm" href="{{route('customer.tickets.detail', ['id' => $ticket->chat_id])}}">View Query</a>
                                                                @if($ticket->is_closed == 0)
                                                                    <button class="btn btn-danger btn-sm close-query" data-id="{{$ticket->id}}">Close Query</button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @php($i++)
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>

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
                <input type="hidden" id="close_url" value="{{route('customer.tickets.close')}}">
                <button type="button" class="btn btn-success" id="close_query">Confirm</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

<!-- Custom CSS -->
@section('page_css')

@endsection

<!-- Custom JS -->
@section('page_js')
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