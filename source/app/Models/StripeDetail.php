<?php

namespace App\Models;

use DB;

class StripeDetail extends BaseModel{
	protected $table    = 'stripe_detail';
	public $primaryKey  = 'id';
	public $timestamps  = false;
	protected $fillable = ['userid', 'stripe_customer_id'];
}
