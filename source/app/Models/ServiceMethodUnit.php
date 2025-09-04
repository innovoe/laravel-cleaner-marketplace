<?php
namespace App\Models;

class ServiceMethodUnit extends BaseModel
{
    protected $table = 'service_methods_units';

    public $timestamps = false;
    public $primaryKey = 'id';
    protected $fillable = ['services_id', 'methods_id', 'units_title', 'base_price', 'times', 'maxlimit', 'status', 'half_section'];

}

