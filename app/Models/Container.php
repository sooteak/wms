<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Container extends Model
{
    protected $fillable = ['serial_no', 'qrcode'];

    public function details()
    {
        return $this->hasMany(ContainerDetail::class);
    }
}

