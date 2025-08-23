<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContainerDetail extends Model
{
    protected $fillable = ['container_id', 'material_id', 'qty', 'location'];

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}

