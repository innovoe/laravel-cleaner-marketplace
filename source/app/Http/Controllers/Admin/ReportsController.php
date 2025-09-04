<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bookings;
use App\Models\StaffDetails;
use App\Models\StaffCommission;
use App\Models\Staffs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use DateTime;
use Carbon\Carbon;
use DB;
use App\Models\BookingCount;

class ReportsController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->menu = 'reports';
        $this->plateform = 'reports';
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);
        $this->checkIn($request);
    }

    // -------------------------------------------------------------------------------------
    // get sales
    // -------------------------------------------------------------------------------------

    public function getSaleList(Request $request)
    {
        Session::put('menu', $this->menu);

        $this->view_datas['bookings'] = $this->getSalesByDate('','');
        $this->view_datas['years'] = $this->getYears($this->view_datas['bookings'], 'booking');
        $this->view_datas['year'] = $this->view_datas['years'][0];
        $this->view_datas['month'] = 'All';
        return view("admin.{$this->plateform}.sales", ['datas' => $this->view_datas]);
    }


    public function getSaleListByDate($date)
    {
        Session::put('menu', $this->menu);

        $strYear = substr($date, 0,4);
        $strMonth = substr($date, 5,2);

        $this->view_datas['bookings'] = $this->getSalesByDate($strYear, $strMonth);
        $this->view_datas['years'] = $this->getYears($this->view_datas['bookings'], 'booking');
        $this->view_datas['year'] = $strYear;
        $this->view_datas['month'] = $strMonth;
        return view("admin.{$this->plateform}.sales", ['datas' => $this->view_datas]);
    }

    public function getSalesByDate($strYear, $strMonth)
    {
        // filter date
        if (($strYear == '') && ($strMonth == '')) {
            $strStartDate = '1899-01-01';
            $strEndDate = '3000-12-31';
        } else {
            if ($strMonth != 'All') {
                $strStartDate = $strYear . '-' . $strMonth . '-01';
                $strEndDate = $strYear . '-' . $strMonth . '-31';
            } else {
                $strStartDate = $strYear . '-01-01';
                $strEndDate = $strYear . '-12-31';
            }
        }

        // bookings
        $arrBooking = array();
        $bookings = Bookings::getAllBookings();
        foreach ($bookings as $booking) {

            $startDate = new DateTime($strStartDate);
            $endDate = new DateTime($strEndDate);
            $orderDate = new DateTime($booking->order_date);

            if (($orderDate >= $startDate) && ($orderDate <= $endDate)) {

                $staff_commission = StaffCommission::check_staff_commision_payment($booking->order_id);
                if ($staff_commission != null) {
                    $booking->commission = $staff_commission[0]->total_commission;
                } else {
                    $cleaner = StaffDetails::getDetailByStaffId($booking->staff_ids);
                    $booking->commission = $booking->booking_amount * $cleaner->cur_comm / 100;
                }

                array_push($arrBooking, $booking);
            }
        }

        return $arrBooking;
    }

    // -------------------------------------------------------------------------------------
    // Employee Commission
    // -------------------------------------------------------------------------------------

    public function getCommissionList(Request $request)
    {
        Session::put('menu', $this->menu);

        // show commission view
        $arrCommission = StaffCommission::all();
        $this->view_datas['cleaners'] = $this->getCommissionByDate('', '');
        $this->view_datas['years'] = $this->getYears($arrCommission, 'commission');
        $this->view_datas['year'] = $this->view_datas['years'][0];
        $this->view_datas['month'] = 'All';
        return view("admin.{$this->plateform}.commission", ['datas' => $this->view_datas]);
    }

    public function getCommissionListByDate($date)
    {
        Session::put('menu', $this->menu);

        $strYear = substr($date, 0,4);
        $strMonth = substr($date, 5,2);

        // show commission view
        $arrCommission = StaffCommission::all();
        $this->view_datas['cleaners'] = $this->getCommissionByDate($strYear, $strMonth);
        $this->view_datas['years'] = $this->getYears($arrCommission, 'commission');
        $this->view_datas['year'] = $strYear;
        $this->view_datas['month'] = $strMonth;
        return view("admin.{$this->plateform}.commission", ['datas' => $this->view_datas]);
    }

    public function getCommissionByDate($strYear, $strMonth)
    {
        if (($strYear == '') && ($strMonth == '')) {
            $strStartDate = '1899-01-01';
            $strEndDate = '3000-12-31';

        } else {

            if ($strMonth != 'All') {
                $strStartDate = $strYear . '-' . $strMonth . '-01';
                $strEndDate = $strYear . '-' . $strMonth . '-31';
            } else {
                $strStartDate = $strYear . '-01-01';
                $strEndDate = $strYear . '-12-31';
            }
        }

        // get all cleaners with total commission
        $bookings = Bookings::all();
        $arrCleaner = Staffs::all();
        $arrCommission = StaffCommission::all();

        // filter bookings with cleaner id
        foreach ($bookings as $booking) {
            foreach ($arrCommission as $commission) {
                if ($booking->order_id == $commission->order_id) {
                    foreach ($arrCleaner as $cleaner) {
                        if ($booking->staff_ids == $cleaner->id) {
                            $startDate = new DateTime($strStartDate);
                            $endDate = new DateTime($strEndDate);
                            $payDate = new DateTime($commission->payment_date);
                            if (($payDate >= $startDate) && ($payDate <= $endDate))
                                $cleaner->commission_value += $commission->total_commission;
                        }
                    }
                }
            }
        }

        return $arrCleaner;
    }

    // -------------------------------------------------------------------------------------
    // Employee Status
    // -------------------------------------------------------------------------------------

    public function getStatus(Request $request)
    {
        Session::put('menu', $this->menu);

        // get today
        $today = new DateTime('now');
        $strYear = $today->format("Y");
        $strMonth = $today->format("m");
        $strWeek = '1';

        // set view data
        $this->view_datas['years'] = $this->getNormalYears();
        $this->view_datas['year'] = $strYear;
        $this->view_datas['month'] = $strMonth;
        $this->view_datas['week'] = $strWeek;
        $this->view_datas['available'] = StaffDetails::getAvailableByDate($strYear, $strMonth, $strWeek, true);
        $this->view_datas['unavailable'] = StaffDetails::getAvailableByDate($strYear, $strMonth, $strWeek, false);
        return view("admin.{$this->plateform}.employee", ['datas' => $this->view_datas]);
    }

    public function getStatusByDate($date)
    {
        Session::put('menu', $this->menu);

        $strYear = substr($date, 0,4);
        $strMonth = substr($date, 5,2);
        $strWeek = substr($date, 8,1);

        $this->view_datas['years'] = $this->getNormalYears();
        $this->view_datas['year'] = $strYear;
        $this->view_datas['month'] = $strMonth;
        $this->view_datas['week'] = $strWeek;
        $this->view_datas['available'] = StaffDetails::getAvailableByDate($strYear, $strMonth, $strWeek, true);
        $this->view_datas['unavailable'] = StaffDetails::getAvailableByDate($strYear, $strMonth, $strWeek, false);
        return view("admin.{$this->plateform}.employee", ['datas' => $this->view_datas]);
    }

    // -------------------------------------------------------------------------------------
    // Emergency Cancel
    // -------------------------------------------------------------------------------------

    public function getCancelList(Request $request)
    {
        Session::put('menu', $this->menu);

        $this->view_datas['list'] = $this->getCancelByDate('','');
        $this->view_datas['years'] = $this->getYears($this->view_datas['list'], 'booking');
        $this->view_datas['year'] = $this->view_datas['years'][0];
        $this->view_datas['month'] = 'All';
        return view("admin.{$this->plateform}.cancel", ['datas' => $this->view_datas]);
    }

    public function getCancelListByDate($date)
    {
        Session::put('menu', $this->menu);

        $dateMonth = explode('-', $date);
        $strYear   = $dateMonth[0];
        $strMonth  = $dateMonth[1];

        $this->view_datas['list'] = $this->getCancelByDate($strYear, $strMonth);
        $this->view_datas['years'] = $this->getYears($this->view_datas['list'], 'booking');
        $this->view_datas['year'] = $strYear;
        $this->view_datas['month'] = $strMonth;
        return view("admin.{$this->plateform}.cancel", ['datas' => $this->view_datas]);
    }

    public function getCancelByDate($strYear, $strMonth)
    {
        if (($strYear == '') && ($strMonth == '')) {
            $strStartDate = '1899-01-01';
            $strEndDate = '3000-12-31';
        } else {

            if ($strMonth != 'All') {
                $strStartDate = $strYear . '-' . $strMonth . '-01';
                $strEndDate = $strYear . '-' . $strMonth . '-31';
            } else {
                $strStartDate = $strYear . '-01-01';
                $strEndDate = $strYear . '-12-31';
            }
        }

        $arrBooking = array();
        $bookings = Bookings::getBookingsByStatus('CC');
        foreach ($bookings as $booking) {

            $startDate = new DateTime($strStartDate);
            $endDate = new DateTime($strEndDate);
            $orderDate = new DateTime($booking->order_date);
            if (($orderDate >= $startDate) && ($orderDate <= $endDate))
                array_push($arrBooking, $booking);
        }

        return $arrBooking;
    }

    // -------------------------------------------------------------------------------------
    //  check In
    // -------------------------------------------------------------------------------------

    public function checkIn(Request $request)
    {
        Session::put('menu', $this->menu);

        $checkInOutBooking = $this->getCheckInByDate('', '');
        $lateCheckInData   = array();
        $today             = new DateTime();
        $now               = $today->format('Y-m-d H:i');
        $currentDate       = $today->format('Y-m-d');
        $l                 = 0;

        foreach ($checkInOutBooking as $booking) {
            $order_date = $booking->order_date;
            if ($currentDate >= $order_date) {
                $bookingDate                 = $booking->booking_date_time;
                $booking->is_late_check_in   = null;
                $booking->is_early_check_out = null;

                if ($booking->started_at == null && $booking->finished_at == null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    if ($lateCheckIn < $now) {
                        $booking->is_late_check_in = 'yes';
                    }
                }elseif ($booking->started_at != null && $booking->finished_at == null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    $started_at  = $booking->started_at;
                    if ($lateCheckIn < $started_at) {
                        $booking->is_late_check_in = 'yes';
                    }else{
                        $booking->is_late_check_in = 'no';
                    }
                }elseif ($booking->started_at != null && $booking->finished_at != null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    $started_at  = $booking->started_at;
                    if ($lateCheckIn < $started_at) {
                        $booking->is_late_check_in = 'yes';
                    }else{
                        $booking->is_late_check_in = 'no';
                    }

                    // Check for late checkout
                    $addHours   = $booking->booking_times;
                    $addedHours = date('Y-m-d h:i:s', strtotime("+".$addHours. " hours", strtotime($bookingDate)));
                    $time       = new DateTime($bookingDate);
                    $diff       = $time->diff(new DateTime($booking->started_at));
                    $minutes    = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

                    if ($minutes > 60) {
                        $hours         = intdiv($minutes, 60).':'. ($minutes % 60);
                        $hoursArray    = explode(':', $hours);
                        $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$hoursArray[0]. " hours +".$hoursArray[1]. " minutes", strtotime($addedHours)));
                    }else{
                        $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$minutes. " minutes", strtotime($addedHours)));
                    }

                    $earlyOutTime = date('Y-m-d h:i:s', strtotime("-15 minutes", strtotime($actualOutTime)));

                    if ($earlyOutTime >= $booking->finished_at) {
                        $booking->is_early_check_out = 'yes';
                    }else{
                        $booking->is_early_check_out = 'no';
                    }
                }

                $lateCheckInData[$l] = $booking;
                $l++;
            }
        }

        $this->view_datas['bookings'] = $lateCheckInData;
        $this->view_datas['years']    = $this->getYears($this->view_datas['bookings'], 'booking');
        $this->view_datas['year']     = $this->view_datas['years'][0];
        $this->view_datas['month']    = 'All';
        return view("admin.{$this->plateform}.checkIn", ['datas' => $this->view_datas]);
    }

    public function checkInByDate($date)
    {
        Session::put('menu', $this->menu);

        $strYear = substr($date, 0,4);
        $strMonth = substr($date, 5,2);

        $checkInOutBooking = $this->getCheckInByDate($strYear, $strMonth);
        $lateCheckInData   = array();
        $today             = new DateTime();
        $now               = $today->format('Y-m-d H:i');
        $currentDate       = $today->format('Y-m-d');
        $l                 = 0;

        foreach ($checkInOutBooking as $booking) {
            $order_date = $booking->order_date;
            if ($currentDate >= $order_date) {
                $bookingDate                 = $booking->booking_date_time;
                $booking->is_late_check_in   = null;
                $booking->is_early_check_out = null;

                if ($booking->started_at == null && $booking->finished_at == null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    if ($lateCheckIn < $now) {
                        $booking->is_late_check_in = 'yes';
                    }
                }elseif ($booking->started_at != null && $booking->finished_at == null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    $started_at  = $booking->started_at;
                    if ($lateCheckIn < $started_at) {
                        $booking->is_late_check_in = 'yes';
                    }else{
                        $booking->is_late_check_in = 'no';
                    }
                }elseif ($booking->started_at != null && $booking->finished_at != null) {
                    // Check for late checkin
                    $lateCheckIn = strtotime("+15 minutes", strtotime($bookingDate));
                    $lateCheckIn = date('Y-m-d h:i:s', $lateCheckIn);
                    $started_at  = $booking->started_at;
                    if ($lateCheckIn < $started_at) {
                        $booking->is_late_check_in = 'yes';
                    }else{
                        $booking->is_late_check_in = 'no';
                    }

                    // Check for late checkout
                    $addHours   = $booking->booking_times;
                    $addedHours = date('Y-m-d h:i:s', strtotime("+".$addHours. " hours", strtotime($bookingDate)));
                    $time       = new DateTime($bookingDate);
                    $diff       = $time->diff(new DateTime($booking->started_at));
                    $minutes    = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

                    if ($minutes > 60) {
                        $hours         = intdiv($minutes, 60).':'. ($minutes % 60);
                        $hoursArray    = explode(':', $hours);
                        $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$hoursArray[0]. " hours +".$hoursArray[1]. " minutes", strtotime($addedHours)));
                    }else{
                        $actualOutTime = date('Y-m-d h:i:s', strtotime("+".$minutes. " minutes", strtotime($addedHours)));
                    }

                    $earlyOutTime = date('Y-m-d h:i:s', strtotime("-15 minutes", strtotime($actualOutTime)));

                    if ($earlyOutTime >= $booking->finished_at) {
                        $booking->is_early_check_out = 'yes';
                    }else{
                        $booking->is_early_check_out = 'no';
                    }
                }

                $lateCheckInData[$l] = $booking;
                $l++;
            }
        }

        $this->view_datas['bookings'] = $lateCheckInData;
        $this->view_datas['years']    = $this->getYears($this->view_datas['bookings'], 'booking');
        $this->view_datas['year']     = $strYear;
        $this->view_datas['month']    = $strMonth;
        return view("admin.{$this->plateform}.checkIn", ['datas' => $this->view_datas]);
    }

    public function getCheckInByDate($strYear, $strMonth)
    {
        if (($strYear == '') && ($strMonth == '')) {
            $strStartDate = '1899-01-01';
            $strEndDate = '3000-12-31';
        } else {

            if ($strMonth != 'Al') {
                $strStartDate = $strYear . '-' . $strMonth . '-01';
                $strEndDate = $strYear . '-' . $strMonth . '-31';
            } else {
                $strStartDate = $strYear . '-01-01';
                $strEndDate = $strYear . '-12-31';
            }
        }

        $arrBooking = array();
        $bookings = Bookings::getAllBookings();
        foreach ($bookings as $booking) {

            $startDate = new DateTime($strStartDate);
            $endDate = new DateTime($strEndDate);
            $orderDate = new DateTime($booking->order_date);
            if (($orderDate >= $startDate) && ($orderDate <= $endDate))
                array_push($arrBooking, $booking);
        }

        return $arrBooking;
    }

    // -------------------------------------------------------------------------------------
    // years for commission
    // -------------------------------------------------------------------------------------

    public function getYears($list, $field)
    {
        // get years of commissions
        $years = array();
        foreach ($list as $item) {
            if ($item != null) {

                // get date
                if ($field == 'commission')
                    $payment_date = new DateTime($item->payment_date);
                elseif ($field == 'booking')
                    $payment_date = new DateTime($item->order_date);
                elseif ($field == 'booking')
                    $payment_date = new DateTime($item->order_date);
                elseif ($field == 'booking')
                    $payment_date = new DateTime($item->order_date);

                // get Year
                $year = $payment_date->format('Y');
                if (in_array($year, $years) != -1) {
                    array_push($years, $year);
                }
            }
        }

        // check years
        if (sizeof($years) == 0) {
            $today = new DateTime('now');
            array_push($years, $today->format('Y'));
        }

        return $years;
    }

    public function getNormalYears()
    {
        // get years
        $years = array();
        for($i=2019;$i<2100;$i++){
            array_push($years, $i);
        }

        return $years;
    }

    // -------------------------------------------------------------------------------------
    // Get Booking reports
    // -------------------------------------------------------------------------------------
    public function getBookingReports(Request $request){
        Session::put('menu', $this->menu);

        $allBookings                          = Bookings::getAllBookings();
        $this->view_datas['bookingYears']     = $this->getBookingYears($allBookings);
        $this->view_datas['currentYear']      = $currentYear = Carbon::now()->year;
        $this->view_datas['bookingCountData'] = $this->getBookingCountByYear($currentYear);

        return view("admin.{$this->plateform}.booking_count", ['datas' => $this->view_datas]);
    }

    function getBookingReportsByYear($year){
        Session::put('menu', $this->menu);
        $allBookings                          = Bookings::getAllBookings();
        $this->view_datas['bookingYears']     = $this->getBookingYears($allBookings);
        $this->view_datas['currentYear']      = $currentYear = $year;
        $this->view_datas['bookingCountData'] = $this->getBookingCountByYear($currentYear);

        return view("admin.{$this->plateform}.booking_count", ['datas' => $this->view_datas]);   
    }

    public function getBookingYears($bookings){
        $yearCollection = collect([]);
        foreach ($bookings as $book) {
            $year = Carbon::createFromFormat('Y-m-d', $book->order_date)->year;
            $yearCollection->push($year);
        }

        $yearData = $yearCollection->unique();
        $yearData = $yearData->sort();
        $yearData = $yearData->values();
        return $yearData;
    }


    public function getBookingCountByYear($year){

        $bookingDataArray = collect([]);

        $monthData = collect(
            [
                '1' => 'Jan',
                '2' => 'Feb',
                '3' => 'Mar',
                '4' => 'Apr',
                '5' => 'May',
                '6' => 'Jun',
                '7' => 'Jul',
                '8' => 'Aug',
                '9' => 'Sep',
                '10' => 'Oct',
                '11' => 'Nov',
                '12' => 'Dec',
            ]
        );

        foreach ($monthData as $key => $month) {

            // Get January booking data
            $onceBookingCount = DB::table("bookings")
                ->where('howOften', 0)
                ->whereRaw('MONTH(order_date) = ?',[$key])
                ->whereRaw('YEAR(order_date) = ?',[$year])
                ->count();

            $repeatBookingCount = DB::table("bookings")
                ->where('howOften', '>' ,0)
                ->whereRaw('MONTH(order_date) = ?',[$key])
                ->whereRaw('YEAR(order_date) = ?',[$year])
                ->count();

            $totalData = $onceBookingCount + $repeatBookingCount;

            $dataArray = array(
                'month'          => $month,
                'repeat_booking' => $repeatBookingCount,
                'once_booking'   => $onceBookingCount,
                'total_booking'  => $totalData,
            );

            $bookingDataArray->push($dataArray);
        }

        return $bookingDataArray;
    }

    // -------------------------------------------------------------------------------------
    // Get Hours reports
    // -------------------------------------------------------------------------------------
    public function getHoursReports(Request $request){
        Session::put('menu', $this->menu);

        $allBookings                          = Bookings::getAllBookings();
        $this->view_datas['bookingYears']     = $this->getBookingYears($allBookings);
        $this->view_datas['currentYear']      = $currentYear = Carbon::now()->year;
        $this->view_datas['hoursCountData']   = $this->getHoursCountByYear($currentYear);

        return view("admin.{$this->plateform}.hours_count", ['datas' => $this->view_datas]);
    }
    
    function getHoursReportsByYear($year){
        Session::put('menu', $this->menu);
        $allBookings                        = Bookings::getAllBookings();
        $this->view_datas['bookingYears']   = $this->getBookingYears($allBookings);
        $this->view_datas['currentYear']    = $currentYear = $year;
        $this->view_datas['hoursCountData'] = $this->getHoursCountByYear($currentYear);

        return view("admin.{$this->plateform}.hours_count", ['datas' => $this->view_datas]);   
    }

    public function getHoursCountByYear($year){

        $hoursDataArray = collect([]);

        $monthData = collect(
            [
                '1' => 'Jan',
                '2' => 'Feb',
                '3' => 'Mar',
                '4' => 'Apr',
                '5' => 'May',
                '6' => 'Jun',
                '7' => 'Jul',
                '8' => 'Aug',
                '9' => 'Sep',
                '10' => 'Oct',
                '11' => 'Nov',
                '12' => 'Dec',
            ]
        );

        foreach ($monthData as $key => $month) {

            // Get January booking data
            $onceBooking = DB::table("bookings")
                ->where('howOften', 0)
                ->whereRaw('MONTH(order_date) = ?',[$key])
                ->whereRaw('YEAR(order_date) = ?',[$year])
                ->get();

            $onceHoursCount = 0;
            if (count($onceBooking) > 0) {
                foreach ($onceBooking as $book) {
                    $onceHoursCount = $onceHoursCount + $book->booking_times;   
                }
            }

            $repeatBooking = DB::table("bookings")
                ->where('howOften', '>' ,0)
                ->whereRaw('MONTH(order_date) = ?',[$key])
                ->whereRaw('YEAR(order_date) = ?',[$year])
                ->get();

            $repeatHoursCount = 0;
            if (count($repeatBooking) > 0) {
                foreach ($repeatBooking as $book) {
                    $repeatHoursCount = $repeatHoursCount + $book->booking_times;   
                }
            }

            $totalData = $onceHoursCount + $repeatHoursCount;

            $dataArray = array(
                'month'        => $month,
                'repeat_hours' => $repeatHoursCount,
                'once_hours'   => $onceHoursCount,
                'total_hours'  => $totalData,
            );

            $hoursDataArray->push($dataArray);
        }

        return $hoursDataArray;
    }

    public function getDuplicateCount(Request $request){
        Session::put('menu', $this->menu);

        $duplicateBookings                      = BookingCount::all();
        $this->view_datas['bookingYears']       = $this->getDuplicateBookingYears($duplicateBookings);
        $this->view_datas['currentYear']        = $currentYear = Carbon::now()->year;
        $this->view_datas['duplicateCountData'] = $this->getDuplicateCountByYear($currentYear);

        return view("admin.{$this->plateform}.duplicate_count", ['datas' => $this->view_datas]);   
    }

    function getDuplicateBookingByYear($year){
        Session::put('menu', $this->menu);
        $duplicateBookings                      = BookingCount::all();
        $this->view_datas['bookingYears']       = $this->getDuplicateBookingYears($duplicateBookings);
        $this->view_datas['currentYear']        = $currentYear = $year;
        $this->view_datas['duplicateCountData'] = $this->getDuplicateCountByYear($currentYear);

        return view("admin.{$this->plateform}.duplicate_count", ['datas' => $this->view_datas]);   
    }

    public function getDuplicateBookingYears($bookings){
        $yearCollection = collect([]);
        foreach ($bookings as $book) {
            $year = Carbon::parse($book->created_at)->year;
            $yearCollection->push($year);
        }

        $yearData = $yearCollection->unique();
        $yearData = $yearData->sort();
        $yearData = $yearData->values();
        return $yearData;
    }

    public function getDuplicateCountByYear($year){

        $duplicateDataArray = collect([]);

        $monthData = collect(
            [
                '1' => 'Jan',
                '2' => 'Feb',
                '3' => 'Mar',
                '4' => 'Apr',
                '5' => 'May',
                '6' => 'Jun',
                '7' => 'Jul',
                '8' => 'Aug',
                '9' => 'Sep',
                '10' => 'Oct',
                '11' => 'Nov',
                '12' => 'Dec',
            ]
        );

        foreach ($monthData as $key => $month) {

            // Get January booking data
            $duplicateBooking = DB::table("booking_duplicate_count")
                ->whereRaw('MONTH(created_at) = ?',[$key])
                ->whereRaw('YEAR(created_at) = ?',[$year])
                ->get();

            $duplicateBookingCount = 0;
            $locationArray         = array();

            if (count($duplicateBooking) > 0) {
                foreach ($duplicateBooking as $book) {
                    $duplicateBookingCount = $duplicateBookingCount + $book->booking_count;
                    $areaNameArray[]       = $book->area_name;   
                }
                $locationArray = array_count_values($areaNameArray);
            }

            $dataArray = array(
                'month'                   => $month,
                'duplicate_booking_count' => $duplicateBookingCount,
                'locationArray'           => $locationArray,
            );

            $duplicateDataArray->push($dataArray);
        }

        return $duplicateDataArray;
    }
}
