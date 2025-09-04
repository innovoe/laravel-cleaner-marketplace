<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 9/7/2018
 * Time: 12:00 PM
 */

namespace App\Models;


class ServiceAddons extends BaseModel{

    protected $table = 'services_addon';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['service_id', 'method_id', 'addon_service_name', 'base_price', 'maxqty', 'image', 'multipleqty', 'status', 'position', 'times'];
}