<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;

use DB;

class Voucher extends BaseModel{

    protected $table = 'voucher';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['name', 'price', 'percent','hourRate','times', 'voucher_mode', 'fnStart', 'fnEnd'];

    public static function getVoucherCode($code)
    {
        return DB::table('voucher')->where('name', $code)->first();
    }
}