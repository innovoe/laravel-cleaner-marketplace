<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 9/19/2018
 * Time: 10:15 AM
 */

namespace App\Http\Controllers\Admin;

use App\Models\Customer;
use App\Models\Services;
use App\Models\Setting;
use Session;
use Illuminate\Http\Request;
use DB;
use DateTime;
use App\Models\Bookings;
use App\Models\Staffs;
use App\Models\Payment;


class CustomerController extends AdminController{

    public function __construct()
    {
        $this->platform = 'customer';
        $this->menu = 'customer';
        parent::__construct();
    }

    public function index(Request $request)
    {
        $arrCustomers = array();
        $customers= Customer::select()->get();
        foreach($customers as $customer){

            // get only customers
            if($customer->staff_id == '-1'){
                $bookings = Bookings::getBookingsByCustomer($customer->id);
                if(sizeof($bookings) > 0){
                    foreach($bookings as $booking){
                        if($booking->service_id == 1){                  // Home
                            $customer->serviceType = 'Home Cleaning';
                        } else {                                        // Business
                            $customer->serviceType = 'Business Cleaning';
                            if($customer->billing_address != '')
                                $customer->address = $customer->billing_address;
                        }
                    }
                } else {
                    $customer->serviceType = '- - - - - - - -';
                }

                // push into array
                array_push($arrCustomers, $customer);
            }
        }

        $this->view_datas['customers'] = $arrCustomers;
        return parent::index($request);
    }

    // show CreateForm
    public function showCreateForm(Request $request)
    {
        return parent::showCreateForm($request);
    }

    // create a customer
    public function postCreate(Request $request)
    {
        $params = $request->only('email', 'password', 'first_name', 'last_name', 'phone', 'address', 'zip', 'city', 'state');
        $params['password'] = bcrypt($params['password']);

        // create & save
        $customer = new Customer($params);
        if($customer->save()){
            return redirect()->route("admin.customer.index");
        }
    }

    // edit customer
    public function showEditForm(Request $request, $id)
    {
        $this->view_datas['customer'] = Customer::findById($id);
        return parent::showEditForm($request, $id);
    }

    // update
    public function postUpdate(Request $request)
    {
        $params = $request->only('id', 'email', 'password', 'first_name', 'last_name', 'phone', 'address', 'zip', 'city', 'state');
        $params['password'] = bcrypt($params['password']);

        // update
        $customer = Customer::findById($params['id']);
        $customer->fill($params);
        if($customer->save()){
            return redirect()->route("admin.customer.index");
        }
    }

    // delete a registered customer
    public function getDelete(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        if($customer->delete()){
            die(json_encode(['success'=>1]));
        } else {
            die(json_encode(['fail'=>1]));
        }
    }

    // --------------------------------------------------------------------------------------
    // get bookings for customer
    // --------------------------------------------------------------------------------------

    public function getBookings(Request $request, $id)
    {
        $customerBooking = Bookings::getBookingsByCustomer($id);
        $arrFilter       = array();       
        foreach ($customerBooking as $booking) {
             $invoiceDate = "";

            if (!empty($booking->booking_dates)) {
                if ($booking->payment_date == 'Unpaid') {
                    if ($booking->howOften == 0) {
                        $invoiceDate = new DateTime($booking->booking_dates[0]['date']);
                    }else{
                        $invoiceDate = new DateTime($booking->booking_dates[0]['date']);
                        $invoiceDate->modify('next sunday');
                    }
                    $booking->new_payment_date = 'Unpaid /'.$invoiceDate->format('Y-m-d');
                    $booking->display_invoice = 'no';
                }else{
                    $booking->new_payment_date = 'Paid /'.$booking->payment_date;
                    $booking->display_invoice = 'yes';
                }
            }else{
                $booking->new_payment_date = $booking->booking_dates;
                $booking->display_invoice = 'no';
            }
            array_push($arrFilter, $booking);
        }

        $this->view_datas['bookings'] = $arrFilter;
        $this->view_datas['customerId'] = $id;
        return view("admin.{$this->platform}.bookings", ['datas'=>$this->view_datas]);
    }

    // booking filter by Date
    public function postBookingFilter(Request $request)
    {
        // get params
        $params = $request->only('customerId', 'type', 'fnStart', 'fnEnd');

        // get bookings
        $bookings = Bookings::getBookingsByCustomer($params['customerId']);

        // check order date
        $arrFilter = array();
        foreach($bookings as $booking){

            $invoiceDate = "";

            if (!empty($booking->booking_dates)) {
                if ($booking->payment_date == 'Unpaid') {
                    if ($booking->howOften == 0) {
                        $invoiceDate = new DateTime($booking->booking_dates[0]['date']);
                    }else{
                        $invoiceDate = new DateTime($booking->booking_dates[0]['date']);
                        $invoiceDate->modify('next sunday');
                    }
                    $booking->new_payment_date = 'Unpaid /'.$invoiceDate->format('Y-m-d');
                    $booking->display_invoice = 'no';
                }else{
                    $booking->new_payment_date = 'Paid /'.$booking->payment_date;
                    $booking->display_invoice = 'yes';
                }
            }else{
                $booking->new_payment_date = $booking->booking_dates;
                $booking->display_invoice = 'no';
            }

            $bookingDate           = new DateTime($booking->order_date);
            $today                 = new DateTime('now');
            $weekDaysArray         = explode(',', $booking->week_days);
            $weekKeysArray         = array();
            $booking->highlightDay = '';
            $i                     = 0;

            if ($booking->howOften == 0) {
                if($bookingDate >= $today && $booking->booking_status == 'Active'){
                    $booking->display_once_off_cancel = 'yes';
                }else{
                    $booking->display_once_off_cancel = 'no';
                }
            }else{
                $booking->display_once_off_cancel = 'no';
            }

            if ($booking->howOften > 0) {
                $statusArray = array();
                foreach ($booking->booking_dates as $booking_dates) {
                    $statusArray[] = $booking_dates['status'];
                }

                if (in_array('Active', $statusArray)) {
                    $booking->display_repeat_cancel = 'yes';
                }else{
                    $booking->display_repeat_cancel = 'no';
                }

                foreach ($weekDaysArray AS $key => $days) {
                    $daysArray = explode('-', $days);
                    if (count($daysArray) == 1) {
                        $weekKeysArray[$i] = $key;
                    }

                    if(count($weekKeysArray) > 0){
                        $booking->highlightDay = implode(',', $weekKeysArray);
                    }
                }
            }else{
                $booking->display_repeat_cancel = 'no';
            }

            $diff = $today->diff($bookingDate);

            if($params['type'] == 'Today'){
                if($diff->days == 0)
                    array_push($arrFilter, $booking);
            }
            elseif($params['type'] == 'Yesterday'){
                if($diff->days == 1)
                    array_push($arrFilter, $booking);
            }
            elseif($params['type'] == 'This week'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    $weekday = (int)$today->format('w');
                    if($diff->days <= $weekday)
                        array_push($arrFilter, $booking);
                }
            }
            elseif($params['type'] == 'This month'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    array_push($arrFilter, $booking);
                }
            }
            elseif($params['type'] == 'This year'){
                if($diff->y == 0) {
                    array_push($arrFilter, $booking);
                }
            }
            elseif($params['type'] == 'Custom'){

                $startDate = new DateTime($params['fnStart']);
                $endDate = new DateTime($params['fnEnd']);
                if(($bookingDate >= $startDate) && ($bookingDate <= $endDate))
                    array_push($arrFilter, $booking);
            }
            else {
                array_push($arrFilter, $booking);
            }
        }

        die(json_encode(['success' => 1, 'items' => $arrFilter]));
    }

    // --------------------------------------------------------------------------------------
    // get all messages(email & SMS)
    // --------------------------------------------------------------------------------------

    public function getMessages()
    {
        $this->view_datas['emails'] = Customer::getEmails();
        $this->view_datas['smses'] = Customer::getSMS();
        return view("admin.{$this->platform}.messages", ['datas'=>$this->view_datas]);
    }

    // --------------------------------------------------------------------------------------
    // Invoices
    // --------------------------------------------------------------------------------------

    public function getInvoices($customer)
    {
        Session::put('menu', $this->menu);
        Session::put('customer', $customer);

        $this->view_datas['customerId'] = $customer;
        $this->view_datas['invoices'] = $this->getAllInvoices($customer);
        return view("admin.{$this->platform}.invoices.index", ['datas'=>$this->view_datas]);
    }

    public function getAllInvoices($customer)
    {
        $arrInvoices = array();

        $invoices = Customer::getInvoices();
        foreach($invoices as $invoice){

            // Customer
            $invoice->customer = DB::table('users')->where('id', $invoice->client_id)->first();

            // cleaner
            $invoice->cleaner = DB::table('admin_info')->where('id', $invoice->staff_id)->first();

            // insert
            if($customer != -1) {

                if($customer == $invoice->client_id) {
                    if(in_array($invoice, $arrInvoices) != -1)
                        array_push($arrInvoices, $invoice);
                }

            } else {
                if(in_array($invoice, $arrInvoices) != -1)
                    array_push($arrInvoices, $invoice);
            }
        }

        return $arrInvoices;
    }

    public function getInvoicesEdit($id)
    {
        // get
        $invoice = DB::table('invoices')->where('id', $id)->first();

        // Customer
        $invoice->customer = DB::table('users')->where('id', $invoice->client_id)->first();

        // booking
        $booking = DB::table('bookings')->where('order_id', $invoice->booking_id)->first();

        // cleaner
        $invoice->cleaner = DB::table('admin_info')->where('id', $invoice->staff_id)->first();

        // invoice
        $invoice->booking = $booking;
        $invoice->receipt = DB::table('receipts')->where('id', $invoice->receipt_id)->first();
        $invoice->credit = DB::table('credits')->where('id', $invoice->credit_id)->first();
        $this->view_datas['invoice'] = $invoice;

        // customer Id
        $this->view_datas['customerId'] = Session::get('customer');

        // booking detail
        $this->view_datas['cleaner'] = DB::table('admin_info')->where('id', $booking->staff_ids)->first();
        $customer = DB::table('users')->where('id', $booking->client_id)->first();
        $billing = DB::table('order_client_info')->where('client_id', $booking->client_id)->first();
        if($billing != null){
            $customer->billing_address = ($billing->billing_address != '') ? $billing->billing_address: "";
            $customer->company_phone = ($billing->company_phone != '') ? $billing->company_phone: "";
            $customer->vat_number = ($billing->vat_number != '') ? $billing->vat_number: "";
            $customer->register_number = ($billing->register_number != '') ? $billing->register_number: "";
            $customer->purchase_order = ($billing->purchase_order != '') ? $billing->purchase_order: "";
            if($billing->billing_address != ''){
                $customer->address = $billing->billing_address;
            }
        }

        $this->view_datas['customer'] = $customer;

        // cleaners
        $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0'], ['id', '<>', $booking->staff_ids]])->get();
        $this->view_datas['cleaners'] = $this->getCleanerDetail($cleaners);

        // setting
        $this->view_datas['setting'] = Setting::select()->where([['id', '=', '1']])->first();

        // booking information
        $this->view_datas['service'] = Services::findById($booking->service_id);
        $this->view_datas['order_date'] = $booking->booking_date_time;
        $this->view_datas['order_id'] = $booking->order_id;

        $this->view_datas['booking_status'] = Bookings::getBookingStatus($booking->booking_status);
        $this->view_datas['booking_times'] = $booking->booking_times;
        $this->view_datas['booking_often'] = $booking->howOften;

        $this->view_datas['booking_total'] = $booking->booking_total;
        $this->view_datas['booking_amount'] = $booking->booking_amount;
        $this->view_datas['service_amount'] = $booking->service_amount;
        $this->view_datas['booking_discount'] = $booking->booking_discount;
        $this->view_datas['booking_discount_percent'] = $booking->booking_discount_percent;
        $this->view_datas['booking_fee'] = $booking->booking_fee;
        $this->view_datas['booking_vat'] = $booking->vat_rate;
        $this->view_datas['booking_vat_val'] = $booking->booking_vat;
        $this->view_datas['sunday_premium'] = $booking->sunday_premium;
        $this->view_datas['sunday_premium_percent'] = $booking->sunday_premium_percent;
        $this->view_datas['voucher_id'] = $booking->voucher_id;
        $this->view_datas['voucher_rate'] = $booking->voucher_rate;
        $this->view_datas['notes'] = $booking->note_for_cleaner;

        // howOften and week days
        $this->view_datas['dates'] = Bookings::getBookingDates($booking);
        $this->view_datas['methods'] = Bookings::getMethods($booking->order_id);
        $this->view_datas['addons'] = Bookings::getAddons($booking->order_id);
        $this->view_datas['cancelFee'] = $booking->cancellation_fee;

        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $booking->order_id);
        $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'invoice_form.pdf';
        $this->view_datas['downloadUrl'] = "";

        if (\File::exists($bookingFile)) {
            $this->view_datas['downloadUrl'] = asset('source/storage/app/public/bookings/'.$booking->order_id.'/invoice_form.pdf');
            //asset('source/storage/app/public/'.$id.'/'.$details->document_front)
        }

        $this->view_datas['note_by_cleaner']  = $booking->note_by_cleaner;

        return view("admin.{$this->platform}.invoices.edit", ['datas'=>$this->view_datas]);
    }

    public function getCleanerDetail($cleaners)
    {
        $arrCleaner = array();
        foreach($cleaners as $cleaner)
        {
            $detail = DB::table('staff_detail')->where('staff_id', $cleaner->id)->first();
            $questions = DB::table('staff_questions')->where('staff_id', $cleaner->id)->get();
            $cleaner->detail = $detail;
            $cleaner->questions = $questions;
            array_push($arrCleaner, $cleaner);
        }

        return $arrCleaner;
    }

    public function getInvoicesDelete($id)
    {
        DB::table('invoices')->where('id', $id)->delete();
        die(json_encode(['success'=>1]));
    }

    // --------------------------------------------------------------------------------------
    // Invoice
    // --------------------------------------------------------------------------------------

    public function postInvoicesCreate(Request $request)
    {
        $params = $request->only('staff_id', 'client_id', 'hours', 'amount', 'description', 'order_id');
        // dd($params);

        // create invoice
        $user = DB::table('users')->where('id', $params['client_id'])->first();
        Bookings::manualInvoice($user->email, $params['order_id'], $params);

        // update the wallet of customer
        /*$balance = (int)$user->wallet;
        $balance -= (int)$params['amount'];
        DB::table('users')->where('id', $params['client_id'])->update(['wallet'=> $balance]);*/

        // refresh invoices
        return redirect()->route("admin.customer.invoices.index", ['customer'=>-1])->with('success', 'Invoice created successfully!');
    }

    // update
    public function postInvoicesUpdate(Request $request)
    {
        $params = $request->only('booking_id', 'staff_id', 'client_id', 'hours', 'amount', 'description');

        // update
        DB::table('invoices')
            ->where('booking_id', $params['booking_id'])
            ->update(['staff_id' => $params['staff_id'],
                'client_id'=> $params['client_id'],
                'hours'=>$params['hours'],
                'amount'=>$params['amount'],
                'description'=> $params['description']]);

        return redirect()->route("admin.customer.index");
    }

    // pay with card
    public function postInvoicesPay(Request $request)
    {
        $params = $request->only('client_id', 'invoice_id', 'amount', 'order_id');

        // create payment
        Payment::createPayment($params);

        // save payment
        Bookings::savePayment($params['order_id'], $params['invoice_id'], $params['amount']);

        // redirect
        return redirect()->route("admin.customer.invoices.index", ['customer'=>$params['client_id']]);
    }

    // --------------------------------------------------------------------------------------
    // Receipt
    // --------------------------------------------------------------------------------------

    public function getReceipts($customer)
    {
        Session::put('menu', $this->menu);
        Session::put('customer', $customer);

        $this->view_datas['customerId'] = $customer;
        $this->view_datas['receipts'] = $this->getAllReceipts($customer);
        return view("admin.{$this->platform}.receipts.index", ['datas'=>$this->view_datas]);
    }

    public function getAllReceipts($customer)
    {
        $arrReceipts = array();
        $receipts = DB::table('receipts')->get();

        foreach($receipts as $receipt){
            $receipt->customer = DB::table('users')->where('id', $receipt->client_id)->first();

            if($customer != -1){
                if($receipt->client_id == $customer){
                    if(in_array($receipt, $arrReceipts) != -1)
                        array_push($arrReceipts, $receipt);
                }
            } else {
                if(in_array($receipt, $arrReceipts) != -1)
                    array_push($arrReceipts, $receipt);
            }
        }

        return $arrReceipts;
    }

    public function getReceiptsEdit($id)
    {
        // get
        $receipt = DB::table('receipts')->where('id', $id)->first();

        // Customer
        $receipt->customer = DB::table('users')->where('id', $receipt->client_id)->first();

       // receipt
        $receipt->invoice = DB::table('invoices')->where('id', $receipt->invoice_id)->first();
        $this->view_datas['receipt'] = $receipt;

        // customer
        $this->view_datas['customerId'] = Session::get('customer');
        return view("admin.{$this->platform}.receipts.edit", ['datas'=>$this->view_datas]);
    }

    public function getReceiptsDelete($id)
    {
        // delete
        $receipt = DB::table('receipts')->where('id', $id)->first();
        $invoice_id = $receipt->invoice_id;

        // update invoice
        DB::table('invoices')->where('id', $invoice_id)->update(['receipt_id'=> '0', 'status'=>'0']);

        // delete
        DB::table('receipts')->where('id', $id)->delete();

        // return
        die(json_encode(['success'=>1]));
    }

    public function postReceiptsCreate(Request $request)
    {
        $params = $request->only('rec_customer', 'rec_invoice', 'cleanTimes', 'cleanPrice');

        // customer
        $customer = json_decode($params['rec_customer']);

        // insert
        $lastReceipt = DB::table('receipts')->insertGetId([
            'client_id'=>$customer[0]->customer->id, 'invoice_id'=>$params['rec_invoice'], 'cleanTimes'=> $params['cleanTimes'], 'cleanPrice'=> $params['cleanPrice'], 'total'=> $params['cleanPrice']
        ]);

        // update invoice with receipt id
        DB::table('invoices')->where('id', $params['rec_invoice'])->update(['receipt_id'=> $lastReceipt, 'status'=>'1']);

        // update the wallet of customer
        $user = DB::table('users')->where('id', $customer[0]->customer->id)->first();
        $balance = (int)$user->wallet;
        $balance += (int)$params['cleanPrice'];
        DB::table('users')->where('id', $customer[0]->customer->id)->update(['wallet'=> $balance]);

        // update payment
        DB::table('payments')->insert(['client_id'=>$customer[0]->customer->id, 'invoice_id'=>$params['rec_invoice'], 'payment_method'=>'Paid with cash', 'net_amount'=>$params['cleanPrice']]);

        // return
        return redirect()->route("admin.customer.receipts.index", ['customer'=>-1]);
    }

    public function postReceiptsUpdate(Request $request)
    {
        $params = $request->only('rec_invoice', 'cleanTimes', 'cleanPrice');

        // invoice
        $invoice  = DB::table('invoices')->where('id', $params['rec_invoice'])->first();

        // update
        DB::table('receipts')
            ->where('invoice_id', $params['rec_invoice'])
            ->update(['booking_id' => $invoice->booking_id,
                'cleanPrice'=> $params['cleanPrice'],
                'total'=>$params['cleanPrice']]);
    }

    // --------------------------------------------------------------------------------------
    // Credit Notes
    // --------------------------------------------------------------------------------------

    public function getCredits($customer)
    {
        Session::put('menu', $this->menu);
        Session::put('customer', $customer);

        $this->view_datas['customerId'] = $customer;
        $this->view_datas['credits'] = $this->getAllCredits($customer);
        return view("admin.{$this->platform}.credits.index", ['datas'=>$this->view_datas]);
    }

    public function getAllCredits($customer)
    {
        $arrCredits = array();
        $credits = DB::table('credits')->get();

        foreach($credits as $credit){
            $credit->customer = DB::table('users')->where('id', $credit->client_id)->first();
            if($customer != -1){
                if($credit->client_id == $customer){
                    if(in_array($credit, $arrCredits) != -1)
                        array_push($arrCredits, $credit);
                }
            } else {
                if(in_array($credit, $arrCredits) != -1)
                    array_push($arrCredits, $credit);
            }
        }

        return $arrCredits;
    }

    public function getCreditsEdit($id)
    {
        $credit = DB::table('credits')->where('id', $id)->first();
        $credit->customer = DB::table('users')->where('id', $credit->client_id)->first();
        $this->view_datas['credit'] = $credit;

        // customer
        $this->view_datas['customerId'] = Session::get('customer');
        return view("admin.{$this->platform}.credits.edit", ['datas'=>$this->view_datas]);
    }

    public function getCreditsDelete($id)
    {
        $credit = DB::table('credits')->where('id', $id)->first();
        $invoice_id = $credit->invoice_id;

        // update invoice
        DB::table('invoices')->where('id', $invoice_id)->update(['credit_id'=> '0']);

        // delete
        DB::table('credits')->where('id', $id)->delete();

        // return
        die(json_encode(['success'=>1]));
    }

    public function postCreditsCreate(Request $request)
    {
        $params = $request->only('cre_customer', 'cre_invoice', 'creditPrice', 'note');

        // customer
        $customer = json_decode($params['cre_customer']);

        // insert
        DB::table('credits')->insert(['client_id'=>$customer[0]->customer->id, 'invoice_id'=>$params['cre_invoice'], 'price'=> $params['creditPrice'], 'note'=> $params['note']]);

        // update invoice with credit id
        $lastCredit = DB::table('credits')->max('id');
        DB::table('invoices')->where('id', $params['cre_invoice'])->update(['credit_id'=> $lastCredit, 'status'=>2]);

        // update wallet of customer
        $user = DB::table('users')->where('id', $customer[0]->customer->id)->first();
        $balance = (int)$user->wallet;
        $balance += (int)$params['creditPrice'];
        DB::table('users')->where('id', $customer[0]->customer->id)->update(['wallet'=> $balance]);

        // return
        return redirect()->route("admin.customer.credits.index", ['customer'=>-1]);
    }

    public function postCreditsUpdate(Request $request)
    {
        $params = $request->only('cre_invoice', 'creditPrice', 'note');

        // invoice
        $invoice  = DB::table('invoices')->where('id', $params['cre_invoice'])->first();

        // update
        DB::table('credits')
            ->where('invoice_id', $params['cre_invoice'])
            ->update(['price'=> $params['creditPrice'], 'note'=>$params['note']]);
    }

    // filter for invoice, receipt, credit
    public function postFilter(Request $request)
    {
        // get params
        $params = $request->only('customerId', 'filter', 'type', 'fnStart', 'fnEnd');
        $customerId = $params['customerId'];

        // get tables
        $services = array();
        if($params['filter'] == 'invoice'){
            $services = $this->getAllInvoices($customerId);;
        } else if($params['filter'] == 'receipt'){
            $services = $this->getAllReceipts($customerId);
        } else if($params['filter'] == 'credit'){
            $services = $this->getAllCredits($customerId);
        }

        // check type
        $arrFilter = array();
        foreach($services as $service){

            $booking_date = $service->create_date;
            $bookingDate = new DateTime($booking_date);
            $today = new DateTime('now');
            $diff = $today->diff($bookingDate);

            if($params['type'] == 'Today'){
                if($diff->days == 0)
                    array_push($arrFilter, $service);
            }
            elseif($params['type'] == 'Yesterday'){
                if($diff->days == 1)
                    array_push($arrFilter, $service);
            }
            elseif($params['type'] == 'This week'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    $weekday = (int)$today->format('w');
                    if($diff->days <= $weekday)
                        array_push($arrFilter, $service);
                }
            }
            elseif($params['type'] == 'This month'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    array_push($arrFilter, $service);
                }
            }
            elseif($params['type'] == 'This year'){
                if($diff->y == 0) {
                    array_push($arrFilter, $service);
                }
            }
            elseif($params['type'] == 'Custom'){

                $startDate = new DateTime($params['fnStart']);
                $endDate = new DateTime($params['fnEnd']);
                if(($bookingDate >= $startDate) && ($bookingDate <= $endDate))
                    array_push($arrFilter, $service);
            }
            else {
                array_push($arrFilter, $service);
            }
        }

        die(json_encode(['success' => 1, 'items' => $arrFilter]));
    }

    // ----------------------------------------------------------------------------------------
    // get statements of special customer
    // ----------------------------------------------------------------------------------------

    public function getStatements($id)
    {
        $statements = array();
        $payslips = DB::table('payments')->where('client_id', $id)->get();
        foreach($payslips as $payslip){

            $invoice = DB::table('invoices')->where('client_id', $id)->first();
            $state = array(
                'invoice' => $invoice,
                'payslip' => $payslip
            );

            if(in_array($state, $statements) != -1){
                array_push($statements, $state);
            }
        }

        $this->view_datas['statements'] = $statements;
        $this->view_datas['customer'] = Customer::findOrFail($id);
        return view("admin.{$this->platform}.statements", ['datas'=>$this->view_datas]);
    }

    public function getEditStatements($id)
    {
        $statements = array();
        $payslips = DB::table('payments')->where('client_id', $id)->get();
        foreach($payslips as $payslip){

            // cleaner, customer for invoice
            $invoice = DB::table('invoices')->where('client_id', $id)->first();
            if($invoice != null){
                $invoice->customer = DB::table('users')->where('id', $id)->first();
                $invoice->cleaner = DB::table('admin_info')->where('id', $invoice->staff_id)->first();
            }

            $state = array(
                'invoice' => $invoice,
                'payslip' => $payslip
            );

            if(in_array($state, $statements) != -1){
                array_push($statements, $state);
            }
        }

        $this->view_datas['statements'] = $statements;
        $this->view_datas['customer'] = Customer::findOrFail($id);

        // balance
        $today = new DateTime('now');
        $this->view_datas['balance'] = array(
            'start' => $this->view_datas['customer']['cus_dt'],
            'end' => $today->format('Y') . '-' . $today->format('m') . '-' . $today->format('d'),
            'amount' => $this->view_datas['customer']['wallet']
        );

        return view("admin.{$this->platform}.statements-edit", ['datas'=>$this->view_datas]);
    }

    // filter
    public function postStatementFilter(Request $request)
    {
        // get params
        $params = $request->only('customerId', 'type', 'fnStart', 'fnEnd');

        $statements = array();
        $payslips = DB::table('payments')->where('client_id', $params['customerId'])->get();
        foreach($payslips as $payslip){

            $invoice = DB::table('invoices')->where('client_id', $params['customerId'])->first();
            $state = array(
                'invoice' => $invoice,
                'payslip' => $payslip
            );

            if(in_array($state, $statements) != -1){
                array_push($statements, $state);
            }
        }

        // check type
        $arrFilter = array();
        foreach($statements as $statement){

            $payment_date = $statement['payslip']->payment_date;
            $paymentDate = new DateTime($payment_date);
            $today = new DateTime('now');
            $diff = $today->diff($paymentDate);

            if($params['type'] == 'Today'){
                if($diff->days == 0)
                    array_push($arrFilter, $statement);
            }
            elseif($params['type'] == 'Yesterday'){
                if($diff->days == 1)
                    array_push($arrFilter, $statement);
            }
            elseif($params['type'] == 'This week'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    $weekday = (int)$today->format('w');
                    if($diff->days <= $weekday)
                        array_push($arrFilter, $statement);
                }
            }
            elseif($params['type'] == 'This month'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    array_push($arrFilter, $statement);
                }
            }
            elseif($params['type'] == 'This year'){
                if($diff->y == 0) {
                    array_push($arrFilter, $statement);
                }
            }
            elseif($params['type'] == 'Custom'){

                $startDate = new DateTime($params['fnStart']);
                $endDate = new DateTime($params['fnEnd']);
                if(($paymentDate >= $startDate) && ($paymentDate <= $endDate))
                    array_push($arrFilter, $statement);
            }
            else {
                array_push($arrFilter, $statement);
            }
        }

        die(json_encode(['success' => 1, 'items' => $arrFilter]));
    }

    // ----------------------------------------------------------------------------------------
    // create document
    // ----------------------------------------------------------------------------------------

    public function showCreateDocument()
    {
        // get customers with invoices
        $arrCustomers = array();
        $customers = DB::table('users')->select()->get();
        foreach($customers as $customer){
            if($customer->staff_id == '-1'){
                $invoices = $this->getAllInvoices($customer->id);
                $customer->invoices = $this->getUnpaidInvoices($invoices);
                array_push($arrCustomers, $customer);
            }
        }

        // get bookings
        $this->view_datas['bookings'] = DB::table('order_client_info')->get();
        $this->view_datas['customers'] = $arrCustomers;
        $this->view_datas['cleaners'] = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0']])->get();
        return view("admin.{$this->platform}.document", ['datas'=>$this->view_datas]);
    }

    public function getUnpaidInvoices($invoices)
    {
        $arrInvoices = array();
        foreach($invoices as $invoice){
            if($invoice->status == '0')
                array_push($arrInvoices, $invoice);
        }

        return $arrInvoices;
    }

    // ----------------------------------------------------------------------------------------
    // show potential customers
    // ----------------------------------------------------------------------------------------

    public function getPotentialCustomers()
    {
        Session::put('menu', $this->menu);

        // delete registered users from potential customers
        $customers = DB::table('guest')->get();
        foreach($customers as $customer){
            $reg_customer = DB::table('users')->where('email', $customer->email)->first();
            if($reg_customer != null){
                if(($reg_customer->staff_id == '-1')){
                    DB::table('guest')->where('id', $customer->id)->delete();
                }
            }
        }

        // return
        $this->view_datas['customers'] = DB::table('guest')->get();
        return view("admin.{$this->platform}.potential", ['datas'=>$this->view_datas]);
    }

    public function getDeletePotentialCustomer($id)
    {
        DB::table('guest')->where('id', $id)->delete();
        die(json_encode(['success' => 1]));
    }

    public function sendEmail(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required',
        ];
    
        // Validate the request
        $validatedData = $request->validate($rules);

        $params = $request->all();

        // email address of support team
        $setting = Setting::findById(1);

        // send message
        $from = $setting->adminEmail;
        $to = $params['email'];
        $subject = $params['subject'];
        $message = $params['message'];
        
        // header
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1" . "\r\n";
        $headers .= 'From: ' . $from . "\r\n" . 'Reply-To: ' . $from . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        
        // send
        mail ($to, $subject, $message, $headers);
        return redirect()->route('admin.customer.index')->with('success', 'Mail successfully sent');
    }
}