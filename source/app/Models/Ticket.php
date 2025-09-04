<?php

namespace App\Models;

use DB;

class Ticket extends BaseModel{
	protected $table    = 'ticket';
	public $primaryKey  = 'id';
	protected $fillable = ['customer_id', 'ticket_type', 'subject', 'query', 'chat_id', 'msg_read', 'is_closed', 'sent_from', 'created_at', 'updated_at'];
}
