<?php

/**
 * Created by PhpStorm.
 * User: kbin
 * Date: 8/21/2018
 * Time: 11:04 AM
 */

namespace App\Http\Controllers\Customer;

use App\Models\Bookings;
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
use DB;
use Session;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use App\Models\StripeDetail;

use Cartalyst\Stripe\Stripe;
use PDF;
use Mail;

use App\Models\BookingCount;

use Config;
use Illuminate\Support\Facades\Validator;

class BookingController extends CustomerController
{
    protected $platform = 'customer';
    public $arrDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    function __construct()
    {
        //echo "<pre>";print_r(Config::get('mail'));exit;
        $this->apiKey       = env('STRIPE_SECRET');
        $this->stripeObject = new Stripe($this->apiKey);
    }

    public function index()
    {
        Session::put('menu', 'booking');
        $this->initBooking(-1);

        //voucher getting
        //$this->view_datas['vouchers'] = VoucherUsers::getVouchersByUser(Auth::user()->email);

        return view("{$this->platform}.booking.index", ['datas' => $this->view_datas]);
    }

    public function indexByMode($mode)
    {
        Session::put('menu', 'booking');

        $this->initBooking($mode);
        return view("{$this->platform}.booking.index", ['datas' => $this->view_datas]);
    }

    public function initBooking($mode)
    {
        // get services
        // get services
        $this->view_datas['services'] = array();
        if (Auth::user()) {
            $address   = Auth::user()->address;
            if (!empty($address)) {
                $add_array = explode(',', $address);
                $area      = Area::where('area_name', 'like', '%' . $add_array[0] . '%')->first();
                if ($area) {
                    $area_id = $area->aid;
                    $this->view_datas['services'] = Services::select()->where('aid', $area_id)->get();
                }
            }
        }
        // cleaners
        $oldCleaners = $this->getOldCleaners();

        $newCleaners = $this->getNewCleaners($oldCleaners);

        $this->view_datas['oldCleaners'] = $this->getDetail($oldCleaners);
        $this->view_datas['cleaners'] = $this->getDetail($newCleaners);

        // customers
        $strCustomer = '';
        $customers = DB::table('users')->select('email')->get();
        foreach ($customers as $customer) {
            $strCustomer .= strtolower($customer->email) . ',';
        }
        $this->view_datas['customers'] = $strCustomer;





        // setting
        $this->view_datas['setting'] = Setting::select()->where([['id', '=', '1']])->first();

        // off dates
        $arrDates = array();
        $off_dates = Schedule::getOffDates();
        foreach ($off_dates as $off_date) {
            array_push($arrDates, $off_date->off_date);
        }
        $this->view_datas['off_dates'] = $arrDates;

        // area
        $this->view_datas['area'] = Area::select()->get();
        $this->view_datas["available_area"] = $this->getArea();

        // service mode
        $this->view_datas["service_mode"] = $mode;

        // last address
        $this->view_datas["last_address"] = "";
        if (Auth::user()) {
            $bookings = Bookings::getBookingsByCustomer(Auth::user()->id);
            if (sizeof($bookings) > 0) {
                $last_booking = $bookings[sizeof($bookings) - 1];
                $this->view_datas["last_address"] = $last_booking->customer_address;
            } else {
                $this->view_datas["last_address"] = Auth::user()->address;
            }

            // card information
            $this->view_datas["card"] = Card::getSingleCard(Auth::user()->email);
        } else {
            $this->view_datas["card"] = null;
        }

        // years
        $arrYears = array();
        for ($i = 2000; $i < 2100; $i++) {
            array_push($arrYears, $i);
        }
        $this->view_datas["years"] = $arrYears;
    }

    // get old cleaners
    public function getOldCleaners()
    {
        $arrCleaners = array();
        if (Auth::user() != null) {
            // cleaners
            $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0']])->orderBy(DB::raw('RAND()'))->get();

            // bookings
            $bookings = DB::table('bookings')->where('client_id', Auth::user()->id)->get();

            // get old cleaners from cleaner list
            foreach ($bookings as $booking) {
                foreach ($cleaners as $cleaner) {
                    if ($cleaner->id == $booking->staff_ids) {
                        if (in_array($cleaner, $arrCleaners) != -1) {
                            array_push($arrCleaners, $cleaner);
                        }
                        break;
                    }
                }
            }
        }

        return $arrCleaners;
    }

    // get new cleaners
    public function getNewCleaners($oldCleaners)
    {
        $arrCleaners = array();
        $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0']])->orderBy(DB::raw('RAND()'))->get();
        foreach ($cleaners as $cleaner) {
            if (in_array($cleaner, $oldCleaners) != -1) {
                array_push($arrCleaners, $cleaner);
            }
        }

        return $arrCleaners;
    }

    // get new cleaners by working days & distance from booking address(lat, lng)
    public function getCleanersByOrder(Request $request)
    {
        // get order days from order_date
        $params = $request->all();

        // location
        $lat = $params['lat'];
        $lng = $params['lng'];

        $bookingDateTime = $params['order_date'];
        $dt              = new DateTime($bookingDateTime);
        $date            = $dt->format('Y-m-d');


        $startDateTime   = $bookingDateTime;
        $bookHours       = $request->book_hours;
        $i               = 0;

        if (strpos($bookHours, ".") !== false) {
            $hoursArray       = explode('.', $bookHours);
            $finishedDateTime = date("Y-m-d H:i", strtotime('+' . $hoursArray[0] . 'hours', strtotime($startDateTime)));
            $finishedDateTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($finishedDateTime)));
        } else {
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $bookHours . 'hours', strtotime($startDateTime)));
        }

        // array cleaner
        $arrCleaners = array();
        $cleaners = $this->getDetail($this->getNewCleaners($this->getOldCleaners()));

        shuffle($cleaners);
        // check cleaners base on conditions
        foreach ($cleaners as $cleaner) {
            $unavailable_days = array();
            if(!empty($cleaner['detail'])){
                $unavailableDays  = $cleaner['detail']->unavailable_days;

            }
            if (!empty($unavailableDays) && $unavailableDays != null) {
                $unavailable_days = explode(',', $unavailableDays);
            }

            $cleaner->disable = 0;
            $cleanerBookings  = Bookings::where('staff_ids', $cleaner->id)->where('order_date', $date)->where('booking_status', 'A')->get();

            if (count($cleanerBookings) > 0) {
                foreach ($cleanerBookings as $bookings) {
                    $bookingStartTime = $bookings->booking_date_time;
                    $bookingHours     = $bookings->booking_times;

                    if (strpos($bookingHours, ".") !== false) {
                        $bookHoursArray = explode('.', $bookingHours);
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookHoursArray[0] . 'hours', strtotime($bookingStartTime)));
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($bookingEndTime)));
                    } else {
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookingHours . 'hours', strtotime($bookingStartTime)));
                    }

                    if (($startDateTime >= $bookingStartTime) && ($startDateTime <= $bookingEndTime)) {
                        $cleaner->disable = 1;
                    } elseif (($finishedDateTime >= $bookingStartTime) && ($finishedDateTime <= $bookingEndTime)) {
                        $cleaner->disable = 1;
                    } elseif (($bookingStartTime >= $startDateTime) && ($bookingStartTime <= $finishedDateTime)) {
                        $cleaner->disable = 1;
                    } elseif (($bookingEndTime >= $startDateTime) && ($bookingEndTime <= $finishedDateTime)) {
                        $cleaner->disable = 1;
                    }
                }
            }

            if (!in_array($date, $unavailable_days)) { // Check if staff is available for perticular date
                // check order_dates with current booking dates of cleaner
                if ($this->checkBookingDates($cleaner, $params)) {
                    // get cleaner's lat, lng to array
                    $area_id = [];
                    if($cleaner['detail']){
                        $area_id = explode(",", $cleaner['detail']->area_id);
                        if ($this->checkArea($lat, $lng, $area_id)) {
                            array_push($arrCleaners, $cleaner);
                        }

                    }
                }
            }

            if ($cleaner->disable == 1 || $cleaner->enable_booking == 'N') {
                $i++;
            }
        }

        $displayMessage = 0;
        if (count($arrCleaners) == $i || count($arrCleaners) < $i) {
            $displayMessage = 1;
        }

        $previousCleanerAvailable =  $this->checkPreviousCleanerAvailable($params);

        die(json_encode(['success' => 1, 'cleaners' => $arrCleaners, 'displayMessage' => $displayMessage, 'previousCleanerAvailable' => $previousCleanerAvailable]));
    }

    public function checkBookingDates($cleaner, $params)
    {
        return true;

        // order information
        $order_date = $params['order_date'];
        $howOften = $params['howOften'];
        $order_day = Bookings::getDayWithDate($order_date);

        // cleaner information
        $cleaner_weekDays = explode(',', $cleaner->detail->work_days);
        $cleaner_bookings = Bookings::getBookingsByCleaner($cleaner->id);

        // check based on howOften mode...(One time=0, weekly=1, 2nd=2, 3rd=3, 4th=4)
        if ($howOften == '0') {
            // check if cleaner can work for order days
            if (!in_array($order_day, $cleaner_weekDays)) {
                return false;
            }

            // check if order date is in booking dates for cleaner
            foreach ($cleaner_bookings as $booking) {
                $booking_dates = Bookings::getBookingDates($booking);
                foreach ($booking_dates as $objDate) {
                    $bookDate = new DateTime($objDate['date']);
                    if ($bookDate == new DateTime($order_date)) {
                        return false;
                    }
                }
            }
        } else {
            // create date for new booking
            $new_booking_dates = Bookings::getRepeatDatesWithDays($order_date, $params['weekDays']);
            foreach ($cleaner_bookings as $booking) {
                // check if new booking date is already passed
                $new_booking_first_date = $new_booking_dates[0];
                $obj_first_date = new DateTime($new_booking_first_date['date']);
                $today = new DateTime('now');
                if ($today >= $obj_first_date) {
                    return false;
                }

                // check if weekly mode is same...
                $old_booking_dates = Bookings::getBookingDates($booking);
                foreach ($new_booking_dates as $new_bookDate) {
                    foreach ($old_booking_dates as $old_bookDate) {
                        // check if every 2nd, 3rd, 4th weeks
                        $obj_old_bookDate = new DateTime($old_bookDate['date']);
                        $obj_new_bookDate = new DateTime($new_bookDate['date']);

                        $diff_dates = $obj_old_bookDate->diff($obj_new_bookDate)->days;
                        $diff_weeks = round($diff_dates / 7);
                        if ($booking->howOften != 0) {
                            $weekMode = $diff_weeks % $booking->howOften;
                            if ($weekMode == 0) {
                                return false;
                            }
                        }
                    }
                }
            }
        }

        return true;
    }

    // check if cleaner is in service area
    public function checkArea($lat, $lng, $area_id)
    {
        return true;

        $xarray = array();
        $yarray = array();

        foreach ($area_id as $area) {
            $oarea = Area::where('aid', $area)->first();
            $areas = explode("||", $oarea["vertices"]);

            foreach ($areas as $row) {
                $temp = explode(",", $row);

                for ($i = 0; $i < count($temp); $i++) {
                    if ($i % 2 == 0) {
                        array_push($xarray, floatval($temp[$i]));
                    } else {
                        array_push($yarray, floatval($temp[$i]));
                    }
                }

                if ($this->check_in(floatval($lat), floatval($lng), $xarray, $yarray)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function check_in($lat, $lng, $vertices_x, $vertices_y)
    {

        $points_polygon = count($vertices_x) - 1;   // number vertices - zero-based array
        $longitude_x = $lat;                        // x-coordinate of the point to test
        $latitude_y = $lng;                         // y-coordinate of the point to test

        if ($this->is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)) {
            return true;
        }

        return false;
    }

    public function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
    {
        $i = $j = $c = 0;
        for ($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++) {
            if ((($vertices_y[$i]  >  $latitude_y != ($vertices_y[$j] > $latitude_y)) &&
                ($longitude_x < ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i]))) {
                $c = !$c;
            }
        }
        return $c;
    }

    // get detail with cleaner id
    public function getDetail($cleaners)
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
    // get area with cleaner id
    public function getArea()
    {
        $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['enable_booking', '=', 'Y']])->get();

        $array = array();
        foreach ($cleaners as $cleaner) {
            $detail = DB::table('staff_detail')->where('staff_id', $cleaner->id)->first();
            if (isset($detail)) {
                $area = explode(",", $detail->area_id);
                foreach ($area as $row) {
                    if (!in_array($row, $array)) {
                        array_push($array, $row);
                    }
                }
            }
        }
        return $array;
    }

    // get service
    public function getService($id)
    {
        $arrUnit = array();
        $addons = array();

        // get units array
        $methods = ServiceMethod::select()->where([['service_id', '=', $id], ['status', '=', 'E']])->get();
        // dd($methods);
        if (sizeof($methods) > 0) {
            $method = $methods[0];
            $units = ServiceMethodUnit::select()->where([['services_id', '=', $id], ['methods_id', '=', $method['id']], ['status', '=', 'E']])->get();
            if (sizeof($units) > 0) {
                foreach ($units as $unit) {
                    array_push($arrUnit, $unit);
                }
            }
        }

        // get addons with first method id
        if (sizeof($methods) > 0) {
            $addons = ServiceAddons::select()->where([['service_id', '=', $id], ['method_id', '=', $methods[0]->id], ['status', '=', 'E']])->get();
        }

        // get service type
        $service = Services::select()->where([['id', '=', $id]])->get(); //var_dump($service_type[0]); exit;

        // return
        die(json_encode(['success' => 1, 'type' => $service[0]['hasType'], 'methods' => $methods, 'units' => $arrUnit, 'addons' => $addons]));
    }
    public function getServiceNew($id)
    {
        $arrUnit = array();
        $addons = array();

        // get units array
        $methods = ServiceMethod::select()->where([['service_id', '=', $id], ['status', '=', 'E']])->get();
        // dd($methods);
        if (sizeof($methods) > 0) {
            $method = $methods[0];
            $units = ServiceMethodUnit::select()->where([['services_id', '=', $id], ['methods_id', '=', $method['id']], ['status', '=', 'E']])->get();
            if (sizeof($units) > 0) {
                foreach ($units as $unit) {
                    array_push($arrUnit, $unit);
                }
            }
        }

        // get addons with first method id
        if (sizeof($methods) > 0) {
            $addons = ServiceAddons::select()->where([['service_id', '=', $id], ['method_id', '=', $methods[0]->id], ['status', '=', 'E']])->get();
        }

        // get service type
        $service = Services::select()->where([['id', '=', $id]])->get(); //var_dump($service_type[0]); exit;

        // return
        die(json_encode(['success' => 1, 'type' => $service[0]['hasType'], 'methods' => $methods, 'units' => $arrUnit, 'addons' => $addons]));
    }

    public function getAddons($id)
    {
        $method = ServiceMethod::select()->where([['id', '=', $id]])->get();
        $service_id = $method[0]['service_id'];

        // addons
        $addons = ServiceAddons::select()->where([['service_id', '=', $service_id], ['method_id', '=', $id], ['status', '=', 'E']])->get();

        // units
        $arrUnit = array();
        $units = ServiceMethodUnit::select()->where([['services_id', '=', $service_id], ['methods_id', '=', $id], ['status', '=', 'E']])->get();
        if (sizeof($units) > 0) {
            foreach ($units as $unit) {
                array_push($arrUnit, $unit);
            }
        }

        // return
        die(json_encode(['success' => 1, 'units' => $arrUnit, 'addons' => $addons, 'method' => $method[0]]));
    }

    // --------------------------------------------------------------------------------------
    // save booking
    // --------------------------------------------------------------------------------------

    public function postSaveBooking(Request $request)
    {
        $params = $request->all();
        // save booking
        $info = Bookings::saveBooking($params);

        if (isset($info['message'])) {
            $cleanerDetails = DB::table('staff_detail')->where('staff_id', $info['cleaner_id'])->first();
            if (isset($cleanerDetails)) {
                $areaDetail     = DB::table('area')->where('aid', $cleanerDetails->area_id)->first();

                $month = date('m');
                $data  = array(
                    'booking_count' => 1,
                    'month'         => $month,
                    'area_name'     => $areaDetail->area_name,
                );

                BookingCount::create($data);
            }

            die(json_encode(['success' => 0]));
        }

        $customer_id = $info['customer_id'];
        $booking_id = $info['booking_id'];

        // auto login
        if ($customer_id > 0) {
            $this->getBookingDetail($booking_id);
            $this->getInvoiceDetail($booking_id);
            $this->sendEmail($customer_id, $booking_id);
            // user login with user information
            Auth::loginUsingId($customer_id);

            // return
            die(json_encode(['success' => 1, 'customer' => $customer_id]));
        } else {
            die(json_encode(['error' => 1]));
        }
    }

    // --------------------------------------------------------------------------------------
    // get potential customers
    // --------------------------------------------------------------------------------------

    public function postPotential(Request $request)
    {
        $params = $request->only('service_type', 'email', 'address');
        $potential = DB::table('guest')->where('service_type', $params['service_type'])->where('email', $params['email'])->where('address', $params['address'])->first();
        $potential_user = DB::table('users')->where('email', $params['email'])->first();
        if (($potential == null) && ($potential_user == null)) {
            DB::table('guest')->insert(['service_type' => $params['service_type'], 'type' => 1, 'email' => $params['email'], 'address' => $params['address']]);
        }

        die(json_encode(['success' => 1]));
    }

    // --------------------------------------------------------------------------------------
    // login
    // --------------------------------------------------------------------------------------

    public function postCheckLogin(Request $request)
    {
        // attempt login
        $params = $request->only('email', 'password');
        if (Auth::attempt($params, true)) {
            // check if customer is cleaner?
            $user = Auth::user();
            if ($user->staff_id == '-1') {
                die(json_encode(['success' => 1, 'user' => $user->id]));
                return;
            }
        }

        die(json_encode(['error' => 1]));
    }

    public function loginWithUserId($user, $service_mode)
    {
        // save login session
        Auth::loginUsingId($user);

        // redirect
        return redirect()->route("{$this->platform}.booking.mode", ['mode' => $service_mode]);
    }

    public function profileWithUserId($user)
    {
        // save login session
        Auth::loginUsingId($user);

        // redirect
        return redirect()->route("customer.profile.index", ['id' => '2']);
    }

    public function get_cleaners(Request $request)
    {

        $arrCleaners = array();
        $cleaners = Staffs::select()->where([['role', '=', 'staff']])->get();
        foreach ($cleaners as $cleaner) {
            array_push($arrCleaners, $cleaner);
        }

        $result['cleaners'] = $arrCleaners;
        return response()->json($result, 200);
    }

    // -----------------------------------------------------------------------------------
    // Check Voucher code
    // -----------------------------------------------------------------------------------

    public function postCheckVoucher(Request $request)
    {
        $params = $request->only('voucher_code', 'email');

        // get voucher code
        $voucher = Voucher::getVoucherCode($params['voucher_code']);
        if ($voucher == null) {
            die(json_encode(['error' => 1]));
        } else {
            // check expired...
            $today = new DateTime('now');
            $fnStart = new DateTime($voucher->fnStart);
            $fnEnd = new DateTime($voucher->fnEnd);

            if (($today < $fnStart) || ($today > $fnEnd)) {
                die(json_encode(['success' => 2]));
            } else {
                $info = array('email' => $params['email'], 'voucher_id' => $voucher->id, 'times' => $voucher->times);
                $voucher_user = VoucherUsers::getVoucherUser($params['email'], $voucher->id);
                if ($voucher_user == null) {
                    // create a voucher user
                    $voucher_user = new VoucherUsers($info);
                    $voucher_user->save();
                } else {
                    if ($voucher_user->times == 0) {
                        die(json_encode(['success' => 2]));
                        return;
                    }

                    // update voucher user
                    $codeTimes = $voucher_user->times - 1;
                    VoucherUsers::updateVoucherUser($params['email'], $voucher->id, $codeTimes);
                }

                // return
                die(json_encode(['success' => 1, 'voucher_id' => $voucher->id, 'mode' => $voucher->voucher_mode, 'percent' => $voucher->percent, 'hourRate' => $voucher->hourRate]));
            }
        }
    }

    // -----------------------------------------------------------------------------------
    // create credit card
    // -----------------------------------------------------------------------------------

    public function postCreateCard(Request $request)
    {
        $params          = $request->all();
        $customerId      = "";
        if (Auth::user()) {
            $currentUser     = Auth::user();
            $isCustomerExist = DB::table('stripe_detail')->where('userid', $currentUser->id)->first();
            if (empty($isCustomerExist)) {
                $addCustomer = $this->stripeObject->customers()->create([
                    'email' => $currentUser->email,
                    'name' => $currentUser->first_name . " " . $currentUser->last_name,
                    'phone' => $currentUser->phone,
                ]);

                $insertStripeDetail = DB::table('stripe_detail')->insert(
                    ['userid' => $currentUser->id, 'stripe_customer_id' => $addCustomer['id']]
                );

                $customerId = $addCustomer['id'];
            } else {
                $customerId = $isCustomerExist->stripe_customer_id;
            }
        } else {
            $addCustomer = $this->stripeObject->customers()->create([
                'email' => $params['email'],
                'name' => $params['name'] . " " . $params['surname'],
            ]);

            $insertStripeDetail = DB::table('stripe_detail')->insert(
                ['userid' => 0, 'stripe_customer_id' => $addCustomer['id']]
            );

            $customerId = $addCustomer['id'];
        }


        $newCard                  = $this->stripeObject->cards()->create($customerId, $params['token_id']);
        $params['stripe_card_id'] = $newCard['id'];

        if (Auth::user()) {
            $params['userid'] = $currentUser->id;
        } else {
            $params['userid'] = 0;
        }

        $card = new Card($params);
        if ($card->save()) {
            die(json_encode(['success' => 1, 'card_id' => $card->id, 'customer_id' => $customerId]));
        } else {
            die(json_encode(['error' => 1]));
        }
    }
    //---------------------------------------------------------
    //geting Redemed Voucher
    //---------------------------------------------------------
    public function postRedemeedVoucher(Request $request)
    {
        print_r($request);
        die("here");
    }

    function getPreviousCleaner(Request $request)
    {
        $params               = $request->all();
        $bookingDateTime      = $request->order_date;
        $dt                   = new DateTime($bookingDateTime);
        $date                 = $dt->format('Y-m-d');
        $oldCleaners          = $this->getDetail($this->getOldCleaners());
        $previousCleanerArray = array();
        $startDateTime        = $bookingDateTime;
        $bookHours            = $request->book_hours;
        $i                    = 0;

        if (strpos($bookHours, ".") !== false) {
            $hoursArray = explode('.', $bookHours);
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $hoursArray[0] . 'hours', strtotime($startDateTime)));
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($finishedDateTime)));
        } else {
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $bookHours . 'hours', strtotime($startDateTime)));
        }

        shuffle($oldCleaners);

        foreach ($oldCleaners as $key => $value) {
            $unavailable_days = array();
            if(!empty($value['detail'])){
                $unavailableDays  = $value['detail']->unavailable_days;

            }
            if (!empty($unavailableDays) && $unavailableDays != null) {
                $unavailable_days = explode(',', $unavailableDays);
            }

            if (!in_array($date, $unavailable_days)) { // Check if staff is available for perticular date
                $previousCleanerArray[$key]['id']          = $value->id;
                $previousCleanerArray[$key]['image']       = $value->image;
                $previousCleanerArray[$key]['review']      = $value->review;
                $previousCleanerArray[$key]['id']          = $value->id;
                $previousCleanerArray[$key]['description'] = $value->description;
                $previousCleanerArray[$key]['detail']      = $value['detail'];
                $previousCleanerArray[$key]['firstname']   = $value['firstname'];
                $previousCleanerArray[$key]['surname']     = $value['surname'];

                if (sizeOf($value['questions']) > 0) {
                    $previousCleanerArray[$key]['questions'] = $value['questions'];
                } else {
                    $previousCleanerArray[$key]['questions'] = array();
                }
                $previousCleanerArray[$key]['enable_booking'] = $value->enable_booking;

                $previousCleanerArray[$key]['disable'] = 0;
                $cleanerBookings = Bookings::where('staff_ids', $value->id)->where('order_date', $date)->where('booking_status', 'A')->get();

                if (count($cleanerBookings) > 0) {
                    foreach ($cleanerBookings as $bookings) {
                        $bookingStartTime = $bookings->booking_date_time;
                        $bookingHours     = $bookings->booking_times;

                        if (strpos($bookingHours, ".") !== false) {
                            $bookHoursArray = explode('.', $bookingHours);
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookHoursArray[0] . 'hours', strtotime($bookingStartTime)));
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($bookingEndTime)));
                        } else {
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookingHours . 'hours', strtotime($bookingStartTime)));
                        }

                        if (($startDateTime >= $bookingStartTime) && ($startDateTime <= $bookingEndTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($finishedDateTime >= $bookingStartTime) && ($finishedDateTime <= $bookingEndTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($bookingStartTime >= $startDateTime) && ($bookingStartTime <= $finishedDateTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($bookingEndTime >= $startDateTime) && ($bookingEndTime <= $finishedDateTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        }
                    }
                }

                if ($previousCleanerArray[$key]['disable'] == 1 || $value->enable_booking == 'N') {
                    $i++;
                }
            }
        }

        $displayMessage = 0;
        if (count($previousCleanerArray) == $i || count($previousCleanerArray) < $i) {
            $displayMessage = 1;
        }

        $newCleanerAvailable = $this->checkNewCleanerAvailable($bookingDateTime, $bookHours, $params);

        $data['oldCleaners']         = $previousCleanerArray;
        $data['cntIndex']            = 1;
        $data['displayMessage']      = $displayMessage;
        $data['newCleanerAvailable'] = $newCleanerAvailable;
        $data['setting']             = Setting::select()->where([['id', '=', '1']])->first();
        $returnHTML                  = view("{$this->platform}.booking.previous_cleaner", $data)->render();
        return Response::json($returnHTML);
    }

    public function getCardDetail(Request $request)
    {
        $cardDetail = Card::find($request->cardId); //getSingleCard(Auth::user()->email);
        die(json_encode(['success' => 1, 'cardData' => json_encode($cardDetail)]));
    }

    public function postUpdateCard(Request $request)
    {
        // Define the rules for validation
        $rules = [
            'expriry_year' => ['required', 'integer', 'digits:4', 'numeric', function ($attribute, $value, $fail) {

                $currentYear = date('Y');
                $currentMonth = date('n');

                if ($value < $currentYear) {
                    $fail(" Invalid year.");
                }

                if ($value == $currentYear && request()->input('expriry_month', 0) < $currentMonth) {
                    $fail("Invalid month.");
                }
            }],
            'expriry_month' => ['required', 'integer', 'between:1,12'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $error = $validator->errors()->first();
            return response()->json(['success' => false, 'error' => $error]);
        }

        $params = $request->all();
        // $params   = array();
        // parse_str($formData, $params);
        $expriry_month =  $params['expriry_month'];
        if ($expriry_month < 10) {
            $expriry_month = sprintf("%02d", $expriry_month);
        }

        //$expriry_year = substr($params['expriry_year'], 2);
        $expriry_year = (int)$params['expriry_year'];

        $this->stripeObject->cards()->update($params['stripe_cus_id'], $params['stripe_card_id'], [
            'name'        => $params['card_holder_name'] . " " . $params['card_sur_name'],
            'address_zip' => $params['card_postal_code'],
            'exp_month'   => $expriry_month,
            'exp_year'    => $expriry_year,
        ]);

        $cardDetails              = Card::find($params['card_db_id']);
        $cardDetails->name        = $params['card_holder_name'];
        $cardDetails->surname     = $params['card_sur_name'];
        $cardDetails->postal_code = $params['card_postal_code'];
        $cardDetails->business    = $params['card_business'];
        $cardDetails->exp_month   = $expriry_month;
        $cardDetails->exp_year    = $expriry_year;

        if ($cardDetails->save()) {
            die(json_encode(['success' => 1]));
        }
    }

    // Get Booking Detail
    // --------------------------------------------------------------------------------------------------------
    // Booking detail
    // --------------------------------------------------------------------------------------------------------

    public function getBookingDetail($order_id)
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
        if ($invoice == null) {
            $this->view_datas['invoice'] = 'Not';
        } else {
            $this->view_datas['invoice'] = 'Invoiced';
        }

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

        return PDF::loadHTML($returnHTML)->setPaper('a3')->setWarnings(false)->save($destinationPath . DIRECTORY_SEPARATOR . 'booking_form.pdf');
    }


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

    function sendEmail($customer_id, $order_id)
    {
        $setting    = Setting::findById(1);
        $from       = $setting->senderEmail;
        $customer   = DB::table('users')->where('id', $customer_id)->pluck('email');
        $attachFile = "";
        $destinationPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'bookings' . DIRECTORY_SEPARATOR . $order_id);
        $bookingFile = $destinationPath . DIRECTORY_SEPARATOR . 'booking_form.pdf';
        if (\File::exists($bookingFile)) {
            $attachFile = $bookingFile;
        }

        $data = array();

        $emailData = array(
            'from'       => $from,
            'name'       => "kellbell Service",
            'to'         => $customer[0],
            'attachFile' => $attachFile,
        );

        Mail::send('customer.booking.booking_mail', $data, function ($message) use ($emailData) {
            $message->to($emailData['to'])->subject('Your booking confirmed');
            if (!empty($emailData['attachFile'])) {
                $message->attach($emailData['attachFile']);
            }
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
    }

    public function getInvoiceDetail($booking_id)
    {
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
        if ($billing != null) {
            $customer->billing_address = ($billing->billing_address != '') ? $billing->billing_address : "";
            $customer->company_phone   = ($billing->company_phone != '') ? $billing->company_phone : "";
            $customer->vat_number      = ($billing->vat_number != '') ? $billing->vat_number : "";
            $customer->register_number = ($billing->register_number != '') ? $billing->register_number : "";
            $customer->purchase_order  = ($billing->purchase_order != '') ? $billing->purchase_order : "";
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

        return PDF::loadHTML($returnHTML)->setPaper('a3')->setWarnings(false)->save($destinationPath . DIRECTORY_SEPARATOR . 'invoice_form.pdf');
    }

    public function checkNewCleanerAvailable($bookingDateTime, $bookHours, $params)
    {

        $dt              = new DateTime($bookingDateTime);
        $date            = $dt->format('Y-m-d');
        $startDateTime   = $bookingDateTime;
        $i               = 0;

        if (strpos($bookHours, ".") !== false) {
            $hoursArray       = explode('.', $bookHours);
            $finishedDateTime = date("Y-m-d H:i", strtotime('+' . $hoursArray[0] . 'hours', strtotime($startDateTime)));
            $finishedDateTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($finishedDateTime)));
        } else {
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $bookHours . 'hours', strtotime($startDateTime)));
        }

        // array cleaner
        $arrCleaners = array();
        $cleaners = $this->getDetail($this->getNewCleaners($this->getOldCleaners()));

        // check cleaners base on conditions
        foreach ($cleaners as $cleaner) {
            $unavailable_days = array();
            if(!empty($cleaner['detail'])){

                $unavailableDays  = $cleaner['detail']->unavailable_days;
            }
            if (!empty($unavailableDays) && $unavailableDays != null) {
                $unavailable_days = explode(',', $unavailableDays);
            }

            $cleaner->disable = 0;
            $cleanerBookings  = Bookings::where('staff_ids', $cleaner->id)->where('order_date', $date)->get();

            if (count($cleanerBookings) > 0) {
                foreach ($cleanerBookings as $bookings) {
                    $bookingStartTime = $bookings->booking_date_time;
                    $bookingHours     = $bookings->booking_times;

                    if (strpos($bookingHours, ".") !== false) {
                        $bookHoursArray = explode('.', $bookingHours);
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookHoursArray[0] . 'hours', strtotime($bookingStartTime)));
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($bookingEndTime)));
                    } else {
                        $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookingHours . 'hours', strtotime($bookingStartTime)));
                    }

                    if (($startDateTime >= $bookingStartTime) && ($startDateTime <= $bookingEndTime)) {
                        $cleaner->disable = 1;
                    } elseif (($finishedDateTime >= $bookingStartTime) && ($finishedDateTime <= $bookingEndTime)) {
                        $cleaner->disable = 1;
                    } elseif (($bookingStartTime >= $startDateTime) && ($bookingStartTime <= $finishedDateTime)) {
                        $cleaner->disable = 1;
                    } elseif (($bookingEndTime >= $startDateTime) && ($bookingEndTime <= $finishedDateTime)) {
                        $cleaner->disable = 1;
                    }
                }
            }

            if (!in_array($date, $unavailable_days)) { // Check if staff is available for perticular date
                // check order_dates with current booking dates of cleaner
                if ($this->checkBookingDates($cleaner, $params)) {
                    // get cleaner's lat, lng to array
                    $area_id = explode(",", $cleaner->detail->area_id);
                    if ($this->checkArea($params['lat'], $params['lng'], $area_id)) {
                        array_push($arrCleaners, $cleaner);
                    }
                }
            }

            if ($cleaner->disable == 1 || $cleaner->enable_booking == 'N') {
                $i++;
            }
        }

        $isAvailable = 1;
        if (count($arrCleaners) == $i || count($arrCleaners) < $i) {
            $isAvailable = 0;
        }

        return $isAvailable;
    }

    public function checkPreviousCleanerAvailable($params)
    {
        $bookingDateTime      = $params['order_date'];
        $dt                   = new DateTime($bookingDateTime);
        $date                 = $dt->format('Y-m-d');
        $oldCleaners          = $this->getDetail($this->getOldCleaners());
        $previousCleanerArray = array();
        $startDateTime        = $bookingDateTime;
        $bookHours            = $params['book_hours'];
        $i                    = 0;

        if (strpos($bookHours, ".") !== false) {
            $hoursArray = explode('.', $bookHours);
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $hoursArray[0] . 'hours', strtotime($startDateTime)));
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($finishedDateTime)));
        } else {
            $finishedDateTime  = date("Y-m-d H:i", strtotime('+' . $bookHours . 'hours', strtotime($startDateTime)));
        }

        foreach ($oldCleaners as $key => $value) {
            $unavailable_days = array();
            if(!empty($value['detail'])){
                $unavailableDays  = $value['detail']->unavailable_days;
            }
            if (!empty($unavailableDays) && $unavailableDays != null) {
                $unavailable_days = explode(',', $unavailableDays);
            }

            if (!in_array($date, $unavailable_days)) { // Check if staff is available for perticular date
                $previousCleanerArray[$key]['id']          = $value->id;
                $previousCleanerArray[$key]['image']       = $value->image;
                $previousCleanerArray[$key]['review']      = $value->review;
                $previousCleanerArray[$key]['id']          = $value->id;
                $previousCleanerArray[$key]['description'] = $value->description;
                $previousCleanerArray[$key]['detail']      = $value['detail'];
                $previousCleanerArray[$key]['firstname']   = $value['firstname'];
                $previousCleanerArray[$key]['surname']     = $value['surname'];

                if (sizeOf($value['questions']) > 0) {
                    $previousCleanerArray[$key]['questions'] = $value['questions'];
                } else {
                    $previousCleanerArray[$key]['questions'] = array();
                }
                $previousCleanerArray[$key]['enable_booking'] = $value->enable_booking;

                $previousCleanerArray[$key]['disable'] = 0;
                $cleanerBookings = Bookings::where('staff_ids', $value->id)->where('order_date', $date)->get();

                if (count($cleanerBookings) > 0) {
                    foreach ($cleanerBookings as $bookings) {
                        $bookingStartTime = $bookings->booking_date_time;
                        $bookingHours     = $bookings->booking_times;

                        if (strpos($bookingHours, ".") !== false) {
                            $bookHoursArray = explode('.', $bookingHours);
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookHoursArray[0] . 'hours', strtotime($bookingStartTime)));
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+30 minutes', strtotime($bookingEndTime)));
                        } else {
                            $bookingEndTime = date("Y-m-d H:i", strtotime('+' . $bookingHours . 'hours', strtotime($bookingStartTime)));
                        }

                        if (($startDateTime >= $bookingStartTime) && ($startDateTime <= $bookingEndTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($finishedDateTime >= $bookingStartTime) && ($finishedDateTime <= $bookingEndTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($bookingStartTime >= $startDateTime) && ($bookingStartTime <= $finishedDateTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        } elseif (($bookingEndTime >= $startDateTime) && ($bookingEndTime <= $finishedDateTime)) {
                            $previousCleanerArray[$key]['disable'] = 1;
                        }
                    }
                }

                if ($previousCleanerArray[$key]['disable'] == 1 || $value->enable_booking == 'N') {
                    $i++;
                }
            }
        }

        $isAvailable = 1;
        if (count($previousCleanerArray) == $i || count($previousCleanerArray) < $i) {
            $isAvailable = 0;
        }

        return $isAvailable;
    }

    public function getServiceForUser(Request $request)
    {
        $address  = $request->address;
        $area     = Area::where('area_name', 'like', '%' . $address[0] . '%')->first();
        $services = array();
        if ($area) {
            $services = Services::select()->where('aid', $area->aid)->get();
        }

        if (count($services) > 0) {
            $service_html = '<div class="row services">';
            foreach ($services as $service) {
                $service_image = asset('public/customer/img/services/' . $service->image);

                $service_html .= '<div class="col-xs-6 col-sm-3 mt-sm service_item" data-service-id = "' . $service->id . '">';
                $service_html .= '<span class="thumb-info thumb-info-lighten">';
                $service_html .= ' <span class="thumb-info-wrapper">';
                $service_html .= ' <img src="' . $service_image . '" class="img-responsive" alt=""/>';
                $service_html .= '</span> </span>';
                $service_html .= '<h5 class="text-uppercase mt-md text-center">' . $service->title . '</h5></div>';
            }
            $service_html .= '</div>';

            die(json_encode(['success' => 1, 'services' => $service_html]));
        } else {
            die(json_encode(['success' => 0]));
        }
    }
}
