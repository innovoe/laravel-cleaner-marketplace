<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.28
 * Time: AM 7:04
 */

namespace App\Models;

use App\Http\Controllers\Admin\BookingsController;
use Carbon\Carbon;
use DB;
use DateTime;
use App\Models\Mailer;
use App\Models\Payment;
use PDF;


use App\Models\Card;
use App\Models\Schedule;
use App\Models\ServiceAddons;
use App\Models\ServiceMethod;
use App\Models\ServiceMethodUnit;
use App\Models\Services;
use App\Models\Setting;
use App\Models\Staffs;
use App\Models\Area;

use App\Models\Voucher;
use App\Models\VoucherUsers;

class Bookings extends  BaseModel {

    protected $table = 'bookings';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['order_id', 'client_id', 'order_date', 'booking_date_time', 'service_id', 'method_id', 'method_unit_id', 'method_unit_qty', 'method_unit_qty_rate', 'booking_status', 'howOften', 'week_days', 'reject_reason', 'reject_time', 'lastmodify', 'read_status', 'staff_ids', 'vat_rate', 'booked_days', 'customer_card_id'];

    public static function getAllBookings()
    {
        $strSql = "select  id, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, DATE_ADD(DATE_ADD(booking_date_time, INTERVAL booking_times HOUR ), interval (booking_times - FLOOR(booking_times)) * 60 minute ) as end_time, read_status, note_by_cleaner, started_at, finished_at from ct_bookings GROUP BY id, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, note_by_cleaner, started_at, finished_at ORDER BY order_date ";
        $result = DB::select($strSql);
        foreach($result as $booking)
            $booking->booking_dates = Bookings::getBookingDates($booking);
        return Bookings::getBookings($result);
    }

    public static function getBookingsByStatus($status)
    {
        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, reject_reason, reject_time, booking_date_time, read_status, display_emergency_cancel, cancellation_fee, customer_card_id from ct_bookings Where booking_status ='". $status . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, reject_reason, reject_time, booking_status, order_date, booking_date_time, read_status, display_emergency_cancel ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookingsByOrderId($orderId)
    {
        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, reject_reason, reject_time, booking_date_time, read_status from ct_bookings Where order_id ='". $orderId . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, reject_reason, reject_time, booking_status, order_date, booking_date_time, read_status ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookingCount()
    {
        $actives = sizeof(Bookings::getBookingsByStatus('A'));
        $cancels = sizeof(Bookings::getBookingsByStatus('CC'));
        $all = $actives + $cancels;
        $result = array('active' => $actives, 'cancels' => $cancels, 'all' => $all);
        return $result;
    }

    public static function getBookingsByDate($date)
    {
        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate,week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status from ct_bookings Where order_date ='". $date . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookingsByCleaner($id)
    {
        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days,lat as customer_lat, lng as customer_lng, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time , DATE_ADD(DATE_ADD(booking_date_time, INTERVAL booking_times HOUR ), interval (booking_times - FLOOR(booking_times)) * 60 minute ) as end_time ,read_status, note_by_cleaner, started_at, finished_at, day_to_cancel from ct_bookings Where staff_ids ='". $id . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, lat, lng, started_at, finished_at, day_to_cancel, note_by_cleaner ORDER BY order_date ";
        $result = DB::select($strSql);
        foreach($result as $booking)
            $booking->booking_dates = Bookings::getBookingDates($booking);
        return Bookings::getBookings($result);
    }

    public static function getBookingsByCleanerAndToday($id)
    {
        $date = Carbon::today()->format('Y-m-d');

        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days,lat as customer_lat, lng as customer_lng, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time , DATE_ADD(DATE_ADD(booking_date_time, INTERVAL booking_times HOUR ), interval (booking_times - FLOOR(booking_times)) * 60 minute ) as end_time ,read_status, started_at, finished_at from ct_bookings Where order_date ='". $date . "' and staff_ids ='". $id . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, lat, lng, started_at, finished_at ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookingsByCustomer($id, $type = null)
    {
        $howOften = 0;
        if ($type == 'repeat') {
            $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner from ct_bookings Where client_id ='". $id . "' AND howOften > '". $howOften . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner Order By order_date ";
        }elseif ($type == 'once') {
            $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner from ct_bookings Where client_id ='". $id . "' AND howOften = '0' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner Order By order_date ";
        }else{
            $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner from ct_bookings Where client_id ='". $id . "' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, day_to_cancel, note_by_cleaner Order By order_date ";
        }
        $result = DB::select($strSql);
        foreach($result as $booking)
            $booking->booking_dates = Bookings::getBookingDates($booking);
        return Bookings::getBookings($result);
    }

    public static function getCheckInBookings()
    {
        $strSql = "select  id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, DATE_ADD(DATE_ADD(booking_date_time, INTERVAL booking_times HOUR ), interval (booking_times - FLOOR(booking_times)) * 60 minute ) as end_time, read_status, started_at, finished_at, sent_late_check_in_email, sent_early_check_out_email from ct_bookings Where display_check_in_out = '1' GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, started_at, finished_at, sent_late_check_in_email, sent_early_check_out_email ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookingByMonth($strMonth)
    {
        $strSql = "select  id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, DATE_ADD(DATE_ADD(booking_date_time, INTERVAL booking_times HOUR ), interval (booking_times - FLOOR(booking_times)) * 60 minute ) as end_time, read_status, started_at, finished_at from ct_bookings Where LOCATE('" . $strMonth . "', booking_date_time) GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, booking_date_time, read_status, started_at, finished_at ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getCancellationFeeBooking()
    {
        $strSql = "select id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, booking_status, order_date, reject_reason, reject_time, booking_date_time, read_status, display_emergency_cancel, cancellation_fee from ct_bookings Where cancellation_fee IS NOT NULL GROUP BY id, voucher_id, voucher_rate, howOften, vat_rate, week_days,booked_days, booking_times, booking_amount, staff_ids, order_id, client_id, service_id, reject_reason, reject_time, booking_status, order_date, booking_date_time, read_status, display_emergency_cancel, cancellation_fee ORDER BY order_date ";
        $result = DB::select($strSql);
        return Bookings::getBookings($result);
    }

    public static function getBookings($result)
    {
        $bookings = array();

        if(sizeof($result) > 0){
            foreach($result as $ret)
            {
                $ret->service_title = self::getServiceTitle($ret->service_id);
                $ret->booking_status = self::getBookingStatus($ret->booking_status);
                $customer = self::getCustomer($ret->order_id);
                if($customer == null){
                    $ret->customer_name = "N/A";
                    $ret->customer_phone = "N/A";
                    $ret->customer_email = "N/A";
                    $ret->customer_address = "N/A";

                } else {
                    $ret->customer_name = $customer->client_name;
                    $ret->customer_phone = $customer->client_phone;
                    $ret->customer_email = $customer->client_email;
                    $ret->customer_address = $customer->client_address;
                }

                // get cleaner
                $cleaner = Staffs::findById($ret->staff_ids);
                $cleaner['detail'] = StaffDetails::select()->where([['staff_id', '=', $ret->staff_ids]])->first();
                $cleaner['questions'] = DB::table('staff_questions')->where([['staff_id', '=', $ret->staff_ids]])->get();
                $ret->cleaner = $cleaner;

                // check if invoiced or not
                $ret->invoice = DB::table('invoices')->where('booking_id', $ret->order_id)->first();

                // payment information
                $ret->payment_date = 'Unpaid';
                if($ret->invoice != null){
                    $payslip = DB::table('payments')->where('invoice_id', $ret->invoice->id)->first();
                    if($payslip != null)
                        $ret->payment_date = $payslip->payment_date;
                }

                // into array
                if(in_array($ret, $bookings) != -1)
                    array_push($bookings, $ret);
            }
        }

        return $bookings;
    }

    // get booking years
    public static function getBookingYears()
    {
        $arrYears = array();
        $bookings = DB::table('bookings')->get();
        foreach($bookings as $booking){
            $order_date = new DateTime($booking->order_date);
            $year = $order_date->format('Y');
            if(!in_array($year, $arrYears)){
                array_push($arrYears, $year);
            }
        }

        // current year
        if(sizeof($arrYears) == 0){
            $today = new DateTime('now');
            array_push($arrYears, $today->format('Y'));
        }

        return $arrYears;
    }

    // get service title
    public static function getServiceTitle($service_id)
    {
        $strSql = "select * from ct_services where id=".$service_id;
        $ret = DB::select($strSql);
        if(sizeof($ret) > 0){
            $service = $ret[0];
            return $service->title;
        }

        return "N/A";
    }

    // convert status string
    public static function getBookingStatus($status)
    {
        if($status == 'A')
            return 'Active';
        else if($status == 'C')
            return 'Confirm';
        else if($status == 'R')
            return 'Reject';
        else if($status == 'RS')
            return 'Rescheduled';
        else if($status == 'CC')
            return 'Cancel_by_client';
        else if($status == 'CS')
            return 'Cancelled_by_cleaner';
        else if($status == 'CO')
            return 'Completed';
        return "Mark_as_no_show";
    }

    // ---------------------------------------------------------------------------
    // cancel booking
    // ---------------------------------------------------------------------------

    public static function cancelBooking($order_id, $reject_reason, $status, $fromDate = null)
    {
		
        $cancelTime = new DateTime();
        $strTime = $cancelTime->format("Y-m-d H:m");

        // update booking with CS status and reject time
        if ($fromDate == null) {
            $query = DB::table('bookings')
                ->where('order_id', $order_id)
                ->update(['booking_status' => $status, 'reject_reason'=> $reject_reason, 'reject_time' => $strTime]);    
        }else{
            $query = DB::table('bookings')
                ->where('order_id', $order_id)
                ->update(['booking_status' => $status, 'reject_reason'=> $reject_reason, 'reject_time' => $strTime, 'day_to_cancel' => $fromDate]);
        }
			
    }
	
	//-------------------------------------------------------------------------------
	// Updateing the status 
	//-------------------------------------------------------------------------------
	
	public static function cleanerEnableBookingStatus($stuff_id){
		//updating the admin_info stuff enable_booking
		DB::table('admin_info')
            ->where('id', $stuff_id)
            ->update(['enable_booking' => 'Y']);
	}

    // cancel booking days
    public static function cancelBookingDay($params)
    {
        $bookingID = $params['cancelBook'];
        $mode = $params['cancelMode'];
        $cancelDay = $params['cancelDay'];

        // update day with 0
        $booking = DB::table('bookings')->where('order_id', $bookingID)->first();
        $arrDays = explode(',', $booking->booked_days);
        $arrDays[$cancelDay] = -2;
        $strDays = implode(',', $arrDays);

        if($mode == 1){

            DB::table('bookings')
                ->where('order_id', $bookingID)
                ->update(['booked_days' =>  $strDays, 'cancel_this_day' => $params['cancel_date_from']]);

        } else {
            DB::table('bookings')
                ->where('order_id', $bookingID)
                ->update(['booked_days' =>  $strDays, 'week_days' => $strDays, 'day_to_cancel' => $params['cancel_date_from']]);
        }
    }

    // -----------------------------------------------------------------------------
    // Complete Booking
    // -----------------------------------------------------------------------------

    public static function completeBooking($order_id)
    {
        DB::table('bookings')
            ->where('order_id', $order_id)
            ->update(['booking_status' => 'CO']);

        // update complete booking days
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();
        $arrDays = explode(',', $booking->booked_days);
        foreach($arrDays as $day){
            if($day > -1){
                $arrDays[$day] = 7;
                $strDays = implode(',', $arrDays);
                DB::table('bookings')
                    ->where('order_id', $order_id)
                    ->update(['booked_days' =>  $strDays]);
            }
        }
    }

    // cancel booking days
    public static function completeBookingDay($params)
    {
        $bookingID = $params['order_id'];
        $day = $params['day'];

        // update day with 7
        $booking = DB::table('bookings')->where('order_id', $bookingID)->first();
        $arrDays = explode(',', $booking->booked_days);
        $arrDays[$day] = 7;
        $strDays = implode(',', $arrDays);

        DB::table('bookings')
            ->where('order_id', $bookingID)
            ->update(['booked_days' =>  $strDays]);
    }

    // get customer with order_id
    public static function getCustomer($order_id)
    {
        $strSql = "SELECT * FROM  ct_order_client_info where id=".$order_id;
        $ret = DB::select($strSql);
        if(sizeof($ret) > 0){
            return $ret[0];
        }

        return null;
    }

    // get addons with order_id
    public static function getAddons($order_id)
    {
        $arrAddons = array();

        // get booking with order_id
        $strSql = "select * from ct_booking_addons where order_id='".$order_id."'";
        $ret = DB::select($strSql);
        if(sizeof($ret) > 0){
            foreach($ret as $addon){

                // get service addons with id
                $strSql = "select * from ct_services_addon where id=".$addon->addons_service_id;
                $result = DB::select($strSql);
                if(sizeof($result) > 0)
                    $addon->addon_service_name = $result[0]->addon_service_name;
                else
                    $addon->addon_service_name = 'N/A';
                $addon->times = $result[0]->times;

                array_push($arrAddons, $addon);
            }
        }

        return $arrAddons;
    }

    // get methods with order_id
    public static function getMethods($order_id)
    {
        $arrMethods = array();

        $strSql = "select * from ct_bookings where order_id='".$order_id."'";
        $ret = DB::select($strSql);
        if(sizeof($ret) > 0){
            foreach($ret as $method){

                // get method title with method_id
                $strSql = "select * from ct_services_method where id=".$method->method_id;
                $result = DB::select($strSql);
                if(sizeof($result) > 0)
                    $method->method_title = $result[0]->method_title;
                else
                    $method->method_title = 'N/A';

                // get method_unit with method_unit_id
                $method->units = array();
                $strSql = "select * from ct_service_methods_units where methods_id=".$method->method_id;
                $result = DB::select($strSql);
                if(sizeof($result) > 0){
                    $method->units = $result;
                    $method->units_title = $method->units[0]->units_title;
                }
                else
                    $method->units_title = 'N/A';

                $method->times = $result[0]->times;
                array_push($arrMethods, $method);
            }
        }

        return $arrMethods;
    }

    // save booking
    public static function saveBooking($params)
    {
        // billing address, company information
        if(!isset($params['billing_address']))
            $params['billing_address'] = '';
        if(!isset($params['company_phone']))
            $params['company_phone'] = '';
        if(!isset($params['vat_number']))
            $params['vat_number'] = '';
        if(!isset($params['register_number']))
            $params['register_number'] = '';
        if(!isset($params['purchase_order']))
            $params['purchase_order'] = '';

        // google map information
        if(!isset($params['lat']))
            $params['lat'] = '';
        if(!isset($params['lng']))
            $params['lng'] = '';

        $cleanerAvailable = Self::reCheckCleanerAvailability($params);
        
        if ($cleanerAvailable == false) {
            return array('message' => 'Cleaner Not Available', 'cleaner_id' => $params['cleanerId']);    
        }

        // get setting values
        $setting = Setting::select()->where([['id', '=', '1']])->get();

        // find customer with email
        $customer = DB::table('users')->where('email', strtolower($params['email']) )->first();
        if($customer != null) {
            $customer_id = $customer->id;
        }
        else {

            // get customer name
            $customer_name = explode(' ', $params['fullname']);
            $first_name = $customer_name[0];
            $last_name = '';
            if(sizeof($customer_name) > 1)
                $last_name = $customer_name[1];

            // insert customer
            $customer_id = DB::table('users')->insertGetid([
                'email'=>$params['email'],
                'password'=> bcrypt($params['password']),
                'first_name'=>$first_name,
                'last_name'=>$last_name,
                'phone'=>$params['phone'],
                'address'=>$params['address'],
                'billing_address'=>$params['billing_address'],
                'company_phone'=>$params['company_phone'],
                'vat_number'=>$params['vat_number'],
                'register_number'=>$params['register_number'],
                'purchase_order'=>$params['purchase_order'],
                'remember_token'=>'',
                'city'=>'',
                'zip'=>'',
                'state'=>'']);

            DB::table('cards')
                ->where('id', $params['card_id'])
                ->update(['userid' => $customer_id]);

            DB::table('stripe_detail')
                ->where('stripe_customer_id', $params['customer_id'])
                ->update(['userid' => $customer_id]);
        }

        // save into order_client_info table
        $order_id = DB::table('order_client_info')->insertGetId([
                        'client_id'=> $customer_id,
                        'client_name' => $params['fullname'],
                        'client_email' => $params['email'],
                        'client_phone' => $params['phone'],
                        'client_address'=>$params['address'],
                        'billing_address'=>$params['billing_address'],
                        'company_phone'=>$params['company_phone'],
                        'vat_number'=>$params['vat_number'],
                        'register_number'=>$params['register_number'],
                        'purchase_order'=>$params['purchase_order']
                    ]);

        // save booking into bookings table
        if($order_id > 0){

            // save units
            $method_unit_qty1 = 0;
            $units = $params['units'];
            if(sizeOf($units) > 1){
                $method_unit_qty1 = $units[1]['count'];
            }

            // week_days
            if($params['weekDays'] == null){
                $params['weekDays']= '';
            } else {
                $week_days = implode(',', $params['weekDays']);
                $params['weekDays'] = $week_days;
            }

            // save booking
            DB::table('bookings')->insert([
                'order_id'=>$order_id,
                'client_id'=>$customer_id,
                'staff_ids'=>$params['cleanerId'],
                'order_date'=>$params['orderDate'],
                'booking_date_time'=>$params['bookingTime'],
                'service_id'=>$params['service_id'],
                'method_id'=>$params['method_id'],
                'method_unit_id'=>$units[0]['id'],
                'method_unit_qty'=>$units[0]['count'],
                'method_unit_qty1'=>$method_unit_qty1,
                'method_unit_qty_rate'=>$units[0]['price'],
                'howOften'=>$params['howOften'],
                'week_days'=>$params['weekDays'],
                'booking_products'=>$params['booking_products'],
                'reject_reason'=>'',
                'lat' => $params['lat'],
                'lng' => $params['lng'],
                'booked_days'=>$params['weekDays'],
                'booking_times'=>$params['booking_times'],
                'booking_amount'=>$params['booking_amount'],
                'vat_rate' => $setting[0]->vat_rate,
                'sunday_premium' => $params['sunday_premium'],
                'sunday_premium_percent' => $params['sunday_premium_percent'],
                'booking_discount' => $params['discount'],
                'booking_discount_percent' => $params['discount_percent'],
                'service_amount' => $params['service_amount'],
                'booking_fee' => $params['service_fee'],
                'booking_total' => $params['booking_total'],
                'booking_vat' => $params['booking_vat'],
                'voucher_id' => $params['voucher_id'],
                'voucher_rate' => $params['voucher_rate'],
                'note_for_cleaner' => $params['notes'],
                'customer_card_id' => $params['card_id'],
                'booked_date' => Carbon::now()->format('Y-m-d'),
                'booked_date_time' => Carbon::now()->format('Y-m-d H:i:s'),

            ]);

            // save addons
            if (isset($params['addons']) && is_array($params['addons'])) {

                foreach($params['addons'] as $addon){
                    if($addon['selected'] == "true"){

                        DB::table('booking_addons')->insert([
                            'order_id'=>$order_id,
                            'service_id'=>$params['service_id'],
                            'method_id'=>$params['method_id'],
                            'addons_service_id'=>$addon['id'],
                            'addons_service_qty'=> 1,
                            'addons_service_rate'=> 1
                        ]);
                    }
                }
            }
            // create invoice automatically
            Bookings::autoInvoice($params['email'], $order_id);

            // total_commission
            $detail = DB::table('staff_detail')->select('cur_comm')->where('staff_id', $params['cleanerId'])->first();
            $booking_total = $params['booking_total'];
            if($params['voucher_id'] != -1){
                $booking_total += $params['voucher_rate'];
            }

            $total_commission = $booking_total * $detail->cur_comm / 100;
            $str_commission = sprintf("%.2f", $total_commission);

            // save staff_commission
            $paramCommission = array(
                'order_id' => $order_id,
                'total_hours' => $params['booking_times'],
                'rate' => $detail->cur_comm,
                'total_commission' => $str_commission
            );

            $commission = new StaffCommission($paramCommission);
            if($commission->save()){

                // return
                return array('booking_id' => $order_id, 'customer_id' => $customer_id);
            }
        }

        return -1;
    }

    // assign into booking
    public static function assignCleaner($order_id, $cleaner_id)
    {
        DB::table('bookings')
            ->where('order_id', $order_id)
            ->update(['staff_ids' => $cleaner_id, 'reject_reason' => '', 'booking_status' => 'A']);
    }

    // ------------------------------------------------------------------------------------------------------
    // get booking dates with week days....
    // ------------------------------------------------------------------------------------------------------

    public static function getBookingDates($booking)
    {
        $arrDates = array();
        if($booking->howOften == 0) {

            // one time order
            $objDate = array('date' => substr($booking->booking_date_time, 0, 16), 'status' => 'Active', 'day' => Bookings::getDayWithDate($booking->booking_date_time));
            array_push($arrDates, $objDate);

        } else {

            // repeat order
            $arrDates = Bookings::getRepeatDatesWithDays($booking->booking_date_time, $booking->booked_days);
        }

        return $arrDates;
    }

    public static function getDayWithDate($obj)
    {
        if(is_string($obj))
            $obj = new DateTime($obj);

        $strDate = $obj->format('M d, Y');
        $day = date('l', strtotime($strDate));
        return $day;
    }

    public static function getRepeatDatesWithDays($order_date, $order_days)
    {
        $today = new DateTime('now');
        $bookDates = array();
        $bookingTime = new DateTime($order_date);
        if(is_string($order_days))
            $weekDays = explode(',', $order_days);
        else
            $weekDays = $order_days;

        $dayOffset = 0;  // day
        foreach($weekDays as $bookingDay){

            if($bookingDay != -1){

                $bookingDate = Bookings::getWeekDates($dayOffset, $bookingTime);
                if($bookingDay == -2) {

                    // canceled
                    $objDate = array('date' => $bookingDate->format('Y-m-d H:i'), 'status' => 'Canceled', 'day' => Bookings::getDayWithDate($bookingDate));

                } elseif($bookingDay == 7){

                    // completed
                    $objDate = array('date' => $bookingDate->format('Y-m-d H:i'), 'status' => 'Completed', 'day' => Bookings::getDayWithDate($bookingDate));

                } else {

                    $today = new DateTime('now');
                    if ($bookingDate > $today) {

                        // active
                        $objDate = array('date' => $bookingDate->format('Y-m-d H:i'), 'status' => 'Active', 'day' => Bookings::getDayWithDate($bookingDate));

                    } else {

                        // missed
                        $objDate = array('date' => $bookingDate->format('Y-m-d H:i'), 'status' => 'Miss', 'day' => Bookings::getDayWithDate($bookingDate));
                    }
                }

                if($objDate != null){
                    if(!in_array($objDate, $bookDates)){
                        if($bookingDate > $today)
                            array_push($bookDates, $objDate);
                    }
                }
            }

            $dayOffset++;
        }

        // check sunday
        if(sizeof($bookDates) > 1){
            $sunday = $bookDates[0];
            if($sunday['day'] == 'Sunday'){
                $arrDates = array();
                foreach($bookDates as $bookDate){
                    if($bookDate['day'] != 'Sunday'){
                        array_push($arrDates, $bookDate);
                    }
                }

                array_push($arrDates, $sunday);
                return $arrDates;
            }
        }

        return $bookDates;
    }

    // week dates
    public static function  getWeekDates($dayOffset, $bookingTime) {

        $dt = new DateTime($bookingTime->format('Y-m-d H:i'));
        $booking_day = Bookings::getDayWithDate($dt);

        // check booking day...
        if($booking_day == 'Sunday')
            $dt->modify('next week');
        else
            $dt->modify('this week');

        // day
        switch($dayOffset){
            case 0:                 // sunday
                $dt->modify('sunday')->format('Y-m-d');
                break;
            case 1:                 // monday
                $dt->modify('monday')->format('Y-m-d');
                break;
            case 2:                 // Tuesday
                $dt->modify('Tuesday')->format('Y-m-d');
                break;
            case 3:                 // Wednesday
                $dt->modify('Wednesday')->format('Y-m-d');
                break;
            case 4:                 // Thursday
                $dt->modify('thursday')->format('Y-m-d');
                break;
            case 5:                 // Friday
                $dt->modify('friday')->format('Y-m-d');
                break;
            case 6:                // Saturday
                $dt->modify('saturday')->format('Y-m-d');
                break;
        }

        $dt->setTime($bookingTime->format('H'), $bookingTime->format('i'));
        return $dt;
    }

    // ------------------------------------------------------------------------------
    // paid for booking with invoice
    // ------------------------------------------------------------------------------

    public static function savePayment($params)
    {
        // parameters
		
        $order_id = $params['order_id'];
        $invoice_id = $params['invoice_id'];
        $amount = $params['amount'];

        // create payment
        Payment::createPayment($params);

        // update invoice
        DB::table('invoices')->where('id', $invoice_id)->update(['status'=>'1', 'amount' => $amount]);

        // update commission
        $commission = DB::table('staff_commission')->where('order_id', $order_id)->first();
        if ($commission) {
            $payment = DB::table('payments')->where('invoice_id', $invoice_id)->first();
            $staff_amount = ($payment->net_amount * $commission->rate) / 100;

            DB::table('staff_commission')->where('order_id', $order_id)->update(['status'=>'1', 'payment_date' => $payment->payment_date, 'total_commission' => $staff_amount]);
        }

        // update booking status with complete
        Bookings::completeBooking($order_id);

        // if repeat order, create a new order
        Bookings::copyBookingForRepeat($order_id);
    }


    // send payment request
    public static function requestPayment($to, $order_id)
    {
        Mailer::sendRequestPay($to, Bookings::getMessageForBooking($order_id));
    }

    // ------------------------------------------------------------------------------
    // copy booking for repeat booking
    // ------------------------------------------------------------------------------

    public static function copyBookingForRepeat($order_id)
    {
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();
        $today   = new DateTime('now');

        if($booking->howOften != 0 && (!empty($booking->day_to_cancel) && $today < $booking->day_to_cancel) ){

            // copy order_client_info
            $order_client_info = DB::table('order_client_info')->where('id', $order_id)->first();
            $new_order_id = DB::table('order_client_info')->insertGetId([
                'client_id'=> $order_client_info->client_id,
                'client_name' => $order_client_info->client_name,
                'client_email' => $order_client_info->client_email,
                'client_phone' => $order_client_info->client_phone,
                'client_address'=> $order_client_info->client_address,
                'billing_address'=> $order_client_info->billing_address,
                'company_phone'=> $order_client_info->company_phone,
                'vat_number'=> $order_client_info->vat_number,
                'register_number'=> $order_client_info->register_number,
                'purchase_order'=> $order_client_info->purchase_order
            ]);

            // copy bookings table
            $bookingObj = Bookings::findById($booking->id);
            $new_booking = $bookingObj->replicate();
            $new_booking->order_id = $new_order_id;
            $order_datetime = Bookings::getNextBookingDate($booking);
            if (!empty($booking->day_to_cancel)) {
                $dayToCancel     = strtotime($booking->day_to_cancel);
                $dayToCancelDate = date("Y-m-d", $dayToCancel);

                if ($order_datetime->format("Y-m-d") == $dayToCancelDate) {

                    // get booking date
                    switch($booking->howOften)
                    {
                        case 1:
                            return $dayToCancel->modify('+ 7 days');
                        case 2:
                            return $dayToCancel->modify('+ 14 days');
                            break;
                        case 3:
                            return $dayToCancel->modify('+ 21 days');
                        case 4:
                            return $dayToCancel->modify('+ 28 days');
                    }

                    $order_datetime = $dayToCancel;
                }
            }
            $new_booking->order_date = $order_datetime->format("Y-m-d");
            $new_booking->booking_date_time = $order_datetime;
            $new_booking->booking_status = 'A';
            $new_booking->save();

            // booking addons
            $bookingAddons = DB::table('booking_addons')->where('order_id', $order_id)->get();
            foreach ($bookingAddons as $addon) {
                DB::table('booking_addons')->insert([
                    'order_id' => $new_order_id,
                    'service_id' => $addon->service_id,
                    'method_id' => $addon->method_id,
                    'addons_service_id' => $addon->addons_service_id,
                    'addons_service_qty' => $addon->addons_service_qty,
                    'addons_service_rate' => $addon->addons_service_rate
                ]);
            }

            // staff commission
            $commission = DB::table('staff_commission')->where('order_id', $order_id)->first();
            DB::table('staff_commission')->insert([
                'order_id' => $new_order_id,
                'total_hours' => $commission->total_hours,
                'rate' => $commission->rate,
                'total_commission' => $commission->total_commission,
                'status' => 0
            ]);

            // create invoice automatically
            Bookings::autoInvoice($order_client_info->client_email, $new_order_id);
            $this->getBookingDetail($new_order_id);
            $this->getInvoiceDetail($new_order_id);
        }
    }

    // create invoice
    public static function autoInvoice($to, $order_id)
    {
        // get count of booking dates
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();
        $booking_dates = Bookings::getBookingDates($booking);
        $amount = $booking->booking_amount;
        $amount *= sizeof($booking_dates);

        // insert
        DB::table('invoices')->insert([
            'staff_id'=> $booking->staff_ids,
            'client_id'=> $booking->client_id,
            'booking_id'=>$booking->order_id,
            'hours'=>$booking->booking_times,
            'description'=> "Auto Invoice",
            'amount' => $amount
        ]);

        // send Invoice
        //Mailer::sendInvoice($to, Bookings::getMessageForBooking($order_id));
    }

    // create invoice
    public static function manualInvoice($to, $order_id, $params)
    {
        // insert
        DB::table('invoices')->insert([
            'staff_id'=> $params['staff_id'],
            'client_id'=> $params['client_id'],
            'booking_id'=> $params['booking_id'] ?? 0,
            'hours'=>$params['hours'],
            'description'=> $params['description'],
            'amount' => $params['amount']
        ]);

        // send Invoice
        Mailer::sendInvoice($to, Bookings::getMessageForBooking($order_id));
    }

    // get next day for booking
    public static function getNextBookingDate($oldBooking)
    {
        $new_date = new DateTime($oldBooking->booking_date_time);

        // get booking date
        switch($oldBooking->howOften)
        {
            case 1:
                return $new_date->modify('+ 7 days');
            case 2:
                return $new_date->modify('+ 14 days');
                break;
            case 3:
                return $new_date->modify('+ 21 days');
            case 4:
                return $new_date->modify('+ 28 days');
        }

        return $new_date;
    }

    // get message for booking detail
    public static function getMessageForBooking($order_id)
    {
        // get booking
        $booking = DB::table('bookings')->where('order_id', $order_id)->first();
        // dd($booking);
        $msg = '';
        if(isset($booking)){
            
            $service = Services::findById($booking->service_id);

            // cleaner
            $cleaner = DB::table('admin_info')->where('id', $booking->staff_ids)->first();

            // booking detail
            $order_date = $booking->booking_date_time;
            $booking_times = $booking->booking_times;
            $booking_often = $booking->howOften;
            $booking_total = $booking->booking_total;
            $booking_amount = $booking->booking_amount;
            $service_amount = $booking->service_amount;
            $booking_discount = $booking->booking_discount;
            $booking_discount_percent = $booking->booking_discount_percent;
            $booking_fee = $booking->booking_fee;
            $booking_vat = $booking->vat_rate;
            $booking_vat_val = $booking->booking_vat;
            $sunday_premium = $booking->sunday_premium;
            $sunday_premium_percent = $booking->sunday_premium_percent;
            $voucher_id = $booking->voucher_id;
            $voucher_rate = $booking->voucher_rate;
            $booking_dates = Bookings::getBookingDates($booking);

            // method, addons
            $methods = Bookings::getMethods($order_id);
            $addons = Bookings::getAddons($order_id);

            // message
            $msg = "\r\n"."Booking Detail:" . "\r\n\r\n";
            $msg .= "Cleaner Name : " . $cleaner->firstname . ' ' . $cleaner->surname . "\r\n";
            $msg .= "Cleaner Mobile : " . $cleaner->phone . "\r\n". "\r\n";
            $strLine = '- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -';

            $msg .= $strLine . "\r\n";
            $msg .= "Cleaning Service" . "\r\n";

            // cleaning services
            $total_price = 0;
            $total_times = 0;
            $strSpace = '          ';
            foreach($methods as $method){
                $times = $method->method_unit_qty * $method->units[0]->times;
                $rate = $method->method_unit_qty_rate * $method->method_unit_qty;
                $total_price += $rate;
                $total_times += $times;

                $msg .= '1' . $strSpace;
                $msg .= $service->title . $strSpace;
                $msg .= $method->units_title . $strSpace;
                $msg .= $method->method_unit_qty . $strSpace;
                $msg .= $times . ' Hrs' . $strSpace;
                $msg .= '£' .$method->method_unit_qty_rate . $strSpace;
                $msg .= '£' . $rate. "\r\n";
            }

            if($service->id == '1'){

                $times = $methods[0]->method_unit_qty1 * $methods[0]->units[1]->times;
                $rate = $methods[0]->method_unit_qty_rate * $methods[0]->method_unit_qty1;
                $total_price += $rate;
                $total_times += $times;

                $msg .= '2' . $strSpace;
                $msg .= $service->title . $strSpace;
                $msg .= $methods[0]->units[1]->units_title . $strSpace;
                $msg .= $methods[0]->method_unit_qty1 . $strSpace;
                $msg .= $times . ' Hrs' . $strSpace;
                $msg .= '£' .$methods[0]->method_unit_qty_rate . $strSpace;
                $msg .= '£' . $rate. "\r\n";
            }


            // cleaning addons
            if(sizeof($addons) > 0){
                $msg .= "\r\n\r\n" .$strLine . "\r\n";
                $msg .= "Extra Service" . "\r\n";
            }

            $rowIndex = 1;
            foreach($addons as $addon){
                $price = $methods[0]->method_unit_qty_rate * $addon->addons_service_qty * $addon->times;
                $total_price += $price;
                $msg .= $rowIndex . $strSpace;
                $msg .= $addon->addon_service_name . $strSpace;
                $msg .= $addon->addons_service_qty . $strSpace;
                $msg .= $addon->times . ' Hrs' . $strSpace;
                $msg .= '£' . $methods[0]->method_unit_qty_rate . $strSpace;
                $msg .= '£' . $price. "\r\n";
                $rowIndex++;
                $total_times += $addon->times;
            }

            // booking dates
            $msg .= "\r\n\r\n" .$strLine . "\r\n";
            $msg .= "Booking Dates" . "\r\n";
            $openCount = 0;
            foreach($booking_dates as $date){

                $msg .= $date['day'] . $strSpace;
                $msg .= $date['date'] . $strSpace;

                if($booking_often == 0){
                    if(($booking->booking_status != 'Cancel_by_client') && ($booking->booking_status != 'Cancel_by_service')){
                        $openCount++;
                        $msg .= '1' . $strSpace;
                    }

                } else {
                    if(($date['status'] == 'Active') || ($date['status'] == 'Completed')){
                        $openCount++;
                    }
                }

                $msg .= $date['status'] . "\r\n";
            }

            // Summary
            $msg .= "\r\n\r\n" .$strLine . "\r\n";
            $msg .= "Summary" . "\r\n";
            if($booking_often > 0)
                $fee = sprintf("%.2f", 0);
            else
                $fee = sprintf("%.2f", $booking_fee);

            $total = sprintf("%.2f", $booking_amount);
            $booking_amount = sprintf("%.2f", $booking_total);
            $service_amount = sprintf("%.2f", $service_amount);
            $booking_discount = sprintf("%.2f", $booking_discount);
            $sunday_premium = sprintf("%.2f", $sunday_premium);
            $booking_vat = sprintf("%.2f", $booking_vat);
            $booking_vat_val = sprintf("%.2f", $booking_vat_val);
            $multiply_sum = sprintf("%.2f", $total * $openCount );
            $voucher_rate = sprintf("%.2f", $voucher_rate );

            if($total_times < 3)
                $msg .= "TOTAL HOURS (ADJUSTED TO 3 HOURS)" . $strSpace;
            else
                $msg .= "TOTAL HOURS" . $strSpace . $strSpace . $strSpace;
            $msg .= $booking_times . 'Hrs' ."\r\n";


            $msg .= "SERVICE TOTAL COST" . $strSpace . $strSpace . '£' . $service_amount  ."\r\n";
            $msg .= "ONCE OFF SERVICE FEE" . $strSpace . $strSpace . '£' . $fee  ."\r\n";

            if($booking_discount != 0){
                $msg .= "WEEKLY DISCOUNT (" . $booking_discount_percent .'%)' . $strSpace . $strSpace . '-£' . $booking_discount  ."\r\n";
            }

            if($sunday_premium != 0){
                $msg .= "SUNDAY PREMIUM (" . $sunday_premium_percent .'%)' . $strSpace . $strSpace. '+£' . $sunday_premium  ."\r\n";
            }

            if($voucher_id != '-1'){
                $msg .= "VOUCHER DISCOUNT (" . $sunday_premium_percent .'%)' . $strSpace .$strSpace . '-£' . $voucher_rate  ."\r\n";
            }

            $msg .= "BOOKING AMOUNT" . $strSpace . $strSpace . $strSpace . '£' . $booking_amount  ."\r\n";
            $msg .= "VAT (" . $booking_vat .'%)' . $strSpace . $strSpace . $strSpace . '+£' . $booking_vat_val  ."\r\n";
            $msg .= "TOTAL COST" . $strSpace . $strSpace. $strSpace . '£' . $total .' x ' . $openCount . ' = £' . $multiply_sum ."\r\n";

            $msg .= "\r\n\r\n\r\n" . 'Support Team of KellBell' ."\r\n";
            $msg .= 'Best regards';
        }
        return $msg;
    }

    // Get Booking Detail
    // --------------------------------------------------------------------------------------------------------
    // Booking detail
    // --------------------------------------------------------------------------------------------------------

    public function getBookingDetail($order_id){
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

        $returnHTML = view("customer.booking.booking_form_pdf", ['datas' => $this->view_datas])->render();

        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);

        if (!\File::isDirectory($destinationPath)) {
            \File::makeDirectory($destinationPath, 0777, true, true);
        }

        return PDF::loadHTML($returnHTML)->setWarnings(false)->save($destinationPath.DIRECTORY_SEPARATOR.'booking_form.pdf');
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

    public function getInvoiceDetail($booking_id){
        $invoice = DB::table('invoices')->where('booking_id', $booking_id)->first();
        // Customer
        $invoice->customer = DB::table('users')->where('id', $invoice->client_id)->first();

        // booking
        $booking = DB::table('bookings')->where('order_id', $invoice->booking_id)->first();

        // cleaner
        $invoice->cleaner = DB::table('admin_info')->where('id', $invoice->staff_id)->first();

        // invoice
        $invoice->booking            = $booking;
        $invoice->receipt            = DB::table('receipts')->where('id', $invoice->receipt_id)->first();
        $invoice->credit             = DB::table('credits')->where('id', $invoice->credit_id)->first();
        $this->view_datas['invoice'] = $invoice;

        // customer Id
        $this->view_datas['customerId'] = Session::get('customer');

        // booking detail
        $this->view_datas['cleaner'] = DB::table('admin_info')->where('id', $booking->staff_ids)->first();
        $customer                    = DB::table('users')->where('id', $booking->client_id)->first();
        $billing                     = DB::table('order_client_info')->where('client_id', $booking->client_id)->first();
        if($billing != null){
            $customer->billing_address = ($billing->billing_address != '') ? $billing->billing_address: "";
            $customer->company_phone   = ($billing->company_phone != '') ? $billing->company_phone: "";
            $customer->vat_number      = ($billing->vat_number != '') ? $billing->vat_number: "";
            $customer->register_number = ($billing->register_number != '') ? $billing->register_number: "";
            $customer->purchase_order  = ($billing->purchase_order != '') ? $billing->purchase_order: "";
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
        $this->view_datas['service']    = Services::findById($booking->service_id);
        $this->view_datas['order_date'] = $booking->booking_date_time;
        $this->view_datas['order_id']   = $booking->order_id;

        $this->view_datas['booking_status'] = Bookings::getBookingStatus($booking->booking_status);
        $this->view_datas['booking_times']  = $booking->booking_times;
        $this->view_datas['booking_often']  = $booking->howOften;

        $this->view_datas['booking_total']            = $booking->booking_total;
        $this->view_datas['booking_amount']           = $booking->booking_amount;
        $this->view_datas['service_amount']           = $booking->service_amount;
        $this->view_datas['booking_discount']         = $booking->booking_discount;
        $this->view_datas['booking_discount_percent'] = $booking->booking_discount_percent;
        $this->view_datas['booking_fee']              = $booking->booking_fee;
        $this->view_datas['booking_vat']              = $booking->vat_rate;
        $this->view_datas['booking_vat_val']          = $booking->booking_vat;
        $this->view_datas['sunday_premium']           = $booking->sunday_premium;
        $this->view_datas['sunday_premium_percent']   = $booking->sunday_premium_percent;
        $this->view_datas['voucher_id']               = $booking->voucher_id;
        $this->view_datas['voucher_rate']             = $booking->voucher_rate;

        // howOften and week days
        $this->view_datas['dates']   = Bookings::getBookingDates($booking);
        $this->view_datas['methods'] = Bookings::getMethods($booking->order_id);
        $this->view_datas['addons']  = Bookings::getAddons($booking->order_id);

        $returnHTML = view("customer.booking.invoice_form_pdf", ['datas' => $this->view_datas])->render();

        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $booking_id);

        if (!\File::isDirectory($destinationPath)) {
            \File::makeDirectory($destinationPath, 0777, true, true);
        }

        return PDF::loadHTML($returnHTML)->setWarnings(false)->save($destinationPath.DIRECTORY_SEPARATOR.'invoice_form.pdf');
    }

    public static function reCheckCleanerAvailability($params){

        $cleanerAvailable = true;
        $cleanerBookings  = Bookings::where('staff_ids', $params['cleanerId'])->where('order_date', $params['orderDate'])->get();
                    
        if (count($cleanerBookings) > 0) {

            $startDateTime = $params['bookingTime'];
            $bookHours     = $params['booking_times'];

            if ( strpos( $bookHours, "." ) !== false ) {
                $hoursArray       = explode('.', $bookHours);
                $finishedDateTime = date("Y-m-d H:i", strtotime('+'.$hoursArray[0]. 'hours', strtotime($startDateTime) ));
                $finishedDateTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($finishedDateTime) ));
            }else{
                $finishedDateTime  = date("Y-m-d H:i", strtotime('+'.$bookHours. 'hours', strtotime($startDateTime) ));
            }

            foreach ($cleanerBookings as $bookings) {
                $bookingStartTime = $bookings->booking_date_time;
                $bookingHours     = $bookings->booking_times;

                if ( strpos( $bookingHours, "." ) !== false ) {
                    $bookHoursArray = explode('.', $bookingHours);
                    $bookingEndTime = date("Y-m-d H:i", strtotime('+'.$bookHoursArray[0]. 'hours', strtotime($bookingStartTime) ));
                    $bookingEndTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($bookingEndTime) ));
                }else{
                    $bookingEndTime = date("Y-m-d H:i", strtotime('+'.$bookingHours. 'hours', strtotime($bookingStartTime) ));
                }

                if ( ($startDateTime >= $bookingStartTime) && ($startDateTime <= $bookingEndTime) ) {
                   $cleanerAvailable = false;
                }elseif( ($finishedDateTime >= $bookingStartTime) && ($finishedDateTime <= $bookingEndTime) ){
                    $cleanerAvailable = false;
                }elseif( ($bookingStartTime >= $startDateTime) && ($bookingStartTime <= $finishedDateTime) ){
                    $cleanerAvailable = false;
                }elseif( ($bookingEndTime >= $startDateTime) && ($bookingEndTime <= $finishedDateTime) ){
                    $cleanerAvailable = false;
                }
            }
        }

        return $cleanerAvailable;
    }
}