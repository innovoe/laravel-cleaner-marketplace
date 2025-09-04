<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;

use App\Models\Allocation;

class Area extends BaseModel{

    protected $table = 'area';
    public $primaryKey = 'aid';
    public $timestamps = false;
    protected $fillable = ['area_name','vertices', 'allocate_id'];

    public function allocation()
    {
        return $this->hasOne(Allocation::class, 'id', 'allocate_id');
    }
}