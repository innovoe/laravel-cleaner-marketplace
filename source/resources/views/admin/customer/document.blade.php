@extends('admin.layouts.app')
@section('title', 'Create Document')

@php( $customers = $datas['customers'])
@php( $cleaners = $datas['cleaners'])
@php( $bookings = $datas['bookings'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Create Document</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/customer/') }}">
                            <span>Customer list</span>
                        </a>
                    </li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <div class="tabs tabs-default">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#invoice_tab" data-toggle="tab">Invoice</a></li>
                <li><a href="#receipt_tab" data-toggle="tab">Receipt</a></li>
                <li><a href="#credit_tab" data-toggle="tab">Credit Note</a></li>
            </ul>

            <div class="tab-content">

                <!-- invoice -->
                <div id="invoice_tab" class="tab-pane active">

                    <form method="post" action="{{ url('admin/customer/invoices-create') }}">
                        {{csrf_field()}}

                        <div class="form-horizontal">

                            <input type="text" class="hidden" name="order_id" value="0">

                            <!-- cleaner list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Cleaner</label>
                                <div class="col-md-3">
                                    <select class="form-control" name="staff_id" id="staff_id">
                                        @foreach($cleaners as $cleaner)
                                            <option value="{{ $cleaner->id }}">{{ $cleaner->firstname }} {{ $cleaner->surname }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- customer list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Customer</label>
                                <div class="col-md-3">
                                    <select class="form-control" name="client_id" id="client_id">
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- hours -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Hours <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="hours" class="form-control" required>
                                        <span class="input-group-addon btn-default">Hrs</span>
                                    </div>
                                </div>
                            </div>

                            <!-- amount -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Amount <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="amount" class="form-control" required>
                                        <span class="input-group-addon btn-default">£</span>
                                    </div>
                                </div>
                            </div>

                            <!-- description -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Description <span class="required">*</span></label>
                                <div class="col-md-5">
                                    <textarea type="text" placeholder="Type your comments" name="description" rows="4" class="form-control" required></textarea>
                                </div>
                            </div>

                        </div>

                        <!-- invoice footer -->
                        <footer class="panel-footer">
                            <button class="btn btn-primary col-sm-offset-5" type="submit">Create An Invoice</button>
                        </footer>
                    </form>

                </div>

                <!-- receipt -->
                <div id="receipt_tab" class="tab-pane">

                    <form method="post" action="{{ url('admin/customer/receipts-create') }}">
                        {{csrf_field()}}

                        <div class="form-horizontal">

                            <!-- customer list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Customer</label>
                                <div class="col-md-3">
                                    <select class="form-control" name="rec_customer" id="rec_customer" onchange="changeCustomer()" >
                                        @php( $cIndex = 0 )
                                        @foreach($customers as $customer)
                                            <option value="{{ json_encode($customer->invoices) }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                                            @php( $cIndex++ )
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Invoice list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Invoices for Customer <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select class="form-control" name="rec_invoice" id="rec_invoice" required>
                                        @if(sizeof($customers) > 0)
                                            @php ( $invoices = $customers[0]->invoices )
                                            @foreach($invoices as $invoice)
                                                <option>{{ $invoice->id }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <!-- hours -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Hours <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="cleanTimes" class="form-control" required>
                                        <span class="input-group-addon btn-default">Hrs</span>
                                    </div>
                                </div>
                            </div>

                            <!-- price -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Amount <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="cleanPrice" class="form-control" required>
                                        <span class="input-group-addon btn-default">£</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- receipt footer -->
                        <footer class="panel-footer">
                            <button class="btn btn-primary col-sm-offset-5" type="submit">Create A Receipt</button>
                        </footer>

                    </form>
                </div>

                <!-- credit -->
                <div id="credit_tab" class="tab-pane">

                    <form method="post" action="{{ url('admin/customer/credits-create') }}">
                        {{csrf_field()}}

                        <div class="form-horizontal">

                            <!-- customer list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Customer</label>
                                <div class="col-md-3">
                                    <select class="form-control" name="cre_customer" id="cre_customer" onchange="changeCreditsCustomer()" >
                                        @php( $cIndex = 0 )
                                        @foreach($customers as $customer)
                                            <option value="{{ json_encode($customer->invoices) }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                                            @php( $cIndex++ )
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Invoice list -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Invoices for Customer <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select class="form-control" name="cre_invoice" id="cre_invoice" required>
                                        @if(sizeof($customers) > 0)
                                            @php ( $invoices = $customers[0]->invoices )
                                            @foreach($invoices as $invoice)
                                                <option>{{ $invoice->id }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <!-- price -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Amount <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <input type="text" name="creditPrice" class="form-control" required>
                                        <span class="input-group-addon btn-default">£</span>
                                    </div>
                                </div>
                            </div>

                            <!-- note -->
                            <div class="form-group">
                                <label class="col-md-4 control-label">Credit note <span class="required">*</span></label>
                                <div class="col-md-5">
                                    <textarea type="text" placeholder="Type your note" name="note" rows="4" class="form-control" required></textarea>
                                </div>
                            </div>

                        </div>

                        <!-- credit footer -->
                        <footer class="panel-footer">
                            <button class="btn btn-primary col-sm-offset-5" type="submit">Create A Credit Note</button>
                        </footer>

                    </form>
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
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>

    <script type="text/javascript">

        // update invoice list
        function changeCustomer()
        {
            var strOption = '';
            var selCustomer = JSON.parse($('#rec_customer').val());
            selCustomer.forEach(function(invoice){
                strOption += "<option>" + invoice['id'] + "</option>";
            });

            $('#rec_invoice').html(strOption);
        }

        function changeCreditsCustomer()
        {
            var strOption = '';
            var selCustomer = JSON.parse($('#cre_customer').val());
            selCustomer.forEach(function(invoice){
                strOption += "<option>" + invoice['id'] + "</option>";
            });

            $('#cre_invoice').html(strOption);
        }

    </script>
@endsection
