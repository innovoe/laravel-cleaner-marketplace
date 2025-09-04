<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;


class Setting extends BaseModel{

    protected $table = 'setting';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['adminEmail', 'senderEmail', 'tax', 'showReview', 'chatCustomerCleaner', 'bookCancelTime', 'productPrice', 'percentSunday', 'book_startTime', 'book_endTime', 'discount_3x', 'discount_4x', 'discount_5x', 'service_fee', 'vat_rate', 'vat_enable', 'last_time', 'cancellation_fee'];


}