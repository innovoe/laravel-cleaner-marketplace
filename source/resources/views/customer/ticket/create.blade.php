@extends('customer.layouts.app')
@section('title', 'My Account')
@section('content')

@php ( $customerId = $datas['customerId'] )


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
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="row" id="customer_tickets_parent">
            <div class="col-md-12">
                <div class="row">
            		<div class="panel-group panel-group-lg account-section" id="locations">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a>Add New Ticket</a>
                                </h4>
                            </div>
                            <div class="accordion-body">
                                <div class="panel-body">
                                    <form action="{{url('tickets/add/new')}}" method="post">
                                        
                                        <div class="form-group row">
                                            <label for="tickettype" class="col-sm-2 col-form-label">Ticket Type</label>
                                            <div class="col-sm-10">
                                              <select class="form-control" name="ticket_type" id="exampleFormControlSelect1">
                                                  <option value="Accounts and Billing">Accounts and Billing</option>
                                                  <option value="Cleaner Query">Cleaner Query</option>
                                                  <option value="Technical Website Query">Technical Website Query</option>
                                                  <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="subject" class="col-sm-2 col-form-label">Subject</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="subject" id="subject"> 
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="query" class="col-sm-2 col-form-label">Query</label>
                                            <div class="col-sm-10">
                                                <textarea class="form-control" name="query_desc" id="query" rows="10"> </textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="query" class="col-sm-2 col-form-label"></label>
                                            <div class="col-sm-10">
                                                <input type="hidden" name="customer_id" value="{{$customerId}}">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <button type="submit" class="btn btn-primary mb-2">Submit</button>
                                                <a class="btn btn-default mb-2" href="{{route('customer.profile.index', ['id' => 8])}}">Cancel</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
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

@endsection