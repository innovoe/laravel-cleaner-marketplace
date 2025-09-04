<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 9/17/2018
 * Time: 4:16 PM
 */

namespace App\Models;

use DB;

class Customer extends  BaseModel{

    protected $table = 'users';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['email', 'first_name', 'last_name', 'password', 'phone', 'zip', 'address', 'city', 'state', 'billing_address', 'company_phone', 'vat_number', 'register_number', 'purchase_order','company_email','newsletter_check', 'status', 'cus_dt', 'remember_token'];


    // get user information
    public static function getAllGuest()
    {
        $strSql = "select ct_bookings.order_id, ct_order_client_info.* from ct_bookings, ct_order_client_info
                  where ct_bookings.client_id = 0 and ct_bookings.order_id = ct_order_client_info.id
                  GROUP BY ct_bookings.order_id, ct_order_client_info.id, ct_order_client_info.client_name, ct_order_client_info.client_email, ct_order_client_info.client_phone,ct_order_client_info.client_address
                  ORDER by ct_bookings.order_id";
        $result= DB::select($strSql);
        return $result;
    }

    // delete guest customer with order id
    public static function deleteGuestCustomer($oID)
    {
        // bookings
        $strSql = 'delete from ct_bookings where order_id =' . $oID;
        $ret = DB::delete($strSql);

        // booking_addons
        $strSql = 'delete from ct_booking_addons where order_id =' . $oID;
        $ret = DB::delete($strSql);

        // payments
        $strSql = 'delete from ct_payments where order_id =' . $oID;
        $ret = DB::delete($strSql);

        // order_client_info
        $strSql = 'delete from ct_order_client_info where id =' . $oID;
        $ret = DB::delete($strSql);

        return true;
    }

    // get customer bookings
    public static function getCustomerBooking($customer_id)
    {
        $bookings = array();

        $strSql = "select b.booking_status, b.booking_date_time, p.order_id,s.title as sname,p.payment_method as c_payment_method,p.net_amount as pna from ct_bookings as b, ct_services as s, ct_payments as p,ct_services_method as sm where b.client_id=";
        $strSql.= $customer_id;
        $strSql.= " and b.service_id = s.id and b.order_id = p.order_id GROUP BY b.booking_status, b.booking_date_time, p.order_id,s.title,p.payment_method,p.net_amount ORDER BY b.order_id";
        $result = DB::select($strSql);

        if(sizeof($result) > 0){
            foreach($result as $book)
                array_push($bookings, self::checkBook($book));
        }

        return $bookings;
    }

    // get guest bookings
    public static function getGuestBooking($order_id, $email)
    {
        $bookings = array();
        
        $strSql = "select b.booking_status, b.booking_date_time, p.order_id,s.title as sname,p.payment_method as c_payment_method,p.net_amount as pna from ct_order_client_info as oc,ct_bookings as b,ct_services as s, ct_payments as p where oc.id= ".$order_id." and oc.client_email = '".$email."' and b.service_id = s.id and b.order_id = p.order_id and b.order_id = oc.id GROUP BY p.order_id, b.booking_status, b.booking_date_time, s.title,p.payment_method ,p.net_amount ORDER BY b.order_id";
        $result = DB::select($strSql);

        if(sizeof($result) > 0){
            foreach($result as $book)
                array_push($bookings, self::checkBook($book));
        }

        return $bookings;
    }

    public static function checkBook($book)
    {
        // status
        $book->booking_status = self::getBookingStatus($book->booking_status);

        // payment
        if($book->pna != 0)
            $book->payment_method = $book->c_payment_method;
        else
            $book->payment_method = 'Free';

        // more detail
        $book->more = 'more detail';

        return $book;
    }

    // convert status string
    public static function getBookingStatus($status)
    {
        if($status =='A')
            return 'Active';
        elseif($status == 'C')
            return 'Confirm';
        elseif($status = 'R')
            return 'Reject';
        elseif($status=='RS')
            return 'Rescheduled';
        elseif($status=='CC')
            return 'Cancel_by_client';
        elseif($status=='CS')
            return 'Cancelled_by_service_provider';
        elseif($status=='CO')
            return 'Completed';
        return "Mark_as_no_show";
    }

    // get all emails
    public static function getEmails()
    {
        $emails = array();

        $strSql ="select * from ct_email_user order by id desc";
        $result = DB::select($strSql);
        if(sizeof($result) > 0){
            foreach ($result as $email) {
                if(!empty($email->cus_ids)){

                    $customers = '';
                    $ids = explode(',', $email->cus_ids);
                    foreach($ids as $cus_id){
                        $customers .= self::getCustomerById($cus_id) . ', ';
                    }

                    $customers = substr($customers, 0, strlen($customers)-2);
                    $email->customers = $customers;
                }

                array_push($emails, $email);
            }

        }

        return $emails;
    }

    // get all sms
    public static function getSMS()
    {
        $smses = array();

        $strSql ="select * from ct_sms_user order by id desc";
        $result = DB::select($strSql);
        // dd($result);
        if(sizeof($result) > 0){
            foreach ($result as $sms) {
                if(!empty($sms->cus_ids)){

                    $customers = '';
                    $ids = explode(',', $sms->cus_ids);
                    foreach($ids as $cus_id){
                        $customers .= self::getCustomerById($cus_id) . ', ';
                    }

                    $customers = substr($customers, 0, strlen($customers)-2);
                    $sms->customers = $customers;
                }

                array_push($smses, $sms);
            }
        }

        return $smses;
    }

    // get customer by Id
    public static function getCustomerById($cId)
    {
        $strSql ="select first_name, last_name from ct_users where id=" . $cId;
        $result = DB::select($strSql);
        // dd($result);
        if(count($result)){
            $customer = $result[0];
            return $customer->first_name . ' ' . $customer->last_name;

        }
        return '';
    }

    // get invoices
    public static function getInvoices()
    {
        return DB::table('invoices')->get();
    }
}