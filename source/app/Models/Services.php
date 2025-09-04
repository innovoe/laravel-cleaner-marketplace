<?php
namespace App\Models;

class Services extends BaseModel
{
    protected $table = 'services';

    const SERVICE_IMG_PATH = '/public/customer/img/services/';

    public $primaryKey = 'id';

    protected $fillable = ['title', 'description', 'image', 'color', 'status', 'hasType', 'created_by', 'updated_by', 'aid'];

    protected $hidden = ['created_at', 'updated_at', 'is_deleted'];

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    public function area()
    {
        return $this->hasOne(Area::class, 'aid', 'aid');
    }
}
