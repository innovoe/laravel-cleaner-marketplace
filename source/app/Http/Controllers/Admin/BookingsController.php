<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.27
 * Time: PM 9:36
 */

namespace App\Http\Controllers\Admin;


use App\Models\Services;
use App\Models\StaffCommission;
use Illuminate\Http\Request;
use Session;
use DB;
use DateTime;
use App\Models\Bookings;
use App\Models\Staffs;
use App\Models\Setting;
use App\Models\Payment;
use App\Models\Card;

use Stripe\Balance;
use Stripe\PaymentIntent;
use Stripe\Payout;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Charge;
use Stripe\Token;
use Stripe\Transfer;
use Mail;

class BookingsController extends AdminController
{

    public function __construct()
    {
        $this->platform = 'bookings';
        $this->menu = 'bookings';
        parent::__construct();
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);

        $this->view_datas['date'] = '';
        $this->view_datas['bookings'] = Bookings::getAllBookings();
        return parent::index($request);
    }

    public function calendar()
    {
        Session::put('menu', $this->menu);
        $this->view_datas['years'] = Bookings::getBookingYears();
        $this->view_datas['bookings'] = Bookings::getAllBookings();
        return view("admin.bookings.calendar", ['datas' => $this->view_datas]);
    }

    public function getBookingsByDate(Request $request, $date)
    {
        $this->view_datas['bookings'] = Bookings::getBookingsByDate($date);
        $this->view_datas['date'] = $date;
        return parent::index($request);
    }

    public function getBookingCount(Request $request)
    {
        $result = Bookings::getBookingCount();
        die(json_encode(['success' => 1, 'active' => $result['active'], 'cancel' => $result['cancels'], 'all' => $result['all']]));
    }

    // get addons with order_id
    public function getAddons($order_id)
    {
        $addons = Bookings::getAddons($order_id);
        die(json_encode(['success' => 1, 'addons' => $addons]));
    }

    // get methods with order_id
    public function getMethods($order_id)
    {
        $methods = Bookings::getMethods($order_id);
        die(json_encode(['success' => 1, 'methods' => $methods]));
    }

    // --------------------------------------------------------------------------------------------------------
    // Booking detail
    // --------------------------------------------------------------------------------------------------------

    public function getDetail($order_id)
    {
        // get cleaner id
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();
        $this->view_datas['cleaner'] = DB::table('admin_info')->where('id', $booking->staff_ids)->first();

        // customer
        $billing = DB::table('order_client_info')->where('client_id', $booking->client_id)->first();
        $customer = DB::table('users')->where('id', $booking->client_id)->first();

        if ($billing != null) {
            $customer->billing_address = ($billing->billing_address != '') ? $billing->billing_address : "";
            $customer->company_phone = ($billing->company_phone != '') ? $billing->company_phone : "";
            $customer->vat_number = ($billing->vat_number != '') ? $billing->vat_number : "";
            $customer->register_number = ($billing->register_number != '') ? $billing->register_number : "";
            $customer->purchase_order = ($billing->purchase_order != '') ? $billing->purchase_order : "";
            if ($billing->billing_address != '') {
                $customer->address = $billing->billing_address;
            }
        }

        $this->view_datas['customer'] = $customer;

        // cleaners
        $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0'], ['id', '<>', $booking->staff_ids]])->get();
        $this->view_datas['cleaners'] = $this->getCleanerDetail($cleaners);

        // setting
        $this->view_datas['setting'] = Setting::select()->where([['id', '=', '1']])->first();

        // invoice
        $invoice = DB::table('invoices')->where('booking_id', $order_id)->first();
        if ($invoice == null)
            $this->view_datas['invoice'] = 'Not';
        else
            $this->view_datas['invoice'] = 'Invoiced';

        // booking information
        $this->view_datas['service'] = Services::findById($booking->service_id);
        $this->view_datas['order_date'] = $booking->booking_date_time;
        $this->view_datas['order_id'] = $order_id;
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

        // services
        $this->view_datas['methods'] = Bookings::getMethods($order_id);
        $this->view_datas['addons'] = Bookings::getAddons($order_id);

        // booking dates
        $this->view_datas['dates'] = Bookings::getBookingDates($booking);
        $this->view_datas['cancelFee'] = $booking->cancellation_fee;
        $day_of_week                   = $booking->booked_days;
        $day_of_week                   = explode(',', $day_of_week);

        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);
        $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'booking_form.pdf';
        $this->view_datas['downloadUrl'] = "";

        if ($booking->cancellation_fee == null && !in_array(-2, $day_of_week)) {
            $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'booking_form.pdf';
            $fileName    = 'booking_form.pdf';
        }elseif ($booking->cancellation_fee != null) {
            $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'customer_cancelled_booking.pdf';
            $fileName    = 'customer_cancelled_booking.pdf';
        }elseif(!in_array(-2, $day_of_week)){
            $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'cancelled_booking.pdf';
            $fileName    = 'cancelled_booking.pdf';
        }

        if (\File::exists($bookingFile)) {
            $this->view_datas['downloadUrl'] = asset('source/storage/app/public/bookings/'.$order_id.'/'.$fileName);
            //asset('source/storage/app/public/'.$id.'/'.$details->document_front)
        }
        $this->view_datas['note_by_cleaner']  = $booking->note_by_cleaner;

        // return view
        return view("admin.bookings.detail", ['datas' => $this->view_datas]);
    }

    // --------------------------------------------------------------------------------------------------------
    // Cancel Booking
    // --------------------------------------------------------------------------------------------------------

    public function getCancelBooking($order_id)
    {
        Bookings::cancelBooking($order_id, 'Admin cancelled this booking.', 'CS');
        return redirect('admin/bookings/detail/' . $order_id);
    }

    public function getCancelDayBooking($order_id, $day, $mode)
    {
        $params = array('cancelBook' => $order_id, 'cancelMode' => $mode, 'cancelDay' => $this->getDayOffset($day));
        Bookings::cancelBookingDay($params);
        return redirect('admin/bookings/detail/' . $order_id);
    }

    // --------------------------------------------------------------------------------------------------------
    // Complete Booking
    // --------------------------------------------------------------------------------------------------------

    public function getCompleteBooking($order_id)
    {
        Bookings::completeBooking($order_id);
        return redirect('admin/bookings/detail/' . $order_id);
    }

    public function getCompleteDayBooking($order_id, $day)
    {
        $params = array('order_id' => $order_id, 'day' => $this->getDayOffset($day));
        Bookings::completeBookingDay($params);
        return redirect('admin/bookings/detail/' . $order_id);
    }

    public function getDayOffset($strDay)
    {
        $arrDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return array_search($strDay, $arrDays);
    }

    // --------------------------------------------------------------------------------------------------------
    // Cleaner Assign
    // --------------------------------------------------------------------------------------------------------

    public function getCleanerDetail($cleaners)
    {
        $arrCleaner = array();
        foreach ($cleaners as $cleaner) {
            $detail = DB::table('staff_detail')->where('staff_id', $cleaner->id)->first();
            $questions = DB::table('staff_questions')->where('staff_id', $cleaner->id)->get();
            $cleaner->detail = $detail;
            $cleaner->questions = $questions;
            array_push($arrCleaner, $cleaner);
        }

        return $arrCleaner;
    }

    // assign
    public function postAssign(Request $request)
    {
        $params = $request->only('order_id', 'cleaner_id');
        Bookings::assignCleaner($params['order_id'], $params['cleaner_id']);
        die(json_encode(['success' => 1]));
    }

    // filter by Date
    public function postFilter(Request $request)
    {
        // get params
        $params = $request->only('type', 'fnStart', 'fnEnd');

        // get bookings
        $bookings = Bookings::getAllBookings();
        $setting  = Setting::select()->where([['id', '=', '1']])->first();

        // check order date
        $arrFilter = array();
        foreach ($bookings as $booking) {

            $invoiceDate = "";
            $booking->last_time = $setting->last_time;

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

            if ($params['type'] == 'Today') {
                if ($diff->days == 0)
                    array_push($arrFilter, $booking);
            } elseif ($params['type'] == 'Yesterday') {
                if ($diff->days == 1)
                    array_push($arrFilter, $booking);
            } elseif ($params['type'] == 'This week') {
                if (($diff->y == 0) && ($diff->m == 0)) {
                    $weekday = (int)$today->format('w');
                    if ($diff->days <= $weekday)
                        array_push($arrFilter, $booking);
                }
            } elseif ($params['type'] == 'This month') {
                if (($diff->y == 0) && ($diff->m == 0)) {
                    array_push($arrFilter, $booking);
                }
            } elseif ($params['type'] == 'This year') {
                if ($diff->y == 0) {
                    array_push($arrFilter, $booking);
                }
            } elseif ($params['type'] == 'Custom') {

                $startDate = new DateTime($params['fnStart']);
                $endDate = new DateTime($params['fnEnd']);
                if (($bookingDate >= $startDate) && ($bookingDate <= $endDate))
                    array_push($arrFilter, $booking);
            } else {
                array_push($arrFilter, $booking);
            }
        }

        die(json_encode(['success' => 1, 'items' => $arrFilter]));
    }

    // --------------------------------------------------------------------------------------------------------
    // Using cron job on siteground.com, automate to scan booking weekend 12:00
    // --------------------------------------------------------------------------------------------------------

    public function getScanBookings(Request $request)
    {
        $todayDate = new DateTime();

        $arrBooking = Bookings::getBookingsByStatus('A');
        foreach ($arrBooking as $booking) {

            // check if booking date was passed
            $orderDate = new DateTime($booking->order_date);
            if ($orderDate <= $todayDate) {

                // booking price
                $count = sizeof(Bookings::getBookingDates($booking));
                $total = $booking->booking_amount * $count;

                // card
                $card = Card::getCard($booking->customer_email);
                if ($card) {

                    if ($this->chargeBooking($card->token_id, $total, $booking->customer_email)) {

                        // create new booking
                        $params = array('order_id' => $booking->order_id, 'invoice_id' => $booking->invoice->id, 'amount' => $total);
                        Bookings::savePayment($params);

                    } else {
                        // send request for booking payment
                        Bookings::requestPayment($booking->customer_email, $booking->order_id);
                    }
                }
            }
        }
    }

    // --------------------------------------------------------------------------------------------------------
    // Charge money from client using stripe
    // --------------------------------------------------------------------------------------------------------

    public function chargeBooking($token_id, $total, $email)
    {
        // set api key for stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));                          // Dale

        // create stripe customer
        $stripeCustomer = Customer::create(array(
            'email' => $email,
            'source' => $token_id
        ));

        // charge from client
        $charge = Charge::create(array(
            'customer' => $stripeCustomer,
            'amount' => $total * 100,
            'currency' => 'gbp'
        ));

        return $charge;
    }

    // --------------------------------------------------------------------------------------------------------
    // Send money from stripe account to cleaner's card
    // --------------------------------------------------------------------------------------------------------

    public function getMonthlyPayment()
    {
        // get commission of cleaners...(status=> 0: not working, 1: worked, 2: paid)
        $arrCommission = StaffCommission::readAllStaffCommision();
        foreach ($arrCommission as $commission) {

            // get total
            $bookings = Bookings::getBookingsByOrderId($commission->order_id);
            $booking = $bookings[0];
            $count = 6; //sizeof(Bookings::getBookingDates($booking));
            $total = $commission->total_commission * $count * 100;

            // get card number of cleaner
            //$card = Card::getCard();

            // send payment to cleaner for total price
            //$this->getPayToCard($card, $total);
        }
    }

    // --------------------------------------------------------------------------------------------------------
    // Pay to connected account id
    // --------------------------------------------------------------------------------------------------------

    public function payConnectedAccount()
    {
        // set api key for stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));                              // kirtjin

        Transfer::create([
            "amount" => 400,
            "currency" => "gbp",
            "destination" => "acct_1FgRPmJMo5IQK49p",                         // kirtjin's account 1
            "transfer_group" => "ORDER_95"
        ]);
    }

    // --------------------------------------------------------------------------------------------------------
    // Pay to cleaner with card
    // --------------------------------------------------------------------------------------------------------

    public function pay()
    {
        $customer = Customer::create(array(
            "description" => "Customer for payout"
        ));

        $customer_id = $customer->id;
        $customer = Customer::retrieve($customer_id);


        $bank_data = Token::create(array(
            "bank_account" => array(
                "country" => "UK",
                "currency" => "gbp",
                "account_holder_name" => "Charlotte Thomas",
                "account_holder_type" => "individual",
                "routing_number" => "110000000",
                "account_number" => "000123456789"
            )
        ));

        $bank_token = $bank_data->id;
        $bank_account = $customer->sources->create(array("source" => $bank_token));
        $payout_data = Payout::create(array(
            "amount" => 100,
            "currency" => "usd",
        ));
    }

    public function sendBookingEmail(Request $request){
        $setting    = Setting::findById(1);
        $from       = $setting->senderEmail;
        $to         = $request->to;
        $cc         = $request->cc;
        $subject    = $request->subject;
        $body       = $request->email_text;
        $order_id   = $request->order_id;
        $view       = $request->view;
        $attachFile = "";

        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);
        if ($view == 'booking_detail') {
            if ($booking->cancellation_fee == null && !in_array(-2, $day_of_week)) {
                $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'booking_form.pdf';
                $fileName    = 'booking_form.pdf';
            }elseif ($booking->cancellation_fee != null) {
                $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'customer_cancelled_booking.pdf';
                $fileName    = 'customer_cancelled_booking.pdf';
            }elseif(!in_array(-2, $day_of_week)){
                $bookingFile = $destinationPath .DIRECTORY_SEPARATOR.'cancelled_booking.pdf';
                $fileName    = 'cancelled_booking.pdf';
            }
            $documentFile = $destinationPath .DIRECTORY_SEPARATOR. $fileName;
        }else{
            $documentFile = $destinationPath .DIRECTORY_SEPARATOR. 'invoice_form.pdf';
        }

        if (\File::exists($documentFile)) {
            $attachFile = $documentFile;
        }

        $emailData = array(
            'from'       => $from, 
            'name'       => "kellbell Service",
            'to'         => $to,
            'cc'         => $cc,
            'subject'    => $subject,
            'attachFile' => $attachFile,
        );

        $data['body'] = $body;

        Mail::send('customer.booking.custom_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            if (!empty($emailData['cc'])) {
                $message->cc($emailData['cc']);
            }
            if (!empty($emailData['attachFile'])) {
                $message->attach($emailData['attachFile']);
            }
            $message->from($emailData['from'], $emailData['name']);
        });

        return redirect()->back()->with('success', 'Email has been sent');
    }

    public function getCleanerNote(Request $request){
        $dataNote    = DB::table('bookings')->select('note_by_cleaner')->where('order_id', $request->booking_id)->first();
        $cleanerNote = $dataNote->note_by_cleaner;

        if ($request->mode == 'view') {
            $cleanerNote = '<pre>'.$cleanerNote.'</pre>';
        }

        die(json_encode(['success' => 1, 'note' => $cleanerNote]));   
    }

    public function cancelBooking($order_id){
       Bookings::cancelBooking($order_id, 'Admin cancelled this booking.', 'CC');
       return redirect()->back()->with('success', ['Booking has been cancelled']);
    }

    public function cancelRepeatBooking(Request $request){
        $params = array();
        parse_str($request->formData, $params);

        if (isset($params['cancel_today'])) {
            Bookings::cancelBooking($params['cancelBookId'], 'Admin cancelled this booking', 'CC');
            die(json_encode(['success' => 1]));
        }else{
            Bookings::cancelBooking($params['cancelBookId'], 'Admin cancelled this booking', 'A', $params['cancel_date_from']);
            die(json_encode(['success' => 1]));
        }
    }
}