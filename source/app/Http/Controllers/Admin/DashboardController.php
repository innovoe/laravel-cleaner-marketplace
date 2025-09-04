<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bookings;
use App\Models\Setting;
use App\Models\Staffs;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Session;
use DateTime;
use DB;
use Mail;

class DashboardController extends AdminController
{
    public $sales, $counts, $date;
    public $days = ["1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"];

    public function index(Request $request)
    {
        Session::put('menu', 'dashboard');

        // sales for chart
        $this->getSales();
        $this->view_datas['sales'] = json_encode($this->sales);
        $this->view_datas['counts'] = json_encode($this->counts);
        $this->view_datas['date'] = $this->date;

        // cleaner list
        $cleaners = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '0']])->get();
        $this->view_datas['cleaners'] = $this->getCleanerDetail($cleaners);

        // check In/out
        $checkInOutBooking = Bookings::getCheckInBookings();
        $checkInOutData    = array();
        $lateCheckInData   = array();
        $earlyCheckoutData = array();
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

                if ($booking->is_late_check_in == 'yes' && $booking->sent_late_check_in_email == 0) {
                    $time    = new DateTime($bookingDate);
                    $diff    = $time->diff(new DateTime());
                    $minutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

                    if ($minutes > 60) {
                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                        $lateTime = $hours.'&nbsp; Hours';
                    }else{
                        $lateTime = $minutes.'&nbsp; minutes';
                    }

                    $this->sendCheckInOutEmail($booking->order_id, 'check_in', $lateTime);
                }

                if ($booking->is_early_check_out == 'yes' && $booking->sent_early_check_out_email == 0) {
                    $outTime      = new DateTime($actualOutTime);
                    $diff         = $outTime->diff(new DateTime($booking->started_at));
                    $earlyMinutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

                    if ($earlyMinutes > 60) {
                        $earlyHours = intdiv($earlyMinutes, 60).':'. ($earlyMinutes % 60);
                        $earlyTime  = $earlyHours.'&nbsp; Hours';
                    }else{
                        $earlyTime = $earlyMinutes.'&nbsp; minutes';
                    }

                    $this->sendCheckInOutEmail($booking->order_id, 'check_out', $earlyTime);   
                }

                $lateCheckInData[$l] = $booking;
                $l++;
            }
        }

        // check In/out
        $this->view_datas['checks'] = $lateCheckInData;

        // cancel booking by cleaner
        $this->view_datas['cleaner_cancel'] = $this->getCleanerCancelBookings();
        $this->view_datas['emergency_cancel'] = $this->getEmergencyBookings();


        // get Bookings count
        $date                             = Carbon::today()->format('Y-m-d');
        $todayBooking                     = Bookings::where('booked_date', $date)->get();
        $this->view_datas['todayBooking'] = count($todayBooking);

        $now          = Carbon::now();
        $currentMotnh = $now->month;

        $currentMonthBooking = DB::table("bookings")
            ->whereRaw('MONTH(order_date) = ?',[$currentMotnh])
            ->get();

        $this->view_datas['currentMonthBooking'] = count($currentMonthBooking);

        $lastMonth =  $now->subMonth()->format('m');
        $previousMonthBooking = DB::table("bookings")
            ->whereRaw('MONTH(order_date) = ?',[$lastMonth])
            ->get();
        $this->view_datas['previousMonthBooking'] = count($previousMonthBooking);


        $todayHours = 0;

        if (count($todayBooking) > 0) {
            foreach ($todayBooking as $booking) {
                $todayHours = $todayHours + $booking->booking_times;
            }
        }

        $this->view_datas['todayBookingHours'] = $todayHours;

        $currentMotnhHours = 0;
        if (count($currentMonthBooking) > 0) {
            foreach ($currentMonthBooking as $currentBook) {
                $currentMotnhHours = $currentMotnhHours + $currentBook->booking_times;   
            }
        }

        $this->view_datas['currentMotnhHours'] = $currentMotnhHours;

        $previousMonthHours = 0;

        if (count($previousMonthBooking) > 0) {
            foreach ($previousMonthBooking as $prevBook) {
                $previousMonthHours = $previousMonthHours + $prevBook->booking_times;   
            }   
        }

        $this->view_datas['previousMonthHours'] = $previousMonthHours;

        $todaysBookingAmount = 0;

        if (count($todayBooking) > 0) {
            foreach ($todayBooking as $booking) {
                $todaysBookingAmount = $todaysBookingAmount + $booking->booking_amount;
            }
        }

        if ($todaysBookingAmount == 0) {
            $todaysBookingAmount = '0,00';
        }

        $this->view_datas['todaysBookingAmount'] = $todaysBookingAmount;

        $currentMotnhAmount = 0;
        if (count($currentMonthBooking) > 0) {
            foreach ($currentMonthBooking as $currentBook) {
                $currentMotnhAmount = $currentMotnhAmount + $currentBook->booking_amount;   
            }
        }

        if ($currentMotnhAmount == 0) {
            $currentMotnhAmount = '0,00';
        }

        $this->view_datas['currentMotnhAmount'] = $currentMotnhAmount;


        $previousMotnhAmount = 0;
        if (count($previousMonthBooking) > 0) {
            foreach ($previousMonthBooking as $prevBook) {
                $previousMotnhAmount = $previousMotnhAmount + $prevBook->booking_amount;   
            }
        }

        if ($previousMotnhAmount == 0) {
            $previousMotnhAmount = '0,00';
        }

        $this->view_datas['previousMotnhAmount'] = $previousMotnhAmount;


        $todayNetMoney = 0;

        if (count($todayBooking) > 0) {
            foreach ($todayBooking as $booking) {
                $detail           = DB::table('staff_detail')->select('cur_comm')->where('staff_id', $booking->staff_ids)->first();
                if ($detail) {
                $staff_commission = 0;
                $staff_commission = $booking->booking_amount * $detail->cur_comm / 100;
                $netMoney         = $booking->booking_amount - $staff_commission;
                $todayNetMoney    = $todayNetMoney + $netMoney;
                }
            }
        }

        if ($todayNetMoney == 0) {
            $todayNetMoney = '0,00';
        }
        $this->view_datas['todayNetMoney'] = $todayNetMoney;

        $currentMotnhNetMoney = 0;
        if (count($currentMonthBooking) > 0) {
            foreach ($currentMonthBooking as $currentBook) {
                $detail               = DB::table('staff_detail')->select('cur_comm')->where('staff_id', $currentBook->staff_ids)->first();
                if ($detail) {
                    $staff_commission     = 0;
                    $staff_commission     = $currentBook->booking_amount * $detail->cur_comm / 100;
                    $netMoney             = $currentBook->booking_amount - $staff_commission;
                    $currentMotnhNetMoney = $currentMotnhNetMoney + $netMoney;
                }
            }
        }

        if ($currentMotnhNetMoney == 0) {
            $currentMotnhNetMoney = '0,00';
        }

        $this->view_datas['currentMotnhNetMoney'] = $currentMotnhNetMoney;

        $previousMotnhNetMoney = 0;

        if (count($previousMonthBooking) > 0) {
            foreach ($previousMonthBooking as $prevBook) {
                $detail               = DB::table('staff_detail')->select('cur_comm')->where('staff_id', $prevBook->staff_ids)->first();
                if ($detail) {
                $staff_commission     = 0;
                $staff_commission     = $prevBook->booking_amount * $detail->cur_comm / 100;
                $netMoney             = $prevBook->booking_amount - $staff_commission;
                $previousMotnhNetMoney = $previousMotnhNetMoney + $netMoney;
                }
            }
        }

        if ($previousMotnhNetMoney == 0) {
            $previousMotnhNetMoney = '0,00';
        }

        $this->view_datas['previousMotnhNetMoney'] = $previousMotnhNetMoney;

        // today booking
        $today = new DateTime();
        $strToday = $today->format('Y-m-d');
        $this->view_datas['bookings'] = Bookings::getBookingsByDate($strToday);

        return view("admin.dashboard.index", ['datas' => $this->view_datas]);
    }

    // --------------------------------------------------------------------------------------------------------
    // Cancel Bookings by Cleaner
    // --------------------------------------------------------------------------------------------------------

    public function getCleanerCancelBookings()
    {
        $setting = Setting::findById(1);

        // get cancelling booking by cleaner before system time
        $arrBookings = array();
        $bookings = Bookings::getBookingsByStatus('CS');
        foreach($bookings as $booking){

            $reject_time = new DateTime($booking->reject_time);
            $reject_time_hour = $reject_time->format('H');
            $last_time_hour = substr($setting->last_time, 0, 2);

            if($reject_time_hour < $last_time_hour) {
                if(!in_array($booking, $arrBookings))
                    array_push($arrBookings, $booking);
            }
        }

        return $arrBookings;
    }

    // --------------------------------------------------------------------------------------------------------
    // Emergency Cancel Bookings by Cleaner
    // --------------------------------------------------------------------------------------------------------

    public function getEmergencyBookings()
    {
        $setting    = Setting::findById(1);
        $bufferTime = $setting->bookCancelTime;

        // get emergency cancel bookings
        $arrBookings = array();
        $bookings = Bookings::getBookingsByStatus('CS');
        $cancelBooking = Bookings::getCancellationFeeBooking();
        foreach($bookings as $booking){
            if ($booking->display_emergency_cancel == 1) {
                $reject_time      = new DateTime($booking->reject_time);
                $bookingDate      = $booking->order_date;
                $rejectDate       = $reject_time->format('Y-m-d');
                $prevDayDate      = date('Y-m-d',strtotime("-1 days", strtotime($bookingDate)));
                $reject_time_hour = $reject_time->format('H');
                
                if ($prevDayDate == $rejectDate &&  $reject_time_hour > $bufferTime) {
                    array_push($arrBookings, $booking);
                }
            }
        }

        foreach($cancelBooking as $cancel){
            if ($cancel->display_emergency_cancel == 1) {
                array_push($arrBookings, $cancel);
            }
        }

        return $arrBookings;
    }

    // --------------------------------------------------------------------------------------------------------
    // Cleaner Assign
    // --------------------------------------------------------------------------------------------------------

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

    // --------------------------------------------------------------------------------------------------------
    // Days for month
    // --------------------------------------------------------------------------------------------------------

    public function getDays($strMonth)
    {
        $days = $this->days;
        $year = (int)substr($strMonth, 0, 4);
        $month = substr($strMonth, 5, 2);

        switch($month){
            case 2:

                array_pop($days); array_pop($days);

                // 28 days
                if($year % 4 > 0)
                    array_pop($days);
                break;

            case 4:
            case 6:
            case 9:
            case 11:
                array_pop($days);
        }

        return $days;
    }

    public function getSales()
    {
        // get days
        $today = new DateTime();
        $strMonth = $today->format('Y-m');
        $this->date = $today->format('M Y');
        $days = $this->getDays($strMonth);

        // get sales, counts
        $this->sales = array();
        $this->counts = array();
        foreach($days as $day){

            $amount = 0;
            $count = 0;
            $strDate = $strMonth . '-'. $day;
            $bookings = Bookings::getBookingsByDate($strDate);

            // get booking
            foreach($bookings as $booking){
                $count++;
                $amount += $booking->booking_amount;
            }

            $sale = array();
            array_push($sale, $day);
            array_push($sale, $amount);
            array_push($this->sales, $sale);

            $bookingCount = array();
            array_push($bookingCount, $day);
            array_push($bookingCount, $count);
            array_push($this->counts, $bookingCount);
        }
    }

    function clearCheckinNotif(Request $request){

        $query = DB::table('bookings')
                ->where('id', $request->booking_id)
                ->update(['display_check_in_out' => 0]);
        $result = 1;

        die(json_encode(['success' => $result]));
    }

    function clearEmergecyCancel(Request $request){
        $query = DB::table('bookings')
                ->where('id', $request->booking_id)
                ->update(['display_emergency_cancel' => 0]);
        $result = 1;
        die(json_encode(['success' => $result]));
    }

    public function sendCheckInOutEmail($booking_id, $task, $lateTime){
        $setting          = Setting::findById(1);
        $from             = $setting->senderEmail;
        $data['order_id'] = $booking_id;
        $data['task']     = $task;
        $adminData        = DB::table('admins')->where('role', 'admin')->first();
        $toEmail          = $adminData->email;

        if ($task == 'check_in') {
            DB::table('bookings')
                ->where('order_id', $booking_id)
                ->update(['sent_late_check_in_email' =>  1]);
            $emailData['subject'] = "Cleaner check in late";
        }else{
            DB::table('bookings')
                ->where('order_id', $booking_id)
                ->update(['sent_early_check_out_email' =>  1]);
            $emailData['subject'] = "Cleaner check out late";
        }
        $emailData['to']   = $toEmail;
        $emailData['from'] = $from;
        $emailData['name'] = 'Kellbell Service';
        $data['lateTime']  = $lateTime;

        Mail::send('customer.booking.check_in_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
        
    }
}