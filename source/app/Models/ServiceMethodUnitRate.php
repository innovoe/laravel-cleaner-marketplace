<?php
namespace App\Models;

class ServiceMethodUnitRate extends BaseModel
{
    protected $table = 'services_methods_units_rate';

    public $timestamps = false;
    public $primaryKey = 'id';
    protected $fillable = ['units_id', 'units', 'rules', 'rates'];

}

