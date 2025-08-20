<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialList extends Model
{
    use HasFactory;

    protected $fillable = ['material_detail_id', 'batch_no', 'qty', 'barcode'];

    public function detail()
    {
        return $this->belongsTo(MaterialDetail::class, 'material_detail_id');
    }
}

