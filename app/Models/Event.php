<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Event extends Model
{
    use HasFactory; 

    protected $fillable = [
        'event_name', 
        'client_name', 
        'event_date', 
        'venue_id', 
        'status'
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'event_id');
    }
}
