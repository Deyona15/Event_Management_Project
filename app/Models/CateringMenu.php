<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringMenu extends Model
{
    protected $fillable = [
        'vendor_id',
        'category',
        'item_name',
        'is_extra',
        'extra_price'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}