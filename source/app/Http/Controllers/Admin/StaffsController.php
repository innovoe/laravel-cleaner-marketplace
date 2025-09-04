<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bookings;
use App\Models\Staffs;
use App\Models\StaffDetails;
use App\Models\User;
use Illuminate\Http\Request;
use Session;
use DB;
use DateTime;
use App\Models\Area;

class StaffsController extends AdminController
{
    public function __construct()
    {
        $this->platform = 'staffs';
        $this->menu = 'staffs';
        parent::__construct();
    }

    public function index(Request $request)
    {
        $this->view_datas['cleaners'] = Staffs::select()->where([['role', '=', 'staff'],  ['isNew', '=', '0']])->get();
        return parent::index($request);
    }

    // show create
    public function showCreateForm(Request $request)
    {

        $this->view_datas['lastrecord'] = Staffs::max('id') + 1;
        $this->view_datas['button_title'] = "Add New Cleaner";
        $this->view_datas['page_title'] = "Add New Cleaner";
        $this->view_datas['area'] = Area::select()->get();
        return parent::showCreateForm($request);
    }

    // show create for new application
    public function showApplicationForm(Request $request, $id)
    {
        $this->view_datas['lastrecord'] = $id;
        $this->view_datas['button_title'] = "Save Employee";
        $this->view_datas['page_title'] = "Edit New Application";
        return parent::showCreateForm($request);
    }

    // view for cleaner
    public function getView($id)
    {
        $this->view_datas['cleaner'] = Staffs::select()->where([['role', '=', 'staff'],  ['isNew', '=', '1'], ['id', '=', $id]])->first();
        $this->view_datas['details'] = StaffDetails::select()->where([['staff_id', '=', $id]])->first();
        return view("admin.{$this->platform}.view", ['datas'=>$this->view_datas]);
    }

    // save create
    public function postCreate(Request $request)
    {
        $params = $request->only('cleanerId', 'email', 'firstname', 'surname', 'dob', 'gender', 'password', 'phone', 'address', 'suburb', 'identification', 'zip', 'description', 'enable_booking', 'image', 'review');
        $params['role'] = 'staff';
        $params['isNew'] = 0;
        // editing_booking
        if(!empty($params['enable_booking'])){
            $params['enable_booking'] = 'Y';
        } else {
            $params['enable_booking'] = 'N';
        }

        if($params['review'] == null)
            $params['review'] = '0';

        // password
        $params['password'] =  bcrypt($params['password']);
        
        // check application
        $staff = Staffs::findById($params['cleanerId']);
    //    dd($staff);
    //  dd($request->all());
        if($staff == null){

            $cleaner = new Staffs($params);
            if($cleaner->save()){

                $ret = StaffDetails::updateDetail($request, $cleaner->id, true);
                if($ret)
                    return redirect()->route("admin.staffs.index");
            }

        } else {

            $staff->fill($params);
            if($staff->save()){
             
                $ret = StaffDetails::updateDetail($request, $staff->id, false);
                if($ret)
               

                    return redirect()->route("admin.staffs.index");
            }
        }
    }

    // show edit
    public function showEditForm(Request $request, $id)
    {
        $user = Staffs::findById($id);
        $this->view_datas['user'] = $user;
        $this->view_datas['details'] = $details = StaffDetails::select()->where([['staff_id', '=', $id]])->first();
        $additional_document_back    = "";
        if (!empty($details->additional_document_back)) {
            $additional_document_back    = asset('source/storage/app/public/'.$id.'/'.$details->additional_document_back);
        }
        $imagesArray = array(
            'document_front' => property_exists('document_front',$details) ? asset('source/storage/app/public/'.$id.'/'.$details->document_front) :'',
            'document_back' =>  property_exists('document_back',$details) ? asset('source/storage/app/public/'.$id.'/'.$details->document_back) : "",
            'additional_document_front' =>  property_exists('additional_document_front',$details) ? asset('source/storage/app/public/'.$id.'/'.$details->additional_document_front) : "",
            'additional_document_back'  => $additional_document_back,
        );
        $this->view_datas['images']   = $imagesArray;
        $this->view_datas['questions'] = DB::table('staff_questions')->where([['staff_id', '=', $id]])->get();
        $this->view_datas['area'] = Area::select()->get();
        return parent::showEditForm($request, $id);
    }

    public function showAcceptView($id)
    {
        $user = Staffs::findById($id);
        $this->view_datas['user'] = $user;
        $this->view_datas['details'] = $details = StaffDetails::select()->where([['staff_id', '=', $id]])->first();
        $this->view_datas['questions'] = DB::table('staff_questions')->where([['staff_id', '=', $id]])->get();
        $additional_document_back    = "";
        if (!empty($details->additional_document_back)) {
            $additional_document_back    = asset('source/storage/app/public/'.$id.'/'.$details->additional_document_back);
        }
        $imagesArray = array(
            'document_front' => asset('source/storage/app/public/'.$id.'/'.$details->document_front),
            'document_back' => asset('source/storage/app/public/'.$id.'/'.$details->document_back),
            'additional_document_front' => asset('source/storage/app/public/'.$id.'/'.$details->additional_document_front),
            'additional_document_back'  => $additional_document_back,
        );
        $this->view_datas['images']   = $imagesArray;
        Session::put('menu', $this->menu);
        return view("admin.{$this->platform}.accept", ['datas'=>$this->view_datas]);
    }

    // update staff information
    public function postEdit(Request $request, $id)
    {
        $params = $request->only('email', 'firstname', 'surname','dob', 'gender', 'phone', 'address', 'suburb', 'identification', 'zip', 'description', 'enable_booking', 'image', 'review');
        $params['isNew'] = 0;

        // editing_booking
        if(!empty($params['enable_booking'])){
            $params['enable_booking'] = 'Y';
        } else {
            $params['enable_booking'] = 'N';
        }

        if($params['review'] == null)
            $params['review'] = '0';

        // update staff
       // dd($params);die;
        $cleaner = Staffs::findById($id);
        $cleaner->fill($params);
        if ($cleaner->save()) {

            // update staff detail
            $ret = StaffDetails::updateDetail($request, $id);
            if($ret)
                return redirect()->route("admin.staffs.index");
        }
    }

    public function change_password(Request $request,$id)
    {
        $validated = $request->validate([
            'new_password' => 'required|min:6|max:15',
        ]);
        try{
            $cleaner = Staffs::findById($id);
            $cleaner->password = bcrypt($request->new_password);
            $cleaner->save();
            $email = $cleaner->email;
            $cleaner_userTable = User::where('email', $email)->first();
            if(!empty($cleaner_userTable)){
                $cleaner_userTable->password = bcrypt($request->new_password);
                $cleaner_userTable->save();
            }else{

                Staffs::copyToUsers($cleaner->id, $request->new_password);
            }
            return back()
                ->with('success','Employee password has been changed successfully');

        }catch (\Exception $exception){
            return back()
                ->with('failed', $exception->getMessage());
        }
    }

    public function getDelete($id)
    {
        $cleaner = Staffs::findById($id);
        if($cleaner->delete()){

            // delete question
            DB::table('staff_questions')->where('staff_id', $id)->delete();

            // delete detail
            DB::table('staff_detail')->where('staff_id', $id)->delete();

            // return
            die(json_encode(['success' => 1]));
        }

        die(json_encode(['fail' => 1]));
    }

    // staff earnings
    public function getEarning(Request $request)
    {
        $this->view_datas['earnings'] = Staffs::getEarning();
        return view("admin.{$this->platform}.earning", ['datas'=>$this->view_datas]);
    }

    // filter
    public function postFilter(Request $request)
    {
        // get params
        $params = $request->only('type', 'fnStart', 'fnEnd');

        // get services
        $earnings = Staffs::getEarning();

        // check type
        $arrFilter = array();
        foreach($earnings as $earning){

            $booking_date = substr($earning->booking_date_time, 0, 11);
            $bookingDate = new DateTime($booking_date);
            $today = new DateTime('now');
            $diff = $today->diff($bookingDate);

            if($params['type'] == 'Today'){
                if($diff->days == 0)
                    array_push($arrFilter, $earning);
            }
            elseif($params['type'] == 'Yesterday'){
                if($diff->days == 1)
                    array_push($arrFilter, $earning);
            }
            elseif($params['type'] == 'This week'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    $weekday = (int)$today->format('w');
                    if($diff->days <= $weekday)
                        array_push($arrFilter, $earning);
                }
            }
            elseif($params['type'] == 'This month'){
                if(($diff->y == 0) && ($diff->m == 0)) {
                    array_push($arrFilter, $earning);
                }
            }
            elseif($params['type'] == 'This year'){
                if($diff->y == 0) {
                    array_push($arrFilter, $earning);
                }
            }
            elseif($params['type'] == 'Custom'){

                $startDate = new DateTime($params['fnStart']);
                $endDate = new DateTime($params['fnEnd']);
                if(($bookingDate >= $startDate) && ($bookingDate <= $endDate))
                    array_push($arrFilter, $earning);
            }
            else {
                array_push($arrFilter, $earning);
            }
        }

        die(json_encode(['success' => 1, 'items' => $arrFilter]));
    }

    // get applications
    public function getApplications()
    {
        Session::put('menu', $this->menu);
        $this->view_datas['applications'] = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '1']])->get();
        return view("admin.{$this->platform}.applications", ['datas'=>$this->view_datas]);
    }

    // get application count
    public function getApplicationCount()
    {
        $applications = Staffs::select()->where([['role', '=', 'staff'], ['isNew', '=', '1']])->get();
        die(json_encode(['success' => 1, 'count' => sizeof($applications)]));
    }

    // -----------------------------------------------------------------------------------------------------------
    // functions for booking
    // -----------------------------------------------------------------------------------------------------------

    public function getBookings($id)
    {
        $cleanerBooking = Bookings::getBookingsByCleaner($id);
        $arrFilter      = array();
        foreach ($cleanerBooking as $booking) {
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
                $booking->new_payment_date = "";
                $booking->display_invoice = 'no';
            }
            $staff_commission    = 0;
            $staff_commission    = $booking->booking_amount * $booking->cleaner->detail->cur_comm / 100;
            $booking->commission = $staff_commission;
            array_push($arrFilter, $booking);
        }
        $this->view_datas['cleanerId'] = $id;
        $this->view_datas['bookings'] = $arrFilter;
        return view("admin.{$this->platform}.bookings", ['datas'=>$this->view_datas]);
    }

    // booking filter by Date
    public function postBookingFilter(Request $request)
    {
        // get params
        $params = $request->only('cleanerId', 'type', 'fnStart', 'fnEnd');

        // get bookings
        $bookings = Bookings::getBookingsByCleaner($params['cleanerId']);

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
                $booking->new_payment_date = "";
                $booking->display_invoice = 'no';
            }

            $bookingDate = new DateTime($booking->order_date);
            $today = new DateTime('now');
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

    // ----------------------------------------------------------------------------------------
    // get payslip of special cleaner
    // ----------------------------------------------------------------------------------------

    public function getPayslips($id)
    {
        Session::put('cleaner', $id);

        // get bookings
        $bookings = DB::table('bookings')->where('staff_ids', $id)->get();
        $payslips = array();
        $years = array();
        foreach($bookings as $booking){

            $payslip = DB::table('staff_commission')->where('order_id', $booking->order_id)->where('status', 1)->first();

            if($payslip != null) {
                $invoice = DB::table('invoices')->where('booking_id', $booking->order_id)->first();
                if($invoice != null)
                    $payslip->invoice_id = $invoice->id;
                else
                    $payslip->invoice_id = '- - - -';

                if(in_array($payslip, $payslips) != -1)
                    array_push($payslips, $payslip);

                // year
                $payment_date = new DateTime($payslip->payment_date);
                $year = $payment_date->format('Y');
                if(in_array($year, $years) != -1){
                    array_push($years, $year);
                }
            }
        }

        // check years
        if(sizeof($years) == 0){
            $today = new DateTime('now');
            array_push($years, $today->format('Y'));
        }

        // get data
        $this->view_datas['cleaner'] = Staffs::findOrFail($id);
        $this->view_datas['payslips'] = $payslips;
        $this->view_datas['cleanerId'] = $id;
        $this->view_datas['years'] = $years;
        return view("admin.{$this->platform}.payslip", ['datas'=>$this->view_datas]);
    }

    public $strMonths = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

    // generate payslip for date
    public function getPayslipGenerate($date)
    {
        // params
        $cleanerId = Session::get('cleaner');
        $year = substr($date, 0,4);
        $month = substr($date, 5, strlen($date)-5);

        // get payslip
        $bookings = DB::table('bookings')->where('staff_ids', $cleanerId)->get();
        $payslips = array();
        foreach($bookings as $booking) {
            $payslip = DB::table('staff_commission')->where('order_id', $booking->order_id)->where('status', 1)->first();
            if($payslip != null) {

                // check year
                $payment_year = substr($payslip->payment_date,0,4);
                if($payment_year != $year)
                    continue;

                // check month
                $payment_month = substr($payslip->payment_date,5,2);
                if($month != 'All'){
                    if($payment_month != $month)
                        continue;
                }

                // get invoice
                $invoice = DB::table('invoices')->where('booking_id', $booking->order_id)->first();
                if($invoice != null)
                    $payslip->invoice_id = $invoice->id;
                else
                    $payslip->invoice_id = '- - - -';

                // push payslip
                if(in_array($payslip, $payslips) != -1)
                    array_push($payslips, $payslip);
            }
        }

        // get data
        $this->view_datas['month'] = ($month == 'All') ? $month : $this->strMonths[intval($month)-1];
        $this->view_datas['year'] = $year;
        $this->view_datas['cleaner'] = Staffs::findOrFail($cleanerId);
        $this->view_datas['payslips'] = $payslips;
        return view("admin.{$this->platform}.payslip-generate", ['datas'=>$this->view_datas]);
    }
}