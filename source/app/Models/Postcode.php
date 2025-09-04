<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postcode extends BaseModel
{
    protected $table = 'postcode';
    public $primaryKey = 'id';
    protected $fillable = ['post_code','post_code2', 'post_codes', 'latitude', 'longitude'];
}
