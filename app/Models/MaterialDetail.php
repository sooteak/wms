<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'uom',
    ];

    // 一个 detail 可以有多个 material list
    public function lists()
    {
        return $this->hasMany(MaterialList::class, 'material_detail_id');
    }
}
