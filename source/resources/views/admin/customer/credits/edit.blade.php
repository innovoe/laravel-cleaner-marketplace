@extends('admin.layouts.app')
@section('title', 'Credit Notes')

@php( $credit = $datas['credit'])
@php( $customerId = $datas['customerId'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
        <header class="page-header">
            <h2>Credit Notes</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/customer/credits/'. $customerId) }}">
                            <span>Credit Notes</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <div class="panel-body">
                <div class="credit">
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">Credit Note&nbsp;&nbsp;&nbsp;&nbsp;#{{ $credit->id }}</h2>
                                Date:&nbsp;{{ substr($credit->create_date, 0, 10) }}
                                <br/><br/><br/>

                                <p class="h5 mb-xs text-dark text-weight-semibold">Customer</p>
                                <address>
                                    Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $credit->customer->first_name}} {{ $credit->customer->last_name }}
                                    <br/>
                                    Email: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $credit->customer->email }}
                                    <br/>
                                    Phone: &nbsp;&nbsp;&nbsp;&nbsp;{{ $credit->customer->phone }}
                                    <br/><br/>
                                </address>
                            </div>
                        </div>
                    </header>

                    <!-- table -->
                    <div class="table-responsive">
                        <table class="table invoice-items">
                            <thead>
                                <tr class="h4 text-dark">
                                    <th class="text-center text-weight-semibold" width="15%">Invoice ID</th>
                                    <th class="text-center text-weight-semibold" width="50%">Credit Note</th>
                                    <th class="text-center text-weight-semibold" width="20%">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td class="text-center">
                                        @if($credit->invoice_id == '0')
                                            - - - - - - - -
                                        @else
                                            #{{ $credit->invoice_id }}
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $credit->note }}</td>
                                    <td class="text-center">${{ $credit->price }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <br><br>
                <div class="text-right mr-lg">
                    @if($credit->invoice_id != '0')
                        <a class="btn btn-default" href="{{ url('admin/customer/invoices/' . $credit->invoice_id) }}"><i class="fa fa-send"></i> Invoice</a>
                    @endif
                    <a class="btn btn-warning" onclick="sendEmail()"><i class="fa fa-envelope"></i> Send Email</a>
                    <a class="btn btn-primary" onclick="creditPrint()" ><i class="fa fa-print"></i> Print</a>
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
    <script src="{{ asset('public/admin/js/views/credits.js') }}"></script>

    <script type="text/javascript">
        function creditPrint()
        {
            //Get the HTML of div
            var creditHTML = $('.credit').html();

            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            $('.body').html(creditHTML);

            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;
        }

        // send email
        function sendEmail()
        {
            var url = "{{ url('admin/email/send') }}";
            var to = "{{ $credit->customer->email }}";
            var subject = "Send Credit";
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
                        alert('Sent');
                    }
                },
                error : function(data){}
            });
        }
    </script>
@endsection