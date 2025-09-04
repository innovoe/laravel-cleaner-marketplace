<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 9/17/2018
 * Time: 4:16 PM
 */

namespace App\Models;
use DB;

class Staffs extends  BaseModel{

    protected $table = 'admin_info';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['password', 'email', 'firstname', 'surname', 'dob', 'gender', 'phone', 'address', 'suburb', 'identification', 'zip', 'role', 'description', 'enable_booking', 'service_commission', 'commission_value', 'schedule_type', 'image', 'service_ids', 'review', 'isNew'];

    // get earnings
    public static function getEarning()
    {
        $arrServices = array();
        $strSql = "select order_id, service_id, booking_date_time, staff_ids from ct_bookings group by order_id, service_id, booking_date_time, staff_ids";
        $result = DB::select($strSql);

        if(!empty($result)){

            foreach($result as $value)
            {
                $staff_Ids = explode(',', $value->staff_ids);
                if(sizeof($staff_Ids) > 0){
                    foreach($staff_Ids as $sId)
                    {
                        $value->booking_nettotal = self::get_booking_nettotal($sId, $value->order_id);
                        $value->service_name = self::get_service_name($value->service_id);
                        $value->client_name = self::get_client_name($value->order_id);
                        $value->cleaner_name = self::get_cleaner_name($value->staff_ids);
                        array_push($arrServices, $value);
                    }
                }
            }
        }

        return $arrServices;
    }

    //get id from email
    public  static function getId($email){
        $strSql = "select id from ct_admin_info where email = '".$email."'";
        $result = DB::select($strSql);
        return $result[0]->id;
    }

    // get booking net total
    public static function get_booking_nettotal($cId, $oId)
    {
        $strSql = "select sum(net_total) as total from ct_staff_commission where staff_id='".$cId."' and order_id='".$oId."'";
        $result= DB::select($strSql);
        $value = $result[0];

        if(isset($value) && sizeof($value) > 0){
            if($value->total != null)
                return $value->total;
        }

        return 0;
    }

    // get service name
    public static  function get_service_name($sId)
    {
        $strSql = "select * from ct_services where id=".$sId;
        $result = DB::select($strSql);
        if (sizeof($result) > 0) {
            $value = $result[0];
            return $value->title;
        }

        return '';
    }

    // get client name by order_id
    public static function get_client_name($oId)
    {
        $strSql = "select client_name from ct_order_client_info where id = '".$oId."'";
        $result = DB::select($strSql);
        if (sizeof($result) > 0) {
            $value = $result[0];
            return $value->client_name;
        }

        return '';
    }

    // get cleaner name with staff_ids
    public static function get_cleaner_name($staff_Ids)
    {
        $strSql = "select * from ct_admin_info where id=".$staff_Ids;
        $result = DB::select($strSql);
        if (sizeof($result) > 0) {
            $value = $result[0];
            return $value->firstname . ' ' . $value->surname;
        }

        return '';
    }

    public static function get_net_total($oId)
    {
        $strSql = "select * from ct_payments where order_id=".$oId;
        $result = DB::select($strSql);
        if (sizeof($result) > 0) {
            $value = $result[0];
            return $value->net_amount;
        }

        return 0;
    }

    // get client name by client_id
    public static function get_client_name_with_order($cId)
    {
        $strSql = "select * from ct_users where id = '" . $cId . "'";
        $result = DB::select($strSql);
        if (sizeof($result) > 0) {
            $value = $result[0];
            return $value->first_name . $value->last_name;
        }

        return '';
    }

    // get bookings
    public static function getBookings()
    {
        $bookings = array();
        $strSql = "select service_id,client_id,staff_ids,order_id, booking_status, booking_date_time from ct_bookings where staff_ids<>'' group by service_id,client_id,staff_ids,order_id, booking_status, booking_date_time";
        $result = DB::select($strSql);

        if(sizeof($result) > 0){
            foreach($result as $value)
            {
                $value->service_name = self::get_service_name($value->service_id);
                $value->client_name = self::get_client_name_with_order($value->client_id);
                $value->cleaner_name = self::get_cleaner_name($value->staff_ids);
                $value->net_total = self::get_net_total($value->order_id);
                $value->booking_nettotal = self::get_booking_nettotal($value->staff_ids, $value->order_id);

                // status
                if($value->booking_status == 'A'){
                    $value->booking_status = 'Active';
                }else if($value->booking_status == 'C'){
                    $value->booking_status = 'Confirm';
                }else if($value->booking_status == 'R'){
                    $value->booking_status = 'Rejected';
                }else if($value->booking_status == 'CC'){
                    $value->booking_status = 'Cancelled By Client';
                }else if($value->booking_status == 'CS'){
                    $value->booking_status = 'Cancelled By Staff';
                }else if($value->booking_status == 'CO'){
                    $value->booking_status = 'Completed';
                }else if($value->booking_status == 'MN'){
                    $value->booking_status = 'Mark As No Show';
                }else if($value->booking_status == 'RS'){
                    $value->booking_status = 'Rescheduled';
                }

                array_push($bookings, $value);
            }
        }

        return $bookings;
    }

    // copy staff into
    public static function copyToUsers($staff_id, $password)
    {
        $cleaner = Staffs::findById($staff_id);
        $customer = Customer::select()->where('staff_id', $staff_id)->first();
        if($customer == null){

            // insert
            DB::table('users')->insert([
                'email'=> $cleaner->email,
                'first_name'=>$cleaner->firstname,
                'last_name'=>$cleaner->surname,
                'password'=> bcrypt($password),
                'phone' => '',
                'zip' => '',
                'address' => '',
                'city' => '',
                'state' => '',
                'image' => $cleaner->image,
                'billing_address' => '',
                'company_phone' => '',
                'vat_number' => '',
                'register_number' => '',
                'purchase_order' => '',
                'staff_id'=> $staff_id
            ]);

        } else {

            // update
            DB::table('users')->where('staff_id', $staff_id)
                ->update(['email'=> $cleaner->email, 'first_name' => $cleaner->firstname,
                    'last_name'=> $cleaner->surname]);
        }
    }
}