<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 9/7/2018
 * Time: 12:00 PM
 */

namespace App\Models;


class ServiceAddonsItems extends BaseModel{

    protected $table = 'services_addon_items';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['title', 'url'];
}