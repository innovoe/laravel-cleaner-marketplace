<?php

namespace App\Http\Controllers\Customer;

use App\Models\Bookings;
use App\Models\Staffs;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TodayBookingController extends Controller
{

    protected $platform = 'customer';
    public function index(){
        Session::put('menu', 'today_booking');


        $bookings = Bookings::getBookingsByCleaner(Auth::user()->staff_id);
//        echo json_encode($bookings);die();


        return view("{$this->platform}.today_booking.index", ['bookings' => $bookings]);
    }



    public function customer_booking_details($id){
        $booking_details = Bookings::getBookingsByCustomer($id);

        return view("{$this->platform}.today_booking.booking_details", ['booking_details_a_customer' => $booking_details]);

    }

}
