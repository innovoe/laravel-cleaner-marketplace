<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 9/17/2018
 * Time: 4:16 PM
 */

namespace App\Models;

use DB;

class Payment extends  BaseModel{

    protected $table = 'ct_payments';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['client_id', 'invoice_id', 'payment_method', 'payment_date', 'net_amount'];

    // create a new payment
    public static function createPayment($params) {

        DB::table('payments')->insert([
            'client_id'=> $params['client_id'],
            'invoice_id'=> $params['invoice_id'],
            'net_amount'=> $params['amount'],
            'payment_method'=> 'Paid with card']);
    }

    // Get Payment Details with invoice id
    public static function getPaymentDetails($invoice_id){
        $query="select * from ct_payments where invoice_id='".$invoice_id."'";
        $result = DB::select($query);
        return $result;
    }
}