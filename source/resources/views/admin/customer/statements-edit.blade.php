@extends('admin.layouts.app')
@section('title', 'Statement')

@php( $statements = $datas['statements'])
@php( $customer = $datas['customer'])
@php( $balance = $datas['balance'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>View</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/customer/statements/' . $customer->id) }}">
                            <span>Statements</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <div class="panel-body">
                <div class="statements" >

                    <!-- header -->
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md mb-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">Customer &nbsp;&nbsp;#{{ $customer->id }}</h2>
                                <address class="ib mr-xlg">
                                    <br/>
                                    Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $customer->first_name }} {{ $customer->last_name }}
                                    <br/>
                                    Email: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $customer->email }}
                                    <br/>
                                    Address: &nbsp;{{ $customer->address }}
                                    <br/>
                                    Phone: &nbsp;&nbsp;&nbsp;{{ $customer->phone }}
                                </address>
                            </div>
                        </div>
                    </header>

                    <!-- Payments -->
                    <h4 class="mt-none mb-sm text-dark text-weight-bold">Payments</h4>
                    <div class="table-responsive">
                        <table class="table invoice-items">
                            <thead>
                            <tr class="h4 text-dark">
                                <th class="text-center text-weight-semibold" width="10%">#</th>
                                <th class="text-center text-weight-semibold" width="25%">Invoice ID</th>
                                <th class="text-center text-weight-semibold" width="20%">Payment Method</th>
                                <th class="text-center text-weight-semibold" width="15%">Total</th>
                                <th class="text-center text-weight-semibold" width="25%">Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php( $rowIndex = 1)
                            @foreach($statements as $statement)
                                <tr>
                                    <td class="text-center">{{ $rowIndex }}</td>

                                    @if($statement['invoice'] != null)
                                        <td class="text-center">#{{ $statement['invoice']->id }}</td>
                                    @else
                                        <td class="text-center">- - - - - - -</td>
                                    @endif

                                    @if($statement['payslip'] != null)
                                        <td class="text-center">{{ $statement['payslip']->payment_method }}</td>
                                        <td class="text-center">${{ $statement['payslip']->net_amount}}</td>
                                        <td class="text-center">{{ $statement['payslip']->payment_date }}</td>
                                    @else
                                        <td class="text-center">- - - - - - -</td>
                                        <td class="text-center">- - - - - - -</td>
                                        <td class="text-center">- - - - - - -</td>
                                    @endif

                                </tr>
                                @php( $rowIndex++)
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <br><br>

                    <!-- invoices -->
                    <h4 class="mt-none mb-sm text-dark text-weight-bold">Invoices</h4>
                    <div class="table-responsive">
                        <table class="table invoice-items">
                            <thead>
                            <tr class="h4 text-dark">
                                <th class="text-center" width="10%">Invoice ID</th>
                                <th class="text-center" width="20%">Customer</th>
                                <th class="text-center" width="15%">Cleaner</th>
                                <th class="text-center" width="10%">Amount</th>
                                <th class="text-center" width="10%">Date</th>
                                <th class="text-center" width="10%">Status</th>
                            </tr>
                            </thead>
                            <tbody>

                                @foreach($statements as $statement)
                                    @if($statement['invoice'] != null)
                                        @php( $invoice = $statement['invoice'] )
                                        <tr>
                                            <td>#{{ $invoice->id }}</td>
                                            <td>{{ $invoice->customer->email }}</td>
                                            <td>{{ $invoice->cleaner->email }}</td>
                                            <td>${{ $invoice->amount }}</td>
                                            <td>{{ substr($invoice->create_date, 0, 10) }}</td>
                                            <td>
                                                @if($invoice->status == 0) Unpaid @else Paid @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <!-- Balance -->
                    <br><br><br>
                    <h4 class="mt-none mb-sm text-dark text-weight-bold">Balance</h4>
                    <div class="table-responsive">
                        <table class="table invoice-items">
                            <thead>
                                <tr class="h4 text-dark">
                                    <th class="text-center text-weight-semibold" width="35%">Start Date</th>
                                    <th class="text-center text-weight-semibold" width="35%">End Date</th>
                                    <th class="text-center text-weight-semibold" width="20%">Current Balance</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td class="text-center">{{ substr($balance['start'], 0, 10) }}</td>
                                    <td class="text-center">{{ $balance['end'] }}</td>
                                    <td class="text-center">
                                        @if((int)$balance['amount'] < 0)
                                            - ${{ abs($balance['amount']) }}
                                        @else
                                            ${{ $balance['amount'] }}
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <br><br>
                <div class="text-right mr-lg">
                    <a class="btn btn-warning" onclick="sendEmail()" ><i class="fa fa-envelope"></i> Send Email</a>
                    <a class="btn btn-primary" onclick="statementPrint()" ><i class="fa fa-print"></i> Print</a>
                </div>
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
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/invoices.css') }}">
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

        function statementPrint() {

            //Get the HTML of div
            var invoiceHTML = $('.statements').html();

            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            $('.body').html(invoiceHTML);

            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;
        }

        // send email
        function sendEmail()
        {
            var url = "{{ url('admin/email/send') }}";
            var to = "{{ $customer->email }}";
            var subject = "Send Statement";
            var cc = '';
            var bcc = '';
            var attach = '';

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: url,
                type: 'post',
                dataType: 'json',
                data: {
                    to: to,
                    subject: subject,
                    cc: cc,
                    bcc: bcc,
                    attach: attach
                },
                success: function(data) {
                    if(data.success){
                        alert('show');
                    }
                },
                error : function(data){}
            });
        }

    </script>

@endsection