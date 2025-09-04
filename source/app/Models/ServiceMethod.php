<?php
namespace App\Models;

class ServiceMethod extends BaseModel
{
    protected $table = 'services_method';

    public $primaryKey = 'id';

    protected $fillable = ['service_id', 'method_title', 'status', 'rate', 'defaultTimes', 'created_by', 'updated_by'];

    protected $hidden = ['created_at', 'updated_at', 'is_deleted'];

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

}

