<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 9/17/2018
 * Time: 4:16 PM
 */

namespace App\Models;

use DB;

class StaffCommission extends  BaseModel{

    protected $table = 'staff_commission';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['order_id', 'total_hours', 'rate', 'total_commission', 'payment_date', 'status'];

    public function get_staff_detail($id)
    {
        $query = "select * from ct_admin_info where id IN (".$id.")";
        $result = mysqli_query($this->conn,$query);
        return $result;
    }

    public function get_net_total($id)
    {
        $query = "select * from ct_payments where order_id=".$id;
        $result = mysqli_query($this->conn,$query);
        $value = mysqli_fetch_array($result);
        return $value['net_amount'];
    }

    public static function readAllStaffCommision()
    {
        $ret = DB::table('staff_commission')->where('status', '1')->get();
        return $ret;
    }

    public static function check_staff_commision_payment($order_id){
        $query = "select * from ct_staff_commission where status=1 AND order_id='".$order_id."'";
        $result = DB::select($query);
        return $result;
    }

    public function staff_service_details($staff_id){

        $arr = array();
        $query = "select order_id, service_id, booking_date_time, staff_ids from ct_bookings group by order_id, service_id, booking_date_time, staff_ids";

        $result=mysqli_query($this->conn,$query);
        while($value = mysqli_fetch_array($result)){
            $stafid = explode(',',$value['staff_ids']);
            if(sizeof($stafid) > 0){
                foreach($stafid as $sid){
                    if($sid == $staff_id){
                        array_push($arr,$value);
                    }
                }
            }
        }
        return $arr;
    }

    public function get_booking_nettotal($staff_id, $order_id)
    {
        $query = "select sum(net_total) from ct_staff_commission where staff_id='".$staff_id."' and order_id='".$order_id."'";
        $result=mysqli_query($this->conn,$query);
        $value = mysqli_fetch_array($result);
        if(isset($value) && sizeof($value) > 0){
            return $value[0];
        }else{
            return 0;
        }
    }

    public function get_payment_staff_by_date($start, $end)
    {
        $query = "select * from ct_staff_commission where payment_date between '".$start."' and '".$end."'";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }

    public function get_booking_assign($staff_id){
        $query = "select * from ct_staff_commission where staff_id='".$staff_id."'";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }
}