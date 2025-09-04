<?php

namespace App\Models;

class Allocation extends BaseModel
{
    protected $table = 'allocation';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['allocation_name','description'];
}
