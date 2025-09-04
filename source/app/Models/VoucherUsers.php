<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;

use DB;

class VoucherUsers extends BaseModel{

    protected $table = 'voucher_users';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['email', 'voucher_id', 'times'];

    // get voucher with email, voucher id
    public static function getVoucherUser($email, $voucher_id)
    {
        return DB::table('voucher_users')->where('email', $email)->where('voucher_id', $voucher_id)->first();
    }

    // get voucher codes with user email
    public static function getVouchersByUser($email)
    {
        $vouchers = DB::table('voucher_users')->where('email', $email)->get();
        foreach($vouchers as $voucher){
            $voucher->code = DB::table('voucher')->where('id', $voucher->voucher_id)->first();
        }

        return $vouchers;
    }

    // update voucher user
    public static function updateVoucherUser($email, $voucher_id, $times)
    {
        DB::table('voucher_users')
            ->where('email', $email)->where('voucher_id', $voucher_id)
            ->update(['times' => $times]);
    }

}