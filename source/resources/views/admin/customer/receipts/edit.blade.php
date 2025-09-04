@extends('admin.layouts.app')
@section('title', 'Receipts')

@php( $receipt = $datas['receipt'])
@php( $customerId = $datas['customerId'])

@section('content')
    <section role="main" class="content-body">
        <!-- header -->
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
                        <a href="{{ url('admin/customer/receipts/' . $customerId) }}">
                            <span>Receipts</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <div class="panel-body">
                <div class="receipt">
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">Receipt &nbsp;&nbsp; #{{ $receipt->id }}</h2>
                                <p>Date: {{ substr($receipt->create_date, 0, 10) }}</p>
                            </div>
                        </div>
                    </header>

                    <br>
                    <div class="table-responsive">
                        <table class="table invoice-items">
                            <thead>
                                <tr class="h4 text-dark">
                                    <th class="text-center text-weight-semibold" width="30%">Item</th>
                                    <th class="text-center text-weight-semibold" width="35%">Quantity</th>
                                    <th class="text-center text-weight-semibold" width="35%">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="">Cleaning Times</td>
                                    <td class="text-center">{{ $receipt->cleanTimes }} Hrs</td>
                                    <td class="text-center">$ {{ $receipt->cleanPrice }}</td>
                                </tr>

                                @if(!empty($receipt->weeklyDiscount))
                                    <tr>
                                        <td>Weekly Discount</td>
                                        <td class="text-center">{{ $receipt->weeklyDiscount }}%</td>
                                        <td class="text-center">- $ {{ $receipt->cleanPrice  * $receipt->weeklyDiscount / 100 }}</td>
                                    </tr>
                                @endif

                                @if(!empty($receipt->sundayPremium))
                                    <tr>
                                        <td>Sunday Premium</td>
                                        <td class="text-center">{{ $receipt->sundayPremium }}%</td>
                                        <td class="text-center">+ £ {{ $receipt->cleanPrice  * $receipt->sundayPremium / 100 }}</td>
                                    </tr>
                                @endif

                                @if(!empty($receipt->service_fee))
                                    <tr>
                                        <td>Service Fee</td>
                                        <td class="text-center"></td>
                                        <td class="text-center">+ £ {{ $receipt->service_fee }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="border-right: none !important;"></td>
                                    <td style="border-right: none !important; border-left: none !important;"></td>
                                    <td style="border-left: none !important; color:black !important;" class="text-center"><h4>£ {{ $receipt->total }}</h4></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                <br><br>
                <div class="text-right mr-lg">
                    @if($receipt->invoice_id != '0')
                    <a class="btn btn-default ml-sm" href="{{ url('admin/customer/invoices/edit/' . $receipt->invoice_id) }}"><i class="fa fa-send"></i> Invoice</a>
                    @endif
                    <a class="btn btn-warning ml-sm" onclick="sendEmail()"><i class="fa fa-envelope"></i> Send Email</a>
                    <a class="btn btn-primary ml-sm" onclick="receiptPrint()" ><i class="fa fa-print"></i> Print</a>
                </div>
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
                        <p>Are you sure that you want to delete this receipt?</p>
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
    <script src="{{ asset('public/admin/js/views/receipts.js') }}"></script>

    <script type="text/javascript">

        function receiptPrint() {

            //Get the HTML of div
            var receiptHTML = $('.panel-body').html();

            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            $('.body').html(receiptHTML);

            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;
        }

        // send email
        function sendEmail()
        {
            var url = "{{ url('admin/email/send') }}";
            var to = "{{ $receipt->customer->email }}";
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