<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 9/7/2018
 * Time: 12:00 PM
 */

namespace App\Models;


class ServiceAddonsRate extends BaseModel{

    protected $table = 'addon_service_rate';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['addon_service_id', 'unit', 'rules', 'rate'];
}