<?php
/**
 * Created by PhpStorm.
 * User: kbin
 * Date: 8/30/2018
 * Time: 10:01 AM
 */

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use DB;

class Admin extends BaseModel implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract
{
    use Notifiable, Authenticatable, Authorizable, CanResetPassword;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $timestamps = false;

    protected $fillable = [
        'fullname',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    /*Function for Read Only one data matched with Id*/
    public static function readOne($admin_id){
        $query="select * from ct_admins where id='".$admin_id."'";
        $result = DB::select($query);

        return $result[0];
    }
    /*Function for Update service-Not Used in this*/
    public function update_profile(){
        $address = mysqli_real_escape_string($this->conn,$this->address);
        $query="update ".$this->tablename." set fullname='".$this->fullname."'
		,email='".$this->email."'
        ,phone='".$this->phone."'
        ,address='".$address."'
        ,city='".$this->city."'
        ,state='".$this->state."'
        ,zip='".$this->zip."'
        ,country='".$this->country."',password='".$this->password."'
        where id='".$this->id."' ";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }


    public function forget_password(){
        $query = "SELECT id as user_id FROM ".$this->tablename." where email='".$this->email."'";
        $result=mysqli_query($this->conn,$query);
        $res = mysqli_fetch_row($result);

        if(count($res) != 0 ){
            $_SESSION['fp_admin'] = "yes";
            return $res;
        }
        else
        {
            $query = "SELECT id as user_id FROM ".$this->tablename_user." where user_email='".$this->email."'";
            $result=mysqli_query($this->conn,$query);
            $res = mysqli_fetch_row($result);
            $_SESSION['fp_user'] = "yes";
            return $res;
        }

    }

    public function update_password(){
        if(isset($_SESSION['fp_admin'])){
            $query = "update ".$this->tablename."  set password='".md5($this->password)."'  where id='".$this->id."'";
            $result=mysqli_query($this->conn,$query);
            return $result;
        }
        elseif(isset($_SESSION['fp_user'])){
            $query = "update ".$this->tablename_user." set user_pwd='".md5($this->password)."'  where id='".$this->id."'";
            $result=mysqli_query($this->conn,$query);
            return $result;
        }

    }
    public function readone_adminname(){
        $query="select * from ".$this->tablename." LIMIT 1";
        $result=mysqli_query($this->conn,$query);
        $value=mysqli_fetch_row($result);
        return $value;
    }

    /* Function for add staff */
    public function add_staff(){
        $query="insert into ".$this->tablename." (id, password, email, fullname, phone, address, city, state, zip, country,role, description, enable_booking, service_commission, commision_value, schedule_type, image, service_ids) values(NULL,'".md5($this->pass)."','".$this->email."','".$this->fullname."','', '', '', '', '', '', '".$this->role."', '', 'N', 'F', '0', 'W', '', '')";
        $result=mysqli_query($this->conn,$query);
        $value=mysqli_insert_id($this->conn);
        return $value;
    }

    /* Function for count staff */
    public function countall_staff(){
        $query="select count(id) as c_sid from ".$this->tablename." where role = 'staff'";
        $result=mysqli_query($this->conn,$query);
        $value = mysqli_fetch_array($result);
        return $value[0];
    }

    /*  display all staff in staff page in admin pane  */
    public function readall_staff(){
        $query  = "select * from ".$this->tablename." where role = 'staff'";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }
    /*  display all staff available for booking  */
    public function readall_staff_booking(){
        $query  = "select * from ".$this->tablename." where role = 'staff' and enable_booking = 'Y'";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }

    /* staff details update*/
    public function update_staff_details(){
        $query="update ".$this->tablename." set fullname='".$this->fullname."'
		,email='".$this->email."'
		,description='".$this->description."'
		,phone='".$this->phone."'
        ,address='".$this->address."'
        ,city='".$this->city."'
        ,state='".$this->state."'
        ,zip='".$this->zip."'
        ,country='".$this->country."'
		,enable_booking='".$this->enable_booking."'
        ,image='".$this->image."'
        ,service_ids='".$this->ct_service_staff."'
		where id='".$this->id."' ";
        $result=mysqli_query($this->conn,$query);
        return $result;

    }

    /* delete staff */
    public function delete_staff(){
        $query = "delete from ".$this->tablename." where id = '".$this->id."'";
        $result=mysqli_query($this->conn,$query);
    }

    /* Update image in staff page */
    public function update_pic(){
        $query="update ".$this->tablename." set image='' where id='".$this->id."'";
        $result=mysqli_query($this->conn,$query);
        return $result;
    }


    /*display staff service details  in staff page*/
    public function staff_service_details(){
        $query="SELECT ct_bookings.id,ct_services.title,ct_bookings.staff_ids, ct_admin_info.fullname,ct_payments.amount, ct_admin_info.service_commission, ct_admin_info.commision_value,ct_bookings.booking_date_time FROM ct_bookings, ct_payments, ct_admin_info,ct_services WHERE ct_bookings.order_id = ct_payments.order_id AND ct_bookings.staff_ids = ct_admin_info.id and ct_bookings.service_id=ct_services.id and ct_bookings.staff_ids='". $this->id . "'";
        $result=mysqli_query($this->conn,$query);
        return $result;

    }

    /*display staff service details  in staff page*/
    public function check_staff_email_existing(){
        $query="select count(id) as c from ".$this->tablename." where email='".$this->email."'";
        $result=mysqli_query($this->conn,$query);
        $value = mysqli_fetch_array($result);
        return $value[0];
    }

    public function get_service_acc_provider()
    {

        $query = "select id from ct_admin_info where service_ids like '%" . $this->staff_select_according_service . "%'";

        $result = mysqli_query($this->conn, $query);
        /* $ress = mysqli_fetch_array($result); */
        return $result;
    }

    public function get_search_staff_detail_byid($staff_id){

        $query = "select fullname,image from ct_admin_info where id='".$staff_id."'";

        $result = mysqli_query($this->conn, $query);
        $ress = mysqli_fetch_array($result);
        return $ress;
    }
}