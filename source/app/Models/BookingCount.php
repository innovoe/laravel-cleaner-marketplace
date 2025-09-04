<?php

namespace App\Models;

class BookingCount extends BaseModel
{
	protected $table    = 'booking_duplicate_count';
	public $primaryKey  = 'id';
	protected $fillable = ['booking_count', 'month', 'area_name', 'updated_at', 'created_at'];
}
