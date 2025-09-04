<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 8/22/2018
 * Time: 3:41 PM
 */

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Admin\BookingsController;
use App\Models\Card;
use App\Models\StaffCommission;
use App\Models\Staffs;
use App\Models\User;
use App\Models\VoucherUsers;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Hash;
use Session;
use DateTime;
use App\Models\Bookings;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\Services;
use App\Models\StaffDetails;
use Mail;
use PDF;


class ProfileController extends CustomerController{

    protected $platform = 'customer';

    public function index($id)
    {
		//echo $id;
        Session::put('menu', 'account');

        // switch profile
        if(Auth::user()->staff_id == '-1'){

            // customer profile
            $this->view_datas['active']         = $id;
            $this->view_datas['setting']        = Setting::select()->where([['id', '=', '1']])->first();
            $this->view_datas['repeatUpcoming'] = $this->getBookingByCategory('upcoming', 'repeat');
            $this->view_datas['repeatPrevious'] = $this->getBookingByCategory('previous', 'repeat');
            $this->view_datas['onceUpcoming']   = $this->getBookingByCategory('upcoming', 'once');
            $this->view_datas['oncePrevious']   = $this->getBookingByCategory('previous', 'once');
            $this->view_datas['locations']      = $this->getLocations(Bookings::getBookingsByCustomer(Auth::user()->id));
            $this->view_datas['card']           = Card::getCard(Auth::user()->email);
            $this->view_datas['stripe_detail']  = DB::table('stripe_detail')->where('userid', Auth::user()->id)->first();
            $this->view_datas['vouchers']       = $vouchers = VoucherUsers::getVouchersByUser(Auth::user()->email);
            $this->view_datas['current_year']   = date("Y");
            $redeemed_vouchers                  = array();
            $i                                  = 0;

            if (count($vouchers) > 0) {
                foreach ($vouchers as $key => $value) {
                    $reredeemed = $value->code->times - $value->times;
                    if ($reredeemed > 0) {
                        $redeemed_vouchers[$i]['voucher_mode'] = $value->code->voucher_mode;
                        $redeemed_vouchers[$i]['name']         = $value->code->name;
                        $redeemed_vouchers[$i]['price']        = $value->code->price;
                        $redeemed_vouchers[$i]['percent']      = $value->code->percent;
                        $redeemed_vouchers[$i]['hourRate']     = $value->code->hourRate;
                        $redeemed_vouchers[$i]['used']         = $reredeemed;
                        $redeemed_vouchers[$i]['times']        = $value->code->times;
                        $redeemed_vouchers[$i]['fnStart']      = $value->code->fnStart;
                        $redeemed_vouchers[$i]['fnEnd']        = $value->code->fnEnd;
                        $i++;
                    }
                }
            }

            $this->view_datas['used_vouchers']  = $redeemed_vouchers;
					
			//getting data where status is completed
            $repeatCancelresult = DB::table('bookings')->where('booking_status', '=', 'CO')->where('howOften', '>', 0)->where('client_id', '=', Auth::user()->id)->get();
            $this->view_datas['repeatBookingComplete'] = Bookings::getBookings($repeatCancelresult);    
    
            $repeatResultcancel = DB::table('bookings')->where('booking_status', '=', 'CC')
                                                 ->orWhere('booking_status', '=', 'CS')->where('howOften', '>', 0)->where('client_id', '=', Auth::user()->id)->get();   
            $this->view_datas['repeatBookingCancel'] = Bookings::getBookings($repeatResultcancel);


            //getting data where status is completed onceoff
            $onceCancelresult = DB::table('bookings')->where('booking_status', '=', 'CO')->where('howOften', '=', 0)->where('client_id', '=', Auth::user()->id)->get();
            $this->view_datas['onceBookingComplete'] = Bookings::getBookings($onceCancelresult);    
    
            $onceResultcancel = DB::table('bookings')->where('booking_status', '=', 'CC')
                                                 ->orWhere('booking_status', '=', 'CS')->where('howOften', '=', 0)->where('client_id', '=', Auth::user()->id)->get();   
            $this->view_datas['onceBookingCancel'] = Bookings::getBookings($onceResultcancel);
			
			// years
            $arrYears = array();
            for($i = 2000; $i < 2100; $i++)
                array_push($arrYears, $i);
            $this->view_datas["years"] = $arrYears;

            $this->view_datas['customerId'] = $customerId = Auth::user()->id;
            $strSql = "select * from ct_ticket Where id IN (select MAX(id) from ct_ticket GROUP BY chat_id) AND customer_id = '".$customerId."' ORDER BY created_at DESC";
            $this->view_datas['ticketData'] = DB::select($strSql);

            return view("{$this->platform}.profile.index", ['datas' => $this->view_datas]);

        } else {

            // cleaner profile
            $this->view_datas['cleaner'] = Staffs::findById(Auth::user()->staff_id);
            $this->view_datas['setting'] = Setting::select()->where([['id', '=', '1']])->first();
            $this->view_datas['years']   = Bookings::getBookingYears();
            $this->view_datas['upcoming'] = $this->getBookingByCategory('upcoming');
            $this->view_datas['previous'] = $this->getBookingByCategory('previous');
            $this->view_datas['bookings'] = Bookings::getBookingsByCleaner(Auth::user()->staff_id);
            $this->view_datas['payslips'] = $this->getPayslips(Auth::user()->staff_id);
            $this->view_datas['details'] = StaffDetails::select()->where('staff_id', Auth::user()->staff_id)->first();
            $this->view_datas['messages'] = $this->getMessages(Bookings::getAllBookings());
			
            //today's booking
            $this->view_datas['bookings_of_the_cleaner'] = Bookings::getBookingsByCleanerAndToday(Auth::user()->staff_id);
        }
			
        return view("{$this->platform}.profile.staff", ['datas' => $this->view_datas]);
    }
	
	//get caldender 
	 public function showCalender()
    {
		
       //echo "here";
	    $this->view_datas['cleaner'] = Staffs::findById(Auth::user()->staff_id);
            $this->view_datas['setting'] = Setting::select()->where([['id', '=', '1']])->first();
            $this->view_datas['years']   = Bookings::getBookingYears();
            $this->view_datas['upcoming'] = $this->getBookingByCategory('upcoming');
            $this->view_datas['previous'] = $this->getBookingByCategory('previous');
            $this->view_datas['bookings'] = Bookings::getBookingsByCleaner(Auth::user()->staff_id);
            $this->view_datas['payslips'] = $this->getPayslips(Auth::user()->staff_id);
            $this->view_datas['details'] = StaffDetails::select()->where('staff_id', Auth::user()->staff_id)->first();
            $this->view_datas['messages'] = $this->getMessages(Bookings::getAllBookings());
			
            //today's booking
            $this->view_datas['bookings_of_the_cleaner'] = Bookings::getBookingsByCleanerAndToday(Auth::user()->staff_id);
			
        return view("{$this->platform}.profile.calender", ['datas' => $this->view_datas]);
	}
	

    // get locations of bookings
    public function getLocations($bookings)
    {
        $arrLocations = array();
        foreach($bookings as $booking){
            $bAvailable = false;
            foreach($arrLocations as $location){
                if($booking->customer_address == $location->customer_address)
                    $bAvailable = true;
            }

            if(!$bAvailable)
                array_push($arrLocations, $booking);
        }

        return $arrLocations;
    }

    public function google_map_for_directions(Request $request){
        return view("{$this->platform}.profile.directions", ['cleanerlat'=> $request->cleanerlat, 'cleanerlng'=> $request->cleanerlng, 'customerlat'=> $request->customerlat, 'customerlng'=> $request->customerlng, 'customeraddress'=> $request->customeraddress, 'cleaneraddress'=> $request->cleaneraddress]);
    }

    // get messages from booking list
    public function getMessages($bookings)
    {
        $arrBooking = array();

        // get notifications
        foreach($bookings as $booking){
            if($booking->staff_ids == Auth::user()->staff_id){
                if($booking->read_status != 'D')
                    array_push($arrBooking, $booking);
            }
        }

        return $arrBooking;
    }

    // get bookings for upcoming, previous
    public function getBookingByCategory($category, $type = null)
    {
        $arrBookings = array();
        $today = new DateTime();

        // get bookings
        $bookings = Bookings::getBookingsByCustomer(Auth::user()->id, $type);
        if(Auth::user()->staff_id != '-1')
            $bookings = Bookings::getBookingsByCleaner(Auth::user()->staff_id);

        // filter by date for upcoming and previous
        foreach($bookings as $booking){

            // date diff
            $bookingDate = new DateTime($booking->booking_date_time);
            $toDate = "";
            if (!empty($booking->day_to_cancel)) {
                $toDate = new DateTime($booking->day_to_cancel);
            }

            // get commission
            $commission = StaffCommission::check_staff_commision_payment($booking->order_id);
            if(sizeof($commission) > 0){
                $booking->commission = $commission[0]->total_commission;
            } else {
                $booking->commission = 0;
            }

            // check if booking is upcoming or previous
            if($category == 'upcoming'){
                if($bookingDate >= $today)
                    array_push($arrBookings, $booking);
            } else {
                if($bookingDate < $today){
                    array_push($arrBookings, $booking);
                }
            }
        }

        return $arrBookings;
    }

    // save profile details
    public function postProfileSave(Request $request)
    {
       
		$params = $request->all();
		
        $customer = Customer::findById(Auth::user()->id);
        $customer->fill($this->checkValues($params));
        if($customer->save()){
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['error' => 1]));
        }
    }

    public function checkValues($params)
    {
        $customer = Customer::findById(Auth::user()->id);

        // account
        if(is_null($params['first_name']))
            $params['first_name'] = $customer->first_name;
        if(is_null($params['last_name']))
            $params['last_name'] = $customer->first_name;
        if(is_null($params['phone']))
            $params['phone'] = $customer->phone;
        if(is_null($params['address']))
            $params['address'] = $customer->address;
		if(is_null($params['newsletter_check']))
            $params['newsletter_check'] = $customer->newsletter_check;

        // company
        if(is_null($params['company_phone']))
            $params['company_phone'] = $customer->company_phone;
        if(is_null($params['billing_address']))
            $params['billing_address'] = $customer->billing_address;
        if(is_null($params['vat_number']))
            $params['vat_number'] = $customer->vat_number;
        if(is_null($params['register_number']))
            $params['register_number'] = $customer->register_number;
        if(is_null($params['purchase_order']))
            $params['purchase_order'] = $customer->purchase_order;
		if(is_null($params['purchase_order']))
            $params['company_email'] = $customer->company_email;

        return $params;
    }

    // cancel booking
    public function postCancelBooking(Request $request)
    {
        $params = array();
        parse_str($request->formData, $params);

        if ($params['mode'] == 'single') {
            if ($request->afterBufferTime == 1) {
                $cancelTime       = new DateTime();
                $strTime          = $cancelTime->format("Y-m-d H:m");
                $setting          = Setting::findById(1);
                $cancellation_fee = $setting->cancellation_fee;
                $invoiceDetail    = DB::table('invoices')->where('booking_id', $params['cancelBookId'])->first();
                $amount           = $invoiceDetail->amount;
                $cancelFee        = $amount*$cancellation_fee/100;
                $query = DB::table('bookings')->where('order_id', $params['cancelBookId'])
                        ->update(['reject_reason' => $params['reject_reason'], 'reject_time' => $strTime, 'cancellation_fee' => $cancelFee]);

                $this->createCustomerCancelPDF($params['cancelBookId']);
                $this->sendCustomerCancelEmail($params['cancelBookId'], $cancelFee);
            }else{
                Bookings::cancelBooking($params['cancelBookId'], $params['reject_reason'], 'CC');
            }
            die(json_encode(['success' => 1]));
        }else{

            if (!isset($params['cancel_today']) && empty($params['cancel_date_from']) ) {
                die(json_encode(['success' => 0]));
            }

            if (isset($params['cancel_today'])) {
                Bookings::cancelBooking($params['cancelBookId'], $params['reject_reason'], 'CC');
                die(json_encode(['success' => 1]));
            }else{
                Bookings::cancelBooking($params['cancelBookId'], $params['reject_reason'], 'A', $params['cancel_date_from']);
                die(json_encode(['success' => 1]));
            }

        }
    }

    // cancel booking day
    public function postCancelBookingDay(Request $request)
    {
        $params               = array();
        parse_str($request->formData, $params);
        $date                 = DateTime::createFromFormat('Y-m-d', $params['cancel_date_from']);
        $day                  = $date->format('l');
        $params['cancelDay']  = $this->getDayNumber($day);
        $params['cancelMode'] = $request->mode;

        Bookings::cancelBookingDay($params);


        // return
        die(json_encode(['success' => 1]));
    }

    // -----------------------------------------------------------------------------------
    // getBooking by Date
    // -----------------------------------------------------------------------------------

    public function getBookingsByDate($date)
    {
        $bookings = Bookings::getBookingsByDate($date);
        foreach($bookings as $booking){

            // get commission
            $commission = StaffCommission::check_staff_commision_payment($booking->order_id);
            if($commission != null)
                $booking->commission = $commission[0]->total_commission;
            else
                $booking->commission = 0;
        }

        die(json_encode(['success' => 1, 'bookings'=>$bookings]));
    }

    // Booking detail
    public function getBookingDetail($order_id)
    {
        // get booking
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();

        // billing
        $billing = DB::table('order_client_info')->where('client_id', $booking->client_id)->first();

        // customer
        $customer = DB::table('users')->where('id', $booking->client_id)->first();
        $customer->billing_address = $billing->billing_address;
        $customer->company_phone = $billing->company_phone;
        $customer->vat_number = $billing->vat_number;
        $customer->register_number = $billing->register_number;
        $customer->purchase_order = $billing->purchase_order;
        if($billing->billing_address != ''){
            $customer->address = $billing->billing_address;
        }

        $datas['customer'] = $customer;
        $datas['service'] = Services::findById($booking->service_id);

        // booking detail
        $datas['order_date'] = $booking->booking_date_time;
        $datas['booking_status'] = Bookings::getBookingStatus($booking->booking_status);
        $datas['booking_times'] = $booking->booking_times;
        $datas['booking_often'] = $booking->howOften;
        $datas['booking_total'] = $booking->booking_total;
        $datas['booking_amount'] = $booking->booking_amount;
        $datas['service_amount'] = $booking->service_amount;
        $datas['booking_discount'] = $booking->booking_discount;
        $datas['booking_discount_percent'] = $booking->booking_discount_percent;
        $datas['booking_fee'] = $booking->booking_fee;
        $datas['booking_vat'] = $booking->vat_rate;
        $datas['booking_vat_val'] = $booking->booking_vat;
        $datas['sunday_premium'] = $booking->sunday_premium;
        $datas['sunday_premium_percent'] = $booking->sunday_premium_percent;
        $datas['voucher_id'] = $booking->voucher_id;
        $datas['voucher_rate'] = $booking->voucher_rate;
        $datas['dates'] = Bookings::getBookingDates($booking);

        // method, addons
        $datas['methods'] = Bookings::getMethods($order_id);
        $datas['addons'] = Bookings::getAddons($order_id);

        // return
        die(json_encode(['success' => 1, 'info'=> $datas]));
    }

    // ----------------------------------------------------------------------------------------
    // get payslip of special cleaner
    // ----------------------------------------------------------------------------------------

    public function getPayslips($id)
    {
        // get bookings
        $bookings = DB::table('bookings')->where('staff_ids', $id)->get();
        $payslips = array();

        foreach($bookings as $booking){
            $payslip = DB::table('staff_commission')->where('order_id', $booking->order_id)->first();
            if($payslip != null) {
                $payslip->payment_date = date("Y-m-t H:i:s", strtotime($payslip->payment_date));
                $invoice = DB::table('invoices')->where('booking_id', $booking->order_id)->first();
                if($invoice != null)
                    $payslip->invoice_id = $invoice->id;
                else
                    $payslip->invoice_id = '- - - -';

                if(in_array($payslip, $payslips) != -1)
                    array_push($payslips, $payslip);
            }
        }

        return $payslips;
    }

    // -----------------------------------------------------------------------------------
    // save setting for cleaner profile
    // -----------------------------------------------------------------------------------

    public function postSaveSetting(Request $request)
    {
        $params = $request->only('work_days', 'miles', 'notify_val', 'unavailable_dates');
        DB::table('staff_detail')->where('staff_id', Auth::user()->staff_id)
                                 ->update(['notification' =>$params['notify_val'], 'miles'=> $params['miles'], 'work_days'=>$params['work_days'], 'unavailable_days' => $params['unavailable_dates']]);
        die(json_encode(['success' => 1]));
    }

    // -----------------------------------------------------------------------------------
    // change read status of booking
    // -----------------------------------------------------------------------------------

    public function postUpdateReadStatus(Request $request)
    {
        $params = $request->only('order_id', 'status');

        // update status
        $status = 'D';
        if($params['status'] == 'U')
            $status = 'R';
        DB::table('bookings')->where('order_id', $params['order_id'])->update(['read_status' => $status]);
        die(json_encode(['success' => 1]));
    }

    public function postChangePassword(Request $request){

        $user = Auth::user();
        $this->validate($request, [
            'old_password'     => 'required',
            'new_password'     => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);


        $data = $request->all();
        $user = User::find($user->id);

        if(!Hash::check($data['old_password'], $user->password)){
            return back()
                ->with('failed','The specified password does not match the database password');
        }else{

            User::where('id', $user->id)->update(['password' => Hash::make($data['new_password'])]);
            return back()->with('success','Password updated successfully');
        }
    }

    public function check_in_out(Request $request){

        $now           = Carbon::now();
        $booking_id    = $request->booking_id;
        $result        = 0;
        $bookingDetail = DB::table('bookings')->where('order_id', $booking_id)->first();
        $bookingTime   = $bookingDetail->booking_date_time;

        if ($request->flag == 0){  // check in
           /* $lastTime = strtotime("+15 minutes", strtotime($bookingTime));
            $lastTime = date('Y-m-d h:i:s', $lastTime);
            if ($lastTime <= $now) {
                $time    = new DateTime($bookingTime);
                $diff    = $time->diff(new DateTime());
                $minutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

                if ($minutes > 60) {
                    $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                    $lateTime = $hours.'&nbsp; Hours';
                }else{
                    $lateTime = $minutes.'&nbsp; minutes';
                }
                $this->sendEmail($booking_id, 'check_in', $lateTime);
            }*/
            DB::table('bookings')->where('order_id', $booking_id)->update(['started_at' => $now]);
            $result = 1;
        }

        if ($request->flag == 1){ // check out
            /*$addHours   = $bookingDetail->booking_times;
            $addedHours = date('Y-m-d h:i:s', strtotime("+".$addHours. " hours", strtotime($bookingTime)));
            $time       = new DateTime($bookingTime);
            $diff       = $time->diff(new DateTime($bookingDetail->started_at));
            $minutes    = ($diff->h * 60) + $diff->i;

            if ($minutes > 60) {
                $hours         = intdiv($minutes, 60).':'. ($minutes % 60);
                $hoursArray    = explode(':', $hours);
                $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$hoursArray[0]. " hours +".$hoursArray[1]. " minutes", strtotime($addedHours)));
            }else{
                $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$minutes. " minutes", strtotime($addedHours)));
            }


            $earlyOutTime = date('Y-m-d h:i:s', strtotime("-15 minutes", strtotime($actualOutTime)));

            if ($earlyOutTime >= $now->format('Y-m-d h:i:s')) {
                $outTime      = new DateTime($actualOutTime);
                $diff         = $outTime->diff(new DateTime($now->format('Y-m-d h:i:s')));
                $earlyMinutes = ($diff->h * 60) + $diff->i;

                if ($earlyMinutes > 60) {
                    $earlyHours = intdiv($earlyMinutes, 60).':'. ($earlyMinutes % 60);
                    $earlyTime  = $earlyHours.'&nbsp; Hours';
                }else{
                    $earlyTime = $earlyMinutes.'&nbsp; minutes';
                }

                $this->sendEmail($booking_id, 'check_out', $earlyTime);
            }*/
            $arrDays       = explode(',', $bookingDetail->booked_days);
            $day           = date('N', strtotime($now->format('Y-m-d')));
            $arrDays[$day] = 7;
            $strDays       = implode(',', $arrDays);

            DB::table('bookings')->where('order_id', $booking_id)->update(['finished_at' => $now, 'booked_days' => $strDays]);

            
            $result = 2;
        }

        die(json_encode(['success' => $result]));
    }

    public function cancel_booking(Request $request){
        $setting           = Setting::findById(1);
        $bufferTime        = $setting->bookCancelTime;
        $booking_id        = $request->booking_id;
        $cancel_reason     = $request->cancel_reason;
        $stuff_id          = $request->stuff_id;
        $bookingDetail     = Bookings::where('order_id', $booking_id)->first();
        $bookingDays       = $bookingDetail->booked_days;
        $bookingDays       = explode(',', $bookingDays);
        $rejectDate        = new DateTime();       
        $reject_date       = $rejectDate->format('Y-m-d');
        $reject_time_hour  = $rejectDate->format('H');
        $bookingDates      = Bookings::getBookingDates($bookingDetail);
        $cancelBookingDate = "";
        $afterBufferTime   = 0;

        if ($bookingDetail->howOften == 0) {
            Bookings::cancelBooking($booking_id, $cancel_reason, 'CS');
        }else{
            foreach ($bookingDates as $value) {
                $date           = new DateTime($value['date']);
                $day_of_week    = date('N', strtotime($value['day']));
                $currentBooking = $date->format('Y-m-d');
                $prevDayDate    = date('Y-m-d',strtotime("-1 days", strtotime($currentBooking)));

                if ($prevDayDate == $reject_date && $reject_time_hour > $bufferTime) {
                    $bookingDays[$day_of_week]  = -2;
                    $bookingDetail->booked_days = implode(',', $bookingDays);
                    $bookingDetail->save();
                    $afterBufferTime            = 1;
                    $this->generateCancelationPDF($bookingDetail->order_id);
                    $this->sendCancelationEmail($bookingDetail->order_id, $date->format('Y-m-d H:i'));
                }
            }
            if ($afterBufferTime == 1) {
                Bookings::cancelBooking($booking_id, $cancel_reason, 'CS');  
            }
        }
        Bookings::cleanerEnableBookingStatus($stuff_id);    

        die(json_encode(['success' => 1]));
    }
	
	public function update_cleaner_status(Request $request){
        //$booking_id = $request->booking_id;
       // $cancel_reason = $request->cancel_reason;
		$stuff_id = $request->stuff_id;
        //Bookings::cancelBooking($booking_id, $cancel_reason, 'CS');
        Bookings::cleanerEnableBookingStatus($stuff_id);
		die(json_encode(['success' => 1]));
    }

    function getProfileReinit(Request $request){
        // customer profile
        $this->view_datas['active']         = 2;
        $this->view_datas['setting']        = Setting::select()->where([['id', '=', '1']])->first();
        $this->view_datas['repeatUpcoming'] = $this->getBookingByCategory('upcoming', 'repeat');
        $this->view_datas['repeatPrevious'] = $this->getBookingByCategory('previous', 'repeat');
        $this->view_datas['onceUpcoming']   = $this->getBookingByCategory('upcoming', 'once');
        $this->view_datas['oncePrevious']   = $this->getBookingByCategory('previous', 'once');
        $this->view_datas['locations']      = $this->getLocations(Bookings::getBookingsByCustomer(Auth::user()->id));
        $this->view_datas['card']           = Card::getCard(Auth::user()->email);
        $this->view_datas['vouchers']       = $vouchers = VoucherUsers::getVouchersByUser(Auth::user()->email);
        $redeemed_vouchers                  = array();
        $i                                  = 0;

        if (count($vouchers) > 0) {
            foreach ($vouchers as $key => $value) {
                $reredeemed = $value->code->times - $value->times;
                if ($reredeemed > 0) {
                    $redeemed_vouchers[$i]['voucher_mode'] = $value->code->voucher_mode;
                    $redeemed_vouchers[$i]['name']         = $value->code->name;
                    $redeemed_vouchers[$i]['price']        = $value->code->price;
                    $redeemed_vouchers[$i]['percent']      = $value->code->percent;
                    $redeemed_vouchers[$i]['hourRate']     = $value->code->hourRate;
                    $redeemed_vouchers[$i]['used']         = $reredeemed;
                    $redeemed_vouchers[$i]['times']        = $value->code->times;
                    $redeemed_vouchers[$i]['fnStart']      = $value->code->fnStart;
                    $redeemed_vouchers[$i]['fnEnd']        = $value->code->fnEnd;
                    $i++;
                }
            }
        }

        $this->view_datas['used_vouchers']  = $redeemed_vouchers;

                
        //getting data where status is completed
        $repeatCancelresult = DB::table('bookings')->where('booking_status', '=', 'CO')->where('howOften', '>', 0)->where('client_id', '=', Auth::user()->id)->get();
        $this->view_datas['repeatBookingComplete'] = Bookings::getBookings($repeatCancelresult);    

        $repeatResultcancel = DB::table('bookings')->where('booking_status', '=', 'CC')
                                             ->orWhere('booking_status', '=', 'CS')->where('howOften', '>', 0)->where('client_id', '=', Auth::user()->id)->get();   
        $this->view_datas['repeatBookingCancel'] = Bookings::getBookings($repeatResultcancel);


        //getting data where status is completed onceoff
        $onceCancelresult = DB::table('bookings')->where('booking_status', '=', 'CO')->where('howOften', '=', 0)->where('client_id', '=', Auth::user()->id)->get();
        $this->view_datas['onceBookingComplete'] = Bookings::getBookings($onceCancelresult);    

        $onceResultcancel = DB::table('bookings')->where('booking_status', '=', 'CC')
                                             ->orWhere('booking_status', '=', 'CS')->where('howOften', '=', 0)->where('client_id', '=', Auth::user()->id)->get();   
        $this->view_datas['onceBookingCancel'] = Bookings::getBookings($onceResultcancel);
        
        // years
        $arrYears = array();
        for($i = 2000; $i < 2100; $i++)
            array_push($arrYears, $i);
        $this->view_datas["years"] = $arrYears;

        $returnHTML = view("customer.profile.reinit", ['datas' => $this->view_datas])->render();
        die(json_encode(['success' => 1, 'html' => $returnHTML]));
    }

    public function getDayNumber($day){

        switch ($day) {
            case "Monday":
                    return 1;
                break;
            case "TuesDay":
                    return 2;
                break;
            case "Wednesday":
                    return 3;
                break;
            case "Thursday":
                    return 4;
                break;
            case "Friday":
                    return 5;
                break;
            case "Saturday":
                    return 6;
                break;
            case "Sunday":
                    return 7;
                break;
        }
        
    }

    public function sendEmail($booking_id, $task, $lateTime){

        $setting          = Setting::findById(1);
        $from             = $setting->senderEmail;
        $data['order_id'] = $booking_id;
        $data['task']     = $task;

        if ($task == 'check_in') {
            $emailData['subject'] = "Cleaner check in late";
        }else{
            $emailData['subject'] = "Cleaner check out Early";
        }
        $emailData['from'] = $from;
        $emailData['name'] = 'Kellbell Service';
        $data['lateTime']  = $lateTime;

        Mail::send('customer.booking.check_in_mail', $data, function($message) use ($emailData) {
            $message->to('saiyedirshad777@gmail.com')->subject($emailData['subject']);
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
        
    }

    public function generateCancelationPDF($order_id){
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

        // services
        $this->view_datas['methods'] = Bookings::getMethods($order_id);
        $this->view_datas['addons'] = Bookings::getAddons($order_id);

        // booking dates
        $this->view_datas['dates'] = Bookings::getBookingDates($booking);

        $returnHTML = view("customer.booking.booking_cancellation_pdf", ['datas' => $this->view_datas])->render();
        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);

        if (!\File::isDirectory($destinationPath)) {
            \File::makeDirectory($destinationPath, 0777, true, true);
        }

        return PDF::loadHTML($returnHTML)->setPaper('a3')->setWarnings(false)->save($destinationPath.DIRECTORY_SEPARATOR.'cancelled_booking.pdf');
    }

    public function getCleanerDetail($cleaners){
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

    public function sendCancelationEmail($booking_id, $cancelBookingDate){
        $setting              = Setting::findById(1);
        $emailData['from']    = $setting->senderEmail;
        $emailData['subject'] = 'Your booking has been canceled';
        $emailData['name']    = 'Kellbell Service';
        $data['cancelDate']   = $cancelBookingDate;
        $bookingDetail        = Bookings::where('order_id', $booking_id)->first();
        $customerId           = $bookingDetail->client_id;
        $emailData['to']      = User::find($customerId)->email;

        $attachFile = "";
        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $booking_id);
        $bookingFile = $destinationPath .DIRECTORY_SEPARATOR. 'cancelled_booking.pdf';       
        if (\File::exists($bookingFile)) {
            $attachFile = $bookingFile;
        }

        $emailData['attachFile'] = $attachFile;

        Mail::send('customer.booking.booking_cancel_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            if (!empty($emailData['attachFile'])) {
                $message->attach($emailData['attachFile']);
            }
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
    }

    public function checkBuffertimeCancel(Request $request){
        $now              = Carbon::now();
        $bookingDate      = $request->bookingDate;
        $order_id         = $request->bookingId;
        $mode             = $request->mode;
        $setting          = Setting::findById(1);
        $bufferTime       = $setting->bookCancelTime;
        $cancellation_fee = $setting->cancellation_fee;
        $bookingDetail    = DB::table('bookings')->where('order_id', $order_id)->first();
        $invoiceDetail    = DB::table('invoices')->where('booking_id', $bookingDetail->id)->first();

        if ($mode == 'single') {
            $rejectDate       = new DateTime();       
            $reject_date      = $rejectDate->format('Y-m-d');
            $reject_time_hour = $rejectDate->format('H');
            $order_date       = $bookingDetail->order_date;
            $prevDayDate      = date('Y-m-d',strtotime("-1 days", strtotime($order_date)));
            $amount           = $invoiceDetail->amount;
            $cancelFee        = $amount*$cancellation_fee/100;
            if ($reject_date >= $prevDayDate && $reject_time_hour > $bufferTime) {
                die(json_encode(['display_popup' => 1, 'bufferTime' => $bufferTime, 'cancelFee' => $cancelFee, 'mode' => 'single']));
            }else{
                die(json_encode(['display_popup' => 0]));
            }
            
        }
    }

    public function createCustomerCancelPDF($order_id){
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

        // services
        $this->view_datas['methods'] = Bookings::getMethods($order_id);
        $this->view_datas['addons'] = Bookings::getAddons($order_id);

        // booking dates
        $this->view_datas['dates'] = Bookings::getBookingDates($booking);
        $this->view_datas['cancelFee'] = $booking->cancellation_fee;

        $returnHTML = view("customer.booking.booking_customer_cancellation_pdf", ['datas' => $this->view_datas])->render();
        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);

        if (!\File::isDirectory($destinationPath)) {
            \File::makeDirectory($destinationPath, 0777, true, true);
        }

        return PDF::loadHTML($returnHTML)->setPaper('a3')->setWarnings(false)->save($destinationPath.DIRECTORY_SEPARATOR.'customer_cancelled_booking.pdf');
    }

    public function sendCustomerCancelEmail($order_id, $cancelFee){

        $setting              = Setting::findById(1);
        $emailData['from']    = $setting->senderEmail;
        $emailData['subject'] = 'Your booking has been canceled';
        $emailData['name']    = 'Kellbell Service';
        $data['cancelFee']    = $cancelFee;
        $bookingDetail        = Bookings::where('order_id', $order_id)->first();
        $customerId           = $bookingDetail->client_id;
        $emailData['to']      = User::find($customerId)->email;

        $attachFile = "";
        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);
        $bookingFile = $destinationPath .DIRECTORY_SEPARATOR. 'customer_cancelled_booking.pdf';       
        if (\File::exists($bookingFile)) {
            $attachFile = $bookingFile;
        }

        $emailData['attachFile'] = $attachFile;

        Mail::send('customer.booking.booking_customer_cancel_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            if (!empty($emailData['attachFile'])) {
                $message->attach($emailData['attachFile']);
            }
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
    }

    public function addCleanerNote(Request $request){
        $query = DB::table('bookings')->where('order_id', $request->booking_id)
                        ->update(['note_by_cleaner' => $request->note]);
        die(json_encode(['success' => 1]));
    }

    public function getCleanerNote(Request $request){
        $dataNote    = DB::table('bookings')->select('note_by_cleaner')->where('order_id', $request->booking_id)->first();
        $cleanerNote = $dataNote->note_by_cleaner;

        if ($request->mode == 'view') {
            $cleanerNote = '<p>'.$cleanerNote.'</p>';
        }

        die(json_encode(['success' => 1, 'note' => $cleanerNote]));
    }
}