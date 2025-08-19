<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaterialDetail extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description', 'uom'];

    public function lists()
    {
        return $this->hasMany(MaterialList::class, 'material_detail_id');
    }
}
