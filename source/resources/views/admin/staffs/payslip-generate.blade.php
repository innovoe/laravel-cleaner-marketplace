@extends('admin.layouts.app')
@section('title', 'Payslip')

@php( $year = $datas['year'])
@php( $month = $datas['month'])
@php( $cleaner = $datas['cleaner'])
@php( $payslips = $datas['payslips'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Payslip Generate</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/staffs/payslips/'. $cleaner->id) }}">
                            <span>Payslips</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start page -->
        <section class="panel">
            <div class="panel-body">
                <div class="payslip">

                    <!-- header -->
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md mb-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">Payslip</h2>
                                @if($month != 'All')
                                    <h4 class="mt-none mb-sm text-dark text-weight-bold">{{ $month }} {{ $year }}</h4>
                                @else
                                    <h4 class="mt-none mb-sm text-dark text-weight-bold">{{ $year }}</h4>
                                @endif

                                <br><br>
                                <address class="ib mr-xlg">
                                    Employee ID: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#{{ $cleaner->id }}
                                    <br/>
                                    Employee Name: &nbsp;&nbsp;&nbsp;{{ $cleaner->firstname }}&nbsp;{{ $cleaner->surname }}
                                    <br/>
                                    Start Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ substr($cleaner->create_date, 0, 10) }}
                                    <br/>
                                </address>
                            </div>
                        </div>
                    </header>

                    <!-- price -->
                    <div class="panel-body">

                        <!-- payslip table -->
                        <table class="table table-bordered table-striped text-center" id="payslip_datatable">
                            <thead class="text-center">
                            <tr>
                                <th class="text-center" width="20%">Payment Date</th>
                                <th class="text-center" width="10%">Order ID</th>
                                <th class="text-center" width="10%">Invoice ID</th>
                                <th class="text-center" width="20%">Total Hours</th>
                                <th class="text-center" width="15%">Rate</th>
                                <th class="text-center" width="15%">Total Commission</th>
                            </tr>
                            </thead>
                            <tbody>

                            @php ( $total = 0 )
                            @foreach($payslips as $payslip)
                                <tr>
                                    <td>{{ $payslip->payment_date }}</td>
                                    <td>#{{ $payslip->order_id }}</td>
                                    <td>#{{ $payslip->invoice_id }}</td>
                                    <td>{{ $payslip->total_hours }} Hrs</td>
                                    <td>{{ $payslip->rate }}%</td>
                                    <td>${{ $payslip->total_commission}}</td>
                                </tr>
                                @php ( $total += $payslip->total_commission )
                            @endforeach
                                <tr>
                                    <td colspan="4"></td>
                                    <td><strong style="color: #000000;">TOTAL</strong></td>
                                    <td><strong style="color: #000000;">${{ $total }}</strong></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                </div>

                <br><br>
                <div class="text-right mr-lg">
                    <a class="btn btn-warning" onclick="sendEmail()" ><i class="fa fa-envelope"></i> Send Email</a>
                    <a class="btn btn-primary" onclick="payslipPrint()" ><i class="fa fa-print"></i> Print</a>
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

        // print
        function payslipPrint() {

            //Get the HTML of div
            var invoiceHTML = $('.payslip').html();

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
            var to = "";
            var subject = "Send Invoice";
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