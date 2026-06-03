<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
protected $fillable = [
    'user_id', 
    'name', 
    'price', 
    'capacity', 
    'city', 
    'location', // <-- Change this to lowercase
    'status', 
    'image', 
    'description',
    'admin_note'
];
public function owner() {
    return $this->belongsTo(User::class, 'user_id');
}
}